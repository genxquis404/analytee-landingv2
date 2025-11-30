<?php
require_once(__DIR__ . '/../auth.php');
require_once(__DIR__ . '/../security.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análisis ORM+CX Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.plot.ly/plotly-3.1.1.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>::-webkit-scrollbar { display: none;}</style>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#2563eb',
                        secondary: '#1e40af',
                        accent: '#3b82f6',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 font-sans">

<div id="app-container" class="flex h-screen w-full">
    
    <!-- Sidebar -->
    <aside id="sidebar" class="w-72 bg-dark text-slate-300 flex flex-col border-r border-slate-800 shadow-xl flex-shrink-0 transition-all duration-300">
        <!-- Logo Section -->
        <div class="h-16 flex items-center px-6 border-b border-slate-800 bg-dark z-10">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 flex items-center justify-center bg-primary rounded-lg text-white font-bold text-xl">
                    <i class="fa-solid fa-chart-line text-sm"></i>
                </div>
                <span class="text-white font-bold text-lg tracking-tight">AdminPanel</span>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto sidebar-scroll py-4 px-3 space-y-1">
            
            <!-- Main -->
            <a href="../index.php" class="flex items-center gap-3 px-3 py-2.5 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-gauge w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="font-medium text-sm">Dashboard Principal</span>
            </a>

            <!-- ORM+CX Section -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">ORM+CX</div>
            <a href="index.php" class="flex items-center gap-3 px-3 py-2.5 text-white bg-primary rounded-lg shadow-sm group transition-all">
                <i class="fa-solid fa-chart-line w-5 text-center"></i>
                <span class="font-medium text-sm">Dashboard</span>
            </a>
            <a href="settings.php" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-gear w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Configuración</span>
            </a>
            <a href="prompt.php" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-wand-magic-sparkles w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Prompt</span>
            </a>

            <!-- Content & Comm -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Content & Support</div>
            <a href="../blog/index.php" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-blog w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Blogs</span>
            </a>
            <a href="../faq/index.php" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-circle-question w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">FAQs</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-headset w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Support</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-envelope w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Mail System</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-bell w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Manual Notifications</span>
            </a>

            <!-- AI System -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">AI System</div>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-server w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Proxies</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-robot w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">AI Settings</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-chart-pie w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">AI Report</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-wand-magic-sparkles w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">AI Templates</span>
            </a>

            <!-- Finance -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Finance</div>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-box-open w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Plans</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-coins w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Credit Rates</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-ticket w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Coupons</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-handshake w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Affiliate</span>
            </a>
            <div class="group relative" x-data="{open: false}">
                <button class="w-full flex items-center justify-between px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors text-left">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-money-bill-wave w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                        <span class="text-sm">Payments</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs"></i>
                </button>
                <!-- Submenu simulation for visual completeness -->
                <div class="pl-10 pr-2 space-y-1 mt-1">
                    <a href="#" class="block py-1.5 text-xs text-slate-400 hover:text-white">Payment Report</a>
                    <a href="#" class="block py-1.5 text-xs text-slate-400 hover:text-white">History</a>
                    <a href="#" class="block py-1.5 text-xs text-slate-400 hover:text-white">Subscriptions</a>
                </div>
            </div>

            <!-- Users -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">User Portal</div>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-users w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Users</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-file-user w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">User Report</span>
            </a>

            <!-- System -->
            <div class="pt-4 pb-1 px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">System</div>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-palette w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Themes</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-gear w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Settings</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-store w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Marketplace</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-code w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">API Integration</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-language w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Languages</span>
            </a>
             <a href="#" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group mb-20">
                <i class="fa-solid fa-clock w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Crons</span>
            </a>
        </nav>

        <!-- User Plan Status (Footer) -->
        <div class="p-4 bg-slate-800 border-t border-slate-700">
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs font-semibold text-slate-400 uppercase">Your Plan</span>
                <span class="px-2 py-0.5 bg-success/20 text-success text-[10px] font-bold rounded-full uppercase">Active</span>
            </div>
            <h4 class="text-white font-bold text-sm mb-1">Started Plan</h4>
            <p class="text-xs text-slate-400 mb-3">Expire: Unlimited</p>
            
            <div class="flex justify-between text-xs text-slate-300 mb-1">
                <span>Credits used</span>
                <span>84 / 100k</span>
            </div>
            <div class="w-full bg-slate-700 rounded-full h-1.5">
                <div class="bg-gradient-to-r from-blue-500 to-cyan-400 h-1.5 rounded-full" style="width: 8%"></div>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main id="main-content" class="flex-1 flex flex-col overflow-hidden relative bg-gray-50/50">
        
        <!-- Top Header -->
        <header id="header" class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 z-10 shadow-sm">
            <!-- Left: Search & Breadcrumb -->
            <div class="flex items-center gap-4">
                <button class="text-slate-500 hover:text-slate-800 lg:hidden">
                    <i class="fa-solid fa-bars text-xl"></i>
                </button>
                <div class="relative hidden md:block">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="text" placeholder="Buscar..." class="pl-9 pr-4 py-2 bg-gray-100 border-none rounded-lg text-sm focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all w-64 text-slate-700 placeholder-slate-400 outline-none">
                </div>
            </div>

            <!-- Right: Actions & Profile -->
            <div class="flex items-center gap-4">
                <button class="w-9 h-9 rounded-full flex items-center justify-center text-slate-500 hover:bg-gray-100 transition-colors relative">
                    <i class="fa-regular fa-bell"></i>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-danger rounded-full border-2 border-white"></span>
                </button>
                <button class="w-9 h-9 rounded-full flex items-center justify-center text-slate-500 hover:bg-gray-100 transition-colors">
                    <i class="fa-solid fa-moon"></i>
                </button>
                <div class="h-8 w-px bg-gray-200 mx-1"></div>
                <div class="flex items-center gap-3 cursor-pointer p-1 hover:bg-gray-100 rounded-lg transition-colors">
                    <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-3.jpg" alt="Admin" class="w-9 h-9 rounded-full object-cover border border-gray-200">
                    <div class="hidden md:block text-left">
                        <p class="text-sm font-semibold text-slate-800 leading-tight"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></p>
                        <p class="text-xs text-slate-500">Super Admin</p>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs text-slate-400"></i>
                </div>
                <form method="post" action="../logout.php" class="inline">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Logout</button>
                </form>
            </div>
        </header>

        <!-- ORM+CX Submenu -->
        <div class="bg-white border-b border-gray-200 px-6 py-3">
            <div class="flex items-center space-x-6">
                <a href="index.php" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg">Dashboard</a>
                <a href="settings.php" class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">Configuración</a>
                <a href="prompt.php" class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">Prompt</a>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="flex-1 overflow-y-auto p-6">
            <div class="max-w-7xl mx-auto">
                
                <!-- Page Title -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-800">Análisis ORM+CX</h1>
                    <p class="text-slate-500">Análisis de reputación online y experiencia de cliente</p>
                </div>

                <!-- BLOQUE A: METADATA -->
                <div class="p-6 bg-white shadow rounded mb-8">
                    <h2 class="text-xl font-semibold mb-4">Información del negocio (Google Places)</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex flex-col">
                            <label class="font-medium mb-1">Place ID</label>
                            <input id="place_input" type="text" class="border rounded p-2" placeholder="Ej: ChIJ154ZalOipBIR7w8jr2p4V1U">
                        </div>
                        <div class="flex items-end">
                            <button id="btn_load_place" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded w-full">
                                Cargar Metadata
                            </button>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="text-lg font-semibold mb-2">Datos oficiales</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div><span class="font-bold">Nombre:</span> <span id="meta_name" class="ml-2">—</span></div>
                            <div><span class="font-bold">Dirección:</span> <span id="meta_address" class="ml-2">—</span></div>
                            <div><span class="font-bold">Rating:</span> <span id="meta_rating" class="ml-2">—</span></div>
                            <div><span class="font-bold">Total Reseñas:</span> <span id="meta_reviews_total" class="ml-2">—</span></div>
                        </div>
                    </div>
                </div>
                <!-- FIN BLOQUE A -->

                <!-- BLOQUE B: UPLOAD CSV -->
                <div class="p-6 bg-white shadow rounded mb-8">
                    <h2 class="text-xl font-semibold mb-4">Subir archivo CSV de reseñas</h2>
                    <input id="csv_input" type="file" accept=".csv" class="border p-3 rounded w-full bg-gray-50">
                    <p class="mt-2 text-sm text-gray-500">El archivo debe ser generado por tu scraper local.</p>
                </div>
                <!-- FIN BLOQUE B -->

                <!-- BLOQUE C: ACCIÓN IA -->
                <div class="p-6 bg-white shadow rounded mb-8">
                    <h2 class="text-xl font-semibold mb-4">Procesar Análisis ORM + CX</h2>
                    <div class="flex gap-4">
                        <button id="btn_run_analysis" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                            Ejecutar análisis IA
                        </button>
                        <button id="btn_reload_results" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                            Actualizar resultados
                        </button>
                    </div>
                </div>
                <!-- FIN BLOQUE C -->

                <section id="upload-section" class="mb-8">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-2xl font-bold text-slate-900 mb-2">Subir Datos de Reseñas</h2>
                                <p class="text-slate-600">Sube tus archivos CSV o TXT con reseñas de Google Maps para análisis con IA</p>
                            </div>
                            <div class="flex items-center space-x-2 bg-blue-50 px-4 py-2 rounded-lg">
                                <i class="fa-solid fa-circle-info text-primary"></i>
                                <span class="text-sm font-medium text-primary">Soportado: CSV, TXT</span>
                            </div>
                        </div>
                        
                        <div id="dropzone" class="border-2 border-dashed border-slate-300 rounded-xl p-12 text-center hover:border-primary hover:bg-blue-50 transition-all cursor-pointer">
                            <div class="flex flex-col items-center">
                                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                                    <i class="fa-solid fa-cloud-arrow-up text-primary text-3xl"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-slate-900 mb-2">Arrastra y suelta tus archivos aquí</h3>
                                <p class="text-slate-600 mb-4">o haz clic para explorar en tu computadora</p>
                                <button class="px-6 py-3 bg-primary hover:bg-secondary text-white font-medium rounded-lg transition-colors">
                                    <i class="fa-solid fa-folder-open mr-2"></i>Explorar Archivos
                                </button>
                                <p class="text-xs text-slate-500 mt-4">Tamaño máximo de archivo: 50MB</p>
                            </div>
                        </div>

                        <div id="uploaded-files" class="mt-6 space-y-3">
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-200">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-file-csv text-green-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-slate-900">reviews_dataset_2024.csv</h4>
                                        <p class="text-sm text-slate-500">2.4 MB • Subido hace 2 minutos</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">Listo</span>
                                    <button class="w-9 h-9 rounded-lg hover:bg-slate-200 flex items-center justify-center">
                                        <i class="fa-solid fa-trash text-slate-400"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg border border-slate-200">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-file-lines text-blue-600 text-xl"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-slate-900">additional_comments.txt</h4>
                                        <p class="text-sm text-slate-500">156 KB • Subido hace 5 minutos</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">Listo</span>
                                    <button class="w-9 h-9 rounded-lg hover:bg-slate-200 flex items-center justify-center">
                                        <i class="fa-solid fa-trash text-slate-400"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-between">
                            <div class="flex items-center space-x-4">
                                <button class="px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium rounded-lg transition-colors">
                                    <i class="fa-solid fa-rotate-right mr-2"></i>Limpiar Todo
                                </button>
                            </div>
                            <button id="analyze-btn" class="px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg shadow-lg shadow-blue-500/30 transition-all">
                                <i class="fa-solid fa-wand-magic-sparkles mr-2"></i>Iniciar Análisis IA
                            </button>
                        </div>
                    </div>
                </section>

                <section id="analysis-overview" class="mb-8">
                    <div class="grid grid-cols-4 gap-6">
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-star text-blue-600 text-xl"></i>
                                </div>
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">+12%</span>
                            </div>
                            <h3 class="text-3xl font-bold text-slate-900 mb-1">4.6</h3>
                            <p class="text-sm text-slate-600">Calificación Promedio</p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-comments text-purple-600 text-xl"></i>
                                </div>
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">+8%</span>
                            </div>
                            <h3 class="text-3xl font-bold text-slate-900 mb-1">12,847</h3>
                            <p class="text-sm text-slate-600">Total de Reseñas</p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-face-smile text-green-600 text-xl"></i>
                                </div>
                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">+5%</span>
                            </div>
                            <h3 class="text-3xl font-bold text-slate-900 mb-1">87%</h3>
                            <p class="text-sm text-slate-600">Sentimiento Positivo</p>
                        </div>
                        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-clock text-amber-600 text-xl"></i>
                                </div>
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">2.3h</span>
                            </div>
                            <h3 class="text-3xl font-bold text-slate-900 mb-1">3.2h</h3>
                            <p class="text-sm text-slate-600">Tiempo Resp. Promedio</p>
                        </div>
                    </div>
                </section>

                <!-- BLOQUE D: MÉTRICAS DINÁMICAS -->
                <section id="metrics-dynamic" class="mb-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="p-6 bg-white shadow rounded">
                            <h3 class="font-semibold text-sm text-gray-600">Total de reseñas</h3>
                            <p class="text-3xl font-bold mt-2" id="stat_total_reviews">—</p>
                        </div>
                        <div class="p-6 bg-white shadow rounded">
                            <h3 class="font-semibold text-sm text-gray-600">Rating promedio</h3>
                            <p class="text-3xl font-bold mt-2" id="stat_avg_rating">—</p>
                        </div>
                        <div class="p-6 bg-white shadow rounded">
                            <h3 class="font-semibold text-sm text-gray-600">Estado análisis</h3>
                            <p class="text-xl font-semibold mt-2" id="stat_status">—</p>
                        </div>
                    </div>
                    <!-- FIN BLOQUE D -->
                </section>

                <section id="analysis-results" class="mb-8">
                    <div class="grid grid-cols-3 gap-6">
                        <div class="col-span-2">
                            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h2 class="text-xl font-bold text-slate-900">Análisis de Distribución de Calificaciones</h2>
                                    <select class="px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium text-slate-700">
                                        <option>Últimos 30 Días</option>
                                        <option>Últimos 90 Días</option>
                                        <option>Último Año</option>
                                        <option>Todo el Tiempo</option>
                                    </select>
                                </div>
                                <div id="rating-chart" style="height: 400px;"></div>
                            </div>

                            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <h2 class="text-xl font-bold text-slate-900">Tendencia de Sentimiento en el Tiempo</h2>
                                    <div class="flex items-center space-x-2">
                                        <button class="px-3 py-1.5 bg-primary text-white text-xs font-medium rounded-lg">Semana</button>
                                        <button class="px-3 py-1.5 bg-slate-100 text-slate-600 text-xs font-medium rounded-lg hover:bg-slate-200">Mes</button>
                                        <button class="px-3 py-1.5 bg-slate-100 text-slate-600 text-xs font-medium rounded-lg hover:bg-slate-200">Año</button>
                                    </div>
                                </div>
                                <div id="sentiment-chart" style="height: 400px;"></div>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                                <h3 class="text-lg font-bold text-slate-900 mb-4">Desglose de Sentimiento</h3>
                                <div id="sentiment-pie-chart" style="height: 300px;"></div>
                                <div class="mt-6 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                            <span class="text-sm font-medium text-slate-700">Positivo</span>
                                        </div>
                                        <span class="text-sm font-bold text-slate-900">11,177</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-3 h-3 bg-amber-500 rounded-full"></div>
                                            <span class="text-sm font-medium text-slate-700">Neutral</span>
                                        </div>
                                        <span class="text-sm font-bold text-slate-900">1,284</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                            <span class="text-sm font-medium text-slate-700">Negativo</span>
                                        </div>
                                        <span class="text-sm font-bold text-slate-900">386</span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl shadow-lg p-6 text-white">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                                        <i class="fa-solid fa-sparkles text-white text-xl"></i>
                                    </div>
                                    <span class="px-3 py-1 bg-white/20 text-white text-xs font-semibold rounded-full">Insight IA</span>
                                </div>
                                <h3 class="text-lg font-bold mb-3">Hallazgos Clave</h3>
                                <ul class="space-y-2 text-sm">
                                    <li class="flex items-start space-x-2">
                                        <i class="fa-solid fa-check mt-0.5"></i>
                                        <span>El servicio al cliente es elogiado en 78% de las reseñas</span>
                                    </li>
                                    <li class="flex items-start space-x-2">
                                        <i class="fa-solid fa-check mt-0.5"></i>
                                        <span>Tiempos de espera mencionados negativamente en 23%</span>
                                    </li>
                                    <li class="flex items-start space-x-2">
                                        <i class="fa-solid fa-check mt-0.5"></i>
                                        <span>Calidad del producto calificada como excelente por 89%</span>
                                    </li>
                                    <li class="flex items-start space-x-2">
                                        <i class="fa-solid fa-check mt-0.5"></i>
                                        <span>Accesibilidad de la ubicación necesita mejora</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="keyword-analysis" class="mb-8">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-slate-900 mb-1">Palabras Clave y Temas Principales</h2>
                                <p class="text-sm text-slate-600">Temas más mencionados en las reseñas de clientes</p>
                            </div>
                            <button class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg text-sm">
                                <i class="fa-solid fa-filter mr-2"></i>Filtrar
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-5 gap-4 mb-6">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-2xl font-bold text-blue-700">1,847</span>
                                    <i class="fa-solid fa-users text-blue-600"></i>
                                </div>
                                <p class="text-sm font-medium text-blue-900">Servicio al Cliente</p>
                                <div class="mt-2 flex items-center text-xs text-blue-700">
                                    <i class="fa-solid fa-arrow-up mr-1"></i>
                                    <span>+15%</span>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-2xl font-bold text-green-700">1,523</span>
                                    <i class="fa-solid fa-box text-green-600"></i>
                                </div>
                                <p class="text-sm font-medium text-green-900">Calidad del Producto</p>
                                <div class="mt-2 flex items-center text-xs text-green-700">
                                    <i class="fa-solid fa-arrow-up mr-1"></i>
                                    <span>+8%</span>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-2xl font-bold text-purple-700">1,289</span>
                                    <i class="fa-solid fa-clock text-purple-600"></i>
                                </div>
                                <p class="text-sm font-medium text-purple-900">Tiempo de Espera</p>
                                <div class="mt-2 flex items-center text-xs text-red-700">
                                    <i class="fa-solid fa-arrow-down mr-1"></i>
                                    <span>-12%</span>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl p-4 border border-amber-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-2xl font-bold text-amber-700">1,156</span>
                                    <i class="fa-solid fa-location-dot text-amber-600"></i>
                                </div>
                                <p class="text-sm font-medium text-amber-900">Ubicación</p>
                                <div class="mt-2 flex items-center text-xs text-amber-700">
                                    <i class="fa-solid fa-arrow-up mr-1"></i>
                                    <span>+5%</span>
                                </div>
                            </div>
                            <div class="bg-gradient-to-br from-rose-50 to-rose-100 rounded-xl p-4 border border-rose-200">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-2xl font-bold text-rose-700">967</span>
                                    <i class="fa-solid fa-dollar-sign text-rose-600"></i>
                                </div>
                                <p class="text-sm font-medium text-rose-900">Precios</p>
                                <div class="mt-2 flex items-center text-xs text-green-700">
                                    <i class="fa-solid fa-arrow-up mr-1"></i>
                                    <span>+3%</span>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900 mb-3 flex items-center">
                                    <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                    Palabras Clave Positivas
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">excelente servicio</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">personal amable</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">alta calidad</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">gran experiencia</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">muy recomendado</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">entrega rápida</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">profesional</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">instalaciones limpias</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">buena relación calidad-precio</span>
                                    <span class="px-3 py-1.5 bg-green-50 text-green-700 text-sm font-medium rounded-lg border border-green-200">servicial</span>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-slate-900 mb-3 flex items-center">
                                    <div class="w-2 h-2 bg-red-500 rounded-full mr-2"></div>
                                    Palabras Clave Negativas
                                </h3>
                                <div class="flex flex-wrap gap-2">
                                    <span class="px-3 py-1.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg border border-red-200">larga espera</span>
                                    <span class="px-3 py-1.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg border border-red-200">mal servicio</span>
                                    <span class="px-3 py-1.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg border border-red-200">caro</span>
                                    <span class="px-3 py-1.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg border border-red-200">personal grosero</span>
                                    <span class="px-3 py-1.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg border border-red-200">problemas de estacionamiento</span>
                                    <span class="px-3 py-1.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg border border-red-200">decepcionante</span>
                                    <span class="px-3 py-1.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg border border-red-200">no vale la pena</span>
                                    <span class="px-3 py-1.5 bg-red-50 text-red-700 text-sm font-medium rounded-lg border border-red-200">acceso difícil</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="detailed-reviews" class="mb-8">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-slate-900 mb-1">Análisis de Reseñas Recientes</h2>
                                <p class="text-sm text-slate-600">Feedback de clientes categorizado por IA con puntuaciones de sentimiento</p>
                            </div>
                            <div class="flex items-center space-x-3">
                                <select class="px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium text-slate-700">
                                    <option>Todos los Sentimientos</option>
                                    <option>Solo Positivos</option>
                                    <option>Solo Neutrales</option>
                                    <option>Solo Negativos</option>
                                </select>
                                <button class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg text-sm">
                                    <i class="fa-solid fa-download mr-2"></i>Exportar
                                </button>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="border border-slate-200 rounded-xl p-6 hover:shadow-md transition-shadow">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-5.jpg" alt="User" class="w-12 h-12 rounded-full object-cover">
                                        <div>
                                            <h4 class="font-semibold text-slate-900">Sarah Johnson</h4>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <div class="flex items-center text-amber-500">
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                </div>
                                                <span class="text-xs text-slate-500">hace 2 días</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Positivo 95%</span>
                                    </div>
                                </div>
                                <p class="text-slate-700 leading-relaxed mb-3">¡Experiencia absolutamente excepcional! El equipo de servicio al cliente fue más allá de mis expectativas para ayudarme a encontrar exactamente lo que necesitaba. Las instalaciones estaban impecables y el personal era increíblemente conocedor y amable. ¡Definitivamente volveré!</p>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-medium rounded">Servicio al Cliente</span>
                                    <span class="px-2 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded">Calidad</span>
                                    <span class="px-2 py-1 bg-green-50 text-green-700 text-xs font-medium rounded">Limpieza</span>
                                </div>
                            </div>

                            <div class="border border-slate-200 rounded-xl p-6 hover:shadow-md transition-shadow">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-3.jpg" alt="User" class="w-12 h-12 rounded-full object-cover">
                                        <div>
                                            <h4 class="font-semibold text-slate-900">Michael Chen</h4>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <div class="flex items-center text-amber-500">
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-regular fa-star text-xs"></i>
                                                    <i class="fa-regular fa-star text-xs"></i>
                                                </div>
                                                <span class="text-xs text-slate-500">hace 3 días</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-semibold rounded-full">Neutral 62%</span>
                                    </div>
                                </div>
                                <p class="text-slate-700 leading-relaxed mb-3">La calidad del producto es excelente, pero el tiempo de espera fue más largo de lo esperado. Tuve que esperar unos 45 minutos antes de ser atendido. El personal se disculpó y fue profesional, pero esto podría mejorarse durante las horas pico.</p>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-medium rounded">Tiempo de Espera</span>
                                    <span class="px-2 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded">Calidad</span>
                                </div>
                            </div>

                            <div class="border border-slate-200 rounded-xl p-6 hover:shadow-md transition-shadow">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-1.jpg" alt="User" class="w-12 h-12 rounded-full object-cover">
                                        <div>
                                            <h4 class="font-semibold text-slate-900">Emily Rodriguez</h4>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <div class="flex items-center text-amber-500">
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star-half-stroke text-xs"></i>
                                                </div>
                                                <span class="text-xs text-slate-500">hace 5 días</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Positivo 88%</span>
                                    </div>
                                </div>
                                <p class="text-slate-700 leading-relaxed mb-3">¡Excelente relación calidad-precio! Los precios son competitivos y la calidad coincide con el costo. La ubicación es conveniente con estacionamiento fácil. El personal podría ser un poco más atento, pero en general una opción sólida.</p>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-medium rounded">Precios</span>
                                    <span class="px-2 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded">Ubicación</span>
                                    <span class="px-2 py-1 bg-green-50 text-green-700 text-xs font-medium rounded">Valor</span>
                                </div>
                            </div>

                            <div class="border border-slate-200 rounded-xl p-6 hover:shadow-md transition-shadow">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <img src="https://storage.googleapis.com/uxpilot-auth.appspot.com/avatars/avatar-8.jpg" alt="User" class="w-12 h-12 rounded-full object-cover">
                                        <div>
                                            <h4 class="font-semibold text-slate-900">David Thompson</h4>
                                            <div class="flex items-center space-x-2 mt-1">
                                                <div class="flex items-center text-amber-500">
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-solid fa-star text-xs"></i>
                                                    <i class="fa-regular fa-star text-xs"></i>
                                                    <i class="fa-regular fa-star text-xs"></i>
                                                    <i class="fa-regular fa-star text-xs"></i>
                                                </div>
                                                <span class="text-xs text-slate-500">hace 1 semana</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">Negativo 78%</span>
                                    </div>
                                </div>
                                <p class="text-slate-700 leading-relaxed mb-3">Decepcionado con el servicio. El personal parecía desorganizado y me dieron información incorrecta dos veces. Los precios también son más altos que los competidores en el área. No lo recomiendo basado en esta experiencia.</p>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-1 bg-blue-50 text-blue-700 text-xs font-medium rounded">Servicio al Cliente</span>
                                    <span class="px-2 py-1 bg-purple-50 text-purple-700 text-xs font-medium rounded">Precios</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex items-center justify-center">
                            <button class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg">
                                Cargar Más Reseñas
                            </button>
                        </div>
                    </div>
                </section>

                <section id="recommendations" class="mb-8">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-slate-900 mb-1">Recomendaciones Generadas por IA</h2>
                                <p class="text-sm text-slate-600">Insights accionables basados en el análisis de reseñas</p>
                            </div>
                            <span class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white text-sm font-semibold rounded-lg">
                                <i class="fa-solid fa-robot mr-2"></i>Impulsado por IA
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="border-l-4 border-green-500 bg-green-50 rounded-lg p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-thumbs-up text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-slate-900 mb-2">Fortalezas para Aprovechar</h3>
                                        <ul class="space-y-2 text-sm text-slate-700">
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-check text-green-600 mr-2 mt-1"></i>
                                                <span>Continuar enfatizando el servicio al cliente excepcional en materiales de marketing</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-check text-green-600 mr-2 mt-1"></i>
                                                <span>Destacar la calidad del producto como diferenciador clave</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-check text-green-600 mr-2 mt-1"></i>
                                                <span>Mostrar limpieza y mantenimiento de instalaciones</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="border-l-4 border-red-500 bg-red-50 rounded-lg p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-red-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-exclamation-triangle text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-slate-900 mb-2">Áreas de Mejora</h3>
                                        <ul class="space-y-2 text-sm text-slate-700">
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-times text-red-600 mr-2 mt-1"></i>
                                                <span>Implementar sistema de gestión de colas para reducir tiempos de espera</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-times text-red-600 mr-2 mt-1"></i>
                                                <span>Mejorar accesibilidad de estacionamiento y señalización</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-times text-red-600 mr-2 mt-1"></i>
                                                <span>Revisar estrategia de precios contra competidores</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="border-l-4 border-blue-500 bg-blue-50 rounded-lg p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-lightbulb text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-slate-900 mb-2">Victorias Rápidas</h3>
                                        <ul class="space-y-2 text-sm text-slate-700">
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-star text-blue-600 mr-2 mt-1"></i>
                                                <span>Programa de capacitación del personal para gestión de horas pico</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-star text-blue-600 mr-2 mt-1"></i>
                                                <span>Implementar reservas en línea para gestionar flujo de clientes</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-star text-blue-600 mr-2 mt-1"></i>
                                                <span>Crear sección de FAQ basada en preguntas comunes</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="border-l-4 border-purple-500 bg-purple-50 rounded-lg p-6">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <i class="fa-solid fa-chart-line text-white text-xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-slate-900 mb-2">Estrategia a Largo Plazo</h3>
                                        <ul class="space-y-2 text-sm text-slate-700">
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-arrow-trend-up text-purple-600 mr-2 mt-1"></i>
                                                <span>Desarrollar programa de lealtad para retener clientes satisfechos</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-arrow-trend-up text-purple-600 mr-2 mt-1"></i>
                                                <span>Expandir instalaciones para acomodar mayor volumen</span>
                                            </li>
                                            <li class="flex items-start">
                                                <i class="fa-solid fa-arrow-trend-up text-purple-600 mr-2 mt-1"></i>
                                                <span>Implementar sistema CRM para servicio personalizado</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="download-section" class="mb-8">
                    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl p-8">
                        <div class="flex items-center justify-between">
                            <div class="text-white">
                                <h2 class="text-2xl font-bold mb-2">Descargar Reporte Completo de Análisis</h2>
                                <p class="text-blue-100 mb-4">Obtén un reporte PDF completo con todos los insights, gráficos y recomendaciones</p>
                                <div class="flex items-center space-x-6 text-sm">
                                    <div class="flex items-center space-x-2">
                                        <i class="fa-solid fa-check-circle"></i>
                                        <span>Análisis de sentimiento completo</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fa-solid fa-check-circle"></i>
                                        <span>Desglose de palabras clave</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fa-solid fa-check-circle"></i>
                                        <span>Recomendaciones de IA</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <i class="fa-solid fa-check-circle"></i>
                                        <span>Gráficos y visualizaciones</span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col space-y-3">
                                <button class="px-8 py-4 bg-white hover:bg-slate-100 text-blue-700 font-bold rounded-xl shadow-lg transition-all flex items-center space-x-3">
                                    <i class="fa-solid fa-file-pdf text-2xl"></i>
                                    <div class="text-left">
                                        <div class="text-sm">Descargar Reporte</div>
                                        <div class="text-xs text-slate-500">Formato PDF</div>
                                    </div>
                                </button>
                                <button class="px-8 py-3 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-xl transition-all flex items-center justify-center space-x-2">
                                    <i class="fa-solid fa-envelope"></i>
                                    <span>Enviar Reporte por Email</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="export-options" class="mb-8">
                    <div class="grid grid-cols-4 gap-6">
                        <button class="bg-white hover:shadow-lg border border-slate-200 rounded-xl p-6 text-center transition-all group">
                            <div class="w-16 h-16 bg-red-100 group-hover:bg-red-200 rounded-xl flex items-center justify-center mx-auto mb-3 transition-colors">
                                <i class="fa-solid fa-file-pdf text-red-600 text-2xl"></i>
                            </div>
                            <h3 class="font-semibold text-slate-900 mb-1">Exportar como PDF</h3>
                            <p class="text-xs text-slate-500">Reporte de análisis completo</p>
                        </button>
                        <button class="bg-white hover:shadow-lg border border-slate-200 rounded-xl p-6 text-center transition-all group">
                            <div class="w-16 h-16 bg-green-100 group-hover:bg-green-200 rounded-xl flex items-center justify-center mx-auto mb-3 transition-colors">
                                <i class="fa-solid fa-file-excel text-green-600 text-2xl"></i>
                            </div>
                            <h3 class="font-semibold text-slate-900 mb-1">Exportar como Excel</h3>
                            <p class="text-xs text-slate-500">Datos brutos y estadísticas</p>
                        </button>
                        <button class="bg-white hover:shadow-lg border border-slate-200 rounded-xl p-6 text-center transition-all group">
                            <div class="w-16 h-16 bg-blue-100 group-hover:bg-blue-200 rounded-xl flex items-center justify-center mx-auto mb-3 transition-colors">
                                <i class="fa-solid fa-file-word text-blue-600 text-2xl"></i>
                            </div>
                            <h3 class="font-semibold text-slate-900 mb-1">Exportar como Word</h3>
                            <p class="text-xs text-slate-500">Documento editable</p>
                        </button>
                        <button class="bg-white hover:shadow-lg border border-slate-200 rounded-xl p-6 text-center transition-all group">
                            <div class="w-16 h-16 bg-purple-100 group-hover:bg-purple-200 rounded-xl flex items-center justify-center mx-auto mb-3 transition-colors">
                                <i class="fa-solid fa-file-powerpoint text-purple-600 text-2xl"></i>
                            </div>
                            <h3 class="font-semibold text-slate-900 mb-1">Exportar como PPT</h3>
                            <p class="text-xs text-slate-500">Diapositivas de presentación</p>
                        </button>
                    </div>
                </section>

            </div>
        </div>
    </main>
</div>

<footer id="footer" class="bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-8">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-800 rounded-lg flex items-center justify-center">
                        <i class="fa-solid fa-chart-line text-white text-sm"></i>
                    </div>
                    <span class="font-bold text-slate-900">Análisis ORM+CX</span>
                </div>
                <nav class="flex items-center space-x-6">
                    <a href="#" class="text-sm text-slate-600 hover:text-slate-900">Política de Privacidad</a>
                    <a href="#" class="text-sm text-slate-600 hover:text-slate-900">Términos de Servicio</a>
                    <a href="#" class="text-sm text-slate-600 hover:text-slate-900">Documentación</a>
                    <a href="#" class="text-sm text-slate-600 hover:text-slate-900">Soporte</a>
                </nav>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-slate-500">© 2024 Análisis ORM+CX. Todos los derechos reservados.</span>
                <div class="flex items-center space-x-2">
                    <a href="#" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center">
                        <i class="fa-brands fa-twitter text-slate-600"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center">
                        <i class="fa-brands fa-linkedin text-slate-600"></i>
                    </a>
                    <a href="#" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center">
                        <i class="fa-brands fa-github text-slate-600"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
window.addEventListener('load', function() {
    try {
        var ratingData = [{
            x: ['5 Estrellas', '4 Estrellas', '3 Estrellas', '2 Estrellas', '1 Estrella'],
            y: [8234, 2847, 1284, 386, 96],
            type: 'bar',
            marker: {
                color: ['#22c55e', '#84cc16', '#eab308', '#f97316', '#ef4444']
            }
        }];

        var ratingLayout = {
            title: { text: '', font: { size: 0 } },
            xaxis: { title: 'Calificación' },
            yaxis: { title: 'Número de Reseñas' },
            margin: { t: 20, r: 20, b: 60, l: 60 },
            plot_bgcolor: '#ffffff',
            paper_bgcolor: '#ffffff',
            showlegend: false
        };

        Plotly.newPlot('rating-chart', ratingData, ratingLayout, {responsive: true, displayModeBar: false, displaylogo: false});

        var sentimentData = [
            {
                x: ['Semana 1', 'Semana 2', 'Semana 3', 'Semana 4', 'Semana 5', 'Semana 6', 'Semana 7'],
                y: [82, 85, 84, 87, 89, 88, 87],
                type: 'scatter',
                mode: 'lines',
                name: 'Positivo',
                line: { color: '#22c55e', width: 3 },
                fill: 'tozeroy'
            },
            {
                x: ['Semana 1', 'Semana 2', 'Semana 3', 'Semana 4', 'Semana 5', 'Semana 6', 'Semana 7'],
                y: [12, 10, 11, 10, 8, 9, 10],
                type: 'scatter',
                mode: 'lines',
                name: 'Neutral',
                line: { color: '#eab308', width: 3 }
            },
            {
                x: ['Semana 1', 'Semana 2', 'Semana 3', 'Semana 4', 'Semana 5', 'Semana 6', 'Semana 7'],
                y: [6, 5, 5, 3, 3, 3, 3],
                type: 'scatter',
                mode: 'lines',
                name: 'Negativo',
                line: { color: '#ef4444', width: 3 }
            }
        ];

        var sentimentLayout = {
            title: { text: '', font: { size: 0 } },
            xaxis: { title: 'Período de Tiempo' },
            yaxis: { title: 'Porcentaje (%)' },
            margin: { t: 20, r: 20, b: 60, l: 60 },
            plot_bgcolor: '#ffffff',
            paper_bgcolor: '#ffffff',
            showlegend: true,
            legend: { orientation: 'h', y: -0.2 }
        };

        Plotly.newPlot('sentiment-chart', sentimentData, sentimentLayout, {responsive: true, displayModeBar: false, displaylogo: false});

        var pieData = [{
            labels: ['Positivo', 'Neutral', 'Negativo'],
            values: [11177, 1284, 386],
            type: 'pie',
            marker: {
                colors: ['#22c55e', '#eab308', '#ef4444']
            },
            textinfo: 'percent',
            textposition: 'inside',
            hovertemplate: '%{label}<br>%{value} reseñas<br>%{percent}<extra></extra>'
        }];

        var pieLayout = {
            margin: { t: 0, r: 0, b: 0, l: 0 },
            plot_bgcolor: '#ffffff',
            paper_bgcolor: '#ffffff',
            showlegend: false
        };

        Plotly.newPlot('sentiment-pie-chart', pieData, pieLayout, {responsive: true, displayModeBar: false, displaylogo: false});

    } catch(e) {
        console.error('Error al renderizar gráficos:', e);
    }
});

// Mobile sidebar toggle
const sidebarToggle = document.querySelector('#header button:first-child');
const sidebar = document.getElementById('sidebar');

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });
}

