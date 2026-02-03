<?php

namespace App\Core;

/**
 * Simple File Cache
 */
class Cache
{
    private static ?string $cacheDir = null;
    private static int $defaultTtl = 600;
    private static bool $enabled = true;
    
    /**
     * Initialize cache
     */
    private static function init(): void
    {
        if (self::$cacheDir === null) {
            $config = require __DIR__ . '/../../config/app.php';
            
            self::$cacheDir = $config['cache']['path'] ?? __DIR__ . '/../../cache/';
            self::$defaultTtl = $config['cache']['ttl'] ?? 600;
            self::$enabled = $config['cache']['enabled'] ?? true;
            
            // Ensure cache directory exists
            if (!is_dir(self::$cacheDir)) {
                mkdir(self::$cacheDir, 0755, true);
            }
        }
    }
    
    /**
     * Get cached value
     */
    public static function get(string $key): mixed
    {
        self::init();
        
        if (!self::$enabled) {
            return null;
        }
        
        $file = self::getFilePath($key);
        
        if (!file_exists($file)) {
            return null;
        }
        
        $content = file_get_contents($file);
        $data = unserialize($content);
        
        if ($data === false || !isset($data['expires_at']) || !isset($data['value'])) {
            self::delete($key);
            return null;
        }
        
        if ($data['expires_at'] < time()) {
            self::delete($key);
            return null;
        }
        
        return $data['value'];
    }
    
    /**
     * Set cache value
     */
    public static function set(string $key, mixed $value, ?int $ttl = null): void
    {
        self::init();
        
        if (!self::$enabled) {
            return;
        }
        
        $file = self::getFilePath($key);
        $data = [
            'value'      => $value,
            'expires_at' => time() + ($ttl ?? self::$defaultTtl),
        ];
        
        file_put_contents($file, serialize($data), LOCK_EX);
    }
    
    /**
     * Check if key exists and not expired
     */
    public static function has(string $key): bool
    {
        return self::get($key) !== null;
    }
    
    /**
     * Delete cached value
     */
    public static function delete(string $key): void
    {
        self::init();
        
        $file = self::getFilePath($key);
        
        if (file_exists($file)) {
            unlink($file);
        }
    }
    
    /**
     * Delete all cache files matching pattern
     */
    public static function deletePattern(string $pattern): void
    {
        self::init();
        
        $files = glob(self::$cacheDir . $pattern . '.cache');
        
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
    
    /**
     * Clear all cache
     */
    public static function clear(): void
    {
        self::init();
        
        $files = glob(self::$cacheDir . '*.cache');
        
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }
    }
    
    /**
     * Get or set cache value (remember pattern)
     */
    public static function remember(string $key, callable $callback, ?int $ttl = null): mixed
    {
        $value = self::get($key);
        
        if ($value !== null) {
            return $value;
        }
        
        $value = $callback();
        self::set($key, $value, $ttl);
        
        return $value;
    }
    
    /**
     * Get cache file path
     */
    private static function getFilePath(string $key): string
    {
        return self::$cacheDir . md5($key) . '.cache';
    }
}
