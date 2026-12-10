
<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Only logged-in donors can make donations
if (!isset($_SESSION["user_id"])) {
    header("Location: login.html");
    exit();
}

if ($_SESSION["role"] !== "donor") {
    header("Location: campaigns.php");
    exit();
}

// Get campaign ID
$campaignId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$campaignId) {
    header("Location: campaigns.php");
    exit();
}

// Retrieve selected approved campaign
try {

    $stmt = $pdo->prepare(
        "SELECT campaign_id, title, target_amount, raised_amount, end_date
         FROM campaigns
         WHERE campaign_id = :campaign_id
         AND status = 'approved'
         LIMIT 1"
    );

    $stmt->execute(["campaign_id" => $campaignId]);

    $campaign = $stmt->fetch();

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit("Unable to load the selected campaign.");

}

if (!$campaign) {
    exit("Campaign not found or no longer available.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Make a Donation - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

<header>

    <nav class="navbar">

        <h2 class="logo">HopeFund</h2>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="campaigns.php">Campaigns</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

        <div class="nav-buttons">

            <a href="../php/donor_dashboard.php" class="login-btn">
                Dashboard
            </a>

            <a href="../php/logout.php" class="register-btn">
                Logout
            </a>

        </div>

    </nav>

</header>

<!-- Donation Form -->
<section class="form-section">

    <div class="form-card">

        <h1>Make a Donation</h1>

        <p>Support a cause and make a positive difference.</p>

        <form
            id="donation-form"
            action="../php/process-donation.php"
            method="POST"
        >

            <!-- Selected Campaign -->
            <label for="campaign-name">Selected Campaign</label>

            <input
                type="text"
                id="campaign-name"
                value="<?php echo htmlspecialchars($campaign["title"]); ?>"
                readonly
                required
            >

            <!-- Campaign database ID -->
            <input
                type="hidden"
                id="campaign-id"
                name="campaign_id"
                value="<?php echo (int) $campaign["campaign_id"]; ?>"
            >

            <!-- Donor Name -->
            <label for="donor-name">Your Name</label>

            <input
                type="text"
                id="donor-name"
                name="donor_name"
                value="<?php echo htmlspecialchars($_SESSION["username"] ?? ""); ?>"
                placeholder="Enter your name"
                minlength="2"
                maxlength="150"
                required
            >

            <!-- Donation Amount -->
            <label for="donation-amount">Donation Amount (RWF)</label>

            <input
                type="number"
                id="donation-amount"
                name="amount"
                placeholder="Enter amount"
                min="100"
                step="1"
                required
            >

            <button type="submit" class="main-btn">
                Submit Donation
            </button>

        </form>

        <a href="campaigns.php" class="back-link">
            Back to Campaigns
        </a>

    </div>

</section>

<footer>

    <h3>HopeFund</h3>

    <p>Making the world a better place through giving.</p>

    <p>&copy; 2026 HopeFund. All rights reserved.</p>

</footer>

</body>
</html>
