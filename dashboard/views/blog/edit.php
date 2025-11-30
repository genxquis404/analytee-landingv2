<?php
require_once __DIR__ . '/../../blog/models/PostModel.php';
require_once __DIR__ . '/../../blog/models/CategoryModel.php';
require_once __DIR__ . '/../../blog/models/TagModel.php';

$postId = (int)($_GET['id'] ?? 0);
if ($postId <= 0) {
    echo "<div class='p-6'><p class='text-danger'>Invalid post ID</p></div>";
    exit;
}

$postModel = new PostModel($pdo);
$categoryModel = new CategoryModel($pdo);
$tagModel = new TagModel($pdo);

$post = $postModel->getById($postId);
if (!$post) {
    echo "<div class='p-6'><p class='text-danger'>Post not found</p></div>";
    exit;
}

$categories = $categoryModel->getAll();
$allTags = $tagModel->getAll();
$postTags = $postModel->getTags($postId);
$postTagIds = array_map(fn($t) => $t['id'], $postTags);
?>

<div class="p-6 space-y-6 max-w-4xl">
    <div>
        <h1 class="text-2xl font-bold text-text-dark">Edit Post</h1>
        <p class="text-sm text-text-light mt-1"><?= htmlspecialchars($post['title']) ?></p>
    </div>

    <form method="POST" action="/dashboard/blog/update.php" enctype="multipart/form-data" class="bg-light rounded-lg shadow p-6 space-y-6">
        <input type="hidden" name="id" value="<?= $post['id'] ?>">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-text-dark mb-2">Title *</label>
                <input type="text" name="title" required class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary" value="<?= htmlspecialchars($post['title']) ?>">
            </div>

            <div>
                <label class="block text-sm font-medium text-text-dark mb-2">Category</label>
                <select name="category_id" class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary">
                    <option value="">No category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $post['category_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Featured Image</label>
            <input type="file" name="featured_image" accept="image/*" class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary">
            <p class="text-xs text-text-light mt-1">Max 5MB, min 200x200px. Leave empty to keep current image</p>
            <?php if ($post['image']): ?>
                <p class="text-xs text-text-light mt-2">Current: <?= htmlspecialchars($post['image']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary" placeholder="Enter post excerpt/summary"><?= htmlspecialchars($post['excerpt'] ?? '') ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Content *</label>
            <textarea name="content" required rows="8" class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary font-mono text-sm" placeholder="Enter post content (HTML supported)"><?= htmlspecialchars($post['content'] ?? '') ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Tags</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                <?php foreach ($allTags as $tag): ?>
                    <label class="flex items-center">
                        <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" <?= in_array($tag['id'], $postTagIds) ? 'checked' : '' ?> class="rounded">
                        <span class="ml-2 text-sm text-text-medium"><?= htmlspecialchars($tag['name']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="flex gap-3 justify-end">
            <a href="/dashboard/index.php?view=blog.list" class="px-4 py-2 border border-border-light rounded-lg hover:bg-light-gray">Cancel</a>
            <button type="submit" name="submit" value="save_draft" class="px-4 py-2 bg-warning text-white rounded-lg hover:bg-warning/90">Save as Draft</button>
            <button type="submit" name="submit" value="publish" class="px-4 py-2 bg-success text-white rounded-lg hover:bg-success/90">Publish</button>
        </div>
    </form>
</div>
