<?php
session_start();
require_once '../config/db.php';
require_once '../includes/auth_check.php';

define('BASE_URL', '../');
check_user();

$page_title = 'Payments';
$user_id = $_SESSION['user_id'];
$booking_id = intval($_GET['booking_id'] ?? 0);

// Fetch booking details if provided
$booking = null;
if ($booking_id > 0) {
    $query = "SELECT b.*, r.room_number FROM bookings b 
              JOIN rooms r ON b.room_id = r.id 
              WHERE b.id = ? AND b.user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $booking_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $booking = $result->fetch_assoc();
    }
    $stmt->close();
}

$payment_error = '';
$payment_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_payment']) && $booking) {
    $payment_method_type = $_POST['payment_method'] ?? '';
    $payment_details = trim($_POST['payment_details'] ?? '');
    $amount = $booking['total_price'];

    if (!in_array($payment_method_type, ['mpesa', 'bank'], true)) {
        $payment_error = 'Please select a valid payment method.';
    } elseif (empty($payment_details)) {
        $payment_error = 'Please enter your Mpesa phone number or bank details.';
    } else {
        if ($payment_method_type === 'mpesa') {
            $payment_details = preg_replace('/[^0-9+]/', '', $payment_details);
            if (!preg_match('/^\+?[0-9]{9,15}$/', $payment_details)) {
                $payment_error = 'Please enter a valid Mpesa phone number (digits only, optional +).';
            }
        } else {
            $payment_details = preg_replace('/[^A-Za-z0-9\s\-]/', '', $payment_details);
            if (strlen($payment_details) < 6) {
                $payment_error = 'Please enter a valid bank account or reference number.';
            }
        }
    }

    if (empty($payment_error)) {
        $payment_method = ucfirst($payment_method_type) . ': ' . $payment_details;
        $transaction_id = uniqid(strtoupper($payment_method_type) . '_', true);
        $status = 'pending';

        $insert_query = "INSERT INTO payments (booking_id, amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param('idsss', $booking_id, $amount, $payment_method, $transaction_id, $status);

        if ($insert_stmt->execute()) {
            $payment_success = 'Payment details submitted successfully. Your payment is pending verification.';
        } else {
            $payment_error = 'Unable to submit payment at this time. Please try again.';
        }
        $insert_stmt->close();
    }
}

// Fetch all user payments
$query = "SELECT p.*, b.id as booking_id, r.room_number FROM payments p 
          JOIN bookings b ON p.booking_id = b.id 
          JOIN rooms r ON b.room_id = r.id 
          WHERE b.user_id = ? 
          ORDER BY p.payment_date DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$payments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<?php include '../includes/header.php'; ?>
<?php include '../includes/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold text-gray-800 mb-8">Payments</h1>
    
    <?php if ($booking): ?>
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Complete Payment</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h3 class="font-bold text-gray-800 mb-4">Booking Details</h3>
                <p class="text-gray-600 mb-2"><strong>Room:</strong> <?php echo htmlspecialchars($booking['room_number']); ?></p>
                <p class="text-gray-600 mb-2"><strong>Check-in:</strong> <?php echo htmlspecialchars($booking['check_in_date']); ?></p>
                <p class="text-gray-600 mb-2"><strong>Check-out:</strong> <?php echo htmlspecialchars($booking['check_out_date']); ?></p>
                <p class="text-gray-600 mb-4"><strong>Amount Due:</strong> Ksh <?php echo htmlspecialchars($booking['total_price']); ?></p>
            </div>
            
            <div class="bg-blue-50 p-6 rounded-lg">
                <h3 class="font-bold text-gray-800 mb-4">Payment Methods</h3>
                <?php if (!empty($payment_error)): ?>
                    <div class="mb-4 text-red-700 bg-red-100 border border-red-200 rounded-lg p-3">
                        <?php echo htmlspecialchars($payment_error); ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($payment_success)): ?>
                    <div class="mb-4 text-green-700 bg-green-100 border border-green-200 rounded-lg p-3">
                        <?php echo htmlspecialchars($payment_success); ?>
                    </div>
                <?php endif; ?>
                <form method="post">
                    <input type="hidden" name="booking_id" value="<?php echo htmlspecialchars($booking['id']); ?>">
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Payment Method</label>
                        <div class="flex gap-4">
                            <label class="flex items-center gap-2">
                                <input type="radio" name="payment_method" value="mpesa" checked onchange="updatePaymentLabel()">
                                <span>Mpesa</span>
                            </label>
                            <label class="flex items-center gap-2">
                                <input type="radio" name="payment_method" value="bank" onchange="updatePaymentLabel()">
                                <span>Bank</span>
                            </label>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label id="payment-details-label" for="payment_details" class="block text-gray-700 font-medium mb-2">Mpesa Phone Number</label>
                        <input type="text" id="payment_details" name="payment_details" placeholder="Enter Mpesa phone number" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="<?php echo htmlspecialchars($_POST['payment_details'] ?? ''); ?>">
                        <p class="text-sm text-gray-500 mt-1">Enter your Mpesa phone number or bank account/reference to submit payment.</p>
                    </div>
                    <button type="submit" name="submit_payment" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">Submit Payment Details</button>
                </form>
            </div>
            <script>
                function updatePaymentLabel() {
                    const mpesaRadio = document.querySelector('input[name="payment_method"][value="mpesa"]');
                    const label = document.getElementById('payment-details-label');
                    const input = document.getElementById('payment_details');
                    if (mpesaRadio.checked) {
                        label.textContent = 'Mpesa Phone Number';
                        input.placeholder = 'Enter Mpesa phone number';
                    } else {
                        label.textContent = 'Bank Account or Reference';
                        input.placeholder = 'Enter bank account or reference';
                    }
                }
            </script>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-2xl font-bold text-gray-800">Payment History</h2>
        </div>
        
        <?php if (empty($payments)): ?>
            <div class="p-6">
                <p class="text-gray-600">No payments found.</p>
            </div>
        <?php else: ?>
            <table class="w-full">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Booking</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Amount</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Method</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-gray-700">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php foreach ($payments as $payment): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">Room <?php echo htmlspecialchars($payment['room_number']); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-900">Ksh <?php echo htmlspecialchars($payment['amount']); ?></td>
                        <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($payment['payment_method']); ?></td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo $payment['status'] === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                <?php echo htmlspecialchars(ucfirst($payment['status'])); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900"><?php echo htmlspecialchars($payment['payment_date']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
