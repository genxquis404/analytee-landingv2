<?php
require_once("../bootstrap.php");
require_once("../auth.php");

LoggerManager::info('view.php cargado');

// Función para leer posts desde JSON
function getPosts() {
    $jsonFile = __DIR__ . '/data/posts.json';
    if (!file_exists($jsonFile)) {
        return [];
    }
    
    $jsonContent = file_get_contents($jsonFile);
    $posts = json_decode($jsonContent, true);
    
    return $posts ?: [];
}

// Función para buscar un post por ID
function getPostById($postId, $posts) {
    foreach ($posts as $post) {
        if ($post['id'] === $postId) {
            return $post;
        }
    }
    return null;
}

$postId = $_GET['id'] ?? '';
if (empty($postId)) {
    LoggerManager::warning('ID de post no especificado en view.php');
    $_SESSION['error'] = 'ID de post no especificado';
    header('Location: index.php');
    exit;
}

LoggerManager::info('Viendo post', ['post_id' => $postId]);

$posts = getPosts();
$post = getPostById($postId, $posts);

if (!$post) {
    LoggerManager::warning('Post no encontrado en view.php', ['post_id' => $postId]);
    $_SESSION['error'] = 'Post no encontrado';
    header('Location: index.php');
    exit;
}

LoggerManager::debug('Post cargado en view.php', ['post_id' => $postId, 'title' => $post['title'] ?? 'Sin título']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($post['title']); ?> - Blog Dashboard</title>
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
        
        .blog-content {
            line-height: 1.8;
        }
        
        .blog-content h1, .blog-content h2, .blog-content h3 {
            margin: 1.5em 0 0.5em 0;
            font-weight: 600;
        }
        
        .blog-content p {
            margin: 1em 0;
        }
        
        .blog-content ul, .blog-content ol {
            margin: 1em 0;
            padding-left: 2em;
        }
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
                        <h1 class="text-2xl font-bold text-gray-900">Vista del Post</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="edit.php?id=<?php echo urlencode($post['id']); ?>" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-edit"></i>
                            Editar
                        </a>
                        <a href="index.php" class="text-gray-600 hover:text-gray-900 font-medium">
                            <i class="fa-solid fa-arrow-left mr-2"></i>
                            Volver
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
            <!-- Post Header -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 mb-6">
                <div class="flex items-center justify-between mb-6">
                    <?php
                    $statusColors = [
                        'published' => 'bg-green-100 text-green-800',
                        'draft' => 'bg-gray-100 text-gray-800',
                        'scheduled' => 'bg-blue-100 text-blue-800'
                    ];
                    $statusTexts = [
                        'published' => 'Publicado',
                        'draft' => 'Borrador',
                        'scheduled' => 'Programado'
                    ];
                    $statusClass = $statusColors[$post['status']] ?? 'bg-gray-100 text-gray-800';
                    $statusText = $statusTexts[$post['status']] ?? $post['status'];
                    ?>
                    <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full <?php echo $statusClass; ?>">
                        <?php echo $statusText; ?>
                    </span>
                    <div class="text-sm text-gray-500">
                        ID: <?php echo htmlspecialchars($post['id']); ?>
                    </div>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-900 mb-4">
                    <?php echo htmlspecialchars($post['title']); ?>
                </h1>
                
                <p class="text-lg text-gray-600 mb-6">
                    <?php echo htmlspecialchars($post['description']); ?>
                </p>
                
                <!-- Featured Image -->
                <?php if (!empty($post['featured_image'])): ?>
                    <div class="mb-6">
                        <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" 
                             alt="<?php echo htmlspecialchars($post['title']); ?>"
                             class="w-full h-64 object-cover rounded-lg border border-gray-200">
                    </div>
                <?php endif; ?>
                
                <!-- Post Meta -->
                <div class="flex items-center justify-between text-sm text-gray-500 border-t border-gray-200 pt-4">
                    <div class="flex items-center gap-4">
                        <span>
                            <i class="fa-solid fa-user mr-1"></i>
                            <?php echo htmlspecialchars($post['author']); ?>
                        </span>
                        <span>
                            <i class="fa-solid fa-calendar mr-1"></i>
                            <?php echo date('d/m/Y H:i', strtotime($post['created_at'])); ?>
                        </span>
                        <?php if ($post['updated_at'] !== $post['created_at']): ?>
                            <span>
                                <i class="fa-solid fa-edit mr-1"></i>
                                Actualizado: <?php echo date('d/m/Y H:i', strtotime($post['updated_at'])); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <span class="text-gray-400">Slug:</span>
                        <code class="bg-gray-100 px-2 py-1 rounded text-xs">
                            <?php echo htmlspecialchars($post['slug']); ?>
                        </code>
                    </div>
                </div>
            </div>

            <!-- Categories and Tags -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Categories -->
                <?php if (!empty($post['categories'])): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fa-solid fa-folder mr-2"></i>
                            Categorías
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($post['categories'] as $category): ?>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                                    <?php echo htmlspecialchars($category); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Tags -->
                <?php if (!empty($post['tags'])): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">
                            <i class="fa-solid fa-tags mr-2"></i>
                            Etiquetas
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <?php foreach ($post['tags'] as $tag): ?>
                                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">
                                    #<?php echo htmlspecialchars($tag); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Post Content -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
                <h2 class="text-xl font-semibold text-gray-800 mb-4">
                    <i class="fa-solid fa-file-text mr-2"></i>
                    Contenido del Post
                </h2>
                <div class="blog-content prose prose-lg max-w-none">
                    <?php 
                    // Convertir saltos de línea a <br> y procesar enlaces básicos
                    $content = $post['content'];
                    $content = nl2br($content);
                    // Procesar enlaces básicos si existen
                    $content = preg_replace('/<a href="(.*?)".*?>(.*?)<\/a>/i', '<a href="$1" target="_blank">$2</a>', $content);
                    echo $content;
                    ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>