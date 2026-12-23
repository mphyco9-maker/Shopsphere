<?php
require_once 'db.php';
header('Content-Type: application/json');

$search   = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? 'all');

$sql    = "SELECT product_id, name, category, price, stock_qty, image_path FROM products WHERE approval_status = 'approved'";
$params = [];

if ($category !== 'all' && $category !== '') {
    $sql .= " AND LOWER(category) = LOWER(?)";
    $params[] = $category;
}

if ($search !== '') {
    $sql .= " AND name LIKE ?";
    $params[] = '%' . $search . '%';
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'success'  => true,
    'products' => $products
]);
?>