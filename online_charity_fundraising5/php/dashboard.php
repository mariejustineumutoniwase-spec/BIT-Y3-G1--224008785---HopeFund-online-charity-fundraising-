
<?php

session_start();

// Protect dashboard: only logged-in users can access it
if (!isset($_SESSION["user_id"])) {
    header("Location: ../public/login.html");
    exit();
}

// Get logged-in user information
$username = htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8");
$email = htmlspecialchars($_SESSION["email"], ENT_QUOTES, "UTF-8");
$role = htmlspecialchars($_SESSION["role"], ENT_QUOTES, "UTF-8");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - HopeFund</title>

    <!-- Connect CSS -->
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<!-- NAVIGATION BAR -->
<header>
    <nav class="navbar">

        <h2 class="logo">HopeFund</h2>

        <ul class="nav-links">
            <li><a href="../public/index.html">Home</a></li>
            <li><a href="../public/campaigns.php">Campaigns</a></li>
            <li><a href="../public/about.html">About Us</a></li>
            <li><a href="../public/contact.html">Contact</a></li>
        </ul>

        <div class="nav-buttons">
            <a href="logout.php" class="login-btn">Logout</a>
        </div>

    </nav>
</header>

<!-- DASHBOARD SECTION -->
<section class="dashboard-section">

    <div class="dashboard-welcome">

        <h1>Welcome, <?php echo $username; ?>!</h1>

        <p>
            You are now logged in to your HopeFund account.
        </p>

    </div>

    <div class="dashboard-container">

        <!-- USER PROFILE -->
        <div class="dashboard-card">

            <h2>My Profile</h2>

            <p>
                <strong>Username:</strong>
                <?php echo $username; ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?php echo $email; ?>
            </p>

            <p>
                <strong>Account Role:</strong>
                <?php echo ucfirst($role); ?>
            </p>

        </div>

        <!-- CAMPAIGNS -->
        <div class="dashboard-card">

            <h2>Explore Campaigns</h2>

            <p>
                Discover charitable campaigns and learn how
                you can support meaningful causes.
            </p>

            <a href="../public/campaigns.php" class="dashboard-btn">
                View Campaigns
            </a>

        </div>

        <!-- ABOUT HOPEFUND -->
        <div class="dashboard-card">

            <h2>About HopeFund</h2>

            <p>
                Learn more about our mission to connect people
                with charitable organizations.
            </p>

            <a href="../public/about.html" class="dashboard-btn">
                Learn More
            </a>

        </div>

    </div>

</section>

<!-- FOOTER -->
<footer>

    <h3>HopeFund</h3>

    <p>Email: info@hopefund.com</p>

    <p>&copy; 2026 HopeFund. All rights reserved.</p>

</footer>

</body>
</html>
