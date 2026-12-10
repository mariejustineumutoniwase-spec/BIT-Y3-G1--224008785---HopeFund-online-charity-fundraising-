
<?php
session_start();

require_once __DIR__ . "/../config/database.php";

// Protect the profile page
if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "donor"
) {
    header("Location: ../public/login.html");
    exit();
}

// Get logged-in donor information
$userId = $_SESSION["user_id"];

$stmt = $pdo->prepare(
    "SELECT username, email, role, created_at
     FROM users
     WHERE user_id = :user_id
     LIMIT 1"
);

$stmt->execute([":user_id" => $userId]);

$user = $stmt->fetch();

if (!$user) {
    exit("User account not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile - HopeFund</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<header>
    <nav class="navbar">
        <h2 class="logo">HopeFund</h2>

        <ul class="nav-links">
            <li><a href="../public/index.html">Home</a></li>
            <li><a href="../public/campaigns.php">Campaigns</a></li>
            <li><a href="donor_dashboard.php">Dashboard</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="logout.php" class="login-btn">Logout</a>
        </div>
    </nav>
</header>

<main class="donor-dashboard">

    <section class="form-card">

        <h1>My Profile</h1>

        <p>Welcome to your personal HopeFund account.</p>

        <div class="profile-details">

            <p>
                <strong>Username:</strong>
                <?php echo htmlspecialchars($user["username"]); ?>
            </p>

            <p>
                <strong>Email Address:</strong>
                <?php echo htmlspecialchars($user["email"]); ?>
            </p>

            <p>
                <strong>Account Role:</strong>
                <?php echo htmlspecialchars(ucfirst($user["role"])); ?>
            </p>

            <p>
                <strong>Member Since:</strong>
                <?php echo htmlspecialchars($user["created_at"]); ?>
            </p>

        </div>

        <a href="donor_dashboard.php" class="main-btn">
            Back to Dashboard
        </a>

    </section>

</main>

<footer>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
