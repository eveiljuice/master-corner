<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;
use App\Core\Cache;

class Product extends Model
{
    protected static string $table = 'products';
    
    /**
     * Get product with all details
     */
    public static function getWithDetails(int $id): ?array
    {
        $product = Database::fetch(
            'SELECT p.*, 
                    u.full_name as artisan_full_name,
                    u.workshop_name as artisan_name,
                    u.avatar_path as artisan_avatar,
                    c.name as category_name,
                    c.slug as category_slug,
                    COALESCE(AVG(r.rating), 0) as avg_rating,
                    COUNT(r.id) as reviews_count
             FROM products p
             LEFT JOIN users u ON p.artisan_id = u.id
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN reviews r ON p.id = r.product_id AND r.is_visible = 1
             WHERE p.id = ?
             GROUP BY p.id',
            [$id]
        );
        
        if ($product) {
            // Get images
            $product['images'] = self::getImages($id);
            
            // Increment views
            self::incrementViews($id);
        }
        
        return $product;
    }
    
    /**
     * Get product images
     */
    public static function getImages(int $productId): array
    {
        return Database::fetchAll(
            'SELECT * FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC',
            [$productId]
        );
    }
    
    /**
     * Get main image
     */
    public static function getMainImage(int $productId): ?string
    {
        $result = Database::fetch(
            'SELECT file_path FROM product_images WHERE product_id = ? AND is_main = 1 LIMIT 1',
            [$productId]
        );
        
        if (!$result) {
            // Get first image if no main set
            $result = Database::fetch(
                'SELECT file_path FROM product_images WHERE product_id = ? ORDER BY sort_order LIMIT 1',
                [$productId]
            );
        }
        
        return $result['file_path'] ?? null;
    }
    
    /**
     * Increment view counter
     */
    public static function incrementViews(int $id): void
    {
        Database::query(
            'UPDATE products SET views_count = views_count + 1 WHERE id = ?',
            [$id]
        );
    }
    
