<?php

namespace App\Core;

/**
 * Base Model
 */
abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';
    
    /**
     * Find by ID
     */
    public static function find(int $id): ?array
    {
        return Database::fetch(
            'SELECT * FROM ' . static::$table . ' WHERE ' . static::$primaryKey . ' = ?',
            [$id]
        );
    }
    
    /**
     * Find by column value
     */
    public static function findBy(string $column, mixed $value): ?array
    {
        return Database::fetch(
            'SELECT * FROM ' . static::$table . ' WHERE ' . $column . ' = ?',
            [$value]
        );
    }
    
    /**
     * Get all records
     */
    public static function all(string $orderBy = null): array
    {
        $sql = 'SELECT * FROM ' . static::$table;
        
        if ($orderBy) {
            $sql .= ' ORDER BY ' . $orderBy;
        }
        
        return Database::fetchAll($sql);
    }
    
    /**
     * Create new record
     */
    public static function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        Database::query(
            'INSERT INTO ' . static::$table . " ({$columns}) VALUES ({$placeholders})",
            array_values($data)
        );
        
        return (int)Database::lastInsertId();
    }
    
    /**
     * Update record
     */
    public static function update(int $id, array $data): bool
    {
        $set = implode(' = ?, ', array_keys($data)) . ' = ?';
        
        $stmt = Database::query(
            'UPDATE ' . static::$table . " SET {$set} WHERE " . static::$primaryKey . ' = ?',
            [...array_values($data), $id]
        );
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Delete record
     */
    public static function delete(int $id): bool
    {
        $stmt = Database::query(
            'DELETE FROM ' . static::$table . ' WHERE ' . static::$primaryKey . ' = ?',
            [$id]
        );
        
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Count records
     */
    public static function count(string $where = '', array $params = []): int
    {
        $sql = 'SELECT COUNT(*) as count FROM ' . static::$table;
        
        if ($where) {
            $sql .= ' WHERE ' . $where;
        }
        
        $result = Database::fetch($sql, $params);
        return (int)($result['count'] ?? 0);
    }
    
    /**
     * Check if record exists
     */
    public static function exists(string $column, mixed $value, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) as count FROM ' . static::$table . ' WHERE ' . $column . ' = ?';
        $params = [$value];
        
        if ($exceptId !== null) {
            $sql .= ' AND ' . static::$primaryKey . ' != ?';
            $params[] = $exceptId;
        }
        
        $result = Database::fetch($sql, $params);
        return (int)($result['count'] ?? 0) > 0;
    }
    
    /**
     * Paginate results
     */
    public static function paginate(int $page, int $perPage, string $where = '', array $params = [], string $orderBy = ''): array
    {
        $offset = ($page - 1) * $perPage;
        
        // Count total
        $countSql = 'SELECT COUNT(*) as total FROM ' . static::$table;
        if ($where) {
            $countSql .= ' WHERE ' . $where;
        }
        $countResult = Database::fetch($countSql, $params);
        $total = (int)($countResult['total'] ?? 0);
        
        // Get items
        $sql = 'SELECT * FROM ' . static::$table;
        if ($where) {
            $sql .= ' WHERE ' . $where;
        }
        if ($orderBy) {
            $sql .= ' ORDER BY ' . $orderBy;
        }
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";
        
        $items = Database::fetchAll($sql, $params);
        
        return [
            'items'       => $items,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => (int)ceil($total / $perPage),
        ];
    }
}
