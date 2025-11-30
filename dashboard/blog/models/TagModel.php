<?php

class TagModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $query = "SELECT id, name, slug FROM tags ORDER BY name ASC";

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            LoggerManager::error('Error fetching tags', ['error' => $e->getMessage()]);
            return [];
        }
    }

    public function getById($id) {
        $query = "SELECT id, name, slug FROM tags WHERE id = ?";

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            LoggerManager::error('Error fetching tag', ['id' => $id, 'error' => $e->getMessage()]);
            return null;
        }
    }

    public function create($name, $slug = null) {
        if (empty($name)) {
            return null;
        }

        if ($slug === null) {
            $slug = $this->generateSlug($name);
        }

        $slug = $this->ensureUniqueSlug($slug);

        $query = "INSERT INTO tags (name, slug) VALUES (?, ?)";

        try {
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([$name, $slug]);

            if ($result) {
                $tagId = $this->pdo->lastInsertId();
                LoggerManager::info('Tag created', ['id' => $tagId, 'name' => $name]);
                return $tagId;
            }
            return null;
        } catch (PDOException $e) {
            LoggerManager::error('Error creating tag', ['error' => $e->getMessage()]);
            return null;
        }
    }

    public function update($id, $name, $slug = null) {
        if (empty($name)) {
            return false;
        }

        if ($slug === null) {
            $slug = $this->generateSlug($name);
        }

        $slug = $this->ensureUniqueSlug($slug, $id);

        $query = "UPDATE tags SET name = ?, slug = ? WHERE id = ?";

        try {
            $stmt = $this->pdo->prepare($query);
            $result = $stmt->execute([$name, $slug, $id]);

            if ($result) {
                LoggerManager::info('Tag updated', ['id' => $id, 'name' => $name]);
            }
            return $result;
        } catch (PDOException $e) {
            LoggerManager::error('Error updating tag', ['id' => $id, 'error' => $e->getMessage()]);
            return false;
        }
    }

    public function delete($id) {
        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare("DELETE FROM posts_tags WHERE tag_id = ?");
            $stmt->execute([$id]);

            $stmt = $this->pdo->prepare("DELETE FROM tags WHERE id = ?");
            $result = $stmt->execute([$id]);

            $this->pdo->commit();
            LoggerManager::info('Tag deleted', ['id' => $id]);
            return $result;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            LoggerManager::error('Error deleting tag', ['id' => $id, 'error' => $e->getMessage()]);
            return false;
        }
    }

    private function generateSlug($name) {
        $slug = strtolower($name);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        return trim($slug, '-');
    }

    private function ensureUniqueSlug($slug, $excludeId = null) {
        $originalSlug = $slug;
        $counter = 1;

        while (true) {
            $query = "SELECT id FROM tags WHERE slug = ?";
            $params = [$slug];

            if ($excludeId !== null) {
                $query .= " AND id != ?";
                $params[] = $excludeId;
            }

            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);

            if ($stmt->rowCount() === 0) {
                break;
            }

            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function slugExists($slug, $excludeId = null) {
        $query = "SELECT id FROM tags WHERE slug = ?";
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
