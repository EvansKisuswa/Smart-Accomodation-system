<?php
session_start();
require_once 'config/db.php';

// If user is not logged in, show public browse page
if (!isset($_SESSION['user_id'])) {
    header('Location: browse_rooms.php');
    exit();
}

// If user is logged in, determine role and redirect to dashboard
$role = $_SESSION['role'] ?? 'user';
if ($role === 'admin') {
    header('Location: admin/dashboard.php');
} else {
    header('Location: user/dashboard.php');
}
exit();
?>
