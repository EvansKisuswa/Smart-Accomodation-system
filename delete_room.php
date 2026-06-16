<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

check_admin();

$room_id = intval($_GET['id'] ?? 0);

if ($room_id > 0) {
    $query = "DELETE FROM rooms WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $stmt->close();
}

header('Location: rooms.php');
exit();
?>
