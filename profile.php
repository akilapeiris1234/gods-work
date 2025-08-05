<?php
session_start(); 
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: loginPage.php"); 
    exit();
}
$username = "root";
$password = "";
$db = "user_registration";
$host = "localhost";

$conn = new mysqli($host, $username, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve user info from database based on session
$user_id = $_SESSION['user_id'];  // Assuming you store user_id in session on login

$sql = "SELECT * FROM users WHERE id = $user_id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    $_SESSION['message'] = "User not found!";
    header("Location: loginPage.php");
    exit();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="./styles.css">
  <style>
    .profile-orders-container {
      display: flex;
      justify-content: space-between;
      max-width: 1800px;
      margin: 20px auto;
    }
    .main-profile {
      margin-top: 80px;
      width: 700px; 
      background-color: #2e2c2c;
      color: #d6d2d2;
      border-radius: 5px;
      font-size: 15.9px;
      margin-right: 20px;
      padding: 20px;
      height: 550px;
    }

    .infor-header {
      line-height: 2.0;
    }

    .profile-header {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      padding-block: 20px;
    }

    .profile-header img {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      margin-right: 15px;
      object-fit: cover;
    }

    .address-container {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
      background-color: #4b4646;
    }

    .address-container div {
      padding: 10px;
      border-radius: 5px;
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .btn {
      padding: 5px 10px;
      font-size: 12px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-bottom: 20px;
    }

    .btn-cancel {
      background-color: #ff4d4d;
      color: #fff;
    }

    .btn-track {
      background-color: #007bff;
      color: #fff;
    }
    .orders-container {
      width: 900px; 
      background-color: #615c5c;
      border-radius: px;
      padding: 20px;
      margin-right: 100px;
    }

    .order-card {
      border: 2px solid #4e4b4b;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 15px;
      background-color: #1f1d1d;
      color: #ddd;
      font-size: 16px;
      line-height: 2.0;
    }

    .order-card h3 {
      font-size: 18px;
    }
    .received-state{
      color: #28a745;
    }
    .shipped-status{
      color: #17a2b8;
    }

    .order-status {
      font-weight: bold;

    }

    .order-info {
      display: flex;
      justify-content: space-between;
      font-size: 14px;
      margin-top: 10px;
    }

    .order-items {
      display: flex;
      gap: 20px;
      margin-top: 15px;
      font-size: 14px;
    }

    .order-item {
      text-align: center;
    }

    .order-item img {
      width: 90px;
      margin-bottom: 5px;
      height: 80px;
    }

    .order-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 15px;
    }
    .editable-field {
  border: 1px solid #ccc;
  padding: 5px;
  border-radius: 5px;
  margin: 5px 0;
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
<body style="background-image: url('./img/profile_pic/pexels-negativespace-34577.jpg'); background-size: cover; background-repeat: no-repeat; background-position: center;">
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

  <div class="profile-orders-container">
    <!-- Profile Section -->
    <div class="main-profile">
    <div class="profile-header">
            <img src="./img/profile_pic/Design Studio.jpg" alt="User Profile Picture" id="profile-pic">
            <div class="infor-header">
                <h3 id="username"><?= htmlspecialchars($user['first_name']) . " " . htmlspecialchars($user['last_name']); ?></h3>
                <h4>
                    Name: <span id="name" class="payment-state" style="color: rgb(122, 122, 120)"><?= htmlspecialchars($user['first_name']) . " " . htmlspecialchars($user['last_name']); ?></span>
                </h4>
                <h4>
                    Email: <span id="email" class="payment-state" style="color: rgb(122, 122, 120)"><?= htmlspecialchars($user['email']); ?></span>
                </h4>
                <h4>
                    Phone: <span id="phone" class="payment-state" style="color: rgb(122, 122, 120)"><?= htmlspecialchars($user['phone']); ?></span>
                </h4>
                <h4>
                    Payment: <span id="payment" class="payment-state" style="color: rgb(122, 122, 120)">Visa **** 4216</span>
                </h4>
                <h4>
                    Payment Method: <span id="method" class="payment-state" style="color: rgb(122, 122, 120)">Credit/debit cards</span>
                </h4>
            </div>
        </div>
    
      <div class="address-container">
        <div><i class="fas fa-map-marker-alt"></i> <span id="phone" class="payment-state" ><?= htmlspecialchars($user['address']); ?></span></div>
      </div><br>
      <form action="logout.php" method="POST">
          <button type="submit" class="btn btn-track">Log Out</button>
      <form>

    </div>

    <!-- Orders Section -->
    <div class="orders-container">
      <div class="order-card">
        <h3>Order ID: 6914 <span class="received-state">Received</span></h3>
        <p>Date: 16 December 2022</p>
        <div class="order-info">
          <div>Contact: Mike Jonathan<br>Phone: 371-295-9131<br>Email: myusername@gmail.com</div>
          <div>Shipping address:<br> United States, 3601 Old Capitol Trail, Unit A-7, Suite<br> Wilmington, DE, 19808</div>
          <div>Payment:<span class="payment-state" style="color: green"> Visa **** 4216</span><br>Total paid:<span class="payment-state" style="color: red">LKR 400.00</span></div>
        </div>
        <div class="order-items">
          <div class="order-item">
            <img src="./img/home_product/DIY BEAUTIFUL KEYCHAIN 😍❤️.jpg" alt="T-shirt">
            <p>Diy beaytiful keychain<br>LKR 150.00</p>
          </div>
          <div class="order-item">
            <img src="./img/home_product/Leather Leaf Keychain Browns - Dark Brown.jpg" alt="Headset">
            <p>Leather Bookmark<br>LKR 100.00</p>
          </div>
          <div class="order-item">
            <img src="./img/home_product/image-736x1104.jpg" alt="Watch">
            <p>Beautiful handmade keytag<br>LKR 150.00</p>
          </div>
        </div>
        <div class="order-actions">
          <a href="./shop.html"><button class="btn btn-track">View product</button></a>
        </div>
      </div>


      <div class="order-card">
        <h3>Order ID: 8924 <span class="shipped-status">Shipped</span></h3>
        <p>Date: 16 December 2022</p>
        <div class="order-info">
          <div>Contact: Mike Jonathan<br>Phone: 371-295-9131<br>Email: myusername@gmail.com</div>
          <div>Shipping address:<br> United States, 3601 Old Capitol Trail, Unit A-7, Suite<br> Wilmington, DE, 19808</div>
          <div>Payment:<span class="payment-state" style="color: green"> Visa **** 4216</span><br>Total paid:<span class="payment-state" style="color: red">LKR 1,400.00</span></div>
        </div>
        <div class="order-items">
          <div class="order-item">
            <img src="./img/home_product/Initial Keychain, Personalized Resin Letter Keychain, Custom Letter Resin Keychain, Alphabet Keychain Resin, Mothers Day Gift - Etsy.jpg" alt="T-shirt">
            <p>Initial Keychain<br>LKR 100.00</p>
          </div>
          <div class="order-item">
            <img src="./img/home_product/Leather Leaf Keychain Browns - Dark Brown.jpg" alt="Headset">
            <p>Leather Leaf Keychain<br>LKR 100.00</p>
          </div>
          <div class="order-item">
            <img src="./img/home_product/Roll Up Leather Chess Board, Personalized Chess, Chess, Leather Handcrafted Chess Board, Leather Chess,Chess Set.jpg" alt="Watch">
            <p>Roll Up Leather Chess Board<br>LKR 1,200.00</p>
          </div>
        </div>
        <div class="order-actions">
          <button class="btn btn-cancel">Cancel Order</button>
          <button class="btn btn-track">Track Order</button>
        </div>
      </div>

      <div class="order-card">
        <h3>Order ID: 9088 <span class="order-status" style="color: #ffc107;">Pending</span></h3>
        <p>Date: 10 March 2023</p>
        <div class="order-info">
          <div>Contact: Mike Jonathan<br>Phone: 371-295-9131<br>Email: myusername@gmail.com</div>
          <div>Shipping address:<br> United States, 3601 Old Capitol Trail, Unit A-7, Suite<br> Wilmington, DE, 19808</div>
          <div>Payment:<span class="payment-state" style="color: orange"> MasterCard **** 8888</span><br>Total paid:<span class="payment-state" style="color: red"> LKR  1,200.00</span></div>
        </div>
        <div class="order-items">
          <div class="order-item">
            <img src="./img/home_product/The Artemis, 6mm - Tantalum Dark _ Benchmark Rings _ Viking wedding ring, Mens wedding rings, Mens wedding bands.jpg" alt="T-shirt">
            <p>Benchmark Rings<br>LKR 550.00</p>
          </div>
          <div class="order-item">
            <img src="./img/home_product/Wunderschöne Terminplaner 2023 von Lebenskompass.jpg" alt="Headset">
            <p>Diary book<br>LKR 650.00</p>
          </div>
        </div>
        <div class="order-actions">
          <button class="btn btn-cancel">Cancel Order</button>
          <button class="btn btn-track">Track Order</button>
        </div>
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
                    <input type="email" id="email-sub" placeholder="Email address">
                    <button><i class="fas fa-arrow-right"></i></button>
                </div>
            </div>
            <div class="footer-section corporate">
                <h3>Craft World</h3>
                <p>Crafted with love, cherished forever - Thank you for supporting handmade!</p>
            
            </div>
            <div class="footer-section about">
                <h3>Pages</h3>
                <ul>
                    <li>Home</li>
                    <li>Shop</li>
                    <li>Contract Us</li>
                </ul>
            </div>
            <div class="footer-section contact">
                <h3>Contact Us</h3>
                <p><i class="fas fa-phone-alt"></i> +94-769815923</p>
                <p><i class="fas fa-envelope"></i> akilamigara15@gmail.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 160 Pennsylvania Ave NW, Washington, Castle, PA 16101-5161</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2016 Craft World Ltd. All Rights Reserved</p>
            <div class="social-icons">
                <i class="fab fa-facebook-f"></i>
                <i class="fab fa-linkedin-in"></i>
                <i class="fab fa-twitter"></i>
                <i class="fab fa-instagram"></i>
                <i class="fab fa-youtube"></i>
            </div>
            <p><a href="./Terms of services.html">Terms of Service</a> | <a href="./privacy_policy.html">Privacy Policy</a></p>
        </div>
    </footer>
</div>
</body>
</html>
