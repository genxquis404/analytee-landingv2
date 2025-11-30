<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/models/PostModel.php';
require_once __DIR__ . '/models/CategoryModel.php';

LoggerManager::info('blog/index.php cargado', ['search' => $_GET['search'] ?? '', 'category' => $_GET['category'] ?? '']);

$posts = [];
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$limit = 20;

try {
    $postModel = new PostModel($pdo);
    $categoryModel = new CategoryModel($pdo);
    
    $offset = ($page - 1) * $limit;
    $posts = $postModel->getAll($limit, $offset, $search, $category_id ?: null);
    $total = $postModel->count($search, $category_id ?: null);
    $totalPages = ceil($total / $limit);
    
    LoggerManager::info('Posts listados', ['count' => count($posts), 'total' => $total]);
} catch (Exception $e) {
    LoggerManager::error('Error al listar posts en index.php', ['error' => $e->getMessage()]);
    $posts = [];
    $total = 0;
    $totalPages = 1;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Blog Manager - Listado</title>
<script src="https://cdn.tailwindcss.com"></script>
<script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js" crossorigin="anonymous"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    ::-webkit-scrollbar { display: none; }
    * { font-family: 'Inter', sans-serif; }
    body { background-color: #0F172A; }
</style>

<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    primary: '#2563EB',
                    secondary: '#0B1220',
                    accent: '#38BDF8',
                    success: '#22C55E',
                    warning: '#FACC15',
                    danger: '#EF4444',
                    border: '#1E293B',
                    text: '#E2E8F0',
                    soft: '#94A3B8',
                    body: '#020617',
                },
                boxShadow: {
                    soft: '0 10px 40px rgba(15, 23, 42, 0.75)',
                }
            }
        }
    }
</script>
</head>

<body class="bg-body text-text">
<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-72 bg-secondary border-r border-border hidden lg:flex flex-col">
        <div class="px-6 py-4 border-b border-border flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white font-bold">B</div>
                <div>
                    <p class="text-sm font-semibold tracking-wide">Blog Manager</p>
                    <p class="text-xs text-soft">Panel de contenidos</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 py-6 space-y-1 text-sm">
            <p class="px-6 text-[11px] text-soft uppercase tracking-wide mb-2">Navegación</p>

            <a href="/dashboard/index.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-gauge-high w-5"></i>
                <span>Dashboard general</span>
            </a>

            <a class="flex items-center space-x-3 px-6 py-3 bg-primary/90 text-white rounded-r-full">
                <i class="fa-solid fa-table-list w-5"></i>
                <span>Todos los posts</span>
            </a>

            <a href="/dashboard/blog/create.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-pen-nib w-5"></i>
                <span>Nuevo post</span>
            </a>

            <a href="/dashboard/faq/index.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-circle-question w-5"></i>
                <span>FAQs</span>
            </a>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="flex-1 flex flex-col">

        <!-- Top bar -->
        <header class="h-16 border-b border-border bg-secondary/80 backdrop-blur flex items-center justify-between px-4 lg:px-8">
            <h1 class="text-lg font-semibold tracking-tight">Listado de artículos</h1>
            <a href="/dashboard/blog/create.php"
               class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary/90">
                <i class="fa-solid fa-plus mr-2"></i> Nuevo Post
            </a>
        </header>

        <!-- Contenido -->
        <section class="flex-1 overflow-y-auto p-6 lg:p-10">

            <!-- Tabla -->
            <div class="bg-secondary border border-border rounded-xl p-6 shadow-soft">
                <h2 class="text-sm font-semibold mb-4">Total: <?php echo $total; ?> posts (página <?php echo $page; ?> de <?php echo $totalPages; ?>)</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-xs text-soft border-b border-border">
                            <tr>
                                <th class="text-left py-3">TÍTULO</th>
                                <th class="text-left py-3">ESTADO</th>
                                <th class="text-left py-3">AUTOR</th>
                                <th class="text-left py-3">FECHA</th>
                                <th class="text-right py-3">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">

                        <?php if (empty($posts)): ?>
                            <tr>
                                <td colspan="5" class="py-6 text-center text-soft">
                                    No se han creado artículos todavía.
                                </td>
                            </tr>
                        <?php else: ?>

                        <?php foreach ($posts as $post): ?>
                            <tr class="hover:bg-body/40">
                                <td class="py-4 pr-4">
                                    <span class="font-medium text-text">
                                        <?= htmlspecialchars($post['title'] ?? 'Sin título'); ?>
                                    </span>
                                </td>

                                <td class="py-4 pr-4">
                                    <?php
                                    $status = strtolower(trim($post['status'] ?? 'draft'));
                                    $badge = [
                                        'published' => 'bg-success/20 text-success',
                                        'draft'     => 'bg-warning/20 text-warning',
                                        'scheduled' => 'bg-accent/20 text-accent',
                                    ];
                                    ?>
                                    <span class="px-2.5 py-1 rounded text-xs font-medium <?= $badge[$status] ?? 'bg-border text-soft' ?>">
                                        <?= ucfirst($status); ?>
                                    </span>
                                </td>

                                <td class="py-4 pr-4 text-soft">
                                    <?= htmlspecialchars($post['author'] ?? '—'); ?>
                                </td>

                                <td class="py-4 pr-4 text-soft">
                                    <?php
                                        $date = $post['created_at'] ?? '';
                                        echo $date ? date('d/m/Y H:i', strtotime($date)) : '—';
                                    ?>
                                </td>

                                <td class="py-4 text-right space-x-3">

                                    <!-- Ver -->
                                    <a href="/blog-post.php?id=<?= urlencode($post['id']); ?>"
                                       class="text-accent hover:text-white">
                                        <i class="fa-regular fa-eye"></i>
                                    </a>

                                    <!-- Editar -->
                                    <a href="/dashboard/blog/edit.php?id=<?= urlencode($post['id']); ?>"
                                       class="text-primary hover:text-white">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <!-- Eliminar -->
                                    <a href="/dashboard/blog/delete.php?id=<?= urlencode($post['id']); ?>"
                                       onclick="return confirm('¿Eliminar este post?')"
                                       class="text-danger hover:text-white">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </a>

                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php endif; ?>

                        </tbody>
                    </table>
                </div>

                <?php if ($totalPages > 1): ?>
                <div class="flex justify-between items-center mt-6 pt-4 border-t border-border">
                    <div class="text-sm text-soft">
                        Mostrando <?php echo (($page - 1) * $limit) + 1; ?> a <?php echo min($page * $limit, $total); ?> de <?php echo $total; ?> posts
                    </div>
                    <div class="flex space-x-2">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?php echo $page - 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>" class="px-3 py-1 bg-primary/20 hover:bg-primary/40 text-primary rounded text-sm">Anterior</a>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <?php if ($i === $page): ?>
                                <span class="px-3 py-1 bg-primary text-white rounded text-sm"><?php echo $i; ?></span>
                            <?php else: ?>
                                <a href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>" class="px-3 py-1 bg-primary/20 hover:bg-primary/40 text-primary rounded text-sm"><?php echo $i; ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?php echo $page + 1; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?><?php echo $category_id ? '&category=' . $category_id : ''; ?>" class="px-3 py-1 bg-primary/20 hover:bg-primary/40 text-primary rounded text-sm">Siguiente</a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

        </section>
    </main>
</div>
</body>
</html>
