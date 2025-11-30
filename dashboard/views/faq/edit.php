<?php
// Vista interna para edición de FAQ, basada en dashboard/faq/edit.php
// La autenticación y seguridad ya se ejecutan en dashboard/index.php.

function faq_getFaqsForEdit(): array
{
    $jsonFile = __DIR__ . '/../../faq/data/faqs.json';
    if (!file_exists($jsonFile)) {
        return [];
    }

    $jsonContent = file_get_contents($jsonFile);
    $data = json_decode($jsonContent, true);

    // Caso 1: estructura nueva { faqs: [...], metadata: {...} }
    if (is_array($data) && isset($data['faqs']) && is_array($data['faqs'])) {
        return $data['faqs'];
    }

    // Caso 2: estructura antigua: array plano de faqs
    if (is_array($data)) {
        return $data;
    }

    return [];
}

function faq_getFaqById(string $faqId, array $faqs): ?array
{
    foreach ($faqs as $faq) {
        if (($faq['id'] ?? null) === $faqId) {
            return $faq;
        }
    }
    return null;
}

$faqId = $_GET['id'] ?? '';
if ($faqId === '') {
    $_SESSION['error'] = 'ID de FAQ no especificado';
    header('Location: /dashboard/index.php?view=faq.list');
    exit;
}

$faqs = faq_getFaqsForEdit();
$faq  = faq_getFaqById($faqId, $faqs);

if (!$faq) {
    $_SESSION['error'] = 'FAQ no encontrada';
    header('Location: /dashboard/index.php?view=faq.list');
    exit;
}

// Mensajes de sesión
$error   = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>

