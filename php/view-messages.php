
<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Only administrators can access this page
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../public/login.html");
    exit();
}

try {

    // Retrieve all contact messages
    $stmt = $pdo->query(
        "SELECT message_id, name, email, subject, message, sent_at
         FROM contact_messages
         ORDER BY message_id DESC"
    );

    $messages = $stmt->fetchAll();

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit("Unable to load contact messages.");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Messages - HopeFund</title>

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

<main class="view-messages-page">

    <h1>Contact Messages</h1>

    <p class="messages-description">
        Read messages submitted by visitors through the HopeFund contact form.
    </p>

    <div class="messages-table-container">

        <table class="messages-table">

            <thead>

                <tr>
                    <th>Message ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date Received</th>
                </tr>

            </thead>

            <tbody>

                <?php if (count($messages) > 0): ?>

                    <?php foreach ($messages as $item): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars((string)$item["message_id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($item["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($item["email"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($item["subject"]); ?>
                            </td>

                            <td class="message-content">
                                <?php echo nl2br(htmlspecialchars($item["message"])); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($item["sent_at"]); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No contact messages have been received yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <a href="admin_dashboard.php" class="main-btn messages-back-btn">
        Back to Dashboard
    </a>

</main>

<footer>

    <p>&copy; 2026 HopeFund. All rights reserved.</p>

</footer>

</body>
</html>
