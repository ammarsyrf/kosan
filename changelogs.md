# Changelogs & Agent Handoff — Kost Zenerie

> File ini wajib dibaca di awal sesi dan diperbarui setiap selesai perubahan. Entry terbaru selalu di paling atas.

---

## Status Terakhir (2026-12-26 19:26)

- **Branch / Last Commit:** `120b1a1` (`chore: track tenant uploads directory`)
- **Working Tree:** Banyak perubahan lokal belum di-commit (redesign UI semua halaman + `/aturan` + Three.js 3D kost di `home.php` + `AGENTS.md` + `changelogs.md`).
- **Server Lokal:** `http://127.0.0.1:8000` (`php -S 127.0.0.1:8000 -t public public/index.php`).
- **Verifikasi Terakhir:** `php -l resources/views/home.php` OK, `php tests/test_all_routes.php` -> **55 Passed, 0 Failed**.
- **Deploy:** Menunggu konfirmasi user.

### Pending / Next (untuk agent berikutnya)

1. Cek visual Three.js 3D kost di `http://localhost:8000` (hard refresh `Ctrl+Shift+R`) dan tangani feedback user bila ada (kamera, proporsi, performa, fallback CDN).
2. Jika user oke dengan semua perubahan lokal saat ini, jalankan commit & push sesuai alur di `AGENTS.md`.
3. Tunggu instruksi eksplisit user sebelum deploy.

---

## Riwayat Perubahan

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
