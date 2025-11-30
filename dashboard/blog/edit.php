<?php
require_once("../bootstrap.php");
require_once("../auth.php");
require_once("../db.php");
require_once("helpers.php");

LoggerManager::info('edit.php cargado');

$postId = $_GET['id'] ?? '';
if (empty($postId)) {
    LoggerManager::warning('ID de post no especificado en edit.php');
    $_SESSION['error'] = 'ID de post no especificado';
    header('Location: index.php');
    exit;
}

LoggerManager::info('Editando post', ['post_id' => $postId]);

$post = null;
$categories = [];
$tags = [];
$assignedTagIds = [];

try {
    $stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
    $stmt->execute([$postId]);
    $post = $stmt->fetch();
    
    if (!$post) {
        LoggerManager::warning('Post no encontrado', ['post_id' => $postId]);
        $_SESSION['error'] = 'Post no encontrado';
        header('Location: index.php');
        exit;
    }
    
    LoggerManager::debug('Post cargado', ['post_id' => $postId, 'title' => $post['title']]);
    
    $stmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name ASC');
    $stmt->execute();
    $categories = $stmt->fetchAll();
    LoggerManager::debug('Categorías cargadas en edit.php', ['count' => count($categories)]);
    
    $stmt = $pdo->prepare('SELECT id, name FROM tags ORDER BY name ASC');
    $stmt->execute();
    $tags = $stmt->fetchAll();
    LoggerManager::debug('Tags cargados en edit.php', ['count' => count($tags)]);
    
    $stmt = $pdo->prepare('SELECT tag_id FROM posts_tags WHERE post_id = ?');
    $stmt->execute([$postId]);
    $assignedTagResults = $stmt->fetchAll();
    $assignedTagIds = array_map(function($row) { return $row['tag_id']; }, $assignedTagResults);
    LoggerManager::debug('Tags asignados cargados', ['post_id' => $postId, 'count' => count($assignedTagIds)]);
    
} catch (PDOException $e) {
    LoggerManager::error('Error al cargar post en edit.php', [
        'post_id' => $postId,
        'error' => $e->getMessage()
    ]);
    $_SESSION['error'] = 'Error al cargar el post';
    header('Location: index.php');
    exit;
}

