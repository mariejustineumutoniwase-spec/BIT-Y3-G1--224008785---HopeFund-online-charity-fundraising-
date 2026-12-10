
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Get campaign ID from URL
$campaignId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$campaignId || $campaignId <= 0) {
    header("Location: campaigns.php");
    exit();
}

// Retrieve campaign details, including uploaded image
try {
    $stmt = $pdo->prepare(
        "SELECT
            c.campaign_id,
            c.title,
            c.target_amount,
            c.raised_amount,
            c.end_date,
            c.status,
            c.image_path,
            ch.name AS charity_name
         FROM campaigns c
         JOIN charities ch ON c.charity_id = ch.charity_id
         WHERE c.campaign_id = :campaign_id
         AND c.status = 'approved'
         LIMIT 1"
    );

    $stmt->execute([
        ":campaign_id" => $campaignId
    ]);

    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit("Unable to load campaign details.");

}

if (!$campaign) {
    exit("Campaign not found or not available.");
}

// Determine campaign category and default image
$title = strtolower($campaign["title"]);

if (
    strpos($title, "education") !== false ||
    strpos($title, "school") !== false
) {

    $category = "education";
    $defaultImage = "../images/education.jpg";

    $description =
        "Help children from vulnerable families access quality education and learning materials.";

} elseif (
    strpos($title, "medical") !== false ||
    strpos($title, "health") !== false
) {

    $category = "health";
    $defaultImage = "../images/health.jpg";

    $description =
        "Help families who need support accessing essential medical services.";

} elseif (strpos($title, "food") !== false) {

    $category = "food";
    $defaultImage = "../images/food.jpg";

    $description =
        "Help provide food and basic necessities to vulnerable families.";

} else {

    $category = "general";
    $defaultImage = "../images/education.jpg";

    $description =
        "Support this fundraising campaign and help make a positive difference.";

}

// Load uploaded campaign image when available
$image = $defaultImage;

$uploadedImage = trim($campaign["image_path"] ?? "");

// Normalize the database path
$uploadedImage = str_replace("\\", "/", $uploadedImage);

// Only accept paths inside images/campaigns/
if (
    $uploadedImage !== "" &&
    strpos($uploadedImage, "images/campaigns/") === 0 &&
    strpos($uploadedImage, "..") === false
) {

    // Build the actual server-side file path
    $physicalImagePath = __DIR__ . "/../" . $uploadedImage;

    // Confirm that the uploaded image really exists
    if (is_file($physicalImagePath)) {

        // Correct browser path from the public folder
        $image = "../" . $uploadedImage;

    } else {

        error_log("Campaign image file not found: " . $physicalImagePath);

    }
}

// Calculate fundraising progress
$target = (float) $campaign["target_amount"];
$raised = (float) $campaign["raised_amount"];

$progress = $target > 0
    ? min(100, max(0, ($raised / $target) * 100))
    : 0;

// Check whether campaign deadline has passed
$isExpired = strtotime($campaign["end_date"]) < strtotime(date("Y-m-d"));

// Prepare safe output values
$campaignTitle = htmlspecialchars(
    $campaign["title"],
    ENT_QUOTES,
    "UTF-8"
);

$charityName = htmlspecialchars(
    $campaign["charity_name"],
    ENT_QUOTES,
    "UTF-8"
);

$safeImage = htmlspecialchars(
    $image,
    ENT_QUOTES,
    "UTF-8"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Campaign Details - HopeFund</title>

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

            <?php if (isset($_SESSION["user_id"])): ?>

                <?php if ($_SESSION["role"] === "donor"): ?>

                    <a href="../php/donor_dashboard.php"
                       class="login-btn">
                        Dashboard
                    </a>

                <?php elseif ($_SESSION["role"] === "charity"): ?>

                    <a href="../php/charity_dashboard.php"
                       class="login-btn">
                        Dashboard
                    </a>

                <?php elseif ($_SESSION["role"] === "admin"): ?>

                    <a href="../php/admin_dashboard.php"
                       class="login-btn">
                        Dashboard
                    </a>

                <?php endif; ?>

                <a href="../php/logout.php"
                   class="register-btn">
                    Logout
                </a>

            <?php else: ?>

                <a href="login.html" class="login-btn">
                    Login
                </a>

                <a href="register.html" class="register-btn">
                    Register
                </a>

            <?php endif; ?>

        </div>

    </nav>

</header>

<section class="details-section">

    <a href="campaigns.php" class="back-link">
        &larr; Back to Campaigns
    </a>

    <div class="details-container">

        <div class="details-image">

            <img
                id="detail-image"
                src="<?php echo $safeImage; ?>"
                alt="<?php echo $campaignTitle; ?>"
                onerror="this.onerror=null; this.src='<?php echo htmlspecialchars($defaultImage, ENT_QUOTES, 'UTF-8'); ?>';"
            >

        </div>

        <div class="details-content">

            <span class="category-tag">
                <?php echo htmlspecialchars(ucfirst($category)); ?>
            </span>

            <h1>
                <?php echo $campaignTitle; ?>
            </h1>

            <p>
                <?php echo htmlspecialchars($description, ENT_QUOTES, "UTF-8"); ?>
            </p>

            <div class="details-fundraising">

                <h2>
                    <?php echo number_format($raised, 0); ?> RWF
                </h2>

                <p>Amount Raised</p>

                <div class="progress-bar">

                    <div
                        class="progress"
                        style="width: <?php echo $progress; ?>%;">
                    </div>

                </div>

                <div class="details-amounts">

                    <span>
                        Target:
                        <?php echo number_format($target, 0); ?> RWF
                    </span>

                    <span>
                        <?php echo round($progress, 1); ?>%
                    </span>

                </div>

            </div>

            <div class="campaign-extra">

                <p>
                    <strong>Campaign deadline:</strong>
                    <?php echo htmlspecialchars($campaign["end_date"], ENT_QUOTES, "UTF-8"); ?>
                </p>

                <p>
                    <strong>Campaign status:</strong>
                    <?php echo $isExpired ? "Expired" : "Active"; ?>
                </p>

                <p>
                    <strong>Organized by:</strong>
                    <?php echo $charityName; ?>
                </p>

            </div>

            <?php if (
                isset($_SESSION["user_id"]) &&
                $_SESSION["role"] === "donor"
            ): ?>

                <?php if (!$isExpired): ?>

                    <a
                        href="../php/donate.php?id=<?php echo (int) $campaign["campaign_id"]; ?>"
                        class="donate-btn"
                    >
                        Donate Now
                    </a>

                <?php else: ?>

                    <p>
                        This campaign has expired and is no longer accepting donations.
                    </p>

                <?php endif; ?>

            <?php elseif (!isset($_SESSION["user_id"])): ?>

                <?php if (!$isExpired): ?>

                    <a href="login.html" class="donate-btn">
                        Login to Donate
                    </a>

                <?php else: ?>

                    <p>This campaign has expired.</p>

                <?php endif; ?>

            <?php else: ?>

                <p>Only donor accounts can make donations.</p>

            <?php endif; ?>

        </div>

    </div>

</section>

<footer>

    <h3>HopeFund</h3>

    <p>Email: info@hopefund.com</p>

    <p>Making the world a better place through giving.</p>

    <p>&copy; 2026 HopeFund. All rights reserved.</p>

</footer>

</body>
</html>
