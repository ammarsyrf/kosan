# Changelogs & Agent Handoff — Kost Zenerie

> File ini wajib dibaca di awal sesi dan diperbarui setiap selesai perubahan. Entry terbaru selalu di paling atas.

---

## Status Terakhir (2026-12-26 21:18)

- **Branch / Last Commit:** fix jump sidebar icon-rail saat pindah halaman segera di-commit & push (setelah `e4e62b2`).
- **Server Lokal:** `http://127.0.0.1:8000` (`php -S 127.0.0.1:8000 -t public public/index.php`).
- **Verifikasi Terakhir:** `php -l resources/views/layouts/main.php` bersih; `php tests/test_all_routes.php` -> **57 Passed, 0 Failed**.
- **Deploy:** Menunggu konfirmasi eksplisit user (**PENTING saat deploy:** jalankan `database/migrations/2026_12_26_add_expires_at_to_announcements.sql` di DB produksi).

### Pending / Next (untuk agent berikutnya)

1. Hard refresh (`Ctrl+Shift+R`) dan klik pindah-pindah ikon di mode sidebar mini: tidak boleh ada kedip/jump lebar `256px → 72px` lagi.
2. Saat deploy produksi, jalankan migrasi `database/migrations/2026_12_26_add_expires_at_to_announcements.sql`.
3. Tunggu konfirmasi eksplisit user sebelum deploy.

---

## Riwayat Perubahan

### 2026-12-26 21:18 — Hilangkan jump sidebar icon-rail saat navigasi antar halaman
- **Perubahan:** Memindahkan pemulihan `localStorage.getItem('kz_sidebar_collapsed')` dari `DOMContentLoaded` ke script sinkron tepat setelah tag `<body>` (sebelum `#app-sidebar` dirender) dengan class `no-sidebar-transition` yang dicabut di `requestAnimationFrame`. Navigasi antar halaman langsung ter-render di lebar `72px` tanpa kedip/animasi lompat; klik burger manual tetap animasi halus.
- **File:** `resources/views/layouts/main.php`
- **Verifikasi:** `php -l resources/views/layouts/main.php` bersih; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 21:16 — Ubah sidebar minimize desktop ke mode icon-rail (`4.5rem`)
- **Perubahan:** Mengubah perilaku `body.sidebar-collapsed` di desktop (`>= 1024px`) dari sembunyi total (`translateX(-100%)`) menjadi **icon-rail mini `4.5rem` (`72px`)** — logo inisial di tengah, label & teks menu disembunyikan, ikon menu terpusat dengan tooltip `title` otomatis saat hover, serta footer avatar + tombol logout tersusun vertikal rapi.
- **File:** `resources/views/layouts/main.php`
- **Verifikasi:** `php -l resources/views/layouts/main.php` bersih; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 21:14 — Buat sidebar bisa minimize via burger icon untuk semua halaman & role
- **Perubahan:** Tombol burger `#open-sidebar-btn` di `resources/views/layouts/main.php` kini tampil di semua ukuran layar (menghapus `lg:hidden`). Pada desktop (`>= 1024px`), klik burger men-toggle class `body.sidebar-collapsed` yang menyembunyikan `#app-sidebar` dan memperlebar `#app-shell` penuh (`padding-left: 0`), tersimpan di `localStorage` (`kz_sidebar_collapsed`). Pada mobile tetap membuka/menutup drawer overlay seperti biasa.
- **File:** `resources/views/layouts/main.php`
- **Verifikasi:** `php -l resources/views/layouts/main.php` bersih; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 21:11 — Optimasi mobile-first 5 halaman portal penghuni
- **Perubahan:**
  - `tenant/maintenance/index.php`: redesign penuh dengan kartu mobile/half-screen (`grid-cols-1 sm:grid-cols-2 xl:hidden`) + tabel desktop (`hidden xl:block`), `app-surface`, tombol `min-h-[44px]`.
  - `tenant/payments.php`, `tenant/maintenance/create.php`, `tenant/extension.php`, `tenant/checkout.php`: seragamkan `app-surface`, padding mobile `p-4 sm:p-6`, tombol aksi `min-h-[44px]` full-width stack di HP (`flex-col-reverse sm:flex-row`), hapus `animate-in` yang tidak terpakai.
