<?php
$bizName = setting('business_name', config('app.name', 'Kost Zenerie'));
$bizAddress = setting('business_address', 'Jl. Kost Nyaman No. 10');
$bizPhoneRaw = preg_replace('/[^0-9]/', '', (string)setting('business_phone', '081234567890'));
if (str_starts_with($bizPhoneRaw, '0')) {
    $bizPhoneRaw = '62' . substr($bizPhoneRaw, 1);
}
$waUrl = "https://wa.me/{$bizPhoneRaw}?text=" . rawurlencode("Halo Pengelola {$bizName}, saya ingin bertanya mengenai aturan dan ketentuan sewa kamar.");

$rules = [
    [
        'num' => '01',
        'icon' => 'moon',
        'label' => 'Jam Tenang',
        'title' => setting('landing_rule1_title', 'Jam Tenang & Kunjungan Tamu'),
        'desc' => setting('landing_rule1_desc', 'Jam tenang berlaku pukul 22.00 - 06.00 WIB untuk menjaga kenyamanan istirahat seluruh penghuni. Tamu diterima di ruang tamu bersama dan meninggalkan area kos paling lambat pukul 22.00 WIB.'),
        'note' => 'Akses mandiri 24 jam khusus penghuni terdaftar.',
    ],
    [
        'num' => '02',
        'icon' => 'key-round',
        'label' => 'Keamanan',
        'title' => setting('landing_rule2_title', 'Keamanan & Kunci Akses'),
        'desc' => setting('landing_rule2_desc', 'Gerbang utama dilengkapi akses mandiri dan pantauan CCTV di area koridor serta parkir. Kunci kamar bersifat pribadi dan tidak diperbolehkan dipinjamkan atau digandakan tanpa izin pengelola.'),
        'note' => 'Wajib mengunci gerbang kembali setelah masuk atau keluar.',
    ],
    [
        'num' => '03',
        'icon' => 'sparkles',
        'label' => 'Kebersihan',
        'title' => setting('landing_rule3_title', 'Kebersihan & Dapur Bersama'),
        'desc' => setting('landing_rule3_desc', 'Area bersama (dapur, kulkas, dispenser, dan jemuran) wajib dirapikan dan dibersihkan kembali setelah digunakan. Sampah kamar diikat rapi dan diletakkan di tempat sampah utama.'),
        'note' => 'Buang sampah rutin di tempat yang sudah disediakan.',
    ],
    [
        'num' => '04',
        'icon' => 'calendar-check',
        'label' => 'Pembayaran',
        'title' => setting('landing_rule4_title', 'Sewa & Pemberitahuan Checkout'),
        'desc' => setting('landing_rule4_desc', 'Sewa bulanan dibayarkan sebelum tanggal jatuh tempo sesuai kontrak. Jika berencana pindah atau selesai sewa, mohon konfirmasi ke pengelola minimal H-14 sebelum tanggal tagihan berikutnya.'),
        'note' => 'Pembayaran terverifikasi tercatat otomatis di portal.',
    ],
    [
        'num' => '05',
        'icon' => 'zap',
        'label' => 'Utilitas',
        'title' => setting('landing_rule5_title', 'Penggunaan Listrik & Elektronik'),
        'desc' => setting('landing_rule5_desc', 'Matikan AC, lampu, dan alat elektronik saat meninggalkan kamar demi keselamatan bersama. Penggunaan peralatan daya tinggi seperti oven, pemanas air portabel, atau kulkas tambahan wajib dikonfirmasikan ke pengelola.'),
        'note' => 'Laporkan kendala listrik atau AC lewat menu Perbaikan.',
    ],
    [
        'num' => '06',
        'icon' => 'ban',
        'label' => 'Larangan Keras',
        'title' => setting('landing_rule6_title', 'Bebas Asap Rokok & Narkoba'),
        'desc' => setting('landing_rule6_desc', 'Dilarang keras membawa atau mengonsumsi narkotika, minuman keras, zat berbahaya, senjata tajam, serta melakukan perjudian. Seluruh kamar ber-AC adalah area bebas asap rokok; merokok hanya di area terbuka yang ditentukan.'),
        'note' => 'Pelanggaran berat berakibat pemutusan sewa sepihak.',
    ],
];
?>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10 space-y-8">
    <!-- Header -->
    <div class="space-y-3 border-b border-slate-200 pb-6">
        <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-xs font-semibold text-slate-600">
            <a href="<?= url() ?>" class="hover:text-brand-primary transition-colors">Beranda</a>
            <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-slate-400" aria-hidden="true"></i>
            <span class="text-slate-900 font-bold">Tata Tertib</span>
        </nav>
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div class="space-y-1.5 max-w-2xl">
                <h1 class="fluid-h2 font-extrabold text-slate-900 tracking-tight">
                    <?= e(setting('landing_rules_title', 'Tata Tertib & Ketentuan Sewa')) ?>
                </h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    <?= e(setting('landing_rules_subtitle', 'Berlaku untuk seluruh penghuni demi menjaga ketenangan, kebersihan, dan keamanan tinggal bersama.')) ?>
                </p>
            </div>
            <?php if (auth_check() && in_array(strtolower(auth_user()['role'] ?? ''), ['owner', 'admin'], true)): ?>
                <a href="<?= url('admin/settings#section-rules') ?>" class="self-start sm:self-auto min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center gap-1.5 shrink-0">
                    <i data-lucide="pencil" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Ubah Aturan</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Rules Grid (Always Visible, Clear & Scannable) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
        <?php foreach ($rules as $r): ?>
            <?php $isBan = $r['num'] === '06'; ?>
            <article class="bg-white rounded-2xl border <?= $isBan ? 'border-rose-200' : 'border-slate-200' ?> p-5 flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="w-10 h-10 rounded-xl <?= $isBan ? 'bg-rose-50 text-rose-700' : 'bg-slate-100 text-brand-primary' ?> flex items-center justify-center shrink-0">
                            <i data-lucide="<?= e($r['icon']) ?>" class="w-5 h-5" aria-hidden="true"></i>
                        </span>
                        <span class="text-[11px] font-bold px-2.5 py-1 rounded-lg <?= $isBan ? 'bg-rose-50 text-rose-800 border border-rose-200' : 'bg-slate-100 text-slate-700' ?> tabular-nums">
                            <?= e($r['num']) ?> &middot; <?= e($r['label']) ?>
                        </span>
                    </div>
                    <h2 class="text-base font-bold text-slate-900 leading-snug"><?= e($r['title']) ?></h2>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed"><?= e($r['desc']) ?></p>
                </div>
                <div class="pt-3 border-t border-slate-100 text-xs font-semibold <?= $isBan ? 'text-rose-700' : 'text-slate-700' ?>">
                    <?= e($r['note']) ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <!-- Bottom Agreement & Action Band -->
    <section class="bg-slate-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div class="space-y-1.5 max-w-2xl">
            <h2 class="text-lg sm:text-xl font-extrabold">Setuju dengan aturan di atas?</h2>
            <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                Seluruh ketentuan dicantumkan dalam surat perjanjian sewa resmi <?= e($bizName) ?> (<?= e($bizAddress) ?>) saat check-in dan serah terima kunci.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2.5 shrink-0">
            <a href="<?= url('katalog') ?>" class="min-h-[44px] px-5 rounded-xl bg-brand-accent hover:bg-brand-accent-hover text-white text-sm font-bold inline-flex items-center justify-center transition-colors">
                Lihat Kamar Tersedia
            </a>
            <a href="<?= e($waUrl) ?>" target="_blank" rel="noopener" class="min-h-[44px] px-5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
                <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
                <span>Tanya Pengelola</span>
            </a>
        </div>
    </section>
</div>
