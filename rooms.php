<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_admin();

$page_title = 'Manage Rooms';

// Fetch all rooms
$query = "SELECT * FROM rooms ORDER BY created_at DESC";
$result = $conn->query($query);
$rooms = $result->fetch_all(MYSQLI_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Manage Rooms</h1>
        <a href="add_room.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            <i class="fas fa-plus"></i> Add Room
        </a>
    </div>
    
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Image</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Room Number</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Type</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Price</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($rooms as $room): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm">
                        <?php if (!empty($room['image'])): ?>
                            <img src="<?php echo htmlspecialchars('../assets/images/rooms/' . $room['image']); ?>" alt="<?php echo htmlspecialchars($room['room_number']); ?>" class="h-12 w-12 object-cover rounded border border-gray-300">
                        <?php else: ?>
                            <div class="h-12 w-12 bg-gradient-to-br from-gray-300 to-gray-400 rounded border border-gray-300 flex items-center justify-center">
                                <i class="fas fa-door-open text-gray-600 text-sm"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($room['room_number']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($room['room_type']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900">Ksh <?php echo htmlspecialchars($room['price_per_night']); ?></td>
                    <td class="px-6 py-4 text-sm">
                        <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo $room['is_available'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                            <?php echo $room['is_available'] ? 'Available' : 'Unavailable'; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm space-x-2">
                        <a href="edit_room.php?id=<?php echo $room['id']; ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                        <a href="delete_room.php?id=<?php echo $room['id']; ?>" class="text-red-600 hover:text-red-800" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
