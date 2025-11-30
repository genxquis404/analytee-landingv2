<?php
require_once __DIR__ . '/../../blog/models/CategoryModel.php';

$categoryModel = new CategoryModel($pdo);
$categories = $categoryModel->getAll();
?>

<div class="p-6 space-y-6 max-w-2xl">
    <div>
        <h1 class="text-2xl font-bold text-text-dark">Manage Categories</h1>
        <p class="text-sm text-text-light mt-1">Create, edit, or delete blog categories</p>
    </div>

    <div class="bg-light rounded-lg shadow p-6">
        <div class="space-y-4">
            <div class="flex gap-2">
                <input type="text" id="categoryName" placeholder="Category name" class="flex-1 px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary">
                <button onclick="createCategory()" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Category</button>
            </div>

            <div id="categoriesList" class="space-y-2">
                <?php foreach ($categories as $cat): ?>
                    <div class="flex items-center justify-between p-3 bg-light-gray rounded-lg">
                        <div>
                            <p class="font-medium text-text-dark"><?= htmlspecialchars($cat['name']) ?></p>
                            <p class="text-xs text-text-light">Slug: <?= htmlspecialchars($cat['slug']) ?></p>
                        </div>
                        <button onclick="deleteCategory(<?= $cat['id'] ?>, '<?= htmlspecialchars($cat['name']) ?>')" class="text-danger hover:text-danger/80">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
function createCategory() {
    const name = document.getElementById('categoryName').value.trim();
    if (!name) {
        alert('Please enter a category name');
        return;
    }

    fetch('/dashboard/blog/ajax-handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=create_category&name=' + encodeURIComponent(name)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            document.getElementById('categoryName').value = '';
            location.reload();
        } else {
            alert('Error: ' + (d.error || 'Unknown error'));
        }
    });
}

function deleteCategory(id, name) {
    if (confirm('Delete category "' + name + '"?')) {
        fetch('/dashboard/blog/ajax-handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=delete_category&id=' + id
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                location.reload();
            } else {
                alert('Error: ' + (d.error || 'Unknown error'));
            }
        });
    }
}
</script>
