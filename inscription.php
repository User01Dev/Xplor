<?php
// Start session
session_start();

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'xplor';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to sanitize input data (ONLY DECLARED ONCE)
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Get and sanitize form data
    $first_name = sanitizeInput($_POST['first_name']);
    $last_name = sanitizeInput($_POST['last_name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $city = sanitizeInput($_POST['city']);
    $state = sanitizeInput($_POST['state']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Basic validation
    $errors = [];
    
    if (empty($first_name)) $errors[] = "First name is required";
    if (empty($last_name)) $errors[] = "Last name is required";
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    // Phone validation - must be number and start with +216
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    } else {
        // Remove any spaces or special characters
        $phone_clean = preg_replace('/[^0-9+]/', '', $phone);
        
        // Check if it starts with +216
        if (!preg_match('/^\+216/', $phone)) {
            $errors[] = "Phone number must start with +216 (Tunisian number)";
        }
        
        // Check if it's a valid number (after +216 there should be 8 digits)
        if (!preg_match('/^\+216[0-9]{8}$/', $phone_clean)) {
            $errors[] = "Phone number must be in format +216XXXXXXXX (8 digits after +216)";
        }
    }
    
    if (empty($city)) $errors[] = "City is required";
    if (empty($state)) $errors[] = "State is required";
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    if (!isset($_POST['terms'])) {
        $errors[] = "You must agree to the Terms and Conditions";
    }
    
    // Check if email already exists
    if (empty($errors)) {
        $check_email = $conn->prepare("SELECT id FROM user WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();
        if ($check_email->num_rows > 0) {
            $errors[] = "Email already registered";
        }
        $check_email->close();
    }
    
    // Check if phone already exists
    if (empty($errors)) {
        $check_phone = $conn->prepare("SELECT id FROM user WHERE telephone = ?");
        $check_phone->bind_param("s", $phone);
        $check_phone->execute();
        $check_phone->store_result();
        if ($check_phone->num_rows > 0) {
            $errors[] = "Phone number already registered";
        }
        $check_phone->close();
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO user (firs_name, last_name, email, telephone, city, state, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $city, $state, $hashed_password);
        
        if ($stmt->execute()) {
            // Success - store user data in session
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['first_name'] = $first_name;
            $_SESSION['last_name'] = $last_name;
            $_SESSION['email'] = $email;
            $_SESSION['loggedin'] = true;
            
            // Set success flag in session to show popup on next page load
            $_SESSION['registration_success'] = true;
            
            // The popup will be shown by JavaScript and then redirect after 5 seconds
            // We'll stay on this page and let JavaScript handle the redirect
            
        } else {
            $errors[] = "Error: " . $stmt->error;
        }
        $stmt->close();
    }
    
    // If there are errors, store them in session
    if (!empty($errors)) {
        $_SESSION['signup_errors'] = $errors;
        $_SESSION['form_data'] = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'city' => $city,
            'state' => $state
        ];
    }
}

// Get errors and form data from session if they exist
$errors = isset($_SESSION['signup_errors']) ? $_SESSION['signup_errors'] : [];
$form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
$registration_success = isset($_SESSION['registration_success']) ? $_SESSION['registration_success'] : false;

// Clear session data (except success flag)
unset($_SESSION['signup_errors']);
unset($_SESSION['form_data']);
// Keep registration_success to show popup
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <meta charset="UTF-8">
      <link rel="icon" href="logo.png" type="image/x-icon">
    <title>Xplor Sign Up</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        .container {
            display: flex;
            height: 100vh;
        }

        /* Left image */
        .left {
            width: 50%;
        }

        .left img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Right form */
        .right {
            width: 50%;
            background: white;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 450px;
            padding: 30px;
        }

        /* Logo */
        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
            margin-bottom: 10px;
        }

        .logo-img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .logo-text {
            font-size: 28px;
            font-weight: bold;
            color: #003049;
        }

        /* Header */
       .single-line h3 {
            font-size: 20px;
            font-weight: bold;
            white-space: nowrap;
            overflow: visible;
            text-overflow: clip;
            width: 80%;
            display: block;
            color: #003049;
            margin-left: 0;
        }
        
        /* AMAZING ERROR AND SUCCESS STYLES */
        /* Error message styles - Modern and Beautiful */
        .error-container {
            background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            text-align: center;
            animation: slideInBounce 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 10px 25px rgba(255, 75, 43, 0.3);
            border-left: 5px solid #ff1744;
            position: relative;
            overflow: hidden;
        }
        
        .error-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: rgba(255, 255, 255, 0.3);
            animation: errorShine 2s infinite;
        }
        
        .error-container i {
            margin-right: 10px;
            font-size: 20px;
            animation: heartbeat 1.5s infinite;
        }
        
        .error-container ul {
            margin: 0;
            padding-left: 20px;
            text-align: left;
            margin-top: 10px;
        }
        
        .error-container li {
            margin-bottom: 5px;
            padding: 5px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .error-container li:last-child {
            border-bottom: none;
        }

        /* Form styling */
        form {
            margin-top: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            font-size: 14px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }

        /* Input styling with dark blue background */
        form input {
            width: 100%;
            padding: 14px;
            border-radius: 8px;
            border: 1px solid #003049;
            outline: none;
            font-size: 15px;
            background-color: #003049;
            color: white;
            transition: all 0.3s;
        }

        /* Placeholder styling */
        form input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }

        form input:focus {
            border-color: #0b5ed7;
            box-shadow: 0 0 0 2px rgba(11, 94, 215, 0.2);
        }
        
        /* Input error styling */
        .input-error {
            border: 2px solid #ff416c !important;
            background: linear-gradient(135deg, #fff5f7 0%, #ffeef1 100%) !important;
            color: #333 !important;
            animation: inputError 0.3s ease;
            box-shadow: 0 0 0 4px rgba(255, 65, 108, 0.1);
        }
        
        /* Input success styling */
        .input-success {
            border: 2px solid #2ecc71 !important;
            background: linear-gradient(135deg, #f0fff4 0%, #e6ffed 100%) !important;
            color: #333 !important;
            animation: inputSuccess 0.5s ease;
            box-shadow: 0 0 0 4px rgba(46, 204, 113, 0.1);
        }
        
        /* Error message under inputs */
        .error-message {
            color: #ff416c;
            font-size: 14px;
            margin-top: 8px;
            display: none;
            padding: 10px 15px;
            background: linear-gradient(135deg, #fff5f7 0%, #ffeef1 100%);
            border-radius: 8px;
            border-left: 4px solid #ff416c;
            animation: messageSlideIn 0.3s ease;
            font-weight: 500;
            box-shadow: 0 3px 10px rgba(255, 65, 108, 0.1);
        }
        
        .error-message.show {
            display: block;
        }
        
        .error-message::before {
            content: '⚠️ ';
            margin-right: 5px;
        }

        /* Terms and conditions */
        .terms {
            display: flex;
            align-items: flex-start;
            margin: 25px 0 30px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            transition: all 0.3s;
        }
        
        .terms.input-error {
            background: linear-gradient(135deg, #fff5f7 0%, #ffeef1 100%) !important;
            border: 2px solid #ff416c !important;
            animation: inputError 0.3s ease;
            box-shadow: 0 0 0 4px rgba(255, 65, 108, 0.1);
        }
        
        .terms.input-success {
            background: linear-gradient(135deg, #f0fff4 0%, #e6ffed 100%) !important;
            border: 2px solid #2ecc71 !important;
            animation: inputSuccess 0.5s ease;
            box-shadow: 0 0 0 4px rgba(46, 204, 113, 0.1);
        }

        .terms input[type="checkbox"] {
            margin-top: 3px;
            margin-right: 10px;
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .terms label {
            font-size: 14px;
            color: #003049;
            line-height: 1.4;
            cursor: pointer;
        }

        .terms-link {
            color: #0b5ed7;
            text-decoration: none;
            font-weight: 500;
        }

        .terms-link:hover {
            text-decoration: underline;
        }

        /* Buttons container */
        .form-buttons {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        /* Cancel button - WHITE with border */
        .cancel-btn {
            flex: 1;
            padding: 14px;
            border: 2px solid #003049;
            background: white;
            color: #003049;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .cancel-btn:hover {
            background: #f8f9fa;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 48, 73, 0.1);
        }

        /* Submit button - BLUE (keep original design) */
        .submit-btn {
            flex: 1;
            padding: 14px;
            background: #003049;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .submit-btn:hover {
            background: #002439;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 48, 73, 0.2);
        }
        
        /* Success modal (popup) */
        .success-modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(46, 204, 113, 0.4);
            z-index: 10000;
            animation: modalPop 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            text-align: center;
            min-width: 400px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        .success-modal i {
            font-size: 60px;
            margin-bottom: 20px;
            animation: successIcon 1s ease;
            display: block;
        }
        
        .success-modal h3 {
            font-size: 28px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        
        .success-modal p {
            font-size: 16px;
            margin-bottom: 25px;
            opacity: 0.9;
        }
        
        .success-modal .countdown {
            font-size: 14px;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-top: 10px;
        }
        
        /* Overlay for modals */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        }
        
        /* Animations */
        @keyframes slideInBounce {
            0% {
                opacity: 0;
                transform: translateY(-30px) scale(0.9);
            }
            70% {
                transform: translateY(10px) scale(1.02);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        @keyframes inputError {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        @keyframes inputSuccess {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        @keyframes messageSlideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes errorShine {
            0% { width: 0%; }
            50% { width: 100%; }
            100% { width: 0%; }
        }
        
        @keyframes heartbeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        @keyframes modalPop {
            0% {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.5);
            }
            70% {
                transform: translate(-50%, -50%) scale(1.05);
            }
            100% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }
        
        @keyframes successIcon {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        
        /* Shake animation for inputs */
        .shake {
            animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        }
        
        @keyframes shake {
            10%, 90% { transform: translate3d(-1px, 0, 0); }
            20%, 80% { transform: translate3d(2px, 0, 0); }
            30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
            40%, 60% { transform: translate3d(4px, 0, 0); }
        }

        /* Login link */
        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 15px;
            color: #555;
        }

        .login-link a {
            color: #0b5ed7;
            text-decoration: none;
            font-weight: 500;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            .left, .right {
                width: 100%;
            }
            .left {
                height: 40vh;
            }
            .login-box {
                width: 90%;
                max-width: 450px;
                padding: 20px;
            }
            .form-row {
                flex-direction: column;
                gap: 10px;
            }
            .form-row .form-group {
                margin-bottom: 15px;
            }
            .single-line h3 {
                width: 100%;
                text-align: center;
                white-space: normal;
            }
            .success-modal {
                min-width: 300px;
                padding: 30px;
                margin: 20px;
            }
        }
    </style>
</head>
<body>

<!-- Success modal container -->
<div id="successModal" class="success-modal" style="display: none;">
    <i class="fas fa-check-circle"></i>
    <h3>Account Created Successfully!</h3>
    <p>Welcome to Xplor! Your account has been created.</p>
    <p>You will be redirected to login page in <span id="countdown">5</span> seconds...</p>
    <div class="countdown">Redirecting...</div>
</div>

<!-- Overlay for modals -->
<div id="overlay" class="overlay" style="display: none;"></div>

<div class="container">
    <!-- Left Image -->
    <div class="left">
        <img src="travel.jpg" alt="Travel">
    </div>

    <!-- Right Signup -->
    <div class="right">
        <div class="login-box">
            <div class="logo-container">
                <img src="logo.png" alt="Travel" class="logo-img">
                <h2 class="logo-text">Xplor</h2>
            </div>

            <div class="single-line">
                <h3>Join us and experience Tunisia's heritage like never before</h3>
            </div>
            <br>
            
            <!-- Display errors if any -->
            <?php if (!empty($errors)): ?>
            <div class="error-container">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Registration Failed</strong>
                <p>Please fix the following errors:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form action="" method="POST" id="signupForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" 
                               placeholder="First Name" required 
                               value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" 
                               placeholder="Last Name" required
                               value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" 
                               placeholder="Email Address" required
                               value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                               placeholder="+216XXXXXXXX" required
                               value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>">
                        <div id="phoneError" class="error-message"></div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" 
                               placeholder="City" required
                               value="<?php echo htmlspecialchars($form_data['city'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" 
                               placeholder="State" required
                               value="<?php echo htmlspecialchars($form_data['state'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Password" required>
                        <div id="passwordError" class="error-message"></div>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                        <div id="confirmPasswordError" class="error-message"></div>
                    </div>
                </div>

                <div class="terms" id="termsContainer">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">By signing up, you agree to our Terms and Conditions.</label>
                    <div id="termsError" class="error-message"></div>
                </div>

                <div class="form-buttons">
                    <button type="reset" class="cancel-btn">Cancel</button>
                    <button type="submit" class="submit-btn">Submit</button>
                </div>
            </form>

            <div class="login-link">
                Already have an account? <a href="login.php">Login with your Email</a> or <a href="acceuil.php">login with visitor mode</a>
            </div>
        </div>
    </div>
</div>

<script>
// Client-side validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('signupForm');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const phoneInput = document.getElementById('phone');
    const termsCheckbox = document.getElementById('terms');
    const termsContainer = document.getElementById('termsContainer');
    const passwordError = document.getElementById('passwordError');
    const confirmPasswordError = document.getElementById('confirmPasswordError');
    const phoneError = document.getElementById('phoneError');
    const termsError = document.getElementById('termsError');
    const submitBtn = document.querySelector('.submit-btn');
    const successModal = document.getElementById('successModal');
    const overlay = document.getElementById('overlay');
    const countdownElement = document.getElementById('countdown');
    
    // Phone validation regex - must start with +216 and have 8 digits after
    const PHONE_REGEX = /^\+216[0-9]{8}$/;
    
    // Real-time validation
    const allInputs = form.querySelectorAll('input[required]');
    allInputs.forEach(input => {
        input.addEventListener('input', function() {
            validateField(this);
        });
    });
    
    // Specific validation functions
    passwordInput.addEventListener('input', validatePassword);
    confirmPasswordInput.addEventListener('input', validateConfirmPassword);
    phoneInput.addEventListener('input', validatePhone);
    termsCheckbox.addEventListener('change', validateTerms);
    
    // Auto-format phone input
    phoneInput.addEventListener('keydown', function(e) {
        // Allow: backspace, delete, tab, escape, enter
        if ([46, 8, 9, 27, 13].indexOf(e.keyCode) !== -1 ||
            // Allow: Ctrl+A, Ctrl+C, Ctrl+V, Ctrl+X
            (e.keyCode === 65 && e.ctrlKey === true) ||
            (e.keyCode === 67 && e.ctrlKey === true) ||
            (e.keyCode === 86 && e.ctrlKey === true) ||
            (e.keyCode === 88 && e.ctrlKey === true) ||
            // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)) {
            return;
        }
        
        // Ensure that it is a number and stop the keypress
        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
        }
    });
    
    phoneInput.addEventListener('input', function() {
        let value = this.value.replace(/\D/g, '');
        
        // Auto-add +216 prefix if not present
        if (!value.startsWith('216') && value.length > 0) {
            value = '216' + value;
        }
        
        // Format as +216 XXXXXXXX
        if (value.length > 3) {
            this.value = '+' + value.substring(0, 3) + value.substring(3);
        } else if (value.length > 0) {
            this.value = '+' + value;
        }
        
        validatePhone();
    });
    
    function validateField(input) {
        if (input.value.trim() === '') {
            showError(input, getErrorElement(input.id), 'This field is required');
            return false;
        } else {
            showSuccess(input, getErrorElement(input.id));
            return true;
        }
    }
    
    function validatePassword() {
        const password = passwordInput.value;
        
        if (password.length < 6) {
            showError(passwordInput, passwordError, 'Password must be at least 6 characters');
            return false;
        } else {
            showSuccess(passwordInput, passwordError);
            return true;
        }
    }
    
    function validateConfirmPassword() {
        const password = passwordInput.value;
        const confirmPassword = confirmPasswordInput.value;
        
        if (password !== confirmPassword) {
            showError(confirmPasswordInput, confirmPasswordError, 'Passwords do not match');
            return false;
        } else {
            showSuccess(confirmPasswordInput, confirmPasswordError);
            return true;
        }
    }
    
    function validatePhone() {
        const phone = phoneInput.value.trim();
        const cleanedPhone = phone.replace(/\D/g, '');
        
        if (phone === '') {
            showError(phoneInput, phoneError, 'Phone number is required');
            return false;
        }
        
        // Check if starts with +216
        if (!phone.startsWith('+216')) {
            showError(phoneInput, phoneError, 'Phone number must start with +216 (Tunisian number)');
            return false;
        }
        
        // Check if valid format (+216 followed by 8 digits)
        if (!PHONE_REGEX.test(phone)) {
            showError(phoneInput, phoneError, 'Phone number must be in format +216XXXXXXXX (8 digits after +216)');
            return false;
        }
        
        showSuccess(phoneInput, phoneError);
        return true;
    }
    
    function validateTerms() {
        if (!termsCheckbox.checked) {
            showError(termsContainer, termsError, 'You must agree to the Terms and Conditions');
            return false;
        } else {
            showSuccess(termsContainer, termsError);
            return true;
        }
    }
    
    function getErrorElement(inputId) {
        switch(inputId) {
            case 'password': return passwordError;
            case 'confirm_password': return confirmPasswordError;
            case 'phone': return phoneError;
            case 'terms': return termsError;
            default: return null;
        }
    }
    
    function showError(element, errorElement, message) {
        element.classList.add('input-error');
        element.classList.remove('input-success');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.add('show');
        }
    }
    
    function showSuccess(element, errorElement) {
        element.classList.remove('input-error');
        element.classList.add('input-success');
        if (errorElement) {
            errorElement.classList.remove('show');
        }
    }
    
    // Show success modal and start countdown
    const showSuccessModalAndRedirect = () => {
        overlay.style.display = 'block';
        successModal.style.display = 'block';
        
        // Start countdown from 5 to 0
        let seconds = 5;
        countdownElement.textContent = seconds;
        
        const countdownInterval = setInterval(() => {
            seconds--;
            countdownElement.textContent = seconds;
            
            if (seconds <= 0) {
                clearInterval(countdownInterval);
                
                // Fade out modal
                successModal.style.animation = 'fadeOut 0.5s ease';
                overlay.style.animation = 'fadeOut 0.5s ease';
                
                // Redirect to login page after fade out
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 500);
            }
        }, 1000);
    };
    
    // Form submission
    form.addEventListener('submit', function(event) {
        let isValid = true;
        
        // Validate all required fields
        allInputs.forEach(input => {
            if (input.type !== 'checkbox') {
                if (!validateField(input)) {
                    isValid = false;
                    input.classList.add('shake');
                    setTimeout(() => input.classList.remove('shake'), 500);
                }
            }
        });
        
        // Validate specific fields
        if (!validatePassword() || !validateConfirmPassword() || !validatePhone() || !validateTerms()) {
            isValid = false;
            if (!validatePassword()) {
                passwordInput.classList.add('shake');
                setTimeout(() => passwordInput.classList.remove('shake'), 500);
            }
            if (!validateConfirmPassword()) {
                confirmPasswordInput.classList.add('shake');
                setTimeout(() => confirmPasswordInput.classList.remove('shake'), 500);
            }
            if (!validatePhone()) {
                phoneInput.classList.add('shake');
                setTimeout(() => phoneInput.classList.remove('shake'), 500);
            }
            if (!validateTerms()) {
                termsContainer.classList.add('shake');
                setTimeout(() => termsContainer.classList.remove('shake'), 500);
            }
        }
        
        if (!isValid) {
            event.preventDefault();
        }
        // Note: We don't disable or change the submit button - it keeps its original design
    });
    
    // Reset button
    document.querySelector('.cancel-btn').addEventListener('click', function() {
        // Reset all validation states
        allInputs.forEach(input => {
            input.classList.remove('input-error', 'input-success');
            const errorElement = getErrorElement(input.id);
            if (errorElement) {
                errorElement.classList.remove('show');
            }
        });
        termsContainer.classList.remove('input-error', 'input-success');
        termsError.classList.remove('show');
    });
    
    // Check if we should show success modal (after successful registration)
    <?php if ($registration_success): ?>
    // Clear the success flag from session
    <?php unset($_SESSION['registration_success']); ?>
    
    // Show success modal and start countdown
    setTimeout(() => {
        showSuccessModalAndRedirect();
    }, 500);
    <?php endif; ?>
});

// Initialize when DOM is fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Add fadeOut animation
    if (!document.querySelector('#fade-out-style')) {
        const style = document.createElement('style');
        style.id = 'fade-out-style';
        style.textContent = `
            @keyframes fadeOut {
                from { opacity: 1; }
                to { opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    }
});
</script>

</body>
</html>
<?php
// Close database connection
$conn->close();