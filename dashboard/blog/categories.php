<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

$categories = [];
try {
    $query = "SELECT id, name, slug, created_at FROM categories ORDER BY name ASC";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Blog Manager - Categorías</title>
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

            <a href="/dashboard/blog/index.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-table-list w-5"></i>
                <span>Todos los posts</span>
            </a>

            <a href="/dashboard/blog/create.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-pen-nib w-5"></i>
                <span>Nuevo post</span>
            </a>

            <a class="flex items-center space-x-3 px-6 py-3 bg-primary/90 text-white rounded-r-full">
                <i class="fa-solid fa-layer-group w-5"></i>
                <span>Categorías</span>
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
            <h1 class="text-lg font-semibold tracking-tight">Gestión de categorías</h1>
            <button onclick="document.getElementById('categoryModal').showModal()"
               class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary/90">
                <i class="fa-solid fa-plus mr-2"></i> Nueva categoría
            </button>
        </header>

        <!-- Contenido -->
        <section class="flex-1 overflow-y-auto p-6 lg:p-10">

            <!-- Tabla -->
            <div class="bg-secondary border border-border rounded-xl p-6 shadow-soft">
                <h2 class="text-sm font-semibold mb-4">Total: <?php echo count($categories); ?> categorías</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-xs text-soft border-b border-border">
                            <tr>
                                <th class="text-left py-3">NOMBRE</th>
                                <th class="text-left py-3">SLUG</th>
                                <th class="text-left py-3">FECHA</th>
                                <th class="text-right py-3">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">

                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="4" class="py-6 text-center text-soft">
                                    No hay categorías. Crea la primera.
                                </td>
                            </tr>
                        <?php else: ?>

                        <?php foreach ($categories as $cat): ?>
                            <tr class="hover:bg-body/40">
                                <td class="py-4 pr-4">
                                    <span class="font-medium text-text">
                                        <?= htmlspecialchars($cat['name'] ?? 'Sin nombre'); ?>
                                    </span>
                                </td>

                                <td class="py-4 pr-4 text-soft">
                                    <?= htmlspecialchars($cat['slug'] ?? '—'); ?>
                                </td>

                                <td class="py-4 pr-4 text-soft">
                                    <?php
                                        $date = $cat['created_at'] ?? '';
                                        echo $date ? date('d/m/Y', strtotime($date)) : '—';
                                    ?>
                                </td>

                                <td class="py-4 text-right space-x-3">

                                    <!-- Editar -->
                                    <a href="#" onclick="editCategory(<?= htmlspecialchars(json_encode($cat)); ?>); return false;"
                                       class="text-primary hover:text-white">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </a>

                                    <!-- Eliminar -->
                                    <a href="/dashboard/blog/categories_delete.php?id=<?= urlencode($cat['id']); ?>"
                                       onclick="return confirm('¿Eliminar esta categoría?')"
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
            </div>

        </section>
    </main>
</div>

<!-- Modal para crear/editar -->
<dialog id="categoryModal" class="rounded-2xl backdrop:bg-black/50 bg-secondary border border-border p-6 shadow-soft w-96">
    <h2 class="text-lg font-semibold mb-4" id="modalTitle">Nueva categoría</h2>
    
    <form id="categoryForm" method="POST" class="space-y-4">
        <input type="hidden" name="id" id="categoryId" value="">
        
        <div>
            <label class="block text-sm font-medium text-soft mb-2">Nombre</label>
            <input type="text" name="name" id="categoryName" required
                   class="w-full px-3 py-2 bg-body border border-border rounded-lg text-text focus:outline-none focus:border-primary">
        </div>

        <div>
            <label class="block text-sm font-medium text-soft mb-2">Slug</label>
            <input type="text" name="slug" id="categorySlug"
                   class="w-full px-3 py-2 bg-body border border-border rounded-lg text-soft focus:outline-none focus:border-primary">
            <p class="text-xs text-soft mt-1">Auto-generado si está vacío</p>
        </div>

        <div class="flex gap-2 pt-4">
            <button type="button" onclick="document.getElementById('categoryModal').close()"
                    class="flex-1 px-4 py-2 rounded-lg border border-border text-soft hover:text-text">
                Cancelar
            </button>
            <button type="submit" id="submitBtn"
                    class="flex-1 px-4 py-2 bg-primary text-white rounded-lg hover:bg-primary/90">
                Guardar
            </button>
        </div>
    </form>
</dialog>

<script>
function generateSlug(text) {
    return text
        .toLowerCase()
        .replace(/[áéíóúäëïöü]/g, c => ({á:'a',é:'e',í:'i',ó:'o',ú:'u',ä:'a',ë:'e',ï:'i',ö:'o',ü:'u'}[c]))
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-|-$/g, '');
}

document.getElementById('categoryName').addEventListener('input', function() {
    if (!document.getElementById('categoryId').value) {
        document.getElementById('categorySlug').value = generateSlug(this.value);
    }
});

function editCategory(cat) {
    document.getElementById('modalTitle').textContent = 'Editar categoría';
    document.getElementById('categoryId').value = cat.id;
    document.getElementById('categoryName').value = cat.name;
    document.getElementById('categorySlug').value = cat.slug;
    document.getElementById('categoryForm').action = '/dashboard/blog/categories_update.php';
    document.getElementById('categoryModal').showModal();
}

document.getElementById('categoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const id = document.getElementById('categoryId').value;
    const action = id ? '/dashboard/blog/categories_update.php' : '/dashboard/blog/categories_store.php';
    
    const formData = new FormData(this);
    this.action = action;
    this.method = 'POST';
    this.submit();
});

document.getElementById('categoryModal').addEventListener('close', function() {
    document.getElementById('categoryForm').reset();
    document.getElementById('categoryId').value = '';
    document.getElementById('modalTitle').textContent = 'Nueva categoría';
});
</script>

</body>
</html>
