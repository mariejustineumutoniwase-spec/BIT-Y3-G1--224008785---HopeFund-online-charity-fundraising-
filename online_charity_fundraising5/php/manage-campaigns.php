
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Protect admin page
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../public/login.html");
    exit();
}

// Create CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_token"];
$message = "";

// Handle campaign actions
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        $_SESSION["campaign_message"] = "Invalid request. Please try again.";
        header("Location: manage-campaigns.php");
        exit();
    }

    $action = $_POST["action"] ?? "";
    $campaignId = (int) ($_POST["campaign_id"] ?? 0);

    try {

        // APPROVE CAMPAIGN
        if ($action === "approve" && $campaignId > 0) {

            $stmt = $pdo->prepare(
                "UPDATE campaigns
                 SET status = 'approved'
                 WHERE campaign_id = ?"
            );

            $stmt->execute([$campaignId]);

            $_SESSION["campaign_message"] = "Campaign approved successfully.";
        }

        // REJECT CAMPAIGN
        elseif ($action === "reject" && $campaignId > 0) {

            $stmt = $pdo->prepare(
                "UPDATE campaigns
                 SET status = 'rejected'
                 WHERE campaign_id = ?"
            );

            $stmt->execute([$campaignId]);

            $_SESSION["campaign_message"] = "Campaign rejected successfully.";
        }

        // EDIT CAMPAIGN AND UPLOAD IMAGE
        elseif ($action === "edit" && $campaignId > 0) {

            $title = trim($_POST["title"] ?? "");
            $targetAmount = $_POST["target_amount"] ?? "";
            $endDate = trim($_POST["end_date"] ?? "");

            if (
                $title === "" ||
                strlen($title) > 150 ||
                !is_numeric($targetAmount) ||
                (float) $targetAmount <= 0 ||
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)
            ) {
                throw new Exception("Please enter valid campaign information.");
            }

            $date = DateTime::createFromFormat("Y-m-d", $endDate);

            if (!$date || $date->format("Y-m-d") !== $endDate) {
                throw new Exception("Please enter a valid campaign deadline.");
            }

            // Get existing campaign image
            $stmt = $pdo->prepare(
                "SELECT image_path
                 FROM campaigns
                 WHERE campaign_id = ?"
            );

            $stmt->execute([$campaignId]);
            $campaign = $stmt->fetch();

            if (!$campaign) {
                throw new Exception("Campaign not found.");
            }

            $oldImage = $campaign["image_path"] ?? null;
            $imagePath = $oldImage;
            $newImageFullPath = null;

            // Check for a new uploaded image
            if (
                isset($_FILES["campaign_image"]) &&
                $_FILES["campaign_image"]["error"] !== UPLOAD_ERR_NO_FILE
            ) {

                $file = $_FILES["campaign_image"];

                if ($file["error"] !== UPLOAD_ERR_OK) {
                    throw new Exception("Image upload failed. Please try again.");
                }

                if ($file["size"] > 5 * 1024 * 1024) {
                    throw new Exception("Image must not exceed 5 MB.");
                }

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mimeType = $finfo->file($file["tmp_name"]);

                $allowedTypes = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                if (
                    !isset($allowedTypes[$mimeType]) ||
                    !getimagesize($file["tmp_name"])
                ) {
                    throw new Exception(
                        "Only JPG, PNG and WEBP images are allowed."
                    );
                }

                $uploadDirectory = __DIR__ . "/../images/campaigns/";

                if (!is_dir($uploadDirectory)) {
                    if (!mkdir($uploadDirectory, 0755, true)) {
                        throw new Exception("Could not create image folder.");
                    }
                }

                $fileName = bin2hex(random_bytes(16))
                    . "." . $allowedTypes[$mimeType];

                $newImageFullPath = $uploadDirectory . $fileName;

                if (!move_uploaded_file($file["tmp_name"], $newImageFullPath)) {
                    throw new Exception("Could not save the uploaded image.");
                }

                $imagePath = "images/campaigns/" . $fileName;
            }

            try {

                $stmt = $pdo->prepare(
                    "UPDATE campaigns
                     SET title = ?,
                         target_amount = ?,
                         end_date = ?,
                         image_path = ?
                     WHERE campaign_id = ?"
                );

                $stmt->execute([
                    $title,
                    $targetAmount,
                    $endDate,
                    $imagePath,
                    $campaignId
                ]);

            } catch (Throwable $e) {

                // Remove new image if database update fails
                if ($newImageFullPath && file_exists($newImageFullPath)) {
                    unlink($newImageFullPath);
                }

                throw $e;
            }

            // Remove old image after successful replacement
            if (
                $newImageFullPath &&
                !empty($oldImage) &&
                strpos($oldImage, "images/campaigns/") === 0
            ) {

                $oldImageFullPath = __DIR__ . "/../" . $oldImage;

                if (
                    is_file($oldImageFullPath) &&
                    realpath(dirname($oldImageFullPath)) ===
                    realpath(__DIR__ . "/../images/campaigns")
                ) {
                    unlink($oldImageFullPath);
                }
            }

            $_SESSION["campaign_message"] =
                "Campaign updated successfully.";
        }

        // DELETE CAMPAIGN
        elseif ($action === "delete" && $campaignId > 0) {

            $stmt = $pdo->prepare(
                "SELECT COUNT(*)
                 FROM donations
                 WHERE campaign_id = ?"
            );

            $stmt->execute([$campaignId]);
            $donationCount = (int) $stmt->fetchColumn();

            if ($donationCount > 0) {

                $_SESSION["campaign_message"] =
                    "This campaign cannot be deleted because it has donations.";

            } else {

                $stmt = $pdo->prepare(
                    "SELECT image_path
                     FROM campaigns
                     WHERE campaign_id = ?"
                );

                $stmt->execute([$campaignId]);
                $campaign = $stmt->fetch();

                $stmt = $pdo->prepare(
                    "DELETE FROM campaigns
                     WHERE campaign_id = ?"
                );

                $stmt->execute([$campaignId]);

                // Remove campaign image after successful deletion
                if (
                    $campaign &&
                    !empty($campaign["image_path"]) &&
                    strpos($campaign["image_path"], "images/campaigns/") === 0
                ) {

                    $imageFullPath = __DIR__ . "/../" .
                        $campaign["image_path"];

                    if (
                        is_file($imageFullPath) &&
                        realpath(dirname($imageFullPath)) ===
                        realpath(__DIR__ . "/../images/campaigns")
                    ) {
                        unlink($imageFullPath);
                    }
                }

                $_SESSION["campaign_message"] =
                    "Campaign deleted successfully.";
            }

        } else {

            $_SESSION["campaign_message"] = "Invalid campaign action.";
        }

    } catch (Throwable $e) {

        error_log($e->getMessage());

        $_SESSION["campaign_message"] = $e->getMessage();
    }

    // Prevent duplicate submission on refresh
    header("Location: manage-campaigns.php");
    exit();
}

