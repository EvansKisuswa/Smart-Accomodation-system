<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

check_admin();

$user_id = intval($_GET['id'] ?? 0);

if ($user_id <= 0) {
    header('Location: users.php');
    exit();
}

// Check if user exists and is an admin
$query = "SELECT id, role FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0 || $result->fetch_assoc()['role'] !== 'admin') {
    header('Location: users.php');
    exit();
}

// Demote user to regular user
$demote_query = "UPDATE users SET role = 'user' WHERE id = ?";
$demote_stmt = $conn->prepare($demote_query);
$demote_stmt->bind_param("i", $user_id);
$demote_stmt->execute();
$demote_stmt->close();

header('Location: users.php');
exit();
?>
