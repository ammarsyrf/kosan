<div class="max-w-5xl mx-auto space-y-5">
    <!-- Header -->
    <div class="flex flex-col xl:flex-row xl:items-end xl:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Pengaturan Kos & Beranda</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Ubah profil kos, teks beranda, model 3D, fasilitas, tata tertib, rekening bank, dan backup database.</p>
        </div>

        <div class="grid grid-cols-2 sm:flex gap-2 shrink-0">
            <a href="<?= url() ?>" target="_blank" rel="noopener" class="min-h-[44px] px-4 rounded-xl bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 font-bold text-xs inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <i data-lucide="external-link" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Lihat Beranda</span>
            </a>
            <a href="<?= url('admin/rooms') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white font-bold text-xs inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                <i data-lucide="door-closed" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Kamar Kos</span>
            </a>
        </div>
    </div>

    <!-- Quick Navigation Anchor Chips (sticky for long form) -->
    <div class="sticky top-16 z-10 bg-slate-50/95 backdrop-blur-sm py-2 -mx-1 px-1 flex items-center gap-1.5 overflow-x-auto no-scrollbar text-xs">
        <a href="#section-identity" class="min-h-[38px] px-3.5 rounded-xl bg-white border border-slate-300 text-slate-800 font-semibold hover:bg-slate-100 shrink-0 inline-flex items-center whitespace-nowrap">Profil</a>
        <a href="#section-hero" class="min-h-[38px] px-3.5 rounded-xl bg-white border border-slate-300 text-slate-800 font-semibold hover:bg-slate-100 shrink-0 inline-flex items-center whitespace-nowrap">Hero & 3D</a>
        <a href="#section-steps" class="min-h-[38px] px-3.5 rounded-xl bg-white border border-slate-300 text-slate-800 font-semibold hover:bg-slate-100 shrink-0 inline-flex items-center whitespace-nowrap">Alur Sewa</a>
        <a href="#section-facilities" class="min-h-[38px] px-3.5 rounded-xl bg-white border border-slate-300 text-slate-800 font-semibold hover:bg-slate-100 shrink-0 inline-flex items-center whitespace-nowrap">Fasilitas</a>
        <a href="#section-rules" class="min-h-[38px] px-3.5 rounded-xl bg-white border border-slate-300 text-slate-800 font-semibold hover:bg-slate-100 shrink-0 inline-flex items-center whitespace-nowrap">Tata Tertib</a>
        <a href="#section-payment" class="min-h-[38px] px-3.5 rounded-xl bg-white border border-slate-300 text-slate-800 font-semibold hover:bg-slate-100 shrink-0 inline-flex items-center whitespace-nowrap">Rekening</a>
        <a href="#section-backup" class="min-h-[38px] px-3.5 rounded-xl bg-white border border-slate-300 text-slate-800 font-semibold hover:bg-slate-100 shrink-0 inline-flex items-center whitespace-nowrap">Backup</a>
    </div>

    <form method="POST" action="<?= url('admin/settings') ?>" class="space-y-5">
        <?= csrf_field() ?>

        <!-- SECTION 1: PROFIL & IDENTITAS KOS -->
        <div id="section-identity" class="scroll-mt-32 app-surface p-5 sm:p-6 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <i data-lucide="building" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">1. Identitas & Kontak Kos</h2>
                    <p class="text-xs text-slate-500">Informasi nama bisnis, WhatsApp pengelola, dan alamat yang tampil di seluruh sistem.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="business_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Kos / Properti <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="business_name" name="business_name" required
                        value="<?= e($settings['business_name'] ?? 'Kost Zenerie') ?>"
                        placeholder="Contoh: Kost Griya Harmoni Surabaya"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                    <p class="mt-1 text-[11px] text-slate-400">Tampil pada logo navbar, judul halaman, dan header pesan WhatsApp.</p>
                </div>

                <div>
                    <label for="business_phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nomor WhatsApp Pengelola / Owner <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="business_phone" name="business_phone" required
                        value="<?= e($settings['business_phone'] ?? '081234567890') ?>"
                        placeholder="Contoh: 081234567890"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                    <p class="mt-1 text-[11px] text-slate-400">Digunakan untuk tombol "Hubungi Pengelola" di beranda dan nota invoice.</p>
                </div>
            </div>

            <div>
                <label for="business_address" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Alamat Lengkap Kos
                </label>
                <textarea id="business_address" name="business_address" rows="2"
                    placeholder="Contoh: Jl. Sukolilo No. 12, Sukolilo, Surabaya, Jawa Timur"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition"><?= e($settings['business_address'] ?? 'Jl. Kost Nyaman No. 10') ?></textarea>
            </div>
        </div>

        <!-- SECTION 2: KONTEN HERO BERANDA -->
        <div id="section-hero" class="scroll-mt-32 app-surface p-5 sm:p-6 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center font-bold">
                    <i data-lucide="layout" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">2. Hero Banner Beranda</h2>
                    <p class="text-xs text-slate-500">Teks utama yang pertama kali dilihat oleh pengunjung website di bagian paling atas.</p>
                </div>
            </div>

            <div>
                <label for="landing_hero_badge" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Teks Badge Mini di Atas Judul
                </label>
                <input type="text" id="landing_hero_badge" name="landing_hero_badge"
                    value="<?= e($settings['landing_hero_badge'] ?? 'Kost Zenerie • High-Performance Edition') ?>"
                    placeholder="Contoh: Hunian Eksklusif Siap Huni • Nyaman & Strategis"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
            </div>

            <div>
                <label for="landing_hero_title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Judul Headline Utama Beranda <span class="text-rose-500">*</span>
                </label>
                <textarea id="landing_hero_title" name="landing_hero_title" rows="2" required
                    placeholder="Contoh: Otomasi Penuh Kos Modern Tanpa Repot, Rapi, & Real-Time"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition"><?= e($settings['landing_hero_title'] ?? 'Otomasi Penuh Kos Modern Tanpa Repot, Rapi, & Real-Time') ?></textarea>
            </div>

            <div>
                <label for="landing_hero_subtitle" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                    Deskripsi / Subtitle di Bawah Judul
                </label>
                <textarea id="landing_hero_subtitle" name="landing_hero_subtitle" rows="3"
                    placeholder="Contoh: Platform operasional kos lengkap: otomatisasi tagihan WhatsApp, pemantauan hunian terintegrasi, dan portal mandiri bagi seluruh penghuni."
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition"><?= e($settings['landing_hero_subtitle'] ?? 'Platform operasional kos lengkap: otomatisasi tagihan WhatsApp Fonnte, pemantauan hunian terintegrasi, pembukuan arus kas bersih, serta portal mandiri bagi seluruh penghuni.') ?></textarea>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Tampilan 3D Bangunan Kost</h3>
                        <p class="text-xs text-slate-600 mt-0.5">Jumlah kamar dan lantai otomatis mengikuti data kamar di database. Matikan jika ingin memakai foto asli.</p>
                    </div>
                    <label class="inline-flex items-center gap-2 shrink-0 min-h-[44px] px-3 rounded-xl bg-slate-50 border border-slate-300 cursor-pointer select-none">
                        <input type="hidden" name="landing_3d_enabled" value="0">
                        <input type="checkbox" name="landing_3d_enabled" value="1"
                            <?= ($settings['landing_3d_enabled'] ?? '1') === '1' ? 'checked' : '' ?>
                            class="w-4 h-4 rounded border-slate-300 text-brand-primary focus:ring-blue-500">
                        <span class="text-xs font-bold text-slate-800">Aktif</span>
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="landing_3d_layout" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            Preset Bentuk Bangunan
                        </label>
                        <?php $curLayout = $settings['landing_3d_layout'] ?? 'row'; ?>
                        <select id="landing_3d_layout" name="landing_3d_layout"
                            class="w-full min-h-[44px] px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="row" <?= $curLayout === 'row' ? 'selected' : '' ?>>Sebaris (I-Shape)</option>
                            <option value="corridor" <?= $curLayout === 'corridor' ? 'selected' : '' ?>>Koridor 2 Sisi (Depan & Belakang)</option>
                            <option value="l_shape" <?= $curLayout === 'l_shape' ? 'selected' : '' ?>>Bentuk L (L-Shape)</option>
                            <option value="u_shape" <?= $curLayout === 'u_shape' ? 'selected' : '' ?>>Bentuk U (Halaman Tengah)</option>
                        </select>
                    </div>
                    <div>
                        <label for="landing_3d_model_url" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                            URL Model Custom .GLB/.GLTF (Opsional)
                        </label>
                        <input type="text" id="landing_3d_model_url" name="landing_3d_model_url"
                            value="<?= e($settings['landing_3d_model_url'] ?? '') ?>"
                            placeholder="Contoh: /models/kost.glb atau https://..."
                            class="w-full min-h-[44px] px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <p class="mt-1 text-[11px] text-slate-500">Opsional untuk klien custom: namai mesh kamar <code class="font-mono text-slate-700">room_101</code>, <code class="font-mono text-slate-700">room_102</code> dst. Kosongkan untuk auto-generate dari preset.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: ALUR RESERVASI (3 LANGKAH) -->
        <div id="section-steps" class="scroll-mt-32 app-surface p-5 sm:p-6 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">
                    <i data-lucide="list-ordered" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">3. Alur Reservasi (3 Langkah Mudah)</h2>
                    <p class="text-xs text-slate-500">Teks panduan sewa bagi calon penghuni baru pada beranda.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="landing_steps_title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Judul Utama Alur
                    </label>
                    <input type="text" id="landing_steps_title" name="landing_steps_title"
                        value="<?= e($settings['landing_steps_title'] ?? 'Hunian Nyaman dalam 3 Langkah Mudah') ?>"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>
                <div>
                    <label for="landing_steps_subtitle" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Subjudul Alur
                    </label>
                    <input type="text" id="landing_steps_subtitle" name="landing_steps_subtitle"
                        value="<?= e($settings['landing_steps_subtitle'] ?? 'Seluruh proses mulai dari pemilihan kamar, kontrak resmi, hingga pembayaran dikelola secara digital dan transparan.') ?>"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>
            </div>

            <!-- Steps 1, 2, 3 Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-4 pt-2">
                <!-- Step 1 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center gap-2 font-bold text-xs text-blue-600">
                        <span class="w-6 h-6 rounded-lg bg-blue-600 text-white flex items-center justify-center text-xs">01</span>
                        <span>Langkah 1</span>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Langkah 1</label>
                        <input type="text" name="landing_step1_title"
                            value="<?= e($settings['landing_step1_title'] ?? 'Eksplorasi Kamar Siap Huni') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi Langkah 1</label>
                        <textarea name="landing_step1_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_step1_desc'] ?? 'Tinjau ketersediaan kamar secara real-time, foto interior asli, fasilitas lengkap (AC, Kamar Mandi Dalam, Springbed), dan harga sewa transparan tanpa biaya tersembunyi.') ?></textarea>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center gap-2 font-bold text-xs text-indigo-600">
                        <span class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-xs">02</span>
                        <span>Langkah 2</span>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Langkah 2</label>
                        <input type="text" name="landing_step2_title"
                            value="<?= e($settings['landing_step2_title'] ?? 'Booking & Kontrak Digital') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi Langkah 2</label>
                        <textarea name="landing_step2_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_step2_desc'] ?? 'Reservasi kamar aman dengan validasi anti-bentrok tanggal. Kontrak sewa resmi diterbitkan otomatis lengkap dengan masa aktif dan tanggal tagihan rutin.') ?></textarea>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="flex items-center gap-2 font-bold text-xs text-teal-600">
                        <span class="w-6 h-6 rounded-lg bg-teal-600 text-white flex items-center justify-center text-xs">03</span>
                        <span>Langkah 3</span>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Langkah 3</label>
                        <input type="text" name="landing_step3_title"
                            value="<?= e($settings['landing_step3_title'] ?? 'Portal Mandiri & Notifikasi WA') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi Langkah 3</label>
                        <textarea name="landing_step3_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_step3_desc'] ?? 'Penghuni menikmati portal khusus untuk cek tagihan, unggah bukti transfer kamera, ajukan perpanjangan sewa, dan lapor kendala kamar via tiket teknisi.') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: FASILITAS BERSAMA KOS (4 BOX) -->
        <div id="section-facilities" class="scroll-mt-32 app-surface p-5 sm:p-6 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                    <i data-lucide="sparkles" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">4. Fasilitas Bersama Kos (4 Keunggulan)</h2>
                    <p class="text-xs text-slate-500">Tampilkan fasilitas utama seperti WiFi, CCTV, KM Dalam, Dapur/Laundry di beranda.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="landing_fac_title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Judul Seksi Fasilitas
                    </label>
                    <input type="text" id="landing_fac_title" name="landing_fac_title"
                        value="<?= e($settings['landing_fac_title'] ?? 'Fasilitas Terintegrasi untuk Ketenangan Tinggal') ?>"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>
                <div>
                    <label for="landing_fac_subtitle" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Subjudul Seksi Fasilitas
                    </label>
                    <input type="text" id="landing_fac_subtitle" name="landing_fac_subtitle"
                        value="<?= e($settings['landing_fac_subtitle'] ?? 'Semua unit kos dirawat secara berkala untuk menjamin kenyamanan profesional muda dan mahasiswa.') ?>"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <!-- Fasilitas 1 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-teal-700 flex items-center gap-2">
                        <i data-lucide="wifi" class="w-4 h-4 text-teal-600"></i> Fasilitas 1 (Internet / WiFi)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul</label>
                        <input type="text" name="landing_fac1_title"
                            value="<?= e($settings['landing_fac1_title'] ?? 'Internet Fiber 100 Mbps') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_fac1_desc" rows="2"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_fac1_desc'] ?? 'Unlimited kecepatan tinggi tanpa buffering untuk meeting, streaming, & gaming.') ?></textarea>
                    </div>
                </div>

                <!-- Fasilitas 2 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-blue-700 flex items-center gap-2">
                        <i data-lucide="shield-check" class="w-4 h-4 text-blue-600"></i> Fasilitas 2 (Keamanan & CCTV)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul</label>
                        <input type="text" name="landing_fac2_title"
                            value="<?= e($settings['landing_fac2_title'] ?? 'Keamanan & CCTV 24 Jam') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_fac2_desc" rows="2"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_fac2_desc'] ?? 'Akses gerbang kartu/kunci aman dengan pengawasan kamera CCTV di seluruh koridor.') ?></textarea>
                    </div>
                </div>

                <!-- Fasilitas 3 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-amber-700 flex items-center gap-2">
                        <i data-lucide="droplets" class="w-4 h-4 text-amber-600"></i> Fasilitas 3 (Kamar Mandi / Water Heater)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul</label>
                        <input type="text" name="landing_fac3_title"
                            value="<?= e($settings['landing_fac3_title'] ?? 'Water Heater & KM Dalam') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_fac3_desc" rows="2"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_fac3_desc'] ?? 'Air hangat instan, kloset duduk higienis, dan sirkulasi udara kamar mandi lancar.') ?></textarea>
                    </div>
                </div>

                <!-- Fasilitas 4 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-indigo-700 flex items-center gap-2">
                        <i data-lucide="sparkle" class="w-4 h-4 text-indigo-600"></i> Fasilitas 4 (Dapur & Fasilitas Bersama)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul</label>
                        <input type="text" name="landing_fac4_title"
                            value="<?= e($settings['landing_fac4_title'] ?? 'Dapur & Laundry Bersama') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_fac4_desc" rows="2"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_fac4_desc'] ?? 'Dilengkapi kompor gas, kulkas komunal, dispenser air minum, dan area jemur terlindung.') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 5: TATA TERTIB & ATURAN HUNIAN KOS (6 ATURAN) -->
        <div id="section-rules" class="scroll-mt-32 app-surface p-5 sm:p-6 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">
                    <i data-lucide="shield-alert" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">5. Tata Tertib & Aturan Kos (6 Aturan)</h2>
                    <p class="text-xs text-slate-500">Kebijakan hunian yang ditampilkan di bagian bawah beranda kos untuk kenyamanan bersama.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="landing_rules_title" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Judul Seksi Tata Tertib
                    </label>
                    <input type="text" id="landing_rules_title" name="landing_rules_title"
                        value="<?= e($settings['landing_rules_title'] ?? 'Tata Tertib & Aturan Tinggal di Kos') ?>"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>
                <div>
                    <label for="landing_rules_subtitle" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Subjudul Seksi Tata Tertib
                    </label>
                    <input type="text" id="landing_rules_subtitle" name="landing_rules_subtitle"
                        value="<?= e($settings['landing_rules_subtitle'] ?? 'Dirancang demi menjaga privasi, ketenangan waktu istirahat, kebersihan, dan keselamatan seluruh penghuni kos.') ?>"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 pt-2">
                <!-- Aturan 1 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-indigo-700 flex items-center gap-1.5">
                        <i data-lucide="moon" class="w-4 h-4 text-indigo-600"></i> Aturan 1 (Jam Tenang)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Aturan 1</label>
                        <input type="text" name="landing_rule1_title"
                            value="<?= e($settings['landing_rule1_title'] ?? 'Jam Tenang & Kunjungan Tamu') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_rule1_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_rule1_desc'] ?? 'Jam tenang berlaku pukul 22.00 - 06.00 WIB untuk istirahat optimal. Tamu dipersilakan diterima di ruang tamu komunal dan mohon kembali sebelum pukul 22.00 WIB.') ?></textarea>
                    </div>
                </div>

                <!-- Aturan 2 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-blue-700 flex items-center gap-1.5">
                        <i data-lucide="key-round" class="w-4 h-4 text-blue-600"></i> Aturan 2 (Keamanan)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Aturan 2</label>
                        <input type="text" name="landing_rule2_title"
                            value="<?= e($settings['landing_rule2_title'] ?? 'Keamanan & Kunci Akses') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_rule2_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_rule2_desc'] ?? 'Pintu utama dilengkapi Smart Access Lock 24 Jam dan pantauan kamera CCTV 24/7 di area publik serta parkiran. Kunci kamar bersifat pribadi dan dilarang dipinjamkan.') ?></textarea>
                    </div>
                </div>

                <!-- Aturan 3 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-emerald-700 flex items-center gap-1.5">
                        <i data-lucide="sparkles" class="w-4 h-4 text-emerald-600"></i> Aturan 3 (Kebersihan)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Aturan 3</label>
                        <input type="text" name="landing_rule3_title"
                            value="<?= e($settings['landing_rule3_title'] ?? 'Kebersihan & Dapur Bersama') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_rule3_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_rule3_desc'] ?? 'Area bersama (dapur, dispenser, kulkas bersama, dan jemuran) wajib dirapikan dan dibersihkan kembali setelah digunakan. Sampah kamar diikat rapi dan diletakkan di tempat sampah utama.') ?></textarea>
                    </div>
                </div>

                <!-- Aturan 4 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-amber-700 flex items-center gap-1.5">
                        <i data-lucide="calendar-check" class="w-4 h-4 text-amber-600"></i> Aturan 4 (Pembayaran)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Aturan 4</label>
                        <input type="text" name="landing_rule4_title"
                            value="<?= e($settings['landing_rule4_title'] ?? 'Sewa & Pemberitahuan Checkout') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_rule4_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_rule4_desc'] ?? 'Sewa bulanan dibayarkan tepat waktu sebelum tanggal jatuh tempo (billing anchor). Jika berencana selesai sewa / keluar, mohon konfirmasi ke pengelola minimal H-14 sebelum tanggal tagihan.') ?></textarea>
                    </div>
                </div>

                <!-- Aturan 5 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-teal-700 flex items-center gap-1.5">
                        <i data-lucide="zap" class="w-4 h-4 text-teal-600"></i> Aturan 5 (Listrik & Elektronik)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Aturan 5</label>
                        <input type="text" name="landing_rule5_title"
                            value="<?= e($settings['landing_rule5_title'] ?? 'Penggunaan Listrik & Elektronik') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_rule5_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_rule5_desc'] ?? 'Mohon matikan AC, lampu, dan peralatan elektronik saat meninggalkan kamar demi keselamatan bersama. Penggunaan alat daya tinggi (seperti dispenser pemanas/oven pribadi) harap dikonfirmasikan ke pengelola.') ?></textarea>
                    </div>
                </div>

                <!-- Aturan 6 -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                    <div class="font-bold text-xs text-rose-700 flex items-center gap-1.5">
                        <i data-lucide="ban" class="w-4 h-4 text-rose-600"></i> Aturan 6 (Larangan Mutlak)
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Judul Aturan 6</label>
                        <input type="text" name="landing_rule6_title"
                            value="<?= e($settings['landing_rule6_title'] ?? 'Bebas Asap Rokok & Narkoba') ?>"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs font-semibold text-slate-900 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deskripsi</label>
                        <textarea name="landing_rule6_desc" rows="3"
                            class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg text-xs text-slate-700 focus:ring-2 focus:ring-blue-500 focus:outline-none"><?= e($settings['landing_rule6_desc'] ?? 'Dilarang keras membawa narkotika, minuman keras, zat berbahaya, senjata tajam, atau berjudi. Seluruh kamar ber-AC bersifat Non-Smoking Room (Bebas Asap Rokok); area merokok khusus tersedia di luar.') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 6: REKENING PEMBAYARAN & KEBIJAKAN -->
        <div id="section-payment" class="scroll-mt-32 app-surface p-5 sm:p-6 space-y-5">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-900">6. Rekening Tujuan Pembayaran & Durasi Booking</h2>
                    <p class="text-xs text-slate-500">Nomor rekening transfer yang tertera pada invoice, WhatsApp, dan portal bayar.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="bank_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nama Bank
                    </label>
                    <input type="text" id="bank_name" name="bank_name"
                        value="<?= e($settings['bank_name'] ?? 'BCA') ?>"
                        placeholder="Contoh: BCA / Mandiri / BNI"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>

                <div>
                    <label for="bank_account_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Nomor Rekening
                    </label>
                    <input type="text" id="bank_account_number" name="bank_account_number"
                        value="<?= e($settings['bank_account_number'] ?? '1234567890') ?>"
                        placeholder="Contoh: 8201928192"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>

                <div>
                    <label for="bank_account_holder" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Atas Nama (Pemilik Rekening)
                    </label>
                    <input type="text" id="bank_account_holder" name="bank_account_holder"
                        value="<?= e($settings['bank_account_holder'] ?? 'Owner Kos') ?>"
                        placeholder="Contoh: Budi Gunawan"
                        class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2">
                <div>
                    <label for="booking_duration_hours" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Durasi Expired Booking (Jam)
                    </label>
                    <div class="relative">
                        <input type="number" id="booking_duration_hours" name="booking_duration_hours" min="1" max="168"
                            value="<?= e($settings['booking_duration_hours'] ?? '24') ?>"
                            class="w-full min-h-[44px] px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition pr-16">
                        <span class="absolute right-4 top-3 text-xs font-bold text-slate-400 pointer-events-none">Jam</span>
                    </div>
                    <p class="mt-1 text-[11px] text-slate-500">Batas toleransi calon penghuni menyelesaikan pembayaran awal.</p>
                </div>

                <div>
                    <label for="contract_billing_mode" class="block text-xs font-semibold uppercase tracking-wider text-slate-700 mb-1.5">
                        Mode Kontrak & Perpanjangan
                    </label>
                    <?php $curContractMode = $settings['contract_billing_mode'] ?? 'rolling'; ?>
                    <select id="contract_billing_mode" name="contract_billing_mode"
                        class="w-full min-h-[44px] px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="rolling" <?= $curContractMode === 'rolling' ? 'selected' : '' ?>>Auto-Perpanjang Bulanan (Fleksibel)</option>
                        <option value="fixed" <?= $curContractMode === 'fixed' ? 'selected' : '' ?>>Kontrak Berjangka (Wajib Perpanjang)</option>
                    </select>
                    <p class="mt-1 text-[11px] text-slate-500">Pilih Fleksibel agar penghuni tidak perlu perpanjang tiap bulan (cukup ajukan Checkout saat pindah), atau Berjangka untuk komitmen durasi tetap.</p>
                </div>
            </div>
        </div>

        <!-- SECTION 7: CADANGAN DATABASE (BACKUP) -->
        <div id="section-backup" class="scroll-mt-32 app-surface p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                        <i data-lucide="database" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Cadangan Database (Database Backup)</h2>
                        <p class="text-xs text-slate-500">Unduh salinan arsip data database lengkap (.sql) untuk keperluan keamanan dan pencadangan.</p>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-1">
                    <h4 class="text-xs font-bold text-emerald-950 flex items-center gap-1.5">
                        <i data-lucide="shield-check" class="w-4 h-4 text-emerald-600"></i>
                        <span>Pencadangan Instan 1-Klik</span>
                    </h4>
                    <p class="text-xs text-emerald-800 leading-relaxed max-w-xl">
                        Mencakup seluruh tabel: data kamar, penyewa, kontrak, tagihan invoice, log pembayaran, riwayat transaksi, hingga tiket operasional.
                    </p>
                </div>
                <a href="<?= url('admin/backup') ?>" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-500/20 transition cursor-pointer shrink-0">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Unduh Backup SQL</span>
                </a>
            </div>
        </div>

        <!-- Sticky Bottom Save Bar -->
        <div class="sticky bottom-16 lg:bottom-4 z-20 p-3.5 sm:p-4 rounded-2xl bg-slate-900 text-white border border-slate-800 flex items-center justify-between gap-3">
            <p class="hidden sm:block text-xs text-slate-300">Perubahan langsung aktif di halaman beranda setelah disimpan.</p>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <a href="<?= url('owner/dashboard') ?>" class="min-h-[44px] px-4 rounded-xl text-xs font-bold text-slate-200 hover:bg-white/10 inline-flex items-center justify-center">Batal</a>
                <button type="submit" class="flex-1 sm:flex-initial min-h-[44px] px-5 rounded-xl bg-brand-accent hover:bg-brand-accent-hover text-white font-bold text-xs inline-flex items-center justify-center gap-1.5 transition-colors">
                    <i data-lucide="save" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </div>
    </form>
</div>
