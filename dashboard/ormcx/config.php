<?php
require_once(__DIR__ . '/../auth.php');
require_once(__DIR__ . '/../security.php');

// Cargar configuración existente
$settingsFile = __DIR__ . '/data/settings.json';
$settings = [];
if (file_exists($settingsFile)) {
    $settings = json_decode(file_get_contents($settingsFile), true) ?? [];
}

// Función para enmascarar claves API
function maskApiKey($key) {
    if (empty($key)) {
        return '';
    }
    $length = strlen($key);
    if ($length <= 8) {
        return str_repeat('*', $length);
    }
    return substr($key, 0, 4) . str_repeat('*', $length - 8) . substr($key, -4);
}

// Generar token CSRF
$csrfToken = generateCSRFToken();

// Mensajes de éxito/error
$successMessage = '';
$errorMessage = '';

if (isset($_GET['success'])) {
    $successMessage = 'Configuración guardada correctamente';
}
if (isset($_GET['error'])) {
    $errorMessage = 'Error al guardar la configuración';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración ORM+CX Dashboard</title>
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
            <a href="index.php" class="flex items-center gap-3 px-3 py-2.5 hover:bg-slate-800 hover:text-white rounded-lg transition-colors group">
                <i class="fa-solid fa-chart-line w-5 text-center text-slate-400 group-hover:text-white transition-colors"></i>
                <span class="font-medium text-sm">Dashboard</span>
            </a>
            <a href="config.php" class="flex items-center gap-3 px-3 py-2.5 text-white bg-primary rounded-lg shadow-sm group transition-all">
                <i class="fa-solid fa-gear w-5 text-center"></i>
                <span class="font-medium text-sm">Configuración</span>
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
                <a href="index.php" class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">Dashboard</a>
                <a href="config.php" class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg">Configuración</a>
                <a href="prompt.php" class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">Prompt</a>
            </div>
        </div>

        <!-- Configuration Content -->
        <div class="flex-1 overflow-y-auto p-6">
            <div class="max-w-4xl mx-auto">
                
                <!-- Page Title -->
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-800">Configuración de APIs ORM+CX</h1>
                    <p class="text-slate-500">Gestiona las claves de API para los servicios de análisis</p>
                </div>

                <!-- Success/Error Messages -->
                <?php if (!empty($successMessage)): ?>
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fa-solid fa-check-circle text-green-600 mr-3"></i>
                        <p class="text-green-800 font-medium"><?php echo htmlspecialchars($successMessage); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($errorMessage)): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-center">
                        <i class="fa-solid fa-exclamation-circle text-red-600 mr-3"></i>
                        <p class="text-red-800 font-medium"><?php echo htmlspecialchars($errorMessage); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Configuration Form -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 mb-6">
                    <form method="post" action="save_config.php" id="config-form">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                        
                        <!-- Google Places API Key -->
                        <div class="mb-6">
                            <label for="google_places_api" class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fa-solid fa-map-location-dot mr-2 text-blue-600"></i>
                                Google Places API Key
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="google_places_api" 
                                    name="google_places_api" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all pr-12"
                                    placeholder="Ingresa tu Google Places API Key"
                                    value="<?php echo !empty($settings['google_places_api']) ? maskApiKey($settings['google_places_api']) : ''; ?>"
                                    data-original-value="<?php echo htmlspecialchars($settings['google_places_api'] ?? ''); ?>"
                                >
                                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" onclick="togglePasswordVisibility('google_places_api')">
                                    <i class="fa-solid fa-eye" id="google_places_api-icon"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-500 mt-2">API Key para acceder a Google Places API. Necesaria para obtener información de lugares y reseñas.</p>
                        </div>

                        <!-- Google Business Info API Key -->
                        <div class="mb-6">
                            <label for="google_business_api" class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fa-solid fa-building mr-2 text-blue-600"></i>
                                Google Business Info API Key
                                <span class="text-slate-400 ml-1">(Opcional)</span>
                            </label>
                            <input 
                                type="text" 
                                id="google_business_api" 
                                name="google_business_api" 
                                class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                placeholder="Ingresa tu Google Business Info API Key"
                                value="<?php echo htmlspecialchars($settings['google_business_api'] ?? ''); ?>"
                            >
                            <p class="text-xs text-slate-500 mt-2">API Key para acceder a información detallada de Google Business Profile (opcional).</p>
                        </div>

                        <!-- OpenAI API Key -->
                        <div class="mb-8">
                            <label for="openai_api" class="block text-sm font-semibold text-slate-700 mb-2">
                                <i class="fa-solid fa-robot mr-2 text-green-600"></i>
                                OpenAI API Key
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <input 
                                    type="password" 
                                    id="openai_api" 
                                    name="openai_api" 
                                    class="w-full px-4 py-3 border border-slate-300 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all pr-12"
                                    placeholder="Ingresa tu OpenAI API Key"
                                    value="<?php echo !empty($settings['openai_api']) ? maskApiKey($settings['openai_api']) : ''; ?>"
                                    data-original-value="<?php echo htmlspecialchars($settings['openai_api'] ?? ''); ?>"
                                >
                                <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" onclick="togglePasswordVisibility('openai_api')">
                                    <i class="fa-solid fa-eye" id="openai_api-icon"></i>
                                </button>
                            </div>
                            <p class="text-xs text-slate-500 mt-2">API Key para acceder a servicios de OpenAI. Necesaria para análisis de sentimiento y generación de insights.</p>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-slate-500">
                                <i class="fa-solid fa-shield-halved mr-2 text-green-600"></i>
                                Tus claves están encriptadas y almacenadas de forma segura
                            </div>
                            <div class="flex items-center space-x-3">
                                <button type="button" onclick="resetForm()" class="px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium rounded-lg transition-colors">
                                    <i class="fa-solid fa-rotate-left mr-2"></i>Restablecer
                                </button>
                                <button type="submit" class="px-8 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg shadow-lg shadow-blue-500/30 transition-all">
                                    <i class="fa-solid fa-save mr-2"></i>Guardar Configuración
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Help Section -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl border border-blue-200 p-8">
                    <div class="flex items-start space-x-4">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-circle-question text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 mb-3">Instrucciones de Configuración</h3>
                            
                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-semibold text-slate-800 mb-2">
                                        <i class="fa-solid fa-map-location-dot text-blue-600 mr-2"></i>
                                        Google Places API Key
                                    </h4>
                                    <p class="text-sm text-slate-600">Obtén tu API Key desde la <a href="https://console.cloud.google.com/" target="_blank" class="text-blue-600 hover:underline">Google Cloud Console</a>. Asegúrate de habilitar la API "Places API" y configurar las restricciones de API Key para tu dominio.</p>
                                </div>
                                
                                <div>
                                    <h4 class="font-semibold text-slate-800 mb-2">
                                        <i class="fa-solid fa-building text-blue-600 mr-2"></i>
                                        Google Business Info API Key
                                    </h4>
                                    <p class="text-sm text-slate-600">Opcional. Si deseas información adicional de Google Business Profile, habilita "My Business API" en tu Google Cloud Console.</p>
                                </div>
                                
                                <div>
                                    <h4 class="font-semibold text-slate-800 mb-2">
                                        <i class="fa-solid fa-robot text-green-600 mr-2"></i>
                                        OpenAI API Key
                                    </h4>
                                    <p class="text-sm text-slate-600">Obtén tu API Key desde <a href="https://platform.openai.com/api-keys" target="_blank" class="text-blue-600 hover:underline">OpenAI Platform</a>. Necesitarás añadir un método de pago para usar la API.</p>
                                </div>
                            </div>
                            
                            <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                                <div class="flex items-start space-x-2">
                                    <i class="fa-solid fa-triangle-exclamation text-amber-600 mt-0.5"></i>
                                    <div>
                                        <h5 class="font-semibold text-amber-800 mb-1">Importante</h5>
                                        <p class="text-sm text-amber-700">Nunca compartas tus claves API. Las claves se almacenan de forma encriptada y solo son accesibles por administradores autorizados.</p>
                                    </div>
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
// Toggle password visibility
function togglePasswordVisibility(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    const originalValue = field.getAttribute('data-original-value');
    
    if (field.type === 'password') {
        // Show the actual value
        field.type = 'text';
        field.value = originalValue;
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        // Mask the value
        field.type = 'password';
        if (originalValue && originalValue.length > 8) {
            field.value = originalValue.substring(0, 4) + '*'.repeat(originalValue.length - 8) + originalValue.substring(originalValue.length - 4);
        }
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Reset form to original values
function resetForm() {
    const form = document.getElementById('config-form');
    const fields = ['google_places_api', 'openai_api'];
    
    fields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        const originalValue = field.getAttribute('data-original-value');
        
        if (originalValue && originalValue.length > 8) {
            field.value = originalValue.substring(0, 4) + '*'.repeat(originalValue.length - 8) + originalValue.substring(originalValue.length - 4);
        } else {
            field.value = '';
        }
        
        // Reset to password type
        field.type = 'password';
        const icon = document.getElementById(fieldId + '-icon');
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    });
    
    // Reset the text field
    document.getElementById('google_business_api').value = document.getElementById('google_business_api').getAttribute('data-original-value') || '';
}

// Handle form submission
document.getElementById('config-form').addEventListener('submit', function(e) {
    // Clear masked values before submission
    const fields = ['google_places_api', 'openai_api'];
    
    fields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        const originalValue = field.getAttribute('data-original-value');
        
        // If field is masked, restore original value
        if (field.value.includes('*') && originalValue) {
            field.value = originalValue;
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