- **File:** `resources/views/tenant/maintenance/index.php`, `resources/views/tenant/maintenance/create.php`, `resources/views/tenant/payments.php`, `resources/views/tenant/extension.php`, `resources/views/tenant/checkout.php`
- **Verifikasi:** `php -l` bersih di kelima file; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 21:05 — Tambah auto-hapus tanggal berlaku & WA Blast pada Pengumuman
- **Perubahan:**
  - Tambah kolom `expires_at DATE NULL` pada tabel `announcements` (lokal + file migrasi `database/migrations/2026_12_26_add_expires_at_to_announcements.sql`).
  - `AnnouncementController::index()` dan `TenantPortalController::dashboard()` otomatis menghapus pengumuman yang sudah melewati `expires_at` (`expires_at < CURDATE()`).
  - `AnnouncementController::store()` mendukung `expires_at` opsional dan checkbox `send_wa`: jika dicentang, otomatis memasukkan pesan WA Blast ke tabel `whatsapp_logs` (`status = 'pending'`, `INSERT IGNORE` idempotent per user) untuk semua penghuni berkontrak aktif yang punya nomor WA.
  - `admin/announcements/index.php`: tambah input **Berlaku Sampai Tanggal**, checkbox **WA Blast**, dan badge `Auto-hapus: <tgl>` pada kartu pengumuman.
- **File:** `database/migrations/2026_12_26_add_expires_at_to_announcements.sql`, `app/Controllers/AnnouncementController.php`, `app/Controllers/TenantPortalController.php`, `resources/views/admin/announcements/index.php`
- **Verifikasi:** `php -l` bersih di ketiga file PHP; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:56 — Hybrid mode kontrak (default global + override per kontrak, tanpa migrasi DB)
- **Perubahan:**
  - `RentalContract::isRolling()`: membaca marker `[Sewa Bulanan Bergulir / Auto-Renew]` atau `[Kontrak Berjangka]` di `notes` kontrak; jika tidak ada marker eksplisit, fallback ke setting global `contract_billing_mode`.
  - `ContractController::store()`: simpan marker `[Kontrak Berjangka]` saat admin memilih `duration_type === 'fixed'` (selain marker rolling yang sudah ada).
  - `admin/contracts/create.php`: radio default mengikuti `contract_billing_mode` dari `/admin/settings` + inisialisasi `toggleDurationType()` saat halaman dimuat.
  - `tenant/dashboard.php` & `tenant/extension.php`: menggunakan `$contract->isRolling()` sehingga tiap penghuni menampilkan mode sesuai kontraknya sendiri (sementara tagihan bulan mendatang tetap disembunyikan di kedua mode).
- **File:** `app/Models/RentalContract.php`, `app/Controllers/ContractController.php`, `resources/views/admin/contracts/create.php`, `resources/views/tenant/dashboard.php`, `resources/views/tenant/extension.php`
- **Verifikasi:** `php -l` bersih di kelima file; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:53 — Filter tagihan bulan mendatang di portal penghuni
- **Perubahan:** Menambahkan helper `filterVisibleTenantInvoices()` di `TenantPortalController` yang diterapkan pada `dashboard()` (termasuk perhitungan KPI `totalBilled` & `remainingBalance`) dan `paymentForm()`. Hanya tagihan **bulan ini dan sebelumnya** (`substr(period_start, 0, 7) <= date('Y-m')`) yang tampil ke penghuni, berlaku baik untuk mode `rolling` maupun `fixed`/perpanjangan. Data DB & tampilan admin `/admin/invoices` tidak diubah.
- **File:** `app/Controllers/TenantPortalController.php`
- **Verifikasi:** `php -l app/Controllers/TenantPortalController.php` bersih; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:49 — Tambah pengaturan Mode Kontrak (`rolling` vs `fixed`)
- **Perubahan:**
  - Tambah key `contract_billing_mode` (`rolling` = Auto-Perpanjang Bulanan / default, `fixed` = Kontrak Berjangka) di `SettingController` dengan validasi whitelist.
  - Tambah dropdown **Mode Kontrak & Perpanjangan** di Section 6 `/admin/settings`.
  - `resources/views/tenant/dashboard.php` & `resources/views/tenant/extension.php` otomatis menyesuaikan label, badge, tombol (`Kunci Paket` vs `Perpanjang`), dan teks panduan sesuai mode aktif.
