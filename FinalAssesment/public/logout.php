<?php
// Start session to access it
session_start();

// Destroy all session data
session_destroy();

// Delete remember_user cookie if it exists
if (isset($_COOKIE['remember_user'])) {
    setcookie("remember_user", "", time() - 3600, "/");
}

// Redirect to login page
header("Location: login.php");
exit;
