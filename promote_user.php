<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

check_admin();

$user_id = intval($_GET['id'] ?? 0);

if ($user_id > 0) {
    $query = "UPDATE users SET role = 'admin' WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
}

header('Location: users.php');
exit();
?>
