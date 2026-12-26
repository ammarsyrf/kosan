<div class="space-y-5">
    <!-- Header & Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Halo, <?= e($tenant->name ?? 'Penyewa') ?></h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Pantau tagihan, kirim bukti bayar, dan lapor kendala kamar.</p>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-2">
            <a href="<?= url('tenant/payment') ?>" class="min-h-[44px] px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="upload" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Kirim Bukti Bayar</span>
            </a>
            <a href="<?= url('tenant/maintenance/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="wrench" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Lapor Kerusakan</span>
            </a>
        </div>
    </div>

    <!-- Announcements -->
    <?php if (!empty($announcements)): ?>
        <div class="space-y-2.5">
            <?php foreach ($announcements as $ann): ?>
                <div class="p-4 rounded-2xl bg-slate-900 text-white border border-slate-800 flex items-start gap-3">
                    <span class="w-9 h-9 rounded-lg bg-white/10 text-orange-400 flex items-center justify-center shrink-0">
                        <i data-lucide="megaphone" class="w-4 h-4" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-300">
                            <span class="font-bold text-orange-400 uppercase">Pengumuman</span>
                            <span><?= date('d M Y, H:i', strtotime($ann['created_at'])) ?></span>
                        </div>
                        <h2 class="text-sm font-bold text-white"><?= e($ann['title']) ?></h2>
                        <p class="text-xs text-slate-300 leading-relaxed whitespace-pre-line"><?= e($ann['content']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Financial Summary (Mobile-First) -->
    <?php if (isset($remainingBalance)): ?>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="app-surface p-4">
                <div class="text-xs font-semibold text-slate-600">Sisa Tagihan Belum Lunas</div>
                <div class="text-2xl font-extrabold tabular-nums mt-1 <?= $remainingBalance > 0 ? 'text-rose-700' : 'text-emerald-700' ?>">
                    Rp <?= number_format((float)$remainingBalance, 0, ',', '.') ?>
                </div>
                <div class="text-[11px] text-slate-600 mt-1"><?= $remainingBalance > 0 ? 'Segera selesaikan sebelum jatuh tempo' : 'Semua tagihan lunas' ?></div>
            </div>
            <div class="app-surface p-4">
                <div class="text-xs font-semibold text-slate-600">Total Sudah Dibayar</div>
                <div class="text-xl font-extrabold text-slate-900 tabular-nums mt-1">Rp <?= number_format((float)($totalPaid ?? 0), 0, ',', '.') ?></div>
                <div class="text-[11px] text-slate-600 mt-1">Pembayaran terverifikasi</div>
            </div>
            <div class="app-surface p-4">
                <div class="text-xs font-semibold text-slate-600">Total Ditagihkan</div>
                <div class="text-xl font-extrabold text-slate-900 tabular-nums mt-1">Rp <?= number_format((float)($totalBilled ?? 0), 0, ',', '.') ?></div>
                <div class="text-[11px] text-slate-600 mt-1">Akumulasi seluruh tagihan</div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Active Contract -->
    <?php if (!$activeContract): ?>
        <div class="app-surface p-6 text-center space-y-2">
            <h2 class="text-base font-bold text-slate-900">Belum Ada Kontrak Aktif</h2>
            <p class="text-xs text-slate-600">Hubungi pengelola jika Anda sudah memesan kamar.</p>
        </div>
    <?php else: ?>
        <section class="app-surface overflow-hidden">
            <div class="p-4 sm:p-5 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-bold bg-emerald-600 text-white">Kontrak Aktif</span>
                    <h2 class="text-xl font-extrabold mt-1.5">Kamar <?= e($activeContract->room_number) ?></h2>
                    <p class="text-xs text-slate-300 tabular-nums mt-0.5">No. <?= e($activeContract->contract_number) ?></p>
                </div>
                <div class="sm:text-right">
                    <div class="text-xs text-slate-300">Tarif bulanan</div>
                    <div class="text-2xl font-extrabold tabular-nums"><?= $activeContract->formattedPrice() ?></div>
                </div>
            </div>

            <?php $isRollingMode = setting('contract_billing_mode', 'rolling') === 'rolling'; ?>
            <div class="p-4 sm:p-5 grid grid-cols-2 gap-4 border-b border-slate-200 text-xs sm:text-sm">
                <div>
                    <div class="text-xs font-semibold text-slate-600"><?= $isRollingMode ? 'Mode Sewa' : 'Periode Sewa' ?></div>
                    <?php if ($isRollingMode): ?>
                        <div class="font-bold text-slate-900 mt-0.5">Auto-Perpanjang Bulanan</div>
                        <div class="text-[11px] text-slate-600 mt-0.5 tabular-nums">Mulai <?= e($activeContract->start_date) ?> &middot; Cukup ajukan Checkout saat pindah</div>
                    <?php else: ?>
                        <div class="font-bold text-slate-900 mt-0.5 tabular-nums"><?= e($activeContract->start_date) ?> s/d <?= e($activeContract->end_date) ?></div>
                        <div class="text-[11px] text-slate-600 mt-0.5">Sisa <?= max(0, (int)ceil((strtotime($activeContract->end_date) - time()) / 86400)) ?> hari</div>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="text-xs font-semibold text-slate-600">Jatuh Tempo Rutin</div>
                    <div class="font-bold text-brand-primary mt-0.5">Tanggal <?= (int)$activeContract->billing_anchor_day ?></div>
                    <div class="text-[11px] text-slate-600 mt-0.5">Setiap bulan</div>
                </div>
            </div>

            <div class="p-4 bg-slate-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <span class="text-xs text-slate-600"><?= $isRollingMode ? 'Kunci paket sewa atau ajukan pindah:' : 'Ubah masa tinggal kamar Anda:' ?></span>
                <div class="grid grid-cols-2 sm:flex gap-2">
                    <?php if (!$pendingExtension): ?>
                        <a href="<?= url('tenant/extension') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center whitespace-nowrap">
                            <?= $isRollingMode ? 'Kunci Paket' : 'Perpanjang' ?>
                        </a>
                    <?php else: ?>
                        <span class="min-h-[44px] px-3 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold inline-flex items-center justify-center">Menunggu Review</span>
                    <?php endif; ?>

                    <?php if (!$pendingCheckout): ?>
                        <a href="<?= url('tenant/early-checkout') ?>" class="min-h-[44px] px-4 rounded-xl bg-white hover:bg-rose-50 text-rose-700 border border-rose-300 text-xs font-bold inline-flex items-center justify-center">
                            Checkout
                        </a>
                    <?php else: ?>
                        <span class="min-h-[44px] px-3 rounded-xl bg-rose-50 text-rose-800 border border-rose-200 text-xs font-bold inline-flex items-center justify-center">Menunggu Checkout</span>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Invoices & Maintenance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Tagihan Sewa</h2>
                <a href="<?= url('tenant/payment') ?>" class="text-xs font-bold text-brand-primary hover:underline">Bayar</a>
            </div>
            <?php if (empty($invoices)): ?>
                <div class="p-6 text-center text-xs text-slate-600">Belum ada tagihan diterbitkan.</div>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach ($invoices as $inv): ?>
                        <li class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-900 tabular-nums"><?= e($inv->invoice_number) ?></div>
                                <div class="text-[11px] <?= $inv->isOverdue() ? 'text-rose-700 font-bold' : 'text-slate-600' ?> mt-0.5 tabular-nums">
                                    Tempo: <?= e($inv->due_date) ?>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-xs font-extrabold tabular-nums <?= $inv->balance > 0 ? 'text-rose-700' : 'text-emerald-700' ?>"><?= $inv->formattedBalance() ?></div>
                                <span class="text-[10px] font-bold uppercase text-slate-600"><?= str_replace('_', ' ', e($inv->status)) ?></span>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section class="app-surface overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Laporan Kerusakan</h2>
                <a href="<?= url('tenant/maintenance') ?>" class="text-xs font-bold text-brand-primary hover:underline">Semua</a>
            </div>
            <?php if (empty($maintenanceRequests)): ?>
                <div class="p-6 text-center text-xs text-slate-600">Tidak ada laporan kerusakan aktif.</div>
            <?php else: ?>
                <ul class="divide-y divide-slate-100">
                    <?php foreach (array_slice($maintenanceRequests, 0, 5) as $req): ?>
                        <li class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-900 truncate"><?= e($req->title) ?></div>
                                <div class="text-[11px] text-slate-600 tabular-nums">#<?= (int)$req->id ?> &middot; <?= e(substr($req->created_at, 0, 10)) ?></div>
                            </div>
                            <span class="shrink-0 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase bg-slate-100 text-slate-700 border border-slate-200"><?= e($req->status) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </div>

    <!-- Payment History -->
    <section class="app-surface overflow-hidden">
        <div class="px-4 py-3 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Pembayaran</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold">
                    <tr>
                        <th class="py-2.5 px-4">Transaksi</th>
                        <th class="py-2.5 px-4">Tanggal</th>
                        <th class="py-2.5 px-4">Metode</th>
                        <th class="py-2.5 px-4 text-right">Nominal</th>
                        <th class="py-2.5 px-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (empty($payments)): ?>
                        <tr><td colspan="5" class="py-6 text-center text-slate-600">Belum ada riwayat pembayaran.</td></tr>
                    <?php else: ?>
                        <?php foreach ($payments as $p): ?>
                            <tr>
                                <td class="py-2.5 px-4 font-bold text-slate-900 tabular-nums whitespace-nowrap"><?= e($p->payment_number) ?></td>
                                <td class="py-2.5 px-4 text-slate-600 tabular-nums whitespace-nowrap"><?= e($p->payment_date) ?></td>
                                <td class="py-2.5 px-4 uppercase font-semibold text-slate-700"><?= e($p->payment_method) ?></td>
                                <td class="py-2.5 px-4 text-right font-bold text-slate-900 tabular-nums whitespace-nowrap"><?= $p->formattedAmount() ?></td>
                                <td class="py-2.5 px-4 text-right uppercase font-bold text-[11px] text-slate-700"><?= e($p->status) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
