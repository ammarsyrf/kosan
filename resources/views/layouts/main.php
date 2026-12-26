<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <title><?= e($title ?? (setting('business_name', config('app.name', 'Kost Zenerie')) . ' | Kelola & Sewa Kamar Kos')) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', '-apple-system', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            ink: '#0f172a',
                            primary: '#1e3a8a',
                            'primary-hover': '#1e40af',
                            accent: '#c2410c',
                            'accent-hover': '#9a3412',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Base interaction & accessibility layer */
        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            overflow-x: clip;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }

        a[href], button:not(:disabled), summary, select:not(:disabled),
        label[for], label:has(input[type="checkbox"]), label:has(input[type="radio"]),
        input[type="checkbox"]:not(:disabled), input[type="radio"]:not(:disabled),
        [role="button"]:not([aria-disabled="true"]), [role="tab"] {
            cursor: pointer;
        }
        :disabled, [aria-disabled="true"] {
            cursor: not-allowed;
        }
        :focus-visible {
            outline: 2px solid #1e3a8a;
            outline-offset: 2px;
        }
        aside :focus-visible {
            outline-color: #f97316;
        }

        /* Fluid heading helpers */
        .fluid-h1 { font-size: clamp(1.75rem, 4.2vw, 3rem); line-height: 1.12; }
        .fluid-h2 { font-size: clamp(1.35rem, 2.8vw, 2rem); line-height: 1.2; }

        /* Momentum scroll & scrollbar hygiene */
        .overflow-x-auto { -webkit-overflow-scrolling: touch; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }

        /* Safe area padding for fixed mobile bottom bars */
        .safe-pb { padding-bottom: max(0.75rem, env(safe-area-inset-bottom)); }
        .has-bottom-bar { padding-bottom: calc(4.75rem + env(safe-area-inset-bottom)); }
        @media (min-width: 1024px) {
            .has-bottom-bar { padding-bottom: 0; }
        }

        /* Mobile-friendly form control height & anti-zoom */
        @media (max-width: 640px) {
            input:not([type="checkbox"]):not([type="radio"]):not([type="file"]):not([type="hidden"]),
            select, textarea {
                font-size: 16px;
            }
        }

        /* Subtle scroll transition only when user permits motion */
        .reveal-on-scroll { opacity: 1; transform: none; }
        @media (prefers-reduced-motion: no-preference) {
            .reveal-on-scroll {
                opacity: 0;
                transform: translateY(12px);
                transition: opacity 0.35s ease, transform 0.35s ease;
            }
            .reveal-on-scroll.is-revealed {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* Shared compact app table & card polish */
        .app-surface {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
        }
        .skeleton {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
        }
        @media (prefers-reduced-motion: no-preference) {
            .skeleton { animation: shimmer 1.6s infinite linear; }
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        @media (min-width: 1024px) {
            #app-sidebar {
                transition: width 200ms ease-out, transform 200ms ease-out;
            }
            body.sidebar-collapsed #app-sidebar {
                width: 4.5rem !important;
                transform: translateX(0) !important;
            }
            body.sidebar-collapsed #app-shell {
                padding-left: 4.5rem !important;
            }
            body.sidebar-collapsed #app-sidebar .sidebar-brand-text,
            body.sidebar-collapsed #app-sidebar nav > div > div:first-child,
            body.sidebar-collapsed #app-sidebar nav a span,
            body.sidebar-collapsed #app-sidebar .sidebar-user-text {
                display: none !important;
            }
            body.sidebar-collapsed #app-sidebar .h-16 {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            body.sidebar-collapsed #app-sidebar nav {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            body.sidebar-collapsed #app-sidebar nav a {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }
            body.sidebar-collapsed #app-sidebar .sidebar-footer-card {
                flex-direction: column;
                padding: 0.375rem;
                gap: 0.25rem;
            }
            body.no-sidebar-transition #app-sidebar,
            body.no-sidebar-transition #app-shell {
                transition: none !important;
            }
        }
    </style>
