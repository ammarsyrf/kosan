<?php
$badgeClass = fn($s) => match ($s) {
    'active' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'terminated' => 'bg-rose-50 text-rose-800 border-rose-200',
    'completed' => 'bg-blue-50 text-blue-800 border-blue-200',
    'extended' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
    default => 'bg-slate-100 text-slate-700 border-slate-200',
};
?>
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Kontrak Sewa</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums"><?= count($contracts) ?> kontrak tercatat.</p>
        </div>
        <a href="<?= url('admin/contracts/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
            <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Buat Kontrak</span>
        </a>
    </div>

    <?php if (empty($contracts)): ?>
        <div class="app-surface p-8 text-center space-y-2">
            <h2 class="text-sm font-bold text-slate-900">Belum ada kontrak sewa</h2>
            <p class="text-xs text-slate-600">Buat kontrak langsung atau konversi dari booking yang terkonfirmasi.</p>
        </div>
    <?php else: ?>
        <!-- Mobile Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($contracts as $c): ?>
                <div class="app-surface p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-600 tabular-nums"><?= e($c->contract_number) ?> &middot; Kamar <?= e($c->room_number) ?></div>
                            <h2 class="text-sm font-bold text-slate-900 truncate"><?= e($c->tenant_name) ?></h2>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-[11px] font-bold border <?= $badgeClass($c->status) ?>"><?= ucfirst(e($c->status)) ?></span>
                    </div>
                    <div class="flex items-baseline justify-between text-xs">
                        <span class="text-slate-600 tabular-nums"><?= e($c->start_date) ?> s/d <?= e($c->end_date) ?></span>
                        <span class="text-sm font-extrabold text-slate-900 tabular-nums"><?= $c->formattedPrice() ?></span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                        <a href="<?= url('admin/contracts/' . $c->id) ?>" class="min-h-[44px] rounded-xl bg-brand-primary text-white text-xs font-bold inline-flex items-center justify-center">Detail</a>
                        <a href="<?= url('admin/contracts/' . $c->id . '/print') ?>" target="_blank" rel="noopener" class="min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                            <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i> Cetak
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Desktop Table -->
        <div class="hidden xl:block app-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600">
                        <tr>
                            <th class="py-3 px-4">No. Kontrak</th>
                            <th class="py-3 px-4">Kamar</th>
                            <th class="py-3 px-4">Penyewa</th>
                            <th class="py-3 px-4">Periode</th>
                            <th class="py-3 px-4">Tarif / Bln</th>
                            <th class="py-3 px-4">Tgl Tagihan</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($contracts as $c): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums whitespace-nowrap"><?= e($c->contract_number) ?></td>
                                <td class="py-3.5 px-4 font-bold text-slate-900"><?= e($c->room_number) ?></td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900"><?= e($c->tenant_name) ?></div>
                                    <div class="text-slate-600 tabular-nums"><?= e($c->tenant_phone) ?></div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 tabular-nums whitespace-nowrap"><?= e($c->start_date) ?> s/d <?= e($c->end_date) ?></td>
                                <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums whitespace-nowrap"><?= $c->formattedPrice() ?></td>
                                <td class="py-3.5 px-4 font-bold text-brand-primary tabular-nums">Tgl <?= (int)$c->billing_anchor_day ?></td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border <?= $badgeClass($c->status) ?>"><?= ucfirst(e($c->status)) ?></span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="<?= url('admin/contracts/' . $c->id) ?>" class="inline-flex items-center min-h-[36px] px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold">Detail</a>
                                    <a href="<?= url('admin/contracts/' . $c->id . '/print') ?>" target="_blank" rel="noopener" aria-label="Cetak kontrak <?= e($c->contract_number) ?>" class="inline-flex items-center justify-center min-h-[36px] w-9 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 ml-1">
                                        <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
