<?php
// Esta vista asume que la autenticación ya se ha realizado
// desde dashboard/index.php antes de renderizar el layout.
?>

<div class="flex-1 overflow-y-auto">
    <div class="max-w-6xl mx-auto px-4 lg:px-8 py-8">
        <!-- Top bar local -->
        <header class="h-16 border border-slate-200 bg-white/80 backdrop-blur flex items-center justify-between px-4 lg:px-6 rounded-t-2xl shadow-sm">
            <div class="flex items-center space-x-3">
                <h1 class="text-lg font-semibold tracking-tight text-slate-800 flex items-center gap-2">
                    <i class="fa-solid fa-circle-question text-primary"></i>
                    Crear nueva FAQ
                </h1>
            </div>
            <div class="flex items-center space-x-3">
                <a href="/dashboard/index.php?view=faq.list"
                   class="hidden sm:inline-flex items-center px-3 py-2 text-xs border border-slate-200 rounded-lg hover:bg-gray-50 text-slate-500">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Volver al listado
                </a>
            </div>
        </header>

        <!-- Formulario -->
        <section class="border border-slate-200 border-t-0 bg-white rounded-b-2xl shadow-sm">
            <form method="POST"
                  action="/dashboard/faq/store.php"
                  enctype="multipart/form-data"
                  class="px-4 lg:px-8 py-8 space-y-6">

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <!-- Columna izquierda: pregunta, respuesta, categoría -->
                    <div class="xl:col-span-2 space-y-6">

                        <!-- Pregunta -->
                        <div id="question-section">
                            <label class="block text-sm font-medium mb-2 text-slate-800">Pregunta</label>
                            <input type="text"
                                   name="question"
                                   required
                                   placeholder="Ej: ¿Cómo funciona el análisis de reseñas?"
                                   class="w-full px-4 py-3 rounded-lg bg-white border border-slate-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm text-slate-800 placeholder-slate-500">
                        </div>

                        <!-- Respuesta -->
                        <div id="answer-section">
                            <label class="block text-sm font-medium mb-2 text-slate-800">Respuesta</label>
                            <div class="border border-slate-200 rounded-lg overflow-hidden bg-white">
                                <div class="border-b border-slate-200 p-2 bg-gray-50 flex items-center space-x-2 text-slate-500 text-xs">
                                    <button type="button" class="p-1.5 hover:bg-gray-100 rounded"><i class="fa-solid fa-bold"></i></button>
                                    <button type="button" class="p-1.5 hover:bg-gray-100 rounded"><i class="fa-solid fa-italic"></i></button>
                                    <button type="button" class="p-1.5 hover:bg-gray-100 rounded"><i class="fa-solid fa-list-ul"></i></button>
                                </div>
                                <textarea name="answer"
                                          rows="8"
                                          placeholder="Escribe aquí la respuesta completa..."
                                          class="w-full px-4 py-3 bg-white border-0 focus:outline-none focus:ring-0 text-sm resize-y text-slate-800 placeholder-slate-500"></textarea>
                            </div>
                        </div>

                        <!-- Categoría -->
                        <div id="category-section">
                            <label class="block text-sm font-medium mb-2 text-slate-800">Categoría</label>
                            <select name="category"
                                    class="w-full px-4 py-3 rounded-lg bg-white border border-slate-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm text-slate-800">
                                <option value="General">General</option>
                                <option value="Producto">Producto</option>
                                <option value="Precios">Precios</option>
                                <option value="Soporte">Soporte</option>
                                <option value="Integraciones">Integraciones</option>
                                <option value="Seguridad">Seguridad</option>
                            </select>
                        </div>

                        <!-- Tags -->
                        <div id="tags-section">
                            <label class="block text-sm font-medium mb-2 text-slate-800">Tags</label>
                            <div class="border border-slate-200 rounded-lg p-3 bg-white min-h-[48px]">
                                <div id="tag-list" class="flex flex-wrap gap-2 mb-2"></div>
                                <input id="tag-input"
                                       type="text"
                                       placeholder="Escribe un tag y pulsa Enter"
                                       class="w-full bg-gray-50 border border-slate-200 rounded px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-primary text-slate-800 placeholder-slate-500">
                            </div>
                            <!-- Aquí se inyectarán inputs ocultos name="tags[]" -->
                        </div>

                    </div>

                    <!-- Columna derecha: SEO / estado / orden -->
                    <div class="space-y-6">

                        <!-- SEO -->
                        <div class="bg-white border border-slate-200 rounded-xl p-4 space-y-3">
                            <h2 class="text-sm font-semibold mb-2 flex items-center text-slate-800">
                                <i class="fa-solid fa-magnifying-glass-chart mr-2 text-accent"></i> SEO básico
                            </h2>

                            <div>
                                <label class="block text-xs font-medium mb-1 text-slate-500">Meta descripción</label>
                                <textarea name="seo_description"
                                          rows="2"
                                          placeholder="Texto que aparecerá como descripción en Google."
                                          class="w-full px-3 py-2 rounded-lg bg-gray-50 border border-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-primary resize-none text-slate-800 placeholder-slate-500"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-medium mb-1 text-slate-500">Palabras clave (separadas por coma)</label>
                                <input type="text"
                                       name="keywords"
                                       placeholder="faq, ayuda, soporte, preguntas frecuentes"
                                       class="w-full px-3 py-2 rounded-lg bg-gray-50 border border-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-primary text-slate-800 placeholder-slate-500">
                            </div>
                        </div>

                        <!-- Estado y orden -->
                        <div class="bg-white border border-slate-200 rounded-xl p-4 space-y-4">
                            <h2 class="text-sm font-semibold flex items-center text-slate-800">
                                <i class="fa-solid fa-toggle-on mr-2 text-success"></i> Estado de publicación
                            </h2>

                            <div>
                                <label class="block text-xs font-medium mb-1 text-slate-500">Estado</label>
                                <select name="status"
                                        class="w-full px-3 py-2 rounded-lg bg-gray-50 border border-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-primary text-slate-800">
                                    <option value="draft">Borrador</option>
                                    <option value="active" selected>Activa</option>
                                    <option value="inactive">Inactiva</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium mb-1 text-slate-500">Orden</label>
                                <input type="number"
                                       name="order"
                                       value="0"
                                       min="0"
                                       class="w-full px-3 py-2 rounded-lg bg-gray-50 border border-slate-200 text-xs focus:outline-none focus:ring-1 focus:ring-primary text-slate-800">
                                <p class="text-xs text-slate-500 mt-1">0 = primera posición</p>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="flex gap-3">
                            <button type="submit"
                                    name="submit"
                                    value="draft"
                                    class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 text-xs text-slate-500 hover:bg-gray-50">
                                <i class="fa-regular fa-save mr-2"></i> Guardar borrador
                            </button>
                            <button type="submit"
                                    name="submit"
                                    value="publish"
                                    class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary text-xs font-semibold hover:bg-primary/90 text-white">
                                <i class="fa-solid fa-paper-plane mr-2"></i> Publicar FAQ
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </section>
    </div>
</div>

<script>
// Gestión de tags con inputs ocultos tags[]
document.addEventListener('DOMContentLoaded', function () {
    const tagInput = document.getElementById('tag-input');
    const tagList  = document.getElementById('tag-list');
    const form     = document.querySelector('form');

    function addTag(label) {
        const value = label.trim();
        if (!value) return;

        // chip visual
        const chip = document.createElement('span');
        chip.className = "bg-primary text-white px-3 py-1 rounded text-xs flex items-center mb-1";
        chip.innerHTML = `
            <span>${value}</span>
            <i class="fa-solid fa-times ml-2 cursor-pointer text-[10px]"></i>
        `;
        tagList.appendChild(chip);

        // input oculto
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'tags[]';
        hidden.value = value;
        chip.appendChild(hidden);

        chip.querySelector('i').addEventListener('click', function () {
            chip.remove();
        });
    }

    if (tagInput && form && tagList) {
        tagInput.addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addTag(tagInput.value);
                tagInput.value = '';
            }
        });
    }
});
</script>