</head>
<body class="min-h-full flex flex-col text-slate-900 antialiased bg-slate-50 selection:bg-brand-primary selection:text-white">
    <script>try{if(localStorage.getItem('kz_sidebar_collapsed')==='1'){document.body.classList.add('sidebar-collapsed','no-sidebar-transition');}}catch(e){}</script>
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[200] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-slate-900 focus:text-white focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    <div id="top-progress-bar" class="fixed top-0 left-0 h-0.5 bg-brand-accent z-[9999] transition-all duration-200 w-0 opacity-0 pointer-events-none" aria-hidden="true"></div>

<?php if (auth_check()): ?>
    <?php
    $u = auth_user();
    $role = strtolower($u['role'] ?? 'guest');
    $bizName = setting('business_name', config('app.name', 'Kost Zenerie'));
    $currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

    $isActive = function(string $path) use ($currentUri): bool {
        $trimmedPath = trim($path, '/');
        $trimmedUri = trim($currentUri, '/');
        if ($trimmedPath === '') return $trimmedUri === '' || $trimmedUri === 'home';
        return $trimmedUri === $trimmedPath || str_starts_with($trimmedUri, $trimmedPath . '/');
    };

    $linkClass = function(string $path) use ($isActive): string {
        return $isActive($path)
            ? 'flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-xl text-[13px] font-bold bg-white/10 text-white border-l-[3px] border-orange-500 transition-colors'
            : 'flex items-center gap-3 px-3 py-2.5 min-h-[44px] rounded-xl text-[13px] font-medium text-slate-300 border-l-[3px] border-transparent hover:text-white hover:bg-white/5 transition-colors';
    };

    $bottomNavItem = function(string $href, string $icon, string $label, bool $active): string {
        $cls = $active
            ? 'flex flex-col items-center justify-center gap-0.5 min-h-[52px] flex-1 text-brand-primary font-bold text-[11px]'
            : 'flex flex-col items-center justify-center gap-0.5 min-h-[52px] flex-1 text-slate-600 hover:text-slate-900 font-medium text-[11px]';
        $indicator = $active ? '<span class="w-5 h-0.5 rounded-full bg-brand-accent mb-0.5" aria-hidden="true"></span>' : '<span class="w-5 h-0.5 mb-0.5" aria-hidden="true"></span>';
        return '<a href="' . e($href) . '" class="' . $cls . '"' . ($active ? ' aria-current="page"' : '') . '>'
            . $indicator
            . '<i data-lucide="' . e($icon) . '" class="w-5 h-5" aria-hidden="true"></i>'
            . '<span>' . e($label) . '</span></a>';
    };
    ?>

    <div class="min-h-screen flex has-bottom-bar">
        <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-950/60 z-40 hidden lg:hidden" aria-hidden="true"></div>

        <aside id="app-sidebar" aria-label="Menu navigasi utama" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 border-r border-slate-800 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">
            <div class="flex flex-col flex-1 overflow-hidden">
                <div class="h-16 px-4 border-b border-slate-800 flex items-center justify-between shrink-0">
                    <a href="<?= url() ?>" class="flex items-center gap-2.5 min-w-0">
                        <span class="w-9 h-9 rounded-lg bg-brand-primary text-white flex items-center justify-center font-extrabold text-sm shrink-0">
                            <?= e(strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $bizName) ?: 'KZ', 0, 2))) ?>
                        </span>
                        <span class="sidebar-brand-text min-w-0">
                            <span class="block font-bold text-white text-sm leading-tight truncate"><?= e($bizName) ?></span>
                            <span class="block text-[11px] font-medium text-slate-400 uppercase tracking-wide"><?= e($role) ?></span>
                        </span>
                    </a>
                    <button id="close-sidebar-btn" type="button" class="lg:hidden text-slate-300 hover:text-white min-w-[44px] min-h-[44px] rounded-xl flex items-center justify-center hover:bg-white/10" aria-label="Tutup menu">
                        <i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i>
                    </button>
                </div>

                <nav class="flex-1 px-2.5 py-3 space-y-5 overflow-y-auto">
                    <div class="space-y-0.5">
                        <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Utama</div>
                        <?php if ($role === 'owner'): ?>
                            <a href="<?= url('owner/dashboard') ?>" class="<?= $linkClass('owner/dashboard') ?>"<?= $isActive('owner/dashboard') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Ringkasan Owner</span>
                            </a>
                            <a href="<?= url('admin/reports/financial') ?>" class="<?= $linkClass('admin/reports/financial') ?>"<?= $isActive('admin/reports/financial') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Laporan Keuangan</span>
                            </a>
                            <a href="<?= url('admin/users') ?>" class="<?= $linkClass('admin/users') ?>"<?= $isActive('admin/users') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="shield-check" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Akun & Akses</span>
                            </a>
                        <?php elseif ($role === 'admin'): ?>
                            <a href="<?= url('admin/dashboard') ?>" class="<?= $linkClass('admin/dashboard') ?>"<?= $isActive('admin/dashboard') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Ringkasan Harian</span>
                            </a>
                            <a href="<?= url('admin/users') ?>" class="<?= $linkClass('admin/users') ?>"<?= $isActive('admin/users') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="shield-check" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Akun & Akses</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= url('tenant/dashboard') ?>" class="<?= $linkClass('tenant/dashboard') ?>"<?= $isActive('tenant/dashboard') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="home" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Beranda Saya</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <?php if (in_array($role, ['owner', 'admin'], true)): ?>
                        <div class="space-y-0.5">
                            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Properti</div>
                            <a href="<?= url('admin/rooms') ?>" class="<?= $linkClass('admin/rooms') ?>"<?= $isActive('admin/rooms') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="door-closed" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Kamar Kost</span>
                            </a>
                            <a href="<?= url('admin/facilities') ?>" class="<?= $linkClass('admin/facilities') ?>"<?= $isActive('admin/facilities') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="list-checks" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Fasilitas</span>
                            </a>
                            <a href="<?= url('admin/tenants') ?>" class="<?= $linkClass('admin/tenants') ?>"<?= $isActive('admin/tenants') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="users" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Penghuni</span>
                            </a>
                        </div>

                        <div class="space-y-0.5">
                            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Transaksi</div>
                            <a href="<?= url('admin/bookings') ?>" class="<?= $linkClass('admin/bookings') ?>"<?= $isActive('admin/bookings') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="calendar" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Booking</span>
                            </a>
                            <a href="<?= url('admin/contracts') ?>" class="<?= $linkClass('admin/contracts') ?>"<?= $isActive('admin/contracts') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="file-text" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Kontrak Sewa</span>
                            </a>
                            <a href="<?= url('admin/invoices') ?>" class="<?= $linkClass('admin/invoices') ?>"<?= $isActive('admin/invoices') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="receipt" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Tagihan</span>
                            </a>
                            <a href="<?= url('admin/payments') ?>" class="<?= $linkClass('admin/payments') ?>"<?= $isActive('admin/payments') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Verifikasi Bayar</span>
                            </a>
                        </div>

                        <div class="space-y-0.5">
                            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Operasional</div>
                            <a href="<?= url('admin/announcements') ?>" class="<?= $linkClass('admin/announcements') ?>"<?= $isActive('admin/announcements') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="megaphone" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Pengumuman</span>
                            </a>
                            <a href="<?= url('admin/notifications') ?>" class="<?= $linkClass('admin/notifications') ?>"<?= $isActive('admin/notifications') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="message-square" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Notifikasi WA</span>
                            </a>
                            <a href="<?= url('admin/expenses') ?>" class="<?= $linkClass('admin/expenses') ?>"<?= $isActive('admin/expenses') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="wallet" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Pengeluaran</span>
                            </a>
                            <a href="<?= url('admin/maintenance') ?>" class="<?= $linkClass('admin/maintenance') ?>"<?= $isActive('admin/maintenance') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="wrench" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Perbaikan</span>
                            </a>
                            <a href="<?= url('admin/settings') ?>" class="<?= $linkClass('admin/settings') ?>"<?= $isActive('admin/settings') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="settings" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Pengaturan</span>
                            </a>
                        </div>
                    <?php elseif ($role === 'tenant'): ?>
                        <div class="space-y-0.5">
                            <div class="px-3 pb-1 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Layanan</div>
                            <a href="<?= url('tenant/payment') ?>" class="<?= $linkClass('tenant/payment') ?>"<?= $isActive('tenant/payment') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="upload" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Kirim Bukti Bayar</span>
                            </a>
                            <a href="<?= url('tenant/maintenance') ?>" class="<?= $linkClass('tenant/maintenance') ?>"<?= $isActive('tenant/maintenance') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="wrench" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Lapor Kerusakan</span>
                            </a>
                            <a href="<?= url('tenant/extension') ?>" class="<?= $linkClass('tenant/extension') ?>"<?= $isActive('tenant/extension') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="calendar-plus" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Perpanjang Sewa</span>
                            </a>
                            <a href="<?= url('tenant/early-checkout') ?>" class="<?= $linkClass('tenant/early-checkout') ?>"<?= $isActive('tenant/early-checkout') ? ' aria-current="page"' : '' ?>>
                                <i data-lucide="log-out" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                                <span>Ajukan Checkout</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </nav>
            </div>

            <div class="p-3 border-t border-slate-800">
                <div class="sidebar-footer-card p-2 rounded-xl bg-slate-800/80 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-9 h-9 rounded-lg bg-brand-primary text-white font-bold text-xs flex items-center justify-center shrink-0">
                            <?= strtoupper(substr($u['name'] ?? $u['email'] ?? 'U', 0, 1)) ?>
                        </span>
                        <div class="sidebar-user-text min-w-0">
                            <div class="text-xs font-semibold text-white truncate"><?= e($u['name'] ?? $u['email']) ?></div>
                            <div class="text-[11px] text-slate-400 uppercase"><?= e($role) ?></div>
                        </div>
                    </div>
                    <form method="POST" action="<?= url('logout') ?>" class="shrink-0">
                        <?= csrf_field() ?>
                        <button type="submit" aria-label="Keluar dari akun" title="Keluar" class="text-slate-300 hover:text-rose-400 min-w-[44px] min-h-[44px] rounded-lg hover:bg-white/5 flex items-center justify-center transition-colors">
                            <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div id="app-shell" class="flex-1 lg:pl-64 flex flex-col min-h-screen min-w-0 transition-[padding] duration-200 ease-out">
            <header class="h-14 lg:h-16 bg-white border-b border-slate-200 sticky top-0 z-30 px-3 sm:px-6 lg:px-8 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <button id="open-sidebar-btn" type="button" aria-controls="app-sidebar" aria-expanded="false" class="min-w-[44px] min-h-[44px] rounded-xl text-slate-700 hover:bg-slate-100 flex items-center justify-center shrink-0 transition-colors" aria-label="Tampilkan atau sembunyikan menu navigasi">
                        <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
                    </button>
                    <div class="flex items-center gap-1.5 text-sm min-w-0">
                        <a href="<?= url() ?>" class="hidden sm:inline text-slate-500 hover:text-brand-primary font-medium truncate"><?= e($bizName) ?></a>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-slate-400 hidden sm:inline shrink-0" aria-hidden="true"></i>
                        <span class="text-slate-900 font-bold truncate"><?= e($title ?? 'Dashboard') ?></span>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="<?= url() ?>" target="_blank" rel="noopener" class="hidden sm:inline-flex items-center gap-1.5 px-3 min-h-[40px] rounded-lg text-xs font-semibold text-slate-700 hover:bg-slate-100 border border-slate-200 transition-colors">
                        <i data-lucide="external-link" class="w-3.5 h-3.5" aria-hidden="true"></i>
                        <span>Lihat Situs</span>
                    </a>
                    <span class="text-xs text-slate-600 font-medium tabular-nums hidden md:inline"><?= date('d M Y') ?></span>
                </div>
            </header>

            <main id="main-content" class="flex-1 p-3.5 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <?php if ($success = \App\Core\Session::getFlash('success')): ?>
                    <script>document.addEventListener('DOMContentLoaded', () => { if (window.gooeyToast) window.gooeyToast.success(<?= json_encode($success) ?>); });</script>
                <?php endif; ?>
                <?php if ($error = \App\Core\Session::getFlash('error')): ?>
                    <script>document.addEventListener('DOMContentLoaded', () => { if (window.gooeyToast) window.gooeyToast.error(<?= json_encode($error) ?>); });</script>
                <?php endif; ?>

                <?= $content ?? '' ?>
            </main>

            <footer class="hidden lg:flex bg-white border-t border-slate-200 py-3.5 px-8 text-xs text-slate-500 items-center justify-between">
                <span>&copy; <?= date('Y') ?> <?= e($bizName) ?></span>
                <span>Sistem Pengelolaan Kos</span>
            </footer>
        </div>
    </div>

    <!-- Mobile Bottom Navigation Bar (App-like Thumb Reach) -->
    <nav aria-label="Navigasi cepat mobile" class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 flex items-stretch justify-around px-1 safe-pb">
        <?php if (in_array($role, ['owner', 'admin'], true)): ?>
            <?= $bottomNavItem(url($role === 'owner' ? 'owner/dashboard' : 'admin/dashboard'), 'layout-dashboard', 'Ringkasan', $isActive($role === 'owner' ? 'owner/dashboard' : 'admin/dashboard')) ?>
            <?= $bottomNavItem(url('admin/rooms'), 'door-closed', 'Kamar', $isActive('admin/rooms')) ?>
            <?= $bottomNavItem(url('admin/payments'), 'check-circle-2', 'Bayar', $isActive('admin/payments')) ?>
            <?= $bottomNavItem(url('admin/invoices'), 'receipt', 'Tagihan', $isActive('admin/invoices')) ?>
        <?php else: ?>
            <?= $bottomNavItem(url('tenant/dashboard'), 'home', 'Beranda', $isActive('tenant/dashboard')) ?>
            <?= $bottomNavItem(url('tenant/payment'), 'upload', 'Bayar', $isActive('tenant/payment')) ?>
            <?= $bottomNavItem(url('tenant/maintenance'), 'wrench', 'Lapor', $isActive('tenant/maintenance')) ?>
        <?php endif; ?>
        <button type="button" id="bottom-menu-btn" aria-controls="app-sidebar" aria-expanded="false" class="flex flex-col items-center justify-center gap-0.5 min-h-[52px] flex-1 text-slate-600 hover:text-slate-900 font-medium text-[11px]">
            <span class="w-5 h-0.5 mb-0.5" aria-hidden="true"></span>
            <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
            <span>Menu</span>
        </button>
    </nav>