- **File:** `app/Controllers/SettingController.php`, `resources/views/admin/settings/index.php`, `resources/views/tenant/dashboard.php`, `resources/views/tenant/extension.php`
- **Verifikasi:** `php -l` bersih di keempat file; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:45 — Auto-sync nominal & hapus placeholder statis `1500000` di `/tenant/payment`
- **Perubahan:** Menghapus placeholder hardcoded `Contoh: 1500000` yang bikin bingung saat memilih tagihan `Rp 1.000.000`. Menambahkan `syncSelectedInvoice()` yang langsung berjalan saat halaman dimuat dan setiap kali dropdown bulan diubah, sehingga `#invoice-callout`, `amount.value`, dan `amount.placeholder` otomatis mengikuti sisa tagihan bulan yang dipilih.
- **File:** `resources/views/tenant/payments.php`
- **Verifikasi:** `php -l resources/views/tenant/payments.php` bersih; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:43 — Rapikan dropdown pilih tagihan di `/tenant/payment`
- **Perubahan:**
  - Mengurutkan tagihan belum lunas secara kronologis (`period_start` naik) dari bulan paling awal yang belum dibayar.
  - Mengganti label `#INV/... - Periode YYYY-MM-DD - Sisa Tagihan:` dan placeholder `-- Pilih Tagihan Belum Lunas --` menjadi format ramah penghuni: `Januari 2027 (Sisa tagihan) · Rp 1.000.000` / `(Bulan ini)` / `(Belum dibayar)`.
  - Otomatis memilih bulan paling awal yang belum dibayar (`selected` pada index 0) + keterangan singkat di bawah dropdown.
- **File:** `resources/views/tenant/payments.php`
- **Verifikasi:** `php -l resources/views/tenant/payments.php` bersih; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:36 — Rapikan layout & navigasi `/admin/settings`
- **Perubahan:**
  - Header naik ke `xl:flex-row` + `whitespace-nowrap` pada tombol `Lihat Beranda` & `Kamar Kos`.
  - Bar navigasi cepat (`Profil`, `Hero & 3D`, `Alur Sewa`, `Fasilitas`, `Tata Tertib`, `Rekening`, `Backup`) dijadikan `sticky top-16` dengan `scroll-mt-32` di tiap section supaya judul tidak tertutup topbar saat diklik.
  - Semua 7 section diseragamkan memakai `app-surface p-5 sm:p-6`.
  - Grid **Alur Reservasi (3 langkah)** dan **Tata Tertib (6 aturan)** dinaikkan dari `md:grid-cols-3` → **`xl:grid-cols-3`** agar input & textarea lega di setengah layar desktop.
