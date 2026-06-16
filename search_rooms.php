<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_user();

$page_title = 'Search Rooms';

$rooms = [];
$search_performed = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $search_performed = true;
    
    $room_type = trim($_POST['room_type'] ?? '');
    $check_in = trim($_POST['check_in'] ?? '');
    $check_out = trim($_POST['check_out'] ?? '');
    $max_price = floatval($_POST['max_price'] ?? 0);
    
    $query = "SELECT * FROM rooms WHERE is_available = 1";
    
    if (!empty($room_type)) {
        $query .= " AND room_type = '$room_type'";
    }
    
    if ($max_price > 0) {
        $query .= " AND price_per_night <= $max_price";
    }

    // if dates were specified, filter out any rooms that already have a pending/confirmed
    // booking overlapping the requested interval
    if (!empty($check_in) && !empty($check_out)) {
        $query .= " AND id NOT IN (
            SELECT room_id FROM bookings
            WHERE status IN ('pending','confirmed')
              AND NOT (check_out_date <= '$check_in' OR check_in_date >= '$check_out')
        )";
    }
    
    $query .= " ORDER BY price_per_night ASC";
    
    $result = $conn->query($query);
    $rooms = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Search Rooms</h1>
    
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <form method="POST" action="" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="room_type" class="block text-gray-700 font-medium mb-2">Room Type</label>
                <select id="room_type" name="room_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">All Types</option>
                    <option value="Single">Single</option>
                    <option value="Double">Double</option>
                    <option value="Suite">Suite</option>
                    <option value="Deluxe">Deluxe</option>
                </select>
            </div>
            
            <div>
                <label for="check_in" class="block text-gray-700 font-medium mb-2">Check-in</label>
                <input type="date" id="check_in" name="check_in" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            </div>
            
            <div>
                <label for="check_out" class="block text-gray-700 font-medium mb-2">Check-out</label>
                <input type="date" id="check_out" name="check_out" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            </div>
            
            <div>
                <label for="max_price" class="block text-gray-700 font-medium mb-2">Max Price</label>
                <input type="number" id="max_price" name="max_price" step="0.01" placeholder="Any" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
            </div>
            
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Search
                </button>
            </div>
        </form>
    </div>
    
    <?php if ($search_performed): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (empty($rooms)): ?>
                <p class="col-span-full text-gray-600">No rooms found matching your criteria.</p>
            <?php else: ?>
                <?php foreach ($rooms as $room): ?>
                <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">Room <?php echo htmlspecialchars($room['room_number']); ?></h3>
                        <p class="text-gray-600 mb-2"><strong>Type:</strong> <?php echo htmlspecialchars($room['room_type']); ?></p>
                        <p class="text-gray-600 mb-2"><strong>Capacity:</strong> <?php echo htmlspecialchars($room['capacity']); ?> guests</p>
                        <p class="text-gray-600 mb-4"><strong>Price:</strong> Ksh <?php echo htmlspecialchars($room['price_per_night']); ?>/night</p>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars(substr($room['description'], 0, 100)); ?>...</p>
                        <a href="book_room.php?id=<?php echo $room['id']; ?>" class="block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-center">
                            Book Now
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
