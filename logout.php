<?php
include 'includes/config.php';

// Destroy session
session_destroy();

// Delete remember cookies
setcookie('user_email', '', time() - 3600, '/');
setcookie('user_remember', '', time() - 3600, '/');

// Redirect to login
header('Location: login.php');
exit;
?>
