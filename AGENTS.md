# Project Rules: Kost Zenerie

Aturan wajib untuk semua agent yang bekerja di repo ini (`c:\laravel10\kosan`).

## 1. Handoff & `changelogs.md`

- **Sebelum mulai task**: baca `changelogs.md` (bagian **Status Terakhir** & **Pending / Next**) supaya tahu perubahan sebelumnya dan pekerjaan yang belum selesai.
- **Setiap selesai perubahan** (fitur, bugfix, redesign, refactor, test, config, atau sebelum limit/berhenti): **wajib update `changelogs.md`**, tambahkan entry baru paling atas dengan format:
  - Tanggal & waktu (`YYYY-MM-DD HH:MM`)
  - Ringkasan singkat perubahan
  - File yang diubah/ditambah/dihapus
  - Status verifikasi (hasil `php -l`, `php tests/test_all_routes.php`, dll.)
  - Status Git (belum commit / sudah commit hash + push)
  - Pending / Next (apa yang harus dilanjutkan agent berikutnya, termasuk risiko/catatan penting)

## 2. Alur Kerja Otomatis

Ikuti urutan ini setiap ada perubahan kode:

1. **Edit Lokal** — buat perubahan minimal & lengkap di workspace lokal. Jangan sentuh file di luar scope.
2. **Testing** — wajib verifikasi sebelum commit:
   - `php -l <setiap file .php yang diubah>`
   - `php tests/test_all_routes.php` (semua route harus PASS, 0 Failed)
   - Tambahkan/update test jika ada logic baru atau bugfix non-trivial.
3. **Update `changelogs.md`** — catat hasil perubahan, verifikasi, dan pending items.
4. **Commit & Push** — otomatis commit perubahan yang sudah lolos test dengan pesan jelas (`feat:`, `fix:`, `chore:`, `refactor:`, `docs:`) lalu `git push` ke branch aktif. Jangan commit file sensitif (`.env`, dump DB, kredensial).
5. **Deploy** — **JANGAN deploy otomatis.** Tunggu konfirmasi eksplisit dari user ("deploy sekarang", "gas deploy", dll.) sebelum menjalankan perintah deploy ke server/hosting.

## 3. Konvensi Repo

- PHP native + MySQL + Tailwind CDN (tanpa build step).
- Server lokal dev: `php -S 127.0.0.1:8000 -t public public/index.php`.
- Nama sistem: **Kost Zenerie**.
- UI: mobile-first, kontras WCAG AA, tap target >= 44px, `tabular-nums` untuk angka/nominal, tanpa em dash (`—`).
- Jangan hapus atau ubah data DB produksi/utama tanpa konfirmasi user.
