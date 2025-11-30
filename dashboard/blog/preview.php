<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/models/CategoryModel.php';
require_once __DIR__ . '/models/TagModel.php';

if (empty($_SESSION['preview_data'])) {
    header('Location: create.php');
    exit;
}

$preview = $_SESSION['preview_data'];
$title = htmlspecialchars($preview['title'] ?? '');
$description = htmlspecialchars($preview['description'] ?? '');
$content = $preview['content'] ?? '';
$categoryId = $preview['category_id'] ?? null;
$tagIds = $preview['tags'] ?? [];
$postId = $preview['post_id'] ?? null;

$categoryName = '';
$tagNames = [];

if ($categoryId) {
    $categoryModel = new CategoryModel($pdo);
    $category = $categoryModel->getById($categoryId);
    $categoryName = $category['name'] ?? '';
}

if (!empty($tagIds)) {
    $tagModel = new TagModel($pdo);
    foreach ($tagIds as $tagId) {
        $tag = $tagModel->getById($tagId);
        if ($tag) {
            $tagNames[] = $tag['name'];
        }
    }
}

$backUrl = $postId ? "edit.php?id=" . $postId : "create.php";
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview - <?php echo $title; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-body text-text">
    <div class="min-h-screen flex">
        <aside class="w-72 bg-secondary border-r border-border hidden lg:flex flex-col">
            <div class="px-6 py-4 border-b border-border flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white font-bold">B</div>
                    <div>
                        <p class="text-sm font-semibold tracking-wide">Blog Manager</p>
                        <p class="text-xs text-soft">Preview</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 py-6 space-y-1 text-sm">
                <p class="px-6 text-[11px] text-soft uppercase tracking-wide mb-2">Navegación</p>
                <a href="index.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                    <i class="fa-solid fa-table-list w-5"></i>
                    <span>Artículos</span>
                </a>
                <a href="create.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                    <i class="fa-solid fa-pen-nib w-5"></i>
                    <span>Crear</span>
                </a>
            </nav>
        </aside>

        <main class="flex-1 flex flex-col">
            <header class="h-16 border-b border-border bg-secondary/80 backdrop-blur flex items-center justify-between px-4 lg:px-8">
                <div class="flex items-center space-x-3">
                    <h1 class="text-lg font-semibold tracking-tight">Vista Previa</h1>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="<?php echo $backUrl; ?>" class="hidden sm:inline-flex items-center px-3 py-2 text-xs border border-border rounded-lg hover:bg-body/60">
                        <i class="fa-solid fa-arrow-left mr-2"></i> Volver
                    </a>
                </div>
            </header>

            <section class="flex-1 overflow-y-auto">
                <div class="max-w-4xl mx-auto px-4 lg:px-8 py-8">
                    <article class="bg-white rounded-lg shadow-sm border border-border overflow-hidden">
                        <div class="p-8">
                            <div class="mb-6">
                                <div class="flex items-center space-x-3 text-sm text-soft mb-4">
                                    <?php if ($categoryName): ?>
                                        <span class="px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold">
                                            <?php echo htmlspecialchars($categoryName); ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="text-xs">VISTA PREVIA</span>
                                </div>
                                <h1 class="text-4xl font-bold mb-4 text-text"><?php echo $title; ?></h1>
                                <p class="text-lg text-soft mb-6"><?php echo $description; ?></p>
                            </div>

                            <div class="prose prose-sm max-w-none mb-8 text-text">
                                <?php echo $content; ?>
                            </div>

                            <?php if (!empty($tagNames)): ?>
                                <div class="flex flex-wrap gap-2 pt-6 border-t border-border">
                                    <?php foreach ($tagNames as $tagName): ?>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-gray-100 text-gray-700 text-sm">
                                            <i class="fa-solid fa-tag mr-2"></i>
                                            <?php echo htmlspecialchars($tagName); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </article>

                    <div class="flex gap-3 mt-8">
                        <a href="<?php echo $backUrl; ?>" class="flex-1 inline-flex items-center justify-center px-4 py-3 rounded-lg border border-border text-sm text-soft hover:bg-body/60">
                            <i class="fa-solid fa-arrow-left mr-2"></i> Volver a Editar
                        </a>
                        <button type="button" class="flex-1 inline-flex items-center justify-center px-4 py-3 rounded-lg bg-primary text-sm font-semibold text-white hover:bg-primary/90" onclick="document.getElementById('publish-form').submit()">
                            <i class="fa-solid fa-paper-plane mr-2"></i> Publicar Ahora
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <form id="publish-form" method="POST" action="<?php echo $postId ? 'update.php' : 'store.php'; ?>" style="display:none;">
        <input type="hidden" name="title" value="<?php echo htmlspecialchars($preview['title']); ?>">
        <input type="hidden" name="description" value="<?php echo htmlspecialchars($preview['description']); ?>">
        <input type="hidden" name="content" value="<?php echo htmlspecialchars($preview['content']); ?>">
        <input type="hidden" name="category_id" value="<?php echo $preview['category_id'] ?? ''; ?>">
        <?php foreach ($tagIds as $tagId): ?>
            <input type="hidden" name="tags[]" value="<?php echo (int)$tagId; ?>">
        <?php endforeach; ?>
        <?php if ($postId): ?>
            <input type="hidden" name="id" value="<?php echo (int)$postId; ?>">
        <?php endif; ?>
        <input type="hidden" name="submit" value="publish">
    </form>

    <?php unset($_SESSION['preview_data']); ?>
</body>
</html>
