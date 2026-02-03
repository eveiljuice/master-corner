<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Order extends Model
{
    protected static string $table = 'orders';
    
    /**
     * Create order from cart
     */
    public static function createFromCart(int $buyerId, array $cartItems, array $deliveryData): ?int
    {
        Database::beginTransaction();
        
        try {
            // Calculate total
            $totalAmount = 0;
            foreach ($cartItems as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
            }
            
            // Create order
            Database::query(
                'INSERT INTO orders (buyer_id, total_amount, delivery_address, contact_phone, notes) 
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $buyerId,
                    $totalAmount,
                    $deliveryData['delivery_address'],
                    $deliveryData['contact_phone'],
                    $deliveryData['notes'] ?? null,
                ]
            );
            
            $orderId = (int)Database::lastInsertId();
            
            // Create order items
            foreach ($cartItems as $item) {
                Database::query(
                    'INSERT INTO order_items (order_id, product_id, artisan_id, quantity, price_at_order) 
                     VALUES (?, ?, ?, ?, ?)',
                    [
                        $orderId,
                        $item['product_id'],
                        $item['artisan_id'],
                        $item['quantity'],
                        $item['price'],
                    ]
                );
                
                // Decrease stock
                Product::decreaseStock($item['product_id'], $item['quantity']);
            }
            
            // Clear cart
            Cart::clear($buyerId);
            
            Database::commit();
            return $orderId;
            
        } catch (\Exception $e) {
            Database::rollback();
            return null;
        }
    }
    
    /**
     * Get order with items
     */
    public static function getWithItems(int $orderId): ?array
    {
        $order = self::find($orderId);
        
        if (!$order) {
            return null;
        }
        
        $order['items'] = Database::fetchAll(
            "SELECT oi.*, 
                    p.name as product_name,
                    p.slug as product_slug,
                    u.workshop_name as artisan_name,
                    u.full_name as artisan_full_name,
                    (SELECT file_path FROM product_images pi 
                     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as product_image,
                    (SELECT id FROM reviews r WHERE r.order_item_id = oi.id) as review_id
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             JOIN users u ON oi.artisan_id = u.id
             WHERE oi.order_id = ?
             ORDER BY oi.id",
            [$orderId]
        );
        
        return $order;
    }
    
    /**
     * Get orders by buyer
     */
    public static function getByBuyer(int $buyerId, int $page = 1, int $perPage = 10): array
    {
        $offset = ($page - 1) * $perPage;
        
        $countResult = Database::fetch(
            'SELECT COUNT(*) as total FROM orders WHERE buyer_id = ?',
            [$buyerId]
        );
        $total = (int)$countResult['total'];
        
        $items = Database::fetchAll(
            "SELECT o.*,
                    (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as items_count
             FROM orders o
             WHERE o.buyer_id = ?
             ORDER BY o.created_at DESC
             LIMIT ? OFFSET ?",
            [$buyerId, $perPage, $offset]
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
     * Get orders for artisan (their products)
     */
    public static function getByArtisan(int $artisanId, int $page = 1, int $perPage = 10, string $status = ''): array
    {
        $offset = ($page - 1) * $perPage;
        $params = [$artisanId];
        
        $where = 'oi.artisan_id = ?';
        if ($status) {
            $where .= ' AND oi.item_status = ?';
            $params[] = $status;
        }
        
        $countResult = Database::fetch(
            "SELECT COUNT(DISTINCT o.id) as total 
             FROM orders o
             JOIN order_items oi ON o.id = oi.order_id
             WHERE {$where}",
            $params
        );
        $total = (int)$countResult['total'];
        
        $items = Database::fetchAll(
            "SELECT DISTINCT o.*,
                    u.full_name as buyer_name,
                    (SELECT GROUP_CONCAT(oi2.item_status) 
                     FROM order_items oi2 
                     WHERE oi2.order_id = o.id AND oi2.artisan_id = ?) as item_statuses
             FROM orders o
             JOIN order_items oi ON o.id = oi.order_id
             JOIN users u ON o.buyer_id = u.id
             WHERE {$where}
             ORDER BY o.created_at DESC
             LIMIT ? OFFSET ?",
            array_merge([$artisanId], $params, [$perPage, $offset])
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
     * Get order items for artisan
     */
    public static function getItemsForArtisan(int $orderId, int $artisanId): array
    {
        return Database::fetchAll(
            "SELECT oi.*, 
                    p.name as product_name,
                    (SELECT file_path FROM product_images pi 
                     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as product_image
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             WHERE oi.order_id = ? AND oi.artisan_id = ?",
            [$orderId, $artisanId]
        );
    }
    
    /**
     * Update order item status (by artisan)
     */
    public static function updateItemStatus(int $itemId, int $artisanId, string $status): bool
    {
        $allowedStatuses = ['new', 'processing', 'shipped', 'delivered'];
        if (!in_array($status, $allowedStatuses)) {
            return false;
        }
        
        $stmt = Database::query(
            'UPDATE order_items SET item_status = ? 
             WHERE id = ? AND artisan_id = ?',
            [$status, $itemId, $artisanId]
        );
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Cancel order (only if status is 'new')
     */
    public static function cancel(int $orderId, int $buyerId): bool
    {
        $order = self::getWithItems($orderId);
        
        if (!$order || $order['buyer_id'] != $buyerId || $order['status'] !== 'new') {
            return false;
        }
        
        Database::beginTransaction();
        
        try {
            // Update status
            Database::query(
                "UPDATE orders SET status = 'cancelled' WHERE id = ?",
                [$orderId]
            );
            
            // Restore stock
            foreach ($order['items'] as $item) {
                Product::restoreStock($item['product_id'], $item['quantity']);
            }
            
            Database::commit();
            return true;
            
        } catch (\Exception $e) {
            Database::rollback();
            return false;
        }
    }
    
    /**
     * Get all orders for admin
     */
    public static function getForAdmin(int $page = 1, int $perPage = 20, string $status = ''): array
    {
        $offset = ($page - 1) * $perPage;
        
        $where = '1=1';
        $params = [];
        
        if ($status) {
            $where .= ' AND o.status = ?';
            $params[] = $status;
        }
        
        $countResult = Database::fetch(
            "SELECT COUNT(*) as total FROM orders o WHERE {$where}",
            $params
        );
        $total = (int)$countResult['total'];
        
        $items = Database::fetchAll(
            "SELECT o.*, u.full_name as buyer_name, u.email as buyer_email
             FROM orders o
             JOIN users u ON o.buyer_id = u.id
             WHERE {$where}
             ORDER BY o.created_at DESC
             LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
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
     * Get artisan stats
     */
    public static function getArtisanStats(int $artisanId): array
    {
        return Database::fetch(
            "SELECT 
                COUNT(DISTINCT CASE WHEN oi.item_status = 'new' THEN o.id END) as new_orders,
                COUNT(DISTINCT CASE WHEN oi.item_status = 'processing' THEN o.id END) as processing_orders,
                COUNT(DISTINCT CASE WHEN oi.item_status = 'shipped' THEN o.id END) as shipped_orders,
                COUNT(DISTINCT CASE WHEN oi.item_status = 'delivered' THEN o.id END) as delivered_orders,
                COALESCE(SUM(CASE WHEN oi.item_status = 'delivered' THEN oi.price_at_order * oi.quantity END), 0) as total_revenue
             FROM order_items oi
             JOIN orders o ON oi.order_id = o.id
             WHERE oi.artisan_id = ?",
            [$artisanId]
        ) ?? [
            'new_orders' => 0,
            'processing_orders' => 0,
            'shipped_orders' => 0,
            'delivered_orders' => 0,
            'total_revenue' => 0,
        ];
    }
}
