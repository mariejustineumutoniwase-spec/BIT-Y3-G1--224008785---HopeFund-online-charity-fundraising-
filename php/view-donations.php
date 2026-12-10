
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

try {

    // Retrieve donation records and campaign information
    $stmt = $pdo->query(
        "SELECT
            d.donation_id,
            d.donor_name,
            c.title AS campaign_title,
            d.amount,
            d.donated_at
         FROM donations d
         LEFT JOIN campaigns c
            ON d.campaign_id = c.campaign_id
         ORDER BY d.donation_id DESC"
    );

    $donations = $stmt->fetchAll();

    // Calculate total donation amount
    $totalAmount = $pdo->query(
        "SELECT COALESCE(SUM(amount), 0) FROM donations"
    )->fetchColumn();

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit("Unable to load donation information.");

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

<main class="view-donations-page">

    <h1>View Donations</h1>

    <p class="donations-description">
        Monitor donations made to fundraising campaigns on HopeFund.
    </p>

    <section class="donations-summary">

        <h3>Total Amount Donated</h3>

        <p>
            RWF <?php echo number_format((float)$totalAmount, 2); ?>
        </p>

        <h3>Total Donation Records</h3>

        <p><?php echo count($donations); ?></p>

    </section>

    <div class="admin-donations-table-container">

        <table class="admin-donations-table">

            <thead>

                <tr>
                    <th>Donation ID</th>
                    <th>Donor Name</th>
                    <th>Campaign</th>
                    <th>Amount (RWF)</th>
                    <th>Donation Date</th>
                </tr>

            </thead>

            <tbody>

                <?php if (count($donations) > 0): ?>

                    <?php foreach ($donations as $donation): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars((string)$donation["donation_id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($donation["donor_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($donation["campaign_title"] ?? "Unknown Campaign"); ?>
                            </td>

                            <td>
                                <?php echo number_format((float)$donation["amount"], 2); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($donation["donated_at"]); ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">No donations have been recorded yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <a href="admin_dashboard.php" class="main-btn donations-back-btn">
        Back to Dashboard
    </a>

</main>

<footer>

    <p>&copy; 2026 HopeFund. All rights reserved.</p>

</footer>

</body>
</html>
