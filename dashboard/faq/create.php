<?php
// Protección del dashboard
require_once __DIR__ . '/../auth.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear FAQ - FAQ Manager</title>

    <!-- Tailwind desde CDN, igual que en blog_dashborad.html -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        ::-webkit-scrollbar { display: none; }
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #0F172A; }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563EB',
                        secondary: '#0B1220',
                        accent: '#38BDF8',
                        success: '#22C55E',
                        warning: '#FACC15',
                        danger: '#EF4444',
                        border: '#1E293B',
                        text: '#E2E8F0',
                        soft: '#94A3B8',
                        body: '#020617',
                    },
                    boxShadow: {
                        soft: '0 10px 40px rgba(15, 23, 42, 0.75)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-body text-text">
<div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-72 bg-secondary border-r border-border hidden lg:flex flex-col">
        <div class="px-6 py-4 border-b border-border flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white font-bold">F</div>
                <div>
                    <p class="text-sm font-semibold tracking-wide">FAQ Manager</p>
                    <p class="text-xs text-soft">Panel de contenidos</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 py-6 space-y-1 text-sm">
            <p class="px-6 text-[11px] text-soft uppercase tracking-wide mb-2">Navegación</p>
            <a href="/dashboard/index.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-gauge-high w-5"></i>
                <span>Dashboard general</span>
            </a>
            <a href="/dashboard/faq/index.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-question-circle w-5"></i>
                <span>Todas las FAQs</span>
            </a>
            <a href="/dashboard/faq/create.php" class="flex items-center space-x-3 px-6 py-3 bg-primary/90 text-white rounded-r-full">
                <i class="fa-solid fa-plus-circle w-5"></i>
                <span>Nueva FAQ</span>
            </a>
        </nav>
    </aside>

    <!-- Contenido principal -->
    <main class="flex-1 flex flex-col">
        <!-- Top bar -->
        <header class="h-16 border-b border-border bg-secondary/80 backdrop-blur flex items-center justify-between px-4 lg:px-8">
            <div class="flex items-center space-x-3">
                <h1 class="text-lg font-semibold tracking-tight">Crear nueva FAQ</h1>
            </div>
            <div class="flex items-center space-x-3">
                <a href="/dashboard/faq/index.php"
                   class="hidden sm:inline-flex items-center px-3 py-2 text-xs border border-border rounded-lg hover:bg-body/60">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Volver al listado
                </a>
            </div>
        </header>

        <!-- Formulario -->
        <section class="flex-1 overflow-y-auto">
            <form method="POST"
                  action="store.php"
                  enctype="multipart/form-data"
                  class="max-w-6xl mx-auto px-4 lg:px-8 py-8 space-y-6">

                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    <!-- Columna izquierda: pregunta, respuesta, categoría -->
                    <div class="xl:col-span-2 space-y-6">

                        <!-- Pregunta -->
                        <div id="question-section">
                            <label class="block text-sm font-medium mb-2">Pregunta</label>
                            <input type="text"
                                   name="question"
                                   required
                                   placeholder="Ej: ¿Cómo funciona el análisis de reseñas?"
                                   class="w-full px-4 py-3 rounded-lg bg-secondary border border-border focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm">
                        </div>

                        <!-- Respuesta -->
                        <div id="answer-section">
                            <label class="block text-sm font-medium mb-2">Respuesta</label>
                            <div class="border border-border rounded-lg overflow-hidden bg-secondary">
                                <div class="border-b border-border p-2 bg-body flex items-center space-x-2 text-soft text-xs">
                                    <button type="button" class="p-1.5 hover:bg-secondary rounded"><i class="fa-solid fa-bold"></i></button>
                                    <button type="button" class="p-1.5 hover:bg-secondary rounded"><i class="fa-solid fa-italic"></i></button>
                                    <button type="button" class="p-1.5 hover:bg-secondary rounded"><i class="fa-solid fa-list-ul"></i></button>
                                </div>
                                <textarea name="answer"
                                          rows="8"
                                          placeholder="Escribe aquí la respuesta completa..."
                                          class="w-full px-4 py-3 bg-secondary border-0 focus:outline-none focus:ring-0 text-sm resize-y"></textarea>
                            </div>
                        </div>

                        <!-- Categoría -->
                        <div id="category-section">
                            <label class="block text-sm font-medium mb-2">Categoría</label>
                            <select name="category"
                                    class="w-full px-4 py-3 rounded-lg bg-secondary border border-border focus:border-primary focus:ring-1 focus:ring-primary outline-none text-sm">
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
                            <label class="block text-sm font-medium mb-2">Tags</label>
                            <div class="border border-border rounded-lg p-3 bg-secondary min-h-[48px]">
                                <div id="tag-list" class="flex flex-wrap gap-2 mb-2"></div>
                                <input id="tag-input"
                                       type="text"
                                       placeholder="Escribe un tag y pulsa Enter"
                                       class="w-full bg-body border border-border rounded px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-primary">
                            </div>
                            <!-- Aquí se inyectarán inputs ocultos name="tags[]" -->
                        </div>

                    </div>

                    <!-- Columna derecha: SEO / estado / orden -->
                    <div class="space-y-6">

                        <!-- SEO -->
                        <div class="bg-secondary border border-border rounded-xl p-4 space-y-3">
                            <h2 class="text-sm font-semibold mb-2 flex items-center">
                                <i class="fa-solid fa-magnifying-glass-chart mr-2 text-accent"></i> SEO básico
                            </h2>

                            <div>
                                <label class="block text-xs font-medium mb-1">Meta descripción</label>
                                <textarea name="seo_description"
                                          rows="2"
                                          placeholder="Texto que aparecerá como descripción en Google."
                                          class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary resize-none"></textarea>
                            </div>

                            <div>
                                <label class="block text-xs font-medium mb-1">Palabras clave (separadas por coma)</label>
                                <input type="text"
                                       name="keywords"
                                       placeholder="faq, ayuda, soporte, preguntas frecuentes"
                                       class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary">
                            </div>
                        </div>

                        <!-- Estado y orden -->
                        <div class="bg-secondary border border-border rounded-xl p-4 space-y-4">
                            <h2 class="text-sm font-semibold flex items-center">
                                <i class="fa-solid fa-toggle-on mr-2 text-success"></i> Estado de publicación
                            </h2>

                            <div>
                                <label class="block text-xs font-medium mb-1">Estado</label>
                                <select name="status"
                                        class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary">
                                    <option value="draft">Borrador</option>
                                    <option value="active" selected>Activa</option>
                                    <option value="inactive">Inactiva</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium mb-1">Orden</label>
                                <input type="number"
                                       name="order"
                                       value="0"
                                       min="0"
                                       class="w-full px-3 py-2 rounded-lg bg-body border border-border text-xs focus:outline-none focus:ring-1 focus:ring-primary">
                                <p class="text-xs text-soft mt-1">0 = primera posición</p>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="flex gap-3">
                            <button type="submit"
                                    name="submit"
                                    value="draft"
                                    class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg border border-border text-xs text-soft hover:bg-body/60">
                                <i class="fa-regular fa-save mr-2"></i> Guardar borrador
                            </button>
                            <button type="submit"
                                    name="submit"
                                    value="publish"
                                    class="flex-1 inline-flex items-center justify-center px-4 py-2 rounded-lg bg-primary text-xs font-semibold hover:bg-primary/90">
                                <i class="fa-solid fa-paper-plane mr-2"></i> Publicar FAQ
                            </button>
                        </div>

                    </div>
                </div>
            </form>
        </section>
    </main>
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
</body>
</html>