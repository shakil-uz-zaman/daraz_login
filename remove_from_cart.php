<?php
include 'includes/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false]);
    exit;
}

$cart_id = sanitize($_POST['cart_id']);
$user_id = $_SESSION['user_id'];

// Verify ownership
$result = $conn->query("SELECT * FROM cart WHERE cart_id = $cart_id AND user_id = $user_id");
if ($result->num_rows === 0) {
    echo json_encode(['success' => false]);
    exit;
}

$conn->query("DELETE FROM cart WHERE cart_id = $cart_id");
echo json_encode(['success' => true]);
?>
