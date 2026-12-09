
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HopeFund - Online Charity Fundraising</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

    <!-- NAVIGATION -->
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

    <!-- HOMEPAGE VIDEO -->
    <section class="hero-video-section">

        <video autoplay muted loop playsinline class="hero-background-video">
            <source src="../images/hopefund-home-video.mp4" type="video/mp4">
            Your browser does not support video playback.
        </video>

        <div class="hero-video-overlay"></div>

        <div class="hero-content">

            <h1>Together We Can Make a Difference</h1>

            <p>
                Support people in need by contributing to
                meaningful charity campaigns. Every donation
                brings hope and creates positive change.
            </p>

            <a href="campaigns.php" class="main-btn">
                Explore Campaigns
            </a>

        </div>

    </section>

    <!-- FOOTER -->
    <footer id="contact">
        <h3>HopeFund</h3>
        <p>Email: info@hopefund.com</p>
        <p>Making the world a better place through giving.</p>
        <p>&copy; 2026 HopeFund. All rights reserved.</p>
    </footer>

</body>
</html>
