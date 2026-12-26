<?php
$bizPhone = preg_replace('/[^0-9]/', '', (string)setting('business_phone', '081234567890'));
if (str_starts_with($bizPhone, '0')) $bizPhone = '62' . substr($bizPhone, 1);
?>
<div class="space-y-5">
    <div class="space-y-1.5">
        <h1 class="text-lg font-extrabold text-slate-900">Aktivasi Akun Penghuni</h1>
        <p class="text-xs text-slate-600 leading-relaxed">
            <?= e($error ?? 'Tautan aktivasi tidak ditemukan. Masukkan kode token yang dikirim pengelola lewat WhatsApp.') ?>
        </p>
    </div>

    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3">
        <div class="text-xs font-bold text-slate-900">Masukkan kode token manual</div>
        <form method="GET" action="<?= url('activate') ?>" class="flex flex-col sm:flex-row gap-2">
            <label for="token_input" class="sr-only">Token aktivasi</label>
            <input id="token_input" type="text" name="token" required placeholder="Tempel token aktivasi di sini"
                   class="flex-1 min-h-[44px] px-3.5 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
            <button type="submit" class="min-h-[44px] px-5 bg-brand-primary hover:bg-brand-primary-hover text-white rounded-xl text-sm font-bold shrink-0">
                Buka
            </button>
        </form>
        <p class="text-xs text-slate-600 leading-relaxed">
            Belum punya token? Admin akan mengirim tautan aktivasi ke WhatsApp Anda setelah data penyewa terdaftar.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
        <a href="https://wa.me/<?= e($bizPhone) ?>?text=Halo%20Admin%20Kost,%20saya%20ingin%20meminta%20tautan%20aktivasi%20akun%20penghuni." target="_blank" rel="noopener"
           class="min-h-[44px] px-4 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
            <i data-lucide="message-circle" class="w-4 h-4" aria-hidden="true"></i>
            <span>Minta Token WA</span>
        </a>
        <a href="<?= url('login') ?>" class="min-h-[44px] px-4 border border-slate-300 bg-white hover:bg-slate-100 text-slate-900 rounded-xl text-xs font-bold inline-flex items-center justify-center transition-colors">
            Ke Halaman Masuk
        </a>
    </div>
</div>
