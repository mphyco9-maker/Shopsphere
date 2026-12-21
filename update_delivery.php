<?php
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'delivery') {
    die("Access denied. Delivery personnel only.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id   = intval($_POST['order_id']);
    $new_status = $_POST['order_status']; // 'Picked Up', 'Out for Delivery', 'Delivered'

    $stmt = $pdo->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
    $stmt->execute([$new_status, $order_id]);

    echo "<script>alert('Order status updated to $new_status!'); window.location.href='delivery.html';</script>";
}
?>