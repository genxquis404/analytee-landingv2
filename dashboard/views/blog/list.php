<?php
require_once __DIR__ . '/../../blog/models/PostModel.php';
require_once __DIR__ . '/../../blog/models/CategoryModel.php';

$postModel = new PostModel($pdo);
$categoryModel = new CategoryModel($pdo);

$search = $_GET['search'] ?? '';
$categoryId = (int)($_GET['category'] ?? 0);
$page = (int)($_GET['page'] ?? 1);
$limit = 20;

$offset = ($page - 1) * $limit;
$posts = $postModel->getAll($limit, $offset, $search, $categoryId ?: null);
$total = $postModel->count($search, $categoryId ?: null);
$totalPages = ceil($total / $limit);
$categories = $categoryModel->getAll();
?>

<div class="p-6 space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <h1 class="text-2xl font-bold text-text-dark">Blog Posts</h1>
        <a href="/dashboard/index.php?view=blog.create" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">
            <i class="fa-solid fa-plus mr-2"></i> New Post
        </a>
    </div>

    <div class="bg-light rounded-lg shadow p-4">
        <div class="flex flex-col sm:flex-row gap-4">
            <input type="text" id="search" placeholder="Search posts..." class="flex-1 px-3 py-2 border border-border-light rounded-lg" value="<?= htmlspecialchars($search) ?>">
            <select id="category" class="px-3 py-2 border border-border-light rounded-lg">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= $categoryId == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button onclick="applyFilters()" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Filter</button>
        </div>
    </div>

    <div class="bg-light rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-light-gray border-b border-border-light">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-text-dark">Title</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-text-dark">Category</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-text-dark">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-text-dark">Date</th>
                    <th class="px-6 py-4 text-right text-sm font-semibold text-text-dark">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light">
                <?php if (empty($posts)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-text-light">No posts found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($posts as $post): ?>
                        <tr class="hover:bg-light-gray">
                            <td class="px-6 py-4">
                                <a href="/dashboard/index.php?view=blog.edit&id=<?= $post['id'] ?>" class="text-primary hover:underline">
                                    <?= htmlspecialchars($post['title']) ?>
                                </a>
                            </td>
                            <td class="px-6 py-4 text-sm text-text-light"><?= htmlspecialchars($post['category_name'] ?? '—') ?></td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded text-xs font-medium <?= $post['status'] === 'published' ? 'bg-success/10 text-success' : 'bg-warning/10 text-warning' ?>">
                                    <?= ucfirst($post['status']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-text-light"><?= date('d/m/Y', strtotime($post['created_at'])) ?></td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="/dashboard/index.php?view=blog.edit&id=<?= $post['id'] ?>" class="text-primary hover:text-primary/80">
                                    <i class="fa-solid fa-edit"></i>
                                </a>
                                <button onclick="deletePost(<?= $post['id'] ?>)" class="text-danger hover:text-danger/80">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="flex justify-between items-center">
        <div class="text-sm text-text-light">
            Showing <?= (($page - 1) * $limit) + 1 ?> to <?= min($page * $limit, $total) ?> of <?= $total ?> posts
        </div>
        <div class="flex gap-2">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $categoryId ? '&category=' . $categoryId : '' ?>" class="px-3 py-2 border border-border-light rounded hover:bg-light-gray">Previous</a>
            <?php endif; ?>
            <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="px-3 py-2 bg-primary text-white rounded"><?= $i ?></span>
                <?php else: ?>
                    <a href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $categoryId ? '&category=' . $categoryId : '' ?>" class="px-3 py-2 border border-border-light rounded hover:bg-light-gray"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $categoryId ? '&category=' . $categoryId : '' ?>" class="px-3 py-2 border border-border-light rounded hover:bg-light-gray">Next</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function applyFilters() {
    const search = document.getElementById('search').value;
    const category = document.getElementById('category').value;
    let url = '/dashboard/index.php?view=blog.list';
    if (search) url += '&search=' + encodeURIComponent(search);
    if (category) url += '&category=' + category;
    window.location.href = url;
}

function deletePost(id) {
    if (confirm('Delete this post?')) {
        fetch('/dashboard/blog/ajax-handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=delete_post&id=' + id
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                alert('Post deleted');
                location.reload();
            } else {
                alert('Error: ' + (d.error || 'Unknown error'));
            }
        });
    }
}

document.getElementById('search').addEventListener('keypress', (e) => {
    if (e.key === 'Enter') applyFilters();
});
</script>
