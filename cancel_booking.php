<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

check_user();

$user_id = $_SESSION['user_id'];
$booking_id = intval($_GET['id'] ?? 0);

if ($booking_id > 0) {
    // Verify the booking belongs to the user
    $verify_query = "SELECT id FROM bookings WHERE id = ? AND user_id = ?";
    $verify_stmt = $conn->prepare($verify_query);
    $verify_stmt->bind_param("ii", $booking_id, $user_id);
    $verify_stmt->execute();
    
    if ($verify_stmt->get_result()->num_rows > 0) {
        // Update booking status to cancelled
        $update_query = "UPDATE bookings SET status = 'cancelled' WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("i", $booking_id);
        $update_stmt->execute();
        $update_stmt->close();
    }
    $verify_stmt->close();
}

header('Location: my_bookings.php');
exit();
?>
