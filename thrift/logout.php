<?php
// Start the session
session_start();

// Destroy the session and clear all session variables
session_unset();  // Unset all session variables
session_destroy(); // Destroy the session

// Redirect to the homepage (index.html or index.php)
header("Location: index.html"); // Replace with index.php if you want PHP version
exit;
?>