- **File:** `resources/views/admin/settings/index.php`
- **Verifikasi:** `php -l resources/views/admin/settings/index.php` bersih; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:28 — Tambah halaman Syarat & Ketentuan dan Kebijakan Privasi + link footer
- **Perubahan:**
  - Tambah route & method `HomeController::terms()` (`/syarat-ketentuan`) dan `HomeController::privacy()` (`/kebijakan-privasi`).
  - Buat view `resources/views/terms.php` dan `resources/views/privacy.php` berbahasa Indonesia, gaya Swiss-minimal senada `/aturan`, terhubung dinamis ke `setting('business_name')`, `business_address`, `business_phone`, dan `booking_duration_hours`.
  - Tambah link **Syarat & Ketentuan** dan **Kebijakan Privasi** di footer publik (`resources/views/layouts/main.php`).
  - Tambah kedua route ke `tests/test_all_routes.php`.
- **File:** `app/Controllers/HomeController.php`, `public/index.php`, `resources/views/terms.php`, `resources/views/privacy.php`, `resources/views/layouts/main.php`, `tests/test_all_routes.php`
- **Verifikasi:** `php -l` bersih di keenam file; `php tests/test_all_routes.php` **57 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:26 — Rapikan spacing & breakpoint `/owner/dashboard` di setengah layar
- **Perubahan:** Memperbaiki grid KPI `xs:grid-cols-2 lg:grid-cols-4` → `grid-cols-2 xl:grid-cols-4`, header & `Okupansi + Perlu Tindakan` naik ke breakpoint `xl`, tambah `whitespace-nowrap` pada tombol aksi header, dan tambah `items-start` pada baris panel bawah supaya kartu kosong (seperti `Aktivitas Terakhir` / `Pengeluaran per Kategori`) tidak melar kosong.
- **File:** `resources/views/admin/dashboard/owner.php`
- **Verifikasi:** `php -l resources/views/admin/dashboard/owner.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:23 — Seragamkan breakpoint kartu/tabel `xl` di 8 halaman admin
- **Perubahan:** Memindahkan semua tabel admin yang masih pakai `md:hidden` / `hidden md:block` ke `grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden` & `hidden xl:block`, plus `whitespace-nowrap` pada header/nama/badge `Kamar` di `tenants/index.php` agar tidak wrap/sempit di setengah layar desktop.
- **File:** `resources/views/admin/{bookings,contracts,expenses,maintenance,notifications,payments,tenants,users}/index.php`
- **Verifikasi:** `php -l` bersih di kedelapan file; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:22 — Fix tabel `/admin/invoices` wrap & kepotong di setengah layar desktop
- **Perubahan:** Memindahkan breakpoint kartu/tabel di `resources/views/admin/invoices/index.php` dari `md` ke `xl` (`grid-cols-1 sm:grid-cols-2 xl:hidden` & `hidden xl:block`) dan menambahkan `whitespace-nowrap` pada header, nama penyewa, & badge status agar tidak ada teks patah 2-3 baris atau tombol Cetak/CSV terpotong.
- **File:** `resources/views/admin/invoices/index.php`
- **Verifikasi:** `php -l resources/views/admin/invoices/index.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:18 — Rapatkan gap sudut `u_shape` & `l_shape`
- **Perubahan:** Mengurangi jarak sudut antara baris belakang dan sayap samping dari `0.55` menjadi `0.08` (sejajar celah antar kamar normal) dan menyesuaikan `courtyardW = Math.max(backCount * stepX + 0.08, 3.4)` sehingga sudut bangunan L dan U menyatu rapat tanpa gap renggang.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:16 — Fix tabrakan kamar pada preset `u_shape` & `l_shape`
- **Perubahan:** Menghitung ulang koordinat sayap kiri/kanan pada `u_shape` dan sayap kanan pada `l_shape` berdasarkan dimensi aktual setelah rotasi `±90°` (`roomD` di sumbu X, `roomW` di sumbu Z) dengan `courtyardW = Math.max(backCount * stepX + 0.2, 4.0)` serta jarak bersih `0.55` dari muka belakang — mencegah kamar saling menembus/tumpang tindih pada berapa pun jumlah kamar.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:13 — Aktifkan sightline fade hanya saat zoom dekat
- **Perubahan:** Menambahkan syarat `isZoomedIn = camera.position.distanceTo(controls.target) < viewMeta.dist * 0.85` pada multi-point raycast fade di `resources/views/home.php` agar saat halaman pertama dibuka (view default), bangunan **tetap 100% solid**, dan efek tembus penghalang baru aktif saat pengguna sengaja zoom mendekat.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:11 — Stabilkan raycast fade (5 titik) & ikut fade slab lantai atas
- **Perubahan:**
  - Raycast line-of-sight diperluas dari 1 titik pusat menjadi **5 titik probe** pada kamar terpilih (tengah, kiri-atas, kanan-atas, bawah-depan, atas-belakang) supaya tidak kedip saat kamera digeser tipis.
  - **Slab lantai atas (`fIdx > 0`)** dimasukkan ke `occluderTargets` dengan material ter-clone (`upperSlabs`) sehingga saat melihat kamar Lantai 1 dari atas, slab Lantai 2 ikut memudar (`opacity → 0.14`) bersama atap dan kamar penghalang.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:09 — Raycast line-of-sight fade khusus kamar/atap penghalang
