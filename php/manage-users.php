
<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Protect the page: only administrators can access it
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../public/login.html");
    exit();
}

$currentAdminId = (int) $_SESSION["user_id"];
$message = "";

// CSRF protection
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Handle edit and delete actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        exit("Invalid request. Please refresh the page.");
    }

    $action = $_POST["action"] ?? "";
    $userId = (int) ($_POST["user_id"] ?? 0);

    try {

        // EDIT USER
        if ($action === "edit") {

            $username = trim($_POST["username"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if (
                $userId <= 0 ||
                $username === "" ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                $message = "Please enter valid user information.";
            } else {

                $stmt = $pdo->prepare(
                    "UPDATE users
                     SET username = ?, email = ?
                     WHERE user_id = ? AND role != 'admin'"
                );

                $stmt->execute([$username, $email, $userId]);

                $message = "User updated successfully!";
            }
        }

        // DELETE USER
        elseif ($action === "delete") {

            if ($userId === $currentAdminId) {

                $message = "You cannot delete your own admin account.";

            } else {

                $pdo->beginTransaction();

                // Preserve donation records
                $stmt = $pdo->prepare(
                    "UPDATE donations SET user_id = NULL WHERE user_id = ?"
                );
                $stmt->execute([$userId]);

                // Delete only non-admin accounts
                $stmt = $pdo->prepare(
                    "DELETE FROM users
                     WHERE user_id = ? AND role != 'admin'"
                );
                $stmt->execute([$userId]);

                $pdo->commit();

                $message = $stmt->rowCount() > 0
                    ? "User deleted successfully!"
                    : "User not found or cannot be deleted.";
            }
        }

    } catch (PDOException $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        error_log($e->getMessage());

        $message = $e->getCode() === "23000"
            ? "This email address is already registered or the user has related records."
            : "Unable to complete the operation. Please try again.";
    }
}

// Retrieve registered users
try {

    $stmt = $pdo->query(
        "SELECT user_id, username, email, role, created_at
         FROM users
         ORDER BY user_id DESC"
    );

    $users = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit("Unable to load registered users.");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Users - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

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

<main class="manage-users-page">

    <h1>Manage Users</h1>

    <p class="manage-users-description">
        View, edit and delete registered users on the HopeFund platform.
    </p>

    <?php if ($message !== ""): ?>
        <p class="user-action-message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <div class="users-table-container">

        <table class="users-table">

            <thead>

                <tr>
                    <th>User ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registration Date</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                <?php if (count($users) > 0): ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td>
                                <?php echo (int) $user["user_id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["username"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["email"]); ?>
                            </td>

                            <td>
                                <span class="user-role">
                                    <?php echo htmlspecialchars($user["role"]); ?>
                                </span>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($user["created_at"]); ?>
                            </td>

                            <td class="user-actions">

                                <?php if ($user["role"] !== "admin"): ?>

                                    <!-- EDIT BUTTON -->
                                    <button
                                        type="button"
                                        class="edit-user-btn"
                                        onclick="openEditForm(
                                            <?php echo (int) $user['user_id']; ?>,
                                            <?php echo htmlspecialchars(json_encode($user['username']), ENT_QUOTES, 'UTF-8'); ?>,
                                            <?php echo htmlspecialchars(json_encode($user['email']), ENT_QUOTES, 'UTF-8'); ?>
                                        )">
                                        Edit
                                    </button>

                                    <!-- DELETE BUTTON -->
                                    <form method="POST"
                                          class="delete-user-form"
                                          onsubmit="return confirm('Are you sure you want to delete this user?');">

                                        <input type="hidden" name="csrf_token"
                                               value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                        <input type="hidden" name="action" value="delete">

                                        <input type="hidden" name="user_id"
                                               value="<?php echo (int) $user["user_id"]; ?>">

                                        <button type="submit" class="delete-user-btn">
                                            Delete
                                        </button>

                                    </form>

                                <?php else: ?>

                                    <span class="protected-admin">
                                        Protected Admin
                                    </span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No registered users found.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <!-- EDIT USER FORM -->
    <section class="edit-user-section" id="edit-user-section" hidden>

        <h2>Edit User Information</h2>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

            <input type="hidden" name="action" value="edit">

            <input type="hidden" name="user_id" id="edit-user-id">

            <label for="edit-username">Username</label>
            <input type="text" name="username" id="edit-username" required>

            <label for="edit-email">Email</label>
            <input type="email" name="email" id="edit-email" required>

            <button type="submit" class="save-user-btn">
                Save Changes
            </button>

            <button type="button" class="cancel-edit-btn"
                    onclick="closeEditForm()">
                Cancel
            </button>

        </form>

    </section>

    <a href="admin_dashboard.php" class="main-btn users-back-btn">
        Back to Dashboard
    </a>

</main>

<footer>

    <p>&copy; 2026 HopeFund. All rights reserved.</p>

</footer>

<script>

function openEditForm(id, username, email) {

    document.getElementById("edit-user-id").value = id;
    document.getElementById("edit-username").value = username;
    document.getElementById("edit-email").value = email;

    const form = document.getElementById("edit-user-section");

    form.hidden = false;
    form.scrollIntoView({ behavior: "smooth" });
}

function closeEditForm() {

    document.getElementById("edit-user-section").hidden = true;

}

</script>

</body>
</html>
