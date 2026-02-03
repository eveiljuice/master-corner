<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;
use App\Core\Session;

class Cart extends Model
{
    protected static string $table = 'cart';
    
    /**
     * Get cart items for user
     */
    public static function getItems(int $userId): array
    {
        return Database::fetchAll(
            "SELECT c.*, 
                    p.name as product_name,
                    p.price,
                    p.quantity as available_quantity,
                    p.artisan_id,
                    u.workshop_name as artisan_name,
                    u.full_name as artisan_full_name,
                    (SELECT file_path FROM product_images pi 
                     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as product_image
             FROM cart c
             JOIN products p ON c.product_id = p.id
             JOIN users u ON p.artisan_id = u.id
             WHERE c.user_id = ? AND p.is_visible = 1
             ORDER BY c.created_at DESC",
            [$userId]
        );
    }
    
    /**
     * Get cart total
     */
    public static function getTotal(int $userId): array
    {
        $items = self::getItems($userId);
        
        $subtotal = 0;
        $count = 0;
        
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $count += $item['quantity'];
        }
        
        return [
            'items'    => $items,
            'subtotal' => $subtotal,
            'count'    => $count,
        ];
    }
    
    /**
     * Add item to cart
     */
    public static function addItem(int $userId, int $productId, int $quantity = 1): bool
    {
        // Check if product exists and has stock
        $product = Product::find($productId);
        if (!$product || $product['quantity'] < 1 || !$product['is_visible']) {
            return false;
        }
        
        // Check if already in cart
        $existing = Database::fetch(
            'SELECT * FROM cart WHERE user_id = ? AND product_id = ?',
            [$userId, $productId]
        );
        
        if ($existing) {
            // Update quantity
            $newQty = min($existing['quantity'] + $quantity, $product['quantity']);
            Database::query(
                'UPDATE cart SET quantity = ?, updated_at = NOW() WHERE id = ?',
                [$newQty, $existing['id']]
            );
        } else {
            // Add new item
            $qty = min($quantity, $product['quantity']);
            Database::query(
                'INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)',
                [$userId, $productId, $qty]
            );
        }
        
        self::updateCartCount($userId);
        return true;
    }
    
    /**
     * Update item quantity
     */
    public static function updateQuantity(int $userId, int $productId, int $quantity): bool
    {
        if ($quantity <= 0) {
            return self::removeItem($userId, $productId);
        }
        
        // Check available stock
        $product = Product::find($productId);
        if (!$product) {
            return false;
        }
        
        $qty = min($quantity, $product['quantity']);
        
        $stmt = Database::query(
            'UPDATE cart SET quantity = ?, updated_at = NOW() 
             WHERE user_id = ? AND product_id = ?',
            [$qty, $userId, $productId]
        );
        
        self::updateCartCount($userId);
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Remove item from cart
     */
    public static function removeItem(int $userId, int $productId): bool
    {
        $stmt = Database::query(
            'DELETE FROM cart WHERE user_id = ? AND product_id = ?',
            [$userId, $productId]
        );
        
        self::updateCartCount($userId);
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Clear cart
     */
    public static function clear(int $userId): void
    {
        Database::query('DELETE FROM cart WHERE user_id = ?', [$userId]);
        Session::set('cart_count', 0);
    }
    
    /**
     * Update cart count in session
     */
    public static function updateCartCount(int $userId): void
    {
        $result = Database::fetch(
            'SELECT COALESCE(SUM(quantity), 0) as count FROM cart WHERE user_id = ?',
            [$userId]
        );
        
        Session::set('cart_count', (int)$result['count']);
    }
    
    /**
     * Validate cart items before checkout
     */
    public static function validateForCheckout(int $userId): array
    {
        $items = self::getItems($userId);
        $errors = [];
        $validItems = [];
        
        foreach ($items as $item) {
            if ($item['available_quantity'] < $item['quantity']) {
                if ($item['available_quantity'] == 0) {
                    $errors[] = "Товар \"{$item['product_name']}\" закончился";
                    self::removeItem($userId, $item['product_id']);
                } else {
                    $errors[] = "Товара \"{$item['product_name']}\" осталось только {$item['available_quantity']} шт.";
                    self::updateQuantity($userId, $item['product_id'], $item['available_quantity']);
                }
            } else {
                $validItems[] = $item;
            }
        }
        
        return [
            'items'  => $validItems,
            'errors' => $errors,
        ];
    }
}
