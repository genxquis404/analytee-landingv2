<?php
require_once(__DIR__ . '/../auth.php');
require_once(__DIR__ . '/../security.php');

// Cargar el prompt existente
$promptFile = __DIR__ . '/data/prompt.json';
$promptData = [];
if (file_exists($promptFile)) {
    $jsonContent = file_get_contents($promptFile);
    $promptData = json_decode($jsonContent, true) ?? [];
}
$currentPrompt = $promptData['prompt'] ?? '';

// Generar token CSRF
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Prompt - ORM+CX Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
            <a href="index.php" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-chart-line w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="font-medium text-sm">Dashboard</span>
            </a>
            <a href="settings.php" class="flex items-center gap-3 px-3 py-2 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-gear w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="text-sm">Configuración</span>
            </a>
            <a href="prompt.php" class="flex items-center gap-3 px-3 py-2 text-white bg-primary rounded-lg shadow-sm group transition-all">
                <i class="fa-solid fa-wand-magic-sparkles w-5 text-center"></i>
                <span class="font-medium text-sm">Prompt</span>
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
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium">Logout</button>
                </form>
            </div>
        </header>

        <!-- ORM+CX Submenu -->
        <div class="bg-white border-b border-gray-200 px-6 py-3">
            <div class="flex items-center space-x-6">
                <a href="index.php" class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">Dashboard</a>
                <a href="settings.php" class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">Configuración</a>
                <a href="prompt.php" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg">Prompt</a>
            </div>
        </div>

        <!-- Dashboard Content -->
        <div class="flex-1 overflow-y-auto p-6">
            <div class="max-w-7xl mx-auto">
                
                <!-- Page Title -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-800">Gestión de Prompt Maestro</h1>
                    <p class="text-slate-500">Configura el prompt principal para análisis ORM+CX con IA</p>
                </div>

                <!-- Messages -->
                <?php if (isset($_GET['success'])): ?>
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-check text-green-600"></i>
                    </div>
                    <div>
                        <h3 class="text-green-800 font-semibold">¡Guardado exitoso!</h3>
                        <p class="text-green-700 text-sm">El prompt ha sido actualizado correctamente.</p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 flex items-center space-x-3">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fa-solid fa-exclamation-triangle text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="text-red-800 font-semibold">Error al guardar</h3>
                        <p class="text-red-700 text-sm">Ha ocurrido un error al guardar el prompt. Inténtalo de nuevo.</p>
                    </div>
                </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Editor Area -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Prompt Editor -->
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-xl font-bold text-slate-900">Editor de Prompt</h2>
                                <div class="flex items-center space-x-2">
                                    <span id="char-count" class="text-sm text-slate-500">0 caracteres</span>
                                    <span class="text-slate-300">|</span>
                                    <span id="word-count" class="text-sm text-slate-500">0 palabras</span>
                                </div>
                            </div>
                            
                            <form method="post" action="save_prompt.php" id="prompt-form">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                
                                <div class="mb-4">
                                    <label for="prompt" class="block text-sm font-medium text-slate-700 mb-2">
                                        Prompt Maestro para Análisis ORM+CX
                                    </label>
                                    <textarea 
                                        id="prompt" 
                                        name="prompt" 
                                        rows="20" 
                                        class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all resize-none font-mono text-sm"
                                        placeholder="Escribe aquí el prompt principal que se utilizará para generar análisis de reputación online y experiencia de cliente..."><?php echo htmlspecialchars($currentPrompt); ?></textarea>
                                </div>
                                
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <button type="button" id="clear-btn" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors">
                                            <i class="fa-solid fa-eraser mr-2"></i>Limpiar
                                        </button>
                                        <button type="button" id="preview-btn" class="px-4 py-2 bg-purple-100 hover:bg-purple-200 text-purple-700 font-medium rounded-lg transition-colors">
                                            <i class="fa-solid fa-eye mr-2"></i>Vista Previa
                                        </button>
                                    </div>
                                    <button type="submit" class="px-6 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg shadow-lg shadow-primary/30 transition-all">
                                        <i class="fa-solid fa-save mr-2"></i>Guardar Prompt
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Preview Section -->
                        <div id="preview-section" class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 hidden">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-xl font-bold text-slate-900">Vista Previa del Prompt</h2>
                                <button type="button" id="close-preview" class="text-slate-400 hover:text-slate-600">
                                    <i class="fa-solid fa-times text-xl"></i>
                                </button>
                            </div>
                            <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                                <pre id="preview-content" class="whitespace-pre-wrap text-sm text-slate-700 font-mono"></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Templates -->
                        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                            <h3 class="text-lg font-bold text-slate-900 mb-4">Plantillas Predefinidas</h3>
                            <div class="space-y-3">
                                <button type="button" class="template-btn w-full text-left px-4 py-3 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg transition-colors group" data-template="basic">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-blue-900 text-sm">Análisis Básico</h4>
                                            <p class="text-xs text-blue-700">Plantilla para análisis general</p>
                                        </div>
                                        <i class="fa-solid fa-chevron-right text-blue-600 group-hover:translate-x-1 transition-transform"></i>
                                    </div>
                                </button>
                                
                                <button type="button" class="template-btn w-full text-left px-4 py-3 bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg transition-colors group" data-template="sentiment">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-green-900 text-sm">Análisis de Sentimiento</h4>
                                            <p class="text-xs text-green-700">Enfoque en emociones y sentimientos</p>
                                        </div>
                                        <i class="fa-solid fa-chevron-right text-green-600 group-hover:translate-x-1 transition-transform"></i>
                                    </div>
                                </button>
                                
                                <button type="button" class="template-btn w-full text-left px-4 py-3 bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg transition-colors group" data-template="detailed">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-purple-900 text-sm">Análisis Detallado</h4>
                                            <p class="text-xs text-purple-700">Análisis completo y exhaustivo</p>
                                        </div>
                                        <i class="fa-solid fa-chevron-right text-purple-600 group-hover:translate-x-1 transition-transform"></i>
                                    </div>
                                </button>
                                
                                <button type="button" class="template-btn w-full text-left px-4 py-3 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg transition-colors group" data-template="competitor">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="font-semibold text-amber-900 text-sm">Análisis Competitivo</h4>
                                            <p class="text-xs text-amber-700">Comparación con competidores</p>
                                        </div>
                                        <i class="fa-solid fa-chevron-right text-amber-600 group-hover:translate-x-1 transition-transform"></i>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl shadow-lg p-6 text-white">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                                    <i class="fa-solid fa-chart-line text-white text-xl"></i>
                                </div>
                                <span class="px-3 py-1 bg-white/20 text-white text-xs font-semibold rounded-full">Estadísticas</span>
                            </div>
                            <h3 class="text-lg font-bold mb-3">Información del Prompt</h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-blue-100">Caracteres:</span>
                                    <span id="stat-chars" class="font-semibold">0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-blue-100">Palabras:</span>
                                    <span id="stat-words" class="font-semibold">0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-blue-100">Líneas:</span>
                                    <span id="stat-lines" class="font-semibold">0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-blue-100">Última modificación:</span>
                                    <span class="font-semibold">Hoy</span>
                                </div>
                            </div>
                        </div>

                        <!-- Tips -->
                        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                                    <i class="fa-solid fa-lightbulb text-amber-600"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-amber-900 mb-2">Consejos para un buen prompt</h3>
                                    <ul class="space-y-2 text-sm text-amber-800">
                                        <li class="flex items-start">
                                            <i class="fa-solid fa-check text-amber-600 mr-2 mt-0.5"></i>
                                            <span>Sé específico y claro en tus instrucciones</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fa-solid fa-check text-amber-600 mr-2 mt-0.5"></i>
                                            <span>Incluye ejemplos del formato deseado</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fa-solid fa-check text-amber-600 mr-2 mt-0.5"></i>
                                            <span>Define el tono y estilo del análisis</span>
                                        </li>
                                        <li class="flex items-start">
                                            <i class="fa-solid fa-check text-amber-600 mr-2 mt-0.5"></i>
                                            <span>Especifica los métricas a incluir</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
