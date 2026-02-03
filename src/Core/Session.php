<?php

namespace App\Core;

/**
 * Session Manager
 */
class Session
{
    private static bool $started = false;
    
    /**
     * Start session with secure settings
     */
    public static function start(): void
    {
        if (self::$started) {
            return;
        }
        
        if (session_status() === PHP_SESSION_NONE) {
            $config = require __DIR__ . '/../../config/app.php';
            
            session_start([
                'name'            => $config['session']['cookie_name'] ?? 'ugolok_session',
                'cookie_lifetime' => $config['session']['lifetime'] ?? 7200,
                'cookie_httponly' => true,
                'cookie_secure'   => isset($_SERVER['HTTPS']),
                'cookie_samesite' => 'Strict',
                'use_strict_mode' => true,
            ]);
        }
        
        self::$started = true;
    }
    
    /**
     * Get session value
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }
    
    /**
     * Set session value
     */
    public static function set(string $key, mixed $value): void
    {
        self::start();
        $_SESSION[$key] = $value;
    }
    
    /**
     * Check if session key exists
     */
    public static function has(string $key): bool
    {
        self::start();
        return isset($_SESSION[$key]);
    }
    
    /**
     * Remove session key
     */
    public static function remove(string $key): void
    {
        self::start();
        unset($_SESSION[$key]);
    }
    
    /**
     * Set flash message
     */
    public static function flash(string $type, string $message): void
    {
        self::set("flash_{$type}", $message);
    }
    
    /**
     * Get and remove flash message
     */
    public static function getFlash(string $type): ?string
    {
        $message = self::get("flash_{$type}");
        if ($message !== null) {
            self::remove("flash_{$type}");
        }
        return $message;
    }
    
    /**
     * Regenerate session ID (use after login)
     */
    public static function regenerate(): void
    {
        self::start();
        session_regenerate_id(true);
    }
    
    /**
     * Destroy session
     */
    public static function destroy(): void
    {
        self::start();
        $_SESSION = [];
        
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        
        session_destroy();
        self::$started = false;
    }
    
    /**
     * Generate CSRF token
     */
    public static function generateCsrfToken(): string
    {
        if (!self::has('csrf_token')) {
            self::set('csrf_token', bin2hex(random_bytes(32)));
        }
        return self::get('csrf_token');
    }
    
    /**
     * Validate CSRF token
     */
    public static function validateCsrfToken(?string $token): bool
    {
        if (empty($token) || !self::has('csrf_token')) {
            return false;
        }
        return hash_equals(self::get('csrf_token'), $token);
    }
}
