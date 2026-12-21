<?php
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    die("Please log in first to place an order.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customer_id      = $_SESSION['user_id'];
    $product_name     = trim($_POST['product_name']);
    $total_amount     = floatval($_POST['total_amount']);
    $shipping_address = trim($_POST['shipping_address']);

    $stmt = $pdo->prepare("INSERT INTO orders (customer_id, product_name, total_amount, shipping_address, order_status) VALUES (?, ?, ?, ?, 'Placed')");
    $stmt->execute([$customer_id, $product_name, $total_amount, $shipping_address]);

    echo "<script>alert('Order placed successfully!'); window.location.href='orders.html';</script>";
}
?>