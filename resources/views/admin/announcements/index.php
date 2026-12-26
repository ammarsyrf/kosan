<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Pengumuman Kost</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">Pesan yang tayang otomatis muncul di dashboard seluruh penghuni.</p>
        </div>
        <button type="button" onclick="openAnnouncementModal()" class="min-h-[44px] px-4 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold inline-flex items-center justify-center gap-1.5">
            <i data-lucide="plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            <span>Buat Pengumuman</span>
        </button>
    </div>

    <?php if (empty($announcements)): ?>
        <div class="app-surface p-8 text-center space-y-2 border-dashed">
            <h2 class="text-sm font-bold text-slate-900">Belum ada pengumuman</h2>
            <p class="text-xs text-slate-600">Buat pengumuman untuk jadwal perawatan, aturan baru, atau informasi penting lain.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php foreach ($announcements as $a): ?>
                <article class="app-surface p-4 sm:p-5 flex flex-col justify-between gap-3">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 text-[11px]">
                                <span class="px-2 py-0.5 rounded-lg font-bold border <?= $a['is_active'] ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-700 border-slate-200' ?>">
                                    <?= $a['is_active'] ? 'Tayang' : 'Nonaktif' ?>
                                </span>
                                <span class="text-slate-600 tabular-nums"><?= date('d M Y, H:i', strtotime($a['created_at'])) ?></span>
                            </div>
                            <form method="POST" action="<?= url("admin/announcements/{$a['id']}/delete") ?>" onsubmit="return confirm('Hapus pengumuman ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" aria-label="Hapus pengumuman" class="min-w-[40px] min-h-[40px] rounded-lg text-slate-500 hover:text-rose-700 hover:bg-rose-50 inline-flex items-center justify-center transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4" aria-hidden="true"></i>
                                </button>
                            </form>
                        </div>
                        <h2 class="text-base font-bold text-slate-900"><?= e($a['title']) ?></h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line"><?= e($a['content']) ?></p>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                        <span>Oleh <strong class="text-slate-900"><?= e($a['creator_name']) ?></strong></span>
                        <div class="flex items-center gap-2">
                            <?php if (!empty($a['expires_at'])): ?>
                                <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200 font-semibold tabular-nums">
                                    Auto-hapus: <?= date('d M Y', strtotime($a['expires_at'])) ?>
                                </span>
                            <?php endif; ?>
                            <span class="tabular-nums">Dibaca <?= (int)$a['read_count'] ?>x</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div id="modal-create-announcement" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="ann-modal-title">
    <div class="fixed inset-0 bg-slate-950/60" onclick="closeAnnouncementModal()" aria-hidden="true"></div>
    <div class="relative bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full p-5 z-10 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-slate-200">
            <h3 id="ann-modal-title" class="text-base font-bold text-slate-900">Buat Pengumuman Baru</h3>
            <button type="button" onclick="closeAnnouncementModal()" aria-label="Tutup" class="w-10 h-10 rounded-lg text-slate-600 hover:bg-slate-100 flex items-center justify-center">
                <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
            </button>
        </div>

        <form method="POST" action="<?= url('admin/announcements') ?>" class="space-y-4">
            <?= csrf_field() ?>
            <div>
                <label for="announcement_title" class="block text-xs font-bold text-slate-700 mb-1">Judul</label>
                <input type="text" id="announcement_title" name="title" required placeholder="Contoh: Pemeliharaan Tangki Air Sabtu"
                    class="w-full min-h-[44px] px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
            </div>
            <div>
                <label for="announcement_content" class="block text-xs font-bold text-slate-700 mb-1">Isi Pengumuman</label>
                <textarea id="announcement_content" name="content" rows="4" required placeholder="Tuliskan detail informasi untuk penghuni..."
                    class="w-full px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none"></textarea>
            </div>
            <div>
                <label for="announcement_expires_at" class="block text-xs font-bold text-slate-700 mb-1">Berlaku Sampai Tanggal (Opsional)</label>
                <input type="date" id="announcement_expires_at" name="expires_at" min="<?= date('Y-m-d') ?>"
                    class="w-full min-h-[44px] px-3.5 py-2 bg-white border border-slate-300 rounded-xl text-sm text-slate-900 focus:ring-2 focus:ring-brand-primary focus:outline-none">
                <p class="mt-1 text-[11px] text-slate-500">Setelah melewati tanggal ini, pengumuman otomatis terhapus tanpa perlu hapus manual.</p>
            </div>
            <div class="space-y-1">
                <label for="is_active" class="flex items-center gap-2.5 min-h-[40px] text-xs font-semibold text-slate-800">
                    <input type="checkbox" id="is_active" name="is_active" value="1" checked class="w-4 h-4 rounded border-slate-300 text-brand-primary">
                    <span>Langsung tayangkan di dashboard penghuni</span>
                </label>
                <label for="send_wa" class="flex items-center gap-2.5 min-h-[40px] text-xs font-semibold text-emerald-800">
                    <input type="checkbox" id="send_wa" name="send_wa" value="1" class="w-4 h-4 rounded border-slate-300 text-emerald-700">
                    <span>Kirim juga sebagai WA Blast ke semua penghuni aktif</span>
                </label>
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeAnnouncementModal()" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 hover:bg-slate-100">Batal</button>
                <button type="submit" class="min-h-[44px] px-5 rounded-xl bg-brand-primary hover:bg-brand-primary-hover text-white text-xs font-bold">Siarkan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAnnouncementModal() {
    document.getElementById('modal-create-announcement').classList.remove('hidden');
    document.getElementById('announcement_title').focus();
}
function closeAnnouncementModal() {
    document.getElementById('modal-create-announcement').classList.add('hidden');
}
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAnnouncementModal(); });
</script>
