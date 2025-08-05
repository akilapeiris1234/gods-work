<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./style.css">
    <title>CRAFT WORLD</title>
    <style>
.selected {
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #f0f0f0;
}

.slideshow-container {
    position:relative; /* Adjust width */
    height: 950px; /* Adjust height */
    width: 100%;
    overflow: hidden;
    display: flex;
    align-items: center;
    background-image: url(./img/Slide_Show_img/canvas_1.jpeg);
}

.slides {
    display: flex;
    width: 100%;
    height: 100%;
    flex-wrap: nowrap;
    margin-left: 200px;
    transition: transform 0.5s ease-in-out;
}

.slide-image {
    width: 700px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.slide-image img {
    width: 100%; /* Adjust image width within the container */
    height:650px;
    border-radius: 40px;
    margin-left: 100px;
}

.slide-text {
    width: 60%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    color: white;
    text-align: center;
    padding: 20px;
}

.slide-text p {
    font-size: 60px;
    margin: 20px 0;
}

.slide-text button {
    margin-top: 30px;
    padding: 30px 30px;
    background-color: rgb(5, 54, 5);
    color: #fff;
    border: none;
    cursor: pointer;
    font-size:15PX ;
    border-radius: 15PX;
}

.prev, .next {
    cursor: pointer;
    position: absolute;
    top: 50%;
    width: auto;
    padding: 16px;
    margin-top: -22px;
    color: #000;
    font-weight: bold;
    font-size: 18px;
    transition: 0.6s ease;
    border-radius: 0 3px 3px 0;
    user-select: none;
}

.next {
    right: 0;
    border-radius: 3px 0 0 3px;
}

.prev:hover, .next:hover {
    background-color: rgba(0,0,0,0.8);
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
    <!-------------creating items show in website home page----------->
    <div class="selected">
        <div class="slideshow-container">
            <div class="slides">
                <div class="slide-image">
                    <img src="./img/home_product/Leather Leaf Keychain Browns - Dark Brown.jpg" alt=" " width="1200" height="570">
                </div>
                <div class="slide-text">
                    <p>Experience the Art of Handcrafting</p>
                    <a href="./shop.php"><button >ORDER NOW</button></a>
                </div>
            </div>
            <div class="slides">
                <div class="slide-image">
                    <img src="./img/Slide_Show_img/Monogram Keychain for Men Monogram Key Chain Customized Keychain initial keychain Monogrammed Keychain Name keychain Letter keychain.jpg" alt=" " width="600" height="600">
                </div>
                <div class="slide-text">
                    <p>Find the Perfect Personal Touch</p>
                    <a href="./shop.php"><button >EXPLORE NOW</button></a>
                </div>
            </div>
            <div class="slides">
                <div class="slide-image">
                    <img src="./img/Slide_Show_img/Discover Unique Pieces.jpg" alt=" " width="600" height="600">
                </div>
                <div class="slide-text">
                    <p>Discover Unique Pieces</p>
                    <a href="./shop.php"><button>SHOP WITH US</button></a>
                </div>
            </div>
            <div class="slides">
                <div class="slide-image">
                    <img src="./img/Slide_Show_img/Custom order.jpg "alt=" " width="600" height="600">
                </div>
                <div class="slide-text">
                    <p>Start Your Custom Order</p>
                    <a href="./shop.php"><button>ORDER NOW</button></a>
                </div>
            </div>
            <!-- Add more slides as needed -->
            <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
            <a class="next" onclick="plusSlides(1)">&#10095;</a>
        </div>
    </div>
    <!--catalog in home-->
    <div class="catalog-select">
        <div class="catalog-container">
            <div class="category-row">
                <div class="category-card">
                    <img src="./img/handmade/Pulseira ChooseHand - Gold _ 19cm.jpg" alt=" ">
                    <p>Bracelet</p>
                </div>
                <div class="category-card">
                    <img src="./img/handmade/final-image (1).jpg" alt=" ">
                    <p>Necklace & Rings</p>
                </div>
                <div class="category-card">
                    <img src="./img/handmade/books.jpg" alt=" ">
                    <p>Books</p>
                </div>
                <div class="category-card">
                    <img src="./img/handmade/keytag.jpg" alt=" ">
                    <p>Keytags</p>
                </div>
                <div class="category-card">
                    <img src="./img/handmade/wood.jpg" alt=" ">
                    <p>Wood items</p>
                </div>
                <div class="category-card">
                    <img src="./img/handmade/pottery.png" alt=" ">
                    <p>Others</p>
                </div>
            </div>
        </div>
    </div>    
    <section class="product-section">
        <div class="section-header">
            <h2>Best Selling Products</h2>
            <a href="./shop.php" class="view-all-btn">View All</a>
        </div>
        <div class="product-grid">
            <!-- Product Card 1 -->
            <div class="product-card">
                <img src="./img/home_product/DIY BEAUTIFUL KEYCHAIN 😍❤️.jpg" alt=" ">
                <h3 class="product-title">Diy beaytiful keychain </h3>
                <div class="product-price">
                    <span class="discount-price">LKR 150.00</span>
                </div>
                <a href="./product_page_1.html" class="buy-btn">Buy Now</a>
            </div>
            <!-- product card 2 -->
            <div class="product-card">
                <img src="./img/home_product/Leather Letter Key Chain.jpeg" alt=" ">
                <h3 class="product-title">Leather Letter Key Chain</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 100.00</span>
                </div>
                <a href="./product_page_2.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/My Best Leather Journals in 2024 Timeless Classics 53.jpg" alt=" ">
                <h3 class="product-title"> Leather Bookmark</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 100.00</span>
                </div>
                <a href="./product_page_3.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/Tan Dreamcatcher_3.jpeg" alt=" ">
                <h3 class="product-title">Dual-Tone Heart Pendant Necklace</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 80.00</span>
                </div>
                <a href="./product_page_4.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/image-736x1104.jpg" alt=" ">
                <h3 class="product-title">Beautiful handmade keytag</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 150.00</span>
                </div>
                <a href="./product_page_5.html" class="buy-btn">Buy Now</a>
            </div>
            <!-- Add more products here -->
        </div>
    </section>
    <!----------------------------------------section 2---------------------------------------------------------->
    <section class="product-section">
        <div class="product-grid">
            <!-- Product Card 1 -->
            <div class="product-card">
                <img src="./img/home_product/Initial Keychain, Personalized Resin Letter Keychain, Custom Letter Resin Keychain, Alphabet Keychain Resin, Mothers Day Gift - Etsy.jpg" alt=" " width="800" height="420" >
                <h3 class="product-title">Initial Keychain</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 100.00</span>
                </div>
                <a href="./product_page_6.html" class="buy-btn">Buy Now</a>
            </div>
            <!-- Repeat for each product card -->
            <div class="product-card">
                <img src="./img/home_product/Leather Leaf Keychain Browns - Dark Brown.jpg" alt=" ">
                <h3 class="product-title">Leather Leaf<br> Keychain</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 100.00</span>
                </div>
                <a href="./product_page_7.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/Roll Up Leather Chess Board, Personalized Chess, Chess, Leather Handcrafted Chess Board, Leather Chess,Chess Set.jpg" alt=" ">
                <h3 class="product-title">Roll Up Leather Chess Board</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 1,200.00</span>
                </div>
                <a href="./product_page_8.html" class="buy-btn">Buy Now</a>
            </div>

            <div class="product-card">
                <img src="./img/home_product/The Artemis, 6mm - Tantalum Dark _ Benchmark Rings _ Viking wedding ring, Mens wedding rings, Mens wedding bands.jpg" alt=" ">
                <h3 class="product-title">Benchmark Rings </h3>
                <div class="product-price">
                    <span class="discount-price">LKR 550.00</span>
                </div>
                <a href="./product_page_9.html" class="buy-btn">Buy Now</a>
            </div>
            <div class="product-card">
                <img src="./img/home_product/Wunderschöne Terminplaner 2023 von Lebenskompass.jpg" alt=" ">
                <h3 class="product-title">Diary book</h3>
                <div class="product-price">
                    <span class="discount-price">LKR 650.00</span>
                </div>
                <a href="./product_page_10.html" class="buy-btn">Buy Now</a>
            </div>
            <!-- Add more products here -->
        </div>
    </section>
    <!--sale banner in home page-->
    <section class="sale-banner-home">
        <div class="sale-banner">
            <div class="sale-text">
                <h2>Limited Edition-Available While<BR>Supplies Last</h2>
                <h1>Meet the Artisans Behind Our Creations.</h1>
                <a href="./shop.php" class="sale-button">EXPLORE NOW</a>`
           </div>
         <div class="sale-image">
             <img src="./img/banner/Dream Catcher.jpeg" alt=" ">
         </div>
     </div>
    </section>
    <div class="features">
        <div class="feature">
            <img src="./img/features/delivery_icon.jpeg" alt="" class="featureIcon">
            <span class="featureTitle">FREE SHIPPING</span>
            <span class="featureDesc">Free world worldwide shipping an  all orders.</span>
        </div>
        <div class="feature">
            <img class="featureIcon" src="./img/features/return_item.jpeg" alt="" >
            <span class="featureTitle">30 DAYS RETURN</span>
            <span class="featureDesc">No question return and easy refund in 14 days..</span>
        </div>
        <div class="feature">
            <img class="featureIcon" src="./img/features/giftCard_item.jpeg" alt="" >
            <span class="featureTitle">GIFT CARDS</span>
            <span class="featureDesc">Buy gift cards and use coupan codes early.</span>
        </div>
        <div class="feature">
            <img class="featureIcon" src="./img/features/contractUs_logo.jpeg" alt="">
            <span class="featureTitle">CONTRACT US!</span>
            <span class="featureDesc">keep in touch via email and support support system.</span>
        </div>
    </div>
    <!--footer---------------------------------------------------------------------------->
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
                <div class="footer-section corporate">
                    <h3>Craft World</h3>
                    <p>Crafted with love, cherished forever - Thank you for supporting handmade!</p>
                
                </div>
                <div class="footer-section about">
                    <h3>Pages</h3>
                    <ul>
                        <li>Home</li>
                        <li>Shop</li>
                        <li>About Us</li>
                        <li>Contract Us</li>
                    </ul>
                </div>
                <div class="footer-section contact">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-phone-alt"></i> +94-769815923</p>
                    <p><i class="fas fa-envelope"></i> Craft_World@gmail.com</p>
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
    
    <script src="./app.js"></script>
</body>
</html>






























