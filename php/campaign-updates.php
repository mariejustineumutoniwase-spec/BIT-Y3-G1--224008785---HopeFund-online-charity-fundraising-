
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Protect the page
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "charity"
) {
    header("Location: ../public/login.html");
    exit();
}

$userId = (int) $_SESSION["user_id"];

$success = "";
$error = "";

// Get success message after redirect
$success = $_SESSION["success_message"] ?? "";
unset($_SESSION["success_message"]);

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Get campaigns belonging to this charity account
$campaignSql = "
    SELECT c.campaign_id, c.title
    FROM campaigns c
    INNER JOIN charities ch
        ON c.charity_id = ch.charity_id
    WHERE ch.user_id = :user_id
    ORDER BY c.campaign_id DESC
";

$campaignStmt = $pdo->prepare($campaignSql);
$campaignStmt->execute([":user_id" => $userId]);
$campaigns = $campaignStmt->fetchAll();

// Process form submissions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    if (!hash_equals($_SESSION["csrf_token"], $token)) {

        $error = "Invalid request. Please refresh the page and try again.";

    }

    // DELETE AN UPDATE
    elseif (($_POST["action"] ?? "") === "delete") {

        $updateId = (int) ($_POST["update_id"] ?? 0);

        if ($updateId <= 0) {

            $error = "Invalid campaign update.";

        } else {

            // Delete only an update belonging to this charity
            $deleteSql = "
                DELETE cu
                FROM campaign_updates cu
                INNER JOIN campaigns c
                    ON cu.campaign_id = c.campaign_id
                INNER JOIN charities ch
                    ON c.charity_id = ch.charity_id
                WHERE cu.update_id = :update_id
                  AND ch.user_id = :user_id
            ";

            $deleteStmt = $pdo->prepare($deleteSql);

            $deleteStmt->execute([
                ":update_id" => $updateId,
                ":user_id" => $userId
            ]);

            if ($deleteStmt->rowCount() > 0) {

                $_SESSION["success_message"] =
                    "Campaign update deleted successfully.";

                // Redirect to prevent repeated deletion on refresh
                header("Location: campaign-updates.php");
                exit();

            } else {

                $error = "Update not found or you are not allowed to delete it.";

            }
        }
    }

    // PUBLISH A NEW UPDATE
    elseif (($_POST["action"] ?? "") === "publish") {

        $campaignId = (int) ($_POST["campaign_id"] ?? 0);
        $title = trim($_POST["title"] ?? "");
        $content = trim($_POST["update_content"] ?? "");

        if ($campaignId <= 0 || $title === "" || $content === "") {

            $error = "Please complete all fields.";

        } elseif (strlen($title) > 150) {

            $error = "Update title cannot exceed 150 characters.";

        } else {

            // Confirm campaign ownership
            $checkSql = "
                SELECT c.campaign_id
                FROM campaigns c
                INNER JOIN charities ch
                    ON c.charity_id = ch.charity_id
                WHERE c.campaign_id = :campaign_id
                  AND ch.user_id = :user_id
            ";

            $checkStmt = $pdo->prepare($checkSql);

            $checkStmt->execute([
                ":campaign_id" => $campaignId,
                ":user_id" => $userId
            ]);

            if (!$checkStmt->fetch()) {

                $error = "You cannot publish an update for this campaign.";

            } else {

                try {

                    $insertSql = "
                        INSERT INTO campaign_updates
                            (campaign_id, title, update_content)
                        VALUES
                            (:campaign_id, :title, :content)
                    ";

                    $insertStmt = $pdo->prepare($insertSql);

                    $insertStmt->execute([
                        ":campaign_id" => $campaignId,
                        ":title" => $title,
                        ":content" => $content
                    ]);

                    $_SESSION["success_message"] =
                        "Campaign update published successfully.";

                    // Generate a new CSRF token
                    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

                    // Redirect to prevent duplicate publishing on refresh
                    header("Location: campaign-updates.php");
                    exit();

                } catch (PDOException $e) {

                    error_log($e->getMessage());
                    $error = "Unable to publish your update. Please try again.";

                }
            }
        }
    }
}

