<?php
require_once __DIR__ . '/../../blog/models/CategoryModel.php';
require_once __DIR__ . '/../../blog/models/TagModel.php';

$categoryModel = new CategoryModel($pdo);
$tagModel = new TagModel($pdo);

$categories = $categoryModel->getAll();
$tags = $tagModel->getAll();
?>

<div class="p-6 space-y-6 max-w-4xl">
    <div>
        <h1 class="text-2xl font-bold text-text-dark">Create New Post</h1>
        <p class="text-sm text-text-light mt-1">Fill in the details below to create a new blog post</p>
    </div>

    <form method="POST" action="/dashboard/blog/store.php" enctype="multipart/form-data" class="bg-light rounded-lg shadow p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-text-dark mb-2">Title *</label>
                <input type="text" name="title" required class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary" placeholder="Enter post title">
            </div>

            <div>
                <label class="block text-sm font-medium text-text-dark mb-2">Category</label>
                <select name="category_id" class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary">
                    <option value="">No category</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Featured Image</label>
            <input type="file" name="featured_image" accept="image/*" class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary">
            <p class="text-xs text-text-light mt-1">Max 5MB, min 200x200px</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary" placeholder="Enter post excerpt/summary"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Content *</label>
            <textarea name="content" required rows="8" class="w-full px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary font-mono text-sm" placeholder="Enter post content (HTML supported)"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-text-dark mb-2">Tags</label>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                <?php foreach ($tags as $tag): ?>
                    <label class="flex items-center">
                        <input type="checkbox" name="tags[]" value="<?= $tag['id'] ?>" class="rounded">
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
