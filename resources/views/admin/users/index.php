<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Akun & Akses</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Kelola akun owner, admin, dan penghuni serta reset kata sandi.</p>
        </div>
        <div class="grid grid-cols-2 sm:flex gap-2">
            <a href="<?= url('admin/tenants/create') ?>" class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="user-plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Penghuni</span>
            </a>
            <a href="<?= url('admin/users/create') ?>" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
                <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                <span>Tambah Admin</span>
            </a>
        </div>
    </div>

    <!-- Compact Role Filter & Search -->
    <div class="app-surface p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
            <?php
            $roleTabs = [
                'all' => "Semua ({$stats['total']})",
                'owner' => "Owner ({$stats['owner']})",
                'admin' => "Admin ({$stats['admin']})",
                'tenant' => "Penghuni ({$stats['tenant']})",
            ];
            foreach ($roleTabs as $key => $tabLabel):
                $active = $currentFilter === $key;
                $href = $key === 'all' ? url('admin/users') : url("admin/users?role={$key}");
            ?>
                <a href="<?= $href ?>" class="shrink-0 min-h-[40px] px-3.5 rounded-xl text-xs font-bold inline-flex items-center transition-colors <?= $active ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
                    <?= e($tabLabel) ?>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="relative w-full sm:w-64">
            <label for="user-search-input" class="sr-only">Cari nama atau email</label>
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true"></i>
            <input type="text" id="user-search-input" placeholder="Cari nama / email"
                class="w-full min-h-[44px] pl-9 pr-3 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
        </div>
    </div>

    <?php if (empty($users)): ?>
        <div class="app-surface p-8 text-center text-xs text-slate-600">Belum ada pengguna yang sesuai dengan filter.</div>
    <?php else: ?>
        <!-- Mobile Card List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 xl:hidden">
            <?php foreach ($users as $u): ?>
                <?php
                $role = strtolower($u['role_name'] ?? 'tenant');
                $roleLabel = $role === 'owner' ? 'Owner' : ($role === 'admin' ? 'Admin' : 'Penghuni');
                $roleClass = $role === 'owner' ? 'bg-indigo-50 text-indigo-800 border-indigo-200' : ($role === 'admin' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200');
                $isSelf = (int)$u['id'] === (int)session('user.id');
                ?>
                <div class="app-surface p-4 space-y-3 user-row" data-search="<?= e(strtolower($u['name'] . ' ' . $u['email'] . ' ' . ($u['phone'] ?? ''))) ?>">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-slate-900 truncate"><?= e($u['name']) ?></div>
                            <div class="text-xs text-slate-600 truncate"><?= e($u['email']) ?></div>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-lg text-[11px] font-bold border <?= $roleClass ?>"><?= $roleLabel ?></span>
                    </div>
                    <div class="flex items-center justify-between text-xs text-slate-600">
                        <span class="tabular-nums"><?= e($u['phone'] ?: '-') ?></span>
                        <span class="font-bold <?= $u['status'] === 'active' ? 'text-emerald-700' : ($u['status'] === 'pending' ? 'text-amber-700' : 'text-slate-600') ?>">
                            <?= $u['status'] === 'active' ? 'Aktif' : ($u['status'] === 'pending' ? 'Menunggu' : 'Nonaktif') ?>
                        </span>
                    </div>
                    <div class="grid <?= !$isSelf ? 'grid-cols-3' : 'grid-cols-2' ?> gap-2 pt-2 border-t border-slate-100">
                        <button type="button" onclick="openUserResetModal(<?= $u['id'] ?>, '<?= e(addslashes($u['name'])) ?>', '<?= e(addslashes($u['email'])) ?>', '<?= $role ?>')"
                            class="min-h-[44px] rounded-xl border border-amber-300 bg-amber-50 text-amber-900 text-xs font-bold">Reset PW</button>
                        <a href="<?= url("admin/users/{$u['id']}/edit") ?>"
                            class="min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 text-xs font-bold inline-flex items-center justify-center">Ubah</a>
                        <?php if (!$isSelf): ?>
                            <form method="POST" action="<?= url("admin/users/{$u['id']}/delete") ?>" onsubmit="return confirm('Hapus akun <?= e(addslashes($u['name'])) ?>?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="w-full min-h-[44px] rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-bold">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Desktop Table -->
        <div class="hidden xl:block app-surface overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600">
                        <tr>
                            <th class="px-5 py-3">Pengguna</th>
                            <th class="px-5 py-3">Role</th>
                            <th class="px-5 py-3">Telepon</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        <?php foreach ($users as $u): ?>
                            <?php
                            $role = strtolower($u['role_name'] ?? 'tenant');
                            $roleLabel = $role === 'owner' ? 'Owner' : ($role === 'admin' ? 'Admin' : 'Penghuni');
                            $roleClass = $role === 'owner' ? 'bg-indigo-50 text-indigo-800 border-indigo-200' : ($role === 'admin' ? 'bg-blue-50 text-blue-800 border-blue-200' : 'bg-emerald-50 text-emerald-800 border-emerald-200');
                            $isSelf = (int)$u['id'] === (int)session('user.id');
                            ?>
                            <tr class="hover:bg-slate-50 user-row" data-search="<?= e(strtolower($u['name'] . ' ' . $u['email'] . ' ' . ($u['phone'] ?? ''))) ?>">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">
                                        <?= e($u['name']) ?>
                                        <?php if (!empty($u['room_number'])): ?>
                                            <span class="ml-1 px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold">Kamar <?= e($u['room_number']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="text-slate-600"><?= e($u['email']) ?></div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border <?= $roleClass ?>"><?= $roleLabel ?></span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-700 tabular-nums"><?= e($u['phone'] ?: '-') ?></td>
                                <td class="px-5 py-3.5 font-bold <?= $u['status'] === 'active' ? 'text-emerald-700' : ($u['status'] === 'pending' ? 'text-amber-700' : 'text-slate-600') ?>">
                                    <?= $u['status'] === 'active' ? 'Aktif' : ($u['status'] === 'pending' ? 'Menunggu Aktivasi' : 'Nonaktif') ?>
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <button type="button" onclick="openUserResetModal(<?= $u['id'] ?>, '<?= e(addslashes($u['name'])) ?>', '<?= e(addslashes($u['email'])) ?>', '<?= $role ?>')"
                                        class="min-h-[36px] px-2.5 rounded-lg border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-900 text-xs font-bold">Reset PW</button>
                                    <a href="<?= url("admin/users/{$u['id']}/edit") ?>"
                                        class="inline-flex items-center min-h-[36px] px-2.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold ml-1">Ubah</a>
                                    <?php if (!$isSelf): ?>
                                        <form method="POST" action="<?= url("admin/users/{$u['id']}/delete") ?>" class="inline ml-1" onsubmit="return confirm('Hapus akun <?= e(addslashes($u['name'])) ?>?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="min-h-[36px] px-2.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold">Hapus</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <!-- Reset Password Modal -->
    <div id="user-reset-modal" class="fixed inset-0 z-50 hidden bg-slate-950/60 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="user-reset-title">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-md w-full p-5 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                <h3 id="user-reset-title" class="font-bold text-slate-900 text-base">Reset Kata Sandi</h3>
                <button type="button" onclick="closeUserResetModal()" aria-label="Tutup" class="w-10 h-10 rounded-lg text-slate-600 hover:bg-slate-100 flex items-center justify-center">
                    <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
                </button>
            </div>
            <form id="user-reset-form" method="POST" action="" class="space-y-4">
                <?= csrf_field() ?>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between gap-2">
                        <div id="modal-user-name" class="font-bold text-slate-900 text-sm"></div>
                        <span id="modal-user-role" class="px-2 py-0.5 rounded bg-slate-200 text-slate-800 text-[10px] font-bold uppercase"></span>
                    </div>
                    <div id="modal-user-email" class="text-xs text-slate-600"></div>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="modal_new_password" class="text-xs font-bold text-slate-700">Kata Sandi Baru</label>
                        <button type="button" onclick="generateRandomUserPassword()" class="text-xs font-bold text-brand-primary hover:underline">Acak</button>
                    </div>
                    <input type="text" id="modal_new_password" name="new_password" required minlength="6" placeholder="Min. 6 karakter"
                        class="w-full min-h-[44px] px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeUserResetModal()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const searchInput = document.getElementById('user-search-input');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('.user-row').forEach(row => {
            row.style.display = (row.getAttribute('data-search') || '').includes(q) ? '' : 'none';
        });
    });
}
function openUserResetModal(userId, name, email, role) {
    const modal = document.getElementById('user-reset-modal');
    document.getElementById('user-reset-form').action = '<?= url("admin/users") ?>/' + userId + '/reset-password';
    document.getElementById('modal-user-name').textContent = name;
    document.getElementById('modal-user-email').textContent = email;
    document.getElementById('modal-user-role').textContent = role.toUpperCase();
    const input = document.getElementById('modal_new_password');
    input.value = '';
    modal.classList.remove('hidden');
    input.focus();
}
function closeUserResetModal() { document.getElementById('user-reset-modal').classList.add('hidden'); }
function generateRandomUserPassword() {
    const words = ['kosan', 'admin', 'aman', 'lancar', 'nyaman'];
    document.getElementById('modal_new_password').value = words[Math.floor(Math.random() * words.length)] + Math.floor(1000 + Math.random() * 9000);
}
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeUserResetModal(); });
</script>
