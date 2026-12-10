
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/../config/database.php";

$email = "admin@hopefund.com";
$newPassword = "Hopefund1234!";

try {

    $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

    $sql = "UPDATE users
            SET password_hash = :password_hash
            WHERE email = :email";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":password_hash" => $passwordHash,
        ":email" => $email
    ]);

    if ($stmt->rowCount() !== 1) {
        exit("ERROR: Account was not updated. Check the email.");
    }

    // Read the saved password hash
    $check = $pdo->prepare(
        "SELECT password_hash FROM users WHERE email = :email LIMIT 1"
    );

    $check->execute([":email" => $email]);

    $user = $check->fetch(PDO::FETCH_ASSOC);

    // Verify the saved password
    if (password_verify($newPassword, $user["password_hash"])) {
        echo "SUCCESS: Password updated and verified in database!";
    } else {
        echo "ERROR: Password verification failed.";
    }

} catch (PDOException $e) {

    error_log($e->getMessage());
    exit("Database error occurred.");

}

?>
