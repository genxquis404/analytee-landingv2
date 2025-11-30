<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../db.php';

try {
    $stmt = $pdo->prepare('SELECT * FROM faqs ORDER BY created_at DESC');
    $stmt->execute();
    $faqs = $stmt->fetchAll();
} catch (PDOException $e) {
    $faqs = [];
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
    <title>FAQs - Dashboard</title>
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
            <h1 class="text-lg font-semibold tracking-tight">Listado de FAQs</h1>
            <a href="/dashboard/faq/create.php"
               class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary/90">
                <i class="fa-solid fa-plus mr-2"></i> Nueva FAQ
            </a>
        </header>

        <section class="flex-1 overflow-y-auto p-6 lg:p-10">
            <?php if (!empty($error)): ?>
                <div class="mb-4 p-4 bg-danger/10 border border-danger/20 rounded-lg text-danger text-sm">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="mb-4 p-4 bg-success/10 border border-success/20 rounded-lg text-success text-sm">
                    <?= htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <div class="bg-secondary border border-border rounded-xl p-6 shadow-soft">
                <h2 class="text-sm font-semibold mb-4">Total: <?php echo count($faqs); ?> FAQs</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-xs text-soft border-b border-border">
                            <tr>
                                <th class="text-left py-3">PREGUNTA</th>
                                <th class="text-left py-3">ESTADO</th>
                                <th class="text-left py-3">FECHA</th>
                                <th class="text-right py-3">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <?php if (empty($faqs)): ?>
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-soft">
                                        No se han creado FAQs todavía.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($faqs as $faq): ?>
                                    <tr class="hover:bg-body/40">
                                        <td class="py-4 pr-4">
                                            <span class="font-medium text-text">
                                                <?= htmlspecialchars($faq['question'] ?? 'Sin pregunta'); ?>
                                            </span>
                                        </td>
                                        <td class="py-4 pr-4">
                                            <?php
                                            $status = strtolower(trim($faq['status'] ?? 'draft'));
                                            $badge = [
                                                'published' => 'bg-success/20 text-success',
                                                'draft' => 'bg-border text-soft',
                                            ];
                                            ?>
                                            <span class="px-2.5 py-1 rounded text-xs font-medium <?= $badge[$status] ?? 'bg-border text-soft' ?>">
                                                <?= ($status === 'published') ? 'Publicado' : 'Borrador'; ?>
                                            </span>
                                        </td>
                                        <td class="py-4 pr-4 text-soft">
                                            <?php
                                            $date = $faq['created_at'] ?? '';
                                            if (!empty($date)) {
                                                echo date('d/m/Y H:i', strtotime($date));
                                            } else {
                                                echo '-';
                                            }
                                            ?>
                                        </td>
                                        <td class="py-4 pr-4 text-right space-x-2">
                                            <a href="/dashboard/faq/edit.php?id=<?= intval($faq['id']); ?>"
                                               class="inline-flex items-center px-3 py-1 text-xs bg-primary/10 text-primary rounded hover:bg-primary/20">
                                                <i class="fa-solid fa-edit mr-1"></i> Editar
                                            </a>
                                            <form method="POST" action="/dashboard/faq/delete.php" style="display:inline;">
                                                <input type="hidden" name="faq_id" value="<?= intval($faq['id']); ?>">
                                                <button type="submit" 
                                                        onclick="return confirm('¿Está seguro de que desea eliminar esta FAQ?');"
                                                        class="inline-flex items-center px-3 py-1 text-xs bg-danger/10 text-danger rounded hover:bg-danger/20">
                                                    <i class="fa-solid fa-trash mr-1"></i> Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>
