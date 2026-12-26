<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Fasilitas Kamar</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Master daftar fasilitas yang bisa dipilih di tiap kamar.</p>
        </div>
        <a href="<?= url('admin/rooms') ?>" class="self-start sm:self-auto min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center gap-1.5 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
            <span>Kembali ke Kamar</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <div class="lg:col-span-1">
            <div class="app-surface p-4 sm:p-5 space-y-4 lg:sticky lg:top-20">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900">
                        <?= !empty($editFacility) ? 'Ubah Fasilitas' : 'Tambah Fasilitas' ?>
                    </h2>
                    <?php if (!empty($editFacility)): ?>
                        <a href="<?= url('admin/facilities') ?>" class="text-xs font-bold text-slate-600 hover:text-slate-900">Batal</a>
                    <?php endif; ?>
                </div>

                <form method="POST" action="<?= !empty($editFacility) ? url("admin/facilities/{$editFacility->id}") : url('admin/facilities') ?>" class="space-y-3.5">
                    <?= csrf_field() ?>
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 mb-1">Nama Fasilitas</label>
                        <input type="text" id="name" name="name" required placeholder="Contoh: Kulkas Mini"
                            value="<?= e($editFacility->name ?? '') ?>"
                            class="w-full min-h-[44px] px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                    </div>
                    <div>
                        <label for="icon" class="block text-xs font-bold text-slate-700 mb-1">Nama Ikon (Lucide)</label>
                        <input type="text" id="icon" name="icon" value="<?= e($editFacility->icon ?? 'check') ?>"
                            placeholder="tv, wifi, bed, wind"
                            class="w-full min-h-[44px] px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                    </div>
                    <div>
                        <label for="description" class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                        <textarea id="description" name="description" rows="2" placeholder="Spesifikasi singkat (opsional)"
                            class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none"><?= e($editFacility->description ?? '') ?></textarea>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold transition-colors">
                            <?= !empty($editFacility) ? 'Perbarui' : 'Simpan Fasilitas' ?>
                        </button>
                        <?php if (!empty($editFacility)): ?>
                            <a href="<?= url('admin/facilities') ?>" class="min-h-[44px] px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <?php if (empty($facilities)): ?>
                <div class="app-surface p-8 text-center text-xs text-slate-600">Belum ada fasilitas tersimpan.</div>
            <?php else: ?>
                <div class="app-surface divide-y divide-slate-100 overflow-hidden">
                    <?php foreach ($facilities as $fac): ?>
                        <?php $editing = !empty($editFacility) && (int)$editFacility->id === (int)$fac->id; ?>
                        <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 <?= $editing ? 'bg-blue-50/60' : 'hover:bg-slate-50' ?> transition-colors">
                            <div class="flex items-start gap-3 min-w-0">
                                <span class="w-9 h-9 rounded-lg bg-slate-100 text-brand-primary flex items-center justify-center shrink-0">
                                    <i data-lucide="<?= e($fac->icon ?: 'check') ?>" class="w-4 h-4" aria-hidden="true"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="text-sm font-bold text-slate-900 truncate"><?= e($fac->name) ?></div>
                                    <div class="text-xs text-slate-600 mt-0.5"><?= e($fac->description ?: 'Tanpa keterangan') ?></div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 sm:flex items-center gap-2 shrink-0">
                                <a href="<?= url("admin/facilities?edit_id={$fac->id}") ?>" class="min-h-[40px] px-3 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold inline-flex items-center justify-center gap-1">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5" aria-hidden="true"></i> Ubah
                                </a>
                                <form method="POST" action="<?= url("admin/facilities/{$fac->id}/delete") ?>" onsubmit="return confirm('Hapus fasilitas <?= e(addslashes($fac->name)) ?>?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="w-full min-h-[40px] px-3 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold inline-flex items-center justify-center gap-1">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5" aria-hidden="true"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
