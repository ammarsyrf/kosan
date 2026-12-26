<?php
$bizName = setting('business_name', config('app.name', 'Kost Zenerie'));
$bizAddress = setting('business_address', 'Jl. Kost Nyaman No. 10');
$bizPhone = setting('business_phone', '081234567890');
$bookingHours = (string)setting('booking_duration_hours', '24');
$bizPhoneRaw = preg_replace('/[^0-9]/', '', (string)$bizPhone);
if (str_starts_with($bizPhoneRaw, '0')) {
    $bizPhoneRaw = '62' . substr($bizPhoneRaw, 1);
}
$waUrl = "https://wa.me/{$bizPhoneRaw}?text=" . rawurlencode("Halo Pengelola {$bizName}, saya ingin bertanya mengenai Syarat & Ketentuan layanan.");

$sections = [
    [
        'num' => '01',
        'title' => 'Ketentuan Umum',
        'body' => "Dengan mengakses situs {$bizName}, mengajukan booking, atau menyewa kamar di {$bizAddress}, Anda menyetujui seluruh syarat dan ketentuan yang tercantum di halaman ini serta tata tertib hunian yang berlaku.",
    ],
    [
        'num' => '02',
        'title' => 'Reservasi & Konfirmasi Booking',
        'body' => "Ketersediaan kamar di situs diperbarui mengikuti data pengelola. Setelah pengajuan booking tercatat, calon penghuni wajib menyelesaikan konfirmasi dan pembayaran awal maksimal {$bookingHours} jam agar unit tetap terkunci. Booking yang melewati batas waktu dapat dibatalkan otomatis.",
    ],
    [
        'num' => '03',
        'title' => 'Pembayaran, Tagihan & Perpanjangan',
        'body' => 'Tarif sewa dibayarkan setiap periode sesuai kontrak aktif melalui transfer bank resmi atau pembayaran tunai yang dicatat admin. Bukti transfer diunggah melalui portal penghuni untuk diverifikasi. Pengajuan perpanjangan sewa maupun early checkout dilakukan melalui portal atau konfirmasi langsung ke pengelola minimal H-14 sebelum jatuh tempo.',
    ],
    [
        'num' => '04',
        'title' => 'Kewajiban Penghuni & Penggunaan Fasilitas',
        'body' => 'Penghuni wajib menjaga kebersihan, ketertiban, keamanan, dan keutuhan fasilitas kamar maupun area bersama. Kerusakan akibat pemakaian di luar kewajaran atau kelalaian dapat dikenakan biaya perbaikan sesuai estimasi aktual. Seluruh kamar ber-AC bebas asap rokok, serta dilarang membawa narkotika, minuman keras, atau barang berbahaya.',
    ],
    [
        'num' => '05',
        'title' => 'Pembatalan & Pengembalian Dana (Refund)',
        'body' => 'Ketentuan pembatalan sewa, pemindahan jadwal masuk, dan pengembalian dana (bila ada) mengikuti kesepakatan kontrak sewa masing-masing unit serta kebijakan pengelola. Hubungi pengelola untuk verifikasi tertulis sebelum melakukan pembayaran.',
    ],
    [
        'num' => '06',
        'title' => 'Akun Portal Penghuni',
        'body' => 'Akses portal penghuni bersifat pribadi. Penghuni bertanggung jawab menjaga kerahasiaan kata sandi dan tautan aktivasi akun. Jika terdapat aktivitas mencurigakan atau lupa kata sandi, segera laporkan kepada pengelola untuk dilakukan reset akses.',
    ],
    [
        'num' => '07',
        'title' => 'Perubahan Ketentuan',
        'body' => "Pengelola {$bizName} dapat memperbarui syarat dan ketentuan ini sewaktu-waktu sesuai kebutuhan operasional. Perubahan akan ditampilkan pada halaman ini beserta tanggal pembaruan terbaru.",
    ],
];
?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
    <div class="space-y-3 border-b border-slate-200 pb-6">
        <a href="<?= url() ?>" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-primary hover:underline min-h-[36px]">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
            <span>Kembali ke Beranda</span>
        </a>
        <h1 class="fluid-h1 font-extrabold text-slate-900 tracking-tight">Syarat & Ketentuan</h1>
        <p class="text-sm text-slate-600 leading-relaxed">
            Ketentuan penggunaan layanan, booking, pembayaran, dan hunian di <?= e($bizName) ?>.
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
            <h2 class="text-base font-bold">Ada pertanyaan tentang syarat sewa?</h2>
            <p class="text-xs sm:text-sm text-slate-300">Baca juga <a href="<?= url('aturan') ?>" class="underline underline-offset-4 text-white hover:text-slate-200">Tata Tertib Kos</a> atau <a href="<?= url('kebijakan-privasi') ?>" class="underline underline-offset-4 text-white hover:text-slate-200">Kebijakan Privasi</a>.</p>
        </div>
        <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener" class="shrink-0 min-h-[44px] px-5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors">
            <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
            <span>Hubungi Pengelola</span>
        </a>
    </div>
</div>
