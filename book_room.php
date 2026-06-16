<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';
require_once '../notifications/send_email.php';

define('BASE_URL', '../');
check_user();

$page_title = 'Book Room';
$user_id = $_SESSION['user_id'];
$room_id = intval($_GET['id'] ?? 0);

if ($room_id <= 0) {
    header('Location: search_rooms.php');
    exit();
}

// Fetch room details
$query = "SELECT * FROM rooms WHERE id = ? AND is_available = 1";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $room_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: search_rooms.php');
    exit();
}

$room = $result->fetch_assoc();
$stmt->close();

$error = '';
$success = '';

// before showing the form, detect if any existing pending/confirmed reservation exists for this room
$availability_message = '';
// only consider bookings that haven't finished yet
$check_pending_sql = "SELECT COUNT(*) cnt FROM bookings 
                      WHERE room_id = ? 
                        AND status IN ('pending','confirmed') 
                        AND check_out_date >= CURDATE()";
$pending_stmt = $conn->prepare($check_pending_sql);
$pending_stmt->bind_param('i', $room_id);
$pending_stmt->execute();
$pending_count = $pending_stmt->get_result()->fetch_assoc()['cnt'];
$pending_stmt->close();
if ($pending_count > 0) {
    $availability_message = 'This room currently has a pending/confirmed booking for upcoming dates; you may not be able to reserve it.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $check_in = trim($_POST['check_in'] ?? '');
    $check_out = trim($_POST['check_out'] ?? '');
    $num_guests = intval($_POST['num_guests'] ?? 0);
    
    if (empty($check_in) || empty($check_out) || $num_guests <= 0) {
        $error = 'All fields are required.';
    } elseif (strtotime($check_in) >= strtotime($check_out)) {
        $error = 'Check-out date must be after check-in date.';
    } elseif ($num_guests > $room['capacity']) {
        $error = 'Number of guests exceeds room capacity.';
    } else {
        // check for overlapping bookings that are pending or confirmed
        $avail_sql = "SELECT COUNT(*) cnt, user_id FROM bookings 
                      WHERE room_id = ? 
                        AND status IN ('pending','confirmed') 
                        AND NOT (check_out_date <= ? OR check_in_date >= ?)
                      LIMIT 1";
        $avail_stmt = $conn->prepare($avail_sql);
        $avail_stmt->bind_param('iss', $room_id, $check_in, $check_out);
        $avail_stmt->execute();
        $overlap_result = $avail_stmt->get_result();
        $overlap_data = $overlap_result->fetch_assoc();
        $avail_stmt->close();

        if ($overlap_data['cnt'] > 0) {
            // Get current user details
            $user_query = "SELECT name, email FROM users WHERE id = ?";
            $user_stmt = $conn->prepare($user_query);
            $user_stmt->bind_param("i", $user_id);
            $user_stmt->execute();
            $user_data = $user_stmt->get_result()->fetch_assoc();
            $user_stmt->close();
            
            // Store notification in database
            $notif_query = "INSERT INTO notifications (user_id, type, title, message, is_read) VALUES (?, ?, ?, ?, FALSE)";
            $notif_stmt = $conn->prepare($notif_query);
            $notif_type = 'room_unavailable';
            $notif_title = 'Room No Longer Available';
            $notif_message = "Room {$room['room_number']} is no longer available for your requested dates ({$check_in} to {$check_out}). Another user has booked this room.";
            $notif_stmt->bind_param("iss", $user_id, $notif_type, $notif_title, $notif_message);
            $notif_stmt->execute();
            $notif_stmt->close();
            
            $error = 'Room is not available for the selected dates (another user just booked it). Please check our available rooms or select different dates.';
        } else {
            $days = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
            $total_price = $days * $room['price_per_night'];
            
            $insert_query = "INSERT INTO bookings (user_id, room_id, check_in_date, check_out_date, num_guests, total_price, status) 
                            VALUES (?, ?, ?, ?, ?, ?, 'pending')";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param("iissid", $user_id, $room_id, $check_in, $check_out, $num_guests, $total_price);
            
            if ($insert_stmt->execute()) {
                $success = 'Booking created successfully! Proceed to payment.';
                header('Refresh: 2; url=my_bookings.php');
            } else {
                $error = 'Error creating booking. Please try again.';
            }
            $insert_stmt->close();
        }
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Book Room <?php echo htmlspecialchars($room['room_number']); ?></h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Room Details</h2>
                <p class="text-gray-600 mb-2"><strong>Type:</strong> <?php echo htmlspecialchars($room['room_type']); ?></p>
                <p class="text-gray-600 mb-2"><strong>Capacity:</strong> <?php echo htmlspecialchars($room['capacity']); ?> guests</p>
                <p class="text-gray-600 mb-4"><strong>Price per Night:</strong> Ksh <?php echo htmlspecialchars($room['price_per_night']); ?></p>
                <p class="text-gray-600"><?php echo htmlspecialchars($room['description']); ?></p>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Booking Details</h2>
                
                <?php if ($availability_message): ?>
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($availability_message); ?>
                    </div>
                <?php endif; ?>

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
                
                <form method="POST" action="">
                    <div class="mb-4">
                        <label for="check_in" class="block text-gray-700 font-medium mb-2">Check-in Date</label>
                        <input type="date" id="check_in" name="check_in" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label for="check_out" class="block text-gray-700 font-medium mb-2">Check-out Date</label>
                        <input type="date" id="check_out" name="check_out" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="mb-6">
                        <label for="num_guests" class="block text-gray-700 font-medium mb-2">Number of Guests</label>
                        <input type="number" id="num_guests" name="num_guests" min="1" max="<?php echo $room['capacity']; ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <button type="submit" class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-bold" <?php echo $availability_message ? 'disabled' : ''; ?> >
                        Proceed to Payment
                    </button>
                </form>
            </div>
        </div>
        
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Price Summary</h2>
                <div class="space-y-2 text-gray-600 mb-4">
                    <div class="flex justify-between">
                        <span>Per Night:</span>
                        <span>Ksh <?php echo htmlspecialchars($room['price_per_night']); ?></span>
                    </div>
                </div>
                <div class="border-t pt-4">
                    <div class="flex justify-between text-lg font-bold text-gray-800">
                        <span>Total:</span>
                        <span id="total-price">Calculating...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkInInput = document.getElementById('check_in');
    const checkOutInput = document.getElementById('check_out');
    const pricePerNight = <?php echo $room['price_per_night']; ?>;
    const totalPriceElement = document.getElementById('total-price');
    
    function calculatePrice() {
        if (checkInInput.value && checkOutInput.value) {
            const checkIn = new Date(checkInInput.value);
            const checkOut = new Date(checkOutInput.value);
            const days = Math.max(1, (checkOut - checkIn) / (1000 * 60 * 60 * 24));
            const total = (days * pricePerNight).toFixed(2);
            totalPriceElement.textContent = 'Ksh ' + total;
        }
    }
    
    checkInInput.addEventListener('change', calculatePrice);
    checkOutInput.addEventListener('change', calculatePrice);
});
</script>

<?php include '../includes/footer.php'; ?>