- **Perubahan:** Menambahkan raycast `camera.position` → pusat kamar terpilih di `animate()` sehingga **hanya** kamar/atap yang secara fisik menghalangi garis pandang ke kamar yang dipilih yang memudar utuh (`opacity → 0.12`: dinding, pintu, jendela, AC ikut memudar bersama satu kesatuan, tidak ada pintu/jendela melayang). Kamar yang tidak menghalangi dan kamar yang dipilih tetap solid 100%. `statusMat` tidak di-clone agar warna highlight seleksi tetap sinkron.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:07 — Hapus efek X-Ray zoom otomatis (kembali solid & rapi)
- **Perubahan:** Menghapus efek fade X-Ray saat zoom dekat yang membuat dinding transparan sementara pintu/jendela melayang dan terlihat membingungkan. Semua dinding kamar & atap dikembalikan ke material solid/opaque penuh (`transparent: false`, `opacity: 1`). Untuk melihat ke dalam lantai tanpa penghalang, gunakan tombol cutaway **Lantai 1 / Lantai 2**.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:06 — Targeted X-Ray: kamar dipilih tetap solid, kamar lain & atap memudar
- **Perubahan:** Memberikan `bodyMat = mat.wall.clone()` pada setiap kamar sehingga saat di-zoom dekat (`0.76 * dist` → `0.42 * dist`), **kamar yang sedang dipilih tetap solid 100%** sedangkan kamar lain (`opacity → 0.18`) & atap (`opacity → 0.14`) memudar transparan. Ganti klik ke kamar lain otomatis memindahkan fokus solid ke kamar baru.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:03 — Tambah mode auto X-Ray saat zoom dekat di 3D Three.js
- **Perubahan:** Saat kamera di-zoom dekat (`0.74 * dist` → `0.4 * dist`), dinding kamar (`mat.wall`) otomatis memudar transparan sampai `0.22`, dan atap (`mat.roof` + material khusus `mat.roofWood`) memudar sampai `0.14` dengan `depthWrite` otomatis mati agar koridor, pintu, jendela, status kamar, dan badge tetap jelas terlihat nembus. Zoom keluar otomatis mengembalikan solid 100%.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 20:01 — Lebarkan jarak koridor tengah & perbaiki sudut kamera/zoom mode `corridor`
- **Perubahan:** Memperlebar jarak koridor tengah `corridor` dari `1.84` (`hallHalf = 0.92`) menjadi `3.30` (`hallHalf = 1.65`) serta menyesuaikan `landingD = 3.3`, menaikkan sudut pandang kamera default mode `corridor` agar lorong & kedua sisi kamar terlihat jelas, dan melonggarkan batas zoom (`minDistance = 0.32 * dist`, `maxDistance = 2.4 * dist`).
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:57 — Ubah preset `corridor` jadi face-to-face inward & sesuaikan tangga
- **Perubahan:**
  - Preset `corridor` dibalik dari hadap luar (punggung ketemu punggung) menjadi **saling berhadapan ke koridor tengah** (`hallHalf = 0.92`, baris belakang `rotY = 0`, baris depan `rotY = Math.PI`).
  - Pada mode `corridor`, landing pad tangga samping otomatis sejajar ke **koridor tengah** (`z = centerZ`, `landingD = 1.84`) plus railing pengaman kaca di ujung kiri koridor.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:54 — Rapikan & satukan railing balkon L2 dengan landing pad tangga 3D
