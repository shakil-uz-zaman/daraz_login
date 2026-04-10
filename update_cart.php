<?php
include 'includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false]);
    exit;
}

$cart_id = sanitize($_POST['cart_id']);
$quantity = sanitize($_POST['quantity']);
$user_id = $_SESSION['user_id'];

if ($quantity < 1) {
    $conn->query("DELETE FROM cart WHERE cart_id = $cart_id AND user_id = $user_id");
} else {
    $conn->query("UPDATE cart SET quantity = $quantity WHERE cart_id = $cart_id AND user_id = $user_id");
}

echo json_encode(['success' => true]);
?>
