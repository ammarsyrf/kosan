<?php
$statusBadges = [
    'available' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
    'occupied' => 'bg-blue-50 text-blue-800 border-blue-200',
    'maintenance' => 'bg-amber-50 text-amber-800 border-amber-200',
    'inactive' => 'bg-slate-100 text-slate-700 border-slate-200',
];
$statusLabels = [
    'available' => 'Tersedia',
    'occupied' => 'Terisi',
    'maintenance' => 'Perbaikan',
    'inactive' => 'Nonaktif',
];
$facShort = [
    'Air Conditioner (AC)' => 'AC',
    'Air Conditioner' => 'AC',
    'Kamar Mandi Dalam' => 'KM Dalam',
    'Kasur Springbed' => 'Springbed',
    'Lemari Pakaian' => 'Lemari',
    'Meja & Kursi Belajar' => 'Meja Kerja',
    'Meja Belajar' => 'Meja Kerja',
    'WiFi Berkecepatan Tinggi' => 'WiFi',
    'WiFi Fiber' => 'WiFi',
    'Water Heater' => 'Water Heater',
    'Smart TV' => 'Smart TV',
    'Balkon Pribadi' => 'Balkon',
];
$shortFac = fn(string $name): string => $facShort[$name] ?? $name;
?>
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Kamar Kost</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums"><?= count($rooms) ?> unit terdaftar (maks. 9 kamar).</p>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-2">
            <a href="<?= url('admin/facilities') ?>" class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="list-checks" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Fasilitas</span>
            </a>
            <?php if (count($rooms) < 10): ?>
                <a href="<?= url('admin/rooms/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                    <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                    <span>Tambah Kamar</span>
                </a>
            <?php else: ?>
                <span class="min-h-[44px] px-3 rounded-xl bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold inline-flex items-center justify-center">
                    Kapasitas Penuh
                </span>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($rooms)): ?>
        <div class="app-surface p-8 text-center space-y-2">
            <h2 class="text-sm font-bold text-slate-900">Belum ada kamar terdaftar</h2>
            <p class="text-xs text-slate-600">Tambahkan kamar pertama agar muncul di katalog publik.</p>
        </div>
    <?php else: ?>
        <!-- Mobile & Narrow Desktop Card Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($rooms as $room): ?>
                <?php
                $badgeClass = $statusBadges[$room->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                $label = $statusLabels[$room->status] ?? ucfirst($room->status);
                ?>
                <div class="app-surface p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-slate-600">Kamar <?= e($room->room_number) ?></div>
                            <h2 class="text-base font-bold text-slate-900 truncate"><?= e($room->name) ?></h2>
                        </div>
                        <span class="shrink-0 px-2.5 py-1 rounded-lg text-[11px] font-bold border <?= $badgeClass ?>"><?= e($label) ?></span>
                    </div>

                    <div class="text-lg font-extrabold text-slate-900 tabular-nums">
                        <?= e($room->formattedPrice()) ?><span class="text-xs font-medium text-slate-600">/bln</span>
                    </div>

                    <?php if (!empty($room->facilities)): ?>
                        <div class="flex flex-wrap gap-1.5">
                            <?php foreach (array_slice($room->facilities, 0, 4) as $fac): ?>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-medium whitespace-nowrap"><?= e($shortFac($fac['name'])) ?></span>
                            <?php endforeach; ?>
                            <?php if (count($room->facilities) > 4): ?>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium whitespace-nowrap">+<?= count($room->facilities) - 4 ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <div class="grid <?= $room->status !== 'occupied' ? 'grid-cols-2' : 'grid-cols-1' ?> gap-2 pt-2 border-t border-slate-100">
                        <a href="<?= url("admin/rooms/{$room->id}/edit") ?>" class="min-h-[44px] rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                            <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
                            <span>Ubah</span>
                        </a>
                        <?php if ($room->status !== 'occupied'): ?>
                            <form method="POST" action="<?= url("admin/rooms/{$room->id}/delete") ?>" onsubmit="return confirm('Hapus kamar <?= e($room->room_number) ?>?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full min-h-[44px] rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                                    <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Wide Desktop Table -->
        <div class="hidden xl:block app-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Tipe Kamar</th>
                            <th class="px-5 py-3">Tarif / Bulan</th>
                            <th class="px-5 py-3">Fasilitas</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($rooms as $room): ?>
                            <?php
                            $badgeClass = $statusBadges[$room->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                            $label = $statusLabels[$room->status] ?? ucfirst($room->status);
                            ?>
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-3.5 font-extrabold text-slate-900 tabular-nums"><?= e($room->room_number) ?></td>
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900"><?= e($room->name) ?></div>
                                    <?php if ($room->description): ?>
                                        <div class="text-xs text-slate-600 truncate max-w-xs mt-0.5"><?= e($room->description) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3.5 font-bold text-slate-900 tabular-nums whitespace-nowrap"><?= e($room->formattedPrice()) ?></td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-1 min-w-[180px] max-w-[260px]">
                                        <?php if (!empty($room->facilities)): ?>
                                            <?php foreach (array_slice($room->facilities, 0, 3) as $fac): ?>
                                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-medium whitespace-nowrap"><?= e($shortFac($fac['name'])) ?></span>
                                            <?php endforeach; ?>
                                            <?php if (count($room->facilities) > 3): ?>
                                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium whitespace-nowrap">+<?= count($room->facilities) - 3 ?></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-xs text-slate-500">Tanpa fasilitas</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex px-2.5 py-1 rounded-lg text-xs font-bold border <?= $badgeClass ?>"><?= e($label) ?></span>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="<?= url("admin/rooms/{$room->id}/edit") ?>" class="inline-flex items-center min-h-[36px] px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold">Ubah</a>
                                    <?php if ($room->status !== 'occupied'): ?>
                                        <form method="POST" action="<?= url("admin/rooms/{$room->id}/delete") ?>" class="inline ml-1.5" onsubmit="return confirm('Hapus kamar <?= e($room->room_number) ?>?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="inline-flex items-center min-h-[36px] px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">Hapus</button>
                                        </form>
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
