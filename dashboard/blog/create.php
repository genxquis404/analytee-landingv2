<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';
require_once("helpers.php");

LoggerManager::info('create.php cargado');

$categories = [];
try {
    $stmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name ASC');
    $stmt->execute();
    $categories = $stmt->fetchAll();
    LoggerManager::debug('Categorías cargadas', ['count' => count($categories)]);
} catch (PDOException $e) {
    $categories = [];
    LoggerManager::error('Error cargando categorías en create.php', ['error' => $e->getMessage()]);
}

$tags = [];
try {
    $stmt = $pdo->prepare('SELECT id, name FROM tags ORDER BY name ASC');
    $stmt->execute();
    $tags = $stmt->fetchAll();
    LoggerManager::debug('Tags cargados', ['count' => count($tags)]);
} catch (PDOException $e) {
    $tags = [];
    LoggerManager::error('Error cargando tags en create.php', ['error' => $e->getMessage()]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear artículo de Blog</title>

    <!-- Tailwind desde CDN, igual que en blog_dashborad.html -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
            <a href="/dashboard/blog/create.php" class="flex items-center space-x-3 px-6 py-3 bg-primary/90 text-white rounded-r-full">
                <i class="fa-solid fa-pen-nib w-5"></i>
                <span>Nuevo post</span>
            </a>

            <a href="/dashboard/faq/index.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-circle-question w-5"></i>
                <span>FAQs</span>
            </a>
        </nav>
    </aside>

    <!-- Contenido principal -->
    <main class="flex-1 flex flex-col">
        <!-- Top bar -->
        <header class="h-16 border-b border-border bg-secondary/80 backdrop-blur flex items-center justify-between px-4 lg:px-8">
            <div class="flex items-center space-x-3">
                <h1 class="text-lg font-semibold tracking-tight">Crear nuevo artículo</h1>
            </div>
            <div class="flex items-center space-x-3">
                <a href="/dashboard/blog/index.php"
                   class="hidden sm:inline-flex items-center px-3 py-2 text-xs border border-border rounded-lg hover:bg-body/60">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Volver al listado
                </a>
            </div>
        </header>

        <!-- Formulario -->
        <section class="flex-1 overflow-y-auto h-[calc(100vh-64px)] pb-20">
            <form method="POST"
                  action="store.php"
                  enctype="multipart/form-data"
                  class="max-w-6xl mx-auto px-4 lg:px-8 py-8 space-y-6">

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <!-- Columna izquierda: título, slug, resumen, contenido -->
                    <div class="xl:col-span-2 space-y-6">

                        <!-- Título -->
                        <div id="title-section">
                            <label class="block text-sm font-medium mb-2">Título del artículo</label>
                            <input type="text"
                                   name="title"
                                   required
                                   placeholder="Ej: Cómo convertir reseñas en decisiones inteligentes"
                                   class="w-full px-4 py-3 rounded-lg bg-secondary border border-border focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm">
                        </div>

                        <!-- Slug -->
                        <div id="slug-section">
                            <label class="block text-sm font-medium mb-2">Slug (URL amigable)</label>
                            <input type="text"
                                   name="slug"
                                   placeholder="como-convertir-resenas-en-decisiones-inteligentes"
                                   class="w-full px-4 py-3 rounded-lg bg-secondary border border-border focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm">
                            <p class="text-xs text-soft mt-1">
                                Se genera automáticamente a partir del título, pero puedes ajustarlo.
                            </p>
                        </div>

                        <!-- Resumen -->
                        <div>
                            <label class="block text-sm font-medium mb-2">Resumen corto</label>
                            <textarea name="description"
                                      rows="3"
                                      placeholder="Resumen de 1–3 líneas que explique de qué va el artículo."
                                      class="w-full px-4 py-3 rounded-lg bg-secondary border border-border focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm resize-none"></textarea>
                        </div>

                        <!-- Contenido -->
                        <div id="editor-section" class="mb-2">
                            <label class="block text-sm font-medium mb-2">Contenido</label>
                            <div class="border border-border rounded-lg overflow-hidden bg-secondary">
                                <div class="border-b border-border p-2 bg-body flex items-center space-x-2 text-soft text-xs">
                                    <button type="button" class="p-1.5 hover:bg-secondary rounded"><i class="fa-solid fa-bold"></i></button>
                                    <button type="button" class="p-1.5 hover:bg-secondary rounded"><i class="fa-solid fa-italic"></i></button>
                                    <button type="button" class="p-1.5 hover:bg-secondary rounded"><i class="fa-solid fa-list-ul"></i></button>
                                </div>
                                <textarea name="content"
                                          rows="10"
                                          placeholder="Escribe aquí el contenido completo del artículo..."
                                          class="w-full px-4 py-3 bg-secondary border-0 focus:outline-none focus:ring-0 text-sm resize-y"></textarea>
                            </div>
                        </div>

                        <!-- Tags -->
                        <div id="tags-section">
                            <label class="block text-sm font-medium mb-2">Tags</label>
                            <div class="border border-border rounded-lg p-3 bg-secondary min-h-[48px]">
                                <div id="tag-list" class="flex flex-wrap gap-2 mb-2"></div>
                                <input id="tag-input"
                                       type="text"
                                       placeholder="Escribe un tag y pulsa Enter"
                                       class="w-full bg-body border border-border rounded px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-primary">
                            </div>
                            <!-- Aquí se inyectarán inputs ocultos name="tags[]" -->
                        </div>

                    </div>

                    <!-- Columna derecha: SEO / estado / imagen / categorías -->
                    <div class="space-y-6">

                        <!-- SEO -->
                        <div class="bg-secondary border border-border rounded-xl p-4 space-y-3">
                            <h2 class="text-sm font-semibold mb-2 flex items-center">
                                <i class="fa-solid fa-magnifying-glass-chart mr-2 text-accent"></i> SEO básico
                            </h2>

                            <div>
                                <label class="block text-xs font-medium mb-1">Meta descripción</label>
                                <textarea name="seo_description"
                                          rows="2"
                                          placeholder="Texto que aparecerá como descripción en Google."
                                          class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary resize-none"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-medium mb-1">Palabras clave (separadas por coma)</label>
                                <input type="text"
                                       name="keywords"
                                       placeholder="reseñas, reputación online, experiencia de cliente"
                                       class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary">
                            </div>
                        </div>

                        <!-- Estado y autor -->
                        <div class="bg-secondary border border-border rounded-xl p-4 space-y-4">
                            <h2 class="text-sm font-semibold flex items-center">
                                <i class="fa-solid fa-toggle-on mr-2 text-success"></i> Estado de publicación
                            </h2>

                            <div>
                                <label class="block text-xs font-medium mb-1">Estado</label>
                                <select name="status"
                                        class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary">
                                    <option value="draft">Borrador</option>
                                    <option value="published" selected>Publicado</option>
                                    <option value="scheduled">Programado</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium mb-1">Autor</label>
                                <input type="text"
                                       name="author"
                                       value="Admin"
                                       class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary">
                            </div>
                        </div>

                        <!-- Imagen destacada -->
                        <div class="bg-secondary border border-border rounded-xl p-4 space-y-3">
                            <h2 class="text-sm font-semibold flex items-center">
                                <i class="fa-solid fa-image mr-2 text-accent"></i> Imagen destacada
                            </h2>
                            <p class="text-xs text-soft">
                                Formato recomendado: 1200x630px · JPG o PNG · &lt; 500 KB
                            </p>
                            <input type="file"
                                   name="featured_image"
                                   accept="image/*"
                                   class="w-full text-xs text-soft file:mr-3 file:px-3 file:py-2 file:border-0 file:rounded-md file:bg-primary/80 file:text-white hover:file:bg-primary cursor-pointer">
                        </div>

                        <!-- Categorías -->
                        <div class="bg-secondary border border-border rounded-xl p-4 space-y-3">
                            <h2 class="text-sm font-semibold flex items-center">
                                <i class="fa-solid fa-layer-group mr-2 text-warning"></i> Categorías
                            </h2>
                            <select name="category_id"
                                    class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary">
                                <option value="">-- Seleccionar categoría --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Botones -->
                        <div class="flex flex-col sm:flex-row gap-3 w-full">
                            <button type="submit"
        name="submit"
        value="draft"
        class="w-full sm:flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg border border-border text-xs text-soft hover:bg-body/60">
    <i class="fa-regular fa-save mr-2"></i> Guardar borrador
</button>

<button type="submit"
        name="submit"
        value="preview"
        class="w-full sm:flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg border border-secondary text-xs text-primary hover:bg-secondary/20">
    <i class="fa-solid fa-eye mr-2"></i> Preview
</button>

<button type="submit"
        name="submit"
        value="publish"
        class="w-full sm:flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary text-xs font-semibold text-white hover:bg-primary/90">
    <i class="fa-solid fa-paper-plane mr-2"></i> Publicar artículo
</button>

                        </div>

                    </div>
                </div>
            </form>
        </section>
    </main>
</div>

<script>
// Autogenerar slug a partir del título
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.querySelector('#title-section input[name="title"]');
    const slugInput  = document.querySelector('#slug-section input[name="slug"]');

    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function () {
            const slug = this.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            slugInput.value = slug;
        });
    }

    // Gestión de tags con inputs ocultos tags[]
    const tagInput = document.getElementById('tag-input');
    const tagList  = document.getElementById('tag-list');
    const form     = document.querySelector('form');

    function addTag(label) {
        const value = label.trim();
        if (!value) return;

        // chip visual
        const chip = document.createElement('span');
        chip.className = "bg-primary text-white px-3 py-1 rounded text-xs flex items-center mb-1";
        chip.innerHTML = `
            <span>${value}</span>
            <i class="fa-solid fa-times ml-2 cursor-pointer text-[10px]"></i>
        `;
        tagList.appendChild(chip);

        // input oculto
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'tags[]';
        hidden.value = value;
        chip.appendChild(hidden);

        chip.querySelector('i').addEventListener('click', function () {
            chip.remove();
        });
    }

    if (tagInput && form && tagList) {
        tagInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addTag(tagInput.value);
                tagInput.value = '';
            }
        });
    }
});
</script>
</body>
</html>
