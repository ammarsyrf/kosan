<?php
$bizName = setting('business_name', config('app.name', 'Kost Zenerie'));
$bizAddress = setting('business_address', 'Jl. Kost Nyaman No. 10');
$bizPhone = setting('business_phone', '081234567890');
$bizPhoneRaw = preg_replace('/[^0-9]/', '', (string)$bizPhone);
if (str_starts_with($bizPhoneRaw, '0')) {
    $bizPhoneRaw = '62' . substr($bizPhoneRaw, 1);
}
$waUrl = "https://wa.me/{$bizPhoneRaw}?text=" . rawurlencode("Halo Pengelola {$bizName}, saya ingin bertanya mengenai Kebijakan Privasi dan data pribadi saya.");

$sections = [
    [
        'num' => '01',
        'title' => 'Data yang Kami Kumpulkan',
        'body' => "Saat Anda mendaftar sebagai penghuni atau mengajukan booking di {$bizName}, kami dapat mengumpulkan data identitas seperti nama lengkap, nomor telepon/WhatsApp, alamat email, nomor/foto kartu identitas (KTP/SIM/KTM), riwayat kontrak, tagihan, bukti pembayaran, serta laporan kerusakan kamar.",
    ],
    [
        'num' => '02',
        'title' => 'Tujuan Penggunaan Data',
        'body' => 'Data digunakan semata-mata untuk operasional pengelolaan kos: verifikasi identitas penghuni, pembuatan kontrak sewa digital, penerbitan dan verifikasi tagihan/pembayaran, pengiriman pengingat tagihan & pengumuman penting (termasuk melalui WhatsApp), serta penanganan tiket pemeliharaan kamar.',
    ],
    [
        'num' => '03',
        'title' => 'Penyimpanan & Keamanan Data',
        'body' => 'Kami menjaga kerahasiaan data pribadi menggunakan kontrol akses berbasis peran (Owner, Admin, dan Penghuni), enkripsi kata sandi, serta perlindungan CSRF/sesi aman pada portal. Dokumen identitas hanya dapat diakses oleh pengelola yang berwenang.',
    ],
    [
        'num' => '04',
        'title' => 'Pembagian Data ke Pihak Ketiga',
        'body' => 'Kami tidak menjual atau menyewakan data pribadi penghuni kepada pihak ketiga. Data hanya diteruskan sebatas yang diperlukan untuk pengiriman notifikasi resmi (seperti gateway WhatsApp) atau apabila diwajibkan oleh ketentuan hukum yang berlaku.',
    ],
    [
        'num' => '05',
        'title' => 'Cookie & Sesi Browser',
        'body' => 'Situs ini menggunakan cookie sesi fungsional agar fitur login, keamanan formulir, dan navigasi portal penghuni berjalan dengan baik. Kami tidak menggunakan cookie iklan lintas situs.',
    ],
    [
        'num' => '06',
        'title' => 'Hak Penghuni atas Data Pribadi',
        'body' => 'Anda berhak meminta pembaruan data kontak, penjelasan mengenai data yang tersimpan, atau penghapusan akun/dokumen setelah masa sewa dan seluruh kewajiban administrasi selesai sesuai ketentuan arsip yang berlaku.',
    ],
    [
        'num' => '07',
        'title' => 'Kontak Pengelola',
        'body' => "Untuk pertanyaan terkait privasi atau permintaan pembaruan data, hubungi pengelola {$bizName} di {$bizAddress} atau WhatsApp {$bizPhone}.",
    ],
];
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
    <div class="space-y-3 border-b border-slate-200 pb-6">
        <a href="<?= url() ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-primary hover:underline min-h-[36px]">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
            <span>Kembali ke Beranda</span>
        </a>
        <h1 class="fluid-h1 font-extrabold text-slate-900 tracking-tight">Kebijakan Privasi</h1>
        <p class="text-sm text-slate-600 leading-relaxed">
            Penjelasan bagaimana <?= e($bizName) ?> mengumpulkan, menggunakan, dan melindungi data pribadi calon penghuni serta penghuni aktif.
            Terakhir diperbarui: <span class="font-semibold text-slate-800 tabular-nums"><?= date('d M Y') ?></span>.
        </p>
    </div>

    <div class="space-y-4">
        <?php foreach ($sections as $sec): ?>
            <article class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 space-y-2">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-slate-900 text-white text-[11px] font-extrabold flex items-center justify-center shrink-0 tabular-nums">
                        <?= e($sec['num']) ?>
                    </span>
                    <h2 class="text-base font-bold text-slate-900"><?= e($sec['title']) ?></h2>
                </div>
                <p class="text-sm text-slate-600 leading-relaxed"><?= e($sec['body']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="bg-slate-900 text-white rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1">
            <h2 class="text-base font-bold">Butuh bantuan terkait data pribadi?</h2>
            <p class="text-xs sm:text-sm text-slate-300">Lihat juga <a href="<?= url('syarat-ketentuan') ?>" class="underline underline-offset-4 text-white hover:text-slate-200">Syarat & Ketentuan</a> atau <a href="<?= url('aturan') ?>" class="underline underline-offset-4 text-white hover:text-slate-200">Tata Tertib Kos</a>.</p>
        </div>
        <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener" class="shrink-0 min-h-[44px] px-5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors">
            <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
            <span>Hubungi Pengelola</span>
        </a>
    </div>
</div>
