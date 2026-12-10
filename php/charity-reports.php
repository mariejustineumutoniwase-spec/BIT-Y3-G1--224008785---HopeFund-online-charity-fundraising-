
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Charity access protection
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "charity"
) {
    header("Location: ../public/login.html");
    exit();
}

$userId = (int) $_SESSION["user_id"];

// Get charity campaign and donation records
try {

    $sql = "
        SELECT
            c.campaign_id,
            c.title,
            c.target_amount,
            c.raised_amount,
            c.end_date,
            d.donor_name,
            d.amount,
            d.donated_at
        FROM campaigns c
        INNER JOIN charities ch
            ON c.charity_id = ch.charity_id
        LEFT JOIN donations d
            ON c.campaign_id = d.campaign_id
        WHERE ch.user_id = :user_id
        ORDER BY c.campaign_id DESC, d.donated_at DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["user_id" => $userId]);

    $reports = $stmt->fetchAll();

    // Campaign summary
    $summaryStmt = $pdo->prepare("
        SELECT
            COUNT(c.campaign_id) AS total_campaigns,
            COALESCE(SUM(c.target_amount), 0) AS total_target,
            COALESCE(SUM(c.raised_amount), 0) AS total_raised
        FROM campaigns c
        INNER JOIN charities ch
            ON c.charity_id = ch.charity_id
        WHERE ch.user_id = :user_id
    ");

    $summaryStmt->execute(["user_id" => $userId]);
    $summary = $summaryStmt->fetch();

    // Donation summary
    $donationStmt = $pdo->prepare("
        SELECT
            COUNT(d.donation_id) AS total_donations,
            COALESCE(SUM(d.amount), 0) AS total_donated
        FROM donations d
        INNER JOIN campaigns c
            ON d.campaign_id = c.campaign_id
        INNER JOIN charities ch
            ON c.charity_id = ch.charity_id
        WHERE ch.user_id = :user_id
    ");

    $donationStmt->execute(["user_id" => $userId]);
    $donationSummary = $donationStmt->fetch();

} catch (PDOException $e) {
    error_log($e->getMessage());
    exit("Unable to generate charity reports.");
}

// Export Excel-compatible CSV
if (isset($_GET["export"]) && $_GET["export"] === "csv") {

    header("Content-Type: text/csv; charset=UTF-8");
    header("Content-Disposition: attachment; filename=hopefund_charity_report.csv");

    $output = fopen("php://output", "w");

    // Excel UTF-8 support
    fwrite($output, "\xEF\xBB\xBF");

    fputcsv($output, ["HOPEFUND CHARITY REPORT"]);
    fputcsv($output, ["Total Campaigns", $summary["total_campaigns"]]);
    fputcsv($output, ["Total Donations", $donationSummary["total_donations"]]);
    fputcsv($output, ["Total Target (RWF)", $summary["total_target"]]);
    fputcsv($output, ["Total Raised (RWF)", $summary["total_raised"]]);
    fputcsv($output, []);

    fputcsv($output, [
        "Campaign",
        "Target Amount (RWF)",
        "Amount Raised (RWF)",
        "Donor Name",
        "Donation Amount (RWF)",
        "Donation Date",
        "Campaign Deadline"
    ]);

    foreach ($reports as $report) {

        fputcsv($output, [
            $report["title"],
            $report["target_amount"],
            $report["raised_amount"],
            $report["donor_name"] ?? "No donations",
            $report["amount"] ?? "",
            $report["donated_at"] ?? "",
            $report["end_date"]
        ]);
    }

    fclose($output);
    exit();
}

$username = htmlspecialchars(
    $_SESSION["username"] ?? "Charity",
    ENT_QUOTES,
    "UTF-8"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Charity Reports - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        .report-container {
            width: 92%;
            max-width: 1200px;
            margin: 35px auto;
        }

        .report-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin: 25px 0;
        }

        .report-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.07);
        }

        .report-box h3 {
            color: #15966c;
            font-size: 16px;
        }

        .report-box p {
            font-size: 21px;
            font-weight: bold;
        }

        .report-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin: 25px 0;
        }

        .report-table {
            overflow-x: auto;
            background: white;
            padding: 15px;
            border-radius: 8px;
        }

        .report-table table {
            min-width: 850px;
        }

        .report-heading {
            color: #15966c;
        }

        @media print {
            header,
            footer,
            .report-actions,
            .back-dashboard {
                display: none !important;
            }

            body {
                background: white;
            }

            .report-container {
                width: 100%;
                margin: 0;
            }

            .report-table {
                overflow: visible;
                box-shadow: none;
            }

            .report-table table {
                min-width: 0;
                font-size: 10px;
            }

            th, td {
                padding: 6px;
            }
        }
    </style>
</head>

<body>

<header>
    <nav class="navbar">
        <h2 class="logo">HopeFund</h2>

        <ul class="nav-links">
            <li><a href="../public/index.php">Home</a></li>
            <li><a href="../public/campaigns.php">Campaigns</a></li>
            <li><a href="charity_dashboard.php">Dashboard</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="logout.php" class="login-btn">Logout</a>
        </div>
    </nav>
</header>

<main class="report-container">

    <a href="charity_dashboard.php" class="back-dashboard">
        &larr; Back to Dashboard
    </a>

    <h1 class="report-heading">Charity Reports</h1>

    <p>
        Welcome, <?php echo $username; ?>.
        View and download your fundraising reports.
    </p>

    <!-- REPORT SUMMARY -->

    <section class="report-summary">

        <div class="report-box">
            <h3>Total Campaigns</h3>
            <p>
                <?php echo (int)$summary["total_campaigns"]; ?>
            </p>
        </div>

        <div class="report-box">
            <h3>Total Donations</h3>
            <p>
                <?php echo (int)$donationSummary["total_donations"]; ?>
            </p>
        </div>

        <div class="report-box">
            <h3>Total Target</h3>
            <p>
                <?php echo number_format(
                    (float)$summary["total_target"],
                    0
                ); ?> RWF
            </p>
        </div>

        <div class="report-box">
            <h3>Total Amount Raised</h3>
            <p>
                <?php echo number_format(
                    (float)$summary["total_raised"],
                    0
                ); ?> RWF
            </p>
        </div>

    </section>

    <!-- DOWNLOAD OPTIONS -->

    <div class="report-actions">

        <a href="charity-reports.php?export=csv" class="btn">
            Download Excel Report
        </a>

        <button type="button" onclick="window.print()">
            Download PDF / Print
        </button>

    </div>

    <!-- REPORT TABLE -->

    <div class="report-table">

        <h2>Campaign and Donation Records</h2>

        <table>

            <thead>
                <tr>
                    <th>Campaign</th>
                    <th>Target (RWF)</th>
                    <th>Raised (RWF)</th>
                    <th>Donor</th>
                    <th>Donation (RWF)</th>
                    <th>Donation Date</th>
                    <th>Deadline</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($reports)): ?>

                    <?php foreach ($reports as $report): ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($report["title"]); ?>
                            </td>

                            <td>
                                <?php echo number_format(
                                    (float)$report["target_amount"],
                                    0
                                ); ?>
                            </td>

                            <td>
                                <?php echo number_format(
                                    (float)$report["raised_amount"],
                                    0
                                ); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(
                                    $report["donor_name"] ?? "No donations"
                                ); ?>
                            </td>

                            <td>
                                <?php
                                echo $report["amount"] !== null
                                    ? number_format((float)$report["amount"], 0)
                                    : "-";
                                ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars(
                                    $report["donated_at"] ?? "-"
                                ); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($report["end_date"]); ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">
                            No campaign records are available yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
