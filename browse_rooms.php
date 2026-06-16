<?php
session_start();
require_once 'config/db.php';

$page_title = 'Browse Rooms';

// Fetch all available rooms
$query = "SELECT * FROM rooms WHERE is_available = 1 ORDER BY price_per_night ASC";
$result = $conn->query($query);
$rooms = $result->fetch_all(MYSQLI_ASSOC);

// Get filter values if search is performed
$room_type_filter = isset($_GET['room_type']) ? trim($_GET['room_type']) : '';
$max_price_filter = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 0;

// Apply filters if provided
if (!empty($room_type_filter) || $max_price_filter > 0) {
    $rooms = array_filter($rooms, function($room) use ($room_type_filter, $max_price_filter) {
        $type_match = empty($room_type_filter) || $room['room_type'] === $room_type_filter;
        $price_match = $max_price_filter <= 0 || $room['price_per_night'] <= $max_price_filter;
        return $type_match && $price_match;
    });
}

$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Smart Accommodation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        (function(){
            if(!window.chatbase || window.chatbase("getState") !== "initialized"){
                window.chatbase = (...arguments) => {
                    if(!window.chatbase.q){window.chatbase.q = [];}
                    window.chatbase.q.push(arguments);
                };
                window.chatbase = new Proxy(window.chatbase, {
                    get(target, prop){
                        if(prop === "q"){return target.q;}
                        return (...args) => target(prop, ...args);
                    }
                });
            }
            const onLoad = function(){
                const script = document.createElement("script");
                script.src = "https://www.chatbase.co/embed.min.js";
                script.id = "bk3AwWUYImPSOMkpHAslB";
                script.domain = "www.chatbase.co";
                document.head.appendChild(script);
            };
            if(document.readyState === "complete"){
                onLoad();
            } else {
                window.addEventListener("load", onLoad);
            }
        })();
    </script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <a href="index.php" class="font-bold text-xl text-blue-600">
                        <i class="fas fa-building"></i> Smart Accommodation
                    </a>
                    <div class="hidden md:flex space-x-4">
                        <a href="browse_rooms.php" class="text-blue-600 font-medium hover:text-blue-800">Browse Rooms</a>
                        <a href="about.php" class="text-gray-700 hover:text-blue-600">About Us</a>
                        <a href="contact.php" class="text-gray-700 hover:text-blue-600">Contact</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if ($is_logged_in): ?>
                        <a href="user/dashboard.php" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                        <a href="auth/logout.php" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Logout</a>
                    <?php else: ?>
                        <a href="auth/login.php" class="text-gray-700 hover:text-blue-600 font-medium">Login</a>
                        <a href="auth/register.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <h1 class="text-4xl font-bold mb-2">Find Your Perfect Room</h1>
            <p class="text-lg opacity-90">Browse our selection of comfortable and affordable accommodations</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Search and Filter Section -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Search & Filter</h2>
            <form method="GET" action="browse_rooms.php" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="room_type" class="block text-gray-700 font-medium mb-2">Room Type</label>
                    <select id="room_type" name="room_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Types</option>
                        <option value="Single" <?php echo $room_type_filter === 'Single' ? 'selected' : ''; ?>>Single</option>
                        <option value="Double" <?php echo $room_type_filter === 'Double' ? 'selected' : ''; ?>>Double</option>
                        <option value="Suite" <?php echo $room_type_filter === 'Suite' ? 'selected' : ''; ?>>Suite</option>
                        <option value="Deluxe" <?php echo $room_type_filter === 'Deluxe' ? 'selected' : ''; ?>>Deluxe</option>
                    </select>
                </div>

                <div>
                    <label for="max_price" class="block text-gray-700 font-medium mb-2">Max Price per Night</label>
                    <input type="number" id="max_price" name="max_price" step="10" placeholder="Any" 
                           value="<?php echo $max_price_filter > 0 ? $max_price_filter : ''; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>

                <div class="flex items-end gap-2">
                    <a href="browse_rooms.php" class="flex-1 bg-gray-300 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-400 text-center font-medium">
                        Clear
                    </a>
                </div>
            </form>
        </div>

        <!-- Rooms Grid -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Available Rooms 
                    <span class="text-sm text-gray-600">(<?php echo count($rooms); ?> found)</span>
                </h2>
            </div>

            <?php if (empty($rooms)): ?>
                <div class="bg-white rounded-lg shadow p-12 text-center">
                    <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">No Rooms Found</h3>
                    <p class="text-gray-600 mb-6">Try adjusting your search filters.</p>
                    <a href="browse_rooms.php" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        View All Rooms
                    </a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($rooms as $room): ?>
                    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                        <!-- Room Image -->
                        <?php if (!empty($room['image'])): ?>
                        <div class="h-48 overflow-hidden">
                            <img src="assets/images/rooms/<?php echo htmlspecialchars($room['image']); ?>" alt="Room <?php echo htmlspecialchars($room['room_number']); ?>" class="w-full h-48 object-cover">
                        </div>
                        <?php else: ?>
                        <div class="bg-gradient-to-br from-blue-400 to-blue-600 h-48 flex items-center justify-center">
                            <i class="fas fa-door-open text-white text-6xl opacity-50"></i>
                        </div>
                        <?php endif; ?>

                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-xl font-bold text-gray-800">Room <?php echo htmlspecialchars($room['room_number']); ?></h3>
                                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full">
                                    <?php echo htmlspecialchars($room['room_type']); ?>
                                </span>
                            </div>

                            <div class="space-y-2 text-gray-600 mb-4 text-sm">
                                <p><i class="fas fa-users text-blue-600 w-4"></i> <strong>Capacity:</strong> <?php echo htmlspecialchars($room['capacity']); ?> guests</p>
                                <p><i class="fas fa-money-bill-wave text-green-600 w-4"></i> <strong>Price:</strong> Ksh <?php echo htmlspecialchars($room['price_per_night']); ?>/night</p>
                            </div>

                            <p class="text-gray-600 text-sm mb-6 line-clamp-2">
                                <?php echo htmlspecialchars($room['description']); ?>
                            </p>

                            <?php if ($is_logged_in): ?>
                                <a href="user/book_room.php?id=<?php echo $room['id']; ?>" class="block w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 text-center font-bold transition">
                                    <i class="fas fa-calendar-check"></i> Book Now
                                </a>
                            <?php else: ?>
                                <a href="auth/login.php?redirect=<?php echo urlencode('user/book_room.php?id=' . $room['id']); ?>" class="block w-full bg-blue-600 text-white px-4 py-3 rounded-lg hover:bg-blue-700 text-center font-bold transition">
                                    <i class="fas fa-calendar-check"></i> Login to Book
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Info Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-12">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <i class="fas fa-check-circle text-green-600 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Easy Booking</h3>
                <p class="text-gray-600">Simple and quick booking process with no hidden charges</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <i class="fas fa-shield-alt text-blue-600 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Secure Payment</h3>
                <p class="text-gray-600">Safe and secure payment processing with multiple options</p>
            </div>
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <i class="fas fa-headset text-purple-600 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">24/7 Support</h3>
                <p class="text-gray-600">Dedicated customer support available round the clock</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="font-bold text-lg mb-4">Smart Accommodation</h3>
                    <p class="text-gray-400">Your trusted platform for finding and managing accommodations.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Quick Links</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="browse_rooms.php" class="hover:text-white">Browse Rooms</a></li>
                        <li><a href="#" class="hover:text-white">About Us</a></li>
                        <li><a href="#" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Support</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">FAQ</a></li>
                        <li><a href="#" class="hover:text-white">Help Center</a></li>
                        <li><a href="#" class="hover:text-white">Contact Support</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Contact</h4>
                    <p class="text-gray-400">Email: info@smartaccommodation.com</p>
                    <p class="text-gray-400">Phone: +1 (555) 123-4567</p>
                </div>
            </div>
            <hr class="border-gray-700 mb-8">
            <div class="text-center text-gray-400">
                <p>&copy; 2024 Smart Accommodation System. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