// Dark mode toggle
const darkModeToggle = document.querySelector('#header button:nth-child(2)');

if (darkModeToggle) {
    darkModeToggle.addEventListener('click', () => {
        document.body.classList.toggle('dark');
        const icon = darkModeToggle.querySelector('i');
        icon.classList.toggle('fa-moon');
        icon.classList.toggle('fa-sun');
    });
}
</script>
<script>
// ================================================
// ORM+CX — Controlador frontend
// Conecta index.php con metadata.php, upload.php,
// analyze.php y get_results.php
// ================================================

let currentAnalysisId = null;

// -------------------------------
// 1. Obtener metadata por PlaceID
// -------------------------------
async function loadMetadata(placeId, csrfToken) {
    const fd = new FormData();
    fd.append("place_id", placeId);
    fd.append("csrf_token", csrfToken);

    const res = await fetch("api/metadata.php", {
        method: "POST",
        body: fd
    });

    const data = await res.json();

    if (data.status !== "ok") {
        alert("Error al obtener metadata: " + data.message);
        return null;
    }

    updateMetadataUI(data.result);
    return data.result;
}

function updateMetadataUI(meta) {
    document.getElementById("meta_name").textContent = meta.name || "—";
    document.getElementById("meta_address").textContent = meta.address || "—";
    document.getElementById("meta_rating").textContent = meta.rating || "—";
    document.getElementById("meta_reviews_total").textContent = meta.reviews_total || "—";
}