<?php else: ?>
    <?php $bizName = setting('business_name', config('app.name', 'Kost Zenerie')); ?>
    <!-- Public Mobile-First Navigation (Light, High-Contrast, Compact) -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <a href="<?= url() ?>" class="flex items-center gap-2.5 min-w-0">
                <span class="w-9 h-9 rounded-lg bg-brand-primary text-white flex items-center justify-center font-extrabold text-sm shrink-0">
                    <?= e(strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $bizName) ?: 'KZ', 0, 2))) ?>
                </span>
                <span class="font-extrabold text-slate-900 tracking-tight text-base sm:text-lg truncate">
                    <?= e($bizName) ?>
                </span>
            </a>

            <nav aria-label="Navigasi situs" class="hidden md:flex items-center gap-1">
                <a href="<?= url('#kamar-kost') ?>" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-lg text-sm font-semibold text-slate-700 hover:text-brand-primary hover:bg-slate-100 transition-colors">Daftar Kamar</a>
                <a href="<?= url('katalog') ?>" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-lg text-sm font-semibold text-slate-700 hover:text-brand-primary hover:bg-slate-100 transition-colors">Cari & Filter</a>
                <a href="<?= url('aturan') ?>" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-lg text-sm font-semibold text-slate-700 hover:text-brand-primary hover:bg-slate-100 transition-colors">Aturan</a>
                <a href="<?= url('activate') ?>" class="px-3.5 py-2 min-h-[44px] inline-flex items-center rounded-lg text-sm font-semibold text-slate-700 hover:text-brand-primary hover:bg-slate-100 transition-colors">Aktivasi</a>
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                <a href="<?= url('login') ?>" class="inline-flex items-center gap-1.5 px-4 min-h-[44px] rounded-xl text-sm font-bold text-white bg-brand-primary hover:bg-brand-primary-hover transition-colors">
                    <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i>
                    <span>Masuk</span>
                </a>
                <button type="button" id="public-mobile-toggle" aria-controls="public-mobile-menu" aria-expanded="false" aria-label="Buka menu navigasi" class="md:hidden inline-flex items-center gap-1 px-2.5 min-h-[44px] rounded-xl border border-slate-300 bg-white text-slate-800 hover:bg-slate-100 text-xs font-bold transition-colors">
                    <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
                    <span>Menu</span>
                </button>
            </div>
        </div>

        <nav id="public-mobile-menu" aria-label="Menu mobile" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1">
            <a href="<?= url('#kamar-kost') ?>" class="flex items-center gap-3 px-3 min-h-[44px] rounded-xl text-sm font-semibold text-slate-800 hover:bg-slate-100" onclick="closePublicMenu()">
                <i data-lucide="door-closed" class="w-4 h-4 text-brand-primary" aria-hidden="true"></i>
                <span>Daftar Kamar</span>
            </a>
            <a href="<?= url('katalog') ?>" class="flex items-center gap-3 px-3 min-h-[44px] rounded-xl text-sm font-semibold text-slate-800 hover:bg-slate-100">
                <i data-lucide="sliders-horizontal" class="w-4 h-4 text-brand-primary" aria-hidden="true"></i>
                <span>Cari & Filter Kamar</span>
            </a>
            <a href="<?= url('aturan') ?>" class="flex items-center gap-3 px-3 min-h-[44px] rounded-xl text-sm font-semibold text-slate-800 hover:bg-slate-100">
                <i data-lucide="shield-check" class="w-4 h-4 text-brand-primary" aria-hidden="true"></i>
                <span>Tata Tertib Kos</span>
            </a>
            <a href="<?= url('activate') ?>" class="flex items-center gap-3 px-3 min-h-[44px] rounded-xl text-sm font-semibold text-slate-800 hover:bg-slate-100">
                <i data-lucide="key" class="w-4 h-4 text-brand-primary" aria-hidden="true"></i>
                <span>Aktivasi Akun Penghuni</span>
            </a>
        </nav>
    </header>

    <main id="main-content" class="flex-1 w-full">
        <?php if ($success = \App\Core\Session::getFlash('success')): ?>
            <script>document.addEventListener('DOMContentLoaded', () => { if (window.gooeyToast) window.gooeyToast.success(<?= json_encode($success) ?>); });</script>
        <?php endif; ?>
        <?php if ($error = \App\Core\Session::getFlash('error')): ?>
            <script>document.addEventListener('DOMContentLoaded', () => { if (window.gooeyToast) window.gooeyToast.error(<?= json_encode($error) ?>); });</script>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <footer class="bg-slate-900 text-slate-300 border-t border-slate-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6 text-sm">
            <div class="space-y-1">
                <div class="font-bold text-white text-base"><?= e($bizName) ?></div>
                <p class="text-slate-400 text-xs max-w-sm"><?= e(setting('business_address', 'Hubungi pengelola untuk detail alamat dan jadwal survei lokasi.')) ?></p>
            </div>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-xs font-medium">
                <a href="<?= url('katalog') ?>" class="hover:text-white transition-colors">Katalog Kamar</a>
                <a href="<?= url('aturan') ?>" class="hover:text-white transition-colors">Tata Tertib</a>
                <a href="<?= url('syarat-ketentuan') ?>" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                <a href="<?= url('kebijakan-privasi') ?>" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                <a href="<?= url('activate') ?>" class="hover:text-white transition-colors">Aktivasi Akun</a>
                <a href="<?= url('login') ?>" class="hover:text-white transition-colors">Masuk Portal</a>
            </div>
            <div class="text-xs text-slate-400">&copy; <?= date('Y') ?> <?= e($bizName) ?></div>
        </div>
    </footer>
