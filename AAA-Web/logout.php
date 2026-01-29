<?php
include 'db.php';
include 'functions.php';

// Log the logout event before destroying session
logActivity($conn, 'LOGOUT', 'User logged out');

session_destroy();
header("Location: login.php");
exit;
?>