// Display message after redirect
if (isset($_SESSION["campaign_message"])) {
    $message = $_SESSION["campaign_message"];
    unset($_SESSION["campaign_message"]);
}

// Get all campaigns and their charity names
// FIXED: charity name comes from charities.name
$stmt = $pdo->query(
    "SELECT
        campaigns.campaign_id,
        campaigns.title,
        charities.name AS charity_name,
        campaigns.target_amount,
        campaigns.raised_amount,
        campaigns.end_date,
        campaigns.status,
        campaigns.image_path
     FROM campaigns
     INNER JOIN charities
        ON campaigns.charity_id = charities.charity_id
     ORDER BY campaigns.campaign_id DESC"
);

$campaigns = $stmt->fetchAll();

$username = htmlspecialchars(
    $_SESSION["username"] ?? "Admin",
    ENT_QUOTES,
    "UTF-8"
);

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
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

        <ul>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="manage-users.php">Manage Users</a></li>
            <li><a href="manage-charities.php">Manage Charities</a></li>
            <li><a href="manage-campaigns.php">Manage Campaigns</a></li>
            <li><a href="admin-reports.php">Reports</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>

    </nav>
</header>

<main class="report-container">

    <h1>Manage Campaigns</h1>

    <p>Welcome, <?php echo $username; ?>.</p>

    <?php if ($message !== ""): ?>

        <p class="success-message">
            <?php echo e($message); ?>
        </p>

    <?php endif; ?>

    <h2>Campaign List</h2>

    <div class="table-responsive">

        <table class="report-table">

            <thead>
                <tr>
                    <th>Image</th>
                    <th>Campaign</th>
                    <th>Charity</th>
                    <th>Target Amount</th>
                    <th>Raised Amount</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($campaigns)): ?>

                <tr>
                    <td colspan="8">No campaigns found.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($campaigns as $campaign): ?>

                    <tr>

                        <td>

                            <?php if (!empty($campaign["image_path"])): ?>

                                <img
                                    src="../<?php echo e(ltrim($campaign["image_path"], "/\\")); ?>"
                                    alt="Campaign image"
                                    class="campaign-admin-image"
                                    onerror="this.style.display='none';"
                                >

                            <?php else: ?>

                                <span>No image</span>

                            <?php endif; ?>

                        </td>

                        <td><?php echo e($campaign["title"]); ?></td>

                        <td><?php echo e($campaign["charity_name"]); ?></td>

                        <td>
                            <?php echo number_format((float) $campaign["target_amount"]); ?>
                            RWF
                        </td>

                        <td>
                            <?php echo number_format((float) $campaign["raised_amount"]); ?>
                            RWF
                        </td>

                        <td><?php echo e($campaign["end_date"]); ?></td>

                        <td><?php echo e(ucfirst($campaign["status"])); ?></td>

                        <td>

                            <div class="campaign-admin-actions">

                                <?php if ($campaign["status"] === "pending"): ?>

                                    <form method="POST">

                                        <input type="hidden" name="csrf_token"
                                               value="<?php echo e($csrfToken); ?>">

                                        <input type="hidden" name="campaign_id"
                                               value="<?php echo (int) $campaign["campaign_id"]; ?>">

                                        <input type="hidden" name="action"
                                               value="approve">

                                        <button type="submit">Approve</button>

                                    </form>

                                    <form method="POST">

                                        <input type="hidden" name="csrf_token"
                                               value="<?php echo e($csrfToken); ?>">

                                        <input type="hidden" name="campaign_id"
                                               value="<?php echo (int) $campaign["campaign_id"]; ?>">

                                        <input type="hidden" name="action"
                                               value="reject">

                                        <button type="submit">Reject</button>

                                    </form>

                                <?php endif; ?>

                                <button
                                    type="button"
                                    onclick='openCampaignEdit(
                                        <?php echo (int) $campaign["campaign_id"]; ?>,
                                        <?php echo json_encode($campaign["title"]); ?>,
                                        <?php echo json_encode($campaign["target_amount"]); ?>,
                                        <?php echo json_encode($campaign["end_date"]); ?>
                                    )'
                                >
                                    Edit
                                </button>

                                <form
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this campaign?');"
                                >

                                    <input type="hidden" name="csrf_token"
                                           value="<?php echo e($csrfToken); ?>">

                                    <input type="hidden" name="campaign_id"
                                           value="<?php echo (int) $campaign["campaign_id"]; ?>">

                                    <input type="hidden" name="action"
                                           value="delete">

                                    <button type="submit">Delete</button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

    <!-- EDIT CAMPAIGN SECTION -->

    <section id="campaign-edit-section" hidden>

        <h2>Edit Campaign</h2>

        <form
            method="POST"
            enctype="multipart/form-data"
            class="campaign-edit-form"
        >

            <input type="hidden" name="csrf_token"
                   value="<?php echo e($csrfToken); ?>">

            <input type="hidden" name="action" value="edit">

            <input type="hidden" name="campaign_id"
                   id="edit-campaign-id">

            <label for="edit-title">Campaign Title</label>

            <input
                type="text"
                name="title"
                id="edit-title"
                maxlength="150"
                required
            >

            <label for="edit-target">Target Amount (RWF)</label>

            <input
                type="number"
                name="target_amount"
                id="edit-target"
                min="1"
                step="1"
                required
            >

            <label for="edit-end-date">End Date</label>

            <input
                type="date"
                name="end_date"
                id="edit-end-date"
                required
            >

            <label for="campaign-image">
                Upload or Replace Campaign Image
            </label>

            <input
                type="file"
                name="campaign_image"
                id="campaign-image"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >

            <p>Allowed formats: JPG, PNG and WEBP. Maximum size: 5 MB.</p>

            <p>Leave this field empty to keep the existing image.</p>

            <button type="submit">Save Changes</button>

            <button type="button" onclick="closeCampaignEdit()">
                Cancel
            </button>

        </form>

    </section>

</main>

<footer>
    <p>HopeFund - Online Charity Fundraising System</p>
</footer>

<script>

function openCampaignEdit(id, title, target, endDate) {

    document.getElementById("edit-campaign-id").value = id;

    document.getElementById("edit-title").value = title;

    document.getElementById("edit-target").value = target;

    document.getElementById("edit-end-date").value = endDate;

    document.getElementById("campaign-image").value = "";

    const section = document.getElementById("campaign-edit-section");

    section.hidden = false;

    section.scrollIntoView({ behavior: "smooth" });
}

function closeCampaignEdit() {

    document.getElementById("campaign-edit-section").hidden = true;

}

</script>

</body>
</html>
