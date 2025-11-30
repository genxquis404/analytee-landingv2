<?php
require_once("../auth.php");
require_once("../db.php");

$faqId = intval($_GET['id'] ?? 0);

if (empty($faqId)) {
    $_SESSION['error'] = 'ID de FAQ no especificado';
    header('Location: index.php');
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT * FROM faqs WHERE id = :id');
    $stmt->execute([':id' => $faqId]);
    $faq = $stmt->fetch();
    
    if (!$faq) {
        $_SESSION['error'] = 'FAQ no encontrada';
        header('Location: index.php');
        exit;
    }
} catch (PDOException $e) {
    $_SESSION['error'] = 'Error al cargar la FAQ';
    header('Location: index.php');
    exit;
}

$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';
unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar FAQ - FAQ Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script> window.FontAwesomeConfig = { autoReplaceSvg: 'nest'};</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#2563eb',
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
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        * { font-family: 'Inter', sans-serif; }
        body { background-color: #0F172A; }
    </style>
</head>
<body class="bg-body text-text">
<div class="min-h-screen flex">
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
            <a href="/dashboard/faq/index.php" class="flex items-center space-x-3 px-6 py-3 bg-primary/90 text-white rounded-r-full">
                <i class="fa-solid fa-question-circle w-5"></i>
                <span>Todas las FAQs</span>
            </a>
            <a href="/dashboard/faq/create.php" class="flex items-center space-x-3 px-6 py-3 text-soft hover:text-text hover:bg-body/40">
                <i class="fa-solid fa-plus-circle w-5"></i>
                <span>Nueva FAQ</span>
            </a>
        </nav>
    </aside>

    <main class="flex-1 flex flex-col">
        <header class="h-16 border-b border-border bg-secondary/80 backdrop-blur flex items-center justify-between px-4 lg:px-8">
            <div class="flex items-center space-x-3">
                <h1 class="text-lg font-semibold tracking-tight">Editar FAQ</h1>
            </div>
            <div class="flex items-center space-x-3">
                <a href="/dashboard/faq/index.php" class="hidden sm:inline-flex items-center px-3 py-2 text-xs border border-border rounded-lg hover:bg-body/60">
                    <i class="fa-solid fa-arrow-left mr-2"></i> Volver al listado
                </a>
            </div>
        </header>

        <section class="flex-1 overflow-y-auto">
            <form method="POST"
                  action="update.php"
                  enctype="multipart/form-data"
                  class="max-w-6xl mx-auto px-4 lg:px-8 py-8 space-y-6">
                
                <input type="hidden" name="faq_id" value="<?= htmlspecialchars($faq['id']); ?>">

                <?php if (!empty($error)): ?>
                    <div class="p-4 bg-danger/10 border border-danger/20 rounded-lg text-danger text-sm">
                        <?= htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="p-4 bg-success/10 border border-success/20 rounded-lg text-success text-sm">
                        <?= htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <div class="bg-secondary border border-border rounded-xl p-6 space-y-6">
                    <h2 class="text-sm font-semibold">Información básica</h2>

                    <div>
                        <label class="block text-xs font-semibold text-soft mb-2">Pregunta *</label>
                        <input type="text"
                               name="question"
                               value="<?= htmlspecialchars($faq['question'] ?? ''); ?>"
                               placeholder="Ingresa la pregunta"
                               required
                               class="w-full px-4 py-2 bg-body border border-border rounded-lg text-text placeholder-soft focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-soft mb-2">Respuesta *</label>
                        <textarea name="answer"
                                  placeholder="Ingresa la respuesta"
                                  required
                                  rows="6"
                                  class="w-full px-4 py-2 bg-body border border-border rounded-lg text-text placeholder-soft focus:outline-none focus:ring-2 focus:ring-primary"><?= htmlspecialchars($faq['answer'] ?? ''); ?></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-soft mb-2">Estado</label>
                        <select name="status"
                                class="w-full px-4 py-2 bg-body border border-border rounded-lg text-text focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="draft" <?= ($faq['status'] === 'draft') ? 'selected' : ''; ?>>Borrador</option>
                            <option value="published" <?= ($faq['status'] === 'published') ? 'selected' : ''; ?>>Publicado</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-4">
                    <button type="submit"
                            name="submit"
                            value="save_draft"
                            class="px-6 py-2 bg-soft text-body rounded-lg font-medium text-sm hover:bg-soft/90">
                        Guardar como borrador
                    </button>
                    <button type="submit"
                            name="submit"
                            value="publish"
                            class="px-6 py-2 bg-primary text-white rounded-lg font-medium text-sm hover:bg-primary/90">
                        Publicar
                    </button>
                </div>
            </form>
        </section>
    </main>
</div>
</body>
</html>
