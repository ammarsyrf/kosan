<?php
/** @var array $stats */
/** @var array $rooms */

$bizName = setting('business_name', config('app.name', 'Kost Zenerie'));
$bizAddress = setting('business_address', 'Jl. Kost Nyaman No. 10');
$bizPhoneRaw = preg_replace('/[^0-9]/', '', (string)setting('business_phone', '081234567890'));
if (str_starts_with($bizPhoneRaw, '0')) {
    $bizPhoneRaw = '62' . substr($bizPhoneRaw, 1);
}
$waGeneralMsg = "Halo Pengelola {$bizName}, saya ingin tanya ketersediaan kamar dan jadwal survei lokasi.";
$waGeneralUrl = "https://wa.me/{$bizPhoneRaw}?text=" . rawurlencode($waGeneralMsg);

$totalRooms = count($rooms);
$availableRooms = array_filter($rooms, fn($r) => ($r->status ?? '') === 'available');
$availableCount = count($availableRooms);
$prices = array_map(fn($r) => (float)$r->current_price, $rooms);
$minPrice = !empty($prices) ? min($prices) : 0;
$maxPrice = !empty($prices) ? max($prices) : 0;

$isAdmin = auth_check() && in_array(strtolower(auth_user()['role'] ?? ''), ['owner', 'admin'], true);

