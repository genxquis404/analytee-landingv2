<?php

class PostModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll($limit = 10, $offset = 0, $search = '', $categoryId = null, $status = null) {
        $query = "SELECT p.*, c.name AS category_name 
                  FROM posts p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $query .= " AND (p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if ($categoryId !== null && $categoryId > 0) {
            $query .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }

        if ($status !== null && in_array($status, ['draft', 'published'])) {
            $query .= " AND p.status = ?";
            $params[] = $status;
        }

        $query .= " ORDER BY p.created_at DESC LIMIT ? OFFSET ?";
        $params[] = (int)$limit;
        $params[] = (int)$offset;

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            LoggerManager::error('Error fetching posts', ['error' => $e->getMessage()]);
            return [];
        }
    }

    public function getById($id) {
        $query = "SELECT p.*, c.name AS category_name 
                  FROM posts p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.id = ?";

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            LoggerManager::error('Error fetching post', ['id' => $id, 'error' => $e->getMessage()]);
            return null;
        }
    }

    public function create($data) {
        $query = "INSERT INTO posts (title, slug, excerpt, content, image, status, category_id) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";

        try {
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([
                $data['title'],
                $data['slug'],
                $data['excerpt'] ?? '',
                $data['content'] ?? '',
                $data['image'] ?? null,
                $data['status'] ?? 'draft',
                $data['category_id'] ?? null
            ]);

            if ($result) {
                $postId = $this->pdo->lastInsertId();
                LoggerManager::info('Post created', ['id' => $postId, 'title' => $data['title']]);
                return $postId;
            }
            return null;
        } catch (PDOException $e) {
            LoggerManager::error('Error creating post', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function update($id, $data) {
        $query = "UPDATE posts SET 
                  title = ?, slug = ?, excerpt = ?, content = ?, image = ?, status = ?, category_id = ?, updated_at = NOW() 
                  WHERE id = ?";

        try {
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([
                $data['title'],
                $data['slug'],
                $data['excerpt'] ?? '',
                $data['content'] ?? '',
                $data['image'] ?? null,
                $data['status'] ?? 'draft',
                $data['category_id'] ?? null,
                $id
            ]);

            if ($result) {
                LoggerManager::info('Post updated', ['id' => $id, 'title' => $data['title']]);
            }
            return $result;
        } catch (PDOException $e) {
            LoggerManager::error('Error updating post', ['id' => $id, 'error' => $e->getMessage()]);
            return false;
        }
    }

    public function delete($id) {
        $post = $this->getById($id);
        if (!$post) return false;

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("DELETE FROM posts_tags WHERE post_id = ?");
            $stmt->execute([$id]);

            $stmt = $this->pdo->prepare("DELETE FROM posts WHERE id = ?");
            $result = $stmt->execute([$id]);

            if ($result && !empty($post['image'])) {
                $imagePath = __DIR__ . '/../uploads/' . basename($post['image']);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            $this->pdo->commit();
            LoggerManager::info('Post deleted', ['id' => $id]);
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            LoggerManager::error('Error deleting post', ['id' => $id, 'error' => $e->getMessage()]);
            return false;
        }
    }

    public function getTags($postId) {
        $query = "SELECT t.id, t.name, t.slug 
                  FROM tags t 
                  JOIN posts_tags pt ON t.id = pt.tag_id 
                  WHERE pt.post_id = ? 
                  ORDER BY t.name ASC";

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$postId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            LoggerManager::error('Error fetching post tags', ['post_id' => $postId, 'error' => $e->getMessage()]);
            return [];
        }
    }

    public function attachTags($postId, $tagIds) {
        if (!is_array($tagIds) || empty($tagIds)) {
            return true;
        }

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("DELETE FROM posts_tags WHERE post_id = ?");
            $stmt->execute([$postId]);

            $query = "INSERT INTO posts_tags (post_id, tag_id) VALUES (?, ?)";
            $stmt = $this->pdo->prepare($query);

            foreach ($tagIds as $tagId) {
                $stmt->execute([$postId, (int)$tagId]);
            }

            $this->pdo->commit();
            LoggerManager::info('Tags attached to post', ['post_id' => $postId, 'tag_count' => count($tagIds)]);
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            LoggerManager::error('Error attaching tags', ['post_id' => $postId, 'error' => $e->getMessage()]);
            return false;
        }
    }

    public function count($search = '', $categoryId = null, $status = null) {
        $query = "SELECT COUNT(*) as total FROM posts WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $query .= " AND (title LIKE ? OR excerpt LIKE ? OR content LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        if ($categoryId !== null && $categoryId > 0) {
            $query .= " AND category_id = ?";
            $params[] = $categoryId;
        }

        if ($status !== null && in_array($status, ['draft', 'published'])) {
            $query .= " AND status = ?";
            $params[] = $status;
        }

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)($result['total'] ?? 0);
        } catch (PDOException $e) {
            LoggerManager::error('Error counting posts', ['error' => $e->getMessage()]);
            return 0;
        }
    }

    public function slugExists($slug, $excludeId = null) {
        $query = "SELECT id FROM posts WHERE slug = ?";
        $params = [$slug];

        if ($excludeId !== null) {
            $query .= " AND id != ?";
            $params[] = $excludeId;
        }

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            LoggerManager::error('Error checking slug', ['slug' => $slug, 'error' => $e->getMessage()]);
            return false;
        }
    }
}
?>
