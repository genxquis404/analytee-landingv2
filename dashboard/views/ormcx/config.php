<?php
// Vista interna de configuración ORM+CX.
// La autenticación y seguridad ya se han aplicado en dashboard/index.php.

$settingsFile = __DIR__ . '/../../ormcx/data/settings.json';
$settings = [];
if (file_exists($settingsFile)) {
    $settings = json_decode(file_get_contents($settingsFile), true) ?? [];
}

// Función para enmascarar claves API (igual que en ormcx/config.php original).
function ormcx_maskApiKey($key)
{
    if (empty($key)) {
        return '';
    }
    $length = strlen($key);
    if ($length <= 8) {
        return str_repeat('*', $length);
    }
    return substr($key, 0, 4) . str_repeat('*', $length - 8) . substr($key, -4);
}

// Generar token CSRF reutilizando la función global.
$csrfToken = generateCSRFToken();

// Mensajes de éxito/error (mismo contrato que ormcx/config.php original).
$successMessage = '';
$errorMessage   = '';

if (isset($_GET['success'])) {
    $successMessage = 'Configuración guardada correctamente';
}
if (isset($_GET['error'])) {
    $errorMessage = 'Error al guardar la configuración';
}
?>

<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-4xl mx-auto">

        <!-- Submenú ORM+CX -->
        <div class="bg-white border border-gray-200 px-6 py-3 rounded-2xl mb-6">
            <div class="flex items-center space-x-6">
                <a href="/dashboard/index.php?view=ormcx.dashboard"
                   class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">
                    Dashboard
                </a>
                <a href="/dashboard/index.php?view=ormcx.config"
                   class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg">
                    Configuración
                </a>
                <a href="/dashboard/index.php?view=ormcx.prompt"
                   class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">
                    Prompt
                </a>
            </div>
        </div>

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
            <form method="post"
                  action="/dashboard/ormcx/save_config.php"
                  id="config-form">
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
                            value="<?php echo !empty($settings['google_places_api']) ? ormcx_maskApiKey($settings['google_places_api']) : ''; ?>"
                            data-original-value="<?php echo htmlspecialchars($settings['google_places_api'] ?? ''); ?>"
                        >
                        <button type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                onclick="ormcxTogglePasswordVisibility('google_places_api')">
                            <i class="fa-solid fa-eye" id="google_places_api-icon"></i>
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">
                        API Key para acceder a Google Places API. Necesaria para obtener información de lugares y reseñas.
                    </p>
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
                        data-original-value="<?php echo htmlspecialchars($settings['google_business_api'] ?? ''); ?>"
                    >
                    <p class="text-xs text-slate-500 mt-2">
                        API Key para acceder a información detallada de Google Business Profile (opcional).
                    </p>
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
                            value="<?php echo !empty($settings['openai_api']) ? ormcx_maskApiKey($settings['openai_api']) : ''; ?>"
                            data-original-value="<?php echo htmlspecialchars($settings['openai_api'] ?? ''); ?>"
                        >
                        <button type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600"
                                onclick="ormcxTogglePasswordVisibility('openai_api')">
                            <i class="fa-solid fa-eye" id="openai_api-icon"></i>
                        </button>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">
                        API Key para acceder a servicios de OpenAI. Necesaria para análisis de sentimiento y generación de insights.
                    </p>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="text-sm text-slate-500 flex items-center">
                        <i class="fa-solid fa-shield-halved mr-2 text-green-600"></i>
                        <span>Tus claves están encriptadas y almacenadas de forma segura</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <button type="button"
                                onclick="ormcxResetConfigForm()"
                                class="px-6 py-3 bg-slate-200 hover:bg-slate-300 text-slate-700 font-medium rounded-lg transition-colors">
                            <i class="fa-solid fa-rotate-left mr-2"></i>Restablecer
                        </button>
                        <button type="submit"
                                class="px-8 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg shadow-lg shadow-blue-500/30 transition-all">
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
                            <p class="text-sm text-slate-600">
                                Obtén tu API Key desde la
                                <a href="https://console.cloud.google.com/" target="_blank" class="text-blue-600 hover:underline">
                                    Google Cloud Console
                                </a>.
                                Asegúrate de habilitar la API "Places API" y configurar las restricciones de API Key para tu dominio.
                            </p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-slate-800 mb-2">
                                <i class="fa-solid fa-building text-blue-600 mr-2"></i>
                                Google Business Info API Key
                            </h4>
                            <p class="text-sm text-slate-600">
                                Opcional. Si deseas información adicional de Google Business Profile,
                                habilita "My Business API" en tu Google Cloud Console.
                            </p>
                        </div>

                        <div>
                            <h4 class="font-semibold text-slate-800 mb-2">
                                <i class="fa-solid fa-robot text-green-600 mr-2"></i>
                                OpenAI API Key
                            </h4>
                            <p class="text-sm text-slate-600">
                                Obtén tu API Key desde
                                <a href="https://platform.openai.com/api-keys" target="_blank" class="text-blue-600 hover:underline">
                                    OpenAI Platform
                                </a>.
                                Necesitarás añadir un método de pago para usar la API.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                        <div class="flex items-start space-x-2">
                            <i class="fa-solid fa-triangle-exclamation text-amber-600 mt-0.5"></i>
                            <div>
                                <h5 class="font-semibold text-amber-800 mb-1">Importante</h5>
                                <p class="text-sm text-amber-700">
                                    Nunca compartas tus claves API. Las claves se almacenan de forma encriptada
                                    y solo son accesibles por administradores autorizados.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
// Toggle password visibility (namespaced para evitar colisiones)
function ormcxTogglePasswordVisibility(fieldId) {
    const field = document.getElementById(fieldId);
    const icon  = document.getElementById(fieldId + '-icon');
    const originalValue = field.getAttribute('data-original-value');

    if (field.type === 'password') {
        // Mostrar valor real
        field.type = 'text';
        field.value = originalValue;
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        // Volver a enmascarar
        field.type = 'password';
        if (originalValue && originalValue.length > 8) {
            field.value =
                originalValue.substring(0, 4) +
                '*'.repeat(originalValue.length - 8) +
                originalValue.substring(originalValue.length - 4);
        } else {
            field.value = originalValue ? '*'.repeat(originalValue.length) : '';
        }
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Reset form to original values
function ormcxResetConfigForm() {
    const form   = document.getElementById('config-form');
    const fields = ['google_places_api', 'openai_api'];

    fields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        const originalValue = field.getAttribute('data-original-value');

        if (originalValue && originalValue.length > 8) {
            field.value =
                originalValue.substring(0, 4) +
                '*'.repeat(originalValue.length - 8) +
                originalValue.substring(originalValue.length - 4);
        } else {
            field.value = originalValue ? '*'.repeat(originalValue.length) : '';
        }

        field.type = 'password';
        const icon = document.getElementById(fieldId + '-icon');
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    });

    const businessField = document.getElementById('google_business_api');
    if (businessField) {
        const originalBusiness = businessField.getAttribute('data-original-value') || '';
        businessField.value = originalBusiness;
    }
}

// Clear masked values before submission
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('config-form');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        const fields = ['google_places_api', 'openai_api'];

        fields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            const originalValue = field.getAttribute('data-original-value');

            if (field.value.includes('*') && originalValue) {
                field.value = originalValue;
            }
        });
    });
});
</script>