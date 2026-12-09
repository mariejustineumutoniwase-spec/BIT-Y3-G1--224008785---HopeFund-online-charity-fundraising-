
<?php

session_start();

require_once __DIR__ . "/../config/database.php";

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

// Receive form information
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Validate information
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
    exit("Please enter a valid email and password.");
}

try {

    // Find user in the database
    $sql = "SELECT user_id, username, email, password_hash, role
            FROM users
            WHERE email = :email
            LIMIT 1";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":email" => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // TEMPORARY LOGIN TROUBLESHOOTING

    if (!$user) {
        exit("TEST RESULT: No account found. Check the email and database.");
    }

    if (!password_verify($password, $user["password_hash"])) {
        exit("TEST RESULT: Account found, but password does not match.");
    }

    // Login successful
    session_regenerate_id(true);

    // Store user information in session
    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["email"] = $user["email"];
    $_SESSION["role"] = $user["role"];

    // Redirect according to user role
    if ($user["role"] === "admin") {

        header("Location: admin_dashboard.php");

    } elseif ($user["role"] === "charity") {

        header("Location: charity_dashboard.php");

    } elseif ($user["role"] === "donor") {

        header("Location: donor_dashboard.php");

    } else {

        session_unset();
        session_destroy();

        exit("Invalid user role.");

    }

    exit();

} catch (PDOException $e) {

    // Record database error
    error_log($e->getMessage());

    exit("Login failed due to a database error. Please try again later.");

}

?>
