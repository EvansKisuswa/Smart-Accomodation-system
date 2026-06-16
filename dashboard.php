<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_user();

$page_title = 'User Dashboard';
$user_id = $_SESSION['user_id'];

// Fetch user's upcoming bookings
$query = "SELECT b.*, r.room_number, r.room_type FROM bookings b 
          JOIN rooms r ON b.room_id = r.id 
          WHERE b.user_id = ? AND b.check_in_date >= CURDATE()
          ORDER BY b.check_in_date ASC LIMIT 5";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-600 text-sm font-medium">Total Bookings</h3>
            <p class="text-3xl font-bold text-blue-600 mt-2">0</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-600 text-sm font-medium">Upcoming Bookings</h3>
            <p class="text-3xl font-bold text-green-600 mt-2"><?php echo count($bookings); ?></p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-gray-600 text-sm font-medium">Account Balance</h3>
            <p class="text-3xl font-bold text-purple-600 mt-2">$0</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Upcoming Bookings</h2>
        
        <?php if (empty($bookings)): ?>
            <p class="text-gray-600 mb-4">You have no upcoming bookings.</p>
            <a href="search_rooms.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Book a Room
            </a>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Room</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Check-in</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Check-out</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Total</th>
                            <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach ($bookings as $booking): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-900"><?php echo htmlspecialchars($booking['room_number']); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-900"><?php echo htmlspecialchars($booking['check_in_date']); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-900"><?php echo htmlspecialchars($booking['check_out_date']); ?></td>
                            <td class="px-4 py-3 text-sm text-gray-900">Ksh <?php echo htmlspecialchars($booking['total_price']); ?></td>
                            <td class="px-4 py-3 text-sm">
                                <a href="my_bookings.php" class="text-blue-600 hover:text-blue-800">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
