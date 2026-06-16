<?php
session_start();
require_once 'config/db.php';

$page_title = 'Contact Us';
$is_logged_in = isset($_SESSION['user_id']);
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        // Store message in database (you can add a contacts table)
        // For now, we'll just show a success message
        $success_message = 'Thank you for your message! We will get back to you soon.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Smart Accommodation</title>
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
                        <a href="about.php" class="text-gray-700 hover:text-blue-600">About Us</a>
                        <a href="contact.php" class="text-blue-600 font-medium">Contact</a>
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
                <h1 class="text-4xl font-bold mb-2">Contact Us</h1>
                <p class="text-lg opacity-90">We'd love to hear from you. Get in touch with us today!</p>
            </div>
        </div>

        <!-- Contact Content -->
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- Email -->
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-envelope text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Email</h3>
                    <p class="text-gray-600"><a href="mailto:info@smartaccommodation.com" class="text-blue-600 hover:underline">kisuswaevans@gmail.com</a></p>
                </div>

                <!-- Phone -->
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-phone text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Phone</h3>
                    <p class="text-gray-600"><a href="tel:+254727705177" class="text-blue-600 hover:underline">+254727705177</a></p>
                </div>

                <!-- Location -->
                <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                    <div class="bg-blue-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Location</h3>
                    <p class="text-gray-600">20500 Main Campus, Eldoret, Kenya</p>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-lg shadow-lg p-8 max-w-2xl mx-auto">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">Send us a Message</h2>

                <?php if ($success_message): ?>
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>

                <?php if ($error_message): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-medium mb-2">Name</label>
                        <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-4">
                        <label for="subject" class="block text-gray-700 font-medium mb-2">Subject</label>
                        <input type="text" id="subject" name="subject" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-6">
                        <label for="message" class="block text-gray-700 font-medium mb-2">Message</label>
                        <textarea id="message" name="message" rows="5" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-8 py-4 text-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-gray-400 mb-2 md:mb-0">
                    <p>&copy; 2026 Smart Accommodation System. All rights reserved.</p>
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
