
<?php
session_start();

// Generate CSRF token
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact Us - HopeFund</title>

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

<main class="form-section">

    <div class="form-card">

        <h1>Contact Us</h1>

        <p>
            Have a question or need assistance?
            Send us a message. We would be happy to hear from you.
        </p>

        <!-- Contact Form with Fetch API -->
        <form
            id="contactForm"
            action="../php/save-contact-ajax.php"
            method="POST"
        >

            <!-- CSRF Security Token -->
            <input
                type="hidden"
                name="csrf_token"
                value="<?php echo htmlspecialchars(
                    $_SESSION["csrf_token"],
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>"
            >

            <div class="form-group">
                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    maxlength="150"
                    required
                >
            </div>

            <div class="form-group">
                <label for="subject">Subject</label>
                <input
                    type="text"
                    id="subject"
                    name="subject"
                    placeholder="Enter message subject"
                    maxlength="200"
                    required
                >
            </div>

            <div class="form-group">
                <label for="message">Your Message</label>
                <textarea
                    id="message"
                    name="message"
                    rows="5"
                    placeholder="Write your message here"
                    required
                ></textarea>
            </div>

            <button type="submit" class="main-btn" id="sendButton">
                Send Message
            </button>

            <!-- Success and error messages -->
            <div
                id="formMessage"
                role="status"
                aria-live="polite"
            ></div>

        </form>

    </div>

</main>

<footer>
    <h3>HopeFund</h3>
    <p>Email: info@hopefund.com</p>
    <p>Making the world a better place through giving.</p>
    <p>&copy; 2026 HopeFund. All rights reserved.</p>
</footer>

<script src="../js/contact.js"></script>

</body>
</html>
