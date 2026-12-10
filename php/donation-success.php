
<?php
session_start();

// Require a logged-in donor
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "donor"
) {
    header("Location: ../public/login.html");
    exit();
}

// Retrieve donation success information
if (!isset($_SESSION["donation_success"])) {
    header("Location: ../public/campaigns.php");
    exit();
}

$donation = $_SESSION["donation_success"];

// Remove the success information after displaying it
unset($_SESSION["donation_success"]);

$donorName = htmlspecialchars($donation["donor_name"]);
$amount = number_format((float) $donation["amount"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Successful - HopeFund</title>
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
            <a href="logout.php" class="login-btn">Logout</a>
        </div>
    </nav>
</header>

<main class="form-section">
    <div class="form-card donation-success">

        <h1>Donation Recorded Successfully!</h1>

        <p>Thank you for supporting HopeFund, <?php echo $donorName; ?>.</p>

        <p>Your demonstration donation has been saved successfully.</p>

        <p>
            <strong>Donation Amount:</strong>
            <?php echo $amount; ?> RWF
        </p>

        <a href="../public/campaigns.php" class="main-btn">
            Back to Campaigns
        </a>

        <a href="donor_dashboard.php" class="back-link">
            Go to Dashboard
        </a>

    </div>
</main>

<footer>
    <h3>HopeFund</h3>
    <p>Making the world a better place through giving.</p>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
