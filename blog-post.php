<?php
require_once __DIR__ . '/dashboard/db.php';

$id = $_GET['id'] ?? null;
$slug = $_GET['slug'] ?? null;
$post = null;
$tags = [];

try {
    $stmt = $pdo->prepare('
        SELECT p.*, COALESCE(c.name, "Sin categoría") AS category
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE (p.slug = :slug OR p.id = :id)
        LIMIT 1
    ');
    $stmt->execute([':slug' => $slug, ':id' => intval($id) ?: 0]);
    $post = $stmt->fetch();

    if ($post) {
        $tagStmt = $pdo->prepare('
            SELECT t.name FROM tags t
            JOIN posts_tags pt ON pt.tag_id = t.id
            WHERE pt.post_id = :id
        ');
        $tagStmt->execute([':id' => $post['id']]);
        $tags = $tagStmt->fetchAll(PDO::FETCH_COLUMN);
    }
} catch (PDOException $e) {
    error_log('Error: ' . $e->getMessage());
}

if (!$post) {
    http_response_code(404);
    echo "Post no encontrado";
    exit;
}

$related_posts = [];
try {
    if (!empty($post['category_id'])) {
        $relatedStmt = $pdo->prepare('
            SELECT p.id, p.title, p.slug, p.image
            FROM posts p
            WHERE p.status = "published"
              AND p.id != ?
              AND p.category_id = ?
            ORDER BY p.created_at DESC
            LIMIT 3
        ');
        $relatedStmt->execute([$post['id'], $post['category_id']]);
        $related_posts = $relatedStmt->fetchAll();
    }
    
    if (count($related_posts) < 3) {
        $placeholders = implode(',', array_fill(0, count($tags), '?'));
        if (!empty($placeholders)) {
            $fallbackStmt = $pdo->prepare('
                SELECT DISTINCT p.id, p.title, p.slug, p.image
                FROM posts p
                JOIN posts_tags pt ON p.id = pt.post_id
                WHERE p.status = "published"
                  AND p.id != ?
                  AND pt.tag_id IN (
                      SELECT tag_id FROM posts_tags WHERE post_id = ?
                  )
                ORDER BY p.created_at DESC
                LIMIT ?
            ');
            $needed = 3 - count($related_posts);
            $fallbackStmt->execute([$post['id'], $post['id'], $needed]);
            $fallback = $fallbackStmt->fetchAll();
            $related_posts = array_merge($related_posts, $fallback);
        }
    }
} catch (PDOException $e) {
    error_log('Error fetching related posts: ' . $e->getMessage());
    $related_posts = [];
}

// Valores seguros por defecto
$title       = htmlspecialchars($post['title']       ?? 'Artículo del blog', ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($post['excerpt'] ?? '', ENT_QUOTES, 'UTF-8');
$created_at  = htmlspecialchars($post['created_at']  ?? '', ENT_QUOTES, 'UTF-8');
$content     = nl2br($post['content'] ?? '');
$slug        = $post['slug'] ?? '';
$featured    = $post['image'] ?? '';

// Construir URL canónica sencilla
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$self   = strtok($_SERVER['REQUEST_URI'] ?? '/blog-post.php', '?');
$canonical = $scheme . '://' . $host . $self . '?id=' . urlencode($id);

// Imagen por defecto si no hay featured_image
$ogImage = $featured
    ? $scheme . '://' . $host . '/' . ltrim($featured, '/')
    : $scheme . '://' . $host . '/public/assets/logo.png';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?> | Blog Analytee</title>
    <meta name="description" content="<?php echo $description; ?>">

    <link rel="canonical" href="<?php echo $canonical; ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo $title; ?> | Blog Analytee">
    <meta property="og:description" content="<?php echo $description; ?>">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?php echo $canonical; ?>">
    <meta property="og:image" content="<?php echo $ogImage; ?>">

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $title; ?> | Blog Analytee">
    <meta name="twitter:description" content="<?php echo $description; ?>">
    <meta name="twitter:image" content="<?php echo $ogImage; ?>">

    <link rel="stylesheet" href="/public/assets/css/blog-post.css">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F7F9FC] text-slate-800">
    <div class="min-h-screen">
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
                <a href="/" class="text-xl font-bold text-[#0263BD]">
                    Analytee
                </a>
                <a href="/blog/" class="text-sm text-slate-600 hover:text-slate-900">
                    ← Volver al blog
                </a>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-6 py-10">
            <article class="bg-white rounded-2xl shadow-sm p-8 border border-slate-100">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#029CFC] mb-2">
                    <?php echo htmlspecialchars($post['category'] ?? 'Blog Analytee', ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <h1 class="text-3xl md:text-4xl font-bold mb-4">
                    <?php echo $title; ?>
                </h1>
                <div class="flex items-center gap-4 mb-6">
                    <?php if (!empty($created_at)): ?>
                        <p class="text-sm text-slate-500">
                            Publicado el <?php echo $created_at; ?>
                        </p>
                    <?php endif; ?>
                    <?php if (!empty($tags)): ?>
                        <div class="flex gap-2 flex-wrap">
                            <?php foreach ($tags as $tag): ?>
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">
                                    <?php echo htmlspecialchars($tag, ENT_QUOTES, 'UTF-8'); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($featured)): ?>
                    <div class="mb-6">
                        <img src="<?php echo '/' . ltrim($featured, '/'); ?>"
                             alt="<?php echo $title; ?>"
                             class="w-full rounded-xl border border-slate-100 max-h-[400px] object-cover">
                    </div>
                <?php endif; ?>

                <div class="max-w-none">
                    <?php echo $content; ?>
                </div>
            </article>
        </main>
    </div>
</body>
</html>