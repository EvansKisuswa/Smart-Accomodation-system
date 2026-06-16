<?php
require_once '../config/db.php';

function generateOTP() {
    return str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
}

function saveOTP($email, $otp, $purpose = 'registration') {
    global $conn;

    // Debug: Log the values being saved
    error_log("Saving OTP: email=$email, otp=$otp, purpose=$purpose");

    // Delete any existing OTP for this email and purpose
    $delete_query = "DELETE FROM otp_codes WHERE email = ? AND purpose = ? AND is_used = FALSE";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->bind_param("ss", $email, $purpose);
    $delete_stmt->execute();
    $delete_stmt->close();

    // Insert new OTP
    $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));
    error_log("OTP expires at: $expires_at");
    $insert_query = "INSERT INTO otp_codes (email, otp_code, purpose, expires_at) VALUES (?, ?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("ssss", $email, $otp, $purpose, $expires_at);

    $result = $insert_stmt->execute();
    if (!$result) {
        error_log("Failed to save OTP: " . $insert_stmt->error);
    } else {
        error_log("OTP saved successfully");
    }
    $insert_stmt->close();

    return $result;
}

function verifyOTP($email, $otp, $purpose = 'registration') {
    global $conn;

    // Debug: Log the values being checked
    error_log("Verifying OTP: email=$email, otp=$otp, purpose=$purpose");

    $query = "SELECT id FROM otp_codes WHERE email = ? AND otp_code = ? AND purpose = ? AND is_used = FALSE AND expires_at > NOW()";
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        error_log("Failed to prepare statement: " . $conn->error);
        return false;
    }
    $stmt->bind_param("sss", $email, $otp, $purpose);
    if (!$stmt->execute()) {
        error_log("Failed to execute statement: " . $stmt->error);
        return false;
    }
    $result = $stmt->get_result();

    error_log("Query returned " . $result->num_rows . " rows");

    if ($result->num_rows > 0) {
        // Mark OTP as used
        $row = $result->fetch_assoc();
        $update_query = "UPDATE otp_codes SET is_used = TRUE WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("i", $row['id']);
        $update_stmt->execute();
        $update_stmt->close();

        $stmt->close();
        return true;
    }

    $stmt->close();
    return false;
}

function cleanupExpiredOTPs() {
    global $conn;

    $query = "DELETE FROM otp_codes WHERE expires_at < NOW() OR (is_used = TRUE AND created_at < DATE_SUB(NOW(), INTERVAL 1 HOUR))";
    $conn->query($query);
}
?>