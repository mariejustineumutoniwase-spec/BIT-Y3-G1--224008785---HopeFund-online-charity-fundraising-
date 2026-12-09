
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Sent - HopeFund</title>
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
            <?php if (isset($_SESSION["user_id"]) && $_SESSION["role"] === "donor"): ?>
                <a href="../php/donor_dashboard.php" class="login-btn">Dashboard</a>
                <a href="../php/logout.php" class="register-btn">Logout</a>
            <?php else: ?>
                <a href="login.html" class="login-btn">Login</a>
                <a href="register.html" class="register-btn">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</header>

<main class="form-section">
    <div class="form-card">

        <h2>Message Sent Successfully!</h2>

        <p>
            Thank you for contacting HopeFund.
            We appreciate your message and interest in our platform.
        </p>

        <p>We will review your message. Thank you for reaching out!</p>

        <a href="contact.php" class="main-btn">
            Back to Contact Page
        </a>

    </div>
</main>

<footer>
    <h3>HopeFund</h3>
    <p>Email: info@hopefund.com</p>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

</body>
</html>