$facMap = [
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

$homeRoomsJsonMap = [];
foreach ($rooms as $room) {
    $rNum = (string)$room->room_number;
    $floor = (int)($room->floor ?? (str_starts_with($rNum, '2') ? 2 : 1));
    $isAvailable = ($room->status ?? 'available') === 'available';
    $typeName = $room->name;
    $size = !empty($room->size) ? $room->size : '3x4 m²';
    $facilityList = !empty($room->facilities)
        ? array_column($room->facilities, 'name')
        : ['Air Conditioner (AC)', 'Kamar Mandi Dalam', 'WiFi Fiber', 'Kasur Springbed'];
    $photoUrl = $room->photo_url
        ? url($room->photo_url)
        : (file_exists(BASE_PATH . "/public/images/rooms/room-{$rNum}.jpg")
            ? url("images/rooms/room-{$rNum}.jpg")
            : 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80');
    $waMsg = "Halo Pengelola {$bizName}, saya tertarik booking atau survei Kamar {$rNum} ({$typeName}) seharga {$room->formattedPrice()}/bln. Apakah masih tersedia?";
    $bookingUrl = $isAdmin
        ? url('admin/bookings/create?room_id=' . $room->id)
        : "https://wa.me/{$bizPhoneRaw}?text=" . rawurlencode($waMsg);

    $homeRoomsJsonMap[$room->id] = [
        'id' => (int)$room->id,
        'room_number' => $rNum,
        'name' => $typeName,
        'floor' => $floor,
        'size' => $size,
        'price_formatted' => $room->formattedPrice(),
        'status' => $room->status ?? 'available',
        'is_available' => $isAvailable,
        'photo_url' => $photoUrl,
        'photos' => $room->galleryPhotos(),
        'description' => $room->description ?: 'Kamar siap huni dengan pencahayaan alami dan fasilitas lengkap.',
        'facilities' => $facilityList,
        'detail_url' => url('katalog/' . $room->id),
        'booking_url' => $bookingUrl,
        'is_admin' => $isAdmin,
    ];
}

$defaultPreviewRoom = !empty($availableRooms) ? reset($availableRooms) : (!empty($rooms) ? reset($rooms) : null);
$defaultPreviewData = $defaultPreviewRoom ? ($homeRoomsJsonMap[$defaultPreviewRoom->id] ?? null) : null;
$heroPhotoUrl = $defaultPreviewData['photo_url'] ?? url('images/rooms/room-101.jpg');

$show3d = (string)setting('landing_3d_enabled', '1') === '1';
$layout3d = (string)setting('landing_3d_layout', 'row');
if (!in_array($layout3d, ['row', 'corridor', 'l_shape', 'u_shape'], true)) {
    $layout3d = 'row';
}
$customModelUrl = trim((string)setting('landing_3d_model_url', ''));
$floorNumbers = array_values(array_unique(array_map(fn($r) => (int)$r['floor'], $homeRoomsJsonMap)));
sort($floorNumbers);
if (empty($floorNumbers)) {
    $floorNumbers = [1];
}
?>

<div class="pb-24 md:pb-0">
    <!-- Hero Section with Interactive 3D Kost Diorama -->
    <section class="bg-slate-900 text-white border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                <!-- Left: Headline, Real Metrics, Clear Actions -->
                <div class="lg:col-span-5 space-y-5">
                    <h1 class="fluid-h1 font-extrabold tracking-tight text-white">
                        Hunian tenang & rapi di <?= e($bizName) ?>
                    </h1>

                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                        <?= e($bizAddress) ?>. Putar denah 3D di samping untuk cek posisi lantai, status kamar real-time, dan tarif bulanan sebelum survei.
                    </p>

                    <dl class="grid grid-cols-2 gap-3 pt-1">
                        <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-3.5 py-2.5">
                            <dt class="text-[11px] font-medium text-slate-300">Tersedia Sekarang</dt>
                            <dd class="text-lg font-extrabold text-emerald-400 tabular-nums mt-0.5">
                                <?= $availableCount ?> <span class="text-xs font-medium text-slate-300">/ <?= $totalRooms ?> unit</span>
                            </dd>
                        </div>
                        <div class="bg-slate-800/80 border border-slate-700 rounded-xl px-3.5 py-2.5">
                            <dt class="text-[11px] font-medium text-slate-300">Harga Mulai</dt>
                            <dd class="text-lg font-extrabold text-white tabular-nums mt-0.5">
                                <?php if ($minPrice > 0): ?>
                                    Rp <?= number_format($minPrice / 1000, 0, ',', '.') ?>rb<span class="text-xs font-normal text-slate-300">/bln</span>
                                <?php else: ?>
                                    Cek Harga
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>

                    <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                        <a href="#kamar-kost" class="w-full sm:w-auto min-h-[48px] px-6 rounded-xl bg-brand-accent hover:bg-brand-accent-hover text-white font-bold text-sm inline-flex items-center justify-center transition-colors">
                            Lihat Daftar Kamar
                        </a>
                        <a href="<?= e($waGeneralUrl) ?>" target="_blank" rel="noopener" class="w-full sm:w-auto min-h-[48px] px-6 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm inline-flex items-center justify-center gap-2 transition-colors">
                            <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
                            <span>Tanya via WA</span>
                        </a>
                    </div>

                    <div class="hidden sm:flex items-center gap-5 pt-2 text-xs text-slate-300">
                        <a href="<?= url('katalog') ?>" class="hover:text-white underline underline-offset-4">Cari & filter kamar</a>
                        <a href="<?= url('aturan') ?>" class="hover:text-white underline underline-offset-4">Baca tata tertib</a>
                        <a href="<?= url('activate') ?>" class="hover:text-white underline underline-offset-4">Aktivasi penghuni</a>
                    </div>
                </div>

                <!-- Right: Interactive 3D Building Diorama (Three.js) or Real Photo Fallback -->
                <div class="lg:col-span-7">
                    <?php if ($show3d): ?>
                        <div class="bg-slate-950 border border-slate-700 rounded-2xl overflow-hidden">
                            <!-- Diorama Top Toolbar -->
                            <div class="px-3.5 py-2.5 border-b border-slate-800 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar" role="group" aria-label="Pilih lantai bangunan 3D">
                                    <button type="button" data-floor-mode="all" onclick="setBuildingFloor('all')"
                                            class="bldg-floor-btn shrink-0 min-h-[36px] px-3 rounded-lg text-xs font-bold bg-white text-slate-900">Semua</button>
                                    <?php foreach ($floorNumbers as $fn): ?>
                                        <button type="button" data-floor-mode="<?= $fn ?>" onclick="setBuildingFloor('<?= $fn ?>')"
                                                class="bldg-floor-btn shrink-0 min-h-[36px] px-3 rounded-lg text-xs font-semibold bg-slate-800 text-slate-200 hover:bg-slate-700">Lantai <?= $fn ?></button>
                                    <?php endforeach; ?>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="nudgeBuilding(-0.45)" aria-label="Putar bangunan ke kiri" class="min-w-[36px] min-h-[36px] rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 inline-flex items-center justify-center">
                                        <i data-lucide="rotate-ccw" class="w-4 h-4" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" onclick="nudgeBuilding(0.45)" aria-label="Putar bangunan ke kanan" class="min-w-[36px] min-h-[36px] rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 inline-flex items-center justify-center">
                                        <i data-lucide="rotate-cw" class="w-4 h-4" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" onclick="resetBuildingCamera()" aria-label="Reset sudut kamera 3D" title="Reset kamera" class="min-w-[36px] min-h-[36px] rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-200 inline-flex items-center justify-center">
                                        <i data-lucide="scan" class="w-4 h-4" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- 3D Three.js Stage -->
                            <div class="relative w-full aspect-[16/10] sm:aspect-[16/9] bg-sky-100 overflow-hidden">
                                <div id="kost-3d-stage" class="w-full h-full touch-none cursor-grab active:cursor-grabbing" aria-label="Model 3D interaktif bangunan kos berbasis Three.js. Geser untuk memutar, scroll untuk zoom, dan ketuk kamar untuk melihat detail."></div>

                                <div id="kost-3d-loading" class="absolute inset-0 flex items-center justify-center bg-gradient-to-b from-sky-200 via-sky-100 to-slate-100 text-slate-700 text-xs font-semibold pointer-events-none">
                                    <span>Memuat model 3D...</span>
                                </div>

                                <div id="kost-3d-fallback" class="hidden absolute inset-0 flex flex-col items-center justify-center p-6 text-center bg-slate-900 text-slate-200">
                                    <i data-lucide="box" class="w-8 h-8 text-slate-400 mb-2" aria-hidden="true"></i>
                                    <p class="text-sm font-bold text-white">Pratinjau 3D tidak tersedia</p>
                                    <p class="text-xs text-slate-400 mt-1 max-w-xs">Browser atau koneksi tidak mendukung WebGL / Three.js. Silakan pilih kamar langsung dari daftar di bawah.</p>
                                </div>

                                <!-- Legend -->
                                <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5 text-[11px] font-semibold text-white pointer-events-none">
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-slate-900/85 backdrop-blur-sm border border-white/15">
                                        <span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span> Tersedia
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-slate-900/85 backdrop-blur-sm border border-white/15">
                                        <span class="w-2.5 h-2.5 rounded-sm bg-slate-400"></span> Terisi
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-slate-900/85 backdrop-blur-sm border border-white/15">
                                        <span class="w-2.5 h-2.5 rounded-sm bg-orange-600"></span> Dipilih
                                    </span>
                                </div>

                                <div class="absolute top-3 right-3 text-[11px] font-medium text-white bg-slate-900/80 backdrop-blur-sm px-2.5 py-0.5 rounded-md border border-white/15 pointer-events-none hidden sm:block">
                                    Geser putar &middot; Scroll zoom &middot; Klik kamar
                                </div>
                            </div>

                            <!-- Selected Room Inspector Strip -->
                            <div class="px-4 py-3 bg-slate-900 border-t border-slate-800 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 text-xs">
                                        <span id="diorama-room-num" class="font-extrabold text-white">Kamar <?= e($defaultPreviewData['room_number'] ?? '101') ?></span>
                                        <span id="diorama-room-status" class="px-2 py-0.5 rounded text-[10px] font-bold <?= ($defaultPreviewData['is_available'] ?? false) ? 'bg-emerald-700 text-white' : 'bg-slate-700 text-slate-200' ?>">
                                            <?= ($defaultPreviewData['is_available'] ?? false) ? 'Tersedia' : 'Terisi' ?>
                                        </span>
                                    </div>
                                    <div id="diorama-room-meta" class="text-xs text-slate-300 tabular-nums truncate mt-0.5">
                                        <?= e(($defaultPreviewData['name'] ?? 'Standard') . ' · Lantai ' . ($defaultPreviewData['floor'] ?? 1) . ' · ' . ($defaultPreviewData['price_formatted'] ?? 'Rp 0') . '/bln') ?>
                                    </div>
                                </div>
                                <button type="button" id="diorama-open-btn" onclick="openSelectedDioramaRoom()"
                                        class="shrink-0 min-h-[40px] px-4 rounded-xl bg-brand-accent hover:bg-brand-accent-hover text-white text-xs font-bold transition-colors">
                                    Buka Detail
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="bg-slate-950 border border-slate-700 rounded-2xl overflow-hidden">
                            <div class="relative aspect-[16/10] sm:aspect-[16/9] w-full bg-slate-800 skeleton">
                                <img src="<?= e($heroPhotoUrl) ?>"
                                     alt="Suasana kamar siap huni <?= e($bizName) ?>"
                                     width="960" height="540"
                                     decoding="async"
                                     class="w-full h-full object-cover object-center opacity-0 transition-opacity duration-300">
                                <div class="absolute bottom-3 left-3 px-3 py-1.5 rounded-lg bg-slate-900/85 text-white text-xs font-semibold border border-white/15">
                                    Foto asli kamar <?= e($defaultPreviewData['room_number'] ?? '') ?>
                                </div>
                            </div>
                            <?php if ($defaultPreviewData): ?>
                                <div class="px-4 py-3 bg-slate-900 border-t border-slate-800 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="text-xs font-extrabold text-white">Kamar <?= e($defaultPreviewData['room_number']) ?></div>
                                        <div class="text-xs text-slate-300 tabular-nums truncate mt-0.5">
                                            <?= e($defaultPreviewData['name'] . ' · Lantai ' . $defaultPreviewData['floor'] . ' · ' . $defaultPreviewData['price_formatted'] . '/bln') ?>
                                        </div>
                                    </div>
                                    <button type="button" onclick="openRoomDetailModal(<?= (int)$defaultPreviewData['id'] ?>)"
                                            class="shrink-0 min-h-[40px] px-4 rounded-xl bg-brand-accent hover:bg-brand-accent-hover text-white text-xs font-bold transition-colors">
                                        Buka Detail
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-14 sm:space-y-16">
        <!-- Real Hero Photo Strip / Quick Highlight (guarantees fast LCP image in HTML) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-5">
                <div class="aspect-[16/10] w-full overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 skeleton">
                    <img src="<?= e($heroPhotoUrl) ?>"
                         alt="Suasana kamar siap huni <?= e($bizName) ?>"
                         width="800" height="500"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover object-center opacity-0 transition-opacity duration-300">
                </div>
            </div>
            <div class="lg:col-span-7 space-y-4">
                <h2 class="fluid-h2 font-extrabold text-slate-900 tracking-tight">
                    <?= e(setting('landing_fac_title', 'Fasilitas lengkap untuk tinggal nyaman')) ?>
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed max-w-2xl">
                    <?= e(setting('landing_fac_subtitle', 'Dirawat rutin agar mahasiswa dan karyawan dapat beristirahat, belajar, dan bekerja tanpa gangguan.')) ?>
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 pt-1">
                    <?php
                    $sharedFacs = [
                        ['icon' => 'wifi', 'title' => setting('landing_fac1_title', 'Internet Fiber'), 'desc' => setting('landing_fac1_desc', 'WiFi stabil untuk kerja, kuliah, dan streaming.')],
                        ['icon' => 'shield-check', 'title' => setting('landing_fac2_title', 'Keamanan & CCTV'), 'desc' => setting('landing_fac2_desc', 'Pantauan CCTV di koridor dan area parkir.')],
                        ['icon' => 'car', 'title' => setting('landing_fac3_title', 'Area Parkir'), 'desc' => setting('landing_fac3_desc', 'Parkir motor dan akses keluar masuk tertata.')],
                        ['icon' => 'utensils', 'title' => setting('landing_fac4_title', 'Dapur Bersama'), 'desc' => setting('landing_fac4_desc', 'Area masak, kulkas, dan dispenser bersama.')],
                    ];
                    foreach ($sharedFacs as $f):
                    ?>
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-lg bg-slate-100 text-brand-primary flex items-center justify-center shrink-0">
                                <i data-lucide="<?= e($f['icon']) ?>" class="w-4 h-4" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900"><?= e($f['title']) ?></h3>
                                <p class="text-xs text-slate-600 mt-0.5"><?= e($f['desc']) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- SECTION: DAFTAR KAMAR -->
        <section id="kamar-kost" class="space-y-5 border-t border-slate-200 pt-10 scroll-mt-20">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <div>
                    <h2 class="fluid-h2 font-extrabold text-slate-900 tracking-tight">Daftar Kamar</h2>
                    <p class="text-sm text-slate-600 mt-1">Ketuk Detail untuk membuka galeri foto beberapa sudut kamar.</p>
                </div>
                <a href="<?= url('katalog') ?>" class="self-start sm:self-auto min-h-[44px] inline-flex items-center gap-1.5 text-sm font-bold text-brand-primary hover:underline">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Buka Cari & Filter</span>
                </a>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" role="group" aria-label="Filter daftar kamar">
                <button type="button" id="btn-filter-all" onclick="filterRoomInventory('all')" aria-pressed="true"
                        class="room-filter-btn shrink-0 min-h-[44px] px-4 rounded-xl text-sm font-bold bg-slate-900 text-white border border-slate-900">
                    Semua (<?= $totalRooms ?>)
                </button>
                <button type="button" id="btn-filter-available" onclick="filterRoomInventory('available')" aria-pressed="false"
                        class="room-filter-btn shrink-0 min-h-[44px] px-4 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-300 hover:bg-slate-100">
                    Tersedia (<?= $availableCount ?>)
                </button>
                <button type="button" id="btn-filter-floor-1" onclick="filterRoomInventory('floor-1')" aria-pressed="false"
                        class="room-filter-btn shrink-0 min-h-[44px] px-4 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-300 hover:bg-slate-100">
                    Lantai 1
                </button>
                <button type="button" id="btn-filter-floor-2" onclick="filterRoomInventory('floor-2')" aria-pressed="false"
                        class="room-filter-btn shrink-0 min-h-[44px] px-4 rounded-xl text-sm font-semibold bg-white text-slate-700 border border-slate-300 hover:bg-slate-100">
                    Lantai 2
                </button>
            </div>

            <?php if (empty($rooms)): ?>
                <div class="bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center space-y-2">
                    <h3 class="text-base font-bold text-slate-900">Belum ada data kamar</h3>
                    <p class="text-sm text-slate-600">Hubungi pengelola via WhatsApp untuk menanyakan ketersediaan unit terbaru.</p>
                </div>
            <?php else: ?>
                <div id="room-cards-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5">
                    <?php foreach ($rooms as $room): ?>
                        <?php
                        $rm = $homeRoomsJsonMap[$room->id];
                        $shortFacilities = array_map(fn($n) => $facMap[$n] ?? $n, $rm['facilities']);
                        ?>
                        <article class="room-inventory-card bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between transition-colors hover:border-slate-400"
                                 data-floor="<?= $rm['floor'] ?>"
                                 data-status="<?= $rm['is_available'] ? 'available' : 'occupied' ?>">
                            <div>
                                <div class="relative aspect-[16/10] w-full overflow-hidden bg-slate-100 skeleton">
                                    <img src="<?= e($rm['photo_url']) ?>"
                                         alt="Kamar <?= e($rm['room_number']) ?> <?= e($rm['name']) ?>"
                                         width="640" height="400"
                                         loading="lazy"
                                         decoding="async"
                                         class="w-full h-full object-cover object-center opacity-0 transition-opacity duration-300">
                                    <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg text-[11px] font-bold <?= $rm['is_available'] ? 'bg-emerald-700 text-white' : 'bg-slate-900 text-slate-100' ?>">
                                        <?= $rm['is_available'] ? 'Tersedia' : 'Terisi' ?>
                                    </span>
                                    <span class="absolute bottom-2.5 left-2.5 px-2 py-0.5 rounded-md bg-slate-900/85 text-white text-[11px] font-semibold">
                                        Lantai <?= $rm['floor'] ?> &middot; <?= e($rm['size']) ?>
                                    </span>
                                </div>

                                <div class="p-4 space-y-2.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-base font-bold text-slate-900 leading-snug"><?= e($rm['name']) ?></h3>
                                        <span class="shrink-0 text-xs font-bold text-slate-700 bg-slate-100 px-2 py-0.5 rounded-md">#<?= e($rm['room_number']) ?></span>
                                    </div>
                                    <p class="text-xs text-slate-600 line-clamp-2 min-h-[2rem]"><?= e($rm['description']) ?></p>
                                    <div class="flex flex-wrap gap-1.5">
                                        <?php foreach (array_slice($shortFacilities, 0, 3) as $sf): ?>
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-medium"><?= e($sf) ?></span>
                                        <?php endforeach; ?>
                                        <?php if (count($shortFacilities) > 3): ?>
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[11px] font-medium">+<?= count($shortFacilities) - 3 ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="px-4 pb-4 pt-3 border-t border-slate-100 space-y-3">
                                <div class="flex items-baseline justify-between gap-2">
                                    <span class="text-xs font-medium text-slate-600">Tarif sewa</span>
                                    <span class="text-lg font-extrabold text-slate-900 tabular-nums">
                                        <?= e($rm['price_formatted']) ?><span class="text-xs font-medium text-slate-600">/bln</span>
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <button type="button" onclick="openRoomDetailModal(<?= $rm['id'] ?>)"
                                            class="min-h-[44px] px-3 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                                        <i data-lucide="images" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                        <span>Detail</span>
                                    </button>
                                    <?php if ($rm['is_available']): ?>
                                        <a href="<?= e($rm['booking_url']) ?>" <?= $isAdmin ? '' : 'target="_blank" rel="noopener"' ?>
                                           class="min-h-[44px] px-3 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                                            <i data-lucide="message-circle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                            <span><?= $isAdmin ? 'Booking' : 'Pesan WA' ?></span>
                                        </a>
                                    <?php else: ?>
                                        <span class="min-h-[44px] px-3 py-2 rounded-xl bg-slate-100 text-slate-500 border border-slate-200 text-xs font-bold inline-flex items-center justify-center cursor-not-allowed">
                                            Penuh
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <div id="room-filter-empty" class="hidden bg-white border border-dashed border-slate-300 rounded-2xl p-8 text-center space-y-2">
                    <h3 class="text-base font-bold text-slate-900">Tidak ada kamar yang cocok</h3>
                    <button type="button" onclick="filterRoomInventory('all')" class="mt-2 min-h-[44px] px-4 py-2 rounded-xl bg-brand-primary text-white text-xs font-bold">
                        Tampilkan semua kamar
                    </button>
                </div>
            <?php endif; ?>
        </section>

        <!-- SECTION: CARA SEWA -->
        <section id="alur-sewa" class="border-t border-slate-200 pt-10 space-y-6 scroll-mt-20">
            <h2 class="fluid-h2 font-extrabold text-slate-900 tracking-tight"><?= e(setting('landing_steps_title', 'Cara sewa kamar')) ?></h2>
            <ol class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php
                $steps = [
                    ['title' => setting('landing_step1_title', 'Pilih kamar & survei'), 'desc' => setting('landing_step1_desc', 'Cek posisi di denah 3D, lihat foto beberapa sudut, dan pastikan harga sesuai kebutuhan.')],
                    ['title' => setting('landing_step2_title', 'Konfirmasi & kontrak'), 'desc' => setting('landing_step2_desc', 'Hubungi pengelola via WhatsApp untuk booking dan pencatatan tanggal mulai sewa.')],
                    ['title' => setting('landing_step3_title', 'Aktivasi portal penghuni'), 'desc' => setting('landing_step3_desc', 'Pantau tagihan, unggah bukti bayar, dan kirim laporan kerusakan langsung dari HP.')],
                ];
                foreach ($steps as $idx => $s):
                ?>
                    <li class="bg-white border border-slate-200 rounded-2xl p-5 flex items-start gap-3.5">
                        <span class="w-8 h-8 rounded-lg bg-slate-900 text-white text-xs font-extrabold flex items-center justify-center shrink-0 tabular-nums">
                            <?= $idx + 1 ?>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900"><?= e($s['title']) ?></h3>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed"><?= e($s['desc']) ?></p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </section>

        <!-- SECTION: TATA TERTIB (Selalu Terbuka & Jelas!) -->
        <section id="aturan-kos" class="border-t border-slate-200 pt-10 space-y-5 scroll-mt-20">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <div>
                    <h2 class="fluid-h2 font-extrabold text-slate-900 tracking-tight">
                        <?= e(setting('landing_rules_title', 'Tata Tertib & Aturan Kos')) ?>
                    </h2>
                    <p class="text-sm text-slate-600 mt-1">
                        <?= e(setting('landing_rules_subtitle', 'Ketentuan utama untuk kenyamanan dan keamanan seluruh penghuni.')) ?>
                    </p>
                </div>
                <a href="<?= url('aturan') ?>" class="self-start sm:self-auto min-h-[44px] inline-flex items-center gap-1.5 text-sm font-bold text-brand-primary hover:underline">
                    <span>Lihat halaman aturan</span>
                    <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php
                $rules = [
                    ['icon' => 'moon', 'title' => setting('landing_rule1_title', 'Jam Tenang & Kunjungan Tamu'), 'desc' => setting('landing_rule1_desc', 'Jam tenang berlaku pukul 22.00 - 06.00 WIB. Tamu diterima di ruang bersama sampai pukul 22.00 WIB.')],
                    ['icon' => 'key-round', 'title' => setting('landing_rule2_title', 'Keamanan & Kunci Akses'), 'desc' => setting('landing_rule2_desc', 'Akses gerbang 24 jam khusus penghuni. Kunci kamar bersifat pribadi dan tidak dipinjamkan.')],
                    ['icon' => 'sparkles', 'title' => setting('landing_rule3_title', 'Kebersihan & Dapur Bersama'), 'desc' => setting('landing_rule3_desc', 'Rapikan kembali dapur dan fasilitas bersama setelah digunakan. Buang sampah di tempat utama.')],
                    ['icon' => 'calendar-check', 'title' => setting('landing_rule4_title', 'Sewa & Pemberitahuan Checkout'), 'desc' => setting('landing_rule4_desc', 'Pembayaran dilakukan sebelum jatuh tempo. Rencana pindah harap dikonfirmasi minimal H-14.')],
                    ['icon' => 'zap', 'title' => setting('landing_rule5_title', 'Penggunaan Listrik & Elektronik'), 'desc' => setting('landing_rule5_desc', 'Matikan AC dan lampu saat meninggalkan kamar. Konfirmasikan alat listrik berdaya tinggi ke pengelola.')],
                    ['icon' => 'ban', 'title' => setting('landing_rule6_title', 'Bebas Asap Rokok & Narkoba'), 'desc' => setting('landing_rule6_desc', 'Seluruh kamar ber-AC bebas asap rokok. Dilarang membawa narkotika, miras, atau melakukan tindakan melanggar hukum.')],
                ];
                foreach ($rules as $i => $rule):
                    $isBan = $i === 5;
                ?>
                    <article class="bg-white border <?= $isBan ? 'border-rose-200' : 'border-slate-200' ?> rounded-2xl p-4 sm:p-5 space-y-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg <?= $isBan ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-brand-primary' ?> flex items-center justify-center shrink-0">
                                <i data-lucide="<?= e($rule['icon']) ?>" class="w-4 h-4" aria-hidden="true"></i>
                            </span>
                            <h3 class="text-sm font-bold text-slate-900"><?= e($rule['title']) ?></h3>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= e($rule['desc']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- SECTION: FAQ -->
        <section id="faq" class="border-t border-slate-200 pt-10 scroll-mt-20">
            <?php
            $bookingHours = (string)setting('booking_duration_hours', '24');
            $faqs = [
                [
                    'q' => 'Apakah harga sewa sudah termasuk WiFi dan air?',
                    'a' => 'Ya, tarif sewa bulanan sudah termasuk akses WiFi fiber, air bersih, dan penggunaan fasilitas bersama (dapur & ruang komunal). Untuk ketentuan listrik atau alat berdaya tinggi, silakan konfirmasi ke pengelola.',
                ],
                [
                    'q' => 'Bagaimana cara booking atau survei kamar?',
                    'a' => 'Pilih kamar yang berstatus Tersedia di denah 3D atau Daftar Kamar, lalu tekan Pesan WA untuk atur jadwal survei atau penguncian unit. Batas konfirmasi pembayaran awal adalah ' . $bookingHours . ' jam setelah pengajuan booking.',
                ],
                [
                    'q' => 'Apa saja syarat dan dokumen untuk mulai sewa?',
                    'a' => 'Cukup siapkan kartu identitas aktif (KTP/SIM/KTM) untuk pendataan penghuni dan kontrak sewa digital. Setelah terverifikasi, Anda mendapat tautan aktivasi akun portal penghuni.',
                ],
                [
                    'q' => 'Apakah tersedia pembayaran transfer bank dan tunai?',
                    'a' => 'Tersedia keduanya. Transfer dilakukan ke rekening resmi ' . setting('bank_name', 'BCA') . ' a.n. ' . setting('bank_account_holder', 'Owner Kos') . ', lalu unggah bukti bayar di portal penghuni untuk verifikasi admin.',
                ],
                [
                    'q' => 'Bagaimana jika ingin memperpanjang sewa atau pindah (checkout)?',
                    'a' => 'Anda bisa mengajukan perpanjangan sewa maupun early checkout langsung dari portal penghuni. Untuk rencana selesai sewa, mohon konfirmasi minimal H-14 sebelum tanggal jatuh tempo berikutnya.',
                ],
                [
                    'q' => 'Bagaimana jika ada kerusakan AC, lampu, atau fasilitas kamar?',
                    'a' => 'Kirim laporan kerusakan disertai foto melalui menu Lapor Kerusakan di portal penghuni agar pengelola dan teknisi bisa segera menindaklanjuti.',
                ],
            ];
            ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-start">
                <div class="lg:col-span-4 space-y-3">
                    <h2 class="fluid-h2 font-extrabold text-slate-900 tracking-tight">Pertanyaan Umum</h2>
                    <p class="text-sm text-slate-600 leading-relaxed">Jawaban singkat seputar booking, pembayaran, fasilitas, dan tinggal di <?= e($bizName) ?>.</p>
                    <a href="<?= e($waGeneralUrl) ?>" target="_blank" rel="noopener" class="min-h-[44px] px-4 rounded-xl bg-white hover:bg-slate-100 border border-slate-300 text-emerald-700 text-xs font-bold inline-flex items-center gap-2 transition-colors">
                        <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
                        <span>Tanya langsung via WA</span>
                    </a>
                </div>

                <div class="lg:col-span-8 bg-white border border-slate-200 rounded-2xl divide-y divide-slate-200 overflow-hidden">
                    <?php foreach ($faqs as $faq): ?>
                        <details class="group">
                            <summary class="min-h-[54px] px-4 sm:px-5 py-3.5 flex items-center justify-between gap-4 cursor-pointer list-none [&::-webkit-details-marker]:hidden font-bold text-sm text-slate-900 hover:bg-slate-50 transition-colors">
                                <span><?= e($faq['q']) ?></span>
                                <span class="w-5 h-5 flex items-center justify-center shrink-0 text-slate-500 transition-transform duration-200 group-open:rotate-180" aria-hidden="true">
                                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                                </span>
                            </summary>
                            <div class="px-4 sm:px-5 pb-4 pt-0.5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                <?= e($faq['a']) ?>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- Sticky Mobile Bottom Bar -->
<div class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white/95 backdrop-blur-sm border-t border-slate-200 px-4 pt-2.5 safe-pb flex items-center justify-between gap-3">
    <div class="min-w-0">
        <div class="text-[11px] font-semibold text-slate-600 truncate"><?= $availableCount ?> kamar tersedia</div>
        <div class="text-sm font-extrabold text-slate-900 tabular-nums">
            <?php if ($minPrice > 0): ?>
                Mulai Rp <?= number_format($minPrice, 0, ',', '.') ?><span class="text-xs font-normal text-slate-600">/bln</span>
            <?php else: ?>
                Cek harga
            <?php endif; ?>
        </div>
    </div>
    <a href="<?= e($waGeneralUrl) ?>" target="_blank" rel="noopener" class="shrink-0 min-h-[44px] px-4 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center gap-1.5">
        <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
        <span>Chat WA</span>
    </a>
</div>

<script>
window.roomsData = Object.assign(window.roomsData || {}, <?= json_encode($homeRoomsJsonMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>);

function filterRoomInventory(filter) {
    const cards = document.querySelectorAll('.room-inventory-card');
    const buttons = document.querySelectorAll('.room-filter-btn');
    const emptyState = document.getElementById('room-filter-empty');

    buttons.forEach(btn => {
        btn.setAttribute('aria-pressed', 'false');
        btn.classList.remove('bg-slate-900', 'text-white', 'border-slate-900', 'font-bold');
        btn.classList.add('bg-white', 'text-slate-700', 'border-slate-300', 'font-semibold');
    });

    const activeBtn = document.getElementById('btn-filter-' + filter);
    if (activeBtn) {
        activeBtn.setAttribute('aria-pressed', 'true');
        activeBtn.classList.add('bg-slate-900', 'text-white', 'border-slate-900', 'font-bold');
        activeBtn.classList.remove('bg-white', 'text-slate-700', 'border-slate-300', 'font-semibold');
    }

    let visible = 0;
    cards.forEach(card => {
        const floor = card.getAttribute('data-floor');
        const status = card.getAttribute('data-status');
        const match = filter === 'all'
            || (filter === 'floor-1' && floor === '1')
            || (filter === 'floor-2' && floor === '2')
            || (filter === 'available' && status === 'available');
        card.style.display = match ? 'flex' : 'none';
        if (match) visible++;
    });

    if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
}
</script>
<?php if ($show3d): ?>
<script>
window.kost3dConfig = <?= json_encode([
    'layout' => $layout3d,
    'modelUrl' => $customModelUrl,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>
<script type="importmap">
{
    "imports": {
        "three": "https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.js",
        "three/addons/": "https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/"
    }
}
</script>
<script type="module">
const stage = document.getElementById('kost-3d-stage');
const loadingEl = document.getElementById('kost-3d-loading');
const fallback = document.getElementById('kost-3d-fallback');
const rooms = Object.values(window.roomsData || {});
const cfg = window.kost3dConfig || { layout: 'row', modelUrl: '' };

function hideLoading() {
    if (loadingEl) loadingEl.classList.add('hidden');
}
function showFallback() {
    hideLoading();
    if (fallback) fallback.classList.remove('hidden');
}

function updateInspector(selectedId) {
    const r = rooms.find(x => x.id === selectedId) || rooms[0];
    if (!r) return;
    const numEl = document.getElementById('diorama-room-num');
    const stEl = document.getElementById('diorama-room-status');
    const metaEl = document.getElementById('diorama-room-meta');
    if (numEl) numEl.textContent = 'Kamar ' + r.room_number;
    if (stEl) {
        stEl.textContent = r.is_available ? 'Tersedia' : 'Terisi';
        stEl.className = r.is_available
            ? 'px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-700 text-white'
            : 'px-2 py-0.5 rounded text-[10px] font-bold bg-slate-700 text-slate-200';
    }
    if (metaEl) metaEl.textContent = r.name + ' · Lantai ' + r.floor + ' · ' + r.price_formatted + '/bln';
}

let activeSelectedId = rooms.length ? (rooms.find(r => r.is_available) || rooms[0]).id : null;
window.openSelectedDioramaRoom = function() {
    if (activeSelectedId && typeof openRoomDetailModal === 'function') {
        openRoomDetailModal(activeSelectedId);
    }
};
window.setBuildingFloor = window.setBuildingFloor || function() {};
window.nudgeBuilding = window.nudgeBuilding || function() {};
window.resetBuildingCamera = window.resetBuildingCamera || function() {};

if (stage && rooms.length) {
    (async () => {
        try {
            const [THREE, { OrbitControls }] = await Promise.all([
                import('three'),
                import('three/addons/controls/OrbitControls.js'),
            ]);
            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
            renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;
            renderer.toneMapping = THREE.ACESFilmicToneMapping;
            renderer.toneMappingExposure = 1.06;
            stage.appendChild(renderer.domElement);

            // Soft daylight sky backdrop
            const skyCanvas = document.createElement('canvas');
            skyCanvas.width = 4;
            skyCanvas.height = 256;
            const sctx = skyCanvas.getContext('2d');
            const grad = sctx.createLinearGradient(0, 0, 0, 256);
            grad.addColorStop(0, '#93c5fd');
            grad.addColorStop(0.55, '#dbeafe');
            grad.addColorStop(1, '#f1f5f9');
            sctx.fillStyle = grad;
            sctx.fillRect(0, 0, 4, 256);
            const skyTex = new THREE.CanvasTexture(skyCanvas);
            skyTex.colorSpace = THREE.SRGBColorSpace;

            const scene = new THREE.Scene();
            scene.background = skyTex;
            scene.fog = new THREE.Fog(0xe2e8f0, 24, 64);

            const camera = new THREE.PerspectiveCamera(36, 16 / 9, 0.1, 120);
            const controls = new OrbitControls(camera, renderer.domElement);
            controls.enableDamping = !reduceMotion;
            controls.dampingFactor = 0.06;
            controls.enablePan = false;
            controls.minPolarAngle = 0.18;
            controls.maxPolarAngle = Math.PI * 0.475;

            const hemi = new THREE.HemisphereLight(0xf0f9ff, 0x64748b, 1.0);
            scene.add(hemi);
            const sun = new THREE.DirectionalLight(0xfff7ed, 2.05);
            sun.castShadow = true;
            sun.shadow.mapSize.set(1024, 1024);
            sun.shadow.camera.near = 1;
            sun.shadow.camera.far = 55;
            sun.shadow.bias = -0.0005;
            sun.shadow.normalBias = 0.03;
            scene.add(sun);
            const fill = new THREE.DirectionalLight(0xbfdbfe, 0.55);
            fill.position.set(-10, 8, -10);
            scene.add(fill);

            const mat = {
                plinth: new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.9, metalness: 0.05 }),
                concrete: new THREE.MeshStandardMaterial({ color: 0xd6d3cd, roughness: 0.88, metalness: 0.02 }),
                concreteDark: new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.85, metalness: 0.05 }),
                paver: new THREE.MeshStandardMaterial({ color: 0xbcb8b1, roughness: 0.92 }),
                grass: new THREE.MeshStandardMaterial({ color: 0x5c8d58, roughness: 0.95 }),
                wall: new THREE.MeshStandardMaterial({ color: 0xf5f2eb, roughness: 0.86, metalness: 0.01 }),
                wood: new THREE.MeshStandardMaterial({ color: 0x8b5a2b, roughness: 0.72 }),
                roofWood: new THREE.MeshStandardMaterial({ color: 0x8b5a2b, roughness: 0.72 }),
                woodLight: new THREE.MeshStandardMaterial({ color: 0xb07d4b, roughness: 0.74 }),
                steel: new THREE.MeshStandardMaterial({ color: 0x1f2937, roughness: 0.4, metalness: 0.65 }),
                roof: new THREE.MeshStandardMaterial({ color: 0x263344, roughness: 0.58, metalness: 0.28 }),
                glassRail: new THREE.MeshStandardMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.36, roughness: 0.12, metalness: 0.08 }),
                acBox: new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.5, metalness: 0.1 }),
                acGrille: new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.7 }),
                trunk: new THREE.MeshStandardMaterial({ color: 0x6b4423, roughness: 0.92 }),
                leafA: new THREE.MeshStandardMaterial({ color: 0x3f7d4c, roughness: 0.88 }),
                leafB: new THREE.MeshStandardMaterial({ color: 0x4f9458, roughness: 0.86 }),
                lampGlow: new THREE.MeshStandardMaterial({ color: 0xfef3c7, emissive: 0xf59e0b, emissiveIntensity: 0.7, roughness: 0.3 }),
            };

            function box(w, h, d, material, x = 0, y = 0, z = 0, cast = true, receive = true) {
                const m = new THREE.Mesh(new THREE.BoxGeometry(w, h, d), material);
                m.position.set(x, y, z);
                m.castShadow = cast;
                m.receiveShadow = receive;
                return m;
            }

            const roomEntries = [];
            const pickTargets = [];
            const occluderTargets = [];
            const roofFadeMats = [];
            const upperSlabs = [];
            let roofCurOp = 1;
            const floorGroups = {};
            const roofGroup = new THREE.Group();
            const buildingRoot = new THREE.Group();
            const siteGroup = new THREE.Group();
            scene.add(siteGroup);
            scene.add(buildingRoot);
            buildingRoot.add(roofGroup);

            function makeLabelSprite(text, bgHex) {
                const c = document.createElement('canvas');
                c.width = 160;
                c.height = 68;
                const ctx = c.getContext('2d');
                ctx.fillStyle = bgHex;
                ctx.beginPath();
                ctx.roundRect(10, 10, 140, 48, 24);
                ctx.fill();
                ctx.lineWidth = 4;
                ctx.strokeStyle = 'rgba(255,255,255,0.92)';
                ctx.stroke();
                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 28px "Plus Jakarta Sans", system-ui, sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(text, 80, 35);
                const tex = new THREE.CanvasTexture(c);
                tex.colorSpace = THREE.SRGBColorSpace;
                const sp = new THREE.Sprite(new THREE.SpriteMaterial({ map: tex, transparent: true, depthTest: false }));
                sp.scale.set(0.82, 0.35, 1);
                sp.renderOrder = 10;
                return { sprite: sp, ctx, tex };
            }

            const roomW = 1.62;
            const roomH = 1.56;
            const roomD = 2.02;
            const stepX = roomW + 0.08;
            const slabH = 0.2;

            function buildRoomModule(rm, x, yBase, z, rotY, parentGroup) {
                const g = new THREE.Group();
                g.position.set(x, yBase, z);
                g.rotation.y = rotY;

                const body = box(roomW, roomH, roomD, mat.wall, 0, roomH / 2, 0);
                body.userData.roomId = rm.id;
                g.add(body);
                pickTargets.push(body);
                g.add(box(roomW + 0.02, 0.14, roomD + 0.02, mat.concreteDark, 0, 0.07, 0));

                const statusMat = new THREE.MeshStandardMaterial({
                    color: rm.is_available ? 0x10b981 : 0x64748b,
                    roughness: 0.35,
                    emissive: rm.is_available ? 0x059669 : 0x1e293b,
                    emissiveIntensity: 0.25,
                });
                g.add(box(roomW - 0.12, 0.09, 0.06, statusMat, 0, roomH - 0.12, roomD / 2 + 0.03));

                const doorFrame = box(0.48, 1.02, 0.05, mat.steel, -0.44, 0.54, roomD / 2 + 0.025);
                const doorPanel = box(0.4, 0.96, 0.06, mat.wood, -0.44, 0.52, roomD / 2 + 0.035);
                doorPanel.userData.roomId = rm.id;
                g.add(doorFrame, doorPanel, box(0.04, 0.04, 0.05, mat.concreteDark, -0.3, 0.5, roomD / 2 + 0.07, false, false));
                pickTargets.push(doorPanel);

                const winFrame = box(0.68, 0.66, 0.06, mat.steel, 0.34, 0.88, roomD / 2 + 0.025);
                const winGlassMat = new THREE.MeshStandardMaterial({
                    color: rm.is_available ? 0x7dd3fc : 0xfde68a,
                    emissive: rm.is_available ? 0x0284c7 : 0xd97706,
                    emissiveIntensity: rm.is_available ? 0.22 : 0.42,
                    roughness: 0.15,
                    metalness: 0.18,
                });
                const winGlass = box(0.58, 0.56, 0.05, winGlassMat, 0.34, 0.88, roomD / 2 + 0.04, false, false);
                winGlass.userData.roomId = rm.id;
                g.add(winFrame, winGlass, box(0.03, 0.58, 0.06, mat.steel, 0.34, 0.88, roomD / 2 + 0.055, false, false));
                pickTargets.push(winGlass);
                g.add(box(0.74, 0.05, 0.12, mat.concreteDark, 0.34, 0.54, roomD / 2 + 0.06));
                g.add(box(0.32, 0.22, 0.14, mat.acBox, 0.52, 0.28, roomD / 2 + 0.08));
                g.add(box(0.14, 0.14, 0.03, mat.acGrille, 0.47, 0.28, roomD / 2 + 0.15, false, false));

                const hlMat = new THREE.MeshBasicMaterial({ color: 0xea580c });
                const hlGroup = new THREE.Group();
                const t = 0.055;
                hlGroup.add(box(roomW + 0.06, t, 0.07, hlMat, 0, roomH - 0.02, roomD / 2 + 0.07, false, false));
                hlGroup.add(box(roomW + 0.06, t, 0.07, hlMat, 0, 0.04, roomD / 2 + 0.07, false, false));
                hlGroup.add(box(t, roomH + 0.02, 0.07, hlMat, -roomW / 2 - 0.02, roomH / 2, roomD / 2 + 0.07, false, false));
                hlGroup.add(box(t, roomH + 0.02, 0.07, hlMat, roomW / 2 + 0.02, roomH / 2, roomD / 2 + 0.07, false, false));
                hlGroup.visible = false;
                g.add(hlGroup);

                g.add(box(0.06, roomH - 0.08, 0.42, mat.woodLight, roomW / 2 + 0.04, roomH / 2, roomD / 2 + 0.18));

                const labelObj = makeLabelSprite(rm.room_number, rm.is_available ? '#059669' : '#475569');
                labelObj.sprite.position.set(0, roomH + 0.16, roomD / 2 + 0.15);
                g.add(labelObj.sprite);

                parentGroup.add(g);

                // Clone shared materials once per room so the whole room fades cleanly as one unit; keep statusMat direct so refreshSelection() updates it
                const fadeMats = [statusMat];
                const matCache = new Map([[statusMat, statusMat]]);
                g.traverse(obj => {
                    if (!obj.isMesh || hlGroup.children.includes(obj)) return;
                    if (!matCache.has(obj.material)) {
                        const cloned = obj.material.clone();
                        matCache.set(obj.material, cloned);
                        fadeMats.push(cloned);
                    }
                    obj.material = matCache.get(obj.material);
                });

                const entry = { rm, group: g, body, statusMat, hlGroup, labelObj, fadeMats, curOp: 1 };
                body.userData.roomEntry = entry;
                occluderTargets.push(body);
                roomEntries.push(entry);
            }

            // Compute room coordinates for any preset & room count
            function computeSlots(count, layout) {
                const slots = [];
                if (layout === 'corridor') {
                    // Face-to-face inward across a wide central hallway/courtyard
                    const hallHalf = 1.65;
                    const offsetZ = hallHalf + roomD / 2;
                    const backCount = Math.ceil(count / 2);
                    const frontCount = count - backCount;
                    const halfSpan = ((Math.max(backCount, frontCount) - 1) * stepX) / 2;
                    for (let i = 0; i < backCount; i++) {
                        slots.push({ x: -halfSpan + i * stepX, z: -offsetZ, rotY: 0 });
                    }
                    for (let i = 0; i < frontCount; i++) {
                        slots.push({ x: -halfSpan + i * stepX, z: offsetZ, rotY: Math.PI });
                    }
                } else if (layout === 'l_shape') {
                    const mainCount = Math.max(1, Math.ceil(count * 0.62));
                    const wingCount = count - mainCount;
                    const startX = -((mainCount - 1) * stepX) / 2;
                    const backZ = -1.6;
                    for (let i = 0; i < mainCount; i++) {
                        slots.push({ x: startX + i * stepX, z: backZ, rotY: 0 });
                    }
                    const backRightEdge = startX + (mainCount - 1) * stepX + roomW / 2;
                    const backFrontEdge = backZ + roomD / 2;
                    const wingX = backRightEdge - roomD / 2;
                    const wingStartZ = backFrontEdge + 0.08 + roomW / 2;
                    for (let j = 0; j < wingCount; j++) {
                        slots.push({ x: wingX, z: wingStartZ + j * stepX, rotY: -Math.PI / 2 });
                    }
                } else if (layout === 'u_shape') {
                    const backCount = Math.max(1, Math.ceil(count * 0.45));
                    const rem = count - backCount;
                    const leftCount = Math.ceil(rem / 2);
                    const rightCount = rem - leftCount;
                    const backZ = -1.85;
                    const startX = -((backCount - 1) * stepX) / 2;
                    for (let i = 0; i < backCount; i++) {
                        slots.push({ x: startX + i * stepX, z: backZ, rotY: 0 });
                    }
                    // Inner courtyard width guarantees left & right wings never collide with each other or back wing
                    const courtyardW = Math.max(backCount * stepX + 0.08, 3.4);
                    const backFrontEdge = backZ + roomD / 2;
                    const wingStartZ = backFrontEdge + 0.08 + roomW / 2;
                    const lx = -courtyardW / 2 - roomD / 2;
                    const rx = courtyardW / 2 + roomD / 2;
                    for (let j = 0; j < leftCount; j++) {
                        slots.push({ x: lx, z: wingStartZ + j * stepX, rotY: Math.PI / 2 });
                    }
                    for (let j = 0; j < rightCount; j++) {
                        slots.push({ x: rx, z: wingStartZ + j * stepX, rotY: -Math.PI / 2 });
                    }
                } else {
                    // Default 'row' (I-shape): single row, wraps gracefully if > 6 rooms on 1 floor
                    const cols = Math.min(6, Math.max(1, count));
                    const startX = -((cols - 1) * stepX) / 2;
                    for (let i = 0; i < count; i++) {
                        const col = i % cols;
                        const row = Math.floor(i / cols);
                        slots.push({ x: startX + col * stepX, z: -0.25 - row * (roomD + 1.05), rotY: 0 });
                    }
                }
                return slots;
            }

            function buildProcedural() {
                const byFloor = new Map();
                rooms.forEach(r => {
                    const f = Number(r.floor) || 1;
                    if (!byFloor.has(f)) byFloor.set(f, []);
                    byFloor.get(f).push(r);
                });
                const sortedFloors = Array.from(byFloor.keys()).sort((a, b) => a - b);

                // Compute global footprint bounds across all floors so slabs, roof & site always fit!
                let minX = Infinity, maxX = -Infinity, minZ = Infinity, maxZ = -Infinity;
                const floorSlots = {};
                sortedFloors.forEach(fn => {
                    const list = byFloor.get(fn);
                    const slots = computeSlots(list.length, cfg.layout);
                    floorSlots[fn] = slots;
                    slots.forEach(s => {
                        const halfX = Math.abs(Math.sin(s.rotY)) > 0.5 ? roomD / 2 : roomW / 2;
                        const halfZ = Math.abs(Math.sin(s.rotY)) > 0.5 ? roomW / 2 : roomD / 2;
                        minX = Math.min(minX, s.x - halfX);
                        maxX = Math.max(maxX, s.x + halfX);
                        minZ = Math.min(minZ, s.z - halfZ);
                        maxZ = Math.max(maxZ, s.z + halfZ);
                    });
                });

                const bldgW = Math.max(3.6, maxX - minX + 1.25);
                const bldgD = Math.max(3.2, maxZ - minZ + 1.55);
                const centerX = (minX + maxX) / 2;
                const centerZ = (minZ + maxZ) / 2 + (cfg.layout === 'row' ? 0.35 : 0);

                sortedFloors.forEach((fn, fIdx) => {
                    const fg = new THREE.Group();
                    floorGroups[fn] = fg;
                    buildingRoot.add(fg);

                    const yBase = 0.22 + fIdx * (roomH + slabH);
                    // Continuous floor slab scaled to exact building footprint (upper slabs can fade when blocking a lower room)
                    const slabMat = (fIdx === 0 ? mat.concreteDark : mat.concrete).clone();
                    const slabMesh = box(bldgW, slabH, bldgD, slabMat, centerX, yBase - slabH / 2, centerZ, true, true);
                    fg.add(slabMesh);
                    if (fIdx > 0) {
                        const slabEntry = { mesh: slabMesh, mat: slabMat, curOp: 1, floorNum: fn };
                        slabMesh.userData.slabEntry = slabEntry;
                        upperSlabs.push(slabEntry);
                        occluderTargets.push(slabMesh);
                    }

                    // Rooms on this floor
                    const list = byFloor.get(fn);
                    const slots = floorSlots[fn];
                    list.forEach((rm, idx) => {
                        const s = slots[idx];
                        buildRoomModule(rm, s.x, yBase, s.z, s.rotY, fg);
                    });

                    // Columns for ground-to-upper slab support
                    if (fIdx < sortedFloors.length - 1) {
                        const colsX = [centerX - bldgW / 2 + 0.25, centerX, centerX + bldgW / 2 - 0.25];
                        colsX.forEach(cx => {
                            fg.add(box(0.11, roomH, 0.11, mat.steel, cx, yBase + roomH / 2, centerZ + bldgD / 2 - 0.22));
                        });
                    }

                    // Upper-floor glass balcony railing on front edge (full width to meet stair landing cleanly)
                    if (fIdx > 0) {
                        const railW = bldgW;
                        const railZ = centerZ + bldgD / 2 - 0.08;
                        fg.add(box(railW, 0.56, 0.04, mat.glassRail, centerX, yBase + 0.28, railZ, false, false));
                        fg.add(box(railW + 0.04, 0.06, 0.08, mat.steel, centerX, yBase + 0.58, railZ));
                        const posts = Math.max(3, Math.ceil(railW / 2.2));
                        for (let p = 0; p <= posts; p++) {
                            const px = centerX - railW / 2 + (railW / posts) * p;
                            fg.add(box(0.06, 0.6, 0.06, mat.steel, px, yBase + 0.3, railZ));
                        }
                    }

                    // Exterior side staircase: for 'corridor' align top landing to center hallway; otherwise flush to front balcony
                    if (fIdx > 0) {
                        const stairW = 0.86;
                        const stairX = centerX + bldgW / 2 + stairW / 2;
                        const prevY = 0.22 + (fIdx - 1) * (roomH + slabH);
                        const rise = roomH + slabH;
                        const steps = 8;
                        const isCorridor = cfg.layout === 'corridor';
                        const landingD = isCorridor ? 3.3 : 0.82;
                        const zStart = isCorridor ? (centerZ - bldgD / 2 + 0.3) : (centerZ - bldgD / 2 + 0.35);
                        const zEnd = isCorridor ? (centerZ - landingD / 2) : (centerZ + bldgD / 2 - landingD);
                        const run = Math.max(1.2, zEnd - zStart);
                        const stepD = run / steps;
                        const stepH = rise / steps;

                        // Solid base pad under stairs resting on the site concrete
                        fg.add(box(stairW + 0.12, slabH, bldgD, mat.concreteDark, stairX, prevY - slabH / 2, centerZ, true, true));

                        for (let i = 0; i < steps; i++) {
                            const h = stepH * (i + 1);
                            const sz = zStart + stepD * (i + 0.5);
                            fg.add(box(stairW, h, stepD + 0.02, mat.concreteDark, stairX, prevY + h / 2, sz));
                        }

                        // Top landing pad flush with upper floor slab (center hallway for corridor, front edge otherwise)
                        const landZ = zEnd + landingD / 2;
                        fg.add(box(stairW, slabH, landingD, mat.concrete, stairX, yBase - slabH / 2, landZ));
                        fg.add(box(0.1, rise - slabH, 0.1, mat.steel, stairX + stairW / 2 - 0.08, prevY + (rise - slabH) / 2, landZ + landingD / 2 - 0.08));

                        // Outer handrail from bottom post (back) to top post (landing entry)
                        const railZ = isCorridor ? (landZ + landingD / 2 - 0.05) : (centerZ + bldgD / 2 - 0.08);
                        const railX = stairX + stairW / 2 - 0.05;
                        const p1 = new THREE.Vector3(railX, prevY + 0.58, zStart);
                        const p2 = new THREE.Vector3(railX, yBase + 0.58, zEnd);
                        const dir = new THREE.Vector3().subVectors(p2, p1);
                        const railMesh = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.06, dir.length()), mat.steel);
                        railMesh.position.copy(p1).addScaledVector(dir, 0.5);
                        railMesh.quaternion.setFromUnitVectors(new THREE.Vector3(0, 0, 1), dir.clone().normalize());
                        railMesh.castShadow = true;
                        fg.add(railMesh);

                        // Vertical posts + matching glass & top rail wrapping landing pad continuously
                        const sideLen = railZ - zEnd;
                        fg.add(box(0.06, 0.6, 0.06, mat.steel, railX, prevY + 0.3, zStart));
                        fg.add(box(0.06, 0.6, 0.06, mat.steel, railX, yBase + 0.3, zEnd));
                        fg.add(box(0.06, 0.6, 0.06, mat.steel, railX, yBase + 0.3, railZ));
                        fg.add(box(0.04, 0.56, sideLen, mat.glassRail, railX, yBase + 0.28, zEnd + sideLen / 2, false, false));
                        fg.add(box(0.06, 0.06, sideLen + 0.04, mat.steel, railX, yBase + 0.58, zEnd + sideLen / 2));
                        fg.add(box(stairW, 0.56, 0.04, mat.glassRail, stairX, yBase + 0.28, railZ, false, false));
                        fg.add(box(stairW + 0.04, 0.06, 0.08, mat.steel, stairX, yBase + 0.58, railZ));

                        // Corridor left-end balcony safety rail
                        if (isCorridor) {
                            const leftX = centerX - bldgW / 2 + 0.08;
                            fg.add(box(0.04, 0.56, landingD, mat.glassRail, leftX, yBase + 0.28, centerZ, false, false));
                            fg.add(box(0.06, 0.06, landingD + 0.04, mat.steel, leftX, yBase + 0.58, centerZ));
                        }
                    }
                });

                // Clean flat modern-tropical cantilevered roof with raised parapet (no clipping or floating rooftop clutter)
                const topY = 0.22 + sortedFloors.length * (roomH + slabH);
                const roofW = bldgW + 0.9;
                const roofD = bldgD + 0.9;
                // Warm wood soffit underside
                roofGroup.add(box(roofW - 0.16, 0.1, roofD - 0.16, mat.roofWood, centerX, topY - 0.05, centerZ, true, true));
                // Main flat roof slab flush on top of soffit
                roofGroup.add(box(roofW, 0.16, roofD, mat.roof, centerX, topY + 0.08, centerZ, true, true));
                // Subtle raised parapet fascia around all 4 edges
                const parH = 0.18;
                const parT = 0.12;
                const parY = topY + 0.16 + parH / 2;
                roofGroup.add(box(roofW, parH, parT, mat.steel, centerX, parY, centerZ + roofD / 2 - parT / 2));
                roofGroup.add(box(roofW, parH, parT, mat.steel, centerX, parY, centerZ - roofD / 2 + parT / 2));
                roofGroup.add(box(parT, parH, roofD - parT * 2, mat.steel, centerX - roofW / 2 + parT / 2, parY, centerZ));
                roofGroup.add(box(parT, parH, roofD - parT * 2, mat.steel, centerX + roofW / 2 - parT / 2, parY, centerZ));

                // Prepare roof materials for sightline fade when blocking selected room
                const roofMatCache = new Map();
                roofGroup.traverse(obj => {
                    if (!obj.isMesh) return;
                    if (!roofMatCache.has(obj.material)) {
                        const cloned = obj.material.clone();
                        roofMatCache.set(obj.material, cloned);
                        roofFadeMats.push(cloned);
                    }
                    obj.material = roofMatCache.get(obj.material);
                    obj.userData.isRoof = true;
                    occluderTargets.push(obj);
                });

                // Auto-sized site plinth, grass, trees, pergola, and bollard lamps
                const siteW = bldgW + 5.0;
                const siteD = bldgD + 4.4;
                siteGroup.add(box(siteW + 0.6, 0.36, siteD + 0.6, mat.plinth, centerX + 0.2, -0.34, centerZ, false, true));
                siteGroup.add(box(siteW, 0.18, siteD, mat.concrete, centerX + 0.2, -0.07, centerZ, false, true));
                siteGroup.add(box(siteW - 0.6, 0.07, 1.35, mat.grass, centerX + 0.2, 0.05, centerZ + siteD / 2 - 0.9, false, true));
                siteGroup.add(box(siteW - 0.6, 0.07, 1.2, mat.grass, centerX + 0.2, 0.05, centerZ - siteD / 2 + 0.85, false, true));

                const stepCount = Math.min(8, Math.max(4, Math.round(bldgW / 1.1)));
                for (let i = 0; i < stepCount; i++) {
                    siteGroup.add(box(0.8, 0.05, 0.4, mat.paver, centerX - bldgW / 2 + 0.6 + i * ((bldgW - 0.6) / Math.max(1, stepCount - 1)), 0.06, centerZ + bldgD / 2 + 0.75, false, true));
                }

                // Stylized trees at corners
                function addTree(x, z, scale = 1) {
                    const t = new THREE.Group();
                    const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.08 * scale, 0.13 * scale, 0.9 * scale, 7), mat.trunk);
                    trunk.position.y = 0.45 * scale;
                    trunk.castShadow = true;
                    t.add(trunk);
                    const c1 = new THREE.Mesh(new THREE.DodecahedronGeometry(0.46 * scale, 1), mat.leafA);
                    c1.position.set(0, 1.02 * scale, 0);
                    c1.castShadow = true;
                    const c2 = new THREE.Mesh(new THREE.DodecahedronGeometry(0.32 * scale, 1), mat.leafB);
                    c2.position.set(0.24 * scale, 1.24 * scale, 0.12 * scale);
                    c2.castShadow = true;
                    t.add(c1, c2);
                    t.position.set(x, 0.06, z);
                    siteGroup.add(t);
                }
                addTree(centerX - siteW / 2 + 0.95, centerZ - siteD / 2 + 0.95, 1.1);
                addTree(centerX + siteW / 2 - 0.65, centerZ - siteD / 2 + 0.95, 1.0);
                addTree(centerX + siteW / 2 - 0.65, centerZ + siteD / 2 - 0.95, 0.85);

                // Bollard lamps
                [-bldgW * 0.35, 0, bldgW * 0.35].forEach(ox => {
                    siteGroup.add(box(0.08, 0.34, 0.08, mat.steel, centerX + ox, 0.22, centerZ + bldgD / 2 + 1.15));
                    siteGroup.add(box(0.09, 0.07, 0.09, mat.lampGlow, centerX + ox, 0.41, centerZ + bldgD / 2 + 1.15, false, false));
                });

                // Fit camera & shadow frustum tightly to generated building bounds
                const box3 = new THREE.Box3().setFromObject(buildingRoot);
                const size = new THREE.Vector3();
                const center = new THREE.Vector3();
                box3.getSize(size);
                box3.getCenter(center);

                const radius = Math.max(size.x, size.y, size.z) * 0.85;
                sun.position.set(center.x + radius * 1.1, center.y + radius * 1.45, center.z + radius * 0.95);
                const sBound = Math.max(8, radius * 1.35);
                sun.shadow.camera.left = -sBound;
                sun.shadow.camera.right = sBound;
                sun.shadow.camera.top = sBound;
                sun.shadow.camera.bottom = -sBound;
                sun.shadow.camera.updateProjectionMatrix();

                return { center, dist: Math.max(8.5, radius * 2.05) };
            }

            // Optional custom GLB/GLTF loader (falls back to procedural on error)
            async function loadCustomModel(url) {
                const { GLTFLoader } = await import('three/addons/loaders/GLTFLoader.js');
                const loader = new GLTFLoader();
                const gltf = await loader.loadAsync(url);
                const model = gltf.scene;

                const box3 = new THREE.Box3().setFromObject(model);
                const size = new THREE.Vector3();
                const center = new THREE.Vector3();
                box3.getSize(size);
                box3.getCenter(center);
                const maxDim = Math.max(size.x, size.y, size.z) || 1;
                const scale = 8 / maxDim;
                model.scale.setScalar(scale);
                model.position.sub(center.multiplyScalar(scale));
                model.position.y += (size.y * scale) / 2;

                model.traverse(obj => {
                    if (!obj.isMesh) return;
                    obj.castShadow = true;
                    obj.receiveShadow = true;
                    const nm = (obj.name || '').toLowerCase();
                    const matched = rooms.find(r => {
                        const rn = String(r.room_number).toLowerCase();
                        return nm === 'room_' + rn || nm === 'kamar_' + rn || nm === rn || nm.includes('room_' + rn);
                    });
                    if (matched) {
                        obj.userData.roomId = matched.id;
                        obj.material = obj.material.clone();
                        pickTargets.push(obj);
                        roomEntries.push({ rm: matched, mesh: obj });
                    }
                });

                buildingRoot.add(model);
                siteGroup.add(box(12, 0.25, 10, mat.plinth, 0, -0.14, 0, false, true));
                sun.position.set(10, 14, 9);
                return { center: new THREE.Vector3(0, 1.4, 0), dist: 12 };
            }

            let viewMeta;
            let usingCustom = false;
            if (cfg.modelUrl) {
                try {
                    viewMeta = await loadCustomModel(cfg.modelUrl);
                    usingCustom = true;
                } catch (e) {
                    console.warn('Custom GLB gagal dimuat, pakai layout otomatis:', e);
                    buildingRoot.clear();
                    siteGroup.clear();
                    pickTargets.length = 0;
                    roomEntries.length = 0;
                    viewMeta = buildProcedural();
                }
            } else {
                viewMeta = buildProcedural();
            }

            const defaultTarget = viewMeta.center.clone();
            const isCorridorView = cfg.layout === 'corridor';
            const defaultCamPos = new THREE.Vector3(
                defaultTarget.x + viewMeta.dist * (isCorridorView ? 0.88 : 0.62),
                defaultTarget.y + viewMeta.dist * (isCorridorView ? 0.68 : 0.44),
                defaultTarget.z + viewMeta.dist * (isCorridorView ? 0.68 : 0.78)
            );
            camera.position.copy(defaultCamPos);
            controls.target.copy(defaultTarget);
            controls.minDistance = Math.max(3.2, viewMeta.dist * 0.32);
            controls.maxDistance = viewMeta.dist * 2.4;
            controls.update();

            function refreshSelection() {
                roomEntries.forEach(entry => {
                    const isSel = entry.rm.id === activeSelectedId;
                    if (entry.mesh) {
                        entry.mesh.material.color.setHex(isSel ? 0xea580c : (entry.rm.is_available ? 0x10b981 : 0x64748b));
                        return;
                    }
                    entry.hlGroup.visible = isSel;
                    entry.statusMat.color.setHex(isSel ? 0xea580c : (entry.rm.is_available ? 0x10b981 : 0x64748b));
                    entry.statusMat.emissive.setHex(isSel ? 0xc2410c : (entry.rm.is_available ? 0x059669 : 0x1e293b));
                    entry.statusMat.emissiveIntensity = isSel ? 0.5 : 0.25;
                    const ctx = entry.labelObj.ctx;
                    ctx.clearRect(0, 0, 160, 68);
                    ctx.fillStyle = isSel ? '#ea580c' : (entry.rm.is_available ? '#059669' : '#475569');
                    ctx.beginPath();
                    ctx.roundRect(10, 10, 140, 48, 24);
                    ctx.fill();
                    ctx.lineWidth = isSel ? 5 : 3.5;
                    ctx.strokeStyle = 'rgba(255,255,255,0.95)';
                    ctx.stroke();
                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 28px "Plus Jakarta Sans", system-ui, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(entry.rm.room_number, 80, 35);
                    entry.labelObj.tex.needsUpdate = true;
                });
                updateInspector(activeSelectedId);
            }

            let desiredCamPos = null;
            let desiredTarget = null;
            function moveCamera(pos, tgt) {
                if (reduceMotion) {
                    camera.position.copy(pos);
                    controls.target.copy(tgt);
                    controls.update();
                } else {
                    desiredCamPos = pos.clone();
                    desiredTarget = tgt.clone();
                }
            }

            window.setBuildingFloor = function(mode) {
                document.querySelectorAll('.bldg-floor-btn').forEach(b => {
                    const active = b.getAttribute('data-floor-mode') === String(mode);
                    b.className = active
                        ? 'bldg-floor-btn shrink-0 min-h-[36px] px-3 rounded-lg text-xs font-bold bg-white text-slate-900'
                        : 'bldg-floor-btn shrink-0 min-h-[36px] px-3 rounded-lg text-xs font-semibold bg-slate-800 text-slate-200 hover:bg-slate-700';
                });
                if (usingCustom) {
                    moveCamera(defaultCamPos, defaultTarget);
                    return;
                }
                const targetFloor = mode === 'all' ? null : Number(mode);
                Object.keys(floorGroups).forEach(k => {
                    const fn = Number(k);
                    floorGroups[k].visible = targetFloor === null || fn <= targetFloor;
                });
                roofGroup.visible = targetFloor === null;
                if (targetFloor === null) {
                    moveCamera(defaultCamPos, defaultTarget);
                } else {
                    const yFocus = 0.22 + (targetFloor - 1) * (roomH + slabH) + roomH * 0.5;
                    const tgt = new THREE.Vector3(defaultTarget.x, yFocus, defaultTarget.z);
                    moveCamera(new THREE.Vector3(tgt.x + viewMeta.dist * 0.48, yFocus + viewMeta.dist * 0.45, tgt.z + viewMeta.dist * 0.62), tgt);
                }
            };

            window.nudgeBuilding = function(delta) {
                const offset = camera.position.clone().sub(controls.target);
                offset.applyAxisAngle(new THREE.Vector3(0, 1, 0), delta);
                moveCamera(controls.target.clone().add(offset), controls.target);
            };

            window.resetBuildingCamera = function() {
                window.setBuildingFloor('all');
            };

            const raycaster = new THREE.Raycaster();
            const pointer = new THREE.Vector2();
            let downX = 0, downY = 0;

            function getHitRoomId(clientX, clientY) {
                const rect = renderer.domElement.getBoundingClientRect();
                pointer.x = ((clientX - rect.left) / rect.width) * 2 - 1;
                pointer.y = -((clientY - rect.top) / rect.height) * 2 + 1;
                raycaster.setFromCamera(pointer, camera);
                const visibleTargets = pickTargets.filter(obj => {
                    let p = obj;
                    while (p) { if (!p.visible) return false; p = p.parent; }
                    return true;
                });
                const hits = raycaster.intersectObjects(visibleTargets, false);
                return hits.length ? hits[0].object.userData.roomId : null;
            }

            renderer.domElement.addEventListener('pointerdown', (e) => {
                downX = e.clientX;
                downY = e.clientY;
                desiredCamPos = null;
                desiredTarget = null;
            });
            renderer.domElement.addEventListener('pointermove', (e) => {
                renderer.domElement.style.cursor = getHitRoomId(e.clientX, e.clientY) ? 'pointer' : 'grab';
            });
            renderer.domElement.addEventListener('pointerup', (e) => {
                if (Math.hypot(e.clientX - downX, e.clientY - downY) > 6) return;
                const hit = getHitRoomId(e.clientX, e.clientY);
                if (hit) {
                    activeSelectedId = hit;
                    refreshSelection();
                }
            });

            function resize() {
                const w = Math.max(240, stage.clientWidth);
                const h = Math.max(160, stage.clientHeight);
                camera.aspect = w / h;
                camera.updateProjectionMatrix();
                renderer.setSize(w, h, false);
            }
            renderer.domElement.style.width = '100%';
            renderer.domElement.style.height = '100%';
            renderer.domElement.style.display = 'block';
            resize();
            if (typeof ResizeObserver !== 'undefined') {
                new ResizeObserver(resize).observe(stage);
            } else {
                window.addEventListener('resize', resize);
            }

            refreshSelection();
            renderer.render(scene, camera);
            hideLoading();

            const occRay = new THREE.Raycaster();
            const occDir = new THREE.Vector3();
            const selCenter = new THREE.Vector3();

            function animate() {
                requestAnimationFrame(animate);
                if (desiredCamPos && desiredTarget) {
                    camera.position.lerp(desiredCamPos, 0.1);
                    controls.target.lerp(desiredTarget, 0.1);
                    if (camera.position.distanceTo(desiredCamPos) < 0.05) {
                        desiredCamPos = null;
                        desiredTarget = null;
                    }
                }
                controls.update();

                // Multi-point line-of-sight fade: active only when zoomed in closer so default hero view stays 100% solid
                if (!usingCustom && activeSelectedId) {
                    const selEntry = roomEntries.find(e => e.rm.id === activeSelectedId);
                    const blockedRooms = new Set();
                    const blockedSlabs = new Set();
                    let roofBlocked = false;
                    const isZoomedIn = camera.position.distanceTo(controls.target) < viewMeta.dist * 0.85;

                    if (isZoomedIn && selEntry && selEntry.body) {
                        selEntry.body.getWorldPosition(selCenter);
                        const probeOffsets = [
                            [0, 0, 0],
                            [-0.55, 0.35, 0],
                            [0.55, 0.35, 0],
                            [0, -0.35, 0.55],
                            [0, 0.45, -0.45],
                        ];
                        const visibleOcc = occluderTargets.filter(obj => {
                            let p = obj;
                            while (p) { if (!p.visible) return false; p = p.parent; }
                            return true;
                        });
                        const probeTarget = new THREE.Vector3();
                        for (const off of probeOffsets) {
                            probeTarget.set(selCenter.x + off[0], selCenter.y + off[1], selCenter.z + off[2]);
                            occDir.subVectors(probeTarget, camera.position);
                            const distToPt = occDir.length();
                            if (distToPt <= 0.4) continue;
                            occDir.normalize();
                            occRay.set(camera.position, occDir);
                            const hits = occRay.intersectObjects(visibleOcc, false);
                            for (const h of hits) {
                                if (h.distance >= distToPt - 0.15) break;
                                if (h.object.userData.isRoof) {
                                    roofBlocked = true;
                                } else if (h.object.userData.slabEntry) {
                                    // Fade slab only when selected room is below this slab's floor
                                    if (Number(selEntry.rm.floor) < Number(h.object.userData.slabEntry.floorNum)) {
                                        blockedSlabs.add(h.object.userData.slabEntry);
                                    }
                                } else if (h.object.userData.roomEntry && h.object.userData.roomEntry !== selEntry) {
                                    blockedRooms.add(h.object.userData.roomEntry);
                                }
                            }
                        }
                    }

                    roomEntries.forEach(entry => {
                        const targetOp = blockedRooms.has(entry) ? 0.12 : 1;
                        entry.curOp += (targetOp - entry.curOp) * 0.16;
                        if (Math.abs(targetOp - entry.curOp) < 0.01) entry.curOp = targetOp;
                        const isTrans = entry.curOp < 0.99;
                        const dw = entry.curOp > 0.85;
                        for (const m of entry.fadeMats) {
                            if (m.opacity !== entry.curOp || m.transparent !== isTrans || m.depthWrite !== dw) {
                                const needUpd = m.transparent !== isTrans;
                                m.transparent = isTrans;
                                m.opacity = entry.curOp;
                                m.depthWrite = dw;
                                if (needUpd) m.needsUpdate = true;
                            }
                        }
                    });

                    upperSlabs.forEach(slab => {
                        const targetOp = blockedSlabs.has(slab) ? 0.14 : 1;
                        slab.curOp += (targetOp - slab.curOp) * 0.16;
                        if (Math.abs(targetOp - slab.curOp) < 0.01) slab.curOp = targetOp;
                        const sTrans = slab.curOp < 0.99;
                        const sDw = slab.curOp > 0.85;
                        if (slab.mat.opacity !== slab.curOp || slab.mat.transparent !== sTrans || slab.mat.depthWrite !== sDw) {
                            const needUpd = slab.mat.transparent !== sTrans;
                            slab.mat.transparent = sTrans;
                            slab.mat.opacity = slab.curOp;
                            slab.mat.depthWrite = sDw;
                            if (needUpd) slab.mat.needsUpdate = true;
                        }
                    });

                    const targetRoofOp = roofBlocked ? 0.12 : 1;
                    roofCurOp += (targetRoofOp - roofCurOp) * 0.16;
                    if (Math.abs(targetRoofOp - roofCurOp) < 0.01) roofCurOp = targetRoofOp;
                    const rTrans = roofCurOp < 0.99;
                    const rDw = roofCurOp > 0.85;
                    for (const m of roofFadeMats) {
                        if (m.opacity !== roofCurOp || m.transparent !== rTrans || m.depthWrite !== rDw) {
                            const needUpd = m.transparent !== rTrans;
                            m.transparent = rTrans;
                            m.opacity = roofCurOp;
                            m.depthWrite = rDw;
                            if (needUpd) m.needsUpdate = true;
                        }
                    }
                }

                renderer.render(scene, camera);
            }
            animate();
        } catch (err) {
            console.error('Three.js init failed:', err);
            showFallback();
        }
    })();
} else {
    showFallback();
}
</script>
<?php endif; ?>

<?php require BASE_PATH . '/resources/views/partials/room_detail_modal.php'; ?>
