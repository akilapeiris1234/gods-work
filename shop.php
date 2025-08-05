
<?php
$host = 'localhost';
$db = 'product_db';
$user = 'root';
$password = '';

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM products ORDER BY id DESC"; 
$result = $conn->query($sql);

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="./style.css">
    <title>Shop</title>
    <style>
    * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
.selected_article {
  font-family: "Lato", sans-serif;
  background-image: url(./img/shop/Download\ premium\ image\ of\ Dark\ texture\ background\ backgrounds\ outdoors\ nature_\ by\ Narathorn\ about\ abstract\ mobile\ wallpapers\,\ black\ stone\ texture\,\ iphone\ wallpaper\ dark\,\ black\ stone\ .jpg);
  color: white;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-height: 50vh;
  padding: 20px;
}
.selected_article article {
  width: 100%;
  max-width: 1500px;
  text-align: left;
}
.selected_article h1 {
  font-family: "Lato", sans-serif;
  font-size: 2.5em;
  margin: 0 0 20px 0;
  border-bottom: 2px solid #333;
}
.selected_article p {
  font-size: 1em;
  color: #bbb;
  line-height: 1.5;
  border-left: 10px solid;
  padding-left: 15px;
}
.selected_article figure {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}
.selected_article button {
  font-size: 1em;
  padding: 10px 20px;
  border: 1px solid white;
  background: transparent;
  color: white;
  cursor: pointer;
  transition: background 0.3s, color 0.3s;
}
.selected_article button:hover {
  background: white;
  color: black;
}
.selected_article section {
  display: flex;
  flex-wrap: nowrap;
  overflow: hidden;
  height: 0;
  opacity: 0;
  transition: height 0.5s ease-in-out, opacity 0.5s ease-in-out;
  border: 1px solid #444;
}
.selected_article section.expanded {
  height: 200px;
  opacity: 1;
}
.selected_article section div {
  flex-grow: 1;
  background-size: cover;
  background-position: center;
  opacity: 0;
  transition: opacity 0.5s ease-in-out, flex-grow 0.5s ease-in-out;
}
.selected_article section.expanded div {
  opacity: 1;
}
.selected_article section div:hover {
  flex-grow: 2;
}
.selected_article section div:nth-child(1) {
  background-image: url("./img/shop/image-300x300.jpg");
}
.selected_article section div:nth-child(2) {
  background-image: url("./img/shop/image-300x300\ \(2\).jpg");
}
.selected_article section div:nth-child(3) {
  background-image: url("./img/shop/image-300x300\ \(3\).jpg");
}
.selected_article section div:nth-child(4) {
  background-image: url("./img/shop/image-300x330\(4\).jpg");
}
.selected_article section div:nth-child(5) {
  background-image: url("./img/shop/image-300x300\ \(5\).jpg");
}
.selected_article section div:nth-child(6) {
  background-image: url("./img/shop/image-300x300\(6\).jpg");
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
    <div class="selected_article">
    <article>
      <figure>
        <figcaption>
          <h1>CRAFT WORLD</h1>
          <p>
            Discover unique handmade treasures crafted with care. see our <span> Up</span> comming <span>product,</span> so explore our collection
          </p>
        </figcaption>
        <button id="toggleButton"> Up comming product</button>
      </figure>
      <section id="gallery">
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
        <div></div>
      </section>
    </article>
  </div>
    <section class="product-section">
        <div class="section-header">
            <h2>Our Products</h2>
        </div>
        <div class="product-grid">
            <!-- Product Card 1 -->
            <div class="product-card">
                <img src="./img/home_product/DIY BEAUTIFUL KEYCHAIN 😍❤️.jpg" alt="Whole Wheat Sandwich Bread">
                <h3 class="product-title">Diy beaytiful keychain </h3>
                <div class="product-price">
                    <span class="discount-price">LKR 150.00</span>
                </div>
                <a href="./product_page_1.html" class="buy-btn">Buy Now</a>
            </div>
            <!-- product card 2 -->
            <div class="product-card">
                <img src="./img/home_product/Leather Letter Key Chain.jpeg" alt="Whole Grain Oatmeal">
                <h3 class="product-title">Leather Letter Key Chain</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 100.00</span>
                </div>
                <a href="./product_page_2.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/My Best Leather Journals in 2024 Timeless Classics 53.jpg" alt="Whole Grain Oatmeal">
                <h3 class="product-title"> Leather Bookmark</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 100.00</span>
                </div>
                <a href="./product_page_3.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/Tan Dreamcatcher_3.jpeg" alt="Whole Grain Oatmeal">
                <h3 class="product-title">Tan Dreamcatcher</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 80.00</span>
                </div>
                <a href="./product_page_4.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/image-736x1104.jpg" alt="Whole Grain Oatmeal">
                <h3 class="product-title">Beautiful handmade keytag</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 150.00</span>
                </div>
                <a href="./product_page_5.html" class="buy-btn">Buy Now</a>
            </div>
        </div>
    </section>
    <!----------------------------------------section 2---------------------------------------------------------->
    <section class="product-section">
        <div class="product-grid">
            <div class="product-card">
                <img src="./img/home_product/Initial Keychain, Personalized Resin Letter Keychain, Custom Letter Resin Keychain, Alphabet Keychain Resin, Mothers Day Gift - Etsy.jpg" alt="Whole Wheat Sandwich Bread" width="800" height="420" >
                <h3 class="product-title">Initial Keychain</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 100.00</span>
                </div>
                <a href="./product_page_6.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/Leather Leaf Keychain Browns - Dark Brown.jpg" alt="Whole Grain Oatmeal" width="800" height="420">
                <h3 class="product-title">Leather Leaf<br> Keychain</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 100.00</span>
                </div>
                <a href="./product_page_7.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/Roll Up Leather Chess Board, Personalized Chess, Chess, Leather Handcrafted Chess Board, Leather Chess,Chess Set.jpg" alt="Whole Grain Oatmeal" width="800" height="420">
                <h3 class="product-title">Roll Up Leather Chess Board</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 1,200.00</span>
                </div>
                <a href="./product_page_8.html" class="buy-btn">Buy Now</a>
            </div>

            <div class="product-card">
                <img src="./img/home_product/The Artemis, 6mm - Tantalum Dark _ Benchmark Rings _ Viking wedding ring, Mens wedding rings, Mens wedding bands.jpg" alt="Whole Grain Oatmeal" width="800" height="420">
                <h3 class="product-title">Benchmark Rings </h3>
                <div class="product-price">
                    <span class="discount-price">LKR 550.00</span>
                </div>
                <a href="./product_page_9.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/Wunderschöne Terminplaner 2023 von Lebenskompass.jpg" alt="Whole Grain Oatmeal" width="800" height="400">
                <h3 class="product-title">Diary book</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 650.00</span>
                </div>
                <a href="./product_page_10.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/shop/483cff6f-8ee7-4915-879f-59e61562164a.jpg" alt="Whole Grain Oatmeal" width="800" height="420">
                <h3 class="product-title">Modern Wall Clock</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 4,150.00</span>
                </div>
                <a href="./product_page_11.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/shop/7f1392ab-12b0-46be-957f-727f33769be9.jpg" alt="Whole Grain Oatmeal" width="800" height="420">
                <h3 class="product-title">Rose Gold Raw Moonstone Ring</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 35,650.00</span>
                </div>
                <a href="./product_page_12.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/shop/Black Walnut Brass Pen Holder,Wood Phone Holder,iPad Stand Business Ca.jpg "alt="Whole Grain Oatmeal" width="800" height="420">
                <h3 class="product-title">Black Walnut Brass Pen Holder</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 2,850.00</span>
                </div>
                <a href="./product_page_13.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/shop/download.jpg" alt="Whole Grain Oatmeal" width="800" height="420">
                <h3 class="product-title">Modern Geometric Flower Vase</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 3,550.00</span>
                </div>
                <a href="./product_page_14.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/shop/Enhance your skills with woodworking techniques_.jpg" alt="Whole Grain Oatmeal" width="800" height="420">
                <h3 class="product-title">Whimsical Wooden Phone Stand Set</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 1,950.00</span>
                </div>
                <a href="./product_page_15.html" class="buy-btn">Buy Now</a>
            </div>
        </div>
    </section>
<!--------------------------------------------------------------------------->
        <section class="product-section">
                <div class="section-header">
                    <h2>Newly Products</h2>
                </div>
                <div class="product-grid">
                <?php
                if ($result->num_rows > 0) {
                    // Display each product
                    while ($row = $result->fetch_assoc()) {
                        $imagePath = 'http://localhost/E-commerce/admin/uploads/' . $row['image']; // Image path from database

                        // Generate the dynamic path to the HTML product page using the html_filename stored in the database
                        $generatedHtmlPath = 'http://localhost/E-commerce/admin/generated_products/' . urlencode($row['html_filename']);

                        // Check if the file exists
                        if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/E-commerce/admin/generated_products/' . urlencode($row['html_filename']))) {
                            $buyNowLink = $generatedHtmlPath;
                        } else {
                            // Fallback in case the file doesn't exist
                            $buyNowLink = '#';  // You can use a placeholder or a redirect link
                        }
                        
                        echo '
                        <div class="product-card">
                            <img src="' . $imagePath . '" alt="' . htmlspecialchars($row['name']) . '">
                            <h3 class="product-title">' . htmlspecialchars($row['name']) . '</h3>
                            <div class="product-price">
                                <span class="discount-price">LKR ' . number_format($row['price'], 2) . '</span>
                            </div>
                            <a href="' . $buyNowLink . '" class="buy-btn">Buy Now</a>
                        </div>';
                    }
                } else {
                    echo '<p>No products available.</p>';
                }

                // Close the database connection
                $conn->close();
                ?>
              </div>
            </section>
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
                    <h3>Pages</h3>
                    <ul>
                        <li href="./Index.html">Home</li>
                        <li>Shop</li>
                        <li>About us</li>
                        <li>Contract Us<li>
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
                    <p><i class="fas fa-phone-alt"></i> +94 769815923</p>
                    <p><i class="fas fa-envelope"></i> akilamigara15@gmail.com</p>
                    <p><i class="fas fa-map-marker-alt"></i> One Neil Road #02-02, Singapore 088804</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 CRAFT WORLD  Private Ltd. All Rights Reserved</p>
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
    <script>
    const button = document.getElementById('toggleButton');
    const gallery = document.getElementById('gallery');
    
    button.addEventListener('click', () => {
      gallery.classList.toggle('expanded');
      button.textContent = gallery.classList.contains('expanded') ? 'Collapse' : 'Up comming product';
    });
  </script>
</body>
</html>