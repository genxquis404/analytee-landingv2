<?php
$basePath = dirname(__DIR__);
require_once $basePath . '/dashboard/bootstrap.php';

$posts = [];
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;
$tag_id = isset($_GET['tag']) ? intval($_GET['tag']) : 0;

LoggerManager::info('Blog frontend loaded', ['search' => $search, 'category' => $category_id, 'tag' => $tag_id]);

try {
    $query = 'SELECT p.id, p.title, p.slug, p.excerpt, p.image, p.created_at, 
               p.content, COALESCE(c.name, "Sin categoría") AS category,
               COALESCE(p.reading_time, 5) AS reading_time,
               COALESCE(p.author, "Analytee") AS author
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = "published"';
    
    $params = [];
    
    if (!empty($search)) {
        $query .= ' AND (p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)';
        $search_term = '%' . $search . '%';
        $params[] = $search_term;
        $params[] = $search_term;
        $params[] = $search_term;
    }
    
    if ($category_id > 0) {
        $query .= ' AND p.category_id = ?';
        $params[] = $category_id;
    }
    
    if ($tag_id > 0) {
        $query .= ' AND p.id IN (SELECT post_id FROM posts_tags WHERE tag_id = ?)';
        $params[] = $tag_id;
    }
    
    $query .= ' ORDER BY p.created_at DESC';
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $posts = $stmt->fetchAll();
    LoggerManager::info('Posts fetched successfully', ['count' => count($posts)]);
} catch (PDOException $e) {
    LoggerManager::error('Error fetching posts', ['error' => $e->getMessage(), 'code' => $e->getCode()]);
    $posts = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script> 
        window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#004AAD',
                        secondary: '#00C4FF',
                        success: '#38B000',
                        warning: '#FF8A00',
                        danger: '#E71D36',
                        neutral: '#4A4A4A',
                        bg: '#F5F5F5',
                    },
                    fontFamily: {
                        sans: ['Fira Sans', 'sans-serif'],
                        body: ['Roboto', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@400;500;600;700&family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <style>
        body { font-family: 'Roboto', sans-serif; color: #4A4A4A; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Fira Sans', sans-serif; }
        .gradient-text {
            background: linear-gradient(90deg, #004AAD 0%, #00C4FF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-primary {
            background-color: #004AAD;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #003885;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 74, 173, 0.3);
        }
        .blog-card {
            position: relative;
            overflow: hidden;
            border-radius: 1rem;
            transition: all 0.4s ease;
        }
        .blog-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        .blog-card:hover .blog-overlay {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0.3) 100%);
        }
        .blog-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.2) 100%);
            transition: all 0.4s ease;
        }
        .blog-card:hover .blog-title {
            transform: translateY(-4px);
        }
        .blog-title {
            transition: transform 0.3s ease;
        }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #004AAD; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #003885; }
    </style>
