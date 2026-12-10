
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Protect the charity dashboard
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "charity"
) {
    header("Location: ../public/login.html");
    exit();
}

$userId = (int) $_SESSION["user_id"];

$username = htmlspecialchars(
    $_SESSION["username"] ?? "Charity",
    ENT_QUOTES,
    "UTF-8"
);

// Default dashboard values
$totalCampaigns = 0;
$totalRaised = 0;
$totalTarget = 0;
$totalDonations = 0;
$progress = 0;

try {

    // Get campaign statistics
    $campaignSql = "
        SELECT
            COUNT(c.campaign_id) AS total_campaigns,
            COALESCE(SUM(c.raised_amount), 0) AS total_raised,
            COALESCE(SUM(c.target_amount), 0) AS total_target
        FROM campaigns c
        INNER JOIN charities ch
            ON c.charity_id = ch.charity_id
        WHERE ch.user_id = :user_id
    ";

    $campaignStmt = $pdo->prepare($campaignSql);
    $campaignStmt->execute([
        ":user_id" => $userId
    ]);

    $campaignData = $campaignStmt->fetch();

    if ($campaignData) {
        $totalCampaigns = (int) $campaignData["total_campaigns"];
        $totalRaised = (float) $campaignData["total_raised"];
        $totalTarget = (float) $campaignData["total_target"];
    }

    // Get donation statistics
    $donationSql = "
        SELECT COUNT(d.donation_id) AS total_donations
        FROM donations d
        INNER JOIN campaigns c
            ON d.campaign_id = c.campaign_id
        INNER JOIN charities ch
            ON c.charity_id = ch.charity_id
        WHERE ch.user_id = :user_id
    ";

    $donationStmt = $pdo->prepare($donationSql);
    $donationStmt->execute([
        ":user_id" => $userId
    ]);

    $donationData = $donationStmt->fetch();

    if ($donationData) {
        $totalDonations = (int) $donationData["total_donations"];
    }

    // Calculate fundraising progress
    if ($totalTarget > 0) {
        $progress = min(
            100,
            ($totalRaised / $totalTarget) * 100
        );
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Unable to load charity dashboard information. Please try again.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Charity Dashboard - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="charity-dashboard-page">

<header>
    <nav class="navbar">

        <h2 class="logo">HopeFund</h2>

        <ul class="nav-links">
            <li><a href="../public/index.php">Home</a></li>
            <li><a href="../public/campaigns.php">Campaigns</a></li>
            <li><a href="../public/about.php">About Us</a></li>
            <li><a href="../public/contact.php">Contact</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="logout.php" class="login-btn">Logout</a>
        </div>

    </nav>
</header>

<main class="dashboard-container">

    <section class="charity-welcome">
        <h1>Welcome, <?php echo $username; ?>!</h1>

        <p>Welcome to your HopeFund Charity Dashboard.</p>

        <p>
            Manage your fundraising campaigns and help
            communities receive the support they need.
        </p>
    </section>

    <section class="dashboard-cards">

        <div class="dashboard-card">
            <h3>My Campaigns</h3>
            <p><?php echo $totalCampaigns; ?></p>
            <span>Total campaigns</span>
        </div>

        <div class="dashboard-card">
            <h3>Total Donations</h3>
            <p><?php echo $totalDonations; ?></p>
            <span>Donation records received</span>
        </div>

        <div class="dashboard-card">
            <h3>Total Amount Raised</h3>
            <p><?php echo number_format($totalRaised, 2); ?> RWF</p>
            <span>Money recorded from donations</span>
        </div>

    </section>

    <section class="dashboard-actions">

        <h2>Charity Activities</h2>

        <a href="create-campaign.php">Create Campaign</a>

        <a href="my-campaigns.php">Manage Campaigns</a>

        <a href="charity-donations.php">View Donations</a>

        <a href="campaign-updates.php">Campaign Updates</a>

        <a href="charity-reports.php">Download Reports</a>

    </section>

    <section class="dashboard-progress">

        <h2>Fundraising Progress</h2>

        <p>
            Amount Raised:
            <strong><?php echo number_format($totalRaised, 2); ?> RWF</strong>
        </p>

        <p>
            Target Amount:
            <strong><?php echo number_format($totalTarget, 2); ?> RWF</strong>
        </p>

        <p>
            Overall Progress:
            <strong><?php echo number_format($progress, 1); ?>%</strong>
        </p>

        <progress value="<?php echo $progress; ?>" max="100"></progress>

    </section>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
