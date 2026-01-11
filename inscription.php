<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <meta charset="UTF-8">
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

    margin-left: 0;       /* Align closer to left */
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
            background-color: #003049;  /* Dark blue background */
            color: white;               /* White text */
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

        /* Terms and conditions */
        .terms {
            display: flex;
            align-items: flex-start;
            margin: 25px 0 30px 0;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border: 1px solid #e9ecef;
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
        }

        /* Submit button - BLUE */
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
        }
    </style>
</head>
<body>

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
            <form action="signup_process.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" placeholder="First Name" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" placeholder="Last Name" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="Phone Number" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="City" required>
                    </div>
                    <div class="form-group">
                        <label for="state">State</label>
                        <input type="text" id="state" name="state" placeholder="State" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm Password" required>
                    </div>
                </div>

                <div class="terms">
                    <input type="checkbox" id="terms" required>
                    <label for="terms">By signing up, you agree to our Terms and Conditions.</label>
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

</body>
</html>