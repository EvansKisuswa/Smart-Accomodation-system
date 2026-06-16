<?php
// Payment Configuration (Stripe, PayPal, etc.)

// Stripe Configuration
define('STRIPE_PUBLIC_KEY', 'pk_test_YOUR_PUBLIC_KEY');
define('STRIPE_SECRET_KEY', 'sk_test_YOUR_SECRET_KEY');

// PayPal Configuration
define('PAYPAL_MODE', 'sandbox'); // 'sandbox' or 'live'
define('PAYPAL_CLIENT_ID', 'YOUR_CLIENT_ID');
define('PAYPAL_SECRET', 'YOUR_SECRET');

// Email Configuration for Payments
define('PAYMENT_EMAIL', 'payments@smartaccommodation.com');
define('ADMIN_EMAIL', 'admin@smartaccommodation.com');

// Payment Status
define('PAYMENT_PENDING', 'pending');
define('PAYMENT_COMPLETED', 'completed');
define('PAYMENT_FAILED', 'failed');
define('PAYMENT_CANCELLED', 'cancelled');
?>
