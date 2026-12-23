<?php
require_once 'session_helper.php';
header('Content-Type: application/json');

echo json_encode([
    'logged_in'      => isset($_SESSION['user_id']),
    'user_id'        => $_SESSION['user_id'] ?? null,
    'full_name'      => $_SESSION['full_name'] ?? ($_COOKIE['user_name'] ?? null),
    'role'           => $_SESSION['role'] ?? null,
    'remember_email' => $_COOKIE['remember_email'] ?? '',
    'last_visit'     => $_COOKIE['last_visit'] ?? null
]);
?>