<div class="flex-1 overflow-y-auto">
    <div class="max-w-6xl mx-auto px-4 lg:px-8 py-8">
        <!-- Top bar -->
        <header class="h-16 border border-slate-200 bg-white/80 backdrop-blur flex items-center justify-between px-4 lg:px-6 rounded-t-2xl shadow-sm">
            <div class="flex items-center space-x-3">
                <h1 class="text-lg font-semibold tracking-tight text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-primary"></i>
                    Editar FAQ
                </h1>
                <span class="text-sm text-slate-500">ID: <?php echo htmlspecialchars($faq['id']); ?></span>
            </div>
            <div class="flex items-center space-x-3">
                <a href="/dashboard/index.php?view=faq.list"
                   class="hidden sm:inline-flex items-center px-3 py-2 text-xs border border-slate-200 rounded-lg hover:bg-gray-50 text-slate-500">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Volver al listado
                </a>
            </div>
        </header>

        <!-- Form Content -->
        <section class="border border-slate-200 border-t-0 bg-white rounded-b-2xl shadow-sm">
            <?php if ($error): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 mx-4 lg:mx-8 mt-6">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 mx-4 lg:mx-8 mt-6">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST"
                  action="/dashboard/faq/update.php"
                  class="max-w-6xl mx-auto px-4 lg:px-8 py-8">
                <input type="hidden" name="faq_id" value="<?php echo htmlspecialchars($faq['id']); ?>">

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <!-- Main Form (2/3 width) -->
                    <div class="xl:col-span-2 space-y-6">
                        <!-- Question Section -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6">
                            <label class="block text-sm font-medium mb-2 text-slate-800">Pregunta</label>
                            <input type="text" name="question" id="question" required
                                   value="<?php echo htmlspecialchars($faq['question']); ?>"
                                   placeholder="Escribe la pregunta..."
                                   class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-slate-800">
                        </div>

                        <!-- Answer Section -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6">
                            <label class="block text-sm font-medium mb-2 text-slate-800">Respuesta</label>
                            <div class="border border-slate-200 rounded-lg overflow-hidden bg-gray-50">
                                <!-- Editor Toolbar -->
                                <div class="border-b border-slate-200 p-3 bg-white">
                                    <div class="flex items-center space-x-2">
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-50 rounded" data-command="bold">
                                            <i class="fa-solid fa-bold"></i>
                                        </button>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-50 rounded" data-command="italic">
                                            <i class="fa-solid fa-italic"></i>
                                        </button>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-50 rounded" data-command="underline">
                                            <i class="fa-solid fa-underline"></i>
                                        </button>
                                        <div class="w-px h-6 bg-slate-200"></div>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-50 rounded" data-command="insertUnorderedList">
                                            <i class="fa-solid fa-list-ul"></i>
                                        </button>
                                        <button type="button" class="editor-btn p-2 hover:bg-gray-50 rounded" data-command="insertOrderedList">
                                            <i class="fa-solid fa-list-ol"></i>
                                        </button>
                                    </div>
                                </div>
                                <textarea name="answer" id="answer" rows="10" required
                                          placeholder="Escribe la respuesta completa..."
                                          class="w-full px-4 py-3 bg-gray-50 border-0 focus:outline-none resize-none rounded-b-lg text-slate-800"><?php echo htmlspecialchars($faq['answer']); ?></textarea>
                            </div>
                        </div>

                        <!-- Category Section -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6">
                            <label class="block text-sm font-medium mb-2 text-slate-800">Categoría</label>
                            <select name="category" id="category" required
                                    class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent text-slate-800">
                                <option value="General"      <?php echo ($faq['category'] === 'General') ? 'selected' : ''; ?>>General</option>
                                <option value="Producto"     <?php echo ($faq['category'] === 'Producto') ? 'selected' : ''; ?>>Producto</option>
                                <option value="Precios"      <?php echo ($faq['category'] === 'Precios') ? 'selected' : ''; ?>>Precios</option>
                                <option value="Soporte"      <?php echo ($faq['category'] === 'Soporte') ? 'selected' : ''; ?>>Soporte</option>
                                <option value="Integraciones"<?php echo ($faq['category'] === 'Integraciones') ? 'selected' : ''; ?>>Integraciones</option>
                                <option value="Seguridad"    <?php echo ($faq['category'] === 'Seguridad') ? 'selected' : ''; ?>>Seguridad</option>
                            </select>
                        </div>

                        <!-- Tags Section -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6">
                            <label class="block text-sm font-medium mb-2 text-slate-800">Etiquetas</label>
                            <div class="flex flex-wrap gap-2 p-3 border border-slate-200 rounded-lg min-h-[48px] focus-within:ring-2 focus-within:ring-primary bg-gray-50"
                                 id="tags-container">
                                <input type="text" id="tag-input" placeholder="Añadir etiquetas..."
                                       class="flex-1 min-w-[120px] outline-none border-none bg-transparent text-slate-800">
                            </div>
                            <input type="hidden" name="tags" id="tags-hidden">
                            <p class="text-xs text-slate-500 mt-2">Presiona Enter para añadir etiquetas</p>
                        </div>
                    </div>

                    <!-- Sidebar (1/3 width) -->
                    <div class="space-y-6">
                        <!-- Status Section -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6">
                            <h3 class="text-lg font-semibold mb-4 text-slate-800">Publicación</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-slate-800">Estado</label>
                                    <select name="status"
                                            class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary text-slate-800">
                                        <option value="draft"    <?php echo ($faq['status'] === 'draft') ? 'selected' : ''; ?>>Borrador</option>
                                        <option value="active"   <?php echo ($faq['status'] === 'active') ? 'selected' : ''; ?>>Activa</option>
                                        <option value="inactive" <?php echo ($faq['status'] === 'inactive') ? 'selected' : ''; ?>>Inactiva</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-slate-800">Orden</label>
                                    <input type="number" name="order" id="order"
                                           value="<?php echo htmlspecialchars($faq['order'] ?? 0); ?>"
                                           min="0"
                                           class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary text-slate-800">
                                    <p class="text-xs text-slate-500 mt-2">0 = primera posición</p>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Section -->
                        <div class="bg-white border border-slate-200 rounded-xl p-6">
                            <h3 class="text-lg font-semibold mb-4 text-slate-800">SEO</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-slate-800">Meta descripción</label>
                                    <textarea name="seo_description" id="seo_description" rows="3"
                                              placeholder="Descripción para motores de búsqueda..."
                                              class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary resize-none text-slate-800"><?php echo htmlspecialchars($faq['seo_description'] ?? ''); ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-slate-800">Palabras clave</label>
                                    <input type="text" name="keywords" id="keywords"
                                           value="<?php echo htmlspecialchars($faq['keywords'] ?? ''); ?>"
                                           placeholder="palabra1, palabra2, palabra3"
                                           class="w-full px-4 py-3 rounded-lg bg-gray-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary text-slate-800">
                                    <p class="text-xs text-slate-500 mt-2">Separa las palabras clave con comas</p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-2">
                            <button type="submit" name="action" value="save_draft"
                                    class="flex-1 bg-gray-200 text-gray-700 px-4 py-3 rounded-lg font-medium hover:bg-gray-300 transition-colors">
                                Guardar Borrador
                            </button>
                            <button type="submit" name="action" value="publish"
                                    class="flex-1 bg-success text-white px-4 py-3 rounded-lg font-medium hover:bg-green-600 transition-colors">
                                Actualizar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
    // Tags management
    const tagInput = document.getElementById('tag-input');
    const tagsContainer = document.getElementById('tags-container');
    const tagsHidden = document.getElementById('tags-hidden');
    let tags = <?php echo json_encode($faq['tags'] ?? []); ?>;

    function faqRenderTags() {
        // Remove existing tag elements
        tagsContainer.querySelectorAll('.tag-element').forEach(el => el.remove());

        // Add tag elements
        tags.forEach((tag, index) => {
            const tagElement = document.createElement('span');
            tagElement.className = 'tag-element bg-primary text-white px-3 py-1 rounded text-sm flex items-center';
            tagElement.innerHTML = `
                ${tag}
                <i class="fa-solid fa-times ml-2 cursor-pointer" data-index="${index}"></i>
            `;
            tagsContainer.insertBefore(tagElement, tagInput);
        });

        // Update hidden field
        tagsHidden.value = JSON.stringify(tags);

        // Bind remove
        tagsContainer.querySelectorAll('.tag-element i').forEach(icon => {
            icon.addEventListener('click', function () {
                const idx = parseInt(this.getAttribute('data-index'), 10);
                if (!isNaN(idx)) {
                    tags.splice(idx, 1);
                    faqRenderTags();
                }
            });
        });
    }

    tagInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && this.value.trim()) {
            e.preventDefault();
            const tag = this.value.trim();
            if (!tags.includes(tag)) {
                tags.push(tag);
                faqRenderTags();
                this.value = '';
            }
        }
    });

    // Initialize tags
    faqRenderTags();

    // Simple editor buttons
    document.querySelectorAll('.editor-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const command = this.dataset.command;
            const content = document.getElementById('answer');

            if (command === 'createLink') {
                const url = prompt('Ingrese la URL:');
                if (url) {
                    const selection = content.value.substring(content.selectionStart, content.selectionEnd);
                    const linkText = selection || prompt('Texto del enlace:') || url;
                    const link = `<a href="${url}" target="_blank">${linkText}</a>`;

                    const start = content.selectionStart;
                    const end = content.selectionEnd;
                    content.value = content.value.substring(0, start) + link + content.value.substring(end);
                }
            } else {
                document.execCommand(command, false, null);
            }
        });
    });
</script>