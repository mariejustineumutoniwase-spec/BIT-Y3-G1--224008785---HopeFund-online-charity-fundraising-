
<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Protect the admin dashboard
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../public/login.html");
    exit();
}

// Safely display administrator username
$username = htmlspecialchars(
    $_SESSION["username"] ?? "Admin",
    ENT_QUOTES,
    "UTF-8"
);

try {

    // Dashboard statistics
    $totalUsers = $pdo->query(
        "SELECT COUNT(*) FROM users"
    )->fetchColumn();

    $totalCharities = $pdo->query(
        "SELECT COUNT(*) FROM charities"
    )->fetchColumn();

    $totalCampaigns = $pdo->query(
        "SELECT COUNT(*) FROM campaigns"
    )->fetchColumn();

    $totalDonations = $pdo->query(
        "SELECT COUNT(*) FROM donations"
    )->fetchColumn();

    // Total donation amount
    $totalAmount = $pdo->query(
        "SELECT COALESCE(SUM(amount), 0) FROM donations"
    )->fetchColumn();

    // Number of contact messages
    $totalMessages = $pdo->query(
        "SELECT COUNT(*) FROM contact_messages"
    )->fetchColumn();

} catch (PDOException $e) {

    error_log($e->getMessage());

    exit("Unable to load admin dashboard information.");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">
    

</head>

<body class="admin-dashboard-page">

<!-- NAVIGATION -->
<header>

    <nav class="navbar">

        <h2 class="logo">HopeFund Admin</h2>

        <ul class="nav-links">

            <li>
                <a href="../public/index.php">Home</a>
            </li>

            <li>
                <a href="../public/campaigns.php">Campaigns</a>
            </li>

        </ul>

        <div class="nav-buttons">

            <a href="logout.php" class="login-btn">
                Logout
            </a>

        </div>

    </nav>

</header>

<!-- ADMIN DASHBOARD -->
<main class="admin-dashboard">

    <section class="admin-welcome">

        <h1>Welcome, <?php echo $username; ?>!</h1>

        <p>
            Welcome to your HopeFund Administrator Dashboard.
        </p>

        <p>
            Manage and monitor the entire online charity
            fundraising system from one place.
        </p>

    </section>

    <!-- DASHBOARD STATISTICS -->
    <section class="admin-dashboard-cards">

        <div class="admin-stat-card">

            <h3>Total Users</h3>

            <p><?php echo (int)$totalUsers; ?></p>

        </div>

        <div class="admin-stat-card">

            <h3>Total Charities</h3>

            <p><?php echo (int)$totalCharities; ?></p>

        </div>

        <div class="admin-stat-card">

            <h3>Total Campaigns</h3>

            <p><?php echo (int)$totalCampaigns; ?></p>

        </div>

        <div class="admin-stat-card">

            <h3>Total Donations</h3>

            <p><?php echo (int)$totalDonations; ?></p>

        </div>

        <div class="admin-stat-card">

            <h3>Total Amount Donated</h3>

            <p class="admin-amount">
                RWF <?php echo number_format((float)$totalAmount, 0); ?>
            </p>

        </div>

        <div class="admin-stat-card">

            <h3>Contact Messages</h3>

            <p><?php echo (int)$totalMessages; ?></p>

        </div>

    </section>

    <!-- ADMINISTRATION ACTIVITIES -->
    <section class="admin-actions">

        <h2>Administration Activities</h2>

        <p>
            Choose an activity to manage the HopeFund system.
        </p>

        <div class="admin-action-links">

            <a href="manage-users.php">
                Manage Users
            </a>

            <a href="manage-charities.php">
                Manage Charities
            </a>

            <a href="manage-campaigns.php">
                Manage Campaigns
            </a>

            <a href="view-donations.php">
                View Donations
            </a>

            <a href="view-messages.php">
                View Contact Messages
            </a>

            <a href="admin-reports.php">
                Download Reports
            </a>

        </div>

    </section>

</main>

<!-- FOOTER -->
<footer>

    <p>&copy; 2026 HopeFund. All rights reserved.</p>

</footer>

</body>
</html>
