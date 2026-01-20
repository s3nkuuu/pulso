<?php
session_start();

// Destroy the session to log the user out
session_unset();  // Clear session variables
session_destroy();  // Destroy the session

// Redirect to login page after logout
header("Location: login.php");
exit();
?>