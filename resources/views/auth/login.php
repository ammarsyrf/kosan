<?php
$old = session('_flash.old') ?? [];
$errors = session('_flash.errors') ?? [];
?>

<h1 class="text-lg font-bold text-slate-900 mb-1">Masuk ke Akun</h1>
<p class="text-xs text-slate-600 mb-5">Gunakan email terdaftar untuk mengakses dashboard atau portal penyewa.</p>

<form method="POST" action="<?= url('login') ?>" class="space-y-4">
    <?= csrf_field() ?>

    <div>
        <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required
            value="<?= e($old['email'] ?? '') ?>"
            placeholder="email@example.com"
            class="w-full px-3.5 py-2.5 min-h-[44px] bg-white border rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:ring-2 focus:ring-brand-primary focus:border-brand-primary transition <?= isset($errors['email']) ? 'border-rose-500' : 'border-slate-300' ?>">
        <?php if (isset($errors['email'])): ?>
            <p class="mt-1 text-xs font-medium text-rose-700"><?= e($errors['email'][0] ?? '') ?></p>
        <?php endif; ?>
    </div>

    <div>
        <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
        <div class="relative">
            <input id="password" name="password" type="password" autocomplete="current-password" required
                placeholder="Masukkan kata sandi"
                class="w-full pl-3.5 pr-12 py-2.5 min-h-[44px] bg-white border rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:ring-2 focus:ring-brand-primary focus:border-brand-primary transition <?= isset($errors['password']) ? 'border-rose-500' : 'border-slate-300' ?>">
            <button type="button" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute inset-y-0 right-0 w-11 flex items-center justify-center text-slate-600 hover:text-slate-900">
                <i data-lucide="eye" id="eye-icon" class="w-4 h-4" aria-hidden="true"></i>
            </button>
        </div>
        <?php if (isset($errors['password'])): ?>
            <p class="mt-1 text-xs font-medium text-rose-700"><?= e($errors['password'][0] ?? '') ?></p>
        <?php endif; ?>
    </div>

    <button id="submit-btn" type="submit"
        class="w-full min-h-[46px] flex justify-center items-center gap-2 py-2.5 px-4 rounded-xl text-sm font-bold text-white bg-brand-primary hover:bg-brand-primary-hover transition-colors">
        <span>Masuk</span>
    </button>
</form>

<!-- Akses cepat akun demo (lingkungan dev) -->
<div class="mt-6 pt-5 border-t border-slate-200">
    <p class="text-xs font-semibold text-slate-600 mb-2.5">Akses cepat akun demo:</p>
    <div class="grid grid-cols-3 gap-2">
        <button type="button" onclick="autoLogin('owner@kost.com', 'password123')" class="min-h-[44px] px-2 py-2 bg-slate-50 hover:bg-slate-100 text-slate-800 border border-slate-300 rounded-xl text-xs font-bold transition-colors">
            Owner
        </button>
        <button type="button" onclick="autoLogin('admin@kost.com', 'password123')" class="min-h-[44px] px-2 py-2 bg-slate-50 hover:bg-slate-100 text-slate-800 border border-slate-300 rounded-xl text-xs font-bold transition-colors">
            Admin
        </button>
        <button type="button" onclick="autoLogin('budi@gmail.com', 'password123')" class="min-h-[44px] px-2 py-2 bg-slate-50 hover:bg-slate-100 text-slate-800 border border-slate-300 rounded-xl text-xs font-bold transition-colors">
            Penghuni
        </button>
    </div>
</div>

<p class="mt-5 text-center text-xs text-slate-600">
    Penghuni baru? <a href="<?= url('activate') ?>" class="font-bold text-brand-primary hover:underline">Aktivasi akun di sini</a>
</p>

<script>
function autoLogin(email, password) {
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const submitBtn = document.getElementById('submit-btn');
    if (!emailInput || !passwordInput) return;
    emailInput.value = email;
    passwordInput.value = password;
    if (submitBtn) {
        submitBtn.textContent = 'Memproses masuk...';
        submitBtn.disabled = true;
    }
    const form = emailInput.closest('form');
    if (form) form.submit();
}

function togglePassword() {
    const pwd = document.getElementById('password');
    const icon = document.getElementById('eye-icon');
    if (!pwd) return;
    const isPwd = pwd.type === 'password';
    pwd.type = isPwd ? 'text' : 'password';
    if (icon) icon.setAttribute('data-lucide', isPwd ? 'eye-off' : 'eye');
    if (window.lucide) lucide.createIcons();
}
</script>
