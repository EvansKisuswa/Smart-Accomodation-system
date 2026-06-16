<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_admin();

$page_title = 'Users Management';

// Fetch all users
$query = "SELECT id, name, email, role, is_active, created_at, avatar FROM users ORDER BY created_at DESC";
$result = $conn->query($query);
$users = $result->fetch_all(MYSQLI_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Users</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">User</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Email</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Role</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Joined</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($users as $u): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <div class="flex items-center space-x-4">
                            <?php if (!empty($u['avatar'])): ?>
                                <img src="../assets/images/avatars/<?php echo htmlspecialchars($u['avatar']); ?>" class="w-10 h-10 rounded-full object-cover">
                            <?php else: ?>
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center"> <i class="fas fa-user"></i> </div>
                            <?php endif; ?>
                            <div>
                                <div class="font-bold"><?php echo htmlspecialchars($u['name']); ?></div>
                                <div class="text-xs text-gray-500"><?php echo htmlspecialchars($u['email']); ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($u['email']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($u['role']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($u['created_at']); ?></td>
                    <td class="px-6 py-4 text-sm">
                        <?php if ($u['role'] !== 'admin'): ?>
                            <a href="promote_user.php?id=<?php echo $u['id']; ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Promote to Admin</a>
                        <?php else: ?>
                            <a href="demote_user.php?id=<?php echo $u['id']; ?>" class="bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700" onclick="return confirm('Are you sure you want to demote this admin?');">Demote from Admin</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