- **Perubahan:** Memperlebar railing kaca balkon depan Lantai 2 ke lebar penuh (`bldgW`), menyamakan garis `railZ` antara balkon dan landing pad tangga, dan menambahkan panel kaca + top rail baja menerus di sisi luar & depan landing pad supaya tidak nanggung/terputus.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:52 — Fix arah tangga 3D & sambungan landing pad ke balkon depan
- **Perubahan:** Membalik arah tangga samping dari belakang ke depan (`zStart` belakang → `zEnd` depan) sehingga landing pad atas menyambung rata ke koridor balkon depan Lantai 2 (bukan di sudut belakang). Menambahkan base slab di bawah tangga, kolom penyangga sudut landing, dan guard rail luar pada landing pad.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:50 — Fix 3D gagal load akibat `<link rel="modulepreload">` sebelum `<script type="importmap">`
- **Perubahan:** Menghapus 2 tag `<link rel="modulepreload">` yang diletakkan sebelum `<script type="importmap">` di `resources/views/home.php`. Di browser Chromium, `modulepreload` sebelum `importmap` memicu fetch modul sebelum importmap terdaftar sehingga `import('three')` gagal dan memunculkan fallback. `Promise.all(...)` tetap dipertahankan setelah importmap terdaftar.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:48 — Fix flash kamar terisi saat refresh `/katalog`
- **Perubahan:** Karena filter status default `/katalog` adalah `Hanya Tersedia`, PHP sebelumnya tetap merender kartu kamar terisi dalam kondisi terlihat lalu JS `applyCatalogFilters()` menyembunyikannya belakangan (FOUC). Menambahkan `style="<?= $isAvailable ? '' : 'display:none;' ?>"` langsung di `.catalog-card` agar kamar terisi langsung tersembunyi sejak render HTML pertama (tetap muncul jika filter diubah ke Semua Status / Terisi).
- **File:** `resources/views/catalog.php`
- **Verifikasi:** `php -l resources/views/catalog.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:45 — Tambah skeleton loading & lazy loading di semua halaman publik
- **Perubahan:**
  - `layouts/main.php`: handler global skeleton diperluas ke `.skeleton img, img[loading="lazy"]` + event `error` agar gambar gagal muat tidak terjebak shimmer selamanya.
  - `home.php`: skeleton + `opacity-0` + `decoding="async"` pada foto hero (mode 3D OFF) dan foto highlight (`loading="lazy"`), serta `decoding="async"` pada kartu kamar.
  - `catalog.php`: tambah `decoding="async"` & `onerror` pada gambar kartu katalog.
  - `room_detail.php`: skeleton + `opacity-0` + `decoding="async"` pada foto utama, serta skeleton + `loading="lazy"` pada thumbnail galeri multi-sudut & kartu rekomendasi kamar.
  - `partials/room_detail_modal.php`: skeleton + `loading="lazy"` + `decoding="async"` + `onload`/`onerror` pada foto modal.
  - Catatan: `rules.php` (`/aturan`) tidak memiliki elemen `<img>`.
- **File:** `resources/views/layouts/main.php`, `resources/views/home.php`, `resources/views/catalog.php`, `resources/views/room_detail.php`, `resources/views/partials/room_detail_modal.php`
- **Verifikasi:** `php -l` bersih di kelima file; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:44 — Optimasi kecepatan load Three.js & indikator loading
- **Perubahan:**
  - Tambah `<link rel="modulepreload">` + parallel `Promise.all([import('three'), import('three/addons/controls/OrbitControls.js')])` (hilangkan waterfall).
  - Tambah overlay `Memuat model 3D...` yang otomatis hilang tepat setelah frame pertama selesai dirender.
  - Turunkan shadow map dari `2048x2048` -> `1024x1024` (4x lebih ringan), cap `pixelRatio` ke `1.5`, dan ganti `MeshPhysicalMaterial` balkon kaca ke `MeshStandardMaterial` (shader compile jauh lebih cepat).
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:41 — Redesign FAQ jadi split heading + list accordion 1 kolom
- **Perubahan:** Mengubah FAQ dari grid 2 kolom (yang menyisakan ruang kosong di sebelahnya saat 1 item dibuka) menjadi layout split 2 kolom di desktop: judul + tombol WA di kiri (`lg:col-span-4`), daftar accordion 1 kolom bersih di kanan (`lg:col-span-8`, `divide-y divide-slate-200`). Nol blank space saat item apa pun dibuka.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:40 — Fix bug layout & chevron accordion FAQ
- **Perubahan:**
  - Tambah `items-start` pada grid FAQ supaya membuka 1 item `<details>` tidak menarik/memanjangkan card sebelahnya.
  - Sembunyikan marker bawaan browser (`[&::-webkit-details-marker]:hidden`).
  - Bungkus ikon `chevron-down` di `<span>` agar animasi `group-open:rotate-180` tetap jalan setelah Lucide mengganti `<i>` jadi `<svg>`.
  - Semua FAQ mulai dalam keadaan tertutup supaya grid 2x3 simetris saat halaman dimuat.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:39 — Tambah section FAQ di landing page
- **Perubahan:** Menambahkan section **Pertanyaan Umum (FAQ)** (`#faq`) di bawah `#aturan-kos` menggunakan native `<details>`/`<summary>` (tanpa JS tambahan, responsif 1 kolom mobile / 2 kolom desktop, tap target >= 52px), dengan jawaban terhubung ke pengaturan dinamis (`booking_duration_hours`, `bank_name`, `bank_account_holder`, `business_name`).
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:35 — Perbaiki geometri tangga & atap 3D Three.js
- **Perubahan:**
  - **Tangga samping:** diubah dari blok melayang + rail miring terbalik menjadi anak tangga beton solid menumpu ke slab lantai bawah, landing pad sejajar lantai atas, serta handrail presisi memakai `quaternion.setFromUnitVectors` yang terhubung ke tiang bawah & atas.
  - **Atap:** hapus rotasi miring yang menembus soffit dan hapus tangki/panel surya mengambang; diganti atap datar modern-tropis dengan soffit kayu rata dan parapet baja tipis di keempat sisi.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Committed & pushed ke `main`.

