
<?php

require_once __DIR__ . "/../config/database.php";

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

// Receive form information
$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";

// Validate information
if (
    $username === "" ||
    strlen($username) < 3 ||
    strlen($username) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 8 ||
    !in_array($role, ["donor", "charity"], true)
) {
    exit("Please enter valid registration information.");
}

// Securely hash the password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

try {

    // Insert new user into database
    $sql = "INSERT INTO users
            (username, email, password_hash, role)
            VALUES
            (:username, :email, :password_hash, :role)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":username" => $username,
        ":email" => $email,
        ":password_hash" => $passwordHash,
        ":role" => $role
    ]);

    // Redirect to login page after registration
    header("Location: ../public/login.html?registered=success");
    exit();

} catch (PDOException $e) {

    // Check for duplicate email
    if ($e->getCode() === "23000") {
        exit("This email address is already registered.");
    }

    error_log($e->getMessage());

    exit("Registration failed. Please try again later.");

}

?>
