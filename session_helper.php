<?php
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,          
        'path'     => '/',
        'httponly' => true,       
        'samesite' => 'Lax'
    ]);
    session_start();
}

setcookie('last_visit', date('Y-m-d H:i:s'), time() + (86400 * 30), '/');

function require_login(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: auth.html?error=login_required');
        exit;
    }
}

function require_role(string $role): void {
    require_login();
    if (($_SESSION['role'] ?? '') !== $role) {
        http_response_code(403);
        echo "Access denied. This action requires the '{$role}' role.";
        exit;
    }
}
?>