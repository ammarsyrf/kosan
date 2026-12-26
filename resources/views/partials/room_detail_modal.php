<!-- Room Detail Modal with Multi-Angle Photo Carousel -->
<div id="room-detail-modal" class="fixed inset-0 z-[100] hidden flex items-end sm:items-center justify-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="modal-room-title">
    <div class="fixed inset-0 bg-slate-950/70" onclick="closeRoomDetailModal()" aria-hidden="true"></div>

    <div class="relative bg-white rounded-t-2xl sm:rounded-2xl border border-slate-200 max-w-2xl w-full max-h-[90dvh] sm:max-h-[86vh] flex flex-col overflow-hidden z-10 shadow-2xl" id="room-detail-modal-box">
        <!-- Photo Carousel -->
        <div class="relative shrink-0 w-full aspect-[16/10] max-h-60 bg-slate-200 skeleton overflow-hidden select-none" id="modal-carousel-container">
            <img id="modal-room-photo" src="" alt="Foto kamar" width="800" height="500" loading="lazy" decoding="async"
                 onload="this.classList.remove('opacity-0'); this.closest('.skeleton')?.classList.remove('skeleton')"
                 onerror="this.classList.remove('opacity-0'); this.closest('.skeleton')?.classList.remove('skeleton')"
                 class="w-full h-full object-cover transition-opacity duration-200">
            <div class="absolute inset-x-0 top-0 h-16 bg-gradient-to-b from-slate-950/75 to-transparent pointer-events-none"></div>
            <div class="absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-slate-950/85 to-transparent pointer-events-none"></div>

            <!-- Room & Status -->
            <div class="absolute top-3 left-3 z-20 flex items-center gap-2">
                <span id="modal-room-number-badge" class="bg-slate-900 text-white text-xs font-bold px-2.5 py-1 rounded-lg">KAMAR 101</span>
                <span id="modal-room-status-badge"></span>
            </div>

            <!-- Counter & Close (44px target) -->
            <div class="absolute top-2 right-2 z-30 flex items-center gap-1.5">
                <span id="modal-carousel-counter-text" class="bg-slate-900/90 text-white text-[11px] font-bold px-2.5 py-1 rounded-lg tabular-nums">1 / 4</span>
                <button type="button" id="modal-close-btn" onclick="closeRoomDetailModal()" aria-label="Tutup detail kamar" class="w-11 h-11 rounded-full bg-slate-900/90 hover:bg-slate-950 text-white flex items-center justify-center transition-colors">
                    <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Prev / Next (44px targets) -->
            <button type="button" onclick="changeModalPhoto(-1)" aria-label="Foto sebelumnya" class="absolute left-2 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-slate-900/80 hover:bg-slate-950 text-white flex items-center justify-center transition-colors">
                <i data-lucide="chevron-left" class="w-5 h-5" aria-hidden="true"></i>
            </button>
            <button type="button" onclick="changeModalPhoto(1)" aria-label="Foto berikutnya" class="absolute right-2 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-slate-900/80 hover:bg-slate-950 text-white flex items-center justify-center transition-colors">
                <i data-lucide="chevron-right" class="w-5 h-5" aria-hidden="true"></i>
            </button>

            <!-- Caption & Dots -->
            <div class="absolute bottom-2.5 left-3 right-3 z-20 flex items-center justify-between gap-2 text-white">
                <span id="modal-carousel-angle-title" class="text-xs font-semibold truncate">Tampak Utama</span>
                <div id="modal-carousel-dots" class="flex items-center gap-1.5 shrink-0"></div>
            </div>
        </div>

        <!-- Angle Selector Pills -->
        <div class="bg-slate-50 border-b border-slate-200 px-3 py-2 flex items-center gap-1.5 overflow-x-auto no-scrollbar shrink-0" id="modal-carousel-pills"></div>

        <!-- Scrollable Body -->
        <div class="p-4 sm:p-5 space-y-4 overflow-y-auto flex-1 min-h-0 overscroll-contain">
            <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                <div class="min-w-0">
                    <h3 id="modal-room-title" class="text-lg sm:text-xl font-extrabold text-slate-900 leading-tight">Kamar 101</h3>
                    <p class="text-xs text-slate-600 mt-1">
                        <span id="modal-room-floor" class="font-semibold text-slate-800">Lantai 1</span>
                        &middot;
                        <span id="modal-room-size" class="font-semibold text-slate-800">3x4 m²</span>
                    </p>
                </div>
                <div class="text-right shrink-0">
                    <div class="text-[11px] font-medium text-slate-600">Per bulan</div>
                    <div class="text-lg sm:text-xl font-extrabold text-slate-900 tabular-nums whitespace-nowrap" id="modal-room-price">Rp 1.500.000</div>
                </div>
            </div>

            <div class="space-y-1">
                <h4 class="text-xs font-bold text-slate-900">Deskripsi</h4>
                <p id="modal-room-desc" class="text-sm text-slate-600 leading-relaxed"></p>
            </div>

            <div class="space-y-2">
                <h4 class="text-xs font-bold text-slate-900">Fasilitas kamar</h4>
                <div id="modal-room-facilities" class="grid grid-cols-2 sm:grid-cols-3 gap-2"></div>
            </div>
        </div>

        <!-- Pinned Footer (safe-area aware) -->
        <div class="shrink-0 px-4 pt-3 safe-pb bg-slate-50 border-t border-slate-200 flex items-center gap-2">
            <a id="modal-room-fullpage-link" href="#" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5 shrink-0 transition-colors">
                <i data-lucide="external-link" class="w-4 h-4" aria-hidden="true"></i>
                <span class="hidden sm:inline">Halaman Detail</span>
                <span class="sm:hidden">Detail</span>
            </a>
            <button type="button" onclick="closeRoomDetailModal()" class="min-h-[44px] px-3.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold shrink-0 transition-colors">
                Tutup
            </button>
            <a id="modal-room-book-btn" href="#" class="flex-1 min-h-[44px] px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="message-circle" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span id="modal-room-book-label" class="truncate">Pesan via WA</span>
            </a>
        </div>
    </div>
