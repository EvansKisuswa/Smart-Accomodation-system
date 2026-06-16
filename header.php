<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Smart Accommodation' : 'Smart Accommodation System'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<?php
// Determine base URL for assets (set by pages that include this header). Fall back to root.
$base = defined('BASE_URL') ? BASE_URL : '';
// Path to hotel background image - place your hotel picture at this location:
$hotel_bg = $base . 'assets/images/hotel_building.jpg';
?>
<body class="bg-fixed bg-cover bg-center flex flex-col min-h-screen" style="background-image: linear-gradient(rgba(255,255,255,0.15), rgba(255,255,255,0.15)), url('<?php echo htmlspecialchars($hotel_bg); ?>'); background-color: #f3f4f6;">
<div class="flex-1">
