<?php
require_once '../config/db.php';

ensureDbConnection();

// Query to check current OTP codes
$query = "SELECT id, email, otp_code, purpose, expires_at, is_used, created_at FROM otp_codes WHERE is_used = FALSE ORDER BY created_at DESC LIMIT 10";
$result = $conn->query($query);

if ($result) {
    echo "<h2>Current OTP Codes (not used)</h2>";
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Email</th><th>OTP Code</th><th>Purpose</th><th>Expires At</th><th>Is Used</th><th>Created At</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['otp_code']) . "</td>";
        echo "<td>" . htmlspecialchars($row['purpose']) . "</td>";
        echo "<td>" . htmlspecialchars($row['expires_at']) . "</td>";
        echo "<td>" . ($row['is_used'] ? 'Yes' : 'No') . "</td>";
        echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error querying database: " . $conn->error;
}

$conn->close();
?>