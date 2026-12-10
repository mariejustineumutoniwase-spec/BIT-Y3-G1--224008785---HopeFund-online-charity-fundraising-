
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

// Get donation information for campaigns belonging to assigned charities
$sql = "
    SELECT
        d.donation_id,
        d.donor_name,
        d.amount,
        d.donated_at,
        c.title AS campaign_title,
        ch.name AS charity_name
    FROM donations d
    INNER JOIN campaigns c
        ON d.campaign_id = c.campaign_id
    INNER JOIN charities ch
        ON c.charity_id = ch.charity_id
    WHERE ch.user_id = :user_id
    ORDER BY d.donated_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":user_id" => $userId
]);

$donations = $stmt->fetchAll();

// Calculate donation statistics
$totalDonations = count($donations);
$totalAmount = 0;

foreach ($donations as $donation) {
    $totalAmount += (float) $donation["amount"];
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Donations - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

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
            <a href="charity_dashboard.php" class="login-btn">Dashboard</a>
            <a href="logout.php" class="register-btn">Logout</a>
        </div>

    </nav>
</header>

<main class="charity-donations-container">

    <h1>Donations Received</h1>

    <p>
        View contributions received by campaigns belonging
        to your assigned charities.
    </p>

    <section class="donation-summary">

        <div class="donation-summary-card">
            <h3>Total Donations</h3>
            <p><?php echo $totalDonations; ?></p>
        </div>

        <div class="donation-summary-card">
            <h3>Total Amount Received</h3>
            <p><?php echo number_format($totalAmount, 2); ?> RWF</p>
        </div>

    </section>

    <section class="donation-history">

        <h2>Donation History</h2>

        <?php if ($totalDonations > 0): ?>

            <div class="donation-table-wrapper">

                <table class="charity-donations-table">

                    <thead>
                        <tr>
                            <th>Donor Name</th>
                            <th>Campaign</th>
                            <th>Charity</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($donations as $donation): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($donation["donor_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($donation["campaign_title"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($donation["charity_name"]); ?>
                                </td>

                                <td>
                                    <?php echo number_format((float) $donation["amount"], 2); ?> RWF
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

            <div class="no-donations">
                <h3>No Donations Yet</h3>

                <p>
                    Your campaigns have not received any donations yet.
                    Donations will appear here when they are recorded.
                </p>
            </div>

        <?php endif; ?>

    </section>

    <div class="donation-back">
        <a href="charity_dashboard.php">
            Back to Charity Dashboard
        </a>
    </div>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