    /**
     * Get catalog with filters
     */
    public static function getCatalog(array $filters = [], int $page = 1, int $perPage = 12): array
    {
        $where = ['p.is_visible = 1', 'p.quantity > 0'];
        $params = [];
        
        // Category filter
        if (!empty($filters['category'])) {
            $where[] = 'p.category_id = ?';
            $params[] = (int)$filters['category'];
        }
        
        // Artisan filter
        if (!empty($filters['artisan'])) {
            $where[] = 'p.artisan_id = ?';
            $params[] = (int)$filters['artisan'];
        }
        
        // Price filters
        if (!empty($filters['price_min'])) {
            $where[] = 'p.price >= ?';
            $params[] = (float)$filters['price_min'];
        }
        
        if (!empty($filters['price_max'])) {
            $where[] = 'p.price <= ?';
            $params[] = (float)$filters['price_max'];
        }
        
        // Search
        if (!empty($filters['search'])) {
            $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $whereClause = implode(' AND ', $where);
        
        // Sort
        $orderBy = match($filters['sort'] ?? 'newest') {
            'price_asc'  => 'p.price ASC',
            'price_desc' => 'p.price DESC',
            'rating'     => 'avg_rating DESC, reviews_count DESC',
            'name'       => 'p.name ASC',
            'popular'    => 'p.views_count DESC',
            default      => 'p.created_at DESC',
        };
        
        // Count total
        $countSql = "SELECT COUNT(DISTINCT p.id) as total 
                     FROM products p 
                     LEFT JOIN reviews r ON p.id = r.product_id AND r.is_visible = 1
                     WHERE {$whereClause}";
        $countResult = Database::fetch($countSql, $params);
        $total = (int)($countResult['total'] ?? 0);
        
        // Get products
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT p.*, 
                    u.workshop_name as artisan_name,
                    u.full_name as artisan_full_name,
                    c.name as category_name,
                    COALESCE(AVG(r.rating), 0) as avg_rating,
                    COUNT(r.id) as reviews_count,
                    (SELECT file_path FROM product_images pi 
                     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as main_image
                FROM products p
                LEFT JOIN users u ON p.artisan_id = u.id
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN reviews r ON p.id = r.product_id AND r.is_visible = 1
                WHERE {$whereClause}
                GROUP BY p.id
                ORDER BY {$orderBy}
                LIMIT {$perPage} OFFSET {$offset}";
        
        $items = Database::fetchAll($sql, $params);
        
        return [
            'items'       => $items,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int)ceil($total / $perPage),
        ];
    }
    
    /**
     * Get latest products
     */
    public static function getLatest(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, 
                    u.workshop_name as artisan_name,
                    u.full_name as artisan_full_name,
                    COALESCE(AVG(r.rating), 0) as avg_rating,
                    (SELECT file_path FROM product_images pi 
                     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as main_image
             FROM products p
             LEFT JOIN users u ON p.artisan_id = u.id
             LEFT JOIN reviews r ON p.id = r.product_id AND r.is_visible = 1
             WHERE p.is_visible = 1 AND p.quantity > 0
             GROUP BY p.id
             ORDER BY p.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }
    
    /**
     * Get popular products (by rating)
     */
    public static function getPopular(int $limit = 8): array
    {
        return Database::fetchAll(
            "SELECT p.*, 
                    u.workshop_name as artisan_name,
                    u.full_name as artisan_full_name,
                    COALESCE(AVG(r.rating), 0) as avg_rating,
                    COUNT(r.id) as reviews_count,
                    (SELECT file_path FROM product_images pi 
                     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as main_image
             FROM products p
             LEFT JOIN users u ON p.artisan_id = u.id
             LEFT JOIN reviews r ON p.id = r.product_id AND r.is_visible = 1
             WHERE p.is_visible = 1 AND p.quantity > 0
             GROUP BY p.id
             HAVING avg_rating > 0 OR reviews_count > 0 OR p.views_count > 0
             ORDER BY avg_rating DESC, reviews_count DESC, p.views_count DESC
             LIMIT ?",
            [$limit]
        );
    }
    
    /**
     * Get products by artisan
     */
    public static function getByArtisan(int $artisanId, int $limit = null, bool $includeHidden = false): array
    {
        $where = 'p.artisan_id = ?';
        
        if (!$includeHidden) {
            $where .= ' AND p.is_visible = 1 AND p.quantity > 0';
        }
        
        $sql = "SELECT p.*, 
                    c.name as category_name,
                    COALESCE(AVG(r.rating), 0) as avg_rating,
                    COUNT(r.id) as reviews_count,
                    (SELECT file_path FROM product_images pi 
                     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as main_image
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN reviews r ON p.id = r.product_id AND r.is_visible = 1
                WHERE {$where}
                GROUP BY p.id
                ORDER BY p.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT {$limit}";
        }
        
        return Database::fetchAll($sql, [$artisanId]);
    }
    
    /**
     * Create product with slug
     */
    public static function createProduct(array $data): int
    {
        if (empty($data['slug'])) {
            $data['slug'] = slugify($data['name']);
            
            // Ensure unique slug
            $originalSlug = $data['slug'];
            $counter = 1;
            while (self::exists('slug', $data['slug'])) {
                $data['slug'] = $originalSlug . '-' . $counter;
                $counter++;
            }
        }
        
        return self::create($data);
    }
    
    /**
     * Add product image
     */
    public static function addImage(int $productId, string $filePath, bool $isMain = false, int $sortOrder = 0): int
    {
        // If setting as main, unset other main images
        if ($isMain) {
            Database::query(
                'UPDATE product_images SET is_main = 0 WHERE product_id = ?',
                [$productId]
            );
        }
        
        Database::query(
            'INSERT INTO product_images (product_id, file_path, is_main, sort_order) VALUES (?, ?, ?, ?)',
            [$productId, $filePath, $isMain ? 1 : 0, $sortOrder]
        );
        
        return (int)Database::lastInsertId();
    }
    
    /**
     * Delete product image
     */
    public static function deleteImage(int $imageId): bool
    {
        $stmt = Database::query(
            'DELETE FROM product_images WHERE id = ?',
            [$imageId]
        );
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Get related products
     */
    public static function getRelated(int $productId, int $categoryId, int $limit = 4): array
    {
        return Database::fetchAll(
            "SELECT p.*, 
                    u.workshop_name as artisan_name,
                    u.full_name as artisan_full_name,
                    COALESCE(AVG(r.rating), 0) as avg_rating,
                    (SELECT file_path FROM product_images pi 
                     WHERE pi.product_id = p.id AND pi.is_main = 1 LIMIT 1) as main_image
             FROM products p
             LEFT JOIN users u ON p.artisan_id = u.id
             LEFT JOIN reviews r ON p.id = r.product_id AND r.is_visible = 1
             WHERE p.id != ? AND p.category_id = ? AND p.is_visible = 1 AND p.quantity > 0
             GROUP BY p.id
             ORDER BY RAND()
             LIMIT ?",
            [$productId, $categoryId, $limit]
        );
    }
    
    /**
     * Check stock availability
     */
    public static function checkStock(int $productId, int $requestedQty): bool
    {
        $product = self::find($productId);
        return $product && $product['quantity'] >= $requestedQty;
    }
    
    /**
     * Decrease stock after order
     */
    public static function decreaseStock(int $productId, int $qty): bool
    {
        $stmt = Database::query(
            'UPDATE products SET quantity = quantity - ? WHERE id = ? AND quantity >= ?',
            [$qty, $productId, $qty]
        );
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Restore stock (order cancelled)
     */
    public static function restoreStock(int $productId, int $qty): void
    {
        Database::query(
            'UPDATE products SET quantity = quantity + ? WHERE id = ?',
            [$qty, $productId]
        );
    }
}
