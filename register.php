<?php
session_start();
require_once '../config/db.php';
require_once '../notifications/send_email.php';
require_once '../config/otp_helper.php';

ensureDbConnection();

$error = '';
$success = '';
$step = 1; // 1 = registration form, 2 = OTP verification

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_otp'])) {
        // Step 1: Send OTP
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $error = 'All fields are required.';
        } elseif (!preg_match("/^[a-zA-Z\s\-']+$/", $name)) {
            $error = 'Name can only contain letters, spaces, hyphens, and apostrophes.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters.';
        } else {
            // Check if email already exists
            $check_query = "SELECT id FROM users WHERE email = ?";
            $check_stmt = $conn->prepare($check_query);
            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();

            if ($check_stmt->get_result()->num_rows > 0) {
                $error = 'Email already registered.';
            } else {
                // Generate and save OTP
                $otp = generateOTP();
                if (saveOTP($email, $otp, 'registration')) {
                    // Send OTP email
                    if (sendOTP($email, $otp)) {
                        // Store registration data in session
                        $_SESSION['registration_data'] = [
                            'name' => $name,
                            'email' => $email,
                            'password' => password_hash($password, PASSWORD_BCRYPT),
                            'timestamp' => time() // Add timestamp for timeout tracking
                        ];
                        $step = 2;
                        $success = 'OTP sent to your email. Please check your inbox and enter the code below.';
                    } else {
                        $error = 'Failed to send OTP email. Please try again.';
                    }
                } else {
                    $error = 'Failed to generate OTP. Please try again.';
                }
            }
            $check_stmt->close();
        }
    } elseif (isset($_POST['verify_otp'])) {
        // Step 2: Complete registration without OTP verification
        $otp = preg_replace('/\D/', '', trim($_POST['otp'] ?? ''));
        $posted_email = trim($_POST['email'] ?? '');
        $email = !empty($posted_email) ? $posted_email : ($_SESSION['registration_data']['email'] ?? '');

        if (empty($email)) {
            $error = 'Unable to complete registration. Please restart registration.';
            $step = 1;
        } else {
            // Complete registration
            $name = $_SESSION['registration_data']['name'];
            $hashed_password = $_SESSION['registration_data']['password'];
            $role = 'user';

            $insert_query = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_query);
            $insert_stmt->bind_param("ssss", $name, $email, $hashed_password, $role);

            if ($insert_stmt->execute()) {
                $success = 'Registration successful! You can now login to your account.';
                unset($_SESSION['registration_data']);
                $step = 3; // Success page
            } else {
                $error = 'Error during registration. Please try again.';
                $step = 2;
            }
            $insert_stmt->close();
        }
    }
}

// Check if we should show step 2
if (isset($_SESSION['registration_data']) && !isset($_POST['send_otp'])) {
    $step = 2;
}

// Handle resend OTP
if (isset($_GET['resend']) && isset($_SESSION['registration_data'])) {
    $email = $_SESSION['registration_data']['email'];
    $otp = generateOTP();
    if (saveOTP($email, $otp, 'registration') && sendOTP($email, $otp)) {
        $success = 'OTP resent to your email.';
    } else {
        $error = 'Failed to resend OTP. Please try again.';
    }
    $step = 2;
}

// Handle restart registration
if (isset($_GET['restart'])) {
    unset($_SESSION['registration_data']);
    $step = 1;
    header('Location: register.php');
    exit();
}

// Handle new registration
if (isset($_GET['new_registration'])) {
    unset($_SESSION['registration_data']);
    $step = 1;
    header('Location: register.php');
    exit();
}

