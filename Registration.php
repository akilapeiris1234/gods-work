<?php
// Start a session to store the registration data across pages
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./styles.css">
    <title>Registration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Lato", sans-serif;        }

        .register-select {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-image: url("./img/Registration_image/pexels-markus-winkler-1430818-19856616.jpg");

        }

        .container {
            display: flex;
            width: 1600px;
            height: 800px;
            background-color: #2d2d2d;
            border-radius: 0px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 1);
        }

        .left-section {
            width: 50%;
            position: relative;
            background-color: #3a3a3a;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .illustration {
            width: 90%;
            height: 90%;
            background-image: url('./img/Registration_image/logIn_img.jpg'); /* Replace with actual image path */
            background-size: cover;
            background-position: center;
            border-radius: 50px;
        }

        .right-section {
            width: 50%;
            background-color: #2d2d2d;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header h1 {
            font-size: 28px;
            color:white;
            margin-bottom: 20px;
        }

        .registration-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
        }

        .input-group label {
            font-size: 14px;
            color: white;
            margin-bottom: 5px;
        }

        .input-group input,
        .input-group select {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 4px;
            outline: none;
        }

        .submit-btn {
            grid-column: span 2;
            padding: 12px;
            font-size: 16px;
            color: black;
            background-color: #ffde91;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .submit-btn:hover {
            background-color: #bea260;
        }

        .login-link {
            grid-column: span 2;
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
            color: white;
        }

        .login-link a {
            color: #ffde91;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
  </style>
</head>
<body>
<nav class="navbar">
        <div class="navbar-top">
            <div class="logo">CRAFT WORLD</div>
            <ul class="menu">
                <li><a href="./Index.php">HOME</a></li>
                <li><a href="./shop.php">SHOP</a></li>
                <li><a href="./contact_us.html">CONTACT US</a></li>
            </ul>
            <div class="icons">
                <input type="text" class="search-input" placeholder="Search...">
                <a href="./logInPage.php"><i class="fas fa-sign-in-alt"></i></a> <!-- Login icon -->
                <a href="./profile.php"><i class="fas fa-user-circle"></i></a> <!-- Profile icon -->
                <a href="./cart.html"><i class="fas fa-shopping-cart"></i></a> <!-- Cart icon -->
            </div>
        </div>
    </nav>
    <div class="register-select">
        <div class="selected-class">
            <div class="bg-container">
                <div class="bg-image"></div>
              </div>  
        </div>
        <div class="container">
            <div class="left-section">
                <div class="illustration">
                </div>
            </div>
    
            <div class="right-section">
                <div class="form-header">
                    <h1>Create an Account</h1>
                </div>
                <form class="registration-form" action="register.php" method="POST">
                    <div class="input-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" placeholder="Please enter your first name" required>
                    </div>
                    <div class="input-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" placeholder="Please enter your last name" required>
                    </div>
                    <div class="input-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                            <option value="prefer-not-to-say">Prefer not to say</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="address">Street Address</label>
                        <input type="text" id="address" name="address" placeholder="Please enter your address" required>
                    </div>
                    <div class="input-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="Please enter your city" required>
                    </div>
                    <div class="input-group">
                        <label for="state">Province/State</label>
                        <input type="text" id="state" name="state" placeholder="Please enter your state or province" required>
                    </div>
                    <div class="input-group">
                        <label for="zip">Zip/Postal Code</label>
                        <input type="text" id="zip" name="zip" placeholder="Enter zip or postal code" required>
                    </div>
                    <div class="input-group">
                        <label for="country">Country</label>
                        <input type="text" id="country" name="country" placeholder="Please enter your country" required>
                    </div>
                    <div class="input-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" placeholder="Enter phone number" required>
                    </div>
                    <div class="input-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Please enter your email" required>
                    </div>
                    <div class="input-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Please enter your password" required>
                    </div>
                    <div class="input-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Please confirm your password" required>
                    </div>
                    <a href>
                    <button type="submit" class="submit-btn" onclick="window.location. return false;">Register</button>
                    <p class="login-link">Already have an account? <a href="./loginPage.php">Sign in</a></p>
                </form>         
            </div>
        </div>
    </div>
    <div class="selected-footer">
        <footer>
            <div class="footer-container">
                <div class="footer-section future-ready">
                    <h2>Be Future-Ready</h2>
                    <p>Get exclusive <strong>digital marketing</strong> updates straight to your inbox.</p>
                    <div class="subscribe">
                        <input type="email" id="email-sub" placeholder="Email address" required>
                        <button><i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
                <div class="footer-section about">
                    <h3>About</h3>
                    <ul>
                        <li>Our Team</li>
                        <li>Clients</li>
                        <li>Press</li>
                        <li>Blog</li>
                    </ul>
                </div>
                <div class="footer-section corporate">
                    <h3>Corporate Training</h3>
                    <ul>
                        <li>Leaders</li>
                        <li>Practitioners</li>
                    </ul>
                </div>
                <div class="footer-section contact">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-phone-alt"></i> +65 6543 8065</p>
                    <p><i class="fas fa-envelope"></i> hello@futuremarketer.co</p>
                    <p><i class="fas fa-map-marker-alt"></i> One Neil Road #02-02, Singapore 088804</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2016 FutureMarketer Private Ltd. All Rights Reserved</p>
                <div class="social-icons">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-linkedin-in"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-youtube"></i>
                </div>
                <p><a href="./Terms of services.html">Terms of Service</a> | <a href="#">Privacy Policy</a></p>
            </div>
        </footer>

    </div>
</body>
</html>
