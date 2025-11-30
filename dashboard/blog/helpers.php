<?php
class BlogHelpers {
    
    private static function removeDiacritics($string) {
        $replacements = [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
            'ä' => 'a', 'ë' => 'e', 'ï' => 'i', 'ö' => 'o', 'ü' => 'u',
            'ñ' => 'n', 'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O',
            'Ú' => 'U', 'Ä' => 'A', 'Ë' => 'E', 'Ï' => 'I', 'Ö' => 'O',
            'Ü' => 'U', 'Ñ' => 'N'
        ];
        return strtr($string, $replacements);
    }
    
    public static function generateSlug($title) {
        if (empty($title)) {
            return '';
        }
        
        $slug = strtolower($title);
        $slug = self::removeDiacritics($slug);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        $slug = trim($slug, '-');
        
        return $slug;
    }
    
    public static function ensureUniqueSlug($pdo, $baseSlug, $excludeId = null) {
        if (empty($baseSlug)) {
            return '';
        }
        
        $slug = $baseSlug;
        $counter = 1;
        
        while (true) {
            $query = "SELECT id FROM posts WHERE slug = ?";
            $params = [$slug];
            
            if ($excludeId !== null) {
                $query .= " AND id != ?";
                $params[] = $excludeId;
            }
            
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
            if ($stmt->rowCount() === 0) {
                break;
            }
            
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    public static function validatePostData(&$title, &$content, &$description = null) {
        $title = trim($title ?? '');
        $content = trim($content ?? '');
        if ($description !== null) {
            $description = trim($description);
        }
        
        if (empty($title) || empty($content)) {
            return false;
        }
        
        if (strlen($title) > 255) {
            return false;
        }
        
        if (strlen($content) < 10) {
            return false;
        }
        
        return true;
    }
    
    public static function validateUploadedFile($file) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        if (!is_array($file)) {
            return null;
        }
        
        $required = ['name', 'tmp_name', 'size', 'error'];
        foreach ($required as $key) {
            if (!isset($file[$key])) {
                return null;
            }
        }
        
        return $file;
    }
    
    public static function getImageUploadPath() {
        return __DIR__ . '/uploads';
    }
    
    public static function getPublicImagePath($filename) {
        if (empty($filename)) {
            return null;
        }
        return 'uploads/' . basename($filename);
    }
    
    public static function deleteFile($filePath) {
        if (empty($filePath) || !file_exists($filePath)) {
            return false;
        }
        
        if (@unlink($filePath)) {
            LoggerManager::info('File deleted', ['path' => $filePath]);
            return true;
        } else {
            LoggerManager::warning('Failed to delete file', ['path' => $filePath]);
            return false;
        }
    }
    
    public static function sanitizeContent($content) {
        if (empty($content)) {
            return '';
        }
        
        $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
        
        return htmlspecialchars_decode($content, ENT_QUOTES);
    }
    
    public static function prepareCategorySelect($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT id, name FROM categories ORDER BY name ASC");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (Exception $e) {
            LoggerManager::error('Error fetching categories', ['error' => $e->getMessage()]);
            return [];
        }
    }
    
    public static function getPostById($pdo, $postId) {
        if (!is_numeric($postId)) {
            return null;
        }
        
        try {
            $stmt = $pdo->prepare(
                "SELECT p.*, c.name as category_name 
                 FROM posts p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 WHERE p.id = ? LIMIT 1"
            );
            $stmt->execute([$postId]);
            return $stmt->fetch();
        } catch (Exception $e) {
            LoggerManager::error('Error fetching post', ['id' => $postId, 'error' => $e->getMessage()]);
            return null;
        }
    }
    
    public static function getPostTags($pdo, $postId) {
        if (!is_numeric($postId)) {
            return [];
        }
        
        try {
            $stmt = $pdo->prepare(
                "SELECT t.id, t.name, t.slug 
                 FROM tags t 
                 JOIN posts_tags pt ON t.id = pt.tag_id 
                 WHERE pt.post_id = ? 
                 ORDER BY t.name ASC"
            );
            $stmt->execute([$postId]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            LoggerManager::error('Error fetching post tags', ['post_id' => $postId, 'error' => $e->getMessage()]);
            return [];
        }
    }

    public static function handleImageUpload($fileInputName, $uploadDir) {
        if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        $file = $_FILES[$fileInputName];
        
        $maxFileSize = 5 * 1024 * 1024;
        if ($file['size'] > $maxFileSize) {
            LoggerManager::warning('Upload rejected: File too large', ['size' => $file['size']]);
            return null;
        }
        
        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $fileType = @mime_content_type($file['tmp_name']);
        
        if (!in_array($fileType, $allowedMimes)) {
            LoggerManager::warning('Upload rejected: Invalid MIME type', ['mime' => $fileType]);
            return null;
        }
        
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false || $imageInfo[0] < 200 || $imageInfo[1] < 200) {
            LoggerManager::warning('Upload rejected: Image too small', 
                ['width' => $imageInfo[0] ?? 'N/A', 'height' => $imageInfo[1] ?? 'N/A']);
            return null;
        }
        
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        
        if (!is_writable($uploadDir)) {
            LoggerManager::error('Upload directory not writable', ['dir' => $uploadDir]);
            return null;
        }
        
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newFileName = 'img_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $filePath = $uploadDir . '/' . $newFileName;
        
        if (!move_uploaded_file($file['tmp_name'], $filePath)) {
            LoggerManager::error('Failed to move uploaded file', ['dest' => $filePath]);
            return null;
        }
        
        @chmod($filePath, 0644);
        
        $publicPath = 'uploads/' . $newFileName;
        LoggerManager::info('Image uploaded successfully', ['path' => $publicPath, 'size' => $file['size']]);
        return $publicPath;
    }
}
?>
