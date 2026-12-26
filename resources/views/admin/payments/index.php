<?php
$badgeClass = fn($s) => match ($s) {
    'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'verified' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'rejected' => 'bg-rose-50 text-rose-800 border-rose-200',
    'reversed' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
    default => 'bg-slate-100 text-slate-700 border-slate-200',
};
$statusTabs = [
    '' => 'Semua',
    'pending' => 'Menunggu Cek',
    'verified' => 'Terverifikasi',
    'rejected' => 'Ditolak',
    'reversed' => 'Reversed',
];
?>
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Verifikasi Pembayaran</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums"><?= count($payments) ?> transaksi ditampilkan.</p>
        </div>
        <a href="<?= url('admin/payments/cash') ?>" class="min-h-[44px] px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
            <i data-lucide="banknote" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Catat Bayar Tunai</span>
        </a>
    </div>

    <!-- Filter Chips -->
    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1">
        <?php foreach ($statusTabs as $val => $label):
            $active = ($currentStatus ?? '') === $val;
            $href = $val === '' ? url('admin/payments') : url("admin/payments?status={$val}");
        ?>
            <a href="<?= $href ?>" class="shrink-0 min-h-[40px] px-3.5 rounded-xl text-xs font-bold inline-flex items-center transition-colors <?= $active ? 'bg-slate-900 text-white' : 'bg-white border border-slate-300 text-slate-700 hover:bg-slate-100' ?>">
                <?= e($label) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (empty($payments)): ?>
        <div class="app-surface p-8 text-center text-xs text-slate-600">Tidak ada transaksi pembayaran untuk filter ini.</div>
    <?php else: ?>
        <!-- Mobile Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($payments as $p): ?>
                <div class="app-surface p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-600 tabular-nums"><?= e($p->payment_number) ?> &middot; <?= strtoupper(e($p->payment_method)) ?></div>
                            <h2 class="text-sm font-bold text-slate-900 truncate"><?= e($p->tenant_name) ?></h2>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-[11px] font-bold border <?= $badgeClass($p->status) ?>"><?= ucfirst(e($p->status)) ?></span>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="text-xs text-slate-600 tabular-nums"><?= e($p->payment_date) ?></span>
                        <span class="text-base font-extrabold text-slate-900 tabular-nums"><?= $p->formattedAmount() ?></span>
                    </div>
                    <div class="grid <?= $p->proof_file ? 'grid-cols-2' : 'grid-cols-1' ?> gap-2 pt-2 border-t border-slate-100">
                        <?php if ($p->proof_file): ?>
                            <a href="<?= url('admin/payments/' . $p->id . '/proof') ?>" target="_blank" rel="noopener" class="min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                                <i data-lucide="paperclip" class="w-4 h-4" aria-hidden="true"></i> Bukti
                            </a>
                        <?php endif; ?>
                        <a href="<?= url('admin/payments/' . $p->id) ?>" class="min-h-[44px] rounded-xl bg-brand-primary text-white text-xs font-bold inline-flex items-center justify-center">
                            <?= $p->status === 'pending' ? 'Verifikasi' : 'Detail' ?>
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
                            <th class="py-3 px-4">No. Transaksi</th>
                            <th class="py-3 px-4">Penyewa</th>
                            <th class="py-3 px-4">Metode</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4 text-right">Nominal</th>
                            <th class="py-3 px-4">Bukti</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($payments as $p): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums whitespace-nowrap"><?= e($p->payment_number) ?></td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900"><?= e($p->tenant_name) ?></div>
                                    <div class="text-slate-600 tabular-nums"><?= e($p->tenant_phone ?: '-') ?></div>
                                </td>
                                <td class="py-3.5 px-4 uppercase font-bold <?= $p->payment_method === 'cash' ? 'text-emerald-700' : 'text-brand-primary' ?>"><?= e($p->payment_method) ?></td>
                                <td class="py-3.5 px-4 text-slate-700 tabular-nums whitespace-nowrap"><?= e($p->payment_date) ?></td>
                                <td class="py-3.5 px-4 text-right font-extrabold text-slate-900 tabular-nums whitespace-nowrap"><?= $p->formattedAmount() ?></td>
                                <td class="py-3.5 px-4">
                                    <?php if ($p->proof_file): ?>
                                        <a href="<?= url('admin/payments/' . $p->id . '/proof') ?>" target="_blank" rel="noopener" class="font-bold text-brand-primary hover:underline">Lihat</a>
                                    <?php else: ?>
                                        <span class="text-slate-500">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border <?= $badgeClass($p->status) ?>"><?= ucfirst(e($p->status)) ?></span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="<?= url('admin/payments/' . $p->id) ?>" class="inline-flex items-center min-h-[36px] px-3 rounded-lg <?= $p->status === 'pending' ? 'bg-brand-primary text-white' : 'border border-slate-300 bg-white text-slate-800 hover:bg-slate-100' ?> text-xs font-bold">
                                        <?= $p->status === 'pending' ? 'Verifikasi' : 'Detail' ?>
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