// -------------------------------
// 2. Subir CSV
// -------------------------------
async function uploadCSV(file, csrfToken) {
    const fd = new FormData();
    fd.append("review_file", file);
    fd.append("csrf_token", csrfToken);

    const res = await fetch("api/upload.php", {
        method: "POST",
        body: fd
    });

    const json = await res.json();
    if (json.status !== "ok") {
        alert("Error subiendo archivo: " + json.message);
        return null;
    }

    currentAnalysisId = json.analysis_id;
    return currentAnalysisId;
}

// -------------------------------
// 3. Ejecutar análisis IA
// -------------------------------
async function runAnalysis(csrfToken) {
    if (!currentAnalysisId) {
        alert("Primero sube un archivo CSV.");
        return;
    }

    const fd = new FormData();
    fd.append("analysis_id", currentAnalysisId);
    fd.append("csrf_token", csrfToken);

    const res = await fetch("api/analyze.php", {
        method: "POST",
        body: fd
    });

    const json = await res.json();
    if (json.status !== "ok") {
        alert("Error procesando análisis: " + json.message);
        return null;
    }

    return json;
}

// -------------------------------
// 4. Obtener resultados de BD
// -------------------------------
async function loadAnalysisResults() {
    if (!currentAnalysisId) return;

    const res = await fetch("api/get_results.php?analysis_id=" + currentAnalysisId);
    const json = await res.json();

    if (json.status !== "ok") {
        alert("Error cargando resultados: " + json.message);
        return null;
    }

    updateDashboardUI(json.analysis, json.reviews);
    return json;
}

