<div class="space-y-5">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Laporan Keuangan</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums">Periode: <strong><?= e($date_from) ?></strong> s/d <strong><?= e($date_to) ?></strong></p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <form method="GET" action="<?= url('admin/reports/financial') ?>" class="grid grid-cols-2 sm:flex items-center gap-2">
                <input type="date" name="date_from" value="<?= e($date_from) ?>" aria-label="Dari tanggal" class="min-h-[44px] px-3 text-xs bg-white border border-slate-300 rounded-xl text-slate-800">
                <input type="date" name="date_to" value="<?= e($date_to) ?>" aria-label="Sampai tanggal" class="min-h-[44px] px-3 text-xs bg-white border border-slate-300 rounded-xl text-slate-800">
                <button type="submit" class="col-span-2 sm:col-span-1 min-h-[44px] px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold">Filter</button>
            </form>
            <a href="<?= url('admin/reports/export/financial') . '?date_from=' . urlencode($date_from) . '&date_to=' . urlencode($date_to) ?>" class="min-h-[44px] px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="download" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-4 gap-3">
        <div class="app-surface p-4">
            <div class="text-xs font-semibold text-slate-600">Arus Kas Bersih</div>
            <div class="text-xl sm:text-2xl font-extrabold tabular-nums mt-1 <?= $summary['net_cash_flow'] >= 0 ? 'text-brand-primary' : 'text-rose-700' ?>">
                Rp <?= number_format($summary['net_cash_flow'], 0, ',', '.') ?>
            </div>
            <div class="text-[11px] text-slate-600 mt-1">Pendapatan - Pengeluaran</div>
        </div>
        <div class="app-surface p-4">
            <div class="text-xs font-semibold text-slate-600">Pendapatan Masuk</div>
            <div class="text-xl sm:text-2xl font-extrabold text-emerald-700 tabular-nums mt-1">Rp <?= number_format($summary['total_income'], 0, ',', '.') ?></div>
            <div class="text-[11px] text-slate-600 mt-1"><?= (int)$summary['verified_payments_count'] ?> pembayaran verified</div>
        </div>
        <div class="app-surface p-4">
            <div class="text-xs font-semibold text-slate-600">Pengeluaran</div>
            <div class="text-xl sm:text-2xl font-extrabold text-rose-700 tabular-nums mt-1">Rp <?= number_format($summary['total_expense'], 0, ',', '.') ?></div>
            <div class="text-[11px] text-slate-600 mt-1"><?= (int)$summary['expenses_count'] ?> transaksi beban</div>
        </div>
        <div class="app-surface p-4">
            <div class="text-xs font-semibold text-slate-600">Tagihan Diterbitkan</div>
            <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums mt-1">Rp <?= number_format($summary['total_billed'], 0, ',', '.') ?></div>
            <div class="text-[11px] text-slate-600 mt-1"><?= (int)$summary['invoices_count'] ?> invoice</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h2 class="text-sm font-bold text-slate-900">Pengeluaran per Kategori</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 font-bold text-slate-600">
                        <tr>
                            <th class="py-2.5 px-4">Kategori</th>
                            <th class="py-2.5 px-4 text-center">Jumlah</th>
                            <th class="py-2.5 px-4 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($summary['expenses_by_category'])): ?>
                            <tr><td colspan="3" class="py-6 text-center text-slate-600">Tidak ada pengeluaran pada periode ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($summary['expenses_by_category'] as $c): ?>
                                <tr>
                                    <td class="py-2.5 px-4 font-bold text-slate-900"><?= e($c['name']) ?></td>
                                    <td class="py-2.5 px-4 text-center text-slate-600 tabular-nums"><?= (int)$c['count'] ?>x</td>
                                    <td class="py-2.5 px-4 text-right font-bold text-rose-700 tabular-nums whitespace-nowrap">Rp <?= number_format((float)$c['total'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h2 class="text-sm font-bold text-slate-900">Penerimaan per Metode</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 font-bold text-slate-600">
                        <tr>
                            <th class="py-2.5 px-4">Metode</th>
                            <th class="py-2.5 px-4 text-center">Transaksi</th>
                            <th class="py-2.5 px-4 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($summary['payments_by_method'])): ?>
                            <tr><td colspan="3" class="py-6 text-center text-slate-600">Tidak ada pembayaran masuk pada periode ini.</td></tr>
                        <?php else: ?>
                            <?php foreach ($summary['payments_by_method'] as $pm): ?>
                                <tr>
                                    <td class="py-2.5 px-4 font-bold uppercase text-slate-900"><?= e($pm['payment_method']) ?></td>
                                    <td class="py-2.5 px-4 text-center text-slate-600 tabular-nums"><?= (int)$pm['count'] ?>x</td>
                                    <td class="py-2.5 px-4 text-right font-bold text-emerald-700 tabular-nums whitespace-nowrap">Rp <?= number_format((float)$pm['total'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
