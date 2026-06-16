<?php
require_once __DIR__ . '/../config/db.php';

// Developer/admin details (change if needed)
$email = 'kisuswaevans@gmail.com';
$password = 'Moi@123';
$name = 'Kisuswa';
$role = 'admin';

if (empty($email) || empty($password)) {
    echo "Email and password must be set in this script." . PHP_EOL;
    exit(1);
}

// Generate bcrypt hash
$hashed = password_hash($password, PASSWORD_BCRYPT);
// Output the hash so developer can copy it to SQL if desired
echo "Generated bcrypt hash for password: " . $hashed . "\n";

// Check if user exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$res = $check->get_result();

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $id = (int)$row['id'];

    $update = $conn->prepare("UPDATE users SET name = ?, password = ?, role = ?, is_active = 1 WHERE id = ?");
    $update->bind_param("sssi", $name, $hashed, $role, $id);
    if ($update->execute()) {
        echo "Admin user updated (id={$id}).\n";
    } else {
        echo "Failed to update admin user: " . $conn->error . "\n";
    }
    $update->close();
} else {
    $insert = $conn->prepare("INSERT INTO users (name, email, password, role, is_active) VALUES (?, ?, ?, ?, 1)");
    $insert->bind_param("ssss", $name, $email, $hashed, $role);
    if ($insert->execute()) {
        echo "Admin user created with id " . $insert->insert_id . "\n";
    } else {
        echo "Failed to create admin user: " . $conn->error . "\n";
    }
    $insert->close();
}

$check->close();
$conn->close();

echo "Done. You can now log in with email '{$email}' and the configured password.\n";
