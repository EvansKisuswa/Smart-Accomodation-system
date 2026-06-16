<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_admin();

$page_title = 'Add Room';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = trim($_POST['room_number'] ?? '');
    $room_type = trim($_POST['room_type'] ?? '');
    $price_per_night = floatval($_POST['price_per_night'] ?? 0);
    $capacity = intval($_POST['capacity'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    // Handle image upload
    $image_filename = null;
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
        $query = "INSERT INTO rooms (room_number, room_type, price_per_night, capacity, description, is_available, image) VALUES (?, ?, ?, ?, ?, 1, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssdiss", $room_number, $room_type, $price_per_night, $capacity, $description, $image_filename);
        
        if ($stmt->execute()) {
            $success = 'Room added successfully!';
            header('Refresh: 2; url=rooms.php');
        } else {
            $error = 'Error adding room. Please try again.';
        }
        $stmt->close();
    }
}
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Add New Room</h1>
    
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
                <input type="text" id="room_number" name="room_number" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="room_type" class="block text-gray-700 font-medium mb-2">Room Type</label>
                <select id="room_type" name="room_type" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Select type</option>
                    <option value="Single">Single</option>
                    <option value="Double">Double</option>
                    <option value="Suite">Suite</option>
                    <option value="Deluxe">Deluxe</option>
                </select>
            </div>
            
            <div class="mb-4">
                <label for="price_per_night" class="block text-gray-700 font-medium mb-2">Price per Night (Ksh)</label>
                <input type="number" id="price_per_night" name="price_per_night" step="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-4">
                <label for="capacity" class="block text-gray-700 font-medium mb-2">Capacity</label>
                <input type="number" id="capacity" name="capacity" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            
            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
                <textarea id="description" name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>
            
            <div class="mb-6">
                <label for="image" class="block text-gray-700 font-medium mb-2">Room Image</label>
                <input type="file" id="image" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <p class="text-sm text-gray-600 mt-1">Upload a picture of the room for customers to see</p>
            </div>
            
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Add Room
                </button>
                <a href="rooms.php" class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
