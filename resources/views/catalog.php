<?php
/** @var array $rooms */
/** @var array $facilities */
/** @var array $stats */
/** @var array|null $user */
?>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-6">
    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-slate-600 mb-2">
                <a href="<?= url() ?>" class="hover:text-brand-primary transition-colors">Beranda</a>
                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400" aria-hidden="true"></i>
                <span class="text-slate-900 font-bold">Katalog Kamar</span>
            </nav>
            <h1 class="fluid-h2 font-extrabold text-slate-900 tracking-tight">Katalog Kamar</h1>
            <p class="text-slate-600 text-sm mt-1">Cari kamar berdasarkan lantai, status, harga, dan fasilitas.</p>
        </div>

        <!-- Quick Stats -->
        <dl class="grid grid-cols-3 gap-2 sm:flex sm:items-center sm:gap-2.5 text-xs">
            <div class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-center">
                <dt class="text-[11px] font-semibold text-slate-600">Total</dt>
                <dd class="text-base font-extrabold text-slate-900 tabular-nums"><?= $stats['total_rooms'] ?></dd>
            </div>
            <div class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-center">
                <dt class="text-[11px] font-semibold text-slate-600">Tersedia</dt>
                <dd class="text-base font-extrabold text-emerald-700 tabular-nums"><?= $stats['available'] ?></dd>
            </div>
            <div class="px-3 py-2 bg-white border border-slate-200 rounded-xl text-center">
                <dt class="text-[11px] font-semibold text-slate-600">Mulai</dt>
                <dd class="text-xs sm:text-sm font-extrabold text-slate-900 tabular-nums whitespace-nowrap">Rp <?= number_format($stats['min_price'], 0, ',', '.') ?></dd>
            </div>
        </dl>
    </div>

    <!-- FILTER & SEARCH CONTROL BAR -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="relative">
                <label for="filter-search" class="sr-only">Cari nomor atau nama kamar</label>
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
                <input type="text" id="filter-search" placeholder="Cari nomor / nama kamar"
                       class="w-full min-h-[44px] bg-white border border-slate-300 rounded-xl pl-9 pr-3 py-2 text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
            </div>

            <div>
                <label for="filter-floor" class="sr-only">Filter lantai</label>
                <select id="filter-floor" class="w-full min-h-[44px] bg-white border border-slate-300 rounded-xl px-3 py-2 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                    <option value="all">Semua Lantai</option>
                    <option value="1">Lantai 1</option>
                    <option value="2">Lantai 2</option>
                    <option value="3">Lantai 3</option>
                </select>
            </div>

            <div>
                <label for="filter-status" class="sr-only">Filter status</label>
                <select id="filter-status" class="w-full min-h-[44px] bg-white border border-slate-300 rounded-xl px-3 py-2 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                    <option value="all">Semua Status</option>
                    <option value="available" selected>Hanya Tersedia</option>
                    <option value="occupied">Sedang Terisi</option>
                </select>
            </div>

            <div>
                <label for="filter-price" class="sr-only">Filter rentang harga</label>
                <select id="filter-price" class="w-full min-h-[44px] bg-white border border-slate-300 rounded-xl px-3 py-2 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                    <option value="all">Semua Harga</option>
                    <option value="under-1500">&lt; Rp 1.500.000</option>
                    <option value="1500-1700">Rp 1.5 - 1.7 jt</option>
                    <option value="above-1700">&gt; Rp 1.700.000</option>
                </select>
            </div>

            <div>
                <label for="filter-sort" class="sr-only">Urutkan kamar</label>
                <select id="filter-sort" class="w-full min-h-[44px] bg-white border border-slate-300 rounded-xl px-3 py-2 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                    <option value="number-asc">Nomor Kamar</option>
                    <option value="price-asc">Harga Termurah</option>
                    <option value="price-desc">Harga Termahal</option>
                </select>
            </div>
        </div>

        <div class="pt-3 border-t border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5">
                <?php
                $popularFacilities = ['AC', 'KM Dalam', 'WiFi', 'Kasur Springbed', 'Water Heater', 'Smart TV', 'Balkon'];
                foreach ($popularFacilities as $fac):
                ?>
                    <button type="button"
                            data-facility="<?= e(strtolower($fac)) ?>"
                            onclick="toggleFacilityFilter(this)"
                            class="facility-filter-pill min-h-[40px] px-3 rounded-xl text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 transition-colors whitespace-nowrap shrink-0">
                        <?= e($fac) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="flex items-center justify-between md:justify-end gap-3 shrink-0">
                <span id="result-counter" class="text-xs font-semibold text-slate-600">
                    Menampilkan <strong class="text-slate-900"><?= count($rooms) ?></strong> unit
                </span>
                <button type="button" onclick="resetAllFilters()" class="min-h-[40px] px-2 text-xs font-bold text-brand-primary hover:underline inline-flex items-center gap-1">
                    <i data-lucide="rotate-ccw" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    <span>Reset</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ROOM INVENTORY GRID -->
    <?php $roomsJsonMap = []; ?>
    <div id="catalog-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <?php foreach ($rooms as $index => $room): ?>
            <?php
                $rNum = (string)$room->room_number;
                $floor = (int)($room->floor ?? (str_starts_with($rNum, '2') ? 2 : 1));
                $isAvailable = ($room->status ?? 'available') === 'available';
                $price = (float)$room->current_price;
                $typeName = $room->name;
                $size = !empty($room->size) ? $room->size : '3x4 m²';

                $facilityList = !empty($room->facilities) 
                    ? array_column($room->facilities, 'name') 
                    : ['Air Conditioner (AC)', 'Kamar Mandi Dalam', 'WiFi Fiber', 'Kasur Springbed'];
                $facSearchString = strtolower(implode(' ', $facilityList));

                $facMap = [
                    'Air Conditioner (AC)' => 'AC',
                    'Air Conditioner' => 'AC',
                    'Kamar Mandi Dalam' => 'KM Dalam',
                    'Kasur Springbed' => 'Springbed',
                    'Lemari Pakaian' => 'Lemari',
                    'Meja & Kursi Belajar' => 'Meja Belajar',
                    'WiFi Berkecepatan Tinggi' => 'WiFi Fiber',
                    'Water Heater' => 'Water Heater',
                    'Smart TV' => 'Smart TV',
                    'Balkon Privat' => 'Balkon',
                ];
                $shortFacs = array_map(fn($f) => $facMap[$f] ?? preg_replace('/\s*\(.*?\)/', '', $f), $facilityList);

                // Badge style
                $badgeStyle = 'bg-blue-500/20 text-blue-200 border-blue-400/30';
                if (stripos($room->name, 'Executive') !== false || $price >= 2000000) {
                    $badgeStyle = 'bg-amber-500/20 text-amber-200 border-amber-400/30';
                } elseif (stripos($room->name, 'VIP') !== false || $price >= 1800000) {
                    $badgeStyle = 'bg-purple-500/20 text-purple-200 border-purple-400/30';
                } elseif (stripos($room->name, 'Deluxe') !== false || $price >= 1650000) {
                    $badgeStyle = 'bg-indigo-500/20 text-indigo-200 border-indigo-400/30';
                }

                // Photo URL
                $photoUrl = $room->photo_url 
                    ? url($room->photo_url) 
                    : (file_exists(BASE_PATH . "/public/images/rooms/room-{$rNum}.jpg") 
                        ? url("images/rooms/room-{$rNum}.jpg") 
                        : 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80');

                // WhatsApp Booking Link
                $bizPhone = preg_replace('/[^0-9]/', '', (string)setting('business_phone', '081234567890'));
                if (str_starts_with($bizPhone, '0')) $bizPhone = '62' . substr($bizPhone, 1);
                $bizName = setting('business_name', 'Kost Zenerie');
                $waMsg = "Halo Pengelola {$bizName}, saya tertarik untuk booking / survei Kamar {$rNum} ({$typeName}) seharga {$room->formattedPrice()}/bln. Apakah unit masih tersedia?";
                $bookingUrl = auth_check() && in_array(strtolower(auth_user()['role'] ?? ''), ['owner', 'admin'], true)
                    ? url('admin/bookings/create?room_id=' . $room->id)
                    : "https://wa.me/{$bizPhone}?text=" . rawurlencode($waMsg);
                $targetAttr = auth_check() && in_array(strtolower(auth_user()['role'] ?? ''), ['owner', 'admin'], true) ? '' : 'target="_blank"';

                // Map to JSON for Instant Modal Preview
                $roomsJsonMap[$room->id] = [
                    'id' => $room->id,
                    'room_number' => $rNum,
                    'name' => $typeName,
                    'floor' => $floor,
                    'size' => $size,
                    'price_formatted' => $room->formattedPrice(),
                    'status' => $room->status ?? 'available',
                    'is_available' => $isAvailable,
                    'photo_url' => $photoUrl,
                    'photos' => $room->galleryPhotos(),
                    'description' => $room->description ?: 'Kamar siap huni dengan pencahayaan alami yang optimal, lingkungan tenang, perabotan lengkap, dan ventilasi sejuk.',
                    'facilities' => !empty($facilityList) ? $facilityList : ['AC', 'Kamar Mandi Dalam', 'Kasur Springbed', 'WiFi Fiber', 'Lemari', 'Meja Belajar'],
                    'detail_url' => url('katalog/' . $room->id),
                    'booking_url' => $bookingUrl,
                    'is_admin' => auth_check() && in_array(strtolower(auth_user()['role'] ?? ''), ['owner', 'admin'], true),
                ];
            ?>
            <div class="catalog-card bg-white rounded-3xl border border-slate-200/90 shadow-sm hover:shadow-xl hover:border-blue-400/80 transition-all duration-300 overflow-hidden flex flex-col justify-between group h-full relative hover:z-10"
                 style="<?= $isAvailable ? '' : 'display:none;' ?>"
                 data-room-number="<?= e($rNum) ?>"
                 data-room-name="<?= e(strtolower($typeName)) ?>"
                 data-floor="<?= $floor ?>"
                 data-status="<?= $isAvailable ? 'available' : 'occupied' ?>"
                 data-price="<?= $price ?>"
                 data-facilities="<?= e($facSearchString) ?>">

                <!-- Image Showcase Header (Strict Uniform Aspect Ratio, Clickable) -->
                <div class="relative aspect-[16/10] sm:aspect-[3/2] w-full overflow-hidden bg-slate-100 skeleton shrink-0 cursor-pointer"
                     onclick="openRoomDetailModal(<?= $room->id ?>)"
                     title="Klik untuk melihat detail Kamar <?= e($rNum) ?>">
                    <img src="<?= e($photoUrl) ?>" 
                         alt="Kamar <?= e($rNum) ?> - <?= e($typeName) ?>" 
                         loading="lazy"
                         decoding="async"
                         onload="this.classList.remove('opacity-0'); this.closest('.skeleton')?.classList.remove('skeleton')"
                         onerror="this.classList.remove('opacity-0'); this.closest('.skeleton')?.classList.remove('skeleton')"
                         class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-108 opacity-0">

                    <!-- Hover Quick Preview Overlay -->
                    <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center pointer-events-none z-10">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/95 text-slate-900 text-xs font-black shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-all">
                            <i data-lucide="eye" class="w-3.5 h-3.5 text-blue-600"></i>
                            <span>Buka Detail Kamar</span>
                        </span>
                    </div>

                    <!-- Top & Bottom Gradients -->
                    <div class="absolute inset-x-0 top-0 h-16 bg-gradient-to-b from-slate-950/70 to-transparent pointer-events-none"></div>
                    <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-slate-950/85 via-slate-950/40 to-transparent pointer-events-none"></div>

                    <!-- Room Badge -->
                    <div class="absolute top-3 left-3 bg-slate-950/75 border border-white/20 text-white text-[11px] font-black px-3 py-1 rounded-full shadow-lg flex items-center gap-1.5 z-20">
                        <i data-lucide="key" class="w-3 h-3 text-amber-400"></i>
                        <span>KAMAR <?= e($rNum) ?></span>
                    </div>

                    <!-- Availability Pill -->
                    <div class="absolute top-3 right-3 z-20">
                        <?php if ($isAvailable): ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/90 text-white border border-emerald-300 shadow-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                Tersedia
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-slate-900/80 text-slate-300 border border-white/10 shadow-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                Disewa
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Room Type & Floor Tag -->
                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-white z-20">
                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase tracking-wider border <?= $badgeStyle ?>">
                            <?= e($typeName) ?>
                        </span>
                        <span class="text-[11px] font-medium text-slate-200 flex items-center gap-1">
                            <i data-lucide="building" class="w-3 h-3 text-slate-300"></i>
                            Lantai <?= $floor ?>
                        </span>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-4 sm:p-5 flex-1 flex flex-col justify-between space-y-3 sm:space-y-4">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <a href="<?= url('katalog/' . $room->id) ?>" 
                               onclick="event.preventDefault(); openRoomDetailModal(<?= $room->id ?>)"
                               class="font-bold text-slate-900 text-sm hover:text-blue-600 transition-colors cursor-pointer"
                               title="Lihat Detail Kamar <?= e($rNum) ?>">
                                <?= e($room->name) ?>
                            </a>
                            <span class="text-[11px] font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md shrink-0 flex items-center gap-1">
                                <i data-lucide="maximize-2" class="w-3 h-3 text-slate-400"></i>
                                <?= e($size) ?>
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed min-h-[2.25rem]">
                            <?= e($room->description ?: 'Kamar siap huni dengan ventilasi alami, lingkungan tenang, dan fasilitas lengkap.') ?>
                        </p>
                    </div>

                    <!-- Facilities Chips (Uniform, Compact & Tidy) -->
                    <div class="pt-2.5 sm:pt-3 border-t border-slate-100">
                        <div class="flex flex-wrap gap-1.5 items-center">
                            <?php 
                                $displayFacs = array_slice($shortFacs, 0, 4);
                                $remainingCount = count($shortFacs) - count($displayFacs);
                                $remainingNames = $remainingCount > 0 ? implode(', ', array_slice($shortFacs, 4)) : '';
                            ?>
                            <?php foreach ($displayFacs as $fac): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-50 text-slate-600 border border-slate-200/80 whitespace-nowrap">
                                    <i data-lucide="check" class="w-2.5 h-2.5 text-emerald-500 shrink-0"></i>
                                    <?= e($fac) ?>
                                </span>
                            <?php endforeach; ?>
                            <?php if ($remainingCount > 0): ?>
                                <span title="<?= e($remainingNames) ?>" 
                                      onclick="openRoomDetailModal(<?= $room->id ?>)"
                                      class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200/80 cursor-pointer hover:bg-blue-100 whitespace-nowrap">
                                    +<?= $remainingCount ?> lainnya
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Price & Action Footer (UI/UX Pro Max 2-Tier Symmetrical Layout) -->
                    <div class="pt-3 border-t border-slate-100 mt-auto space-y-2.5">
                        <!-- Price & Status Row -->
                        <div class="flex items-baseline justify-between gap-2">
                            <div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Tarif Sewa</div>
                                <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight font-mono mt-0.5 whitespace-nowrap">
                                    <?= $room->formattedPrice() ?><span class="text-[10px] sm:text-[11px] font-semibold text-slate-400">/bln</span>
                                </div>
                            </div>
                            <div>
                                <?php if ($isAvailable): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide bg-emerald-50 text-emerald-700 border border-emerald-200 shadow-2xs whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide bg-slate-100 text-slate-500 border border-slate-200 whitespace-nowrap">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                                        Terisi
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Action Buttons: 50/50 Dual Action Grid -->
                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" 
                                    onclick="openRoomDetailModal(<?= $room->id ?>)"
                                    class="w-full min-h-[44px] inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 font-bold text-xs transition-colors">
                                <i data-lucide="images" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Detail</span>
                            </button>

                            <?php if ($isAvailable): ?>
                                <a href="<?= e($bookingUrl) ?>" <?= $targetAttr ?>
                                   class="w-full min-h-[44px] inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs transition-colors whitespace-nowrap">
                                    <?php if (auth_check() && in_array(strtolower(auth_user()['role'] ?? ''), ['owner', 'admin'], true)): ?>
                                        <span>Booking</span>
                                    <?php else: ?>
                                        <i data-lucide="message-circle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                        <span>Pesan WA</span>
                                    <?php endif; ?>
                                </a>
                            <?php else: ?>
                                <span class="w-full min-h-[44px] inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-slate-100 text-slate-500 font-bold text-xs border border-slate-200 cursor-not-allowed">
                                    <span>Penuh</span>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty State (When Filter Matches 0 Rooms) -->
    <div id="catalog-empty-state" class="hidden text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 p-8 space-y-4">
        <div class="w-16 h-16 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto shadow-xs">
            <i data-lucide="search-x" class="w-8 h-8"></i>
        </div>
        <div>
            <h3 class="text-lg font-bold text-slate-900">Tidak Ada Kamar yang Sesuai</h3>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                Kriteria filter atau pencarian Anda saat ini tidak menemukan unit kamar yang cocok.
            </p>
        </div>
        <button type="button" onclick="resetAllFilters()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-xs shadow-md shadow-blue-500/20 hover:bg-blue-700 transition">
            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
            <span>Reset Semua Filter</span>
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }

    const searchInput = document.getElementById('filter-search');
    const floorSelect = document.getElementById('filter-floor');
    const statusSelect = document.getElementById('filter-status');
    const priceSelect = document.getElementById('filter-price');
    const sortSelect = document.getElementById('filter-sort');
    const counter = document.getElementById('result-counter');
    const emptyState = document.getElementById('catalog-empty-state');
    const catalogGrid = document.getElementById('catalog-grid');

    let activeFacilities = new Set();

    window.toggleFacilityFilter = function(btn) {
        const fac = btn.getAttribute('data-facility');
        if (activeFacilities.has(fac)) {
            activeFacilities.delete(fac);
            btn.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
            btn.classList.add('bg-slate-100', 'text-slate-600', 'border-slate-200/80');
        } else {
            activeFacilities.add(fac);
            btn.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
            btn.classList.remove('bg-slate-100', 'text-slate-600', 'border-slate-200/80');
        }
        applyCatalogFilters();
    };

    window.resetAllFilters = function() {
        searchInput.value = '';
        floorSelect.value = 'all';
        statusSelect.value = 'all';
        priceSelect.value = 'all';
        sortSelect.value = 'number-asc';
        activeFacilities.clear();

        document.querySelectorAll('.facility-filter-pill').forEach(btn => {
            btn.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
            btn.classList.add('bg-slate-100', 'text-slate-600', 'border-slate-200/80');
        });

        applyCatalogFilters();
    };

    function applyCatalogFilters() {
        const query = searchInput.value.trim().toLowerCase();
        const selectedFloor = floorSelect.value;
        const selectedStatus = statusSelect.value;
        const selectedPrice = priceSelect.value;

        const cards = Array.from(document.querySelectorAll('.catalog-card'));
        let visibleCount = 0;

        cards.forEach(card => {
            const rNum = card.getAttribute('data-room-number') || '';
            const rName = card.getAttribute('data-room-name') || '';
            const floor = card.getAttribute('data-floor') || '';
            const status = card.getAttribute('data-status') || '';
            const price = parseFloat(card.getAttribute('data-price')) || 0;
            const facs = card.getAttribute('data-facilities') || '';

            // Match text search
            let matchSearch = true;
            if (query) {
                matchSearch = rNum.toLowerCase().includes(query) || rName.toLowerCase().includes(query);
            }

            // Match Floor
            let matchFloor = (selectedFloor === 'all' || floor === selectedFloor);

            // Match Status
            let matchStatus = (selectedStatus === 'all' || status === selectedStatus);

            // Match Price
            let matchPrice = true;
            if (selectedPrice === 'under-1500') {
                matchPrice = price < 1500000;
            } else if (selectedPrice === '1500-1700') {
                matchPrice = price >= 1500000 && price <= 1700000;
            } else if (selectedPrice === 'above-1700') {
                matchPrice = price > 1700000;
            }

            // Match Facilities
            let matchFac = true;
            if (activeFacilities.size > 0) {
                for (let f of activeFacilities) {
                    if (!facs.includes(f)) {
                        matchFac = false;
                        break;
                    }
                }
            }

            if (matchSearch && matchFloor && matchStatus && matchPrice && matchFac) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        // Sorting
        const sortVal = sortSelect.value;
        cards.sort((a, b) => {
            if (sortVal === 'price-asc') {
                return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
            } else if (sortVal === 'price-desc') {
                return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
            } else {
                return (a.getAttribute('data-room-number') || '').localeCompare(b.getAttribute('data-room-number') || '', undefined, { numeric: true });
            }
        });
        cards.forEach(card => catalogGrid.appendChild(card));

        // Update counter & empty state
        counter.innerHTML = `Menampilkan <strong class="text-slate-900">${visibleCount}</strong> unit`;
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }

    searchInput.addEventListener('input', applyCatalogFilters);
    floorSelect.addEventListener('change', applyCatalogFilters);
    statusSelect.addEventListener('change', applyCatalogFilters);
    priceSelect.addEventListener('change', applyCatalogFilters);
    sortSelect.addEventListener('change', applyCatalogFilters);

    // Initial run
    applyCatalogFilters();
});
</script>

<script>
window.roomsData = <?= json_encode($roomsJsonMap ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
</script>

<?php require BASE_PATH . '/resources/views/partials/room_detail_modal.php'; ?>

