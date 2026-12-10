
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Protect the page: only logged-in donors can access it
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "donor"
) {
    header("Location: ../public/login.html");
    exit();
}

$userId = $_SESSION["user_id"];

// Get the donor's donations and campaign names
$stmt = $pdo->prepare(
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

$stmt->execute([":user_id" => $userId]);
$donations = $stmt->fetchAll();

// Calculate total donated
$totalStmt = $pdo->prepare(
    "SELECT COALESCE(SUM(amount), 0)
     FROM donations
     WHERE user_id = :user_id"
);

$totalStmt->execute([":user_id" => $userId]);
$totalAmount = $totalStmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Donations - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header>
    <nav class="navbar">
        <h2 class="logo">HopeFund</h2>

        <ul class="nav-links">
            <li><a href="../public/index.html">Home</a></li>
            <li><a href="../public/campaigns.php">Campaigns</a></li>
            <li><a href="donor_dashboard.php">Dashboard</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="logout.php" class="login-btn">Logout</a>
        </div>
    </nav>
</header>

<main class="donor-dashboard">

    <section class="donation-history">

        <h1>My Donations</h1>

        <p>Here you can view your donation history.</p>

        <h3>
            Total Amount Donated:
            <?php echo number_format((float)$totalAmount); ?> RWF
        </h3>

        <?php if (count($donations) > 0): ?>

            <div class="donation-table-container">

                <table class="donation-table">

                    <thead>
                        <tr>
                            <th>Campaign</th>
                            <th>Donor Name</th>
                            <th>Amount (RWF)</th>
                            <th>Donation Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($donations as $donation): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($donation["campaign_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($donation["donor_name"]); ?>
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

        <br><br>

        <a href="donor_dashboard.php" class="main-btn">
            Back to Dashboard
        </a>

    </section>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
