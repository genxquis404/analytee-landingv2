<?php
require_once __DIR__ . '/../../blog/models/TagModel.php';

$tagModel = new TagModel($pdo);
$tags = $tagModel->getAll();
?>

<div class="p-6 space-y-6 max-w-2xl">
    <div>
        <h1 class="text-2xl font-bold text-text-dark">Manage Tags</h1>
        <p class="text-sm text-text-light mt-1">Create, edit, or delete blog tags</p>
    </div>

    <div class="bg-light rounded-lg shadow p-6">
        <div class="space-y-4">
            <div class="flex gap-2">
                <input type="text" id="tagName" placeholder="Tag name" class="flex-1 px-4 py-2 border border-border-light rounded-lg focus:outline-none focus:border-primary">
                <button onclick="createTag()" class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">Add Tag</button>
            </div>

            <div id="tagsList" class="flex flex-wrap gap-2">
                <?php foreach ($tags as $tag): ?>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-primary/10 text-primary rounded-full text-sm">
                        <span><?= htmlspecialchars($tag['name']) ?></span>
                        <button onclick="deleteTag(<?= $tag['id'] ?>, '<?= htmlspecialchars($tag['name']) ?>')" class="hover:text-danger">
                            <i class="fa-solid fa-x text-xs"></i>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="bg-light rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-light-gray border-b border-border-light">
                <tr>
                    <th class="px-6 py-3 text-left font-semibold text-text-dark">Name</th>
                    <th class="px-6 py-3 text-left font-semibold text-text-dark">Slug</th>
                    <th class="px-6 py-3 text-right font-semibold text-text-dark">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-light">
                <?php foreach ($tags as $tag): ?>
                    <tr class="hover:bg-light-gray">
                        <td class="px-6 py-3"><?= htmlspecialchars($tag['name']) ?></td>
                        <td class="px-6 py-3 text-text-light"><?= htmlspecialchars($tag['slug']) ?></td>
                        <td class="px-6 py-3 text-right">
                            <button onclick="deleteTag(<?= $tag['id'] ?>, '<?= htmlspecialchars($tag['name']) ?>')" class="text-danger hover:text-danger/80">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function createTag() {
    const name = document.getElementById('tagName').value.trim();
    if (!name) {
        alert('Please enter a tag name');
        return;
    }

    fetch('/dashboard/blog/ajax-handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=create_tag&name=' + encodeURIComponent(name)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            document.getElementById('tagName').value = '';
            location.reload();
        } else {
            alert('Error: ' + (d.error || 'Unknown error'));
        }
    });
}

function deleteTag(id, name) {
    if (confirm('Delete tag "' + name + '"?')) {
        fetch('/dashboard/blog/ajax-handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=delete_tag&id=' + id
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
