<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class ProductImage extends Model
{
    protected static string $table = 'product_images';
    
    /**
     * Get images for product
     */
    public static function getByProduct(int $productId): array
    {
        return Database::fetchAll(
            "SELECT * FROM product_images WHERE product_id = ? ORDER BY is_main DESC, sort_order ASC",
            [$productId]
        );
    }
    
    /**
     * Get main image for product
     */
    public static function getMainImage(int $productId): ?array
    {
        return Database::fetch(
            "SELECT * FROM product_images WHERE product_id = ? AND is_main = 1 LIMIT 1",
            [$productId]
        );
    }
    
    /**
     * Add image to product
     */
    public static function addToProduct(int $productId, string $filePath, bool $isMain = false): int
    {
        // If this is main, unset other main images
        if ($isMain) {
            Database::query(
                "UPDATE product_images SET is_main = 0 WHERE product_id = ?",
                [$productId]
            );
        }
        
        // Get max sort order
        $result = Database::fetch(
            "SELECT COALESCE(MAX(sort_order), 0) + 1 as next_order FROM product_images WHERE product_id = ?",
            [$productId]
        );
        $sortOrder = (int)$result['next_order'];
        
        return self::create([
            'product_id' => $productId,
            'file_path'  => $filePath,
            'is_main'    => $isMain ? 1 : 0,
            'sort_order' => $sortOrder,
        ]);
    }
    
    /**
     * Set image as main
     */
    public static function setAsMain(int $imageId): bool
    {
        $image = self::find($imageId);
        if (!$image) {
            return false;
        }
        
        // Unset other main images
        Database::query(
            "UPDATE product_images SET is_main = 0 WHERE product_id = ?",
            [$image['product_id']]
        );
        
        // Set this one as main
        return self::update($imageId, ['is_main' => 1]);
    }
    
    /**
     * Delete all images for product
     */
    public static function deleteByProduct(int $productId): bool
    {
        $stmt = Database::query(
            "DELETE FROM product_images WHERE product_id = ?",
            [$productId]
        );
        
        return $stmt->rowCount() > 0;
    }
}
