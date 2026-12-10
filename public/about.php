
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us - HopeFund</title>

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

<main class="about-section">

    <div class="about-content">

        <h1>About HopeFund</h1>

        <p>
            HopeFund is an online charity fundraising platform
            created to connect people who need support with
            individuals and organizations willing to help.
        </p>

        <h2>Our Mission</h2>

        <p>
            Our mission is to make fundraising easier, more
            accessible, and more transparent by providing
            a platform where people can support meaningful causes.
        </p>

        <h2>Our Vision</h2>

        <p>
            We aim to build a community where kindness,
            generosity, and cooperation help create a better
            future for everyone.
        </p>

        <h2>What We Do</h2>

        <p>
            HopeFund allows charities to create fundraising
            campaigns and enables donors to contribute to
            causes such as education, healthcare, and food
            assistance for vulnerable families.
        </p>

        <h2>Join Us</h2>

        <p>
            Together, we can make a difference.
            Every contribution brings hope and creates
            positive change in our communities.
        </p>

    </div>

</main>

<footer>
    <h3>HopeFund</h3>
    <p>Email: info@hopefund.com</p>
    <p>Making the world a better place through giving.</p>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
