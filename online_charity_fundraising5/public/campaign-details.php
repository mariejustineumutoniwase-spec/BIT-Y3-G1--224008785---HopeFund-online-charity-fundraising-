
<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Get campaign ID
$campaignId = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$campaignId || $campaignId <= 0) {
    header("Location: campaigns.php");
    exit();
}

// Retrieve approved campaign and charity information
try {

    $stmt = $pdo->prepare(
        "SELECT
            c.campaign_id,
            c.title,
            c.target_amount,
            c.raised_amount,
            c.end_date,
            c.image_path,
            ch.name AS charity_name
         FROM campaigns c
         LEFT JOIN charities ch
            ON c.charity_id = ch.charity_id
         WHERE c.campaign_id = :campaign_id
           AND c.status = 'approved'
         LIMIT 1"
    );

    $stmt->execute([
        "campaign_id" => $campaignId
    ]);

    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit("Unable to load campaign details.");

}

if (!$campaign) {
    exit("Campaign not found or no longer available.");
}

// Campaign information
$title = htmlspecialchars($campaign["title"], ENT_QUOTES, "UTF-8");

$charityName = htmlspecialchars(
    $campaign["charity_name"] ?? "HopeFund Charity",
    ENT_QUOTES,
    "UTF-8"
);

$targetAmount = number_format((float) $campaign["target_amount"], 2);
$raisedAmount = number_format((float) $campaign["raised_amount"], 2);

$endDate = htmlspecialchars(
    $campaign["end_date"],
    ENT_QUOTES,
    "UTF-8"
);

// Calculate progress
$target = (float) $campaign["target_amount"];
$raised = (float) $campaign["raised_amount"];

$progress = $target > 0
    ? min(100, ($raised / $target) * 100)
    : 0;

// Campaign image
$uploadedImage = trim($campaign["image_path"] ?? "");
$uploadedImage = str_replace("\\", "/", $uploadedImage);

$image = null;

if (
    $uploadedImage !== "" &&
    strpos($uploadedImage, "images/campaigns/") === 0 &&
    strpos($uploadedImage, "..") === false
) {
    $image = "../" . $uploadedImage;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo $title; ?> - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>

        .details-section {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .details-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.1);
        }

        .details-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .details-placeholder {
            width: 100%;
            min-height: 250px;
            background: #e8f0ed;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #183b32;
        }

        .details-placeholder[hidden] {
            display: none !important;
        }

        .progress-container {
            background: #eeeeee;
            height: 15px;
            border-radius: 10px;
            overflow: hidden;
            margin: 15px 0;
        }

        .progress-bar {
            background: #15966c;
            height: 100%;
        }

        .donate-button {
            display: inline-block;
            background: #15966c;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        .donate-button:hover {
            background: #107653;
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
        }

    </style>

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
                    <a href="../php/donor_dashboard.php" class="login-btn">
                        Dashboard
                    </a>
                <?php endif; ?>

                <a href="../php/logout.php" class="register-btn">
                    Logout
                </a>

            <?php else: ?>

                <a href="login.html" class="login-btn">Login</a>
                <a href="register.html" class="register-btn">Register</a>

            <?php endif; ?>

        </div>

    </nav>

</header>

<section class="details-section">

    <div class="details-card">

        <h1><?php echo $title; ?></h1>

        <?php if ($image !== null): ?>

            <img
                src="<?php echo htmlspecialchars($image, ENT_QUOTES, "UTF-8"); ?>"
                alt="<?php echo $title; ?>"
                class="details-image"
                onerror="this.style.display='none'; this.nextElementSibling.hidden=false;"
            >

            <div class="details-placeholder" hidden>
                Campaign image unavailable
            </div>

        <?php else: ?>

            <div class="details-placeholder">
                No campaign image uploaded
            </div>

        <?php endif; ?>

        <p>
            <strong>Charity:</strong>
            <?php echo $charityName; ?>
        </p>

        <p>
            <strong>Target Amount:</strong>
            <?php echo $targetAmount; ?> RWF
        </p>

        <p>
            <strong>Amount Raised:</strong>
            <?php echo $raisedAmount; ?> RWF
        </p>

        <div class="progress-container">

            <div
                class="progress-bar"
                style="width: <?php echo $progress; ?>%;"
            ></div>

        </div>

        <p>
            <strong>Progress:</strong>
            <?php echo number_format($progress, 1); ?>%
        </p>

        <p>
            <strong>End Date:</strong>
            <?php echo $endDate; ?>
        </p>

        <?php if (
            isset($_SESSION["user_id"]) &&
            $_SESSION["role"] === "donor"
        ): ?>

            <a
                href="donate.php?id=<?php echo (int) $campaign["campaign_id"]; ?>"
                class="donate-button"
            >
                Donate Now
            </a>

        <?php elseif (!isset($_SESSION["user_id"])): ?>

            <a href="login.html" class="donate-button">
                Login to Donate
            </a>

        <?php else: ?>

            <p>Only donor accounts can make donations.</p>

        <?php endif; ?>

        <br>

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
