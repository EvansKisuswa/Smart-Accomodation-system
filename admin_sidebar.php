<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="w-64 bg-gray-900 text-white min-h-screen p-6 fixed left-0 top-0 mt-0">
    <!-- Logo -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-blue-400">Admin Panel</h2>
        <p class="text-gray-400 text-sm mt-1">Smart Accommodation</p>
    </div>

    <!-- Navigation Menu -->
    <nav class="space-y-2">
        <!-- Dashboard -->
        <a href="<?php echo BASE_URL; ?>admin/dashboard.php" 
           class="flex items-center px-4 py-3 rounded-lg <?php echo $current_page === 'dashboard.php' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800'; ?> transition">
            <i class="fas fa-chart-line mr-3"></i>
            <span>Dashboard</span>
        </a>

        <!-- Rooms Management -->
        <a href="<?php echo BASE_URL; ?>admin/rooms.php" 
           class="flex items-center px-4 py-3 rounded-lg <?php echo $current_page === 'rooms.php' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800'; ?> transition">
            <i class="fas fa-door-open mr-3"></i>
            <span>Rooms</span>
        </a>

        <!-- Add Room -->
        <a href="<?php echo BASE_URL; ?>admin/add_room.php" 
           class="flex items-center px-4 py-3 rounded-lg <?php echo $current_page === 'add_room.php' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800'; ?> transition ml-4">
            <i class="fas fa-plus mr-3"></i>
            <span>Add Room</span>
        </a>

        <!-- Bookings -->
        <a href="<?php echo BASE_URL; ?>admin/bookings.php" 
           class="flex items-center px-4 py-3 rounded-lg <?php echo $current_page === 'bookings.php' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800'; ?> transition">
            <i class="fas fa-calendar mr-3"></i>
            <span>Bookings</span>
        </a>

        <!-- Payments -->
        <a href="<?php echo BASE_URL; ?>admin/payments.php" 
           class="flex items-center px-4 py-3 rounded-lg <?php echo $current_page === 'payments.php' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800'; ?> transition">
            <i class="fas fa-credit-card mr-3"></i>
            <span>Payments</span>
        </a>

        <!-- Reports -->
        <a href="<?php echo BASE_URL; ?>admin/reports.php" 
           class="flex items-center px-4 py-3 rounded-lg <?php echo $current_page === 'reports.php' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800'; ?> transition">
            <i class="fas fa-chart-bar mr-3"></i>
            <span>Reports</span>
        </a>

        <!-- Users Management -->
        <a href="<?php echo BASE_URL; ?>admin/users.php" 
           class="flex items-center px-4 py-3 rounded-lg <?php echo $current_page === 'users.php' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800'; ?> transition">
            <i class="fas fa-users mr-3"></i>
            <span>Users</span>
        </a>

        <!-- Divider -->
        <hr class="border-gray-700 my-4">

        <!-- Profile -->
        <a href="<?php echo BASE_URL; ?>admin/profile.php" 
           class="flex items-center px-4 py-3 rounded-lg <?php echo $current_page === 'profile.php' ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-800'; ?> transition">
            <i class="fas fa-user-circle mr-3"></i>
            <span>Profile</span>
        </a>

        <!-- Logout -->
        <a href="<?php echo BASE_URL; ?>auth/logout.php" 
           class="flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-red-600 transition">
            <i class="fas fa-sign-out mr-3"></i>
            <span>Logout</span>
        </a>
    </nav>
</div>

<!-- Main Content Wrapper -->
<div class="ml-64">