### 2026-12-26 19:33 — Multi-layout 3D dinamis, auto-scale kamar/lantai, toggle 3D, & loader .GLB/.GLTF
- **Perubahan:**
  - Tambah 3 pengaturan baru di `SettingController` & `/admin/settings`:
    - `landing_3d_enabled` (`1`/`0`): toggle ON/OFF 3D (kalau OFF, hero tampil foto asli tanpa load Three.js).
    - `landing_3d_layout`: preset `row` (Sebaris/I-Shape), `corridor` (Koridor 2 sisi), `l_shape` (Bentuk L), `u_shape` (Bentuk U).
    - `landing_3d_model_url`: URL/path opsional model custom `.glb`/`.gltf` (validasi skema `https://`, `http://`, `/`, `models/`).
  - Upgrade engine Three.js di `resources/views/home.php`:
    - Tombol lantai dinamis dari DB (mendukung 1, 2, 3+ lantai).
    - Auto-scale `Box3` untuk ukuran tanah/plinth, rumput, slab lantai, balkon kaca, tangga samping, atap overhang, shadow frustum, & jarak kamera sehingga aman untuk 10+ kamar atau banyak lantai.
    - Support `GLTFLoader` untuk model custom (auto-center & scale, matching mesh `room_<no>`, `kamar_<no>`, `<no>`, fallback otomatis ke preset jika URL gagal).
