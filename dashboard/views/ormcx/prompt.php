<?php
// Vista interna de gestión de Prompt ORM+CX.
// Autenticación y seguridad ya gestionadas por dashboard/index.php.

$promptFile = __DIR__ . '/../../ormcx/data/prompt.json';
$promptData = [];
if (file_exists($promptFile)) {
    $jsonContent = file_get_contents($promptFile);
    $promptData = json_decode($jsonContent, true) ?? [];
}
$currentPrompt = $promptData['prompt'] ?? '';

// CSRF global
$csrfToken = generateCSRFToken();

// Mensajes por query string (mismo contrato que ormcx/prompt.php original)
$hasSuccess = isset($_GET['success']);
$hasError   = isset($_GET['error']);
?>

<div class="flex-1 overflow-y-auto p-6">
    <div class="max-w-7xl mx-auto">

        <!-- Submenú ORM+CX -->
        <div class="bg-white border border-gray-200 px-6 py-3 rounded-2xl mb-6">
            <div class="flex items-center space-x-6">
                <a href="/dashboard/index.php?view=ormcx.dashboard"
                   class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">
                    Dashboard
                </a>
                <a href="/dashboard/index.php?view=ormcx.config"
                   class="px-4 py-2 text-slate-600 hover:text-slate-900 text-sm font-medium rounded-lg hover:bg-gray-100">
                    Configuración
                </a>
                <a href="/dashboard/index.php?view=ormcx.prompt"
                   class="px-4 py-2 bg-primary text-white text-sm font-medium rounded-lg">
                    Prompt
                </a>
            </div>
        </div>

        <!-- Page Title -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800">Gestión de Prompt Maestro</h1>
            <p class="text-slate-500">Configura el prompt principal para análisis ORM+CX con IA</p>
        </div>

        <!-- Messages -->
        <?php if ($hasSuccess): ?>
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

        <?php if ($hasError): ?>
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

                    <form method="post"
                          action="/dashboard/ormcx/save_prompt.php"
                          id="prompt-form">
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
                                <button type="button" id="clear-btn"
                                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium rounded-lg transition-colors">
                                    <i class="fa-solid fa-eraser mr-2"></i>Limpiar
                                </button>
                                <button type="button" id="preview-btn"
                                        class="px-4 py-2 bg-purple-100 hover:bg-purple-200 text-purple-700 font-medium rounded-lg transition-colors">
                                    <i class="fa-solid fa-eye mr-2"></i>Vista Previa
                                </button>
                            </div>
                            <button type="submit"
                                    class="px-6 py-3 bg-primary hover:bg-secondary text-white font-semibold rounded-lg shadow-lg shadow-primary/30 transition-all">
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
                        <button type="button"
                                class="template-btn w-full text-left px-4 py-3 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg transition-colors group"
                                data-template="basic">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-semibold text-blue-900 text-sm">Análisis Básico</h4>
                                    <p class="text-xs text-blue-700">Plantilla para análisis general</p>
                                </div>
                                <i class="fa-solid fa-chevron-right text-blue-600 group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </button>

                        <button type="button"
                                class="template-btn w-full text-left px-4 py-3 bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg transition-colors group"
                                data-template="sentiment">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-semibold text-green-900 text-sm">Análisis de Sentimiento</h4>
                                    <p class="text-xs text-green-700">Enfoque en emociones y sentimientos</p>
                                </div>
                                <i class="fa-solid fa-chevron-right text-green-600 group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </button>

                        <button type="button"
                                class="template-btn w-full text-left px-4 py-3 bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg transition-colors group"
                                data-template="detailed">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-semibold text-purple-900 text-sm">Análisis Detallado</h4>
                                    <p class="text-xs text-purple-700">Análisis completo y exhaustivo</p>
                                </div>
                                <i class="fa-solid fa-chevron-right text-purple-600 group-hover:translate-x-1 transition-transform"></i>
                            </div>
                        </button>

                        <button type="button"
                                class="template-btn w-full text-left px-4 py-3 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg transition-colors group"
                                data-template="competitor">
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
                                    <span>Especifica las métricas a incluir</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
// Plantillas predefinidas (idénticas al original ormcx/prompt.php)
const ormcxTemplates = {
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

// Actualizar contadores
function ormcxUpdatePromptCounters() {
    const textarea = document.getElementById('prompt');
    if (!textarea) return;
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

// Vista previa
function ormcxShowPromptPreview() {
    const textarea = document.getElementById('prompt');
    const section  = document.getElementById('preview-section');
    const content  = document.getElementById('preview-content');
    if (!textarea || !section || !content) return;

    content.textContent = textarea.value || 'El prompt está vacío...';
    section.classList.remove('hidden');
}

// Insertar plantilla
function ormcxInsertTemplate(name) {
    const textarea = document.getElementById('prompt');
    if (!textarea) return;
    const tpl = ormcxTemplates[name];
    if (!tpl) return;

    if (textarea.value && !confirm('¿Deseas reemplazar el contenido actual con esta plantilla?')) {
        return;
    }
    textarea.value = tpl;
    ormcxUpdatePromptCounters();
}

document.addEventListener('DOMContentLoaded', function () {
    const textarea       = document.getElementById('prompt');
    const clearBtn       = document.getElementById('clear-btn');
    const previewBtn     = document.getElementById('preview-btn');
    const closePreview   = document.getElementById('close-preview');
    const templateBtns   = document.querySelectorAll('.template-btn');
    const promptForm     = document.getElementById('prompt-form');

    if (textarea) {
        ormcxUpdatePromptCounters();
        textarea.addEventListener('input', ormcxUpdatePromptCounters);
    }

    if (clearBtn && textarea) {
        clearBtn.addEventListener('click', function () {
            if (confirm('¿Estás seguro de que deseas limpiar todo el contenido?')) {
                textarea.value = '';
                ormcxUpdatePromptCounters();
            }
        });
    }

    if (previewBtn) {
        previewBtn.addEventListener('click', ormcxShowPromptPreview);
    }

    if (closePreview) {
        closePreview.addEventListener('click', function () {
            const section = document.getElementById('preview-section');
            if (section) section.classList.add('hidden');
        });
    }

    templateBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const templateName = this.getAttribute('data-template');
            ormcxInsertTemplate(templateName);
        });
    });

    if (promptForm && textarea) {
        promptForm.addEventListener('submit', function (e) {
            if (textarea.value.trim() === '') {
                e.preventDefault();
                alert('Por favor, introduce un prompt antes de guardar.');
            }
        });
    }
});
</script>