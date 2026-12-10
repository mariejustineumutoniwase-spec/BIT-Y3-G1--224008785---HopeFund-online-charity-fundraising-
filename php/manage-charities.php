
<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Admin access protection
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../public/login.html");
    exit();
}

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";
$editCharity = null;

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        exit("Invalid request. Please refresh the page.");
    }

    $action = $_POST["action"] ?? "";

    try {

        // ADD CHARITY
        if ($action === "add") {

            $name = trim($_POST["name"] ?? "");
            $registrationNo = trim($_POST["registration_no"] ?? "");
            $contactEmail = trim($_POST["contact_email"] ?? "");
            $userId = $_POST["user_id"] ?? "";

            if (
                $name === "" ||
                $registrationNo === "" ||
                !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)
            ) {
                throw new Exception("Please complete all charity details correctly.");
            }

            $userId = $userId !== "" ? (int)$userId : null;

            if ($userId !== null) {
                $check = $pdo->prepare(
                    "SELECT user_id FROM users
                     WHERE user_id = ? AND role = 'charity'
                     AND status = 'active'"
                );

                $check->execute([$userId]);

                if (!$check->fetch()) {
                    throw new Exception("Please select a valid active charity account.");
                }
            }

            $stmt = $pdo->prepare(
                "INSERT INTO charities
                 (name, registration_no, contact_email, user_id, is_verified)
                 VALUES (?, ?, ?, ?, 0)"
            );

            $stmt->execute([
                $name,
                $registrationNo,
                $contactEmail,
                $userId
            ]);

            $_SESSION["charity_message"] = "Charity added successfully. Verification is pending.";
        }

        // EDIT CHARITY
        elseif ($action === "edit") {

            $charityId = (int)($_POST["charity_id"] ?? 0);
            $name = trim($_POST["name"] ?? "");
            $registrationNo = trim($_POST["registration_no"] ?? "");
            $contactEmail = trim($_POST["contact_email"] ?? "");
            $userId = $_POST["user_id"] ?? "";

            if (
                $charityId <= 0 ||
                $name === "" ||
                $registrationNo === "" ||
                !filter_var($contactEmail, FILTER_VALIDATE_EMAIL)
            ) {
                throw new Exception("Please complete all charity details correctly.");
            }

            $userId = $userId !== "" ? (int)$userId : null;

            if ($userId !== null) {
                $check = $pdo->prepare(
                    "SELECT user_id FROM users
                     WHERE user_id = ? AND role = 'charity'
                     AND status = 'active'"
                );

                $check->execute([$userId]);

                if (!$check->fetch()) {
                    throw new Exception("Please select a valid active charity account.");
                }
            }

            $stmt = $pdo->prepare(
                "UPDATE charities
                 SET name = ?,
                     registration_no = ?,
                     contact_email = ?,
                     user_id = ?
                 WHERE charity_id = ?"
            );

            $stmt->execute([
                $name,
                $registrationNo,
                $contactEmail,
                $userId,
                $charityId
            ]);

            $_SESSION["charity_message"] = "Charity updated successfully.";
        }

        // VERIFY OR REJECT VERIFICATION
        elseif ($action === "verification") {

            $charityId = (int)($_POST["charity_id"] ?? 0);
            $verification = $_POST["verification"] ?? "";

            if (
                $charityId <= 0 ||
                !in_array($verification, ["1", "0"], true)
            ) {
                throw new Exception("Invalid verification request.");
            }

            $stmt = $pdo->prepare(
                "UPDATE charities
                 SET is_verified = ?
                 WHERE charity_id = ?"
            );

            $stmt->execute([
                (int)$verification,
                $charityId
            ]);

            $_SESSION["charity_message"] = $verification === "1"
                ? "Charity verified successfully."
                : "Charity verification rejected.";
        }

        // DELETE CHARITY
        elseif ($action === "delete") {

            $charityId = (int)($_POST["charity_id"] ?? 0);

            if ($charityId <= 0) {
                throw new Exception("Invalid charity selected.");
            }

            $check = $pdo->prepare(
                "SELECT COUNT(*) FROM campaigns WHERE charity_id = ?"
            );

            $check->execute([$charityId]);

            if ((int)$check->fetchColumn() > 0) {
                throw new Exception(
                    "This charity cannot be deleted because it has campaigns. Remove or reassign its campaigns first."
                );
            }

            $stmt = $pdo->prepare(
                "DELETE FROM charities WHERE charity_id = ?"
            );

            $stmt->execute([$charityId]);

            $_SESSION["charity_message"] = "Charity deleted successfully.";
        }

        else {
            throw new Exception("Invalid action.");
        }

        // Prevent form resubmission
        header("Location: manage-charities.php");
        exit();

    } catch (PDOException $e) {

        error_log($e->getMessage());

        if ($e->getCode() === "23000") {
            $message = "That registration number is already in use.";
        } else {
            $message = "Unable to complete the operation. Please try again.";
        }

    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}