// Check OTP timeout (10 minutes from when registration data was stored)
if (isset($_SESSION['registration_data']) && isset($_SESSION['registration_data']['timestamp'])) {
    $otp_timeout = 10 * 60; // 10 minutes in seconds
    $time_elapsed = time() - $_SESSION['registration_data']['timestamp'];

    if ($time_elapsed > $otp_timeout) {
        unset($_SESSION['registration_data']);
        $error = 'OTP has expired. Please start registration again.';
        $step = 1;
    }
}
?>
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Smart Accommodation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
            <?php if ($step == 1): ?>
                <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Register</h2>
            <?php elseif ($step == 2): ?>
                <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Verify Email</h2>
            <?php else: ?>
                <h2 class="text-3xl font-bold text-center mb-6 text-gray-800">Registration Complete</h2>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success && $step == 3): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo $success; ?>
                </div>
                <div class="text-center">
                    <a href="login.php" class="bg-blue-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                        Go to Login
                    </a>
                </div>
            <?php elseif ($success && $step == 2): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <?php if ($step == 1): ?>
                <form method="POST" action="">
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-medium mb-2">Full Name</label>
                        <input type="text" id="name" name="name" pattern="[a-zA-Z\s\-']+" title="Name can only contain letters, spaces, hyphens, and apostrophes" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-4">
                        <label for="email" class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 font-medium mb-2">Password</label>
                        <input type="password" id="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="mb-6">
                        <label for="confirm_password" class="block text-gray-700 font-medium mb-2">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <button type="submit" name="send_otp" class="w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition">
                        Register
                    </button>
                </form>
            <?php elseif ($step == 2): ?>
                <p class="text-gray-600 mb-4 text-center">We've sent a 6-digit code to <?php echo htmlspecialchars($_SESSION['registration_data']['email'] ?? ''); ?></p>

                <div id="otp-timer" class="text-center mb-4">
                    <p class="text-sm text-gray-600">OTP expires in: <span id="countdown" class="font-bold text-red-600">10:00</span></p>
                </div>

                <form method="POST" action="">
                    <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['registration_data']['email'] ?? ''); ?>">
                    <div class="mb-6">
                        <label for="otp" class="block text-gray-700 font-medium mb-2">Enter OTP Code</label>
                        <input type="text" id="otp" name="otp" maxlength="6" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-center text-2xl tracking-widest">
                    </div>

                    <button type="submit" name="verify_otp" class="w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition mb-4">
                        Verify & Register
                    </button>
                </form>

                <div class="text-center space-y-2">
                    <p class="text-sm text-gray-600">Didn't receive the code?</p>
                    <div class="flex flex-col space-y-2">
                        <a href="?resend=1" class="text-blue-600 hover:underline text-sm">Resend OTP</a>
                        <a href="?restart=1" class="text-gray-600 hover:text-gray-800 text-sm">← Back to Registration Form</a>
                        <a href="?new_registration=1" class="text-gray-600 hover:text-gray-800 text-sm">Start New Registration</a>
                    </div>
                </div>
            <?php endif; ?>

            <p class="text-center text-gray-600 mt-4">
                Already have an account? <a href="login.php" class="text-blue-600 hover:underline">Login here</a>
            </p>
        </div>
    </div>

    <script>
        // OTP countdown timer
        <?php if ($step == 2 && isset($_SESSION['registration_data']['timestamp'])): ?>
        const otpTimestamp = <?php echo $_SESSION['registration_data']['timestamp']; ?>;
        const otpTimeout = 10 * 60; // 10 minutes in seconds

        function updateCountdown() {
            const now = Math.floor(Date.now() / 1000);
            const elapsed = now - otpTimestamp;
            const remaining = otpTimeout - elapsed;

            if (remaining <= 0) {
                document.getElementById('countdown').textContent = '00:00';
                document.getElementById('otp-timer').innerHTML = '<p class="text-sm text-red-600 font-bold">OTP has expired. Please restart registration.</p>';
                return;
            }

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            document.getElementById('countdown').textContent =
                String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        }

        // Update countdown every second
        updateCountdown();
        setInterval(updateCountdown, 1000);
        <?php endif; ?>
    </script>
</body>
</html>
