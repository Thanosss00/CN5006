<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirects visitors who do not have an authenticated session
function requireLogin(string $loginUrl): void
{
    if (!isset($_SESSION["user_id"]) || !isset($_SESSION["username"]) || !isset($_SESSION["role_id"])) {
        header("Location: " . $loginUrl);
        exit;
    }
}

//Returns a 403 response when the current user has the wrong role
function requireRole(int $requiredRole): void
{
    if ((int) $_SESSION["role_id"] !== $requiredRole) {
        http_response_code(403);
        require __DIR__ . "/../forbidden.php";
        exit;
    }
}