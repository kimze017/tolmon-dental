<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// XSS Protection Helper
function sanitize(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// CSRF Token Generator
function generate_csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// CSRF Token Validator
function verify_csrf_token(string $token): bool {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Role-Based Guard Enforcement
function check_access(array $allowed_roles): void {
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], $allowed_roles, true)) {
        header("Location: ../auth/login.php?error=UnauthorizedAccess");
        exit();
    }
}
?>