// Get updates belonging to this charity account
$updatesSql = "
    SELECT
        cu.update_id,
        cu.title,
        cu.update_content,
        cu.created_at,
        c.title AS campaign_title
    FROM campaign_updates cu
    INNER JOIN campaigns c
        ON cu.campaign_id = c.campaign_id
    INNER JOIN charities ch
        ON c.charity_id = ch.charity_id
    WHERE ch.user_id = :user_id
    ORDER BY cu.created_at DESC
";

$updatesStmt = $pdo->prepare($updatesSql);
$updatesStmt->execute([":user_id" => $userId]);
$updates = $updatesStmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campaign Updates - HopeFund</title>
    <link rel="stylesheet" href="../css/style.css">

    <style>
        .update-delete-form {
            margin-top: 18px;
        }

        .update-delete-btn {
            background: #c0392b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .update-delete-btn:hover {
            background: #922b21;
        }
    </style>
</head>

<body>

<header>
    <nav class="navbar">
        <h2 class="logo">HopeFund</h2>

        <ul class="nav-links">
            <li><a href="../public/index.php">Home</a></li>
            <li><a href="../public/campaigns.php">Campaigns</a></li>
            <li><a href="charity_dashboard.php">Dashboard</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="logout.php" class="login-btn">Logout</a>
        </div>
    </nav>
</header>

<main class="dashboard-container">

    <h1>Campaign Updates</h1>

    <p>Share progress and achievements with your supporters.</p>

    <?php if ($success !== ""): ?>
        <p class="success-message">
            <?php echo htmlspecialchars($success); ?>
        </p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <section class="dashboard-actions">

        <h2>Publish a New Update</h2>

        <?php if (count($campaigns) > 0): ?>

            <form method="POST" action="campaign-updates.php">

                <input type="hidden" name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                <input type="hidden" name="action" value="publish">

                <label for="campaign_id">Select Campaign</label>

                <select name="campaign_id" id="campaign_id" required>
                    <option value="">Choose a campaign</option>

                    <?php foreach ($campaigns as $campaign): ?>
                        <option value="<?php echo (int) $campaign["campaign_id"]; ?>">
                            <?php echo htmlspecialchars($campaign["title"]); ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <label for="title">Update Title</label>

                <input
                    type="text"
                    name="title"
                    id="title"
                    maxlength="150"
                    placeholder="Enter update title"
                    required
                >

                <label for="update_content">Update Description</label>

                <textarea
                    name="update_content"
                    id="update_content"
                    rows="6"
                    placeholder="Describe the campaign progress or achievements..."
                    required
                ></textarea>

                <button type="submit">Publish Update</button>

            </form>

        <?php else: ?>

            <p>You have no campaigns available for updates yet.</p>

        <?php endif; ?>

    </section>

    <section class="dashboard-progress">

        <h2>Published Updates</h2>

        <?php if (count($updates) > 0): ?>

            <?php foreach ($updates as $update): ?>

                <article class="dashboard-card">

                    <h3>
                        <?php echo htmlspecialchars($update["title"]); ?>
                    </h3>

                    <p>
                        <strong>Campaign:</strong>
                        <?php echo htmlspecialchars($update["campaign_title"]); ?>
                    </p>

                    <p>
                        <?php echo nl2br(htmlspecialchars($update["update_content"])); ?>
                    </p>

                    <small>
                        Published:
                        <?php echo htmlspecialchars($update["created_at"]); ?>
                    </small>

                    <form
                        method="POST"
                        action="campaign-updates.php"
                        class="update-delete-form"
                        onsubmit="return confirm('Are you sure you want to delete this campaign update?');"
                    >

                        <input type="hidden" name="csrf_token"
                            value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                        <input type="hidden" name="action" value="delete">

                        <input type="hidden" name="update_id"
                            value="<?php echo (int) $update["update_id"]; ?>">

                        <button type="submit" class="update-delete-btn">
                            Delete Update
                        </button>

                    </form>

                </article>

            <?php endforeach; ?>

        <?php else: ?>

            <p>No campaign updates have been published yet.</p>

        <?php endif; ?>

    </section>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
