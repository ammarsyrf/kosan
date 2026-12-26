<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Laporan Perbaikan</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums"><?= count($requests ?? []) ?> laporan kerusakan kamar.</p>
        </div>
        <a href="<?= url('tenant/maintenance/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 whitespace-nowrap transition-colors">
            <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Buat Laporan</span>
        </a>
    </div>

    <?php if (empty($requests)): ?>
        <div class="app-surface p-6 sm:p-8 text-center space-y-3">
            <div class="w-11 h-11 rounded-xl bg-slate-100 text-brand-primary flex items-center justify-center mx-auto">
                <i data-lucide="wrench" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <h2 class="text-sm font-bold text-slate-900">Belum Ada Laporan Kerusakan</h2>
            <p class="text-xs text-slate-600 max-w-sm mx-auto">Jika ada kendala AC, air, lampu, atau fasilitas kamar lainnya, kirim laporan di sini agar segera ditangani.</p>
            <a href="<?= url('tenant/maintenance/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="plus" class="w-4 h-4" aria-hidden="true"></i>
                <span>Laporkan Sekarang</span>
            </a>
        </div>
    <?php else: ?>
        <?php
        $badgeFor = fn($status) => match($status) {
            'resolved' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'in_progress' => 'bg-blue-50 text-blue-800 border-blue-200',
            'reviewed' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            'waiting' => 'bg-amber-50 text-amber-800 border-amber-200',
            'rejected' => 'bg-rose-50 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
        ?>
        <!-- Mobile & Half-Screen Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($requests as $r): ?>
                <article class="app-surface p-4 space-y-3 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="text-[11px] font-bold text-slate-600 tabular-nums">#<?= (int)$r->id ?> &middot; Kamar <?= e($r->room_number) ?></div>
                            <span class="shrink-0 px-2 py-0.5 rounded-lg text-[11px] font-bold border capitalize <?= $badgeFor($r->status) ?>">
                                <?= str_replace('_', ' ', e($r->status)) ?>
                            </span>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-brand-primary"><?= e($r->category_name) ?></div>
                            <h2 class="text-sm font-bold text-slate-900 leading-snug mt-0.5"><?= e($r->title) ?></h2>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-[11px] text-slate-600 tabular-nums"><?= date('d M Y', strtotime($r->created_at)) ?></span>
                        <a href="<?= url('tenant/maintenance/' . $r->id) ?>" class="min-h-[40px] px-3 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center gap-1 whitespace-nowrap">
                            <span>Detail</span>
                            <i data-lucide="chevron-right" class="w-4 h-4" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <!-- Desktop Table -->
        <div class="hidden xl:block app-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold whitespace-nowrap">
                        <tr>
                            <th class="py-3 px-4">No.</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Kamar</th>
                            <th class="py-3 px-4">Kategori & Judul</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($requests as $r): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 font-bold text-slate-900 tabular-nums whitespace-nowrap">#<?= (int)$r->id ?></td>
                                <td class="py-3.5 px-4 text-slate-700 tabular-nums whitespace-nowrap"><?= date('d M Y', strtotime($r->created_at)) ?></td>
                                <td class="py-3.5 px-4 font-semibold text-slate-900 whitespace-nowrap">Kamar <?= e($r->room_number) ?></td>
                                <td class="py-3.5 px-4">
                                    <div class="text-[11px] font-semibold text-brand-primary"><?= e($r->category_name) ?></div>
                                    <div class="font-bold text-slate-900 text-sm"><?= e($r->title) ?></div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-lg text-[11px] font-bold border capitalize <?= $badgeFor($r->status) ?>">
                                        <?= str_replace('_', ' ', e($r->status)) ?>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="<?= url('tenant/maintenance/' . $r->id) ?>" class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-brand-primary text-white text-xs font-bold">Lihat Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