// Template definitions
const templates = {
    basic: `Analiza las siguientes reseñas de clientes y proporciona un resumen ejecutivo que incluya:

1. Calificación promedio y distribución de estrellas
2. Temas más mencionados por los clientes
3. Sentimiento general (positivo, neutral, negativo)
4. Puntos fuertes destacados
5. Áreas de mejora identificadas
6. Recomendaciones clave

Presenta los resultados en formato estructurado con métricas claras y actionable insights.`,
    
    sentiment: `Realiza un análisis de sentimiento detallado de las siguientes reseñas, enfocándote en:

ASPECTOS EMOCIONALES:
- Identifica las emociones principales (alegría, frustración, satisfacción, decepción)
- Detecta patrones emocionales en diferentes tipos de comentarios
- Cuantifica la intensidad de los sentimientos expresados

ANÁLISIS CONTEXTUAL:
- Contextualiza las emociones según aspectos específicos del servicio
- Identifica disparidades entre calificaciones numéricas y contenido emocional
- Detecta sarcasmo o sentimientos ambiguos

INSIGHTS PSICOLÓGICOS:
- Perfil emocional del cliente tipo
- Factores detonantes de emociones positivas/negativas
- Recomendaciones para gestión emocional del cliente

Presenta el análisis con gráficos de distribución emocional y recomendaciones psicológicas.`,
    
    detailed: `Realiza un análisis exhaustivo y multidimensional de las siguientes reseñas, incluyendo:

1. ANÁLISIS CUANTITATIVO:
   - Estadísticas descriptivas completas
   - Distribución de frecuencias
   - Tendencias temporales
   - Correlaciones entre variables

2. ANÁLISIS CUALITATIVO:
   - Análisis temático profundo
   - Extracción de entidades clave
   - Análisis semántico
   - Identificación de patrones lingüísticos

3. ANÁLISIS COMPETITIVO:
   - Benchmarking implícito
   - Ventajas competitivas identificadas
   - Debilidades relativas
   - Oportunidades de mejora

4. ANÁLISIS PREDICTIVO:
   - Tendencias futuras basadas en datos históricos
   - Potenciales riesgos de reputación
   - Oportunidades de crecimiento

5. RECOMENDACIONES ESTRATÉGICAS:
   - Acciones inmediatas (corto plazo)
   - Iniciativas estratégicas (mediano plazo)
   - Transformaciones organizacionales (largo plazo)

Presenta el análisis con visualizaciones completas, tablas detalladas y un plan de acción priorizado.`,
    
    competitor: `Realiza un análisis competitivo basado en las siguientes reseñas, enfocándote en:

POSICIONAMIENTO COMPETITIVO:
- Identifica menciones directas e indirectas de competidores
- Análisis comparativo implícito en los comentarios
- Ventajas competitivas percibidas por los clientes
- Debilidades competitivas explícitas

ANÁLISIS DE MERCADO:
- Tendencias del sector reflejadas en las reseñas
- Expectativas del mercado vs. oferta actual
- Oportunidades de diferenciación
- Amenazas competitivas emergentes

INTELIGENCIA COMPETITIVA:
- Estrategias competidoras inferidas
- Movimientos de mercado anticipados
- Cambios en preferencias del consumidor
- Nuevos entrantes potenciales

RECOMENDACIONES ESTRATÉGICAS:
- Posicionamiento recomendado
- Estrategias de respuesta competitiva
- Iniciativas de diferenciación
- Plan de acción competitivo

Presenta el análisis con matriz competitiva, mapa de posicionamiento y recomendaciones estratégicas específicas.`
};

