<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_admin();

$page_title = 'Manage Bookings';

// Fetch all bookings
$query = "SELECT b.*, u.name as user_name, u.email, r.room_number FROM bookings b 
          JOIN users u ON b.user_id = u.id 
          JOIN rooms r ON b.room_id = r.id 
          ORDER BY b.check_in_date DESC";
$result = $conn->query($query);
$bookings = $result->fetch_all(MYSQLI_ASSOC);
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Manage Bookings</h1>
    
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Guest</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Room</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Check-in</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Check-out</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Total</th>
                    <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php foreach ($bookings as $booking): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($booking['user_name']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($booking['room_number']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($booking['check_in_date']); ?></td>
                    <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($booking['check_out_date']); ?></td>
                    <td class="px-6 py-4 text-sm">
                        <?php
                            $status = $booking['status'];
                            $bg = 'bg-blue-100 text-blue-800';
                            if ($status === 'confirmed') {
                                $bg = 'bg-green-100 text-green-800';
                            } elseif ($status === 'pending') {
                                $bg = 'bg-yellow-100 text-yellow-800';
                            } elseif ($status === 'cancelled') {
                                $bg = 'bg-red-100 text-red-800';
                            }
                        ?>
                        <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo $bg; ?>">
                            <?php echo htmlspecialchars($status); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">Ksh <?php echo htmlspecialchars($booking['total_price']); ?></td>
                    <td class="px-6 py-4 text-sm">
                        <?php if ($booking['status'] !== 'cancelled'): ?>
                            <a href="cancel_booking.php?id=<?php echo $booking['id']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Are you sure you want to cancel this booking?');">Cancel</a>
                        <?php else: ?>
                            &ndash;
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
