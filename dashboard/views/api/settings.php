<?php
// Vista interna de configuración de APIs y credenciales.
// Autenticación y seguridad ya gestionadas por dashboard/index.php.

$csrfToken = generateCSRFToken();
?>

<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-7xl mx-auto">

        <!-- Page Title -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Configuración de API y Credenciales</h1>
            <p class="text-slate-500">Gestiona las credenciales y configuraciones de servicios externos</p>
        </div>

        <!-- Mensajes (placeholder) -->
        <?php if (isset($_GET['success'])): ?>
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-check text-green-600"></i>
                </div>
                <div>
                    <h3 class="text-green-800 font-semibold">¡Guardado exitoso!</h3>
                    <p class="text-green-700 text-sm">La configuración ha sido actualizada correctamente.</p>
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
                    <p class="text-red-700 text-sm">Ha ocurrido un error al guardar la configuración. Inténtalo de nuevo.</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Formulario principal -->
            <div class="lg:col-span-2 space-y-6">
                <!-- OpenAI Configuration -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-slate-900">OpenAI</h2>
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Activo</span>
                    </div>

                    <form method="post" action="/dashboard/api/save_settings.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                        <input type="hidden" name="provider" value="openai">

                        <div class="space-y-4">
                            <div>
                                <label for="openai_api_key" class="block text-sm font-medium text-slate-700 mb-2">
                                    API Key
                                </label>
                                <div class="relative">
                                    <input type="password" id="openai_api_key" name="api_key"
                                           class="w-full px-4 py-3 pr-12 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                           placeholder="sk-..." value="sk-••••••••••••••••••••••••••••••••">
                                    <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                            onclick="togglePassword('openai_api_key')">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label for="openai_model" class="block text-sm font-medium text-slate-700 mb-2">
                                    Modelo
                                </label>
                                <select id="openai_model" name="model" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                    <option value="gpt-4">GPT-4</option>
                                    <option value="gpt-4-turbo" selected>GPT-4 Turbo</option>
                                    <option value="gpt-3.5-turbo">GPT-3.5 Turbo</option>
                                </select>
                            </div>

                            <div>
                                <label for="openai_max_tokens" class="block text-sm font-medium text-slate-700 mb-2">
                                    Tokens Máximos
                                </label>
                                <input type="number" id="openai_max_tokens" name="max_tokens"
                                       class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                       value="2000" min="100" max="4000">
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg shadow-lg shadow-primary/30 transition-all">
                                <i class="fa-solid fa-save mr-2"></i>Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Google Analytics Configuration -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-slate-900">Google Analytics</h2>
                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">Activo</span>
                    </div>

                    <form method="post" action="/dashboard/api/save_settings.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                        <input type="hidden" name="provider" value="google_analytics">

                        <div class="space-y-4">
                            <div>
                                <label for="ga_tracking_id" class="block text-sm font-medium text-slate-700 mb-2">
                                    Tracking ID
                                </label>
                                <input type="text" id="ga_tracking_id" name="tracking_id"
                                       class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                       placeholder="G-XXXXXXXXXX" value="G-DEMO123456">
                            </div>

                            <div>
                                <label for="ga_api_key" class="block text-sm font-medium text-slate-700 mb-2">
                                    API Key (opcional)
                                </label>
                                <div class="relative">
                                    <input type="password" id="ga_api_key" name="api_key"
                                           class="w-full px-4 py-3 pr-12 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                           placeholder="AIza..." value="••••••••••••••••••••••••••••••••">
                                    <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                            onclick="togglePassword('ga_api_key')">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg shadow-lg shadow-primary/30 transition-all">
                                <i class="fa-solid fa-save mr-2"></i>Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>

                <!-- SMTP Configuration -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-slate-900">SMTP (Email)</h2>
                        <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-semibold rounded-full">Configurar</span>
                    </div>

                    <form method="post" action="/dashboard/api/save_settings.php">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                        <input type="hidden" name="provider" value="smtp">

                        <div class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="smtp_host" class="block text-sm font-medium text-slate-700 mb-2">
                                        Servidor SMTP
                                    </label>
                                    <input type="text" id="smtp_host" name="host"
                                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                           placeholder="smtp.gmail.com">
                                </div>
                                <div>
                                    <label for="smtp_port" class="block text-sm font-medium text-slate-700 mb-2">
                                        Puerto
                                    </label>
                                    <input type="number" id="smtp_port" name="port"
                                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                           placeholder="587" value="587">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="smtp_username" class="block text-sm font-medium text-slate-700 mb-2">
                                        Usuario
                                    </label>
                                    <input type="email" id="smtp_username" name="username"
                                           class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                           placeholder="email@ejemplo.com">
                                </div>
                                <div>
                                    <label for="smtp_password" class="block text-sm font-medium text-slate-700 mb-2">
                                        Contraseña
                                    </label>
                                    <div class="relative">
                                        <input type="password" id="smtp_password" name="password"
                                               class="w-full px-4 py-3 pr-12 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all"
                                               placeholder="••••••••">
                                        <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                                onclick="togglePassword('smtp_password')">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="smtp_encryption" class="block text-sm font-medium text-slate-700 mb-2">
                                    Encriptación
                                </label>
                                <select id="smtp_encryption" name="encryption" class="w-full px-4 py-3 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                                    <option value="none">Ninguna</option>
                                    <option value="tls">TLS</option>
                                    <option value="ssl" selected>SSL</option>
                                </select>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" class="px-6 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg shadow-lg shadow-primary/30 transition-all">
                                <i class="fa-solid fa-save mr-2"></i>Guardar Configuración
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Connection Status -->
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl shadow-lg p-6 text-white">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                            <i class="fa-solid fa-plug text-white text-xl"></i>
                        </div>
                        <span class="px-3 py-1 bg-white/20 text-white text-xs font-semibold rounded-full">Estado</span>
                    </div>
                    <h3 class="text-lg font-bold mb-3">Conexiones</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-blue-100">OpenAI</span>
                            <span class="flex items-center">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2"></span>
                                <span class="font-semibold">Conectado</span>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-100">Google Analytics</span>
                            <span class="flex items-center">
                                <span class="w-2 h-2 bg-green-400 rounded-full mr-2"></span>
                                <span class="font-semibold">Conectado</span>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-blue-100">SMTP</span>
                            <span class="flex items-center">
                                <span class="w-2 h-2 bg-amber-400 rounded-full mr-2"></span>
                                <span class="font-semibold">Pendiente</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Security Tips -->
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                            <i class="fa-solid fa-shield-halved text-amber-600"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-amber-900 mb-2">Consejos de Seguridad</h3>
                            <ul class="space-y-2 text-sm text-amber-800">
                                <li class="flex items-start">
                                    <i class="fa-solid fa-check text-amber-600 mr-2 mt-0.5"></i>
                                    <span>Usa API keys con permisos mínimos necesarios</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fa-solid fa-check text-amber-600 mr-2 mt-0.5"></i>
                                    <span>Rota las claves regularmente</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fa-solid fa-check text-amber-600 mr-2 mt-0.5"></i>
                                    <span>No compartas credenciales por canales inseguros</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fa-solid fa-check text-amber-600 mr-2 mt-0.5"></i>
                                    <span>Usa variables de entorno en producción</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                    <h3 class="font-semibold text-slate-900 mb-4">Acciones Rápidas</h3>
                    <div class="space-y-3">
                        <button type="button" class="w-full px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors text-left">
                            <i class="fa-solid fa-sync-alt mr-2"></i>Probar Conexiones
                        </button>
                        <button type="button" class="w-full px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors text-left">
                            <i class="fa-solid fa-download mr-2"></i>Exportar Configuración
                        </button>
                        <button type="button" class="w-full px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors text-left">
                            <i class="fa-solid fa-upload mr-2"></i>Importar Configuración
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    
    if (input.type === 'password') {
        input.type = 'text';
        event.target.classList.remove('fa-eye');
        event.target.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        event.target.classList.remove('fa-eye-slash');
        event.target.classList.add('fa-eye');
    }
}
</script>