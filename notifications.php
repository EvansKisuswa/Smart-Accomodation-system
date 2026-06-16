<?php
require_once '../config/db.php';

class NotificationManager {
    private $conn;
    
    public function __construct($database_connection) {
        $this->conn = $database_connection;
    }
    
    public function create_notification($user_id, $type, $title, $message) {
        $query = "INSERT INTO notifications (user_id, type, title, message, is_read, created_at) 
                 VALUES (?, ?, ?, ?, 0, NOW())";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("isss", $user_id, $type, $title, $message);
        return $stmt->execute();
    }
    
    public function get_user_notifications($user_id, $limit = 10) {
        $query = "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ii", $user_id, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    public function mark_as_read($notification_id) {
        $query = "UPDATE notifications SET is_read = 1 WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $notification_id);
        return $stmt->execute();
    }
    
    public function get_unread_count($user_id) {
        $query = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['count'];
    }
    
    public function delete_notification($notification_id) {
        $query = "DELETE FROM notifications WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $notification_id);
        return $stmt->execute();
    }
}
?>
