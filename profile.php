<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_user();

$page_title = 'My Profile';
$user_id = $_SESSION['user_id'];

// Fetch user profile
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">My Profile</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Profile Picture Card -->
        <div class="bg-white rounded-lg shadow p-8">
            <div class="text-center">
                <div class="flex justify-center mb-4">
                    <?php if (!empty($user['avatar'])): ?>
                        <img src="../assets/images/avatars/<?php echo htmlspecialchars($user['avatar']); ?>" alt="Profile" class="w-32 h-32 rounded-full object-cover border-4 border-blue-600">
                    <?php else: ?>
                        <div class="w-32 h-32 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white">
                            <i class="fas fa-user text-6xl"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <h2 class="text-2xl font-bold text-gray-800"><?php echo htmlspecialchars($user['name']); ?></h2>
                <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($user['email']); ?></p>
                <a href="update_profile.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 inline-block">
                    Edit Profile
                </a>
            </div>
        </div>
        
        <!-- Profile Details Card -->
        <div class="md:col-span-2 bg-white rounded-lg shadow p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Personal Information</h2>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Name</label>
                    <p class="text-gray-900 text-lg"><?php echo htmlspecialchars($user['name']); ?></p>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Email</label>
                    <p class="text-gray-900 text-lg"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Phone</label>
                    <p class="text-gray-900 text-lg"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Address</label>
                    <p class="text-gray-900 text-lg"><?php echo htmlspecialchars($user['address'] ?? 'Not provided'); ?></p>
                </div>
                
                <div>
                    <label class="block text-gray-700 font-medium mb-1">Member Since</label>
                    <p class="text-gray-900 text-lg"><?php echo htmlspecialchars(date('F j, Y', strtotime($user['created_at']))); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
