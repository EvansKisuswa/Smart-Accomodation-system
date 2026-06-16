<?php
// Check if user is logged in
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'auth/login.php');
        exit();
    }
}

// Check if user is admin
function check_admin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: ' . BASE_URL . 'index.php');
        exit();
    }
}

// Check if user is regular user
function check_user() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
        header('Location: ' . BASE_URL . 'index.php');
        exit();
    }
}

// Logout user
function logout_user() {
    session_destroy();
    header('Location: ' . BASE_URL . 'auth/login.php');
    exit();
}
?>
