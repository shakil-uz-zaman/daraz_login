<?php
include 'includes/config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get cart items
$cart_result = $conn->query("SELECT c.cart_id, c.quantity, p.* FROM cart c 
                            JOIN products p ON c.product_id = p.product_id 
                            WHERE c.user_id = $user_id");

$cart_items = [];
$total = 0;
while ($row = $cart_result->fetch_assoc()) {
    $price = $row['discount_price'] ?? $row['price'];
    $row['item_total'] = $price * $row['quantity'];
    $total += $row['item_total'];
    $cart_items[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Daraz</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 40px;
        }

        .cart-wrapper {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .cart-items {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .cart-empty {
            text-align: center;
            padding: 60px 20px;
        }

        .cart-empty h2 {
            color: #999;
            margin-bottom: 10px;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cart-table thead {
            background: var(--light-color);
            border-bottom: 2px solid var(--border-color);
        }

        .cart-table th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }

        .cart-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .item-info {
            display: flex;
            gap: 15px;
        }

        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 4px;
            overflow: hidden;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-details h4 {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .item-details p {
            font-size: 12px;
            color: #999;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .quantity-control button {
            width: 30px;
            height: 30px;
            border: 1px solid var(--border-color);
            background: white;
            cursor: pointer;
            border-radius: 3px;
            font-weight: 600;
        }

        .quantity-control input {
            width: 40px;
            text-align: center;
        }

        .remove-btn {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .cart-summary {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            height: fit-content;
            position: sticky;
            top: 100px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-total {
            border-top: 2px solid var(--border-color);
            padding-top: 12px;
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-color);
        }

        .checkout-btn {
            width: 100%;
            padding: 12px;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            margin-top: 20px;
            cursor: pointer;
        }

        .continue-shopping {
            width: 100%;
            padding: 12px;
            background: var(--light-color);
            color: var(--dark-color);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-weight: 600;
            margin-top: 10px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .cart-wrapper {
                grid-template-columns: 1fr;
            }

            .cart-summary {
                position: static;
            }
        }
    </style>
</head>
<body>
    <!-- Header Top -->
    <div class="header-top">
        <p>🎉 Welcome to Daraz - Free Delivery on Orders Above ৳500</p>
    </div>

    <!-- Header Main -->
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
                <a href="logout.php" class="header-link">
                    <span>🚪</span>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Cart Section -->
    <section class="cart-container">
        <div class="section-header">
            <h2>🛒 Shopping Cart</h2>
        </div>

        <div class="cart-wrapper">
            <div class="cart-items">
                <?php if (count($cart_items) === 0): ?>
                    <div class="cart-empty">
                        <h2>Your cart is empty 🛒</h2>
                        <p style="color: #999; margin-bottom: 20px;">Add some items to your cart and come back!</p>
                        <button class="btn btn-primary" onclick="window.location.href='index.php'" style="width: auto;">Continue Shopping</button>
                    </div>
                <?php else: ?>
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr>
                                    <td>
                                        <div class="item-info">
                                            <div class="item-image">
                                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="">
                                            </div>
                                            <div class="item-details">
                                                <h4><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                                <p><?php echo htmlspecialchars($item['category']); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>৳<?php echo number_format($item['discount_price'] ?? $item['price'], 0); ?></td>
                                    <td>
                                        <div class="quantity-control">
                                            <button onclick="updateQuantity(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] - 1; ?>)">−</button>
                                            <input type="number" value="<?php echo $item['quantity']; ?>" readonly>
                                            <button onclick="updateQuantity(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] + 1; ?>)">+</button>
                                        </div>
                                    </td>
                                    <td><strong>৳<?php echo number_format($item['item_total'], 0); ?></strong></td>
                                    <td>
                                        <button class="remove-btn" onclick="removeFromCart(<?php echo $item['cart_id']; ?>, this)">Remove</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <?php if (count($cart_items) > 0): ?>
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>৳<?php echo number_format($total, 0); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span><?php echo $total >= 500 ? '<span style="color: var(--success-color);">FREE</span>' : '৳100'; ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Tax:</span>
                        <span>৳<?php echo number_format(($total / 100) * 5, 0); ?></span>
                    </div>
                    <div class="summary-total">
                        <span>Total:</span>
                        <span>৳<?php echo number_format($total + (($total / 100) * 5) + ($total >= 500 ? 0 : 100), 0); ?></span>
                    </div>
                    <button class="checkout-btn">Proceed to Checkout</button>
                    <button class="continue-shopping" onclick="window.location.href='index.php'">Continue Shopping</button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer style="margin-top: 60px;">
        <div class="footer-content">
            <div class="footer-section">
                <h4>About Daraz</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Careers</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Customer Care</h4>
                <ul>
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Daraz. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
