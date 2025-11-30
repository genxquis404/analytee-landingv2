<?php
$path = __DIR__ . '/../../faq/data/faqs.json';
$faqs = [];

if (file_exists($path)) {
    $raw = file_get_contents($path);
    $data = json_decode($raw, true);

    // Estructura nueva { faqs: [...], metadata: {...} }
    if (is_array($data) && isset($data['faqs']) && is_array($data['faqs'])) {
        $faqs = $data['faqs'];
    } elseif (is_array($data)) {
        // Compatibilidad con estructura antigua (array plano)
        $faqs = $data;
    }
}

// Ordenar por fecha desc
usort($faqs, function ($a, $b) {
    $aT = isset($a['created_at']) ? strtotime($a['created_at']) : 0;
    $bT = isset($b['created_at']) ? strtotime($b['created_at']) : 0;
    return $bT <=> $aT;
});
?>

<div class="flex-1 overflow-y-auto p-6 lg:p-10">
    <div class="max-w-6xl mx-auto">
        <!-- Top bar local del módulo FAQ -->
        <header class="h-16 border border-slate-200 bg-white/80 backdrop-blur flex items-center justify-between px-4 lg:px-6 rounded-t-2xl shadow-sm">
            <h1 class="text-lg font-semibold tracking-tight text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-circle-question text-primary"></i>
                Listado de FAQs
            </h1>
            <a href="/dashboard/index.php?view=faq.create"
               class="inline-flex items-center px-4 py-2 bg-primary text-white text-sm rounded-lg hover:bg-primary/90">
                <i class="fa-solid fa-plus mr-2"></i> Nueva FAQ
            </a>
        </header>

        <!-- Contenido -->
        <section class="border border-slate-200 border-t-0 bg-white rounded-b-2xl shadow-sm px-4 lg:px-6 py-6">
            <div class="bg-white rounded-xl">
                <h2 class="text-sm font-semibold mb-4 text-slate-800">Total: <?php echo count($faqs); ?> FAQs</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-xs text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="text-left py-3">PREGUNTA</th>
                            <th class="text-left py-3">CATEGORÍA</th>
                            <th class="text-left py-3">ESTADO</th>
                            <th class="text-left py-3">FECHA</th>
                            <th class="text-right py-3">ACCIONES</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">

                        <?php if (empty($faqs)): ?>
                            <tr>
                                <td colspan="5" class="py-6 text-center text-slate-500">
                                    No se han creado FAQs todavía.
                                </td>
                            </tr>
                        <?php else: ?>

                            <?php foreach ($faqs as $faq): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="py-4 pr-4">
                                        <span class="font-medium text-slate-800">
                                            <?= htmlspecialchars($faq['question'] ?? 'Sin pregunta'); ?>
                                        </span>
                                    </td>

                                    <td class="py-4 pr-4">
                                        <span class="px-2.5 py-1 rounded text-xs font-medium bg-accent/20 text-accent">
                                            <?= htmlspecialchars($faq['category'] ?? 'General'); ?>
                                        </span>
                                    </td>

                                    <td class="py-4 pr-4">
                                        <?php
                                        $status = strtolower(trim($faq['status'] ?? 'active'));
                                        $badge = [
                                            'active'   => 'bg-success/20 text-success',
                                            'inactive' => 'bg-warning/20 text-warning',
                                            'draft'    => 'bg-slate-200 text-slate-500',
                                        ];
                                        ?>
                                        <span class="px-2.5 py-1 rounded text-xs font-medium <?= $badge[$status] ?? 'bg-slate-200 text-slate-500' ?>">
                                            <?= ucfirst($status); ?>
                                        </span>
                                    </td>

                                    <td class="py-4 pr-4 text-slate-500">
                                        <?php
                                        $date = $faq['created_at'] ?? '';
                                        echo $date ? date('d/m/Y H:i', strtotime($date)) : '—';
                                        ?>
                                    </td>

                                    <td class="py-4 text-right space-x-3">
                                        <!-- Ver -->
                                        <a href="#"
                                           onclick="alert('Vista previa: <?= htmlspecialchars($faq['question'] ?? ''); ?>')"
                                           class="text-accent hover:text-white">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>

                                        <!-- Editar -->
                                        <a href="/dashboard/index.php?view=faq.edit&id=<?= urlencode($faq['id']); ?>"
                                           class="text-primary hover:text-white">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </a>

                                        <!-- Eliminar -->
                                        <a href="/dashboard/faq/delete.php?id=<?= urlencode($faq['id']); ?>"
                                           onclick="return confirm('¿Eliminar esta FAQ?')"
                                           class="text-danger hover:text-white">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php endif; ?>

                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>