<?php

namespace App\Core;

use finfo;

/**
 * Secure File Uploader
 */
class FileUploader
{
    private array $allowedTypes;
    private array $allowedExtensions;
    private int $maxSize;
    private string $uploadDir;
    
    public function __construct()
    {
        $config = require __DIR__ . '/../../config/app.php';
        
        $this->allowedTypes = $config['upload']['allowed'];
        $this->allowedExtensions = $config['upload']['extensions'];
        $this->maxSize = $config['upload']['max_size'];
        $this->uploadDir = __DIR__ . '/../../public/assets/uploads/';
    }
    
    /**
     * Upload a file
     */
    public function upload(array $file, string $subdir = 'products'): ?string
    {
        // 1. Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        // 2. Check file size
        if ($file['size'] > $this->maxSize) {
            return null;
        }
        
        // 3. Verify MIME type using finfo (not trusting $_FILES['type'])
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        
        if (!in_array($mimeType, $this->allowedTypes, true)) {
            return null;
        }
        
        // 4. Verify extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($extension, $this->allowedExtensions, true)) {
            return null;
        }
        
        // 5. Generate unique filename
        $newFilename = bin2hex(random_bytes(16)) . '.' . $extension;
        
        // 6. Ensure target directory exists
        $targetDir = $this->uploadDir . $subdir . '/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        
        $targetPath = $targetDir . $newFilename;
        
        // 7. Move uploaded file
        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return null;
        }
        
        // Return relative path for database storage
        return $subdir . '/' . $newFilename;
    }
    
    /**
     * Upload multiple files
     */
    public function uploadMultiple(array $files, string $subdir = 'products'): array
    {
        $uploaded = [];
        
        // Reorganize files array if needed
        if (isset($files['name']) && is_array($files['name'])) {
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_OK) {
                    $file = [
                        'name'     => $files['name'][$i],
                        'type'     => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error'    => $files['error'][$i],
                        'size'     => $files['size'][$i],
                    ];
                    
                    $path = $this->upload($file, $subdir);
                    if ($path) {
                        $uploaded[] = $path;
                    }
                }
            }
        }
        
        return $uploaded;
    }
    
    /**
     * Delete a file
     */
    public function delete(string $path): bool
    {
        $fullPath = $this->uploadDir . $path;
        
        if (file_exists($fullPath) && is_file($fullPath)) {
            return unlink($fullPath);
        }
        
        return false;
    }
    
    /**
     * Get full path for a file
     */
    public function getFullPath(string $relativePath): string
    {
        return $this->uploadDir . $relativePath;
    }
    
    /**
     * Check if file exists
     */
    public function exists(string $path): bool
    {
        return file_exists($this->uploadDir . $path);
    }
}
