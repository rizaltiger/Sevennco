<?php
// index.php - Seven&Co Tour Portal Root
require_once __DIR__ . '/helpers.php';

$slug = $_GET['slug'] ?? '';
if (!empty($slug)) {
    require __DIR__ . '/event.php';
    exit;
}

$events = list_events();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seven&Co Tour Organizer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#1d4ed8',
                            600: '#1e40af',
                            700: '#1d3557',
                            900: '#0b132b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    <script>
        if (localStorage.getItem('sevenco_theme') === 'light') {
            document.documentElement.classList.remove('dark');
        } else {
            document.documentElement.classList.add('dark');
        }
    </script>
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('homeApp', () => ({
            isDarkMode: localStorage.getItem('sevenco_theme') !== 'light',
            toggleTheme() {
                this.isDarkMode = !this.isDarkMode;
                localStorage.setItem('sevenco_theme', this.isDarkMode ? 'dark' : 'light');
                if (this.isDarkMode) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        }));
    });
    </script>
</head>
<body x-data="homeApp" class="bg-slate-100 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen flex flex-col justify-between selection:bg-blue-600 selection:text-white transition-colors duration-200">

    <!-- Header -->
    <header class="border-b border-slate-200 dark:border-slate-800/80 bg-white/80 dark:bg-slate-900/60 backdrop-blur sticky top-0 z-40 shadow-sm">
        <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="/event/assets/logos/logo-orange.png" alt="Seven&Co" class="h-8 w-auto object-contain" onerror="this.src='/event/assets/logos/logo-blue.png'; this.onerror=null;">
                <span class="text-xs uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20 font-semibold">Tour Organizer</span>
            </div>
            <div class="flex items-center gap-3">
                <!-- Dark / Light Mode Toggle -->
                <button @click="toggleTheme()" type="button" class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 flex items-center justify-center transition shrink-0" title="Ganti Mode Gelap / Terang">
                    <svg x-show="isDarkMode" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <svg x-show="!isDarkMode" class="w-4 h-4 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>
                <a href="/event/admin" class="text-xs font-medium px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-700 transition">
                    Portal Admin &rarr;
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-12 flex-1 w-full flex flex-col justify-center">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-3">
                Portal Informasi Perjalanan Tour
            </h1>
            <p class="text-slate-600 dark:text-slate-400 text-sm sm:text-base leading-relaxed">
                Akses jadwal kegiatan rundown, akomodasi kamar, pembagian bus, kontak darurat, dan informasi resmi rombongan Seven&Co.
            </p>
        </div>

        <!-- Event Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-3xl mx-auto w-full">
            <?php if (empty($events)): ?>
                <div class="col-span-2 text-center p-8 rounded-2xl bg-white dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800 text-slate-500 dark:text-slate-400">
                    Belum ada data event aktif. Silakan login ke <a href="/event/admin" class="text-blue-600 dark:text-blue-400 underline">Portal Admin</a> untuk membuat event baru.
                </div>
            <?php else: ?>
                <?php foreach ($events as $ev): ?>
                    <div class="bg-white dark:bg-gradient-to-b dark:from-slate-900/90 dark:to-slate-900/40 border border-slate-200 dark:border-slate-800 hover:border-blue-500/50 rounded-2xl p-6 transition group relative overflow-hidden flex flex-col justify-between shadow-sm dark:shadow-md">
                        <div class="absolute -right-12 -top-12 w-32 h-32 bg-blue-600/10 rounded-full blur-2xl group-hover:bg-blue-600/20 transition"></div>
                        <div>
                            <div class="flex items-center justify-between text-xs text-slate-500 dark:text-slate-400 mb-2">
                                <span class="flex items-center gap-1.5 font-medium">
                                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <?= htmlspecialchars($ev['location'] ?: 'Indonesia') ?>
                                </span>
                                <span class="bg-blue-500/10 text-blue-600 dark:text-blue-400 px-2 py-0.5 rounded font-medium border border-blue-500/20">
                                    <?= $ev['participantCount'] ?> Peserta
                                </span>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition mb-2">
                                <?= htmlspecialchars($ev['name']) ?>
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5 mb-6">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <?= htmlspecialchars(format_tour_date_range($ev['startDate'] ?? '', $ev['endDate'] ?? '')) ?>
                            </p>
                        </div>
                        <a href="/event/<?= urlencode($ev['slug']) ?>" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-semibold text-sm transition shadow-lg shadow-blue-600/20">
                            Buka Detail Acara
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 dark:border-slate-900 bg-white dark:bg-slate-950 py-6 text-center text-xs text-slate-500">
        <div class="max-w-5xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p>&copy; <?= date('Y') ?> Seven&Co Tour Organizer. All rights reserved.</p>
            <div class="flex items-center gap-4 text-slate-600 dark:text-slate-400">
                <a href="<?= format_wa_url(defined('SEVENCO_HOTLINE_PHONE') ? SEVENCO_HOTLINE_PHONE : '6281324345577', 'Halo Seven&Co, saya ingin bertanya tentang tour.') ?>" target="_blank" class="hover:text-emerald-500 transition flex items-center gap-1 font-medium">
                    Hotline WhatsApp: +62 813-2434-5577
                </a>
            </div>
        </div>
    </footer>

</body>
</html>