</head>
<body class="bg-white">

    <nav id="header" class="fixed w-full z-50 bg-white/95 backdrop-blur-sm border-b border-gray-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center cursor-pointer">
                    <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center mr-3">
                        <i class="fa-solid fa-chart-pie text-white text-xl"></i>
                    </div>
                    <span class="font-bold text-2xl text-primary tracking-tight">Analytee</span>
                </div>

                <div class="hidden md:flex space-x-8 items-center">
                    <a href="/" class="text-neutral hover:text-primary font-medium transition-colors">Inicio</a>
                    <a href="/blog/" class="text-primary hover:text-primary font-medium transition-colors">Blog</a>
                    <a href="#" class="text-neutral hover:text-primary font-medium transition-colors">Recursos</a>
                    <a href="#" class="text-neutral hover:text-primary font-medium transition-colors">Contacto</a>
                </div>

                <div class="hidden md:flex">
                    <a href="#" class="btn-primary px-6 py-2.5 rounded-full font-semibold text-sm shadow-lg shadow-blue-500/30">
                        Solicita Análisis Gratuito
                    </a>
                </div>

                <div class="md:hidden flex items-center">
                    <button class="text-neutral hover:text-primary focus:outline-none">
                        <i class="fa-solid fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <section id="hero-blog" class="pt-32 pb-16 bg-gradient-to-b from-blue-50/50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-4xl mx-auto mb-12">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-50 text-primary text-sm font-semibold mb-6 border border-blue-100">
                    <i class="fa-solid fa-newspaper mr-2"></i>
                    Centro de Conocimiento
                </div>
                <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-6 text-gray-900">
                    Insights sobre <span class="gradient-text">Reputación Digital</span>
                </h1>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Estrategias, casos de estudio y mejores prácticas para optimizar tu experiencia de cliente usando análisis de datos e inteligencia artificial.
                </p>
            </div>

            <div class="flex flex-wrap justify-center gap-3 mb-8">
                <button class="px-5 py-2 bg-primary text-white rounded-full font-medium text-sm hover:bg-blue-800 transition-colors shadow-md">
                    Todos
                </button>
                <button class="px-5 py-2 bg-white text-neutral rounded-full font-medium text-sm hover:bg-gray-50 transition-colors border border-gray-200">
                    Estrategia ORM
                </button>
                <button class="px-5 py-2 bg-white text-neutral rounded-full font-medium text-sm hover:bg-gray-50 transition-colors border border-gray-200">
                    Inteligencia Artificial
                </button>
                <button class="px-5 py-2 bg-white text-neutral rounded-full font-medium text-sm hover:bg-gray-50 transition-colors border border-gray-200">
                    Customer Experience
                </button>
                <button class="px-5 py-2 bg-white text-neutral rounded-full font-medium text-sm hover:bg-gray-50 transition-colors border border-gray-200">
                    Casos de Éxito
                </button>
                <button class="px-5 py-2 bg-white text-neutral rounded-full font-medium text-sm hover:bg-gray-50 transition-colors border border-gray-200">
                    Tendencias
                </button>
            </div>

            <div class="flex justify-center">
                <div class="relative w-full max-w-2xl">
                    <input type="text" placeholder="Buscar artículos..." class="w-full px-6 py-4 pl-14 rounded-full border-2 border-gray-200 focus:border-primary focus:outline-none text-gray-700 shadow-lg">
                    <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 transform -translate-y-1/2 text-gray-400 text-xl"></i>
                </div>
            </div>
        </div>
    </section>

    <?php if (!empty($posts)): ?>
    <section id="featured-post" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center mb-8">
                <i class="fa-solid fa-star text-warning text-2xl mr-3"></i>
                <h2 class="text-2xl font-bold text-gray-900">Artículo Destacado</h2>
            </div>

            <?php 
            $featured_post = $posts[0]; // El post más reciente como destacado
            $image_path = '../dashboard/blog/uploads/' . $featured_post['image'];
            $fallback_image = 'https://storage.googleapis.com/uxpilot-auth.appspot.com/88f3685250-b690f0a4b41c891e261b.png';
            $post_image = file_exists($image_path) ? $image_path : $fallback_image;
            ?>
            
            <div class="blog-card h-[600px] cursor-pointer" onclick="window.location.href='/blog-post.php?id=<?php echo $featured_post['id']; ?>'">
                <div class="relative h-full w-full">
                    <img class="w-full h-full object-cover" src="<?php echo $post_image; ?>" alt="<?php echo htmlspecialchars($featured_post['title']); ?>" />
                    <div class="blog-overlay"></div>
                    <div class="absolute inset-0 flex flex-col justify-end p-8 lg:p-12">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-secondary text-primary text-xs font-bold rounded-full"><?php echo strtoupper(htmlspecialchars($featured_post['category'])); ?></span>
                            <span class="text-white/80 text-sm font-medium"><i class="fa-regular fa-clock mr-1"></i> <?php echo htmlspecialchars($featured_post['reading_time']); ?> min lectura</span>
                        </div>
                        <h3 class="blog-title text-3xl lg:text-5xl font-bold text-white mb-4 leading-tight max-w-4xl">
                            <?php echo htmlspecialchars($featured_post['title']); ?>
                        </h3>
                        <p class="text-white/90 text-lg mb-6 max-w-3xl leading-relaxed">
                            <?php echo htmlspecialchars($featured_post['excerpt']); ?>
                        </p>
                        <div class="flex items-center gap-4">
                            <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-5.jpg" alt="Author" class="w-12 h-12 rounded-full border-2 border-white">
                            <div>
                                <div class="text-white font-bold"><?php echo htmlspecialchars($featured_post['author']); ?></div>
                                <div class="text-white/70 text-sm"><?php echo date('d F Y', strtotime($featured_post['created_at'])); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section id="blog-grid-main" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Últimas Publicaciones</h2>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <span class="font-medium">Ordenar por:</span>
                    <select class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-primary">
                        <option>Más Reciente</option>
                        <option>Más Popular</option>
                        <option>Más Leído</option>
                    </select>
                </div>
            </div>

            <?php if (!empty($posts)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <?php if (empty($posts)): ?>
                    <p class="text-sm text-gray-500 col-span-full">
                        Aún no hay artículos publicados.
                    </p>
                <?php else: ?>
                    <?php foreach ($posts as $post):
                        $id    = $post['id'] ?? '';
                        $title = htmlspecialchars($post['title'] ?? 'Artículo del blog', ENT_QUOTES, 'UTF-8');
                        $desc  = htmlspecialchars($post['description'] ?? '', ENT_QUOTES, 'UTF-8');
                        $date  = htmlspecialchars($post['created_at'] ?? '', ENT_QUOTES, 'UTF-8');
                        $img   = $post['featured_image'] ?? '';
                        // Si no hay imagen, usar una imagen por defecto
                        if ($img !== '' && $img[0] === '/') {
                            $imgSrc = $img;
                        } elseif ($img !== '') {
                            $imgSrc = '/dashboard/blog/uploads/' . $img;
                        } else {
                            $imgSrc = 'https://storage.googleapis.com/uxpilot-auth.appspot.com/772f479b55-9fbadf246b4a6e6f5a53.png';
                        }
                        $url = '/blog-post.php?id=' . urlencode($id);
                    ?>
                    <a href="<?php echo $url; ?>" class="blog-card h-[420px] cursor-pointer block">
                        <div class="relative h-full w-full">
                            <img class="w-full h-full object-cover" src="<?php echo $imgSrc; ?>" alt="<?php echo $title; ?>" />
                            <div class="blog-overlay"></div>
                            <div class="absolute inset-0 flex flex-col justify-end p-6">
                                <span class="px-3 py-1 bg-success/90 text-white text-xs font-bold rounded-full mb-3 self-start">
                                    BLOG
                                </span>
                                <h3 class="blog-title text-2xl font-bold text-white mb-3 leading-tight">
                                    <?php echo $title; ?>
                                </h3>
                                <?php if (!empty($desc)): ?>
                                    <p class="text-white/80 text-sm mb-4">
                                        <?php echo mb_strlen($desc) > 120 ? mb_substr($desc, 0, 117) . '...' : $desc; ?>
                                    </p>
                                <?php endif; ?>
                                <div class="flex items-center justify-between text-white/70 text-xs">
                                    <?php if (!empty($date)): ?>
                                        <span><i class="fa-regular fa-calendar mr-1"></i> <?php echo $date; ?></span>
                                    <?php endif; ?>
                                    <span><i class="fa-regular fa-clock mr-1"></i> Lectura</span>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if (count($posts) > 4): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                <?php 
                $secondary_posts = array_slice($posts, 4, 2); // Los siguientes 2 posts
                foreach ($secondary_posts as $index => $post): 
                    $image_path = '../dashboard/blog/uploads/' . $post['image'];
                    $fallback_images = [
                        'https://storage.googleapis.com/uxpilot-auth.appspot.com/ce6cd577f4-7cc681d912741acd8f42.png',
                        'https://storage.googleapis.com/uxpilot-auth.appspot.com/b735a76f6b-934ee96320ae79cad333.png'
                    ];
                    $post_image = file_exists($image_path) ? $image_path : $fallback_images[$index % 2];
                ?>
                <div class="blog-card h-[380px] cursor-pointer" onclick="window.location.href='/blog-post.php?id=<?php echo $post['id']; ?>'">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="<?php echo $post_image; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-6">
                            <span class="px-3 py-1 bg-primary/90 text-white text-xs font-bold rounded-full mb-3 self-start"><?php echo strtoupper(htmlspecialchars($post['category'])); ?></span>
                            <h3 class="blog-title text-2xl font-bold text-white mb-3 leading-tight">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </h3>
                            <p class="text-white/80 text-sm mb-4">
                                <?php echo htmlspecialchars($post['excerpt']); ?>
                            </p>
                            <div class="flex items-center justify-between text-white/70 text-xs">
                                <span><i class="fa-regular fa-calendar mr-1"></i> <?php echo date('d M Y', strtotime($post['created_at'])); ?></span>
                                <span><i class="fa-regular fa-clock mr-1"></i> <?php echo htmlspecialchars($post['reading_time']); ?> min</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (count($posts) > 6): ?>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <?php 
                $tertiary_posts = array_slice($posts, 6, 3); // Los siguientes 3 posts
                foreach ($tertiary_posts as $index => $post): 
                    $image_path = '../dashboard/blog/uploads/' . $post['image'];
                    $fallback_images = [
                        'https://storage.googleapis.com/uxpilot-auth.appspot.com/c9b5102be7-fd557db96a4230709754.png',
                        'https://storage.googleapis.com/uxpilot-auth.appspot.com/58322bc037-4f360d4ebd542eb634dd.png',
                        'https://storage.googleapis.com/uxpilot-auth.appspot.com/3eccbb46ce-e8314103389d9af69286.png'
                    ];
                    $post_image = file_exists($image_path) ? $image_path : $fallback_images[$index % 3];
                ?>
                <div class="blog-card h-[360px] cursor-pointer" onclick="window.location.href='/blog-post.php?id=<?php echo $post['id']; ?>'">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="<?php echo $post_image; ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-6">
                            <span class="px-3 py-1 bg-danger/90 text-white text-xs font-bold rounded-full mb-3 self-start"><?php echo strtoupper(htmlspecialchars($post['category'])); ?></span>
                            <h3 class="blog-title text-xl font-bold text-white mb-3 leading-tight">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </h3>
                            <div class="flex items-center justify-between text-white/70 text-xs mt-2">
                                <span><i class="fa-regular fa-calendar mr-1"></i> <?php echo date('d M', strtotime($post['created_at'])); ?></span>
                                <span><i class="fa-regular fa-clock mr-1"></i> <?php echo htmlspecialchars($post['reading_time']); ?> min</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php else: ?>
            <div class="text-center py-12">
                <i class="fa-solid fa-newspaper text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-600 mb-2">No hay artículos publicados aún</h3>
                <p class="text-gray-500">Pronto encontrarás contenido interesante aquí.</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <section id="blog-grid-secondary" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center mb-12">
                <i class="fa-solid fa-fire text-warning text-2xl mr-3"></i>
                <h2 class="text-3xl font-bold text-gray-900">Más Populares del Mes</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="blog-card h-[340px] cursor-pointer">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="https://storage.googleapis.com/uxpilot-auth.appspot.com/c5a044ac3e-868cf543ba004ad5cc82.png" alt="retail store employee helping customer with smile, excellent customer service, bright retail environment" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-5">
                            <span class="px-2 py-1 bg-warning/90 text-white text-xs font-bold rounded-full mb-2 self-start">RETAIL</span>
                            <h3 class="blog-title text-lg font-bold text-white mb-2 leading-tight">
                                Retail: Mejora tu Reputación en 30 Días
                            </h3>
                            <div class="flex items-center text-white/70 text-xs">
                                <span><i class="fa-solid fa-eye mr-1"></i> 2.3k vistas</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="blog-card h-[340px] cursor-pointer">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="https://storage.googleapis.com/uxpilot-auth.appspot.com/8db6f73802-f955c2f502f8cfe6e018.png" alt="automated chatbot interface on smartphone, AI customer support, modern tech illustration" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-5">
                            <span class="px-2 py-1 bg-secondary/90 text-primary text-xs font-bold rounded-full mb-2 self-start">AUTOMATIZACIÓN</span>
                            <h3 class="blog-title text-lg font-bold text-white mb-2 leading-tight">
                                Chatbots vs Respuestas Humanas: Qué Funciona
                            </h3>
                            <div class="flex items-center text-white/70 text-xs">
                                <span><i class="fa-solid fa-eye mr-1"></i> 1.9k vistas</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="blog-card h-[340px] cursor-pointer">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="https://storage.googleapis.com/uxpilot-auth.appspot.com/552e4a87ec-fd513ddc835cab96e62f.png" alt="google maps interface showing business location and reviews, mobile app screenshot, clean UI" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-5">
                            <span class="px-2 py-1 bg-success/90 text-white text-xs font-bold rounded-full mb-2 self-start">GOOGLE</span>
                            <h3 class="blog-title text-lg font-bold text-white mb-2 leading-tight">
                                Optimiza tu Perfil de Google Business 2024
                            </h3>
                            <div class="flex items-center text-white/70 text-xs">
                                <span><i class="fa-solid fa-eye mr-1"></i> 1.7k vistas</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="blog-card h-[340px] cursor-pointer">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="https://storage.googleapis.com/uxpilot-auth.appspot.com/83edfece68-35f9a7ddd7243c44f1f5.png" alt="team celebrating success in office, business achievement, positive corporate culture" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-5">
                            <span class="px-2 py-1 bg-primary/90 text-white text-xs font-bold rounded-full mb-2 self-start">CULTURA</span>
                            <h3 class="blog-title text-lg font-bold text-white mb-2 leading-tight">
                                Construyendo una Cultura Customer-Centric
                            </h3>
                            <div class="flex items-center text-white/70 text-xs">
                                <span><i class="fa-solid fa-eye mr-1"></i> 1.5k vistas</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="blog-grid-industry" class="py-20 bg-neutral text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Insights por Industria</h2>
                <p class="text-gray-400 max-w-2xl mx-auto">
                    Contenido especializado según tu sector de negocio
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="blog-card h-[400px] cursor-pointer">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="https://storage.googleapis.com/uxpilot-auth.appspot.com/1b34a02f32-a5c427cb2653504d782e.png" alt="luxury hotel lobby with modern design, hospitality industry, elegant architecture" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-6">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fa-solid fa-hotel text-secondary text-xl"></i>
                                <span class="text-secondary font-bold text-sm uppercase tracking-wide">Hostelería</span>
                            </div>
                            <h3 class="blog-title text-2xl font-bold text-white mb-3 leading-tight">
                                Gestión de Reseñas en Temporada Alta
                            </h3>
                            <p class="text-white/80 text-sm mb-4">
                                Estrategias específicas para hoteles y restaurantes durante períodos de alta demanda.
                            </p>
                            <div class="flex items-center text-white/70 text-xs">
                                <span><i class="fa-regular fa-calendar mr-1"></i> 20 Feb 2024</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="blog-card h-[400px] cursor-pointer">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="https://storage.googleapis.com/uxpilot-auth.appspot.com/47ae3dcf80-46eecf4f72b456d95eb0.png" alt="modern bank interior with customers and tellers, financial services, professional banking environment" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-6">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fa-solid fa-building-columns text-secondary text-xl"></i>
                                <span class="text-secondary font-bold text-sm uppercase tracking-wide">Banca & Finanzas</span>
                            </div>
                            <h3 class="blog-title text-2xl font-bold text-white mb-3 leading-tight">
                                Compliance y Gestión de Quejas Financieras
                            </h3>
                            <p class="text-white/80 text-sm mb-4">
                                Cómo manejar feedback sensible cumpliendo regulaciones del sector.
                            </p>
                            <div class="flex items-center text-white/70 text-xs">
                                <span><i class="fa-regular fa-calendar mr-1"></i> 18 Feb 2024</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="blog-card h-[400px] cursor-pointer">
                    <div class="relative h-full w-full">
                        <img class="w-full h-full object-cover" src="https://storage.googleapis.com/uxpilot-auth.appspot.com/61397d13ea-ce0995607a4e0f00e3b9.png" alt="medical clinic waiting room with patients, healthcare industry, clean clinical environment" />
                        <div class="blog-overlay"></div>
                        <div class="absolute inset-0 flex flex-col justify-end p-6">
                            <div class="flex items-center gap-2 mb-3">
                                <i class="fa-solid fa-hospital text-secondary text-xl"></i>
                                <span class="text-secondary font-bold text-sm uppercase tracking-wide">Salud</span>
                            </div>
                            <h3 class="blog-title text-2xl font-bold text-white mb-3 leading-tight">
                                Reputación Médica: Privacidad y Transparencia
                            </h3>
                            <p class="text-white/80 text-sm mb-4">
                                Balance entre responder reseñas y proteger información médica del paciente.
                            </p>
                            <div class="flex items-center text-white/70 text-xs">
                                <span><i class="fa-regular fa-calendar mr-1"></i> 15 Feb 2024</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="newsletter-cta" class="py-20 bg-gradient-to-r from-primary to-blue-700 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, #ffffff 1px, transparent 1px); background-size: 20px 20px;"></div>
        
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="w-16 h-16 bg-secondary rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                <i class="fa-solid fa-envelope-open-text text-primary text-2xl"></i>
            </div>
            <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">
                Recibe Insights Semanales Directamente en tu Inbox
            </h2>
            <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">
                Únete a más de 5,000 profesionales de CX que reciben estrategias accionables cada semana.
            </p>
            
            <form class="flex flex-col sm:flex-row gap-4 max-w-xl mx-auto mb-6">
                <input type="email" placeholder="tu@empresa.com" class="flex-1 px-6 py-4 rounded-lg text-gray-900 focus:outline-none focus:ring-4 focus:ring-secondary/50 shadow-lg">
                <button type="button" class="px-8 py-4 bg-secondary text-primary font-bold rounded-lg hover:bg-cyan-400 transition-colors shadow-lg whitespace-nowrap">
                    Suscribirme Gratis
                </button>
            </form>
            
            <p class="text-blue-200 text-sm">
                <i class="fa-solid fa-shield-halved mr-1"></i> Sin spam. Cancela cuando quieras.
            </p>
        </div>
    </section>

    <section id="pagination" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-center items-center gap-2">
                <button class="w-10 h-10 rounded-lg border border-gray-300 flex items-center justify-center text-gray-400 hover:border-primary hover:text-primary transition-colors">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button class="w-10 h-10 rounded-lg bg-primary text-white font-bold">1</button>
                <button class="w-10 h-10 rounded-lg border border-gray-300 text-neutral hover:border-primary hover:text-primary transition-colors">2</button>
                <button class="w-10 h-10 rounded-lg border border-gray-300 text-neutral hover:border-primary hover:text-primary transition-colors">3</button>
                <button class="w-10 h-10 rounded-lg border border-gray-300 text-neutral hover:border-primary hover:text-primary transition-colors">4</button>
                <span class="text-gray-400 px-2">...</span>
                <button class="w-10 h-10 rounded-lg border border-gray-300 text-neutral hover:border-primary hover:text-primary transition-colors">12</button>
                <button class="w-10 h-10 rounded-lg border border-gray-300 flex items-center justify-center text-neutral hover:border-primary hover:text-primary transition-colors">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </section>

    <footer id="footer" class="bg-neutral text-white py-12 border-t border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <div class="flex items-center mb-4">
                        <div class="w-8 h-8 bg-primary rounded flex items-center justify-center mr-2">
                            <i class="fa-solid fa-chart-pie text-white text-sm"></i>
                        </div>
                        <span class="font-bold text-xl tracking-tight">Analytee</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Plataforma líder en gestión de reputación online y análisis de experiencia de cliente impulsada por IA.
                    </p>
                    <div class="flex space-x-4 mt-6">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fa-brands fa-linkedin text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fa-brands fa-twitter text-xl"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors"><i class="fa-brands fa-instagram text-xl"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4">Producto</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-secondary transition-colors">Características</a></li>
                        <li><a href="#" class="hover:text-secondary transition-colors">Precios</a></li>
                        <li><a href="#" class="hover:text-secondary transition-colors">Casos de Uso</a></li>
                        <li><a href="#" class="hover:text-secondary transition-colors">API</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Recursos</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/blog/" class="hover:text-secondary transition-colors">Blog</a></li>
                        <li><a href="#" class="hover:text-secondary transition-colors">Guías ORM</a></li>
                        <li><a href="#" class="hover:text-secondary transition-colors">Webinars</a></li>
                        <li><a href="#" class="hover:text-secondary transition-colors">Soporte</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Legal</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="/politica-privacidad.html" class="hover:text-secondary transition-colors">Privacidad</a></li>
                        <li><a href="/terminos-condiciones.html" class="hover:text-secondary transition-colors">Términos</a></li>
                        <li><a href="/politica-cookies.html" class="hover:text-secondary transition-colors">Cookies</a></li>
                        <li><a href="#" class="hover:text-secondary transition-colors">Seguridad</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-sm text-gray-500 text-center md:text-left mb-4 md:mb-0">
                    &copy; 2024 Analytee Inc. Todos los derechos reservados.
                </p>
                <div class="text-sm text-gray-500 flex items-center">
                    <i class="fa-solid fa-globe mr-2"></i> Español
                </div>
            </div>
        </div>
    </footer>

</body>
</html>