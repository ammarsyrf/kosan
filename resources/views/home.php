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

                <!-- Right: Interactive 3D Building Diorama (Three.js) -->
                <div class="lg:col-span-7">
                    <div class="bg-slate-950 border border-slate-700 rounded-2xl overflow-hidden">
                        <!-- Diorama Top Toolbar -->
                        <div class="px-3.5 py-2.5 border-b border-slate-800 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5" role="group" aria-label="Pilih lantai bangunan 3D">
                                <button type="button" data-floor-mode="all" onclick="setBuildingFloor('all')"
                                        class="bldg-floor-btn min-h-[36px] px-3 rounded-lg text-xs font-bold bg-white text-slate-900">Semua</button>
                                <button type="button" data-floor-mode="1" onclick="setBuildingFloor('1')"
                                        class="bldg-floor-btn min-h-[36px] px-3 rounded-lg text-xs font-semibold bg-slate-800 text-slate-200 hover:bg-slate-700">Lantai 1</button>
                                <button type="button" data-floor-mode="2" onclick="setBuildingFloor('2')"
                                        class="bldg-floor-btn min-h-[36px] px-3 rounded-lg text-xs font-semibold bg-slate-800 text-slate-200 hover:bg-slate-700">Lantai 2</button>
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
                </div>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-14 sm:space-y-16">
        <!-- Real Hero Photo Strip / Quick Highlight (guarantees fast LCP image in HTML) -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-5">
                <div class="aspect-[16/10] w-full overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                    <img src="<?= e($heroPhotoUrl) ?>"
                         alt="Suasana kamar siap huni <?= e($bizName) ?>"
                         width="800" height="500"
                         fetchpriority="high"
                         class="w-full h-full object-cover object-center">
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
const fallback = document.getElementById('kost-3d-fallback');
const rooms = Object.values(window.roomsData || {});

