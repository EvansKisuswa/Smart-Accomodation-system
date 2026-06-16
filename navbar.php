<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? 'guest';
?>
<nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-8">
                <a href="<?php echo BASE_URL; ?>" class="font-bold text-xl text-blue-600">Smart Accommodation</a>
                <div class="hidden md:flex space-x-4">
                    <a href="<?php echo BASE_URL; ?>browse_rooms.php" class="text-gray-700 hover:text-blue-600">Browse Rooms</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($role === 'admin'): ?>
                            <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                            <a href="<?php echo BASE_URL; ?>admin/rooms.php" class="text-gray-700 hover:text-blue-600">Rooms</a>
                            <a href="<?php echo BASE_URL; ?>admin/bookings.php" class="text-gray-700 hover:text-blue-600">Bookings</a>
                            <a href="<?php echo BASE_URL; ?>admin/payments.php" class="text-gray-700 hover:text-blue-600">Payments</a>
                            <a href="<?php echo BASE_URL; ?>admin/reports.php" class="text-gray-700 hover:text-blue-600">Reports</a>
                            <a href="<?php echo BASE_URL; ?>admin/users.php" class="text-gray-700 hover:text-blue-600">Users</a>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>user/dashboard.php" class="text-gray-700 hover:text-blue-600">Dashboard</a>
                            <a href="<?php echo BASE_URL; ?>user/my_bookings.php" class="text-gray-700 hover:text-blue-600">My Bookings</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="<?php echo BASE_URL; ?><?php echo ($role === 'admin') ? 'admin/profile.php' : 'user/profile.php'; ?>" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-user-circle"></i> Profile
                    </a>
                    <a href="<?php echo BASE_URL; ?>auth/logout.php" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Logout</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>auth/login.php" class="text-gray-700 hover:text-blue-600">Login</a>
                    <a href="<?php echo BASE_URL; ?>auth/register.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
