<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name = trim($_POST['full_name'] ?? 'New User');
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];
    $role      = $_POST['role'] ?? 'customer';

    // Securely hash the password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Sellers and delivery staff wait for admin approval; customers are active immediately
    $status = ($role === 'seller' || $role === 'delivery') ? 'pending' : 'active';

    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?)");

    try {
        $stmt->execute([$full_name, $email, $password_hash, $role, $status]);
        echo "<script>alert('Account created successfully! Please log in.'); window.location.href='auth.html';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Email already exists!'); window.location.href='auth.html';</script>";
    }
}
?>