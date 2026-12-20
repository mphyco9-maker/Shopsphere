<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Find the user by email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        if ($user['status'] === 'blocked') {
            die("Your account has been blocked by the admin.");
        }

        // Save user info in session
        $_SESSION['user_id']   = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];

        // Redirect based on role
        if ($user['role'] === 'customer') {
            header("Location: index.html");
        } elseif ($user['role'] === 'seller') {
            header("Location: seller.html");
        } elseif ($user['role'] === 'delivery') {
            header("Location: delivery.html");
        } elseif ($user['role'] === 'admin') {
            header("Location: admin.html");
        }
        exit();
    } else {
        echo "<script>alert('Invalid email or password!'); window.location.href='auth.html';</script>";
    }
}
?>