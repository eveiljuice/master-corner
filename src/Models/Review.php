<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Review extends Model
{
    protected static string $table = 'reviews';
    
    /**
     * Get reviews for a product with pagination
     */
    public static function getByProduct(int $productId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        
        // Count
        $countResult = Database::fetch(
            'SELECT COUNT(*) as total FROM reviews WHERE product_id = ? AND is_visible = 1',
            [$productId]
        );
        $total = (int)($countResult['total'] ?? 0);
        
        // Get reviews
        $items = Database::fetchAll(
            "SELECT r.*, u.full_name as buyer_name, u.avatar_path as buyer_avatar
             FROM reviews r
             JOIN users u ON r.buyer_id = u.id
             WHERE r.product_id = ? AND r.is_visible = 1
             ORDER BY r.created_at DESC
             LIMIT ? OFFSET ?",
            [$productId, $perPage, $offset]
        );
        
        return [
            'items'       => $items,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int)ceil($total / $perPage),
        ];
    }
    
    /**
     * Get reviews for artisan's products
     */
    public static function getByArtisan(int $artisanId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        
        $countResult = Database::fetch(
            'SELECT COUNT(*) as total 
             FROM reviews r
             JOIN products p ON r.product_id = p.id
             WHERE p.artisan_id = ? AND r.is_visible = 1',
            [$artisanId]
        );
        $total = (int)($countResult['total'] ?? 0);
        
        $items = Database::fetchAll(
            "SELECT r.*, 
                    u.full_name as buyer_name, 
                    u.avatar_path as buyer_avatar,
                    p.name as product_name,
                    p.id as product_id
             FROM reviews r
             JOIN users u ON r.buyer_id = u.id
             JOIN products p ON r.product_id = p.id
             WHERE p.artisan_id = ? AND r.is_visible = 1
             ORDER BY r.created_at DESC
             LIMIT ? OFFSET ?",
            [$artisanId, $perPage, $offset]
        );
        
        return [
            'items'       => $items,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int)ceil($total / $perPage),
        ];
    }
    
    /**
     * Check if user can review an order item
     */
    public static function canReview(int $orderItemId, int $buyerId): bool
    {
        // Check if already reviewed
        $existing = Database::fetch(
            'SELECT id FROM reviews WHERE order_item_id = ?',
            [$orderItemId]
        );
        
        if ($existing) {
            return false;
        }
        
        // Check if order item belongs to buyer and is delivered
        $orderItem = Database::fetch(
            "SELECT oi.id 
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             WHERE oi.id = ? AND o.buyer_id = ? AND oi.item_status = 'delivered'",
            [$orderItemId, $buyerId]
        );
        
        return $orderItem !== null;
    }
    
    /**
     * Create a review
     */
    public static function createReview(array $data): int
    {
        return self::create([
            'product_id'    => $data['product_id'],
            'buyer_id'      => $data['buyer_id'],
            'order_item_id' => $data['order_item_id'],
            'rating'        => $data['rating'],
            'comment'       => $data['comment'] ?? null,
        ]);
    }
    
    /**
     * Get average rating for product
     */
    public static function getAverageRating(int $productId): float
    {
        $result = Database::fetch(
            'SELECT AVG(rating) as avg_rating FROM reviews WHERE product_id = ? AND is_visible = 1',
            [$productId]
        );
        
        return (float)($result['avg_rating'] ?? 0);
    }
    
    /**
     * Get reviews count for product
     */
    public static function getCount(int $productId): int
    {
        $result = Database::fetch(
            'SELECT COUNT(*) as count FROM reviews WHERE product_id = ? AND is_visible = 1',
            [$productId]
        );
        
        return (int)($result['count'] ?? 0);
    }
    
    /**
     * Get all reviews for admin
     */
    public static function getForAdmin(int $page = 1, int $perPage = 20): array
    {
        $offset = ($page - 1) * $perPage;
        
        $countResult = Database::fetch('SELECT COUNT(*) as total FROM reviews');
        $total = (int)($countResult['total'] ?? 0);
        
        $items = Database::fetchAll(
            "SELECT r.*, 
                    u.full_name as buyer_name,
                    p.name as product_name,
                    p.id as product_id
             FROM reviews r
             JOIN users u ON r.buyer_id = u.id
             JOIN products p ON r.product_id = p.id
             ORDER BY r.created_at DESC
             LIMIT ? OFFSET ?",
            [$perPage, $offset]
        );
        
        return [
            'items'       => $items,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int)ceil($total / $perPage),
        ];
    }
    
    /**
     * Toggle visibility
     */
    public static function toggleVisibility(int $id): bool
    {
        $review = self::find($id);
        if (!$review) {
            return false;
        }
        
        return self::update($id, [
            'is_visible' => $review['is_visible'] ? 0 : 1
        ]);
    }
}