function updateDashboardUI(analysis, reviews) {
    document.getElementById("stat_total_reviews").textContent = analysis.total_reviews || "0";
    document.getElementById("stat_avg_rating").textContent = analysis.avg_rating || "—";

    // Aquí luego insertamos funciones real de gráficos
    // cuando me confirmes este paso
}

// -------------------------------
// 5. Conectar con tu interfaz
// -------------------------------
document.addEventListener("DOMContentLoaded", () => {
    const csrf = document.querySelector('input[name="csrf_token"]').value;

    const placeBtn = document.getElementById("btn_load_place");
    const uploadInput = document.getElementById("csv_input");
    const analyzeBtn = document.getElementById("btn_run_analysis");
    const reloadBtn = document.getElementById("btn_reload_results");

    if (placeBtn) {
        placeBtn.addEventListener("click", async () => {
            const placeId = document.getElementById("place_input").value.trim();
            if (!placeId) return alert("Introduce un PlaceID");

            await loadMetadata(placeId, csrf);
        });
    }

    if (uploadInput) {
        uploadInput.addEventListener("change", async e => {
            const file = e.target.files[0];
            if (!file) return;
            await uploadCSV(file, csrf);
        });
    }

    if (analyzeBtn) {
        analyzeBtn.addEventListener("click", async () => {
            await runAnalysis(csrf);
        });
    }

    if (reloadBtn) {
        reloadBtn.addEventListener("click", async () => {
            await loadAnalysisResults();
        });
    }
});
</script>

</body>
</html>