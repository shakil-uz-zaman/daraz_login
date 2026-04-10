<?php
include 'includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'not_logged_in']);
    exit;
}

$product_id = sanitize($_POST['product_id']);
$quantity = sanitize($_POST['quantity']);
$user_id = $_SESSION['user_id'];

// Check if product exists
$product_check = $conn->query("SELECT * FROM products WHERE product_id = $product_id");
if ($product_check->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

// Check if product already in cart
$cart_check = $conn->query("SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id");

if ($cart_check->num_rows > 0) {
    // Update quantity
    $cart = $cart_check->fetch_assoc();
    $new_quantity = $cart['quantity'] + $quantity;
    $conn->query("UPDATE cart SET quantity = $new_quantity WHERE cart_id = " . $cart['cart_id']);
} else {
    // Add new item
    $conn->query("INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)");
}

echo json_encode(['success' => true, 'message' => 'Product added to cart']);
?>
