<?php
include 'includes/config.php';

$search_query = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$products = [];

if (!empty($search_query)) {
    $result = $conn->query("SELECT * FROM products WHERE 
        product_name LIKE '%$search_query%' OR 
        category LIKE '%$search_query%' OR 
        description LIKE '%$search_query%'
        LIMIT 20");
    
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Daraz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header -->
    <div class="header-top">
        <p>🎉 Welcome to Daraz - Free Delivery on Orders Above ৳500</p>
    </div>

    <header>
        <div class="header-main">
            <div class="logo" onclick="window.location.href='index.php'" style="cursor: pointer;">🛍 Daraz</div>
            <div class="search-bar">
                <input type="text" placeholder="What are you looking for?" value="<?php echo htmlspecialchars($search_query); ?>">
                <button>🔍</button>
            </div>
            <div class="header-right">
                <a href="index.php" class="header-link">
                    <span>🏠</span>
                    <span>Home</span>
                </a>
                <a href="cart.php" class="header-link">
                    <span>🛒</span>
                    <span>Cart</span>
                </a>
                <?php if (isLoggedIn()): ?>
                    <a href="logout.php" class="header-link">
                        <span>🚪</span>
                        <span>Logout</span>
                    </a>
                <?php else: ?>
                    <a href="login.php" class="header-link">
                        <span>👤</span>
                        <span>Login</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Search Results -->
    <section class="products-section" style="margin-top: 40px;">
        <div class="section-header">
            <h2>Search Results for "<?php echo htmlspecialchars($search_query); ?>"</h2>
            <p><?php echo count($products); ?> products found</p>
        </div>

        <?php if (empty($products)): ?>
            <div style="text-align: center; padding: 60px 20px; background: white; border-radius: 8px;">
                <h3 style="color: #999; margin-bottom: 15px;">No products found 😞</h3>
                <p style="color: #999; margin-bottom: 25px;">Try searching with different keywords</p>
                <button class="btn btn-primary" onclick="window.location.href='index.php'" style="width: auto;">Browse All Products</button>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card" onclick="window.location.href='product.php?id=<?php echo $product['product_id']; ?>'">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="">
                            <?php if ($product['discount_percent'] > 0): ?>
                                <div class="discount-badge">-<?php echo $product['discount_percent']; ?>%</div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                            <div class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></div>
                            <div class="product-price">
                                <div class="current-price">৳<?php echo number_format($product['discount_price'] ?? $product['price'], 0); ?></div>
                                <?php if ($product['discount_price']): ?>
                                    <div class="original-price">৳<?php echo number_format($product['price'], 0); ?></div>
                                <?php endif; ?>
                            </div>
                            <button class="add-to-cart-btn" onclick="event.stopPropagation(); addToCart(<?php echo $product['product_id']; ?>)">Add to Cart</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <footer style="margin-top: 60px;">
        <div class="footer-bottom" style="background: var(--dark-color); color: white; padding: 20px 40px;">
            <p>&copy; 2026 Daraz. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