// Mensajes de sesión
$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Post - Blog Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#2563eb',
                        secondary: '#1e293b',
                        accent: '#3b82f6',
                        success: '#10b981',
                        warning: '#f59e0b',
                        danger: '#ef4444',
                        dark: '#0f172a',
                        surface: '#ffffff',
                        background: '#f1f5f9'
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-background text-slate-800 font-sans antialiased">

    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <header class="bg-white shadow-sm border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div class="flex items-center">
                        <i class="fa-solid fa-blog text-primary text-2xl mr-4"></i>
                        <h1 class="text-2xl font-bold text-gray-900">Editar Post</h1>
                        <span class="ml-4 text-sm text-gray-500">ID: <?php echo htmlspecialchars($post['id']); ?></span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="/dashboard/faq/index.php" class="text-gray-600 hover:text-gray-900 font-medium">
                            <i class="fa-solid fa-circle-question mr-2"></i>
                            FAQs
                        </a>
                        <a href="view.php?id=<?php echo urlencode($post['id']); ?>" class="text-gray-600 hover:text-gray-900 font-medium">
                            <i class="fa-solid fa-eye mr-2"></i>
                            Vista Previa
                        </a>
                        <a href="index.php" class="text-gray-600 hover:text-gray-900 font-medium">
                            <i class="fa-solid fa-times mr-2"></i>
                            Cancelar
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
            <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="update.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($post['id']); ?>">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Form (2/3 width) -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Title Section -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Título del Post</label>
                            <input type="text" name="title" id="title" required
                                   value="<?php echo htmlspecialchars($post['title']); ?>"
                                   placeholder="Escribe un título atractivo..."
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>

                        <!-- Slug Section -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">URL Slug</label>
                            <div class="flex items-center">
                                <span class="text-gray-500 text-sm mr-2">blog/</span>
                                <input type="text" name="slug" id="slug" required
                                       value="<?php echo htmlspecialchars($post['slug']); ?>"
                                       placeholder="url-del-post"
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <p class="text-xs text-gray-500 mt-2">Se generará automáticamente desde el título</p>
                        </div>

                        <!-- Description Section -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Descripción Corta</label>
                            <textarea name="excerpt" id="excerpt" rows="3" required
                                      placeholder="Breve descripción que aparecerá en los listados y redes sociales..."
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent resize-none"><?php echo htmlspecialchars($post['excerpt'] ?? ''); ?></textarea>
                        </div>

                        <!-- Content Editor -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Contenido del Post</label>
                            <div class="border border-gray-300 rounded-lg">
                                <!-- Editor Toolbar -->
                                <div class="border-b border-gray-300 p-3 bg-gray-50">
                                    <div class="flex items-center space-x-2">
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-200 rounded" data-command="bold">
                                            <i class="fa-solid fa-bold"></i>
                                        </button>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-200 rounded" data-command="italic">
                                            <i class="fa-solid fa-italic"></i>
                                        </button>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-200 rounded" data-command="underline">
                                            <i class="fa-solid fa-underline"></i>
                                        </button>
                                        <div class="w-px h-6 bg-gray-300"></div>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-200 rounded" data-command="insertUnorderedList">
                                            <i class="fa-solid fa-list-ul"></i>
                                        </button>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-200 rounded" data-command="insertOrderedList">
                                            <i class="fa-solid fa-list-ol"></i>
                                        </button>
                                        <div class="w-px h-6 bg-gray-300"></div>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-200 rounded" data-command="createLink">
                                            <i class="fa-solid fa-link"></i>
                                        </button>
                                    </div>
                                </div>
                                <textarea name="content" id="content" rows="15" required
                                          placeholder="Comienza a escribir el contenido de tu post..."
                                          class="w-full px-4 py-3 border-0 focus:outline-none resize-none rounded-b-lg"><?php echo htmlspecialchars($post['content']); ?></textarea>
                            </div>
                        </div>

                        <!-- Tags Section -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Etiquetas</label>
                            <div class="flex flex-wrap gap-2 p-3 border border-gray-300 rounded-lg min-h-[48px] focus-within:ring-2 focus-within:ring-primary" id="tags-container">
                                <input type="text" id="tag-input" placeholder="Selecciona etiquetas..." 
                                       class="flex-1 min-w-[120px] outline-none border-none">
                            </div>
                            <input type="hidden" name="tags[]" id="tags-hidden">
                            <p class="text-xs text-gray-500 mt-2">Etiquetas disponibles de la BD</p>
                        </div>
                    </div>

                    <!-- Sidebar (1/3 width) -->
                    <div class="space-y-6">
                        <!-- Publish Section -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Publicación</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Estado</label>
                                    <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                                        <option value="draft" <?php echo ($post['status'] === 'draft') ? 'selected' : ''; ?>>Borrador</option>
                                        <option value="published" <?php echo ($post['status'] === 'published') ? 'selected' : ''; ?>>Publicado</option>
                                        <option value="scheduled" <?php echo ($post['status'] === 'scheduled') ? 'selected' : ''; ?>>Programado</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Autor</label>
                                    <select name="author" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                                        <option value="Admin" <?php echo ($post['author'] === 'Admin') ? 'selected' : ''; ?>>Admin</option>
                                        <option value="Editor" <?php echo ($post['author'] === 'Editor') ? 'selected' : ''; ?>>Editor</option>
                                        <option value="Content Manager" <?php echo ($post['author'] === 'Content Manager') ? 'selected' : ''; ?>>Content Manager</option>
                                    </select>
                                </div>
                                <div class="flex space-x-2 pt-4">
                                    <button type="submit" name="submit" value="draft" 
                                            class="flex-1 bg-gray-200 text-gray-700 px-4 py-3 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                                        Guardar Borrador
                                    </button>
                                    <button type="submit" name="submit" value="preview"
                                            class="flex-1 bg-blue-100 text-blue-700 px-4 py-3 rounded-lg font-medium hover:bg-blue-200 transition-colors">
                                        Preview
                                    </button>
                                    <button type="submit" name="submit" value="publish"
                                            class="flex-1 bg-success text-white px-4 py-3 rounded-lg font-medium hover:bg-green-600 transition-colors">
                                        Actualizar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Featured Image -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Imagen Destacada</h3>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                                <i class="fa-solid fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                <p class="text-gray-600 mb-4">URL de la imagen destacada</p>
                                <input type="url" name="featured_image" id="featured_image"
                                       value="<?php echo htmlspecialchars($post['featured_image'] ?? ''); ?>"
                                       placeholder="https://ejemplo.com/imagen.jpg"
                                       class="w-full px-3 py-2 border border-gray-300 rounded text-sm">
                            </div>
                        </div>

                        <!-- Categories -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Categorías</h3>
                            <select name="category_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="">-- Seleccionar categoría --</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" 
                                            <?php echo ($post['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>

    <script>
        // Auto-generate slug from title
        document.getElementById('title').addEventListener('input', function() {
            const slug = this.value.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-')
                .trim('-');
            document.getElementById('slug').value = slug;
        });

        // Tags management from database
        const tagInput = document.getElementById('tag-input');
        const tagsContainer = document.getElementById('tags-container');
        const tagsHidden = document.getElementById('tags-hidden');
        
        const allTags = <?php echo json_encode($tags); ?>;
        const assignedTagIds = <?php echo json_encode($assignedTagIds); ?>;
        let selectedTagIds = [...assignedTagIds];

        function renderTags() {
            tagsContainer.querySelectorAll('.tag-element').forEach(el => el.remove());
            
            selectedTagIds.forEach((tagId) => {
                const tag = allTags.find(t => t.id == tagId);
                if (!tag) return;
                
                const tagElement = document.createElement('span');
                tagElement.className = 'tag-element bg-primary text-white px-3 py-1 rounded text-sm flex items-center';
                tagElement.innerHTML = `
                    ${tag.name}
                    <i class="fa-solid fa-times ml-2 cursor-pointer" onclick="removeTag(${tagId})"></i>
                `;
                tagsContainer.insertBefore(tagElement, tagInput);
            });
            
            tagInput.value = '';
            updateHiddenField();
        }

        function removeTag(tagId) {
            selectedTagIds = selectedTagIds.filter(id => id != tagId);
            renderTags();
        }

        function updateHiddenField() {
            const inputs = tagsContainer.querySelectorAll('input[name="tags[]"]');
            inputs.forEach(input => input.remove());
            
            selectedTagIds.forEach((tagId) => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'tags[]';
                input.value = tagId;
                tagsContainer.appendChild(input);
            });
        }

        tagInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.value.trim()) {
                e.preventDefault();
                const searchTerm = this.value.trim().toLowerCase();
                const matching = allTags.filter(t => t.name.toLowerCase().includes(searchTerm));
                
                if (matching.length > 0) {
                    const tag = matching[0];
                    if (!selectedTagIds.includes(tag.id)) {
                        selectedTagIds.push(tag.id);
                        renderTags();
                    }
                }
            }
        });

        renderTags();

        // Simple editor buttons
        document.querySelectorAll('.editor-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const command = this.dataset.command;
                const content = document.getElementById('content');
                
                if (command === 'createLink') {
                    const url = prompt('Ingrese la URL:');
                    if (url) {
                        const selection = content.value.substring(content.selectionStart, content.selectionEnd);
                        const linkText = selection || prompt('Texto del enlace:') || url;
                        const link = `<a href="${url}" target="_blank">${linkText}</a>`;
                        
                        const start = content.selectionStart;
                        const end = content.selectionEnd;
                        content.value = content.value.substring(0, start) + link + content.value.substring(end);
                    }
                } else {
                    document.execCommand(command, false, null);
                }
            });
        });
    </script>
</body>
</html>