
<?php
session_start();

header("Content-Type: application/json");

require_once __DIR__ . "/../config/database.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}

// Verify CSRF token
$token = $_POST["csrf_token"] ?? "";

if (
    empty($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $token)
) {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Invalid security token. Please refresh the page."
    ]);
    exit;
}

// Get and validate form data
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

if (
    $name === "" ||
    strlen($name) > 150 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 150 ||
    $subject === "" ||
    strlen($subject) > 200 ||
    $message === ""
) {
    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter valid information in all fields."
    ]);
    exit;
}

try {
    $sql = "INSERT INTO contact_messages
            (name, email, subject, message)
            VALUES (:name, :email, :subject, :message)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":subject" => $subject,
        ":message" => $message
    ]);

    http_response_code(200);

    echo json_encode([
        "success" => true,
        "message" => "Your message has been sent successfully."
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to send your message. Please try again."
    ]);
}
?>
