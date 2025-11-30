<?php
// Vista interna genérica para vistas no encontradas.
// Autenticación y seguridad ya gestionadas por dashboard/index.php.

// Obtener la vista solicitada para mostrar en el mensaje
$requestedView = $_GET['view'] ?? 'desconocida';
?>

<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-4xl mx-auto">

        <!-- Error 404 Styled Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center">
            <!-- Icon -->
            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fa-solid fa-search text-slate-400 text-3xl"></i>
            </div>

            <!-- Error Code -->
            <div class="text-6xl font-bold text-slate-300 mb-4">404</div>

            <!-- Title -->
            <h1 class="text-2xl font-bold text-slate-900 mb-3">Vista No Encontrada</h1>

            <!-- Description -->
            <p class="text-slate-600 mb-6 max-w-md mx-auto">
                La vista solicitada <code class="px-2 py-1 bg-slate-100 rounded text-sm font-mono"><?php echo htmlspecialchars($requestedView); ?></code> 
                no existe o no está disponible en este momento.
            </p>

            <!-- Possible Solutions -->
            <div class="bg-slate-50 rounded-lg p-6 mb-6 text-left">
                <h3 class="font-semibold text-slate-900 mb-3 flex items-center">
                    <i class="fa-solid fa-lightbulb text-amber-500 mr-2"></i>
                    Posibles soluciones:
                </h3>
                <ul class="space-y-2 text-sm text-slate-700">
                    <li class="flex items-start">
                        <i class="fa-solid fa-check text-green-500 mr-2 mt-0.5"></i>
                        <span>Verifica que la URL esté escrita correctamente</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-check text-green-500 mr-2 mt-0.5"></i>
                        <span>Regresa al <a href="/dashboard/index.php?view=dashboard.overview" class="text-primary hover:underline font-medium">Dashboard principal</a></span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-check text-green-500 mr-2 mt-0.5"></i>
                        <span>Usa el menú de navegación para encontrar lo que buscas</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fa-solid fa-check text-green-500 mr-2 mt-0.5"></i>
                        <span>Contacta al administrador si el problema persiste</span>
                    </li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="/dashboard/index.php?view=dashboard.overview" 
                   class="px-6 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg shadow-lg shadow-primary/30 transition-all inline-flex items-center justify-center">
                    <i class="fa-solid fa-home mr-2"></i>
                    Ir al Dashboard
                </a>
                <button onclick="history.back()" 
                        class="px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors inline-flex items-center justify-center">
                    <i class="fa-solid fa-arrow-left mr-2"></i>
                    Volver Atrás
                </button>
            </div>
        </div>

        <!-- Quick Access Grid -->
        <div class="mt-8">
            <h2 class="text-lg font-semibold text-slate-900 mb-4 text-center">Acceso Rápido</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Dashboard -->
                <a href="/dashboard/index.php?view=dashboard.overview" 
                   class="bg-white hover:bg-slate-50 border border-slate-200 rounded-lg p-4 transition-colors group">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                            <i class="fa-solid fa-chart-line text-primary"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-slate-900">Dashboard</h3>
                            <p class="text-xs text-slate-500">Resumen general</p>
                        </div>
                    </div>
                </a>

                <!-- Blog -->
                <a href="/dashboard/index.php?view=blog.list" 
                   class="bg-white hover:bg-slate-50 border border-slate-200 rounded-lg p-4 transition-colors group">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                            <i class="fa-solid fa-newspaper text-blue-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-slate-900">Blog</h3>
                            <p class="text-xs text-slate-500">Gestionar artículos</p>
                        </div>
                    </div>
                </a>

                <!-- FAQ -->
                <a href="/dashboard/index.php?view=faq.list" 
                   class="bg-white hover:bg-slate-50 border border-slate-200 rounded-lg p-4 transition-colors group">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors">
                            <i class="fa-solid fa-question-circle text-green-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-slate-900">FAQ</h3>
                            <p class="text-xs text-slate-500">Preguntas frecuentes</p>
                        </div>
                    </div>
                </a>

                <!-- ORM+CX -->
                <a href="/dashboard/index.php?view=ormcx.dashboard" 
                   class="bg-white hover:bg-slate-50 border border-slate-200 rounded-lg p-4 transition-colors group">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                            <i class="fa-solid fa-brain text-purple-600"></i>
                        </div>
                        <div>
                            <h3 class="font-medium text-slate-900">ORM+CX</h3>
                            <p class="text-xs text-slate-500">Análisis IA</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Debug Info (only visible in development or if debug parameter is set) -->
        <?php if (isset($_GET['debug']) || (defined('ENVIRONMENT') && constant('ENVIRONMENT') === 'development')): ?>
            <div class="mt-8 bg-amber-50 border border-amber-200 rounded-lg p-4">
                <h3 class="font-semibold text-amber-900 mb-2 flex items-center">
                    <i class="fa-solid fa-bug text-amber-600 mr-2"></i>
                    Información de Depuración
                </h3>
                <div class="text-sm text-amber-800 space-y-1">
                    <p><strong>Vista solicitada:</strong> <?php echo htmlspecialchars($requestedView); ?></p>
                    <p><strong>URL completa:</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_URI'] ?? 'N/A'); ?></p>
                    <p><strong>Método:</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_METHOD'] ?? 'N/A'); ?></p>
                    <p><strong>Timestamp:</strong> <?php echo date('Y-m-d H:i:s'); ?></p>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>

<script>
// Auto-redirect to dashboard after 30 seconds if user stays on this page
let redirectTimer = setTimeout(function() {
    window.location.href = '/dashboard/index.php?view=dashboard.overview';
}, 30000);

// Clear timer if user interacts with the page
document.addEventListener('click', function() {
    clearTimeout(redirectTimer);
});

document.addEventListener('keydown', function() {
    clearTimeout(redirectTimer);
});
</script>