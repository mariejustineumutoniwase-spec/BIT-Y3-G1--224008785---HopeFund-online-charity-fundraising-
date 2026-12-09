
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Retrieve approved campaigns
try {

    $stmt = $pdo->query(
        "SELECT
            campaign_id,
            title,
            target_amount,
            raised_amount,
            end_date,
            image_path
         FROM campaigns
         WHERE status = 'approved'
         ORDER BY campaign_id DESC"
    );

    $campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit("Unable to load campaigns. Please try again later.");

}

// Determine campaign category
function getCampaignCategory($title) {

    $title = strtolower($title);

    if (
        strpos($title, "education") !== false ||
        strpos($title, "school") !== false
    ) {
        return "education";
    }

    if (
        strpos($title, "medical") !== false ||
        strpos($title, "health") !== false
    ) {
        return "health";
    }

    if (strpos($title, "food") !== false) {
        return "food";
    }

    return "general";
}

// Campaign descriptions
function getCampaignDescription($category) {

    $descriptions = [
        "education" => "Help children from vulnerable families access quality education and learning materials.",
        "health" => "Help families who need support accessing essential medical services.",
        "food" => "Help provide food and basic necessities to vulnerable families.",
        "general" => "Support this fundraising campaign and help make a positive difference."
    ];

    return $descriptions[$category] ?? $descriptions["general"];
}

// Safely obtain an uploaded campaign image
function getUploadedCampaignImage($imagePath) {

    $imagePath = trim($imagePath ?? "");
    $imagePath = str_replace("\\", "/", $imagePath);

    // Only allow files inside images/campaigns/
    if (
        $imagePath === "" ||
        strpos($imagePath, "images/campaigns/") !== 0 ||
        strpos($imagePath, "..") !== false
    ) {
        return null;
    }

    // Check that the actual file exists
    $physicalPath = __DIR__ . "/../" . $imagePath;

    if (!is_file($physicalPath)) {
        error_log("Campaign image not found: " . $physicalPath);
        return null;
    }

    // Browser path relative to the public folder
    return "../" . $imagePath;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Campaigns - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        .campaign-image-placeholder {
            width: 100%;
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8f2ed;
            color: #183b32;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .campaign-card > img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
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

                <?php elseif ($_SESSION["role"] === "charity"): ?>

                    <a href="../php/charity_dashboard.php" class="login-btn">
                        Dashboard
                    </a>

                <?php elseif ($_SESSION["role"] === "admin"): ?>

                    <a href="../php/admin_dashboard.php" class="login-btn">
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

<section class="campaign-banner">

    <h1>Make a Difference Today</h1>

    <p>
        Discover meaningful causes and support people
        who need your help.
    </p>

</section>

<section class="campaign-page">

    <h2>Explore Campaigns</h2>

    <p class="section-description">
        Find a cause that matters to you.
    </p>

    <div class="campaign-tools">

        <input
            type="search"
            id="campaign-search"
            placeholder="Search campaigns..."
        >

        <select id="category-filter">

            <option value="all">All Categories</option>
            <option value="education">Education</option>
            <option value="health">Health</option>
            <option value="food">Food</option>
            <option value="general">General</option>

        </select>

    </div>

    <div class="campaign-container" id="campaign-list">

        <?php if (count($campaigns) > 0): ?>

            <?php foreach ($campaigns as $campaign): ?>

                <?php

                    $category = getCampaignCategory($campaign["title"]);

                    $description = getCampaignDescription($category);

                    $image = getUploadedCampaignImage(
                        $campaign["image_path"]
                    );

                    $target = (float) $campaign["target_amount"];
                    $raised = (float) $campaign["raised_amount"];

                    $progress = $target > 0
                        ? min(100, max(0, ($raised / $target) * 100))
                        : 0;

                ?>

                <div
                    class="campaign-card"
                    data-category="<?php echo htmlspecialchars($category, ENT_QUOTES, "UTF-8"); ?>"
                >

                    <?php if ($image !== null): ?>

                        <img
                            src="<?php echo htmlspecialchars($image, ENT_QUOTES, "UTF-8"); ?>"
                            alt="<?php echo htmlspecialchars($campaign["title"], ENT_QUOTES, "UTF-8"); ?>"
                            onerror="this.style.display='none'; this.nextElementSibling.hidden=false;"
                        >

                       

                    <?php else: ?>

                        <div class="campaign-image-placeholder">
                            <?php echo htmlspecialchars(ucfirst($category), ENT_QUOTES, "UTF-8"); ?>
                            Campaign
                        </div>

                    <?php endif; ?>

                    <div class="campaign-info">

                        <span class="category-tag">
                            <?php echo htmlspecialchars(ucfirst($category), ENT_QUOTES, "UTF-8"); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($campaign["title"], ENT_QUOTES, "UTF-8"); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($description, ENT_QUOTES, "UTF-8"); ?>
                        </p>

                        <div class="fundraising-details">

                            <p>
                                <strong>Raised:</strong>
                                <?php echo number_format($raised, 0); ?> RWF
                            </p>

                            <p>
                                <strong>Target:</strong>
                                <?php echo number_format($target, 0); ?> RWF
                            </p>

                            <p>
                                <strong>End Date:</strong>
                                <?php echo htmlspecialchars($campaign["end_date"], ENT_QUOTES, "UTF-8"); ?>
                            </p>

                        </div>

                        <div class="progress-bar">

                            <div
                                class="progress"
                                style="width: <?php echo $progress; ?>%;"
                            ></div>

                        </div>

                        <p class="progress-text">
                            <?php echo round($progress, 1); ?>% of target reached
                        </p>

                        <a
                            href="campaign-details.php?id=<?php echo (int) $campaign["campaign_id"]; ?>"
                            class="donate-btn"
                        >
                            View Details
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="no-campaigns">
                No approved campaigns are available at the moment.
            </p>

        <?php endif; ?>

    </div>

    <p id="no-campaigns" class="no-campaigns" hidden>
        No campaigns found. Try another search.
    </p>

</section>

<footer>

    <h3>HopeFund</h3>

    <p>Email: info@hopefund.com</p>

    <p>Making the world a better place through giving.</p>

    <p>&copy; 2026 HopeFund. All rights reserved.</p>

</footer>

<script src="../js/campaigns.js"></script>

</body>
</html>