</div>

<script>
let currentModalPhotos = [];
let currentModalPhotoIndex = 0;
let lastModalTrigger = null;

(function() {
    function ensureModalInBody() {
        const modal = document.getElementById('room-detail-modal');
        if (modal && modal.parentElement !== document.body) document.body.appendChild(modal);
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', ensureModalInBody);
    else ensureModalInBody();

    const container = document.getElementById('modal-carousel-container');
    if (container) {
        let startX = 0;
        container.addEventListener('touchstart', (e) => { startX = e.changedTouches[0].screenX; }, { passive: true });
        container.addEventListener('touchend', (e) => {
            const endX = e.changedTouches[0].screenX;
            if (endX < startX - 40) changeModalPhoto(1);
            else if (endX > startX + 40) changeModalPhoto(-1);
        }, { passive: true });
    }
})();

function renderModalPhoto(index) {
    if (!currentModalPhotos.length) return;
    currentModalPhotoIndex = (index + currentModalPhotos.length) % currentModalPhotos.length;
    const cur = currentModalPhotos[currentModalPhotoIndex];

    const photoEl = document.getElementById('modal-room-photo');
    const titleEl = document.getElementById('modal-carousel-angle-title');
    const counterEl = document.getElementById('modal-carousel-counter-text');
    if (photoEl && cur) {
        photoEl.src = cur.url;
        photoEl.alt = cur.title || 'Foto kamar';
    }
    if (titleEl && cur) titleEl.textContent = cur.title || 'Sudut kamar';
    if (counterEl) counterEl.textContent = (currentModalPhotoIndex + 1) + ' / ' + currentModalPhotos.length;

    const dots = document.getElementById('modal-carousel-dots');
    if (dots) {
        dots.innerHTML = '';
        currentModalPhotos.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Foto ' + (i + 1));
            dot.className = i === currentModalPhotoIndex
                ? 'w-5 h-2 rounded-full bg-white'
                : 'w-2 h-2 rounded-full bg-white/55 hover:bg-white';
            dot.onclick = () => renderModalPhoto(i);
            dots.appendChild(dot);
        });
    }

    const pills = document.getElementById('modal-carousel-pills');
    if (pills) {
        pills.innerHTML = '';
        currentModalPhotos.forEach((item, i) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            const active = i === currentModalPhotoIndex;
            btn.className = active
                ? 'min-h-[38px] px-3 rounded-lg text-xs font-bold bg-slate-900 text-white whitespace-nowrap shrink-0'
                : 'min-h-[38px] px-3 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 whitespace-nowrap shrink-0';
            btn.textContent = item.tag || item.title;
            btn.onclick = () => renderModalPhoto(i);
            pills.appendChild(btn);
        });
    }
}