// Update counters
function updateCounters() {
    const textarea = document.getElementById('prompt');
    const text = textarea.value;
    const charCount = text.length;
    const wordCount = text.trim() === '' ? 0 : text.trim().split(/\s+/).length;
    const lineCount = text.split('\n').length;
    
    document.getElementById('char-count').textContent = `${charCount} caracteres`;
    document.getElementById('word-count').textContent = `${wordCount} palabras`;
    document.getElementById('stat-chars').textContent = charCount;
    document.getElementById('stat-words').textContent = wordCount;
    document.getElementById('stat-lines').textContent = lineCount;
}

// Preview functionality
function showPreview() {
    const textarea = document.getElementById('prompt');
    const previewSection = document.getElementById('preview-section');
    const previewContent = document.getElementById('preview-content');
    
    previewContent.textContent = textarea.value || 'El prompt está vacío...';
    previewSection.classList.remove('hidden');
}

// Template insertion
function insertTemplate(templateName) {
    const textarea = document.getElementById('prompt');
    const template = templates[templateName];
    
    if (template) {
        if (textarea.value && !confirm('¿Deseas reemplazar el contenido actual con esta plantilla?')) {
            return;
        }
        textarea.value = template;
        updateCounters();
    }
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('prompt');
    const clearBtn = document.getElementById('clear-btn');
    const previewBtn = document.getElementById('preview-btn');
    const closePreviewBtn = document.getElementById('close-preview');
    const templateBtns = document.querySelectorAll('.template-btn');
    
    // Initial counter update
    updateCounters();
    
    // Update counters on input
    textarea.addEventListener('input', updateCounters);
    
    // Clear button
    clearBtn.addEventListener('click', function() {
        if (confirm('¿Estás seguro de que deseas limpiar todo el contenido?')) {
            textarea.value = '';
            updateCounters();
        }
    });
    
    // Preview button
    previewBtn.addEventListener('click', showPreview);
    
    // Close preview
    closePreviewBtn.addEventListener('click', function() {
        document.getElementById('preview-section').classList.add('hidden');
    });
    
    // Template buttons
    templateBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const templateName = this.getAttribute('data-template');
            insertTemplate(templateName);
        });
    });
    
    // Form submission
    document.getElementById('prompt-form').addEventListener('submit', function(e) {
        const textarea = document.getElementById('prompt');
        if (textarea.value.trim() === '') {
            e.preventDefault();
            alert('Por favor, introduce un prompt antes de guardar.');
            return;
        }
    });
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

</body>
</html>