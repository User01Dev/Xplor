<?php
// Start session
session_start();

// Redirect if already logged in
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: acceuillogin.php');
    exit();
}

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

// Initialize error variable
$login_error = '';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email']) && isset($_POST['password'])) {
    
    // Sanitize and validate email
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password_input = $_POST['password'];
    
    if (empty($email) || empty($password_input)) {
        $login_error = "Please enter both email and password";
    } else {
        // Check for admin login first
        if ($email === 'admin@xplor.com' && $password_input === '123456789') {
            // Admin credentials are correct
            $_SESSION['user_id'] = 'admin';
            $_SESSION['first_name'] = 'Admin';
            $_SESSION['last_name'] = 'User';
            $_SESSION['email'] = 'admin@xplor.com';
            $_SESSION['loggedin'] = true;
            $_SESSION['is_admin'] = true;
            
            // Redirect to crud.php for admin
            header('Location: crud.php');
            exit();
        }
        
        // Prepare SQL statement to prevent SQL injection for regular users
        $stmt = $conn->prepare("SELECT id, firs_name, last_name, email, password FROM user WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            // Bind result variables
            $stmt->bind_result($id, $first_name, $last_name, $db_email, $db_password);
            $stmt->fetch();
            
            // Verify password
            if (password_verify($password_input, $db_password)) {
                // Password is correct, start session
                $_SESSION['user_id'] = $id;
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;
                $_SESSION['email'] = $db_email;
                $_SESSION['loggedin'] = true;
                $_SESSION['is_admin'] = false;
                
                // Redirect to acceuil.php for regular users
                header('Location: acceuillogin.php');
                exit();
            } else {
                $login_error = "Invalid email or password";
            }
        } else {
            $login_error = "Invalid email or password";
        }
        
        $stmt->close();
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <meta charset="UTF-8">
    <link rel="icon" href="logo.png" type="image/x-icon">
    <title>Xplor Login</title>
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
            width: 400px;
        }

        .logo {
            color: #0b5ed7;
            margin-bottom: 20px;
        }

        .login-box h3 {
            font-size: 18px;
            margin-bottom: 30px;
            color: #333;
        }

        form input {
            width: 100%;
            padding: 14px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ddd;
            outline: none;
            font-size: 15px;
        }

        form input:focus {
            border-color: #0b5ed7;
        }

        .forgot {
            display: block;
            margin-bottom: 15px;
            font-size: 13px;
            color: #555;
            text-decoration: none;
        }

        .visitor {
            width: 100%;
            padding: 12px;
            border: none;
            background: transparent;
            color: #555;
            cursor: pointer;
            margin-bottom: 15px;
        }

        .or {
            text-align: center;
            margin: 15px 0;
            color: #000000;
        }

        /* Social buttons */
        .facebook {
            width: 70%;
            padding: 12px;
            background: #1877f2;
            color: white;
            border: none;
            border-radius: 8px;
            margin-bottom: 10px;
            cursor: pointer;
            margin-left: 50%;
            transform: translateX(-50%);
        }

        .google {
            width: 70%;
            padding: 12px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 20px;
            cursor: pointer;
            margin-left: 50%;
            transform: translateX(-50%);
        }

        /* Login button */
        .login {
            width: 40%;
            padding: 14px;
            background: #003049;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
            margin-left: 50%;
            transform: translateX(-50%);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: flex-end;
            padding-right: 150px;
        }

        .logo-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .logo-text {
            font-size: 32px;
            font-weight: bold;
            color: #333;
        }
        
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
        
        .email, .password {
            background-color: #003049;
            color: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 14px;
            outline: none;
            font-size: 15px;
        }

        .email:focus, .password:focus {
            border-color: #0b5ed7;
        }
        
        .visitor {
            width: 100%;
            padding: 12px;
            border: none;
            background: transparent;
            color: #353535;
            cursor: pointer;
            margin-bottom: 15px;
            font-size: 16px;
            text-align: center;
        }

        .visitor .underline {
            border-bottom: 2px solid rgb(211, 211, 211);
            padding-bottom: 2px;
        }

        .facebook i,
        .google i {
            margin-right: 10px;
            font-size: 18px;
            vertical-align: middle;
        }
        
        .or {
            display: flex;
            align-items: center;
            text-align: center;
            color: #000000;
            margin: 20px 0;
            font-weight: bold;
        }

        .or::before,
        .or::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #ccc;
            margin: 0 10px;
        }
        
        /* AMAZING ERROR AND SUCCESS STYLES */
        /* Error message styles - Modern and Beautiful */
        .login-error {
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
        
        .login-error::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: rgba(255, 255, 255, 0.3);
            animation: errorShine 2s infinite;
        }
        
        .login-error i {
            margin-right: 10px;
            font-size: 20px;
            animation: heartbeat 1.5s infinite;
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
        
        /* Loading button animation */
        .login:disabled {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            position: relative;
            overflow: hidden;
        }
        
        .login:disabled::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            animation: loadingShimmer 1.5s infinite;
        }
        
        /* Success toast notification */
        .success-toast {
            position: fixed;
            top: 30px;
            right: 30px;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(46, 204, 113, 0.3);
            z-index: 10000;
            animation: toastSlideIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            display: flex;
            align-items: center;
            gap: 15px;
            min-width: 300px;
            transform-origin: top right;
            border-left: 5px solid #27ae60;
        }
        
        .success-toast i {
            font-size: 24px;
            animation: iconPop 0.5s ease;
        }
        
        .success-toast::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 0 0 15px 15px;
            animation: progressBar 3s linear;
        }
        
        /* Visitor success modal */
        .visitor-success {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(52, 152, 219, 0.4);
            z-index: 10000;
            animation: modalPop 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            text-align: center;
            min-width: 350px;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        .visitor-success i {
            font-size: 50px;
            margin-bottom: 20px;
            animation: spin 1s ease;
            display: block;
        }
        
        /* Overlay for modals */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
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
        
        @keyframes loadingShimmer {
            0% { left: -100%; }
            100% { left: 100%; }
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
        
        @keyframes toastSlideIn {
            from {
                opacity: 0;
                transform: translateX(100%) rotate(10deg);
            }
            to {
                opacity: 1;
                transform: translateX(0) rotate(0);
            }
        }
        
        @keyframes iconPop {
            0% { transform: scale(0); }
            80% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        @keyframes progressBar {
            from { width: 100%; }
            to { width: 0%; }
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
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
        
        .input-group {
            margin-bottom: 20px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            .left, .right {
                width: 100%;
                height: 50vh;
            }
            .logo-container {
                justify-content: center;
                padding-right: 0;
            }
            .single-line h3 {
                width: 100%;
                text-align: center;
                white-space: normal;
            }
            .success-toast {
                min-width: 250px;
                right: 10px;
                left: 10px;
                width: calc(100% - 20px);
            }
            .visitor-success {
                min-width: 280px;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- Success toast container -->
<div id="successToast" class="success-toast" style="display: none;">
    <i class="fas fa-check-circle"></i>
    <div>
        <strong>Login Successful!</strong>
        <p>Redirecting to dashboard...</p>
    </div>
</div>

<!-- Visitor success modal container -->
<div id="visitorModal" class="visitor-success" style="display: none;">
    <i class="fas fa-user-check"></i>
    <h3>Visitor Mode Activated!</h3>
    <p>Demo credentials loaded. Click Login to continue.</p>
</div>

<!-- Overlay for modals -->
<div id="overlay" class="overlay" style="display: none;"></div>

<div class="container">
    <!-- Left Image -->
    <div class="left">
        <img src="travel.jpg" alt="Travel">
    </div>

    <!-- Right Login -->
    <div class="right">
        <div class="login-box">
           <div class="logo-container">
                <img src="logo.png" alt="Travel" class="logo-img">
                <h2 class="logo-text">Xplor</h2>
            </div>
            <br>

            <div class="single-line">
                <h3>Join us and experience Tunisia's heritage like never before</h3>
            </div>
            
            <!-- Display login error if any -->
            <?php if (!empty($login_error)): ?>
            <div class="login-error">
                <i class="fas fa-exclamation-triangle"></i>
                <strong>Login Failed</strong>
                <p><?php echo htmlspecialchars($login_error); ?></p>
            </div>
            <?php endif; ?>

            <form action="" method="POST" id="loginForm">
                <div class="input-group">
                    <label for="email">Email Address</label><br>
                    <input type="email" id="email" name="email" class="email" placeholder="Email address" required>
                    <div id="emailError" class="error-message"></div>
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label><br>
                    <input type="password" id="password" name="password" class="password" placeholder="Password" required>
                    <div id="passwordError" class="error-message"></div>
                </div>

                <a href="#" class="forgot">Forgot your Password?</a>

                <button type="button" class="visitor">
                    Login with <span class="underline">visitor mode</span>
                </button>

                <div class="or">OR</div>

                <button type="button" class="facebook">
                    <i class="fab fa-facebook-f"></i> Sign in with Facebook
                </button>

                <button type="button" class="google">
                    <i class="fab fa-google"></i> Sign in with Google
                </button>

                <button type="submit" class="login">Login</button>
            </form>
        </div>
    </div>
</div>

<script>
// Modern validation using ES6+ features
const initializeLoginValidation = () => {
    const form = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const visitorBtn = document.querySelector('.visitor');
    const facebookBtn = document.querySelector('.facebook');
    const googleBtn = document.querySelector('.google');
    const forgotLink = document.querySelector('.forgot');
    const loginBtn = document.querySelector('.login');
    const successToast = document.getElementById('successToast');
    const visitorModal = document.getElementById('visitorModal');
    const overlay = document.getElementById('overlay');
    
    // Email validation regex
    const EMAIL_REGEX = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    // Password requirements
    const PASSWORD_MIN_LENGTH = 6;
    
    // Utility functions
    const showError = (input, errorId, message) => {
        input.classList.add('input-error');
        const errorElement = document.getElementById(errorId);
        errorElement.textContent = message;
        errorElement.classList.add('show');
        return false;
    };
    
    const showSuccess = (input, errorId) => {
        input.classList.remove('input-error');
        input.classList.add('input-success');
        const errorElement = document.getElementById(errorId);
        errorElement.classList.remove('show');
        return true;
    };
    
    const resetValidation = (input, errorId) => {
        input.classList.remove('input-error', 'input-success');
        const errorElement = document.getElementById(errorId);
        errorElement.classList.remove('show');
    };
    
    // Show success toast
    const showSuccessToast = () => {
        successToast.style.display = 'flex';
        setTimeout(() => {
            successToast.style.opacity = '0';
            successToast.style.transform = 'translateX(100%) rotate(-10deg)';
            setTimeout(() => {
                successToast.style.display = 'none';
                successToast.style.opacity = '1';
                successToast.style.transform = 'translateX(0) rotate(0)';
            }, 500);
        }, 2500);
    };
    
    // Show visitor modal
    const showVisitorModal = () => {
        overlay.style.display = 'block';
        visitorModal.style.display = 'block';
        
        setTimeout(() => {
            visitorModal.style.opacity = '0';
            visitorModal.style.transform = 'translate(-50%, -50%) scale(0.5)';
            overlay.style.display = 'none';
            setTimeout(() => {
                visitorModal.style.display = 'none';
                visitorModal.style.opacity = '1';
                visitorModal.style.transform = 'translate(-50%, -50%) scale(1)';
            }, 500);
        }, 2000);
    };
    
    // Validation functions
    const validateEmail = () => {
        const email = emailInput.value.trim();
        
        if (!email) {
            return showError(emailInput, 'emailError', 'Email address is required');
        }
        
        if (!EMAIL_REGEX.test(email)) {
            return showError(emailInput, 'emailError', 'Please enter a valid email address');
        }
        
        return showSuccess(emailInput, 'emailError');
    };
    
    const validatePassword = () => {
        const password = passwordInput.value;
        
        if (!password) {
            return showError(passwordInput, 'passwordError', 'Password is required');
        }
        
        if (password.length < PASSWORD_MIN_LENGTH) {
            return showError(passwordInput, 'passwordError', `Password must be at least ${PASSWORD_MIN_LENGTH} characters`);
        }
        
        return showSuccess(passwordInput, 'passwordError');
    };
    
    // Real-time validation with debouncing
    const debounce = (func, delay) => {
        let timeoutId;
        return (...args) => {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => func.apply(this, args), delay);
        };
    };
    
    // Event listeners
    emailInput.addEventListener('input', debounce(validateEmail, 300));
    passwordInput.addEventListener('input', debounce(validatePassword, 300));
    
    // Focus events
    emailInput.addEventListener('focus', () => resetValidation(emailInput, 'emailError'));
    passwordInput.addEventListener('focus', () => resetValidation(passwordInput, 'passwordError'));
    
    // Form submission
    form.addEventListener('submit', (event) => {
        const isEmailValid = validateEmail();
        const isPasswordValid = validatePassword();
        
        if (!isEmailValid || !isPasswordValid) {
            event.preventDefault();
            // Add shake animation to invalid inputs
            if (!isEmailValid) {
                emailInput.classList.add('shake');
                setTimeout(() => emailInput.classList.remove('shake'), 500);
            }
            if (!isPasswordValid) {
                passwordInput.classList.add('shake');
                setTimeout(() => passwordInput.classList.remove('shake'), 500);
            }
        } else {
            // Show loading state and success toast
            loginBtn.disabled = true;
            loginBtn.textContent = 'Logging in...';
            loginBtn.style.opacity = '0.7';
            
            // Show success toast
            showSuccessToast();
        }
    });
    
    // Visitor mode
    visitorBtn.addEventListener('click', () => {
        emailInput.value = 'visitor@xplor.com';
        passwordInput.value = 'visitor123';
        
        validateEmail();
        validatePassword();
        
        // Show visitor modal
        showVisitorModal();
        
        // Auto submit after modal closes
        setTimeout(() => {
            form.submit();
        }, 2500);
    });
    
    // Social login buttons
    facebookBtn.addEventListener('click', () => {
        alert('Facebook login would be implemented here');
    });
    
    googleBtn.addEventListener('click', () => {
        alert('Google login would be implemented here');
    });
    
    // Forgot password
    forgotLink.addEventListener('click', (event) => {
        event.preventDefault();
        const email = prompt('Enter your email to reset password:', emailInput.value || '');
        if (email && EMAIL_REGEX.test(email)) {
            alert(`Password reset link sent to ${email}`);
        } else if (email) {
            alert('Please enter a valid email address');
        }
    });
};

// Initialize when DOM is fully loaded
document.addEventListener('DOMContentLoaded', initializeLoginValidation);
</script>

</body>
</html>