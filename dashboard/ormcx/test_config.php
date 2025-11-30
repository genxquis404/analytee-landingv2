<?php
/**
 * Script de prueba para verificar la configuración de APIs
 * Este archivo es solo para desarrollo y debe ser eliminado en producción
 */
require_once(__DIR__ . '/../auth.php');
require_once(__DIR__ . '/../security.php');

// Cargar configuración
$settingsFile = __DIR__ . '/data/settings.json';
$settings = [];
if (file_exists($settingsFile)) {
    $settings = json_decode(file_get_contents($settingsFile), true) ?? [];
}

// Función para probar API Key de Google Places
function testGooglePlacesAPI($apiKey) {
    if (empty($apiKey)) {
        return ['status' => 'error', 'message' => 'API Key no proporcionada'];
    }
    
    $url = "https://maps.googleapis.com/maps/api/place/findplacefromtext/json";
    $params = [
        'input' => 'Google Headquarters',
        'inputtype' => 'textquery',
        'fields' => 'name,place_id',
        'key' => $apiKey
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url . '?' . http_build_query($params));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['status' => 'error', 'message' => 'Error de conexión: ' . $error];
    }
    
    $data = json_decode($response, true);
    
    if ($httpCode === 200 && isset($data['status']) && $data['status'] === 'OK') {
        return ['status' => 'success', 'message' => 'API Key válida y funcional'];
    } else {
        return ['status' => 'error', 'message' => 'API Key inválida o con problemas: ' . ($data['error_message'] ?? $data['status'] ?? 'Error desconocido')];
    }
}

// Función para probar API Key de OpenAI
function testOpenAIAPI($apiKey) {
    if (empty($apiKey)) {
        return ['status' => 'error', 'message' => 'API Key no proporcionada'];
    }
    
    $url = "https://api.openai.com/v1/models";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        return ['status' => 'error', 'message' => 'Error de conexión: ' . $error];
    }
    
    if ($httpCode === 200) {
        return ['status' => 'success', 'message' => 'API Key válida y funcional'];
    } else {
        $data = json_decode($response, true);
        return ['status' => 'error', 'message' => 'API Key inválida o con problemas: ' . ($data['error']['message'] ?? 'Error desconocido')];
    }
}

// Ejecutar pruebas si se solicita
$testResults = [];
if (isset($_GET['test']) && $_GET['test'] === '1') {
    if (isset($_GET['google_places']) && $_GET['google_places'] === '1') {
        $testResults['google_places'] = testGooglePlacesAPI($settings['google_places_api'] ?? '');
    }
    
    if (isset($_GET['openai']) && $_GET['openai'] === '1') {
        $testResults['openai'] = testOpenAIAPI($settings['openai_api'] ?? '');
    }
    
    // Devolver resultados como JSON
    header('Content-Type: application/json');
    echo json_encode($testResults);
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Configuración APIs - ORM+CX</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h1 class="text-2xl font-bold text-slate-800 mb-6">Test de Configuración de APIs</h1>
            
            <div class="space-y-6">
                <!-- Google Places API -->
                <div class="border border-slate-200 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-slate-800">
                            <i class="fa-solid fa-map-location-dot text-blue-600 mr-2"></i>
                            Google Places API
                        </h2>
                        <button onclick="testAPI('google_places')" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                            <i class="fa-solid fa-play mr-2"></i>Probar
                        </button>
                    </div>
                    <div class="text-sm text-slate-600 mb-2">
                        <strong>API Key:</strong> <?php echo !empty($settings['google_places_api']) ? substr($settings['google_places_api'], 0, 8) . '***' : 'No configurada'; ?>
                    </div>
                    <div id="google_places_result" class="hidden mt-4 p-4 rounded-lg"></div>
                </div>

                <!-- OpenAI API -->
                <div class="border border-slate-200 rounded-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-slate-800">
                            <i class="fa-solid fa-robot text-green-600 mr-2"></i>
                            OpenAI API
                        </h2>
                        <button onclick="testAPI('openai')" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors">
                            <i class="fa-solid fa-play mr-2"></i>Probar
                        </button>
                    </div>
                    <div class="text-sm text-slate-600 mb-2">
                        <strong>API Key:</strong> <?php echo !empty($settings['openai_api']) ? substr($settings['openai_api'], 0, 8) . '***' : 'No configurada'; ?>
                    </div>
                    <div id="openai_result" class="hidden mt-4 p-4 rounded-lg"></div>
                </div>

                <!-- Probar Todas -->
                <div class="flex justify-center pt-4">
                    <button onclick="testAllAPIs()" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-green-600 hover:from-blue-700 hover:to-green-700 text-white font-semibold rounded-lg shadow-lg transition-all">
                        <i class="fa-solid fa-vial mr-2"></i>Probar Todas las APIs
                    </button>
                </div>
            </div>

            <div class="mt-8 p-4 bg-amber-50 border border-amber-200 rounded-lg">
                <div class="flex items-start space-x-2">
                    <i class="fa-solid fa-info-circle text-amber-600 mt-0.5"></i>
                    <div>
                        <h3 class="font-semibold text-amber-800 mb-1">Nota Importante</h3>
                        <p class="text-sm text-amber-700">Este es un script de prueba para desarrollo. Asegúrate de eliminarlo en producción para no exponer información sensible.</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-center">
                <a href="config.php" class="px-6 py-2 bg-slate-600 hover:bg-slate-700 text-white font-medium rounded-lg transition-colors">
                    <i class="fa-solid fa-arrow-left mr-2"></i>Volver a Configuración
                </a>
            </div>
        </div>
    </div>

    <script>
        function testAPI(apiName) {
            const resultDiv = document.getElementById(apiName + '_result');
            resultDiv.classList.remove('hidden');
            resultDiv.innerHTML = '<div class="flex items-center"><i class="fa-solid fa-spinner fa-spin mr-2"></i> Probando...</div>';
            resultDiv.className = 'mt-4 p-4 rounded-lg bg-blue-50 border border-blue-200';

            fetch('test_config.php?test=1&' + apiName + '=1')
                .then(response => response.json())
                .then(data => {
                    const result = data[apiName];
                    if (result.status === 'success') {
                        resultDiv.innerHTML = `
                            <div class="flex items-center">
                                <i class="fa-solid fa-check-circle text-green-600 mr-2"></i>
                                <span class="text-green-800 font-medium">${result.message}</span>
                            </div>
                        `;
                        resultDiv.className = 'mt-4 p-4 rounded-lg bg-green-50 border border-green-200';
                    } else {
                        resultDiv.innerHTML = `
                            <div class="flex items-center">
                                <i class="fa-solid fa-exclamation-circle text-red-600 mr-2"></i>
                                <span class="text-red-800 font-medium">${result.message}</span>
                            </div>
                        `;
                        resultDiv.className = 'mt-4 p-4 rounded-lg bg-red-50 border border-red-200';
                    }
                })
                .catch(error => {
                    resultDiv.innerHTML = `
                        <div class="flex items-center">
                            <i class="fa-solid fa-exclamation-triangle text-amber-600 mr-2"></i>
                            <span class="text-amber-800 font-medium">Error al realizar la prueba: ${error.message}</span>
                        </div>
                    `;
                    resultDiv.className = 'mt-4 p-4 rounded-lg bg-amber-50 border border-amber-200';
                });
        }

        function testAllAPIs() {
            testAPI('google_places');
            setTimeout(() => testAPI('openai'), 500);
        }
    </script>
</body>
</html>