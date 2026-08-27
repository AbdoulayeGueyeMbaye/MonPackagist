<?php

declare(strict_types=1);

namespace App\Core;

final class Manager
{
    public static function initSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }
    public static function user(): ?array
    {
        self::initSession();
        return $_SESSION['user'] ?? null;
    }
    public static function requireAuth(): void
    {
        if (self::user() === null) {
            header('Location: /connexion');
            exit;
        }
    }
    public static function flash(string $type, string $message): void
    {
        self::initSession();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }
    public static function consumeFlash(): ?array
    {
        self::initSession();
        $f = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $f;
    }
    public static function csrf(): string
    {
        self::initSession();
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }
    public static function checkCsrf(): void
    {
        self::initSession();
        if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_csrf'] ?? ''))) {
            http_response_code(419);
            exit('Jeton CSRF invalide.');
        }
    }
    public static function logout(): void
    {
        self::initSession();
        $_SESSION = [];
        session_destroy();
    }
}
