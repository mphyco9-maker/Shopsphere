<?php
require 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die("Access denied. Admins only.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $type   = $_POST['type'];   // 'user' or 'product'
    $id     = intval($_POST['id']);
    $action = $_POST['action']; // 'approved' / 'active' / 'blocked' / 'rejected'

    if ($type === 'user') {
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE user_id = ?");
        $stmt->execute([$action, $id]);
    } elseif ($type === 'product') {
        $stmt = $pdo->prepare("UPDATE products SET approval_status = ? WHERE product_id = ?");
        $stmt->execute([$action, $id]);
    }

    echo "<script>alert('Updated successfully!'); window.location.href='admin.html';</script>";
}
?>