function changeModalPhoto(dir) {
    renderModalPhoto(currentModalPhotoIndex + dir);
}

function openRoomDetailModal(id) {
    const modal = document.getElementById('room-detail-modal');
    if (modal && modal.parentElement !== document.body) document.body.appendChild(modal);
    const data = window.roomsData && window.roomsData[id];
    if (!data || !modal) return;

    lastModalTrigger = document.activeElement;
    currentModalPhotos = Array.isArray(data.photos) && data.photos.length
        ? data.photos
        : [{ url: data.photo_url, title: 'Tampak Utama', tag: 'Utama' }];
    currentModalPhotos.forEach(p => { if (p.url) { const img = new Image(); img.src = p.url; } });
    renderModalPhoto(0);

    document.getElementById('modal-room-number-badge').textContent = 'KAMAR ' + data.room_number;
    document.getElementById('modal-room-floor').textContent = 'Lantai ' + data.floor;
    document.getElementById('modal-room-size').textContent = data.size;
    document.getElementById('modal-room-title').textContent = data.name;
    document.getElementById('modal-room-price').textContent = data.price_formatted;
    document.getElementById('modal-room-desc').textContent = data.description;
    document.getElementById('modal-room-fullpage-link').href = data.detail_url;

    const statusEl = document.getElementById('modal-room-status-badge');
    if (statusEl) {
        statusEl.className = data.is_available
            ? 'px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-700 text-white'
            : 'px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-800 text-slate-100';
        statusEl.textContent = data.is_available ? 'Tersedia' : 'Terisi';
    }

    const facContainer = document.getElementById('modal-room-facilities');
    if (facContainer) {
        facContainer.innerHTML = '';
        (data.facilities || []).forEach(fac => {
            const item = document.createElement('div');
            item.className = 'flex items-center gap-1.5 px-2.5 py-2 rounded-lg bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800';
            item.innerHTML = '<i data-lucide="check" class="w-3.5 h-3.5 text-emerald-700 shrink-0" aria-hidden="true"></i><span class="truncate">' + fac + '</span>';
            facContainer.appendChild(item);
        });
    }

    const bookBtn = document.getElementById('modal-room-book-btn');
    const bookLabel = document.getElementById('modal-room-book-label');
    if (bookBtn && bookLabel) {
        if (data.is_available) {
            bookBtn.href = data.booking_url;
            bookBtn.className = 'flex-1 min-h-[44px] px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs sm:text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors';
            bookLabel.textContent = data.is_admin ? 'Buat Booking' : 'Pesan via WA';
            if (!data.is_admin) { bookBtn.target = '_blank'; bookBtn.rel = 'noopener'; }
            else { bookBtn.removeAttribute('target'); bookBtn.removeAttribute('rel'); }
        } else {
            bookBtn.href = '#';
            bookBtn.onclick = (e) => e.preventDefault();
            bookBtn.className = 'flex-1 min-h-[44px] px-4 rounded-xl bg-slate-200 text-slate-600 text-xs sm:text-sm font-bold inline-flex items-center justify-center cursor-not-allowed';
            bookLabel.textContent = 'Sedang Terisi';
            bookBtn.removeAttribute('target');
        }
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    const closeBtn = document.getElementById('modal-close-btn');
    if (closeBtn) closeBtn.focus();
    if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
}

function closeRoomDetailModal() {
    const modal = document.getElementById('room-detail-modal');
    if (!modal || modal.classList.contains('hidden')) return;
    modal.classList.add('hidden');
    document.body.style.overflow = '';
    if (lastModalTrigger && typeof lastModalTrigger.focus === 'function') {
        lastModalTrigger.focus();
        lastModalTrigger = null;
    }
}

document.addEventListener('keydown', (e) => {
    const modal = document.getElementById('room-detail-modal');
    if (!modal || modal.classList.contains('hidden')) return;
    if (e.key === 'Escape') closeRoomDetailModal();
    if (e.key === 'ArrowLeft') changeModalPhoto(-1);
    if (e.key === 'ArrowRight') changeModalPhoto(1);
});
</script>
