<?php
$badgeClass = fn($s) => match ($s) {
    'sent' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'failed' => 'bg-rose-50 text-rose-800 border-rose-200',
    'retrying' => 'bg-amber-50 text-amber-800 border-amber-200',
    default => 'bg-slate-100 text-slate-700 border-slate-200',
};
$tabs = [
    '' => 'Semua',
    'sent' => 'Terkirim',
    'pending' => 'Pending',
    'retrying' => 'Retrying',
    'failed' => 'Gagal',
];
?>
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Notifikasi WhatsApp</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Riwayat pengiriman pesan Fonnte dan retry pesan gagal.</p>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-2">
            <a href="<?= url('admin/notifications/templates') ?>" class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="file-text" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Template</span>
            </a>
            <a href="<?= url('admin/notifications/settings') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="settings" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Jadwal</span>
            </a>
        </div>
    </div>

    <div class="app-surface p-3.5 sm:p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
            <?php foreach ($tabs as $val => $label):
                $active = ($currentStatus ?? '') === $val;
                $href = $val === '' ? url('admin/notifications') : url("admin/notifications?status={$val}");
            ?>
                <a href="<?= $href ?>" class="shrink-0 min-h-[40px] px-3.5 rounded-xl text-xs font-bold inline-flex items-center <?= $active ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
                    <?= e($label) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <form method="GET" action="<?= url('admin/notifications') ?>" class="flex items-center gap-2">
            <?php if (!empty($currentStatus)): ?><input type="hidden" name="status" value="<?= e($currentStatus) ?>"><?php endif; ?>
            <label for="wa_phone" class="sr-only">Cari nomor WhatsApp</label>
            <input id="wa_phone" type="text" name="phone" value="<?= e($currentPhone ?? '') ?>" placeholder="Cari nomor WA"
                   class="flex-1 min-h-[44px] px-3 text-sm bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-brand-primary focus:outline-none">
            <button type="submit" class="min-h-[44px] px-4 bg-slate-900 text-white text-xs font-bold rounded-xl">Cari</button>
        </form>
    </div>

    <?php if (empty($logs)): ?>
        <div class="app-surface p-8 text-center text-xs text-slate-600">Belum ada riwayat pengiriman notifikasi WhatsApp.</div>
    <?php else: ?>
        <!-- Mobile Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($logs as $log): ?>
                <div class="app-surface p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-slate-900 tabular-nums"><?= e($log->phone) ?></div>
                            <div class="text-[11px] text-slate-600 tabular-nums"><?= date('d M Y, H:i', strtotime($log->created_at)) ?></div>
                        </div>
                        <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-[11px] font-bold border <?= $badgeClass($log->status) ?>"><?= ucfirst($log->status) ?></span>
                    </div>
                    <p class="text-xs text-slate-700 leading-relaxed"><?= e(mb_strimwidth($log->message, 0, 120, '...')) ?></p>
                    <?php if ($log->status !== 'sent'): ?>
                        <form method="POST" action="<?= url('admin/notifications/retry/' . $log->id) ?>" onsubmit="return confirm('Kirim ulang ke <?= e($log->phone) ?>?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full min-h-[44px] rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
                                <i data-lucide="refresh-cw" class="w-4 h-4" aria-hidden="true"></i> Kirim Ulang
                            </button>
                        </form>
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
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4">Penerima</th>
                            <th class="py-3 px-4">Pesan</th>
                            <th class="py-3 px-4 text-center">Retry</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($logs as $log): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 tabular-nums whitespace-nowrap text-slate-700"><?= date('d M Y H:i', strtotime($log->created_at)) ?></td>
                                <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums whitespace-nowrap"><?= e($log->phone) ?></td>
                                <td class="py-3.5 px-4 max-w-md truncate text-slate-700" title="<?= e($log->message) ?>"><?= e(mb_strimwidth($log->message, 0, 85, '...')) ?></td>
                                <td class="py-3.5 px-4 text-center tabular-nums font-semibold text-slate-700"><?= (int)$log->retry_count ?></td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-bold border <?= $badgeClass($log->status) ?>"><?= ucfirst($log->status) ?></span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <?php if ($log->status !== 'sent'): ?>
                                        <form method="POST" action="<?= url('admin/notifications/retry/' . $log->id) ?>" class="inline" onsubmit="return confirm('Kirim ulang ke <?= e($log->phone) ?>?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="min-h-[36px] px-3 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold">Retry</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-emerald-700 font-bold">Terkirim</span>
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
