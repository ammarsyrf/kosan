<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0f172a">
    <title><?= e($title ?? ('Masuk | ' . setting('business_name', config('app.name', 'Kost Zenerie')))) ?></title>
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
                            primary: '#1e3a8a',
                            'primary-hover': '#1e40af',
                            accent: '#c2410c',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        a[href], button:not(:disabled) { cursor: pointer; }
        :focus-visible { outline: 2px solid #1e3a8a; outline-offset: 2px; }
        @media (max-width: 640px) {
            input:not([type="checkbox"]):not([type="radio"]) { font-size: 16px; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center bg-slate-50 text-slate-900 antialiased px-4 py-8 sm:py-12">
    <?php $bizName = setting('business_name', config('app.name', 'Kost Zenerie')); ?>
    <main class="w-full max-w-md mx-auto space-y-6">
        <div class="text-center space-y-2">
            <a href="<?= url() ?>" class="inline-flex items-center gap-2.5">
                <span class="w-10 h-10 rounded-xl bg-brand-primary text-white flex items-center justify-center font-extrabold text-sm">
                    <?= e(strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $bizName) ?: 'KZ', 0, 2))) ?>
                </span>
                <span class="text-xl font-extrabold tracking-tight text-slate-900"><?= e($bizName) ?></span>
            </a>
            <p class="text-sm text-slate-600">Portal Pengelola dan Penghuni</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 shadow-sm">
            <?php if ($success = \App\Core\Session::getFlash('success')): ?>
                <script>document.addEventListener('DOMContentLoaded', () => { if (window.gooeyToast) window.gooeyToast.success(<?= json_encode($success) ?>); });</script>
            <?php endif; ?>
            <?php if ($error = \App\Core\Session::getFlash('error')): ?>
                <script>document.addEventListener('DOMContentLoaded', () => { if (window.gooeyToast) window.gooeyToast.error(<?= json_encode($error) ?>); });</script>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </div>

        <div class="text-center">
            <a href="<?= url() ?>" class="inline-flex items-center gap-1.5 min-h-[44px] px-3 text-sm font-semibold text-slate-600 hover:text-brand-primary transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide && typeof window.lucide.createIcons === 'function') window.lucide.createIcons();
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    const btn = this.querySelector('button[type="submit"]');
                    if (btn && !btn.disabled) btn.classList.add('opacity-80', 'cursor-wait');
                });
            });
        });
    </script>
    <?php require dirname(__DIR__) . '/partials/gooey_notifications.php'; ?>
</body>
</html>
