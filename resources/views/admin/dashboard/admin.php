<div class="space-y-5 sm:space-y-6">
    <!-- Header & Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Ringkasan Harian</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Fokus utama: verifikasi pembayaran, booking pending, dan laporan kerusakan.</p>
        </div>
        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2">
            <a href="<?= url('admin/payments/cash') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Bayar Tunai</span>
            </a>
            <a href="<?= url('admin/expenses/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="receipt" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Pengeluaran</span>
            </a>
        </div>
    </div>

    <!-- 2x2 Mobile KPI Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
        <a href="<?= url('admin/rooms') ?>" class="app-surface p-3.5 sm:p-4 hover:border-slate-400 transition-colors">
            <div class="text-xs font-semibold text-slate-600">Kamar Terisi</div>
            <div class="text-2xl font-extrabold text-slate-900 tabular-nums mt-1">
                <?= (int)($operations['occupied_rooms'] ?? 0) ?><span class="text-sm font-medium text-slate-500">/<?= (int)($operations['total_rooms'] ?? 0) ?></span>
            </div>
            <div class="mt-2 h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                <div class="h-1.5 bg-brand-primary rounded-full" style="width: <?= min(100, max(0, (float)($operations['occupancy_rate'] ?? 0))) ?>%"></div>
            </div>
            <div class="text-[11px] font-semibold text-slate-600 tabular-nums mt-1"><?= $operations['occupancy_rate'] ?? 0 ?>% okupansi</div>
        </a>

        <a href="<?= url('admin/rooms') ?>" class="app-surface p-3.5 sm:p-4 hover:border-slate-400 transition-colors">
            <div class="text-xs font-semibold text-slate-600">Kamar Kosong</div>
            <div class="text-2xl font-extrabold text-emerald-700 tabular-nums mt-1">
                <?= (int)($operations['vacant_rooms'] ?? 0) ?>
            </div>
            <div class="text-[11px] text-slate-600 mt-2">Siap disewakan</div>
        </a>

        <a href="<?= url('admin/bookings') ?>" class="app-surface p-3.5 sm:p-4 hover:border-slate-400 transition-colors">
            <div class="text-xs font-semibold text-slate-600">Booking Pending</div>
            <div class="text-2xl font-extrabold tabular-nums mt-1 <?= ($operations['pending_bookings_count'] ?? 0) > 0 ? 'text-amber-700' : 'text-slate-900' ?>">
                <?= (int)($operations['pending_bookings_count'] ?? 0) ?>
            </div>
            <div class="text-[11px] font-medium <?= ($operations['pending_bookings_count'] ?? 0) > 0 ? 'text-amber-700' : 'text-slate-600' ?> mt-2">
                <?= ($operations['pending_bookings_count'] ?? 0) > 0 ? 'Perlu konfirmasi' : 'Tidak ada antrean' ?>
            </div>
        </a>

        <a href="<?= url('admin/payments') ?>" class="app-surface p-3.5 sm:p-4 hover:border-slate-400 transition-colors">
            <div class="text-xs font-semibold text-slate-600">Cek Pembayaran</div>
            <div class="text-2xl font-extrabold tabular-nums mt-1 <?= ($alerts['pending_payments_count'] ?? 0) > 0 ? 'text-rose-700' : 'text-slate-900' ?>">
                <?= (int)($alerts['pending_payments_count'] ?? 0) ?>
            </div>
            <div class="text-[11px] font-medium <?= ($alerts['pending_payments_count'] ?? 0) > 0 ? 'text-rose-700' : 'text-emerald-700' ?> mt-2">
                <?= ($alerts['pending_payments_count'] ?? 0) > 0 ? 'Bukti menunggu cek' : 'Semua terverifikasi' ?>
            </div>
        </a>
    </div>

    <!-- Action Queues -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">Verifikasi Pembayaran (<?= count($pending_payments ?? []) ?>)</h2>
                <a href="<?= url('admin/payments') ?>" class="min-h-[36px] inline-flex items-center text-xs font-bold text-brand-primary hover:underline">Lihat semua</a>
            </div>
            <?php if (empty($pending_payments)): ?>
                <div class="p-6 text-center text-xs text-slate-600">Tidak ada bukti transfer yang menunggu verifikasi.</div>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($pending_payments as $pp): ?>
                        <li class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 truncate"><?= e($pp['tenant_name'] ?? 'Penyewa') ?></div>
                                <div class="text-xs text-slate-600 tabular-nums mt-0.5">
                                    <span class="font-bold text-emerald-700">Rp <?= number_format((float)$pp['amount'], 0, ',', '.') ?></span>
                                    &middot; <?= strtoupper(e($pp['payment_method'])) ?>
                                    &middot; <?= e($pp['payment_date']) ?>
                                </div>
                            </div>
                            <a href="<?= url('admin/payments/' . $pp['id']) ?>" class="shrink-0 min-h-[40px] px-3.5 rounded-lg bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center">
                                Cek
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">Kerusakan Mendesak (<?= count($urgent_maintenance ?? []) ?>)</h2>
                <a href="<?= url('admin/maintenance') ?>" class="min-h-[36px] inline-flex items-center text-xs font-bold text-brand-primary hover:underline">Lihat semua</a>
            </div>
            <?php if (empty($urgent_maintenance)): ?>
                <div class="p-6 text-center text-xs text-slate-600">Tidak ada laporan kerusakan mendesak.</div>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($urgent_maintenance as $um): ?>
                        <li class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 truncate"><?= e($um['title']) ?></div>
                                <div class="text-xs text-slate-600 mt-0.5">
                                    <span class="font-semibold <?= $um['priority'] === 'urgent' ? 'text-rose-700' : 'text-amber-700' ?>"><?= strtoupper(e($um['priority'])) ?></span>
                                    &middot; <?= $um['room_number'] ? 'Kamar ' . e($um['room_number']) : 'Umum' ?>
                                    &middot; <?= e($um['tenant_name'] ?? '-') ?>
                                </div>
                            </div>
                            <a href="<?= url('admin/maintenance/' . $um['id']) ?>" class="shrink-0 min-h-[40px] px-3.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center">
                                Proses
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>

    <!-- Expiring Contracts & Recent Logs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">Kontrak Berakhir (30 Hari)</h2>
                <a href="<?= url('admin/contracts') ?>" class="min-h-[36px] inline-flex items-center text-xs font-bold text-brand-primary hover:underline">Kontrak</a>
            </div>
            <?php if (empty($expiring_contracts)): ?>
                <div class="p-6 text-center text-xs text-slate-600">Tidak ada kontrak yang berakhir dalam 30 hari.</div>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($expiring_contracts as $ec): ?>
                        <?php $daysLeft = max(0, (int)ceil((strtotime($ec['end_date']) - time()) / 86400)); ?>
                        <li class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 truncate"><?= e($ec['tenant_name']) ?></div>
                                <div class="text-xs text-slate-600">Kamar <?= e($ec['room_number']) ?> &middot; <?= e($ec['end_date']) ?></div>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold tabular-nums <?= $daysLeft <= 7 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-800 border border-amber-200' ?>">
                                <?= $daysLeft ?> hari
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-slate-900">Aktivitas Terakhir</h2>
                <a href="<?= url('admin/reports/export/operational') ?>" class="min-h-[36px] inline-flex items-center text-xs font-bold text-slate-700 hover:underline">Export CSV</a>
            </div>
            <?php if (empty($recent_logs)): ?>
                <div class="p-6 text-center text-xs text-slate-600">Belum ada aktivitas tercatat.</div>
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
