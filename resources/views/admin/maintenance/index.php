<?php
$pBadge = fn($p) => match ($p) {
    'urgent' => 'bg-rose-50 text-rose-800 border-rose-200',
    'high' => 'bg-orange-50 text-orange-800 border-orange-200',
    'medium' => 'bg-amber-50 text-amber-800 border-amber-200',
    default => 'bg-slate-100 text-slate-700 border-slate-200',
};
$sBadge = fn($s) => match ($s) {
    'resolved' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'in_progress' => 'bg-blue-50 text-blue-800 border-blue-200',
    'reviewed' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
    'waiting' => 'bg-amber-50 text-amber-800 border-amber-200',
    'rejected' => 'bg-rose-50 text-rose-800 border-rose-200',
    default => 'bg-slate-100 text-slate-700 border-slate-200',
};
?>
<div class="space-y-5">
    <div>
        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Tiket Perbaikan</h1>
        <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Kelola laporan kerusakan kamar dan fasilitas dari penghuni.</p>
    </div>

    <div class="app-surface p-3.5 sm:p-4">
        <form method="GET" action="<?= url('admin/maintenance') ?>" class="grid grid-cols-2 md:grid-cols-5 gap-2.5 text-xs">
            <div>
                <label for="m_status" class="block font-bold text-slate-700 mb-1">Status</label>
                <select id="m_status" name="status" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
                    <option value="">Semua</option>
                    <option value="submitted" <?= ($filters['status'] ?? '') === 'submitted' ? 'selected' : '' ?>>Baru</option>
                    <option value="reviewed" <?= ($filters['status'] ?? '') === 'reviewed' ? 'selected' : '' ?>>Ditinjau</option>
                    <option value="in_progress" <?= ($filters['status'] ?? '') === 'in_progress' ? 'selected' : '' ?>>Dikerjakan</option>
                    <option value="waiting" <?= ($filters['status'] ?? '') === 'waiting' ? 'selected' : '' ?>>Menunggu</option>
                    <option value="resolved" <?= ($filters['status'] ?? '') === 'resolved' ? 'selected' : '' ?>>Selesai</option>
                    <option value="rejected" <?= ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' ?>>Ditolak</option>
                </select>
            </div>
            <div>
                <label for="m_priority" class="block font-bold text-slate-700 mb-1">Prioritas</label>
                <select id="m_priority" name="priority" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
                    <option value="">Semua</option>
                    <option value="low" <?= ($filters['priority'] ?? '') === 'low' ? 'selected' : '' ?>>Rendah</option>
                    <option value="medium" <?= ($filters['priority'] ?? '') === 'medium' ? 'selected' : '' ?>>Sedang</option>
                    <option value="high" <?= ($filters['priority'] ?? '') === 'high' ? 'selected' : '' ?>>Tinggi</option>
                    <option value="urgent" <?= ($filters['priority'] ?? '') === 'urgent' ? 'selected' : '' ?>>Mendesak</option>
                </select>
            </div>
            <div>
                <label for="m_cat" class="block font-bold text-slate-700 mb-1">Kategori</label>
                <select id="m_cat" name="category_id" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
                    <option value="">Semua</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= $c->id ?>" <?= ($filters['category_id'] ?? '') == $c->id ? 'selected' : '' ?>><?= e($c->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="m_room" class="block font-bold text-slate-700 mb-1">Kamar</label>
                <select id="m_room" name="room_id" class="w-full min-h-[44px] px-2.5 bg-white border border-slate-300 rounded-xl">
                    <option value="">Semua</option>
                    <?php foreach ($rooms as $r): ?>
                        <option value="<?= $r->id ?>" <?= ($filters['room_id'] ?? '') == $r->id ? 'selected' : '' ?>>Kamar <?= e($r->room_number) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-span-2 md:col-span-1 flex items-end">
                <button type="submit" class="w-full min-h-[44px] rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold">Filter</button>
            </div>
        </form>
    </div>

    <?php if (empty($requests)): ?>
        <div class="app-surface p-8 text-center text-xs text-slate-600">Belum ada laporan kerusakan yang cocok.</div>
    <?php else: ?>
        <!-- Mobile Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($requests as $req): ?>
                <div class="app-surface p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-[11px] font-bold text-slate-600 tabular-nums">#<?= $req->id ?> &middot; Kamar <?= e($req->room_number) ?></div>
                            <h2 class="text-sm font-bold text-slate-900"><?= e($req->title) ?></h2>
                            <div class="text-xs text-slate-600"><?= e($req->tenant_name) ?> &middot; <?= e($req->category_name) ?></div>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase border <?= $pBadge($req->priority) ?>"><?= e($req->priority) ?></span>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                        <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-bold capitalize border <?= $sBadge($req->status) ?>"><?= str_replace('_', ' ', e($req->status)) ?></span>
                        <a href="<?= url('admin/maintenance/' . $req->id) ?>" class="min-h-[40px] px-4 rounded-xl bg-brand-primary text-white text-xs font-bold inline-flex items-center">Tindak Lanjut</a>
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
                            <th class="py-3 px-4">Tiket</th>
                            <th class="py-3 px-4">Kamar / Penyewa</th>
                            <th class="py-3 px-4">Laporan</th>
                            <th class="py-3 px-4 text-center">Prioritas</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-center">Foto</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($requests as $req): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 whitespace-nowrap tabular-nums">
                                    <div class="font-bold text-slate-900">#<?= $req->id ?></div>
                                    <div class="text-slate-600"><?= date('d M Y', strtotime($req->created_at)) ?></div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-bold text-slate-900">Kamar <?= e($req->room_number) ?></div>
                                    <div class="text-slate-600"><?= e($req->tenant_name) ?></div>
                                </td>
                                <td class="py-3.5 px-4 max-w-sm">
                                    <div class="font-bold text-slate-900 truncate"><?= e($req->title) ?></div>
                                    <div class="text-slate-600 truncate"><?= e($req->category_name) ?></div>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold uppercase border <?= $pBadge($req->priority) ?>"><?= e($req->priority) ?></span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-lg text-[11px] font-bold capitalize border <?= $sBadge($req->status) ?>"><?= str_replace('_', ' ', e($req->status)) ?></span>
                                </td>
                                <td class="py-3.5 px-4 text-center font-bold text-slate-700 tabular-nums"><?= count($req->attachments) ?></td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <a href="<?= url('admin/maintenance/' . $req->id) ?>" class="inline-flex items-center min-h-[36px] px-3 rounded-lg bg-brand-primary text-white text-xs font-bold">Proses</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>
