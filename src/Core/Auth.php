<?php

namespace App\Core;

/**
 * Authentication Manager
 */
class Auth
{
    private const SESSION_KEY = 'user';
    
    /**
     * Get current authenticated user
     */
    public static function user(): ?array
    {
        return Session::get(self::SESSION_KEY);
    }
    
    /**
     * Get current user ID
     */
    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int)$user['id'] : null;
    }
    
    /**
     * Check if user is logged in
     */
    public static function check(): bool
    {
        return self::user() !== null;
    }
    
    /**
     * Check if user is guest
     */
    public static function guest(): bool
    {
        return !self::check();
    }
    
    /**
     * Login user
     */
    public static function login(array $user): void
    {
        Session::regenerate();
        Session::set(self::SESSION_KEY, [
            'id'            => $user['id'],
            'username'      => $user['username'],
            'email'         => $user['email'],
            'full_name'     => $user['full_name'],
            'role'          => $user['role'],
            'avatar_path'   => $user['avatar_path'],
            'workshop_name' => $user['workshop_name'] ?? null,
        ]);
    }
    
    /**
     * Logout user
     */
    public static function logout(): void
    {
        Session::destroy();
    }
    
    /**
     * Check if user has specific role
     */
    public static function hasRole(string $role): bool
    {
        $user = self::user();
        return $user && $user['role'] === $role;
    }
    
    /**
     * Check if user is admin
     */
    public static function isAdmin(): bool
    {
        return self::hasRole('admin');
    }
    
    /**
     * Check if user is artisan
     */
    public static function isArtisan(): bool
    {
        return self::hasRole('artisan');
    }
    
    /**
     * Check if user is buyer
     */
    public static function isBuyer(): bool
    {
        return self::hasRole('buyer');
    }
    
    /**
     * Require authentication (redirect if not logged in)
     */
    public static function requireAuth(): void
    {
        if (self::guest()) {
            Session::flash('error', 'Пожалуйста, войдите в систему');
            header('Location: /login');
            exit;
        }
    }
    
    /**
     * Require specific role
     */
    public static function requireRole(string $role): void
    {
        self::requireAuth();
        
        if (!self::hasRole($role)) {
            Session::flash('error', 'У вас нет доступа к этой странице');
            header('Location: /');
            exit;
        }
    }
    
    /**
     * Require admin role
     */
    public static function requireAdmin(): void
    {
        self::requireRole('admin');
    }
    
    /**
     * Require artisan role
     */
    public static function requireArtisan(): void
    {
        self::requireRole('artisan');
    }
    
    /**
     * Refresh user data from database
     */
    public static function refresh(): void
    {
        if (!self::check()) {
            return;
        }
        
        $user = Database::fetch(
            'SELECT * FROM users WHERE id = ? AND is_blocked = 0',
            [self::id()]
        );
        
        if ($user) {
            self::login($user);
        } else {
            self::logout();
        }
    }
}
