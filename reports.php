<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_admin();

$page_title = 'Reports';
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Reports</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Revenue Report</h2>
            <p class="text-gray-600">Total Revenue (This Month): Ksh 0</p>
            <p class="text-gray-600">Total Revenue (This Year): Ksh 0</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Occupancy Report</h2>
            <p class="text-gray-600">Occupancy Rate: 0%</p>
            <p class="text-gray-600">Available Rooms: 0</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Booking Trends</h2>
            <p class="text-gray-600">Chart placeholder for booking trends</p>
        </div>
        
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Top Rooms</h2>
            <p class="text-gray-600">List of most booked rooms</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
