<?php
include 'includes/config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$product_id = sanitize($_GET['id']);

// Get product details
$result = $conn->query("SELECT * FROM products WHERE product_id = $product_id");
if ($result->num_rows === 0) {
    header('Location: index.php');
    exit;
}

$product = $result->fetch_assoc();

// Get related products
$related = $conn->query("SELECT * FROM products WHERE category = '" . $product['category'] . "' AND product_id != $product_id LIMIT 4");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['product_name']); ?> - Daraz</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .product-detail {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 40px;
        }

        .product-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .product-gallery {
            text-align: center;
        }

        .product-gallery img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
        }

        .product-details h1 {
            font-size: 24px;
            color: var(--dark-color);
            margin-bottom: 15px;
        }

        .product-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .rating {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .price-section {
            margin-bottom: 25px;
            padding: 15px;
            background: var(--light-color);
            border-radius: 6px;
        }

        .price-display {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .current-price-large {
            font-size: 32px;
            color: var(--primary-color);
            font-weight: 700;
        }

        .description {
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .quantity-selector label {
            font-weight: 600;
        }

        .quantity-selector input {
            width: 60px;
            padding: 8px;
            border: 1px solid var(--border-color);
            border-radius: 4px;
            text-align: center;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-large {
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
        }

        .delivery-info {
            background: var(--light-color);
            padding: 15px;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 14px;
        }

        .delivery-info p {
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .product-wrapper {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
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
                <input type="text" placeholder="What are you looking for?">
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

    <!-- Product Detail -->
    <section class="product-detail">
        <div class="product-wrapper">
            <!-- Gallery -->
            <div class="product-gallery">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                <?php if ($product['discount_percent'] > 0): ?>
                    <div style="margin-top: 15px; background: var(--danger-color); color: white; padding: 8px; border-radius: 4px; display: inline-block;">
                        -<?php echo $product['discount_percent']; ?>% DISCOUNT
                    </div>
                <?php endif; ?>
            </div>

            <!-- Details -->
            <div class="product-details">
                <h1><?php echo htmlspecialchars($product['product_name']); ?></h1>

                <div class="product-meta">
                    <div class="rating">
                        <span class="stars">★★★★☆</span>
                        <span><?php echo $product['rating']; ?> (<?php echo $product['reviews_count']; ?> reviews)</span>
                    </div>
                    <div>
                        <span><?php echo $product['stock']; ?> in stock</span>
                    </div>
                </div>

                <div class="price-section">
                    <div class="price-display">
                        <span class="current-price-large">৳<?php echo number_format($product['discount_price'] ?? $product['price'], 0); ?></span>
                        <?php if ($product['discount_price']): ?>
                            <span style="text-decoration: line-through; color: #999;">৳<?php echo number_format($product['price'], 0); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php if ($product['discount_percent'] > 0): ?>
                        <p style="color: var(--success-color); font-weight: 600;">Save ৳<?php echo number_format($product['price'] - $product['discount_price'], 0); ?> (<?php echo $product['discount_percent']; ?>%)</p>
                    <?php endif; ?>
                </div>

                <div class="description">
                    <h3>Product Description</h3>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                </div>

                <?php if ($product['stock'] > 0): ?>
                    <div class="quantity-selector">
                        <label for="qty">Quantity:</label>
                        <input type="number" id="qty" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    </div>

                    <div class="action-buttons">
                        <button class="btn btn-primary btn-large" onclick="addToCart(<?php echo $product['product_id']; ?>)">🛒 Add to Cart</button>
                        <button class="btn btn-secondary btn-large">💝 Add to Wishlist</button>
                    </div>
                <?php else: ?>
                    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 6px; text-align: center;">
                        <p>❌ This product is currently out of stock</p>
                    </div>
                <?php endif; ?>

                <div class="delivery-info">
                    <p>✓ Free Delivery on orders above ৳500</p>
                    <p>✓ 30-day Money Back Guarantee</p>
                    <p>✓ Easy Returns & Exchange</p>
                    <p>✓ Secure Payment</p>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if ($related->num_rows > 0): ?>
            <div style="margin-top: 60px;">
                <div class="section-header">
                    <h2>Related Products</h2>
                </div>
                <div class="products-grid">
                    <?php while ($rel = $related->fetch_assoc()): ?>
                        <div class="product-card" onclick="window.location.href='product.php?id=<?php echo $rel['product_id']; ?>'">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($rel['image_url']); ?>" alt="">
                                <?php if ($rel['discount_percent'] > 0): ?>
                                    <div class="discount-badge">-<?php echo $rel['discount_percent']; ?>%</div>
                                <?php endif; ?>
                            </div>
                            <div class="product-info">
                                <div class="product-name"><?php echo htmlspecialchars(substr($rel['product_name'], 0, 30)); ?></div>
                                <div class="product-price">
                                    <div class="current-price">৳<?php echo number_format($rel['discount_price'] ?? $rel['price'], 0); ?></div>
                                </div>
                                <button class="add-to-cart-btn" onclick="event.stopPropagation(); addToCart(<?php echo $rel['product_id']; ?>)">Add to Cart</button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <footer style="margin-top: 60px;">
        <div class="footer-bottom" style="background: var(--dark-color); color: white; padding: 20px 40px;">
            <p>&copy; 2026 Daraz. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function addToCart(productId) {
            const quantity = document.getElementById('qty')?.value || 1;
            const xhttp = new XMLHttpRequest();
            
            xhttp.onload = function() {
                const response = JSON.parse(this.responseText);
                if (response.success) {
                    showNotification('✅ Product added to cart!', 'success');
                } else {
                    showNotification('❌ Please login first', 'error');
                    setTimeout(() => window.location.href = 'login.php', 1500);
                }
            };
            
            xhttp.open('POST', 'add_to_cart.php');
            xhttp.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhttp.send('product_id=' + productId + '&quantity=' + quantity);
        }

        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                background: ${type === 'success' ? '#d4edda' : '#f8d7da'};
                color: ${type === 'success' ? '#155724' : '#721c24'};
                border-radius: 6px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 9999;
            `;
            notification.textContent = message;
            document.body.appendChild(notification);
            setTimeout(() => notification.remove(), 3000);
        }
    </script>
</body>
</html>
