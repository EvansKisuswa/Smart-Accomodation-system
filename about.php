<?php
session_start();
require_once 'config/db.php';

$page_title = 'About Us';
$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Smart Accommodation</title>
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
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <a href="index.php" class="font-bold text-xl text-blue-600">
                        <i class="fas fa-building"></i> Smart Accommodation
                    </a>
                    <div class="hidden md:flex space-x-4">
                        <a href="browse_rooms.php" class="text-gray-700 hover:text-blue-600">Browse Rooms</a>
                        <a href="about.php" class="text-blue-600 font-medium">About Us</a>
                        <a href="contact.php" class="text-gray-700 hover:text-blue-600">Contact</a>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <?php if ($is_logged_in): ?>
                        <a href="<?php echo $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'; ?>" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                        <a href="auth/logout.php" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Logout</a>
                    <?php else: ?>
                        <a href="auth/login.php" class="text-gray-700 hover:text-blue-600 font-medium">Login</a>
                        <a href="auth/register.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex-1">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
            <div class="max-w-7xl mx-auto px-4">
                <h1 class="text-4xl font-bold mb-2">About Smart Accommodation</h1>
                <p class="text-lg opacity-90">Learn more about our mission and services</p>
            </div>
        </div>

        <!-- About Content -->
        <div class="max-w-7xl mx-auto px-4 py-12">
            <!-- Mission Section -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Our Mission</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    Smart Accommodation is dedicated to providing easy and convenient access to quality accommodation solutions. 
                    We believe that finding the perfect room should be simple, transparent, and accessible to everyone.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Our platform connects guests with property owners, making the booking process seamless and secure for both parties.
                </p>
            </div>

            <!-- Why Choose Us -->
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-8">Why Choose Us?</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-search text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Easy Search</h3>
                        <p class="text-gray-600">Find available rooms quickly with our advanced search and filter options.</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-lock text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Secure Booking</h3>
                        <p class="text-gray-600">Your bookings and payments are protected with secure encryption technology.</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-headset text-blue-600 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">24/7 Support</h3>
                        <p class="text-gray-600">Our dedicated support team is always ready to help you with any questions.</p>
                    </div>
                </div>
            </div>

            <!-- Our Team -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Our Team</h2>
                <p class="text-gray-600 leading-relaxed">
                    Smart Accommodation is built by a team of dedicated professionals passionate about revolutionizing the accommodation industry. 
                    We bring together expertise in technology, hospitality, and customer service to create the best booking experience possible.
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-8 py-4 text-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-gray-400 mb-2 md:mb-0">
                    <p>&copy; 2024 Smart Accommodation System. All rights reserved.</p>
                </div>
                <div class="flex space-x-6 text-gray-400">
                    <a href="about.php" class="hover:text-white text-xs">About Us</a>
                    <a href="contact.php" class="hover:text-white text-xs">Contact</a>
                    <a href="#" class="hover:text-white text-xs">Privacy Policy</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
