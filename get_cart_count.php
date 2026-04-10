<?php
include 'includes/config.php';

if (!isLoggedIn()) {
    echo 0;
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT SUM(quantity) as total FROM cart WHERE user_id = $user_id");
$row = $result->fetch_assoc();
echo $row['total'] ?? 0;
?>
