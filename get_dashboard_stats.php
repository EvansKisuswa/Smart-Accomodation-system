<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

header('Content-Type: application/json');

// Verify admin access
check_admin();

try {
    // Fetch total users count (only regular users, not admins)
    $users_query = "SELECT COUNT(*) as total FROM users WHERE role = 'user'";
    $users_result = $conn->query($users_query);
    $total_users = $users_result->fetch_assoc()['total'];

    // Fetch total rooms count
    $rooms_query = "SELECT COUNT(*) as total FROM rooms";
    $rooms_result = $conn->query($rooms_query);
    $total_rooms = $rooms_result->fetch_assoc()['total'];

    // Fetch pending bookings
    $pending_bookings_query = "SELECT COUNT(*) as total FROM bookings WHERE status = 'pending'";
    $pending_bookings_result = $conn->query($pending_bookings_query);
    $pending_bookings = $pending_bookings_result->fetch_assoc()['total'];

    // Fetch total revenue from completed payments
    $revenue_query = "SELECT SUM(amount) as total FROM payments WHERE status = 'completed'";
    $revenue_result = $conn->query($revenue_query);
    $revenue_data = $revenue_result->fetch_assoc();
    $total_revenue = $revenue_data['total'] ?? 0;

    // Return JSON response
    echo json_encode([
        'total_users' => $total_users,
        'total_rooms' => $total_rooms,
        'pending_bookings' => $pending_bookings,
        'total_revenue' => $total_revenue
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to fetch dashboard stats']);
}
?>