<?php endif; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide && typeof window.lucide.createIcons === 'function') {
                window.lucide.createIcons();
            }

            const openBtn = document.getElementById('open-sidebar-btn');
            const bottomMenuBtn = document.getElementById('bottom-menu-btn');
            const closeBtn = document.getElementById('close-sidebar-btn');
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            let lastTrigger = null;

            // State was applied synchronously on <body> before paint; re-enable smooth transitions for manual toggles
            requestAnimationFrame(() => document.body.classList.remove('no-sidebar-transition'));

            function syncDesktopBurgerAria() {
                if (!openBtn || window.innerWidth < 1024) return;
                openBtn.setAttribute('aria-expanded', document.body.classList.contains('sidebar-collapsed') ? 'false' : 'true');
            }
            syncDesktopBurgerAria();

            function toggleSidebar(open, trigger) {
                if (!sidebar || !backdrop) return;
                if (open) lastTrigger = trigger || lastTrigger;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                [openBtn, bottomMenuBtn].forEach(b => { if (b) b.setAttribute('aria-expanded', open ? 'true' : 'false'); });
                if (open && closeBtn) closeBtn.focus();
                if (!open && lastTrigger) { lastTrigger.focus(); lastTrigger = null; }
            }

            if (openBtn) openBtn.addEventListener('click', () => {
                if (window.innerWidth >= 1024) {
                    const collapsed = document.body.classList.toggle('sidebar-collapsed');
                    try { localStorage.setItem('kz_sidebar_collapsed', collapsed ? '1' : '0'); } catch (e) {}
                    syncDesktopBurgerAria();
                } else {
                    toggleSidebar(true, openBtn);
                }
            });
            if (bottomMenuBtn) bottomMenuBtn.addEventListener('click', () => toggleSidebar(true, bottomMenuBtn));
            if (closeBtn) closeBtn.addEventListener('click', () => toggleSidebar(false));
            if (backdrop) backdrop.addEventListener('click', () => toggleSidebar(false));
            if (sidebar) {
                sidebar.querySelectorAll('nav a').forEach(link => {
                    const label = link.querySelector('span')?.textContent?.trim();
                    if (label && !link.getAttribute('title')) link.setAttribute('title', label);
                    link.addEventListener('click', () => {
                        if (window.innerWidth < 1024) toggleSidebar(false);
                    });
                });
            }

            const publicToggle = document.getElementById('public-mobile-toggle');
            const publicMenu = document.getElementById('public-mobile-menu');
            window.closePublicMenu = function() {
                if (!publicMenu || !publicToggle) return;
                publicMenu.classList.add('hidden');
                publicToggle.setAttribute('aria-expanded', 'false');
            };
            if (publicToggle && publicMenu) {
                publicToggle.addEventListener('click', () => {
                    const isHidden = publicMenu.classList.toggle('hidden');
                    publicToggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                });
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (sidebar && !sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                        toggleSidebar(false);
                    }
                    if (publicMenu && !publicMenu.classList.contains('hidden')) {
                        window.closePublicMenu();
                        if (publicToggle) publicToggle.focus();
                    }
                }
            });

            const revealElements = document.querySelectorAll('.reveal-on-scroll');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.05 });
                revealElements.forEach(el => observer.observe(el));
            } else {
                revealElements.forEach(el => el.classList.add('is-revealed'));
            }

            document.querySelectorAll('.skeleton img, img[loading="lazy"]').forEach(img => {
                const wrap = img.closest('.skeleton');
                const done = () => {
                    if (wrap) wrap.classList.remove('skeleton');
                    img.classList.remove('opacity-0');
                };
                if (img.complete) done();
                else {
                    img.addEventListener('load', done, { once: true });
                    img.addEventListener('error', done, { once: true });
                }
            });

            const progressBar = document.getElementById('top-progress-bar');
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    if (progressBar) {
                        progressBar.style.opacity = '1';
                        progressBar.style.width = '75%';
                    }
                    const btn = this.querySelector('button[type="submit"]');
                    if (btn && !btn.disabled) btn.classList.add('opacity-80', 'cursor-wait');
                });
            });
        });
    </script>

    <?php require dirname(__DIR__) . '/partials/gooey_notifications.php'; ?>
</body>
</html>
