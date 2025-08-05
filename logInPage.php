<?php
// Start session to store success or error messages
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./style.css">
    <title>Login Page</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0ead6, #d4c9a8);
            color: #333;
        }
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background-color: rgba(51, 51, 51, 0.9);
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .navbar .navbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .navbar .logo {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
        }

        .navbar .menu {
            display: flex;
            gap: 20px;
            list-style-type: none;
        }

        .navbar .menu li a {
            text-decoration: none;
            color: #fff;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .navbar .menu li a:hover {
            color: #ffde91;
        }

        .navbar .icons {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .navbar .icons a {
            color: #fff;
            font-size: 24px;
            transition: color 0.3s ease;
        }

        .navbar .icons a:hover {
            color: #ffde91;
        }
        .login-select {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            position: relative;
        }

        .background-blur {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('./img/logi_image/pexels-sejio402-26954240.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            z-index: 1;
        }

        .container {
            display: flex;
            width: 90%;
            max-width: 1200px;
            height: 600px;
            background-color: rgba(45, 45, 45, 0.9);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.5);
            z-index: 2;
            backdrop-filter: blur(10px);
        }

        .left-side {
            width: 50%;
            background-image: url('./img/logi_image/Pesquisa\ revela\ os\ e-commerces\ mais\ indicados\ pelos\ consumidores.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
            position: relative;
        }

        .left-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        .welcome-text h2 {
            font-size: 48px;
            font-weight: 100;
            color: #fff;
            z-index: 3;
        }

        .welcome-text p {
            font-size: 24px;
            color: #fff;
            margin-top: 10px;
            z-index: 3;
        }

        .right-side {
            width: 50%;
            padding: 40px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .login-title {
            font-size: 36px;
            font-weight: bold;
            color: #ffde91;
            margin-bottom: 20px;
            text-align: center;
        }

        .signup-form {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 400px;
        }

        .signup-form label {
            font-size: 16px;
            margin-top: 15px;
            color: #cccccc;
        }

        .signup-form input {
            background-color: rgba(68, 68, 68, 0.8);
            border: none;
            color: #ffffff;
            padding: 12px;
            margin-top: 5px;
            border-radius: 5px;
            outline: none;
            transition: background-color 0.3s ease;
        }

        .signup-form input:focus {
            background-color: rgba(68, 68, 68, 1);
        }

        .terms {
            display: flex;
            align-items: center;
            margin-top: 15px;
            font-size: 14px;
            color: #ffffff;
        }

        .terms input {
            margin-right: 10px;
        }

        .go-btn {
            background-color: #ffde91;
            border: none;
            color: #333333;
            padding: 12px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            margin-bottom: 20px;
            transition: background-color 0.3s ease;
        }

        .go-btn:hover {
            background-color: #bea260;
        }

        .login-link {
            font-size: 14px;
            color: #cccccc;
            margin-top: 16px;
            text-align: center;
        }

        .login-link a {
            color: #ffde91;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: #bea260;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .container {
            animation: fadeIn 1s ease-out;
        }
    </style>

    <script>
        window.onload = function() {
            <?php if (isset($_SESSION['message'])): ?>
                alert('<?php echo $_SESSION['message']; ?>');
                <?php unset($_SESSION['message']); // Clear the session message ?>
            <?php endif; ?>
        };
    </script>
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
        </div>
    </nav>

    <div class="login-select">
        <div class="background-blur"></div> 
        <div class="container">
            <div class="left-side">
                <div class="welcome-text">
                    <h2>Welcome back!</h2>
                    <p>Ready to continue your shopping adventure</p>
                </div>
            </div>
    
            <div class="right-side">
                <h2 class="login-title">Log in</h2>
                <form class="signup-form" action="login.php" method="POST">
                    <label for="email">E-mail</label>
                    <input type="text" id="email" name="email" required>
                
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                
                    <div class="terms">
                        <input type="checkbox" id="agree" name="agree" required>
                        <label for="agree">I agree to the terms of service</label>
                    </div>
                
                    <button type="submit" class="go-btn">Go</button>
                </form>
                <p class="login-link">Don't have an account? <a href="./Registration.php">Create one here.</a></p>
            </div>
        </div>
    </div>
</body>
</html>