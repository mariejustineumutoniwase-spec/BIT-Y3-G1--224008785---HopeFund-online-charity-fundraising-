
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Protect the donor dashboard
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "donor"
) {
    header("Location: ../public/login.html");
    exit();
}

$userId = $_SESSION["user_id"];
$username = htmlspecialchars($_SESSION["username"] ?? "Donor");

// Get donation statistics
$statsQuery = $pdo->prepare(
    "SELECT COUNT(*) AS total_donations,
            COALESCE(SUM(amount), 0) AS total_amount
     FROM donations
     WHERE user_id = :user_id"
);

$statsQuery->execute([":user_id" => $userId]);
$stats = $statsQuery->fetch();

// Get donation history
$historyQuery = $pdo->prepare(
    "SELECT d.donation_id,
            d.donor_name,
            d.amount,
            d.donated_at,
            c.title AS campaign_name
     FROM donations d
     INNER JOIN campaigns c
        ON d.campaign_id = c.campaign_id
     WHERE d.user_id = :user_id
     ORDER BY d.donated_at DESC"
);

$historyQuery->execute([":user_id" => $userId]);
$donations = $historyQuery->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - HopeFund</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="donor-dashboard-page">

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

<main class="donor-dashboard">

    <section class="donor-welcome">
        <h1>Welcome, <?php echo $username; ?>!</h1>
        <p>Welcome to your HopeFund Donor Dashboard.</p>
        <p>Thank you for supporting people and communities.</p>
    </section>

    <section class="dashboard-cards">

        <div class="dashboard-card">
            <h3>Total Donations</h3>
            <p><?php echo (int)$stats["total_donations"]; ?></p>
        </div>

        <div class="dashboard-card">
            <h3>Total Amount Donated</h3>
            <p>
                <?php
                echo number_format((float)$stats["total_amount"]) . " RWF";
                ?>
            </p>
        </div>

    </section>

    <section class="donation-history">

        <h2>My Donation History</h2>

        <?php if (count($donations) > 0): ?>

            <div class="donation-table-container">
                <table class="donation-table">

                    <thead>
                        <tr>
                            <th>Campaign</th>
                            <th>Amount (RWF)</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($donations as $donation): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($donation["campaign_name"]); ?>
                                </td>

                                <td>
                                    <?php echo number_format((float)$donation["amount"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($donation["donated_at"]); ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php else: ?>

            <p>You have not made any donations yet.</p>

            <a href="../public/campaigns.php" class="main-btn">
                Explore Campaigns
            </a>

        <?php endif; ?>

    </section>

    <section class="dashboard-actions">

        <h2>My Account</h2>

        <a href="my-profile.php">My Profile</a>

        <a href="my-donations.php">My Donations</a>

        <a href="../public/campaigns.php">Browse Campaigns</a>

    </section>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
