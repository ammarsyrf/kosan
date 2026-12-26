<?php
$errors = session('_flash.errors') ?? [];
?>

<div class="space-y-5">
    <div class="space-y-1.5">
        <h1 class="text-lg font-extrabold text-slate-900">Aktivasi Akun Penghuni</h1>
        <?php if (!empty($tenant['name'])): ?>
            <p class="text-xs font-semibold text-brand-primary bg-blue-50 border border-blue-200 rounded-xl px-3 py-2">
                <?= e($tenant['name']) ?> (<?= e($tenant['email'] ?? '') ?>)
            </p>
        <?php endif; ?>
        <p class="text-xs text-slate-600 leading-relaxed">Buat kata sandi baru minimal 8 karakter untuk mulai menggunakan portal penghuni.</p>
    </div>

    <form method="POST" action="<?= url('activate') ?>" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= e($token) ?>">

        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru</label>
            <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                class="w-full min-h-[44px] px-3.5 py-2.5 bg-white border rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none <?= isset($errors['password']) ? 'border-rose-500' : 'border-slate-300' ?>">
            <?php if (isset($errors['password'])): ?>
                <p class="mt-1 text-xs font-medium text-rose-700"><?= e($errors['password'][0]) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Kata Sandi</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password"
                placeholder="Ketik ulang kata sandi baru"
                class="w-full min-h-[44px] px-3.5 py-2.5 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
        </div>

        <button type="submit" class="w-full min-h-[46px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-sm font-bold transition-colors">
            Aktifkan Akun
        </button>
    </form>
</div>
