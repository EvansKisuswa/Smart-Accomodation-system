<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_user();

$page_title = 'Update Profile';
$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch user profile
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    // Handle avatar upload
    $avatar_filename = $user['avatar'] ?? null;
    if (!empty($_FILES['avatar']['name'])) {
        $av = $_FILES['avatar'];
        $ext = pathinfo($av['name'], PATHINFO_EXTENSION);
        $avatar_filename = uniqid('avatar_') . '.' . $ext;
        $target = __DIR__ . '/../assets/images/avatars/' . $avatar_filename;
        move_uploaded_file($av['tmp_name'], $target);
    }
    
    if (empty($name)) {
        $error = 'Name is required.';
    } else {
        $update_query = "UPDATE users SET name = ?, phone = ?, address = ?, avatar = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("ssssi", $name, $phone, $address, $avatar_filename, $user_id);
        
        if ($update_stmt->execute()) {
            $_SESSION['name'] = $name;
            $success = 'Profile updated successfully!';
        } else {
            $error = 'Error updating profile. Please try again.';
        }
        $update_stmt->close();
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Update Profile</h1>
    
    <div class="bg-white rounded-lg shadow p-8 max-w-2xl">
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 font-medium mb-2">Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-2">Email (Read-only)</label>
                <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100">
            </div>
            
            <div class="mb-4">
                <label for="phone" class="block text-gray-700 font-medium mb-2">Phone</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-6">
                <label for="address" class="block text-gray-700 font-medium mb-2">Address</label>
                <textarea id="address" name="address" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>
            
            <div class="mb-6">
                <label for="avatar" class="block text-gray-700 font-medium mb-2">Profile Picture</label>
                <input type="file" id="avatar" name="avatar" accept="image/*" class="w-full">
                <?php if (!empty($user['avatar'])): ?>
                    <img src="../assets/images/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" alt="Avatar" class="mt-4 w-24 h-24 object-cover rounded-full">
                <?php endif; ?>
            </div>
            
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Update Profile
                </button>
                <a href="profile.php" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