// Display success message
if (isset($_SESSION["charity_message"])) {
    $message = $_SESSION["charity_message"];
    unset($_SESSION["charity_message"]);
}

// Retrieve charity accounts for dropdown
$stmt = $pdo->query(
    "SELECT user_id, username, email
     FROM users
     WHERE role = 'charity' AND status = 'active'
     ORDER BY username"
);

$accounts = $stmt->fetchAll();

// Retrieve charity selected for editing
if (isset($_GET["edit"])) {

    $editId = (int)$_GET["edit"];

    $stmt = $pdo->prepare(
        "SELECT * FROM charities WHERE charity_id = ?"
    );

    $stmt->execute([$editId]);
    $editCharity = $stmt->fetch();
}

// Retrieve all charities
$stmt = $pdo->query(
    "SELECT
        ch.charity_id,
        ch.name,
        ch.registration_no,
        ch.contact_email,
        ch.user_id,
        ch.is_verified,
        u.username,
        u.email AS account_email,
        COUNT(c.campaign_id) AS total_campaigns
     FROM charities ch
     LEFT JOIN users u ON ch.user_id = u.user_id
     LEFT JOIN campaigns c ON ch.charity_id = c.charity_id
     GROUP BY
        ch.charity_id,
        ch.name,
        ch.registration_no,
        ch.contact_email,
        ch.user_id,
        ch.is_verified,
        u.username,
        u.email
     ORDER BY ch.charity_id DESC"
);

$charities = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Charities - HopeFund</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="charity-dashboard-page">

<header>
    <nav class="navbar">
        <h2 class="logo">HopeFund Admin</h2>

        <ul class="nav-links">
            <li><a href="../public/index.php">Home</a></li>
            <li><a href="../public/campaigns.php">Campaigns</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="admin_dashboard.php" class="login-btn">Dashboard</a>
            <a href="logout.php" class="login-btn">Logout</a>
        </div>
    </nav>
</header>

