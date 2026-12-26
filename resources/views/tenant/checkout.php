<div class="max-w-2xl mx-auto space-y-5">
    <!-- Breadcrumb & Top Bar -->
    <div class="space-y-2">
        <div>
            <a href="<?= url('tenant/dashboard') ?>" class="inline-flex items-center gap-1.5 min-h-[40px] text-xs font-bold text-brand-primary hover:underline">
                <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
                <span>Kembali ke Dashboard</span>
            </a>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Ajukan Early Checkout</h1>
            <p class="text-slate-600 text-xs sm:text-sm mt-0.5">Pengajuan berhenti menyewa lebih awal sebelum tanggal berakhir kontrak resmi.</p>
        </div>
    </div>

    <!-- Active Contract Warning Card -->
    <div class="app-surface p-4 sm:p-5 border-rose-200 bg-rose-50/50">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-xl bg-rose-700 text-white flex items-center justify-center shrink-0">
                <i data-lucide="log-out" class="w-5 h-5" aria-hidden="true"></i>
            </div>
            <div class="min-w-0">
                <span class="text-[11px] font-bold text-rose-700 uppercase tracking-wider block">Kontrak Terkait</span>
                <h2 class="text-sm sm:text-base font-bold text-slate-900">Kamar <?= e($contract->room_number) ?> &middot; #<?= e($contract->contract_number) ?></h2>
                <p class="text-xs text-slate-700 mt-1 tabular-nums">Jadwal Berakhir: <strong class="text-slate-900"><?= date('d F Y', strtotime($contract->end_date)) ?></strong></p>
                <p class="text-xs text-rose-800 mt-2">Kebijakan pengembalian deposit/dana sewa akan dihitung dan dikonfirmasi langsung oleh pengelola kos.</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="app-surface overflow-hidden">
        <div class="p-4 sm:p-6">
            <form action="<?= url('tenant/early-checkout') ?>" method="POST" class="space-y-6" id="form-checkout">
                <?= csrf_field() ?>

                <div>
                    <label for="requested_checkout_date" class="block text-sm font-semibold text-slate-800 mb-1.5">
                        Rencana Tanggal Checkout <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative rounded-xl shadow-xs">
                        <input type="date" 
                               name="requested_checkout_date" 
                               id="requested_checkout_date" 
                               required 
                               min="<?= date('Y-m-d') ?>" 
                               max="<?= e($contract->end_date) ?>" 
                               class="w-full rounded-xl border border-slate-300 py-2.5 px-4 text-sm font-medium text-slate-900 focus:border-rose-500 focus:outline-hidden focus:ring-3 focus:ring-rose-500/15 transition cursor-pointer">
                    </div>
                    <p class="text-xs text-slate-500 mt-1.5">Pilih tanggal rencana keluar kamar sebelum masa kontrak berakhir.</p>
                </div>

                <div>
                    <label for="reason" class="block text-sm font-semibold text-slate-800 mb-1.5">
                        Alasan Berhenti Lebih Awal <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="reason" 
                              id="reason" 
                              rows="3" 
                              required 
                              placeholder="Contoh: Pindah tugas kantor ke luar kota / Menyelesaikan studi kuliah..." 
                              class="w-full rounded-xl border border-slate-300 p-3.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-rose-500 focus:outline-hidden focus:ring-3 focus:ring-rose-500/15 transition"></textarea>
                </div>

                <!-- Footer Actions -->
                <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                    <a href="<?= url('tenant/dashboard') ?>" class="min-h-[44px] px-5 rounded-xl border border-slate-300 text-xs font-bold text-slate-800 hover:bg-slate-100 inline-flex items-center justify-center transition-colors">
                        Batal
                    </a>
                    <button type="submit" 
                            id="btn-submit-checkout" 
                            class="min-h-[44px] px-6 rounded-xl text-xs font-bold text-white bg-rose-700 hover:bg-rose-800 inline-flex items-center justify-center gap-2 transition-colors cursor-pointer">
                        <i data-lucide="log-out" class="w-4 h-4" id="checkout-icon" aria-hidden="true"></i>
                        <span id="checkout-label">Kirim Pengajuan Checkout</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form-checkout');
    const btn = document.getElementById('btn-submit-checkout');
    const label = document.getElementById('checkout-label');
    const icon = document.getElementById('checkout-icon');

    if (form && btn) {
        form.addEventListener('submit', function() {
            btn.disabled = true;
            btn.classList.add('opacity-80', 'cursor-wait');
            label.textContent = 'Memproses...';
            if (icon) icon.classList.add('animate-spin');
        });
    }

    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
});
</script>
