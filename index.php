<?php
include 'includes/config.php';

// Check remember me cookie
if (!isLoggedIn() && isset($_COOKIE['user_email']) && isset($_COOKIE['user_remember'])) {
    // Optionally auto-login if remember token is valid
    $email = sanitize($_COOKIE['user_email']);
    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['logged_in'] = true;
    }
}

// Get all products
$products_result = $conn->query("SELECT * FROM products LIMIT 12");
$products = [];
while ($row = $products_result->fetch_assoc()) {
    $products[] = $row;
}

// Get cart count
$cart_count = 0;
if (isLoggedIn()) {
    $user_id = $_SESSION['user_id'];
    $cart_result = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
    $cart_row = $cart_result->fetch_assoc();
    $cart_count = $cart_row['total'] ?? 0;
}

$current_user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daraz - Your Online Shopping Destination</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header Top -->
    <div class="header-top">
        <p>🎉 Welcome to Daraz - Save More on Everything! | Free Delivery on Orders Above ৳500</p>
    </div>

    <!-- Header Main -->
    <header>
        <div class="header-main">
            <div class="logo">🛍 Daraz</div>
            
            <div class="search-bar">
                <input type="text" placeholder="What are you looking for?">
                <button>🔍</button>
            </div>

            <div class="header-right">
                <?php if (isLoggedIn()): ?>
                    <a href="#" class="header-link">
                        <span>👤</span>
                        <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    </a>
                    <a href="cart.php" class="header-link">
                        <span>🛒</span>
                        <span>Cart <?php if ($cart_count > 0): ?><span class="cart-badge"><?php echo $cart_count; ?></span><?php endif; ?></span>
                    </a>
                    <a href="logout.php" class="header-link">
                        <span>🚪</span>
                        <span>Logout</span>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="header-link">
                        <span>👤</span>
                        <span>Login</span>
                    </a>
                    <a href="register.php" class="header-link">
                        <span>✍️</span>
                        <span>Sign Up</span>
                    </a>
                    <a href="cart.php" class="header-link">
                        <span>🛒</span>
                        <span>Cart</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="#">Electronics</a></li>
            <li><a href="#">Fashion</a></li>
            <li><a href="#">Beauty & Health</a></li>
            <li><a href="#">Home & Garden</a></li>
            <li><a href="#">Sports</a></li>
            <li><a href="#">Deals</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Summer Collection 2026</h1>
                <p>Discover amazing deals on your favorite products. Save up to 70% on selected items!</p>
                <div class="hero-cta">
                    <button class="btn btn-primary">Shop Now</button>
                    <button class="btn btn-secondary">View Deals</button>
                </div>
            </div>
            <div class="hero-image">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 300'%3E%3Crect fill='%23FFE5CC' width='400' height='300'/%3E%3Ctext x='50%' y='50%' font-size='48' text-anchor='middle' dominant-baseline='middle' fill='%23ff6b35'%3E🛍️%3C/text%3E%3C/svg%3E" alt="Shopping">
            </div>
        </div>
    </section>

    <!-- Banner Section -->
    <section class="banner-section">
        <div class="banners">
            <div class="banner-card" style="background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);">
                <div class="discount">UP TO<br>70% OFF</div>
                <h3>Flash Sale</h3>
                <p>Limited time offer on selected items. Shop now!</p>
            </div>
            <div class="banner-card" style="background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);">
                <h3>🚚 Free Delivery</h3>
                <p>On orders above ৳500. Fast & reliable shipping.</p>
            </div>
            <div class="banner-card" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);">
                <h3>💳 Easy Returns</h3>
                <p>30-day money-back guarantee on all products.</p>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section">
        <div class="section-header">
            <h2>🔥 Featured Products</h2>
            <a href="#">View All →</a>
        </div>

        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card" onclick="window.location.href='product.php?id=<?php echo $product['product_id']; ?>'">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php if ($product['discount_percent'] > 0): ?>
                            <div class="discount-badge">-<?php echo $product['discount_percent']; ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                        <div class="product-name"><?php echo htmlspecialchars(substr($product['product_name'], 0, 30)); ?></div>
                        
                        <div class="product-rating">
                            <div class="stars">★★★★☆</div>
                            <div class="reviews-count"><?php echo $product['reviews_count']; ?> reviews</div>
                        </div>

                        <div class="product-price">
                            <div class="current-price">৳<?php echo number_format($product['discount_price'] ?? $product['price'], 0); ?></div>
                            <?php if ($product['discount_price']): ?>
                                <div class="original-price">৳<?php echo number_format($product['price'], 0); ?></div>
                            <?php endif; ?>
                        </div>

                        <?php if ($product['stock'] > 0): ?>
                            <button class="add-to-cart-btn" onclick="event.stopPropagation(); addToCart(<?php echo $product['product_id']; ?>)">Add to Cart</button>
                        <?php else: ?>
                            <button class="add-to-cart-btn" style="background: #ccc; cursor: not-allowed;">Out of Stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- More Featured Products -->
    <section class="products-section" style="margin-top: 60px;">
        <div class="section-header">
            <h2>💰 Best Sellers</h2>
            <a href="#">View All →</a>
        </div>

        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card" onclick="window.location.href='product.php?id=<?php echo $product['product_id']; ?>'">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php if ($product['discount_percent'] > 0): ?>
                            <div class="discount-badge">-<?php echo $product['discount_percent']; ?>%</div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                        <div class="product-name"><?php echo htmlspecialchars(substr($product['product_name'], 0, 30)); ?></div>
                        
                        <div class="product-rating">
                            <div class="stars">★★★★★</div>
                            <div class="reviews-count"><?php echo $product['reviews_count']; ?> reviews</div>
                        </div>

                        <div class="product-price">
                            <div class="current-price">৳<?php echo number_format($product['discount_price'] ?? $product['price'], 0); ?></div>
                            <?php if ($product['discount_price']): ?>
                                <div class="original-price">৳<?php echo number_format($product['price'], 0); ?></div>
                            <?php endif; ?>
                        </div>

                        <?php if ($product['stock'] > 0): ?>
                            <button class="add-to-cart-btn" onclick="event.stopPropagation(); addToCart(<?php echo $product['product_id']; ?>)">Add to Cart</button>
                        <?php else: ?>
                            <button class="add-to-cart-btn" style="background: #ccc; cursor: not-allowed;">Out of Stock</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>About Daraz</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#">Press</a></li>
                    <li><a href="#">Blog</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Customer Care</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Contact Us</a></li>
                    <li><a href="#">Track Order</a></li>
                    <li><a href="#">Returns & Refunds</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Sell on Daraz</h4>
                <ul>
                    <li><a href="#">Become a Seller</a></li>
                    <li><a href="#">Seller Center</a></li>
                    <li><a href="#">Seller Terms</a></li>
                    <li><a href="#">Policies</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Company</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms & Conditions</a></li>
                    <li><a href="#">Security</a></li>
                    <li><a href="#">Accessibility</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Daraz. All rights reserved. | Made with ❤️ for Smart Shoppers</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
