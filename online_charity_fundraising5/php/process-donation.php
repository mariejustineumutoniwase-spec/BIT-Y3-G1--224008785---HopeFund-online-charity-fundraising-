
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Only logged-in donors can process donations
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "donor"
) {
    header("Location: ../public/login.html");
    exit();
}

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../public/campaigns.php");
    exit();
}

// Get donation information
$campaignId = filter_input(INPUT_POST, "campaign_id", FILTER_VALIDATE_INT);
$donorName = trim($_POST["donor_name"] ?? "");
$amount = filter_input(INPUT_POST, "amount", FILTER_VALIDATE_INT);

// Validate the submitted information
if (
    !$campaignId ||
    $donorName === "" ||
    strlen($donorName) < 2 ||
    strlen($donorName) > 150 ||
    !$amount ||
    $amount < 100
) {
    exit("Invalid donation information. Please go back and try again.");
}

try {

    $pdo->beginTransaction();

    // Check that the campaign exists and is approved
    $checkCampaign = $pdo->prepare(
        "SELECT campaign_id
         FROM campaigns
         WHERE campaign_id = :campaign_id
         AND status = 'approved'
         LIMIT 1
         FOR UPDATE"
    );

    $checkCampaign->execute([
        ":campaign_id" => $campaignId
    ]);

    $campaign = $checkCampaign->fetch();

    if (!$campaign) {
        $pdo->rollBack();
        exit("This campaign does not exist or is not available for donations.");
    }

    // Save the donation
    $insertDonation = $pdo->prepare(
        "INSERT INTO donations
        (user_id, campaign_id, donor_name, amount)
        VALUES
        (:user_id, :campaign_id, :donor_name, :amount)"
    );

    $insertDonation->execute([
        ":user_id" => $_SESSION["user_id"],
        ":campaign_id" => $campaignId,
        ":donor_name" => $donorName,
        ":amount" => $amount
    ]);

    // Update the campaign's raised amount
    $updateCampaign = $pdo->prepare(
        "UPDATE campaigns
         SET raised_amount = raised_amount + :amount
         WHERE campaign_id = :campaign_id
         AND status = 'approved'"
    );

    $updateCampaign->execute([
        ":amount" => $amount,
        ":campaign_id" => $campaignId
    ]);

    // Save both operations together
    $pdo->commit();

    // Store success information for the next page
    $_SESSION["donation_success"] = [
        "donor_name" => $donorName,
        "amount" => $amount
    ];

    // Redirect to the success page
    header("Location: donation-success.php");
    exit();

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    exit("Donation could not be recorded. Please try again.");
}
?>
