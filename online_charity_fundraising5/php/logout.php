
<?php

// Start the session
session_start();

// Clear all session information
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to the Login page
header("Location: ../public/login.html");
exit();

?>
