
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . "/../config/database.php";

echo "<h2>HopeFund Database Test</h2>";

echo "<p>Database connection successful!</p>";

// Test whether the users table exists
$stmt = $pdo->query("SELECT COUNT(*) FROM users");

$totalUsers = $stmt->fetchColumn();

echo "<p>Total registered users: " . $totalUsers . "</p>";

?>
