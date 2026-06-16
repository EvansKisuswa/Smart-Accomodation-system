<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_user();

$page_title = 'My Bookings';
$user_id = $_SESSION['user_id'];

// Fetch user's bookings
$query = "SELECT b.*, r.room_number, r.room_type FROM bookings b 
          JOIN rooms r ON b.room_id = r.id 
          WHERE b.user_id = ? 
          ORDER BY b.check_in_date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$bookings = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">My Bookings</h1>
    
    <?php if (empty($bookings)): ?>
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 mb-4">You have no bookings yet.</p>
            <a href="search_rooms.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                Browse Rooms
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($bookings as $booking): ?>
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Room <?php echo htmlspecialchars($booking['room_number']); ?></h3>
                    
                    <div class="space-y-2 text-gray-600 mb-4">
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($booking['room_type']); ?></p>
                        <p><strong>Check-in:</strong> <?php echo htmlspecialchars($booking['check_in_date']); ?></p>
                        <p><strong>Check-out:</strong> <?php echo htmlspecialchars($booking['check_out_date']); ?></p>
                        <p><strong>Guests:</strong> <?php echo htmlspecialchars($booking['num_guests']); ?></p>
                        <p><strong>Total Price:</strong> Ksh <?php echo htmlspecialchars($booking['total_price']); ?></p>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-full text-xs font-medium <?php 
                            if ($booking['status'] === 'confirmed') {
                                echo 'bg-green-100 text-green-800';
                            } elseif ($booking['status'] === 'pending') {
                                echo 'bg-yellow-100 text-yellow-800';
                            } else {
                                echo 'bg-red-100 text-red-800';
                            }
                        ?>">
                            <?php echo htmlspecialchars(ucfirst($booking['status'])); ?>
                        </span>
                    </div>
                    
                    <div class="flex space-x-2">
                        <?php if ($booking['status'] === 'pending'): ?>
                            <a href="payments.php?booking_id=<?php echo $booking['id']; ?>" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-center">
                                Pay Now
                            </a>
                        <?php endif; ?>
                        
                        <?php if (strtotime($booking['check_in_date']) > time()): ?>
                            <a href="cancel_booking.php?id=<?php echo $booking['id']; ?>" class="flex-1 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 text-center" onclick="return confirm('Are you sure?');">
                                Cancel
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
