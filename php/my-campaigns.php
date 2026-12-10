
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
$username = htmlspecialchars(
    $_SESSION["username"] ?? "Charity",
    ENT_QUOTES,
    "UTF-8"
);

// Get campaigns belonging to this charity account
$sql = "
    SELECT
        c.campaign_id,
        c.title,
        c.target_amount,
        c.raised_amount,
        c.end_date,
        c.status,
        ch.name AS charity_name
    FROM campaigns c
    INNER JOIN charities ch
        ON c.charity_id = ch.charity_id
    WHERE ch.user_id = :user_id
    ORDER BY c.campaign_id DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":user_id" => $userId
]);

$campaigns = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Campaigns - HopeFund</title>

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

<main class="my-campaigns-container">

    <h1>Manage My Campaigns</h1>

    <p>
        Welcome, <?php echo $username; ?>.
        View and monitor campaigns belonging to your assigned charities.
    </p>

    <div class="campaign-page-actions">
        <a href="create-campaign.php" class="campaign-create-btn">
            + Create New Campaign
        </a>

        <a href="charity_dashboard.php" class="campaign-back-btn">
            Back to Dashboard
        </a>
    </div>

    <?php if (count($campaigns) > 0): ?>

        <div class="campaign-table-wrapper">

            <table class="my-campaigns-table">

                <thead>
                    <tr>
                        <th>Campaign</th>
                        <th>Charity</th>
                        <th>Target Amount</th>
                        <th>Amount Raised</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($campaigns as $campaign): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($campaign["title"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($campaign["charity_name"]); ?>
                            </td>

                            <td>
                                <?php echo number_format((float) $campaign["target_amount"], 2); ?> RWF
                            </td>

                            <td>
                                <?php echo number_format((float) $campaign["raised_amount"], 2); ?> RWF
                            </td>

                            <td>
                                <?php echo htmlspecialchars($campaign["end_date"]); ?>
                            </td>

                            <td>
                                <span class="campaign-status status-<?php echo htmlspecialchars($campaign["status"]); ?>">
                                    <?php echo ucfirst(htmlspecialchars($campaign["status"])); ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="no-campaigns">
            <h2>No Campaigns Yet</h2>

            <p>
                You have not created any campaigns.
                Click the button below to get started.
            </p>

            <a href="create-campaign.php" class="campaign-create-btn">
                Create Campaign
            </a>
        </div>

    <?php endif; ?>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
