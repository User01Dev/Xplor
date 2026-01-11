<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <meta charset="UTF-8">
    <title>Xplor Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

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

            <form action="login_process.php" method="POST">
                <label for="">Email Adresse</label><br>
                <input type="email" name="email" class="email" placeholder="Email address" required>
                <label for="">Password</label><br>
                <input type="password" name="password" class="password" placeholder="Password" required>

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

<!-- Modern JavaScript with ES6+ features -->
<script>
// Modern validation using ES6+ features
const initializeLoginValidation = () => {
    const form = document.querySelector('form');
    const emailInput = document.querySelector('input[name="email"]');
    const passwordInput = document.querySelector('input[name="password"]');
    const visitorBtn = document.querySelector('.visitor');
    const facebookBtn = document.querySelector('.facebook');
    const googleBtn = document.querySelector('.google');
    const forgotLink = document.querySelector('.forgot');
    const loginBtn = document.querySelector('.login');
    
    // Email validation regex
    const EMAIL_REGEX = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    // Password requirements
    const PASSWORD_MIN_LENGTH = 6;
    
    // Utility functions
    const showError = (input, message) => {
        input.style.borderColor = '#dc3545';
        input.style.backgroundColor = '#fff5f5';
        
        // Create or update error message
        let errorElement = input.nextElementSibling;
        if (!errorElement || !errorElement.classList.contains('error-message')) {
            errorElement = document.createElement('div');
            errorElement.className = 'error-message';
            input.parentNode.insertBefore(errorElement, input.nextSibling);
        }
        
        errorElement.textContent = message;
        errorElement.style.color = '#dc3545';
        errorElement.style.fontSize = '13px';
        errorElement.style.marginTop = '5px';
        
        return false;
    };
    
    const showSuccess = (input) => {
        input.style.borderColor = '#28a745';
        input.style.backgroundColor = '#f5fff5';
        
        // Remove error message if exists
        const errorElement = input.nextElementSibling;
        if (errorElement && errorElement.classList.contains('error-message')) {
            errorElement.remove();
        }
        
        return true;
    };
    
    const resetValidation = (input) => {
        input.style.borderColor = '';
        input.style.backgroundColor = '';
        
        const errorElement = input.nextElementSibling;
        if (errorElement && errorElement.classList.contains('error-message')) {
            errorElement.remove();
        }
    };
    
    // Validation functions
    const validateEmail = () => {
        const email = emailInput.value.trim();
        
        if (!email) {
            return showError(emailInput, 'Email address is required');
        }
        
        if (!EMAIL_REGEX.test(email)) {
            return showError(emailInput, 'Please enter a valid email address');
        }
        
        return showSuccess(emailInput);
    };
    
    const validatePassword = () => {
        const password = passwordInput.value;
        
        if (!password) {
            return showError(passwordInput, 'Password is required');
        }
        
        if (password.length < PASSWORD_MIN_LENGTH) {
            return showError(passwordInput, `Password must be at least ${PASSWORD_MIN_LENGTH} characters`);
        }
        
        return showSuccess(passwordInput);
    };
    
    // Real-time validation with debouncing
    const debounce = (func, delay) => {
        let timeoutId;
        return (...args) => {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(() => func.apply(this, args), delay);
        };
    };
    
    // Event listeners with modern syntax
    emailInput.addEventListener('input', debounce(validateEmail, 300));
    passwordInput.addEventListener('input', debounce(validatePassword, 300));
    
    // Focus events for better UX
    emailInput.addEventListener('focus', () => resetValidation(emailInput));
    passwordInput.addEventListener('focus', () => resetValidation(passwordInput));
    
    // Form submission
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        
        const isEmailValid = validateEmail();
        const isPasswordValid = validatePassword();
        
        if (isEmailValid && isPasswordValid) {
            // Simulate API call with modern fetch API
            simulateLogin();
        } else {
            // Add shake animation to invalid inputs
            if (!isEmailValid) {
                emailInput.classList.add('shake');
                setTimeout(() => emailInput.classList.remove('shake'), 500);
            }
            if (!isPasswordValid) {
                passwordInput.classList.add('shake');
                setTimeout(() => passwordInput.classList.remove('shake'), 500);
            }
        }
    });
    
    // Simulate login with modern async/await
    const simulateLogin = async () => {
        try {
            loginBtn.disabled = true;
            loginBtn.textContent = 'Logging in...';
            loginBtn.style.opacity = '0.7';
            
            // Simulate API delay
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            // In real app, this would be a fetch() call
            console.log('Login submitted with:', {
                email: emailInput.value,
                password: passwordInput.value
            });
            
            // For demo purposes, show success
            alert('Login successful! Redirecting...');
            form.submit();
            
        } catch (error) {
            console.error('Login error:', error);
            alert('Login failed. Please try again.');
        } finally {
            loginBtn.disabled = false;
            loginBtn.textContent = 'Login';
            loginBtn.style.opacity = '1';
        }
    };
    
    // Visitor mode with modern dialog
    visitorBtn.addEventListener('click', () => {
        emailInput.value = 'visitor@xplor.com';
        passwordInput.value = 'visitor123';
        
        validateEmail();
        validatePassword();
        
        // Modern notification
        showToast('Visitor credentials loaded!');
    });
    
    // Social login buttons
    facebookBtn.addEventListener('click', () => {
        showToast('Facebook login selected - OAuth would be implemented here');
    });
    
    googleBtn.addEventListener('click', () => {
        showToast('Google login selected - OAuth would be implemented here');
    });
    
    // Forgot password with modern modal simulation
    forgotLink.addEventListener('click', (event) => {
        event.preventDefault();
        
        const email = prompt('Enter your email to reset password:', emailInput.value || '');
        if (email && EMAIL_REGEX.test(email)) {
            showToast(`Password reset link sent to ${email}`);
        } else if (email) {
            showToast('Please enter a valid email address', 'error');
        }
    });
    
    // Toast notification function
    const showToast = (message, type = 'success') => {
        // Remove existing toast
        const existingToast = document.querySelector('.custom-toast');
        if (existingToast) existingToast.remove();
        
        // Create toast
        const toast = document.createElement('div');
        toast.className = `custom-toast ${type}`;
        toast.textContent = message;
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'error' ? '#dc3545' : '#28a745'};
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            animation: slideIn 0.3s ease;
        `;
        
        // Add animation keyframes
        if (!document.querySelector('#toast-styles')) {
            const style = document.createElement('style');
            style.id = 'toast-styles';
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                .shake {
                    animation: shake 0.5s;
                }
                @keyframes shake {
                    0%, 100% { transform: translateX(0); }
                    10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
                    20%, 40%, 60%, 80% { transform: translateX(5px); }
                }
            `;
            document.head.appendChild(style);
        }
        
        document.body.appendChild(toast);
        
        // Auto remove toast
        setTimeout(() => {
            toast.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    };
};

// Initialize when DOM is fully loaded
document.addEventListener('DOMContentLoaded', initializeLoginValidation);

// Fallback for older browsers
if (!Promise || !Array.from || !Object.assign) {
    console.warn('Your browser may not support all modern JavaScript features');
}
</script>

</body>
</html>