function showFallback() {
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
            const THREE = await import('three');
            const { OrbitControls } = await import('three/addons/controls/OrbitControls.js');

            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
            renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
            renderer.shadowMap.enabled = true;
            renderer.shadowMap.type = THREE.PCFSoftShadowMap;
            renderer.toneMapping = THREE.ACESFilmicToneMapping;
            renderer.toneMappingExposure = 1.06;
            stage.appendChild(renderer.domElement);

            // Soft daylight sky backdrop texture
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
            scene.fog = new THREE.Fog(0xe2e8f0, 20, 42);

            const camera = new THREE.PerspectiveCamera(36, 16 / 9, 0.1, 80);
            const defaultCamPos = new THREE.Vector3(7.6, 5.2, 9.8);
            const defaultTarget = new THREE.Vector3(0.2, 1.35, 0.1);
            camera.position.copy(defaultCamPos);

            const controls = new OrbitControls(camera, renderer.domElement);
            controls.target.copy(defaultTarget);
            controls.enableDamping = !reduceMotion;
            controls.dampingFactor = 0.06;
            controls.enablePan = false;
            controls.minDistance = 6.2;
            controls.maxDistance = 19;
            controls.minPolarAngle = 0.2;
            controls.maxPolarAngle = Math.PI * 0.475;
            controls.update();

            // Lighting setup
            const hemi = new THREE.HemisphereLight(0xf0f9ff, 0x64748b, 1.0);
            scene.add(hemi);

            const sun = new THREE.DirectionalLight(0xfff7ed, 2.05);
            sun.position.set(9, 13, 8);
            sun.castShadow = true;
            sun.shadow.mapSize.set(2048, 2048);
            sun.shadow.camera.near = 2;
            sun.shadow.camera.far = 36;
            sun.shadow.camera.left = -9;
            sun.shadow.camera.right = 9;
            sun.shadow.camera.top = 9;
            sun.shadow.camera.bottom = -9;
            sun.shadow.bias = -0.0005;
            sun.shadow.normalBias = 0.03;
            scene.add(sun);

            const fill = new THREE.DirectionalLight(0xbfdbfe, 0.55);
            fill.position.set(-8, 6, -7);
            scene.add(fill);

            // Shared materials
            const mat = {
                plinth: new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.9, metalness: 0.05 }),
                concrete: new THREE.MeshStandardMaterial({ color: 0xd6d3cd, roughness: 0.88, metalness: 0.02 }),
                concreteDark: new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.85, metalness: 0.05 }),
                paver: new THREE.MeshStandardMaterial({ color: 0xbcb8b1, roughness: 0.92 }),
                grass: new THREE.MeshStandardMaterial({ color: 0x5c8d58, roughness: 0.95 }),
                wall: new THREE.MeshStandardMaterial({ color: 0xf5f2eb, roughness: 0.86, metalness: 0.01 }),
                wallInner: new THREE.MeshStandardMaterial({ color: 0xe7e2d7, roughness: 0.9 }),
                wood: new THREE.MeshStandardMaterial({ color: 0x8b5a2b, roughness: 0.72 }),
                woodLight: new THREE.MeshStandardMaterial({ color: 0xb07d4b, roughness: 0.74 }),
                steel: new THREE.MeshStandardMaterial({ color: 0x1f2937, roughness: 0.4, metalness: 0.65 }),
                roof: new THREE.MeshStandardMaterial({ color: 0x263344, roughness: 0.58, metalness: 0.28 }),
                glassRail: new THREE.MeshPhysicalMaterial({ color: 0xbae6fd, transparent: true, opacity: 0.34, roughness: 0.08, metalness: 0.05 }),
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

            // World base / architectural maquette plinth
            const site = new THREE.Group();
            scene.add(site);
            site.add(box(12.8, 0.38, 8.2, mat.plinth, 0.25, -0.35, 0.1, false, true));
            site.add(box(12.2, 0.18, 7.6, mat.concrete, 0.25, -0.07, 0.1, false, true));
            // Grass lawn beds
            site.add(box(11.6, 0.08, 2.0, mat.grass, 0.25, 0.06, -2.5, false, true));
            site.add(box(2.1, 0.08, 4.9, mat.grass, -4.65, 0.06, 0.95, false, true));
            site.add(box(2.0, 0.08, 4.9, mat.grass, 5.25, 0.06, 0.95, false, true));
            site.add(box(7.8, 0.08, 1.35, mat.grass, 0.25, 0.06, 3.05, false, true));

            // Stepping stones walkway
            for (let i = 0; i < 6; i++) {
                site.add(box(0.85, 0.05, 0.42, mat.paver, -2.1 + i * 1.0, 0.07, 2.25, false, true));
            }
            // Front entry concrete path
            site.add(box(1.5, 0.05, 1.5, mat.paver, -0.8, 0.07, 3.1, false, true));

            // Low courtyard wall on front-left & right
            site.add(box(3.5, 0.42, 0.2, mat.wall, -3.55, 0.26, 3.62));
            site.add(box(3.9, 0.42, 0.2, mat.wall, 2.95, 0.26, 3.62));
            site.add(box(0.32, 0.62, 0.32, mat.concreteDark, -1.65, 0.34, 3.62));
            site.add(box(0.32, 0.62, 0.32, mat.concreteDark, 0.05, 0.34, 3.62));
            // Gate slat accent
            for (let i = 0; i < 5; i++) {
                site.add(box(0.06, 0.56, 0.06, mat.wood, -1.32 + i * 0.27, 0.32, 3.62));
            }

            // Wooden carport pergola on the left side
            const pergola = new THREE.Group();
            pergola.add(box(0.09, 1.85, 0.09, mat.steel, -4.4, 0.96, 0.4));
            pergola.add(box(0.09, 1.85, 0.09, mat.steel, -4.4, 0.96, 2.2));
            pergola.add(box(0.09, 1.85, 0.09, mat.steel, -3.2, 0.96, 0.4));
            pergola.add(box(0.09, 1.85, 0.09, mat.steel, -3.2, 0.96, 2.2));
            pergola.add(box(1.5, 0.09, 2.1, mat.steel, -3.8, 1.9, 1.3));
            for (let i = 0; i < 7; i++) {
                pergola.add(box(1.38, 0.07, 0.08, mat.woodLight, -3.8, 1.95, 0.42 + i * 0.29));
            }
            site.add(pergola);

            // Stylized tropical trees
            function addTree(x, z, scale = 1) {
                const t = new THREE.Group();
                const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.08 * scale, 0.13 * scale, 0.9 * scale, 7), mat.trunk);
                trunk.position.y = 0.45 * scale;
                trunk.castShadow = true;
                t.add(trunk);

                const c1 = new THREE.Mesh(new THREE.DodecahedronGeometry(0.48 * scale, 1), mat.leafA);
                c1.position.set(0, 1.05 * scale, 0);
                c1.castShadow = true;
                t.add(c1);

                const c2 = new THREE.Mesh(new THREE.DodecahedronGeometry(0.34 * scale, 1), mat.leafB);
                c2.position.set(0.26 * scale, 1.28 * scale, 0.14 * scale);
                c2.castShadow = true;
                t.add(c2);

                const c3 = new THREE.Mesh(new THREE.DodecahedronGeometry(0.3 * scale, 1), mat.leafA);
                c3.position.set(-0.24 * scale, 0.96 * scale, -0.15 * scale);
                c3.castShadow = true;
                t.add(c3);

                t.position.set(x, 0.08, z);
                site.add(t);
            }
            addTree(-4.95, -2.05, 1.15);
            addTree(5.25, -1.9, 1.05);
            addTree(5.15, 2.25, 0.85);
            addTree(-4.85, 2.95, 0.65);

            // Small garden shrubs
            function addShrub(x, z, s = 1) {
                const m = new THREE.Mesh(new THREE.DodecahedronGeometry(0.22 * s, 0), mat.leafB);
                m.scale.set(1.25, 0.72, 1.05);
                m.position.set(x, 0.2 * s, z);
                m.castShadow = true;
                site.add(m);
            }
            addShrub(-2.8, 3.05, 0.9);
            addShrub(-2.2, 3.15, 0.68);
            addShrub(1.4, 3.1, 0.85);
            addShrub(2.1, 3.05, 0.72);
            addShrub(3.9, 3.05, 0.95);

            // Bollard walkway lamps
            [-1.85, 0.25, 2.4].forEach(lx => {
                site.add(box(0.08, 0.36, 0.08, mat.steel, lx, 0.24, 2.68));
                site.add(box(0.09, 0.07, 0.09, mat.lampGlow, lx, 0.43, 2.68, false, false));
            });

            // Helper to render crisp floating room number pill sprite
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
                const sm = new THREE.SpriteMaterial({ map: tex, transparent: true, depthTest: false });
                const sp = new THREE.Sprite(sm);
                sp.scale.set(0.82, 0.35, 1);
                sp.renderOrder = 10;
                return { sprite: sp, canvas: c, ctx, tex };
            }

            // Group real rooms by floor
            const f1Rooms = rooms.filter(r => r.floor === 1);
            const f2Rooms = rooms.filter(r => r.floor !== 1);
            const roomEntries = [];
            const pickTargets = [];

            const floor1Group = new THREE.Group();
            const floor2Group = new THREE.Group();
            const roofGroup = new THREE.Group();
            scene.add(floor1Group);
            scene.add(floor2Group);
            scene.add(roofGroup);

            const roomW = 1.62;
            const roomH = 1.56;
            const roomD = 2.05;
            const gapX = 0.08;

            function buildRoomModule(rm, x, yBase, zCenter, parentGroup) {
                const g = new THREE.Group();
                g.position.set(x, yBase, zCenter);

                // Base body
                const body = box(roomW, roomH, roomD, mat.wall, 0, roomH / 2, 0);
                body.userData.roomId = rm.id;
                g.add(body);
                pickTargets.push(body);

                // Subtle plinth trim
                g.add(box(roomW + 0.02, 0.14, roomD + 0.02, mat.concreteDark, 0, 0.07, 0));

                // Status top accent bar on front facade
                const statusMat = new THREE.MeshStandardMaterial({ color: rm.is_available ? 0x10b981 : 0x64748b, roughness: 0.35, emissive: rm.is_available ? 0x059669 : 0x1e293b, emissiveIntensity: 0.25 });
                const statusBar = box(roomW - 0.12, 0.09, 0.06, statusMat, 0, roomH - 0.12, roomD / 2 + 0.03);
                g.add(statusBar);

                // Wooden door (left side of front facade)
                const doorFrame = box(0.48, 1.02, 0.05, mat.steel, -0.44, 0.54, roomD / 2 + 0.025);
                const doorPanel = box(0.4, 0.96, 0.06, mat.wood, -0.44, 0.52, roomD / 2 + 0.035);
                doorPanel.userData.roomId = rm.id;
                const handle = box(0.04, 0.04, 0.05, mat.concreteDark, -0.3, 0.5, roomD / 2 + 0.07, false, false);
                g.add(doorFrame, doorPanel, handle);
                pickTargets.push(doorPanel);

                // Recessed window (right side)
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
                // Window mullion cross
                g.add(winFrame, winGlass, box(0.03, 0.58, 0.06, mat.steel, 0.34, 0.88, roomD / 2 + 0.055, false, false));
                pickTargets.push(winGlass);

                // Window sill
                g.add(box(0.74, 0.05, 0.12, mat.concreteDark, 0.34, 0.54, roomD / 2 + 0.06));

                // Mini AC outdoor unit
                g.add(box(0.32, 0.22, 0.14, mat.acBox, 0.52, 0.28, roomD / 2 + 0.08));
                g.add(box(0.14, 0.14, 0.03, mat.acGrille, 0.47, 0.28, roomD / 2 + 0.15, false, false));

                // Selected outline glow frame (hidden unless selected)
                const hlMat = new THREE.MeshBasicMaterial({ color: 0xea580c });
                const hlGroup = new THREE.Group();
                const edgeThick = 0.055;
                hlGroup.add(box(roomW + 0.06, edgeThick, 0.07, hlMat, 0, roomH - 0.02, roomD / 2 + 0.07, false, false));
                hlGroup.add(box(roomW + 0.06, edgeThick, 0.07, hlMat, 0, 0.04, roomD / 2 + 0.07, false, false));
                hlGroup.add(box(edgeThick, roomH + 0.02, 0.07, hlMat, -roomW / 2 - 0.02, roomH / 2, roomD / 2 + 0.07, false, false));
                hlGroup.add(box(edgeThick, roomH + 0.02, 0.07, hlMat, roomW / 2 + 0.02, roomH / 2, roomD / 2 + 0.07, false, false));
                hlGroup.visible = false;
                g.add(hlGroup);

                // Privacy divider fin on right edge
                g.add(box(0.06, roomH - 0.08, 0.42, mat.woodLight, roomW / 2 + 0.04, roomH / 2, roomD / 2 + 0.18));

                // Floating room badge sprite
                const labelBg = rm.is_available ? '#059669' : '#475569';
                const labelObj = makeLabelSprite(rm.room_number, labelBg);
                labelObj.sprite.position.set(0, roomH + 0.16, roomD / 2 + 0.15);
                g.add(labelObj.sprite);

                parentGroup.add(g);
                roomEntries.push({ rm, group: g, statusMat, hlGroup, labelObj, baseY: yBase });
            }

            // Build Floor 1 row(s)
            const colsF1 = Math.max(1, Math.min(4, f1Rooms.length));
            const totalW1 = colsF1 * roomW + (colsF1 - 1) * gapX;
            const startX1 = -totalW1 / 2 + roomW / 2 - 0.35;

            // Floor 1 foundation terrace & covered porch
            floor1Group.add(box(totalW1 + 0.9, 0.22, 3.65, mat.concreteDark, -0.35, 0.11, 0.28, true, true));
            f1Rooms.forEach((rm, idx) => {
                const col = idx % 4;
                const row = Math.floor(idx / 4);
                buildRoomModule(rm, startX1 + col * (roomW + gapX), 0.22, -0.32 - row * 2.2, floor1Group);
            });

            // Floor 1 porch columns supporting Floor 2 balcony
            const colXs = [-totalW1 / 2 - 0.62, -totalW1 / 2 + 1.45, totalW1 / 2 - 2.15, totalW1 / 2 - 0.05];
            colXs.forEach(cx => {
                floor1Group.add(box(0.11, roomH, 0.11, mat.steel, cx, 0.22 + roomH / 2, 1.85));
            });

            // Build Floor 2 slab, balcony, glass railings, and rooms
            const f2Y = 0.22 + roomH;
            floor2Group.add(box(totalW1 + 1.15, 0.2, 4.05, mat.concrete, -0.35, f2Y + 0.1, 0.32, true, true));

            const colsF2 = Math.max(1, Math.min(4, f2Rooms.length));
            const totalW2 = colsF2 * roomW + (colsF2 - 1) * gapX;
            const startX2 = -totalW2 / 2 + roomW / 2 - 0.35;
            f2Rooms.forEach((rm, idx) => {
                const col = idx % 4;
                const row = Math.floor(idx / 4);
                buildRoomModule(rm, startX2 + col * (roomW + gapX), f2Y + 0.2, -0.32 - row * 2.2, floor2Group);
            });

            // Tempered glass balcony railing on Floor 2 front edge
            const railY = f2Y + 0.2;
            const railW = totalW1 + 0.7;
            floor2Group.add(box(railW, 0.56, 0.04, mat.glassRail, -0.35, railY + 0.28, 2.22, false, false));
            floor2Group.add(box(railW + 0.08, 0.06, 0.08, mat.steel, -0.35, railY + 0.58, 2.22));
            for (let i = 0; i <= 4; i++) {
                const px = -0.35 - railW / 2 + (railW / 4) * i;
                floor2Group.add(box(0.06, 0.6, 0.06, mat.steel, px, railY + 0.3, 2.22));
            }
            // Side railing left
            floor2Group.add(box(0.04, 0.56, 1.5, mat.glassRail, -0.35 - railW / 2, railY + 0.28, 1.48, false, false));
            floor2Group.add(box(0.08, 0.06, 1.56, mat.steel, -0.35 - railW / 2, railY + 0.58, 1.48));

            // Exterior side staircase on right side connecting L1 to L2
            const stairGroup = new THREE.Group();
            const steps = 8;
            const stairX = totalW1 / 2 + 0.55;
            for (let i = 0; i < steps; i++) {
                const sy = 0.22 + (roomH / steps) * (i + 0.5);
                const sz = 1.95 - (i / steps) * 2.15;
                stairGroup.add(box(0.88, roomH / steps, 0.34, mat.concreteDark, stairX, sy, sz));
            }
            // Stair handrail
            const railSlope = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.05, 2.75), mat.steel);
            railSlope.position.set(stairX + 0.42, 0.22 + roomH / 2 + 0.52, 0.92);
            railSlope.rotation.x = Math.atan2(roomH, 2.15);
            stairGroup.add(railSlope);
            stairGroup.add(box(0.05, 0.55, 0.05, mat.steel, stairX + 0.42, 0.55, 1.98));
            stairGroup.add(box(0.05, 0.55, 0.05, mat.steel, stairX + 0.42, f2Y + 0.35, -0.15));
            floor2Group.add(stairGroup);

            // Modern cantilevered tropical roof
            const roofY = f2Y + 0.2 + roomH;
            roofGroup.add(box(totalW1 + 1.9, 0.16, 4.7, mat.wood, -0.3, roofY + 0.08, 0.38, true, true));
            const topRoof = box(totalW1 + 2.2, 0.22, 5.05, mat.roof, -0.3, roofY + 0.3, 0.38, true, true);
            topRoof.rotation.x = -0.055;
            roofGroup.add(topRoof);
            // Rooftop parapet trim + solar/water-heater unit
            roofGroup.add(box(totalW1 + 2.22, 0.08, 0.12, mat.steel, -0.3, roofY + 0.42, 2.88));
            const tank = new THREE.Mesh(new THREE.CylinderGeometry(0.22, 0.22, 0.95, 12), mat.acBox);
            tank.rotation.z = Math.PI / 2;
            tank.position.set(-1.6, roofY + 0.7, -0.8);
            tank.castShadow = true;
            roofGroup.add(tank);
            const solar = box(1.3, 0.06, 0.85, new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.2, metalness: 0.65 }), 0.7, roofY + 0.6, -0.7);
            solar.rotation.x = 0.28;
            roofGroup.add(solar);

            // Refresh highlight & sprite colors for active room
            function refreshSelection() {
                roomEntries.forEach(({ rm, statusMat, hlGroup, labelObj }) => {
                    const isSel = rm.id === activeSelectedId;
                    hlGroup.visible = isSel;
                    if (isSel) {
                        statusMat.color.setHex(0xea580c);
                        statusMat.emissive.setHex(0xc2410c);
                        statusMat.emissiveIntensity = 0.5;
                    } else {
                        statusMat.color.setHex(rm.is_available ? 0x10b981 : 0x64748b);
                        statusMat.emissive.setHex(rm.is_available ? 0x059669 : 0x1e293b);
                        statusMat.emissiveIntensity = 0.25;
                    }
                    const ctx = labelObj.ctx;
                    ctx.clearRect(0, 0, 160, 68);
                    ctx.fillStyle = isSel ? '#ea580c' : (rm.is_available ? '#059669' : '#475569');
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
                    ctx.fillText(rm.room_number, 80, 35);
                    labelObj.tex.needsUpdate = true;
                });
                updateInspector(activeSelectedId);
            }

            // Camera tween target (smooth reset & nudge)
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
                floor1Group.visible = true;
                floor2Group.visible = (mode === 'all' || mode === '2');
                roofGroup.visible = (mode === 'all');

                document.querySelectorAll('.bldg-floor-btn').forEach(b => {
                    const active = b.getAttribute('data-floor-mode') === mode;
                    b.className = active
                        ? 'bldg-floor-btn min-h-[36px] px-3 rounded-lg text-xs font-bold bg-white text-slate-900'
                        : 'bldg-floor-btn min-h-[36px] px-3 rounded-lg text-xs font-semibold bg-slate-800 text-slate-200 hover:bg-slate-700';
                });

                if (mode === '1') {
                    moveCamera(new THREE.Vector3(5.6, 5.2, 7.6), new THREE.Vector3(-0.2, 0.9, 0.2));
                } else if (mode === '2') {
                    moveCamera(new THREE.Vector3(6.2, 5.8, 7.8), new THREE.Vector3(-0.2, 2.3, 0.2));
                } else {
                    moveCamera(defaultCamPos, defaultTarget);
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

            // Raycasting click & hover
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
                const hit = getHitRoomId(e.clientX, e.clientY);
                renderer.domElement.style.cursor = hit ? 'pointer' : 'grab';
            });
            renderer.domElement.addEventListener('pointerup', (e) => {
                if (Math.hypot(e.clientX - downX, e.clientY - downY) > 6) return;
                const hit = getHitRoomId(e.clientX, e.clientY);
                if (hit) {
                    activeSelectedId = hit;
                    refreshSelection();
                }
            });

            // Resize observer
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

<?php require BASE_PATH . '/resources/views/partials/room_detail_modal.php'; ?>
