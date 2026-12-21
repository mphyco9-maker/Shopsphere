<?php
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    die("Access denied. Sellers only.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $seller_id = $_SESSION['user_id'];
    $name      = trim($_POST['product_name']);
    $category  = trim($_POST['category']);
    $price     = floatval($_POST['price']);
    $stock_qty = intval($_POST['stock_qty']);

    $stmt = $pdo->prepare("INSERT INTO products (seller_id, name, category, price, stock_qty, approval_status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $stmt->execute([$seller_id, $name, $category, $price, $stock_qty]);

    echo "<script>alert('Product added and sent for admin approval!'); window.location.href='seller.html';</script>";
}
?>