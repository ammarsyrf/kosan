<?php
$badgeClass = fn($s) => match ($s) {
    'pending' => 'bg-amber-50 text-amber-800 border-amber-200',
    'confirmed' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'converted' => 'bg-blue-50 text-blue-800 border-blue-200',
    'cancelled' => 'bg-slate-100 text-slate-700 border-slate-200',
    'expired' => 'bg-rose-50 text-rose-800 border-rose-200',
    default => 'bg-slate-100 text-slate-700 border-slate-200',
};
?>
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Booking Kamar</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums"><?= count($bookings) ?> booking tercatat.</p>
        </div>
        <a href="<?= url('admin/bookings/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
            <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Tambah Booking</span>
        </a>
    </div>

    <?php if (empty($bookings)): ?>
        <div class="app-surface p-8 text-center space-y-2">
            <h2 class="text-sm font-bold text-slate-900">Belum ada booking</h2>
            <p class="text-xs text-slate-600">Buat booking baru sebelum diterbitkan menjadi kontrak sewa.</p>
        </div>
    <?php else: ?>
        <!-- Mobile Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($bookings as $b): ?>
                <div class="app-surface p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-600 tabular-nums">#<?= (int)$b->id ?> &middot; Kamar <?= e($b->room_number) ?></div>
                            <h2 class="text-sm font-bold text-slate-900 truncate"><?= e($b->tenant_name) ?></h2>
                            <div class="text-xs text-slate-600 tabular-nums"><?= e($b->start_date) ?> s/d <?= e($b->end_date) ?></div>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-[11px] font-bold border <?= $badgeClass($b->status) ?>"><?= ucfirst(e($b->status)) ?></span>
                    </div>
                    <?php if ($b->isPending() && !$b->isExpired()): ?>
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                            <form action="<?= url('admin/bookings/' . $b->id . '/confirm') ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full min-h-[44px] rounded-xl bg-emerald-700 text-white text-xs font-bold">Konfirmasi</button>
                            </form>
                            <form action="<?= url('admin/bookings/' . $b->id . '/cancel') ?>" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 text-xs font-bold">Batal</button>
                            </form>
                        </div>
                    <?php elseif ($b->isConfirmed()): ?>
                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                            <form action="<?= url('admin/bookings/' . $b->id . '/convert') ?>" method="POST">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full min-h-[44px] rounded-xl bg-brand-primary text-white text-xs font-bold">Jadikan Kontrak</button>
                            </form>
                            <form action="<?= url('admin/bookings/' . $b->id . '/cancel') ?>" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 text-xs font-bold">Batal</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Desktop Table -->
        <div class="hidden xl:block app-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600">
                        <tr>
                            <th class="py-3 px-4">ID</th>
                            <th class="py-3 px-4">Kamar</th>
                            <th class="py-3 px-4">Penyewa</th>
                            <th class="py-3 px-4">Periode</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Batas Waktu</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($bookings as $b): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums">#<?= (int)$b->id ?></td>
                                <td class="py-3.5 px-4 font-bold text-slate-900"><?= e($b->room_number) ?></td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-900"><?= e($b->tenant_name) ?></div>
                                    <div class="text-slate-600 tabular-nums"><?= e($b->tenant_phone) ?></div>
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 tabular-nums whitespace-nowrap"><?= e($b->start_date) ?> s/d <?= e($b->end_date) ?></td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border <?= $badgeClass($b->status) ?>"><?= ucfirst(e($b->status)) ?></span>
                                </td>
                                <td class="py-3.5 px-4 tabular-nums whitespace-nowrap">
                                    <?php if ($b->isConfirmed()): ?>
                                        <span class="text-emerald-700 font-semibold">Aktif</span>
                                    <?php elseif ($b->expires_at): ?>
                                        <span class="<?= $b->isExpired() && $b->isPending() ? 'text-rose-700 font-bold' : 'text-slate-600' ?>"><?= e(date('d M Y H:i', strtotime($b->expires_at))) ?></span>
                                    <?php else: ?>
                                        <span class="text-slate-500">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <?php if ($b->isPending() && !$b->isExpired()): ?>
                                        <form action="<?= url('admin/bookings/' . $b->id . '/confirm') ?>" method="POST" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="min-h-[36px] px-3 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold">Konfirmasi</button>
                                        </form>
                                        <form action="<?= url('admin/bookings/' . $b->id . '/cancel') ?>" method="POST" class="inline ml-1" onsubmit="return confirm('Batalkan booking ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="min-h-[36px] px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold">Batal</button>
                                        </form>
                                    <?php elseif ($b->isConfirmed()): ?>
                                        <form action="<?= url('admin/bookings/' . $b->id . '/convert') ?>" method="POST" class="inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="min-h-[36px] px-3 rounded-lg bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold">Jadikan Kontrak</button>
                                        </form>
                                        <form action="<?= url('admin/bookings/' . $b->id . '/cancel') ?>" method="POST" class="inline ml-1" onsubmit="return confirm('Batalkan booking ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="min-h-[36px] px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold">Batal</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-slate-500">Selesai</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
