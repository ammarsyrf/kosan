<div class="space-y-5 sm:space-y-6">
    <!-- Header & Period Filter -->
    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Ringkasan Owner</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums">
                Periode: <strong><?= e($date_from ?? '') ?></strong> s/d <strong><?= e($date_to ?? '') ?></strong>
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <form method="GET" action="<?= url('owner/dashboard') ?>" class="flex flex-wrap items-center gap-2">
                <label for="owner-filter" class="sr-only">Pilih periode laporan</label>
                <select id="owner-filter" name="filter" onchange="this.form.submit()" class="min-h-[44px] text-xs font-bold text-slate-800 bg-white border border-slate-300 rounded-xl px-3">
                    <option value="this_month" <?= ($filter ?? '') === 'this_month' ? 'selected' : '' ?>>Bulan Ini</option>
                    <option value="last_month" <?= ($filter ?? '') === 'last_month' ? 'selected' : '' ?>>Bulan Lalu</option>
                    <option value="today" <?= ($filter ?? '') === 'today' ? 'selected' : '' ?>>Hari Ini</option>
                    <option value="this_year" <?= ($filter ?? '') === 'this_year' ? 'selected' : '' ?>>Tahun Ini</option>
                    <option value="custom" <?= ($filter ?? '') === 'custom' ? 'selected' : '' ?>>Kustom...</option>
                </select>
                <?php if (($filter ?? '') === 'custom'): ?>
                    <input type="date" name="date_from" value="<?= e($date_from ?? '') ?>" aria-label="Tanggal mulai" class="min-h-[44px] text-xs bg-white border border-slate-300 rounded-xl px-2.5 text-slate-800">
                    <input type="date" name="date_to" value="<?= e($date_to ?? '') ?>" aria-label="Tanggal akhir" class="min-h-[44px] text-xs bg-white border border-slate-300 rounded-xl px-2.5 text-slate-800">
                    <button type="submit" class="min-h-[44px] text-xs font-bold bg-brand-primary text-white px-4 rounded-xl whitespace-nowrap">Terapkan</button>
                <?php endif; ?>
            </form>
            <div class="grid grid-cols-2 sm:flex gap-2">
                <a href="<?= url('admin/payments/cash') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 whitespace-nowrap transition-colors">
                    <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                    <span>Bayar Tunai</span>
                </a>
                <a href="<?= url('admin/reports/export/financial') . '?date_from=' . urlencode($date_from ?? '') . '&date_to=' . urlencode($date_to ?? '') ?>" class="min-h-[44px] px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 whitespace-nowrap transition-colors">
                    <i data-lucide="download" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>
    </div>

    <!-- 2x2 Financial KPI Grid -->
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3">
        <div class="app-surface p-4">
            <div class="text-xs font-semibold text-slate-600">Arus Kas Bersih</div>
            <div class="text-xl sm:text-2xl font-extrabold tabular-nums mt-1 <?= ($financial['net_cash_flow'] ?? 0) >= 0 ? 'text-brand-primary' : 'text-rose-700' ?>">
                Rp <?= number_format((float)($financial['net_cash_flow'] ?? 0), 0, ',', '.') ?>
            </div>
            <div class="text-[11px] font-semibold mt-1.5 <?= ($comparison['net_change_pct'] ?? 0) >= 0 ? 'text-emerald-700' : 'text-rose-700' ?>">
                <?= ($comparison['net_change_pct'] ?? 0) >= 0 ? '+' : '' ?><?= $comparison['net_change_pct'] ?? 0 ?>% dari periode lalu
            </div>
        </div>

        <div class="app-surface p-4">
            <div class="text-xs font-semibold text-slate-600">Pemasukan</div>
            <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums mt-1">
                Rp <?= number_format((float)($financial['total_income'] ?? 0), 0, ',', '.') ?>
            </div>
            <div class="text-[11px] text-slate-600 mt-1.5"><?= (int)($financial['verified_payments_count'] ?? 0) ?> pembayaran terverifikasi</div>
        </div>

        <div class="app-surface p-4">
            <div class="text-xs font-semibold text-slate-600">Pengeluaran</div>
            <div class="text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums mt-1">
                Rp <?= number_format((float)($financial['total_expense'] ?? 0), 0, ',', '.') ?>
            </div>
            <div class="text-[11px] text-slate-600 mt-1.5"><?= (int)($financial['expenses_count'] ?? 0) ?> transaksi beban</div>
        </div>

        <div class="app-surface p-4">
            <div class="text-xs font-semibold text-slate-600">Piutang Berjalan</div>
            <div class="text-xl sm:text-2xl font-extrabold text-amber-700 tabular-nums mt-1">
                Rp <?= number_format((float)($financial['total_receivables'] ?? 0), 0, ',', '.') ?>
            </div>
            <div class="text-[11px] text-slate-600 mt-1.5 tabular-nums"><?= (int)($financial['invoices_count'] ?? 0) ?> invoice periode ini</div>
        </div>
    </div>

    <!-- Occupancy + Operational Alerts -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-5 items-start">
        <section class="app-surface p-4 sm:p-5 flex flex-col justify-between gap-4">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900">Okupansi Kamar</h2>
                    <span class="text-xs font-extrabold text-brand-primary tabular-nums"><?= $operations['occupancy_rate'] ?? 0 ?>%</span>
                </div>
                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-2.5 bg-brand-primary rounded-full" style="width: <?= min(100, max(0, $operations['occupancy_rate'] ?? 0)) ?>%"></div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center">
                    <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-xl">
                        <div class="text-lg font-extrabold text-emerald-800 tabular-nums"><?= (int)($operations['occupied_rooms'] ?? 0) ?></div>
                        <div class="text-[11px] font-semibold text-emerald-700">Terisi</div>
                    </div>
                    <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl">
                        <div class="text-lg font-extrabold text-slate-900 tabular-nums"><?= (int)($operations['vacant_rooms'] ?? 0) ?></div>
                        <div class="text-[11px] font-semibold text-slate-600">Kosong</div>
                    </div>
                    <div class="p-2.5 bg-amber-50 border border-amber-200 rounded-xl">
                        <div class="text-lg font-extrabold text-amber-800 tabular-nums"><?= (int)($operations['maintenance_rooms'] ?? 0) ?></div>
                        <div class="text-[11px] font-semibold text-amber-700">Perbaikan</div>
                    </div>
                </div>
            </div>
            <div class="text-xs text-slate-600 border-t border-slate-100 pt-3 flex justify-between">
                <span>Total: <strong><?= (int)($operations['total_rooms'] ?? 0) ?> kamar</strong></span>
                <span>Kontrak aktif: <strong><?= (int)($operations['active_contracts_count'] ?? 0) ?></strong></span>
            </div>
        </section>

        <section class="app-surface p-4 sm:p-5 xl:col-span-2 space-y-3">
            <h2 class="text-sm font-bold text-slate-900">Perlu Tindakan</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                <?php
                $alertItems = [
                    ['href' => url('admin/payments'), 'label' => 'Verifikasi Bayar', 'val' => (int)($alerts['pending_payments_count'] ?? 0), 'warn' => true],
                    ['href' => url('admin/invoices'), 'label' => 'Tagihan Overdue', 'val' => (int)($alerts['overdue_invoices_count'] ?? 0), 'warn' => true],
                    ['href' => url('admin/maintenance'), 'label' => 'Kerusakan Urgent', 'val' => (int)($alerts['urgent_maintenance_count'] ?? 0), 'warn' => true],
                    ['href' => url('admin/invoices'), 'label' => 'Due 7 Hari', 'val' => (int)($alerts['upcoming_due_invoices_count'] ?? 0), 'warn' => false],
                    ['href' => url('admin/contracts'), 'label' => 'Kontrak Habis', 'val' => (int)($operations['expiring_contracts_count'] ?? 0), 'warn' => false],
                    ['href' => url('admin/notifications'), 'label' => 'WA Gagal', 'val' => (int)($alerts['failed_whatsapp_count'] ?? 0), 'warn' => true],
                ];
                foreach ($alertItems as $item):
                    $isHot = $item['warn'] && $item['val'] > 0;
                ?>
                    <a href="<?= e($item['href']) ?>" class="min-h-[68px] p-3 rounded-xl border <?= $isHot ? 'border-rose-300 bg-rose-50/60' : 'border-slate-200 bg-slate-50/60' ?> hover:border-slate-400 transition-colors flex flex-col justify-between">
                        <span class="text-xs font-medium text-slate-700"><?= e($item['label']) ?></span>
                        <span class="text-xl font-extrabold tabular-nums <?= $isHot ? 'text-rose-700' : 'text-slate-900' ?>"><?= $item['val'] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <!-- Monthly Trend + Expense Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5 items-start">
        <section class="app-surface p-4 sm:p-5 space-y-4">
            <h2 class="text-sm font-bold text-slate-900">Arus Kas 6 Bulan Terakhir</h2>
            <?php if (empty($monthly_trend)): ?>
                <div class="py-8 text-center text-xs text-slate-600">Belum ada riwayat transaksi.</div>
            <?php else: ?>
                <?php $maxVal = max(1, ...array_map(fn($m) => max($m['income'], $m['expense']), $monthly_trend)); ?>
                <div class="space-y-3.5">
                    <?php foreach ($monthly_trend as $mt): ?>
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center justify-between gap-1 text-xs">
                                <span class="font-bold text-slate-900"><?= e($mt['label']) ?></span>
                                <span class="tabular-nums font-bold <?= $mt['net'] >= 0 ? 'text-brand-primary' : 'text-rose-700' ?>">
                                    Net: Rp <?= number_format($mt['net'], 0, ',', '.') ?>
                                </span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden flex gap-0.5">
                                <div class="bg-emerald-600 h-2 rounded-full" style="width: <?= round(($mt['income'] / $maxVal) * 100) ?>%" title="Masuk"></div>
                                <div class="bg-rose-500 h-2 rounded-full" style="width: <?= round(($mt['expense'] / $maxVal) * 100) ?>%" title="Keluar"></div>
                            </div>
                            <div class="flex justify-between text-[11px] text-slate-600 tabular-nums">
                                <span>Masuk: Rp <?= number_format($mt['income'], 0, ',', '.') ?></span>
                                <span>Keluar: Rp <?= number_format($mt['expense'], 0, ',', '.') ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="app-surface p-4 sm:p-5 space-y-4">
            <h2 class="text-sm font-bold text-slate-900">Pengeluaran per Kategori</h2>
            <?php if (empty($financial['expenses_by_category'])): ?>
                <div class="py-8 text-center text-xs text-slate-600">Tidak ada pengeluaran pada periode ini.</div>
            <?php else: ?>
                <?php $totalExp = max(1.0, (float)($financial['total_expense'] ?? 1.0)); ?>
                <div class="space-y-3">
                    <?php foreach ($financial['expenses_by_category'] as $cat): ?>
                        <?php $pct = round(((float)$cat['total'] / $totalExp) * 100, 1); ?>
                        <div class="space-y-1">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-semibold text-slate-800 truncate"><?= e($cat['name']) ?> (<?= (int)$cat['count'] ?>x)</span>
                                <span class="font-bold text-slate-900 tabular-nums shrink-0">Rp <?= number_format((float)$cat['total'], 0, ',', '.') ?> &middot; <?= $pct ?>%</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                <div class="bg-rose-600 h-2 rounded-full" style="width: <?= min(100, $pct) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- Revenue Per Room + Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5 items-start">
        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200">
                <h2 class="text-sm font-bold text-slate-900">Pendapatan per Kamar</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                        <tr>
                            <th class="py-2.5 px-4">Kamar</th>
                            <th class="py-2.5 px-4">Tipe</th>
                            <th class="py-2.5 px-4 text-right">Total Masuk</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($revenue_per_room)): ?>
                            <tr><td colspan="3" class="py-6 text-center text-slate-600">Belum ada pendapatan terverifikasi.</td></tr>
                        <?php else: ?>
                            <?php foreach ($revenue_per_room as $rpr): ?>
                                <tr>
                                    <td class="py-2.5 px-4 font-bold text-slate-900 whitespace-nowrap">Kamar <?= e($rpr['room_number']) ?></td>
                                    <td class="py-2.5 px-4 text-slate-600"><?= e($rpr['room_name'] ?? 'Standard') ?></td>
                                    <td class="py-2.5 px-4 text-right font-bold tabular-nums whitespace-nowrap <?= (float)$rpr['total_revenue'] > 0 ? 'text-emerald-700' : 'text-slate-500' ?>">
                                        Rp <?= number_format((float)$rpr['total_revenue'], 0, ',', '.') ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Aktivitas Terakhir</h2>
                <a href="<?= url('admin/settings') ?>" class="text-xs font-bold text-brand-primary hover:underline">Pengaturan</a>
            </div>
            <?php if (empty($recent_logs)): ?>
                <div class="p-6 text-center text-xs text-slate-600">Belum ada aktivitas baru.</div>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach (array_slice($recent_logs, 0, 6) as $log): ?>
                        <li class="px-4 py-3 flex items-start justify-between gap-3 text-xs">
                            <div class="min-w-0">
                                <span class="font-bold text-slate-900"><?= e($log['user_name'] ?? 'Sistem') ?></span>
                                <span class="text-slate-600"> <?= e($log['description'] ?? $log['action'] ?? '-') ?></span>
                            </div>
                            <span class="shrink-0 text-[11px] text-slate-500 tabular-nums"><?= e(substr((string)($log['created_at'] ?? ''), 0, 16)) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>
</div>
