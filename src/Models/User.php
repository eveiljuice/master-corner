<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class User extends Model
{
    protected static string $table = 'users';
    
    /**
     * Find user by email
     */
    public static function findByEmail(string $email): ?array
    {
        return self::findBy('email', $email);
    }
    
    /**
     * Find user by username
     */
    public static function findByUsername(string $username): ?array
    {
        return self::findBy('username', $username);
    }
    
    /**
     * Find user by email or username
     */
    public static function findByEmailOrUsername(string $identifier): ?array
    {
        return Database::fetch(
            'SELECT * FROM users WHERE email = ? OR username = ?',
            [$identifier, $identifier]
        );
    }
    
    /**
     * Create a new user
     */
    public static function createUser(array $data): int
    {
        return self::create([
            'full_name'     => $data['full_name'],
            'username'      => $data['username'],
            'email'         => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'          => $data['role'] ?? 'buyer',
        ]);
    }
    
    /**
     * Verify password
     */
    public static function verifyPassword(array $user, string $password): bool
    {
        return password_verify($password, $user['password_hash']);
    }
    
    /**
     * Check if user is blocked
     */
    public static function isBlocked(array $user): bool
    {
        return (bool)$user['is_blocked'];
    }
    
    /**
     * Get all artisans
     */
    public static function getArtisans(int $limit = null): array
    {
        $sql = 'SELECT u.*, 
                    (SELECT COUNT(*) FROM products WHERE artisan_id = u.id AND is_visible = 1) as products_count,
                    (SELECT COALESCE(AVG(r.rating), 0) 
                     FROM reviews r 
                     JOIN products p ON r.product_id = p.id 
                     WHERE p.artisan_id = u.id) as avg_rating
                FROM users u 
                WHERE u.role = ? AND u.is_blocked = 0
                ORDER BY products_count DESC';
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return Database::fetchAll($sql, ['artisan']);
    }
    
    /**
     * Get artisan with stats
     */
    public static function getArtisanWithStats(int $id): ?array
    {
        return Database::fetch(
            'SELECT u.*, 
                (SELECT COUNT(*) FROM products WHERE artisan_id = u.id AND is_visible = 1) as products_count,
                (SELECT COALESCE(AVG(r.rating), 0) 
                 FROM reviews r 
                 JOIN products p ON r.product_id = p.id 
                 WHERE p.artisan_id = u.id) as avg_rating,
                (SELECT COUNT(DISTINCT o.id) 
                 FROM orders o 
                 JOIN order_items oi ON o.id = oi.order_id 
                 WHERE oi.artisan_id = u.id AND o.status = ?) as completed_orders
             FROM users u 
             WHERE u.id = ? AND u.role = ?',
            ['delivered', $id, 'artisan']
        );
    }
    
    /**
     * Update user profile
     */
    public static function updateProfile(int $id, array $data): bool
    {
        $allowed = ['full_name', 'email', 'avatar_path', 'workshop_name', 'workshop_description'];
        $updateData = array_intersect_key($data, array_flip($allowed));
        
        if (empty($updateData)) {
            return false;
        }
        
        return self::update($id, $updateData);
    }
    
    /**
     * Update password
     */
    public static function updatePassword(int $id, string $newPassword): bool
    {
        return self::update($id, [
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT)
        ]);
    }
    
    /**
     * Get users for admin panel
     */
    public static function getForAdmin(int $page = 1, int $perPage = 20, string $search = '', string $role = ''): array
    {
        $where = '1=1';
        $params = [];
        
        if ($search) {
            $where .= ' AND (full_name LIKE ? OR email LIKE ? OR username LIKE ?)';
            $searchTerm = "%{$search}%";
            $params = [$searchTerm, $searchTerm, $searchTerm];
        }
        
        if ($role) {
            $where .= ' AND role = ?';
            $params[] = $role;
        }
        
        return self::paginate($page, $perPage, $where, $params, 'created_at DESC');
    }
    
    /**
     * Toggle user block status
     */
    public static function toggleBlock(int $id): bool
    {
        $user = self::find($id);
        if (!$user) {
            return false;
        }
        
        return self::update($id, [
            'is_blocked' => $user['is_blocked'] ? 0 : 1
        ]);
    }
    
    /**
     * Update user role
     */
    public static function updateRole(int $id, string $role): bool
    {
        if (!in_array($role, ['buyer', 'artisan', 'admin'])) {
            return false;
        }
        
        return self::update($id, ['role' => $role]);
    }
}
