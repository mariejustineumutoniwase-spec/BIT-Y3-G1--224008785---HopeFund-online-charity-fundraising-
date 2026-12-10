
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "charity"
) {
    header("Location: ../public/login.html");
    exit();
}

$userId = (int) $_SESSION["user_id"];
$errors = [];

$success = $_SESSION["success_message"] ?? "";
unset($_SESSION["success_message"]);

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$charityStmt = $pdo->prepare("
    SELECT charity_id, name
    FROM charities
    WHERE user_id = :user_id
    ORDER BY name
");
$charityStmt->execute([":user_id" => $userId]);
$charities = $charityStmt->fetchAll();

$charityId = "";
$title = "";
$targetAmount = "";
$endDate = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $charityId = (int) ($_POST["charity_id"] ?? 0);
    $title = trim($_POST["title"] ?? "");
    $targetAmount = trim($_POST["target_amount"] ?? "");
    $endDate = trim($_POST["end_date"] ?? "");

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $errors[] = "Invalid form submission. Please refresh and try again.";
    }

    $ownershipStmt = $pdo->prepare("
        SELECT charity_id
        FROM charities
        WHERE charity_id = :charity_id
        AND user_id = :user_id
    ");
    $ownershipStmt->execute([
        ":charity_id" => $charityId,
        ":user_id" => $userId
    ]);

    if (!$ownershipStmt->fetch()) {
        $errors[] = "Please select a valid charity assigned to your account.";
    }

    if (strlen($title) < 5 || strlen($title) > 200) {
        $errors[] = "Campaign title must contain between 5 and 200 characters.";
    }

    if (
        !is_numeric($targetAmount) ||
        (float) $targetAmount <= 0 ||
        (float) $targetAmount > 9999999999.99
    ) {
        $errors[] = "Please enter a valid fundraising target amount.";
    }

    $dateObject = DateTime::createFromFormat("!Y-m-d", $endDate);

    if (
        !$dateObject ||
        $dateObject->format("Y-m-d") !== $endDate ||
        $endDate < date("Y-m-d")
    ) {
        $errors[] = "Please select a valid campaign deadline that is today or later.";
    }

    // Validate uploaded image (optional)
    $imagePath = null;
    $uploadedFile = $_FILES["campaign_image"] ?? null;

    if (
        $uploadedFile &&
        $uploadedFile["error"] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($uploadedFile["error"] !== UPLOAD_ERR_OK) {
            $errors[] = "There was a problem uploading the image.";
        } elseif ($uploadedFile["size"] > 5 * 1024 * 1024) {
            $errors[] = "Image size must not exceed 5 MB.";
        } else {
            $allowedTypes = [
                "image/jpeg" => "jpg",
                "image/png" => "png",
                "image/webp" => "webp"
            ];

            $fileInfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $fileInfo->file($uploadedFile["tmp_name"]);

            if (!isset($allowedTypes[$mimeType])) {
                $errors[] = "Only JPG, PNG, and WEBP images are allowed.";
            } elseif (getimagesize($uploadedFile["tmp_name"]) === false) {
                $errors[] = "The selected file is not a valid image.";
            } else {
                $extension = $allowedTypes[$mimeType];
                $imageName = bin2hex(random_bytes(16)) . "." . $extension;

                $uploadDirectory = __DIR__ . "/../images/campaigns/";

                if (!is_dir($uploadDirectory)) {
                    $errors[] = "Campaign image folder was not found. Please contact the administrator.";
                } elseif (!is_writable($uploadDirectory)) {
                    $errors[] = "Campaign image folder is not writable.";
                } else {
                    $imagePath = "images/campaigns/" . $imageName;
                }
            }
        }
    }

    if (empty($errors)) {
        try {
            if ($imagePath !== null) {
                $destination = __DIR__ . "/../" . $imagePath;

                if (!move_uploaded_file($uploadedFile["tmp_name"], $destination)) {
                    throw new RuntimeException("Image upload failed.");
                }
            }

            try {
                $insertStmt = $pdo->prepare("
                    INSERT INTO campaigns
                    (
                        charity_id,
                        title,
                        target_amount,
                        raised_amount,
                        end_date,
                        status,
                        image_path
                    )
                    VALUES
                    (
                        :charity_id,
                        :title,
                        :target_amount,
                        0,
                        :end_date,
                        'pending',
                        :image_path
                    )
                ");

                $insertStmt->execute([
                    ":charity_id" => $charityId,
                    ":title" => $title,
                    ":target_amount" => $targetAmount,
                    ":end_date" => $endDate,
                    ":image_path" => $imagePath
                ]);

            } catch (Throwable $e) {
                if ($imagePath !== null && isset($destination) && file_exists($destination)) {
                    unlink($destination);
                }
                throw $e;
            }

            $_SESSION["success_message"] =
                "Your campaign has been submitted successfully. It is waiting for admin approval.";

            $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

            header("Location: create-campaign.php");
            exit();

        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = "Unable to submit your campaign. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Campaign - HopeFund</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="charity-dashboard-page">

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

<main class="form-section">
    <div class="form-card">

        <h1>Create a Campaign</h1>

        <p>
            Complete the form below to submit a new fundraising campaign.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="campaign-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($success !== ""): ?>
            <div class="campaign-success">
                <p><?php echo htmlspecialchars($success); ?></p>
            </div>
        <?php endif; ?>

        <?php if (empty($charities)): ?>

            <p>You do not have any charities assigned to your account. Please contact the administrator.</p>

        <?php else: ?>

            <form method="POST" action="create-campaign.php" enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>"
                >

                <div class="form-group">
                    <label for="charity_id">Select Charity</label>

                    <select id="charity_id" name="charity_id" required>
                        <option value="">Choose your charity</option>

                        <?php foreach ($charities as $charity): ?>
                            <option
                                value="<?php echo (int) $charity["charity_id"]; ?>"
                                <?php echo ((string) $charityId === (string) $charity["charity_id"]) ? "selected" : ""; ?>
                            >
                                <?php echo htmlspecialchars($charity["name"]); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title">Campaign Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Enter campaign title"
                        minlength="5"
                        maxlength="200"
                        value="<?php echo htmlspecialchars($title); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="target_amount">Target Amount (RWF)</label>
                    <input
                        type="number"
                        id="target_amount"
                        name="target_amount"
                        placeholder="Enter target amount"
                        min="1"
                        step="0.01"
                        value="<?php echo htmlspecialchars($targetAmount); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="end_date">Campaign Deadline</label>
                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        min="<?php echo date("Y-m-d"); ?>"
                        value="<?php echo htmlspecialchars($endDate); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="campaign_image">Campaign Image (Optional)</label>
                    <input
                        type="file"
                        id="campaign_image"
                        name="campaign_image"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >
                    <small>Choose a JPG, PNG, or WEBP image. Maximum size: 5 MB.</small>
                </div>

                <button type="submit" class="main-btn">
                    Submit Campaign
                </button>

            </form>

        <?php endif; ?>

        <p class="back-dashboard">
            <a href="charity_dashboard.php">Back to Charity Dashboard</a>
        </p>

    </div>
</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