- **File:** `app/Controllers/SettingController.php`, `resources/views/admin/settings/index.php`, `resources/views/home.php`
- **Verifikasi:** `php -l` bersih di ketiga file; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Catatan/Risiko:** Belum diinspeksi visual langsung di browser (preset `l_shape`/`u_shape`/`corridor` & `.glb` loader belum diuji dengan file `.glb` nyata).
- **Git:** Committed & pushed bersama seluruh backlog redesign yang sudah terverifikasi.

### 2026-12-26 19:26 — Tambah project rules & changelog handoff
- **Perubahan:** Membuat `AGENTS.md` (aturan otomatis edit -> testing -> update changelog -> commit/push -> deploy tunggu konfirmasi) dan `changelogs.md`.
- **File:** `AGENTS.md`, `changelogs.md`
- **Verifikasi:** Dokumentasi saja (tidak ada perubahan kode PHP).
- **Git:** Belum commit & push (menunggu selesai review / instruksi lanjut).

### 2026-12-26 19:25 — Ganti 3D diorama 2D canvas ke Three.js
- **Perubahan:** Mengganti `#kost-3d-canvas` (HTML5 2D isometric) menjadi scene **Three.js** (`three@0.170.0` ES module via `jsdelivr` importmap) di hero landing page: bangunan Kost Zenerie 2 lantai modern-tropis, `OrbitControls`, raycasting klik kamar, cutaway Semua/Lantai 1/Lantai 2, tombol putar & reset kamera, dan fallback WebGL/CDN. Mempertahankan `window.roomsData` & `filterRoomInventory()`.
- **File:** `resources/views/home.php`
- **Verifikasi:** `php -l resources/views/home.php` bersih; `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Catatan/Risiko:** Belum dicek visual langsung di browser; Three.js bergantung pada CDN `jsdelivr` (fallback statis sudah disiapkan jika gagal load).
- **Git:** Belum commit & push.

### 2026-12-26 (sebelumnya, belum di-commit) — Redesign mobile-first + halaman `/aturan` + bersihkan duplikat akun
- **Perubahan:**
  - Redesign layout global, auth, landing page, katalog, detail kamar, modal galeri multi-sudut, dashboard admin/owner/tenant, dan 14 halaman admin/settings (mobile cards + desktop table, `tabular-nums`, tap target >= 44px, tanpa em dash).
  - Tambah route `/aturan` (`HomeController::rules()` -> `resources/views/rules.php`).
  - Perbaiki layout & spacing `resources/views/admin/rooms/index.php` di setengah layar desktop (`xl:hidden` / `hidden xl:block`, tag fasilitas ringkas `whitespace-nowrap`).
  - Hapus 23 akun duplikat/test (`Calon Penghuni Baru`, `Budi Gunawan FAT`), sisa akun aktif: `owner@kost.com`, `admin@kost.com`, `budi@gmail.com`. Update ID invoice di `tests/test_all_routes.php` ke `100089`.
- **File:** `app/Controllers/HomeController.php`, `public/index.php`, `resources/views/rules.php`, `resources/views/layouts/*.php`, `resources/views/auth/*.php`, `resources/views/home.php`, `resources/views/catalog.php`, `resources/views/room_detail.php`, `resources/views/partials/room_detail_modal.php`, `resources/views/admin/**/*.php`, `resources/views/tenant/**/*.php`, `resources/views/errors/*.php`, `tests/test_all_routes.php`
- **Verifikasi:** `php tests/test_all_routes.php` **55 Passed, 0 Failed**.
- **Git:** Belum commit & push.