<main class="manage-charities-page">

    <h1>Manage Charities</h1>

    <p class="manage-charities-description">
        Add, edit, assign, verify and manage registered charities.
    </p>

    <?php if ($message !== ""): ?>
        <p class="charity-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <!-- Add Charity Form -->
    <section class="charity-form-section">

        <h2>Add New Charity</h2>

        <form method="POST" action="manage-charities.php">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <input type="hidden" name="action" value="add">

            <label>Charity Name</label>
            <input type="text" name="name" required>

            <label>Registration Number</label>
            <input type="text" name="registration_no" required>

            <label>Contact Email</label>
            <input type="email" name="contact_email" required>

            <label>Assign Charity Account</label>

            <select name="user_id">
                <option value="">Select an account (optional)</option>

                <?php foreach ($accounts as $account): ?>
                    <option value="<?php echo (int)$account["user_id"]; ?>">
                        <?php
                        echo htmlspecialchars(
                            $account["username"] . " - " . $account["email"]
                        );
                        ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <button type="submit" class="add-charity-btn">
                Add Charity
            </button>

        </form>

    </section>

    <!-- Edit Charity Form -->
    <?php if ($editCharity): ?>

        <section class="charity-form-section">

            <h2>Edit Charity</h2>

            <form method="POST" action="manage-charities.php">

                <input type="hidden" name="csrf_token"
                       value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                <input type="hidden" name="action" value="edit">

                <input type="hidden" name="charity_id"
                       value="<?php echo (int)$editCharity["charity_id"]; ?>">

                <label>Charity Name</label>
                <input type="text" name="name"
                       value="<?php echo htmlspecialchars($editCharity["name"]); ?>"
                       required>

                <label>Registration Number</label>
                <input type="text" name="registration_no"
                       value="<?php echo htmlspecialchars($editCharity["registration_no"]); ?>"
                       required>

                <label>Contact Email</label>
                <input type="email" name="contact_email"
                       value="<?php echo htmlspecialchars($editCharity["contact_email"]); ?>"
                       required>

                <label>Assign Charity Account</label>

                <select name="user_id">
                    <option value="">No account assigned</option>

                    <?php foreach ($accounts as $account): ?>
                        <option
                            value="<?php echo (int)$account["user_id"]; ?>"
                            <?php
                            echo ((int)$editCharity["user_id"] === (int)$account["user_id"])
                                ? "selected"
                                : "";
                            ?>
                        >
                            <?php
                            echo htmlspecialchars(
                                $account["username"] . " - " . $account["email"]
                            );
                            ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <button type="submit" class="add-charity-btn">
                    Save Changes
                </button>

                <a href="manage-charities.php" class="cancel-charity-btn">
                    Cancel
                </a>

            </form>

        </section>

    <?php endif; ?>

    <!-- Charities Table -->
    <div class="charities-table-container">

        <table class="charities-table">

            <thead>
                <tr>
                    <th>Charity ID</th>
                    <th>Charity Name</th>
                    <th>Registration Number</th>
                    <th>Contact Email</th>
                    <th>Assigned Account</th>
                    <th>Total Campaigns</th>
                    <th>Verification</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($charities) > 0): ?>

                    <?php foreach ($charities as $charity): ?>

                        <tr>

                            <td>
                                <?php echo (int)$charity["charity_id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($charity["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($charity["registration_no"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($charity["contact_email"]); ?>
                            </td>

                            <td>
                                <?php
                                echo $charity["username"]
                                    ? htmlspecialchars(
                                        $charity["username"] . " (" . $charity["account_email"] . ")"
                                    )
                                    : "Not assigned";
                                ?>
                            </td>

                            <td>
                                <?php echo (int)$charity["total_campaigns"]; ?>
                            </td>

                            <td>

                                <?php if ((int)$charity["is_verified"] === 1): ?>

                                    <span class="verification-approved">
                                        Verified
                                    </span>

                                <?php else: ?>

                                    <span class="verification-pending">
                                        Not Verified
                                    </span>

                                <?php endif; ?>

                                <form method="POST" action="manage-charities.php"
                                      onsubmit="return confirm('Change this charity verification status?');">

                                    <input type="hidden" name="csrf_token"
                                           value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                    <input type="hidden" name="action" value="verification">

                                    <input type="hidden" name="charity_id"
                                           value="<?php echo (int)$charity["charity_id"]; ?>">

                                    <?php if ((int)$charity["is_verified"] === 1): ?>

                                        <input type="hidden" name="verification" value="0">

                                        <button type="submit" class="reject-verification-btn">
                                            Reject Verification
                                        </button>

                                    <?php else: ?>

                                        <input type="hidden" name="verification" value="1">

                                        <button type="submit" class="verify-charity-btn">
                                            Verify Charity
                                        </button>

                                    <?php endif; ?>

                                </form>

                            </td>

                            <td class="charity-actions">

                                <a
                                    href="manage-charities.php?edit=<?php echo (int)$charity["charity_id"]; ?>"
                                    class="edit-charity-btn"
                                >
                                    Edit
                                </a>

                                <form method="POST"
                                      action="manage-charities.php"
                                      onsubmit="return confirm('Are you sure you want to delete this charity?');">

                                    <input type="hidden" name="csrf_token"
                                           value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                    <input type="hidden" name="action" value="delete">

                                    <input type="hidden" name="charity_id"
                                           value="<?php echo (int)$charity["charity_id"]; ?>">

                                    <button type="submit" class="delete-charity-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">No charities found.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <a href="admin_dashboard.php" class="main-btn charities-back-btn">
        Back to Dashboard
    </a>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
