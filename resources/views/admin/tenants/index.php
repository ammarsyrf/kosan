<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Data Penghuni</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5 tabular-nums"><?= count($tenants ?? []) ?> penghuni terdaftar.</p>
        </div>
        <a href="<?= url('admin/tenants/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5 transition-colors">
            <i data-lucide="user-plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Daftarkan Penghuni</span>
        </a>
    </div>

    <?php if ($actUrl = session('_flash.activation_url')): ?>
        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 space-y-2">
            <div class="text-sm font-bold text-slate-900">Tautan Aktivasi Akun Dibuat</div>
            <p class="text-xs text-slate-700">Kirim tautan ini ke calon penghuni (berlaku 48 jam, 1 kali pakai):</p>
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="text" readonly value="<?= e($actUrl) ?>" id="actLinkInput" aria-label="Tautan aktivasi"
                    class="flex-1 min-h-[44px] px-3 text-xs bg-white border border-blue-300 rounded-xl text-slate-900 select-all">
                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('actLinkInput').value); this.textContent='Tersalin';"
                    class="min-h-[44px] px-4 bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold rounded-xl shrink-0">
                    Salin Tautan
                </button>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($tenants)): ?>
        <div class="app-surface p-8 text-center space-y-2">
            <h2 class="text-sm font-bold text-slate-900">Belum ada data penghuni</h2>
            <p class="text-xs text-slate-600">Klik "Daftarkan Penghuni" untuk membuat akun penyewa baru.</p>
        </div>
    <?php else: ?>
        <!-- Mobile Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($tenants as $t): ?>
                <div class="app-surface p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h2 class="text-sm font-bold text-slate-900 truncate"><?= e($t->name) ?></h2>
                            <div class="text-xs text-slate-600 truncate"><?= e($t->phone ?: $t->email) ?></div>
                        </div>
                        <?php if ($t->status === 'active'): ?>
                            <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">Aktif</span>
                        <?php elseif ($t->status === 'pending'): ?>
                            <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Pending</span>
                        <?php else: ?>
                            <span class="shrink-0 px-2.5 py-0.5 rounded-lg text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">Nonaktif</span>
                        <?php endif; ?>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <?php if ($t->room_number): ?>
                            <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-800 border border-blue-200 font-bold">Kamar <?= e($t->room_number) ?></span>
                        <?php else: ?>
                            <span class="text-slate-600">Belum ada kontrak</span>
                        <?php endif; ?>
                        <?php if (!empty($t->id_card_photo)): ?>
                            <a href="<?= url($t->id_card_photo) ?>" target="_blank" rel="noopener" class="px-2 py-0.5 rounded-md bg-teal-50 text-teal-800 border border-teal-200 font-bold">Lihat KTP</a>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100">
                        <button type="button" onclick="openResetPasswordModal(<?= $t->id ?>, '<?= e(addslashes($t->name)) ?>', '<?= e(addslashes($t->email)) ?>')"
                                class="min-h-[44px] rounded-xl border border-amber-300 bg-amber-50 text-amber-900 text-xs font-bold">Reset PW</button>
                        <a href="<?= url("admin/tenants/{$t->id}/edit") ?>"
                           class="min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 text-xs font-bold inline-flex items-center justify-center">Ubah</a>
                        <form method="POST" action="<?= url("admin/tenants/{$t->id}/delete") ?>" onsubmit="return confirm('Hapus <?= e(addslashes($t->name)) ?>?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="w-full min-h-[44px] rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-bold">Hapus</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Desktop Table -->
        <div class="hidden xl:block app-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 whitespace-nowrap">
                        <tr>
                            <th class="px-5 py-3">Penghuni</th>
                            <th class="px-5 py-3">Kontak</th>
                            <th class="px-5 py-3">Kamar</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($tenants as $t): ?>
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="font-bold text-slate-900"><?= e($t->name) ?></div>
                                    <div class="text-xs text-slate-600 flex items-center gap-2 mt-0.5 tabular-nums">
                                        <span>NIK: <?= e($t->id_card_number ?: '-') ?></span>
                                        <?php if (!empty($t->id_card_photo)): ?>
                                            <a href="<?= url($t->id_card_photo) ?>" target="_blank" rel="noopener" class="text-[11px] font-bold text-teal-800 bg-teal-50 border border-teal-200 px-1.5 py-0.5 rounded">KTP</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs">
                                    <div class="text-slate-900 font-medium"><?= e($t->email) ?></div>
                                    <div class="text-slate-600 tabular-nums"><?= e($t->phone ?: '-') ?></div>
                                </td>
                                <td class="px-5 py-3.5 text-xs whitespace-nowrap">
                                    <?php if ($t->room_number): ?>
                                        <span class="inline-flex px-2.5 py-1 rounded-lg bg-blue-50 text-blue-800 border border-blue-200 font-bold whitespace-nowrap">Kamar <?= e($t->room_number) ?></span>
                                    <?php else: ?>
                                        <span class="text-slate-500">Belum ada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3.5">
                                    <?php if ($t->status === 'active'): ?>
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">Aktif</span>
                                    <?php elseif ($t->status === 'pending'): ?>
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">Menunggu Aktivasi</span>
                                    <?php else: ?>
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <?php if ($t->status === 'pending'): ?>
                                        <form method="POST" action="<?= url("admin/tenants/{$t->id}/resend-activation") ?>" class="inline mr-1" onsubmit="return confirm('Buat tautan aktivasi baru?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="min-h-[36px] px-2.5 rounded-lg border border-blue-200 bg-blue-50 text-blue-800 text-xs font-bold">Aktivasi</button>
                                        </form>
                                    <?php endif; ?>
                                    <button type="button" onclick="openResetPasswordModal(<?= $t->id ?>, '<?= e(addslashes($t->name)) ?>', '<?= e(addslashes($t->email)) ?>')"
                                            class="min-h-[36px] px-2.5 rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-900 text-xs font-bold">Reset PW</button>
                                    <a href="<?= url("admin/tenants/{$t->id}/edit") ?>"
                                       class="inline-flex items-center min-h-[36px] px-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold ml-1">Ubah</a>
                                    <form method="POST" action="<?= url("admin/tenants/{$t->id}/delete") ?>" class="inline ml-1" onsubmit="return confirm('Hapus data penghuni <?= e(addslashes($t->name)) ?>?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="min-h-[36px] px-2.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Reset Password Modal -->
    <div id="reset-pw-modal" class="fixed inset-0 z-50 hidden bg-slate-950/60 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="reset-pw-title">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 id="reset-pw-title" class="font-bold text-slate-900 text-base">Reset Password Penghuni</h3>
                <button type="button" onclick="closeResetPasswordModal()" aria-label="Tutup" class="w-10 h-10 rounded-lg text-slate-600 hover:bg-slate-100 flex items-center justify-center">
                    <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
                </button>
            </div>
            <form id="reset-pw-form" method="POST" action="" class="space-y-4">
                <?= csrf_field() ?>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div id="modal-tenant-name" class="font-bold text-slate-900 text-sm"></div>
                    <div id="modal-tenant-email" class="text-xs text-slate-600"></div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="new_password" class="text-xs font-bold text-slate-700">Kata Sandi Baru</label>
                        <button type="button" onclick="generateRandomPassword()" class="text-xs font-bold text-brand-primary hover:underline">Acak</button>
                    </div>
                    <input type="text" id="new_password" name="new_password" required minlength="6" placeholder="Min. 6 karakter"
                        class="w-full min-h-[44px] px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeResetPasswordModal()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openResetPasswordModal(tenantId, name, email) {
        const modal = document.getElementById('reset-pw-modal');
        document.getElementById('reset-pw-form').action = '<?= url("admin/tenants") ?>/' + tenantId + '/reset-password';
        document.getElementById('modal-tenant-name').textContent = name;
        document.getElementById('modal-tenant-email').textContent = email;
        const input = document.getElementById('new_password');
        input.value = '';
        modal.classList.remove('hidden');
        input.focus();
    }
    function closeResetPasswordModal() {
        document.getElementById('reset-pw-modal').classList.add('hidden');
    }
    function generateRandomPassword() {
        const words = ['kosan', 'kost', 'kamar', 'hunian', 'nyaman'];
        document.getElementById('new_password').value = words[Math.floor(Math.random() * words.length)] + Math.floor(1000 + Math.random() * 9000);
    }
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeResetPasswordModal(); });
    </script>
</div>
