<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_admin();

$page_title = 'Edit Room';
$error = '';
$success = '';

$room_id = intval($_GET['id'] ?? 0);
if ($room_id <= 0) {
    header('Location: rooms.php');
    exit();
}

// Fetch room details
$query = "SELECT * FROM rooms WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $room_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: rooms.php');
    exit();
}

$room = $result->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = trim($_POST['room_number'] ?? '');
    $room_type = trim($_POST['room_type'] ?? '');
    $price_per_night = floatval($_POST['price_per_night'] ?? 0);
    $capacity = intval($_POST['capacity'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $is_available = isset($_POST['is_available']) ? 1 : 0;
    // Handle image upload (only replace if a new image is uploaded)
    $image_filename = $room['image'] ?? null;
    if (!empty($_FILES['image']['name'])) {
        $img = $_FILES['image'];
        $ext = pathinfo($img['name'], PATHINFO_EXTENSION);
        $image_filename = uniqid('room_') . '.' . $ext;
        $target = __DIR__ . '/../assets/images/rooms/' . $image_filename;
        move_uploaded_file($img['tmp_name'], $target);
    }
    
    if (empty($room_number) || empty($room_type) || $price_per_night <= 0 || $capacity <= 0) {
        $error = 'All fields are required and must be valid.';
    } else {
        $update_query = "UPDATE rooms SET room_number=?, room_type=?, price_per_night=?, capacity=?, description=?, is_available=?, image=? WHERE id=?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("ssdisisi", $room_number, $room_type, $price_per_night, $capacity, $description, $is_available, $image_filename, $room_id);
        
        if ($update_stmt->execute()) {
            $success = 'Room updated successfully!';
        } else {
            $error = 'Error updating room. Please try again.';
        }
        $update_stmt->close();
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Edit Room</h1>
    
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
                <label for="room_number" class="block text-gray-700 font-medium mb-2">Room Number</label>
                <input type="text" id="room_number" name="room_number" value="<?php echo htmlspecialchars($room['room_number']); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="room_type" class="block text-gray-700 font-medium mb-2">Room Type</label>
                <select id="room_type" name="room_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="Single" <?php echo $room['room_type'] === 'Single' ? 'selected' : ''; ?>>Single</option>
                    <option value="Double" <?php echo $room['room_type'] === 'Double' ? 'selected' : ''; ?>>Double</option>
                    <option value="Suite" <?php echo $room['room_type'] === 'Suite' ? 'selected' : ''; ?>>Suite</option>
                    <option value="Deluxe" <?php echo $room['room_type'] === 'Deluxe' ? 'selected' : ''; ?>>Deluxe</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label for="price_per_night" class="block text-gray-700 font-medium mb-2">Price per Night ($)</label>
                <input type="number" id="price_per_night" name="price_per_night" step="0.01" value="<?php echo htmlspecialchars($room['price_per_night']); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="capacity" class="block text-gray-700 font-medium mb-2">Capacity</label>
                <input type="number" id="capacity" name="capacity" value="<?php echo htmlspecialchars($room['capacity']); ?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea id="description" name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($room['description']); ?></textarea>
            </div>
            
            <div class="mb-4">
                <label for="image" class="block text-gray-700 font-medium mb-2">Room Image</label>
                <?php if (!empty($room['image'])): ?>
                    <div class="mb-2">
                        <img src="<?php echo htmlspecialchars('../assets/images/rooms/' . $room['image']); ?>" alt="Current room image" class="h-32 w-32 object-cover rounded-lg border border-gray-300">
                        <p class="text-sm text-gray-600 mt-1">Current image</p>
                    </div>
                <?php endif; ?>
                <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <p class="text-sm text-gray-500 mt-1">Upload a new picture to replace the current room image (optional)</p>
            </div>
            
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_available" <?php echo $room['is_available'] ? 'checked' : ''; ?> class="mr-2">
                    <span class="text-gray-700">Available</span>
                </label>
            </div>
            
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Update Room
                </button>
                <a href="rooms.php" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
