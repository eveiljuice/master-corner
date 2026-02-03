<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;
use App\Core\Cache;

class Category extends Model
{
    protected static string $table = 'categories';
    private static string $cacheKey = 'categories_with_counts';
    
    /**
     * Find category by slug
     */
    public static function findBySlug(string $slug): ?array
    {
        return self::findBy('slug', $slug);
    }
    
    /**
     * Get all categories with product counts (cached)
     */
    public static function getAllWithCounts(): array
    {
        return Cache::remember(self::$cacheKey, function() {
            return Database::fetchAll(
                'SELECT c.*, 
                    (SELECT COUNT(*) FROM products p 
                     WHERE p.category_id = c.id AND p.is_visible = 1 AND p.quantity > 0) as products_count
                 FROM categories c
                 ORDER BY c.sort_order ASC, c.name ASC'
            );
        }, 300); // 5 minutes cache
    }
    
    /**
     * Clear category cache
     */
    public static function clearCache(): void
    {
        Cache::delete(self::$cacheKey);
    }
    
    /**
     * Get parent categories only
     */
    public static function getParentCategories(): array
    {
        return Database::fetchAll(
            'SELECT * FROM categories WHERE parent_id IS NULL ORDER BY sort_order ASC'
        );
    }
    
    /**
     * Get children of a category
     */
    public static function getChildren(int $parentId): array
    {
        return Database::fetchAll(
            'SELECT * FROM categories WHERE parent_id = ? ORDER BY sort_order ASC',
            [$parentId]
        );
    }
    
    /**
     * Check if category can be deleted (has no products)
     */
    public static function canDelete(int $id): bool
    {
        $result = Database::fetch(
            'SELECT COUNT(*) as count FROM products WHERE category_id = ?',
            [$id]
        );
        
        return (int)$result['count'] === 0;
    }
    
    /**
     * Create category with auto-generated slug
     */
    public static function createCategory(array $data): int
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
        
        $id = self::create($data);
        self::clearCache();
        return $id;
    }
    
    /**
     * Override update to clear cache
     */
    public static function update(int $id, array $data): bool
    {
        $result = parent::update($id, $data);
        self::clearCache();
        return $result;
    }
    
    /**
     * Override delete to clear cache
     */
    public static function delete(int $id): bool
    {
        $result = parent::delete($id);
        self::clearCache();
        return $result;
    }
}
