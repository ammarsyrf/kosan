<?php
$exportQs = !empty($currentStatus) ? '?status=' . urlencode((string)$currentStatus) : '';
$badgeClass = fn($s) => match ($s) {
    'unpaid' => 'bg-amber-50 text-amber-800 border-amber-200',
    'partially_paid' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
    'paid' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'overdue' => 'bg-rose-50 text-rose-800 border-rose-200',
    default => 'bg-slate-100 text-slate-700 border-slate-200',
};
$statusTabs = [
    '' => 'Semua',
    'unpaid' => 'Belum Bayar',
    'partially_paid' => 'Sebagian',
    'paid' => 'Lunas',
    'overdue' => 'Jatuh Tempo',
];
?>
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Tagihan & Invoice</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums"><?= count($invoices) ?> invoice ditampilkan.</p>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-2">
            <a href="<?= url('admin/invoices/export' . $exportQs) ?>" class="min-h-[44px] px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Export CSV</span>
            </a>
            <a href="<?= url('admin/invoices/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Buat Invoice</span>
            </a>
        </div>
    </div>

    <!-- Status Filter Chips -->
    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1">
        <?php foreach ($statusTabs as $val => $label):
            $active = ($currentStatus ?? '') === $val;
            $href = $val === '' ? url('admin/invoices') : url("admin/invoices?status={$val}");
        ?>
            <a href="<?= $href ?>" class="shrink-0 min-h-[40px] px-3.5 rounded-xl text-xs font-bold inline-flex items-center transition-colors <?= $active ? 'bg-slate-900 text-white' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-100' ?>">
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($invoices)): ?>
        <div class="app-surface p-8 text-center text-xs text-slate-600">Tidak ada invoice untuk filter ini.</div>
    <?php else: ?>
        <!-- Mobile & Half-Screen Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($invoices as $inv): ?>
                <div class="app-surface p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-600 tabular-nums"><?= e($inv->invoice_number) ?> &middot; Kamar <?= e($inv->room_number) ?></div>
                            <h2 class="text-sm font-bold text-slate-900 truncate"><?= e($inv->tenant_name) ?></h2>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-[11px] font-bold border <?= $badgeClass($inv->status) ?>"><?= ucfirst(str_replace('_', ' ', e($inv->status))) ?></span>
                    </div>
                    <div class="flex items-baseline justify-between gap-2 text-xs">
                        <span class="<?= $inv->isOverdue() ? 'text-rose-700 font-bold' : 'text-slate-600' ?> tabular-nums">Tempo: <?= e($inv->due_date) ?></span>
                        <span class="text-base font-extrabold tabular-nums <?= $inv->balance > 0 ? 'text-rose-700' : 'text-emerald-700' ?>">
                            Sisa <?= $inv->formattedBalance() ?>
                        </span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100">
                        <a href="<?= url('admin/invoices/' . $inv->id) ?>" class="min-h-[44px] rounded-xl bg-brand-primary text-white text-xs font-bold inline-flex items-center justify-center">Detail</a>
                        <a href="<?= url('admin/invoices/' . $inv->id . '/print') ?>" target="_blank" rel="noopener" class="min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 text-xs font-bold inline-flex items-center justify-center">Cetak</a>
                        <a href="<?= url('admin/invoices/' . $inv->id . '/export') ?>" class="min-h-[44px] rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 text-xs font-bold inline-flex items-center justify-center">CSV</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Desktop Table -->
        <div class="hidden xl:block app-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 whitespace-nowrap">
                        <tr>
                            <th class="py-3 px-4">No. Invoice</th>
                            <th class="py-3 px-4">Penyewa</th>
                            <th class="py-3 px-4">Jatuh Tempo</th>
                            <th class="py-3 px-4 text-right">Total</th>
                            <th class="py-3 px-4 text-right">Sisa</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($invoices as $inv): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums whitespace-nowrap"><?= e($inv->invoice_number) ?></td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900"><?= e($inv->tenant_name) ?></div>
                                    <div class="text-slate-600">Kamar <?= e($inv->room_number) ?></div>
                                </td>
                                <td class="py-3.5 px-4 tabular-nums whitespace-nowrap <?= $inv->isOverdue() ? 'text-rose-700 font-bold' : 'text-slate-700' ?>"><?= e($inv->due_date) ?></td>
                                <td class="py-3.5 px-4 text-right font-semibold text-slate-900 tabular-nums whitespace-nowrap"><?= $inv->formattedTotal() ?></td>
                                <td class="py-3.5 px-4 text-right font-bold tabular-nums whitespace-nowrap <?= $inv->balance > 0 ? 'text-rose-700' : 'text-emerald-700' ?>"><?= $inv->formattedBalance() ?></td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-bold border whitespace-nowrap <?= $badgeClass($inv->status) ?>"><?= ucfirst(str_replace('_', ' ', e($inv->status))) ?></span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="<?= url('admin/invoices/' . $inv->id) ?>" class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-brand-primary text-white text-xs font-bold">Detail</a>
                                    <a href="<?= url('admin/invoices/' . $inv->id . '/print') ?>" target="_blank" rel="noopener" aria-label="Cetak invoice <?= e($inv->invoice_number) ?>" class="inline-flex items-center justify-center min-h-[36px] w-9 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 ml-1">
                                        <i data-lucide="printer" class="w-4 h-4" aria-hidden="true"></i>
                                    </a>
                                    <a href="<?= url('admin/invoices/' . $inv->id . '/export') ?>" aria-label="Export CSV invoice <?= e($inv->invoice_number) ?>" class="inline-flex items-center justify-center min-h-[36px] w-9 rounded-lg border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 ml-1">
                                        <i data-lucide="file-spreadsheet" class="w-4 h-4" aria-hidden="true"></i>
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
