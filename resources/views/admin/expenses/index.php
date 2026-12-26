<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Pengeluaran</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Catat biaya listrik, air, internet, perawatan, dan operasional.</p>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-2">
            <a href="<?= url('admin/expenses/categories') ?>" class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="tag" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Kategori</span>
            </a>
            <a href="<?= url('admin/expenses/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Catat Biaya</span>
            </a>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="app-surface p-3.5 sm:p-4">
        <form method="GET" action="<?= url('admin/expenses') ?>" class="grid grid-cols-2 md:grid-cols-5 gap-2.5 text-xs">
            <div>
                <label for="exp_from" class="block font-bold text-slate-700 mb-1">Dari</label>
                <input id="exp_from" type="date" name="date_from" value="<?= e($filters['date_from'] ?? '') ?>" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
            </div>
            <div>
                <label for="exp_to" class="block font-bold text-slate-700 mb-1">Sampai</label>
                <input id="exp_to" type="date" name="date_to" value="<?= e($filters['date_to'] ?? '') ?>" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
            </div>
            <div>
                <label for="exp_cat" class="block font-bold text-slate-700 mb-1">Kategori</label>
                <select id="exp_cat" name="category_id" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
                    <option value="">Semua</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($filters['category_id'] ?? '') == $c->id ? 'selected' : '' ?>><?= e($c->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="exp_method" class="block font-bold text-slate-700 mb-1">Metode</label>
                <select id="exp_method" name="payment_method" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
                    <option value="">Semua</option>
                    <option value="cash" <?= ($filters['payment_method'] ?? '') === 'cash' ? 'selected' : '' ?>>Tunai</option>
                    <option value="transfer" <?= ($filters['payment_method'] ?? '') === 'transfer' ? 'selected' : '' ?>>Transfer</option>
                </select>
            </div>
            <div class="col-span-2 md:col-span-1 flex items-end gap-2">
                <div class="flex-1">
                    <label for="exp_q" class="block font-bold text-slate-700 mb-1">Cari</label>
                    <input id="exp_q" type="text" name="q" value="<?= e($filters['search'] ?? '') ?>" placeholder="Deskripsi" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
                </div>
                <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold shrink-0">Filter</button>
            </div>
        </form>
    </div>

    <?php if (empty($expenses)): ?>
        <div class="app-surface p-8 text-center text-xs text-slate-600">Belum ada catatan pengeluaran untuk filter ini.</div>
    <?php else: ?>
        <!-- Mobile Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($expenses as $exp): ?>
                <div class="app-surface p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-[11px] font-bold text-slate-600"><?= e($exp->category_name) ?> &middot; <?= date('d M Y', strtotime($exp->transaction_date)) ?></div>
                            <h2 class="text-sm font-bold text-slate-900"><?= e($exp->description) ?></h2>
                            <?php if (!empty($exp->vendor)): ?>
                                <div class="text-xs text-slate-600">Vendor: <?= e($exp->vendor) ?></div>
                            <?php endif; ?>
                        </div>
                        <span class="shrink-0 text-sm font-extrabold text-rose-700 tabular-nums"><?= $exp->formattedAmount() ?></span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100">
                        <a href="<?= url('admin/expenses/' . $exp->id) ?>" class="min-h-[44px] rounded-xl bg-brand-primary text-white text-xs font-bold inline-flex items-center justify-center">Detail</a>
                        <a href="<?= url('admin/expenses/' . $exp->id . '/edit') ?>" class="min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 text-xs font-bold inline-flex items-center justify-center">Ubah</a>
                        <form method="POST" action="<?= url('admin/expenses/' . $exp->id . '/delete') ?>" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full min-h-[44px] rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-bold">Hapus</button>
                        </form>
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
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Deskripsi</th>
                            <th class="py-3 px-4">Metode</th>
                            <th class="py-3 px-4 text-right">Nominal</th>
                            <th class="py-3 px-4 text-center">Bukti</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($expenses as $exp): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 font-semibold text-slate-900 tabular-nums whitespace-nowrap"><?= date('d M Y', strtotime($exp->transaction_date)) ?></td>
                                <td class="py-3.5 px-4"><span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-800 font-semibold border border-slate-200"><?= e($exp->category_name) ?></span></td>
                                <td class="py-3.5 px-4 max-w-xs">
                                    <div class="font-bold text-slate-900 truncate"><?= e($exp->description) ?></div>
                                    <?php if (!empty($exp->vendor)): ?><div class="text-slate-600"><?= e($exp->vendor) ?></div><?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 uppercase font-bold text-slate-700"><?= e($exp->payment_method) ?></td>
                                <td class="py-3.5 px-4 text-right font-extrabold text-rose-700 tabular-nums whitespace-nowrap"><?= $exp->formattedAmount() ?></td>
                                <td class="py-3.5 px-4 text-center">
                                    <?php if (!empty($exp->receipt_path)): ?>
                                        <a href="<?= url('admin/expenses/' . $exp->id . '/receipt') ?>" target="_blank" rel="noopener" class="font-bold text-brand-primary hover:underline">Lihat</a>
                                    <?php else: ?>
                                        <span class="text-slate-500">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="<?= url('admin/expenses/' . $exp->id) ?>" class="inline-flex items-center min-h-[36px] px-2.5 rounded-lg border border-slate-300 bg-white text-slate-800 font-bold">Detail</a>
                                    <a href="<?= url('admin/expenses/' . $exp->id . '/edit') ?>" class="inline-flex items-center min-h-[36px] px-2.5 rounded-lg border border-slate-300 bg-white text-slate-800 font-bold ml-1">Ubah</a>
                                    <form method="POST" action="<?= url('admin/expenses/' . $exp->id . '/delete') ?>" class="inline ml-1" onsubmit="return confirm('Hapus catatan pengeluaran ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="min-h-[36px] px-2.5 rounded-lg border border-rose-200 bg-rose-50 text-rose-700 font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
            <span>Menampilkan <?= count($expenses) ?> dari <?= $total ?> transaksi</span>
            <div class="flex items-center gap-1">
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <a href="<?= url('admin/expenses?' . http_build_query(array_merge($filters, ['page' => $p]))) ?>" class="min-w-[40px] min-h-[40px] rounded-lg font-bold inline-flex items-center justify-center <?= $p === $page ? 'bg-slate-900 text-white' : 'bg-white border border-slate-300 text-slate-800 hover:bg-slate-100' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
