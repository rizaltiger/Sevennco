<?php
// event.php - Participant Portal for Seven&Co Tour
require_once __DIR__ . '/helpers.php';

$slug = $_GET['slug'] ?? '';
$event = load_event($slug);

if (!$event) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Event Tidak Ditemukan | Seven&Co</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-slate-950 text-slate-100 min-h-screen flex items-center justify-center p-4">
        <div class="text-center max-w-md bg-slate-900 border border-slate-800 p-8 rounded-2xl shadow-xl">
            <h1 class="text-2xl font-bold text-red-400 mb-2">Event Tidak Ditemukan</h1>
            <p class="text-slate-400 text-sm mb-6">Jadwal atau link tour yang Anda tuju tidak tersedia atau tautan sudah kadaluarsa.</p>
            <a href="/event/" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 rounded-xl text-white font-medium text-sm transition">Kembali ke Beranda</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Password check
$isUnlocked = false;
$eventPassword = $event['password'] ?? 'cikal2026';
if (empty($eventPassword)) {
    $isUnlocked = true;
} else {
    $isUnlocked = !empty($_SESSION['unlocked_events'][$slug]);
}

$hotlinePhone = defined('SEVENCO_HOTLINE_PHONE') ? SEVENCO_HOTLINE_PHONE : '6281324345577';
$hotlineUrl = format_wa_url($hotlinePhone, "Halo Seven&Co, saya peserta " . ($event['name'] ?? 'Tour') . " ingin bertanya.");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($event['name'] ?? 'Detail Tour') ?> - Seven&Co Tour</title>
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
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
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
        Alpine.data('participantApp', () => ({
            unlocked: <?= $isUnlocked ? 'true' : 'false' ?>,
            passwordInput: '',
            passwordError: '',
            activeTab: 'itinerary',
            lightboxOpen: false,
            lightboxImage: '',
            lightboxTitle: '',
            busModalOpen: false,
            selectedBus: null,
            activityModalOpen: false,
            selectedActivity: null,
            participantSearch: '',
            isDarkMode: localStorage.getItem('sevenco_theme') !== 'light',
            eventData: <?= json_encode($event, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>,
            canScrollLeft: false,
            canScrollRight: true,

            init() {
                this.$nextTick(() => {
                    this.updateScrollButtons();
                    window.addEventListener('resize', () => this.updateScrollButtons());
                });
            },

            updateScrollButtons() {
                const el = this.$refs.tabContainer;
                if (!el) return;
                this.canScrollLeft = el.scrollLeft > 6;
                this.canScrollRight = el.scrollLeft < (el.scrollWidth - el.clientWidth - 6);
            },

            scrollTabs(direction) {
                const el = this.$refs.tabContainer;
                if (!el) return;
                const scrollAmount = 260;
                el.scrollBy({ left: direction * scrollAmount, behavior: 'smooth' });
                setTimeout(() => { this.updateScrollButtons(); }, 320);
            },

            toggleTheme() {
                this.isDarkMode = !this.isDarkMode;
                localStorage.setItem('sevenco_theme', this.isDarkMode ? 'dark' : 'light');
                if (this.isDarkMode) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            },

            verifyPassword() {
                fetch('/event/api.php?action=verify_event_password', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ slug: '<?= $slug ?>', password: this.passwordInput })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.unlocked = true;
                        this.passwordError = '';
                    } else {
                        this.passwordError = data.message || 'Password salah!';
                    }
                })
                .catch(() => {
                    this.passwordError = 'Terjadi kesalahan jaringan.';
                });
            },

            openLightbox(img, title) {
                if (!img) return;
                this.lightboxImage = img;
                this.lightboxTitle = title || 'Dokumen';
                this.lightboxOpen = true;
            },

            openBusModal(busIdx) {
                if (this.eventData.buses && this.eventData.buses[busIdx]) {
                    this.selectedBus = this.eventData.buses[busIdx];
                    this.busModalOpen = true;
                }
            },

            openActivityModal(dayIdx, itemIdx) {
                const day = this.eventData.itinerary ? this.eventData.itinerary[dayIdx] : null;
                if (day && day.items && day.items[itemIdx]) {
                    this.selectedActivity = day.items[itemIdx];
                    this.activityModalOpen = true;
                }
            }
        }));
    });
    </script>
</head>
<body x-data="participantApp" class="bg-slate-100 dark:bg-slate-950 text-slate-800 dark:text-slate-100 min-h-screen selection:bg-blue-600 selection:text-white transition-colors duration-200">

    <!-- Lock Screen Modal if Password Protected -->
    <template x-if="!unlocked">
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/95 backdrop-blur-md">
            <div class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-8 shadow-2xl text-center relative overflow-hidden">
                <div class="absolute -top-16 -right-16 w-36 h-36 bg-blue-600/20 rounded-full blur-2xl"></div>
                
                <!-- Quick Theme Switcher on Lock Screen -->
                <button @click="toggleTheme()" type="button" class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 flex items-center justify-center transition" title="Ganti Mode Gelap / Terang">
                    <svg x-show="isDarkMode" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <svg x-show="!isDarkMode" class="w-4 h-4 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>

                <img src="/event/assets/logos/logo-orange.png" alt="Seven&Co" class="h-10 mx-auto mb-6 object-contain" onerror="this.src='/event/assets/logos/logo-blue.png'; this.onerror=null;">
                
                <div class="w-14 h-14 rounded-2xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mx-auto mb-4 text-blue-500 dark:text-blue-400">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>

                <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-1"><?= htmlspecialchars($event['name'] ?? 'Tour Seven&Co') ?></h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">Portal ini diproteksi. Masukkan kode sandi rombongan untuk melihat seluruh jadwal dan fasilitas.</p>

                <form @submit.prevent="verifyPassword" class="space-y-4">
                    <div>
                        <input type="password" x-model="passwordInput" placeholder="Masukkan password (misal: cikal2026)" autofocus
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 text-center text-sm font-medium focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <template x-if="passwordError">
                        <p class="text-rose-500 text-xs font-medium" x-text="passwordError"></p>
                    </template>
                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl text-sm transition shadow-lg shadow-blue-600/25">
                        Buka Akses Tour
                    </button>
                </form>

                <div class="mt-6 pt-4 border-t border-slate-200 dark:border-slate-800/80 text-xs text-slate-500">
                    Lupa kode sandi? Hubungi pendamping Seven&Co via
                    <a href="<?= $hotlineUrl ?>" target="_blank" class="text-emerald-500 hover:underline">WhatsApp</a>.
                </div>
            </div>
        </div>
    </template>

    <!-- Main Unlocked Interface -->
    <div x-show="unlocked" x-cloak class="min-h-screen flex flex-col pb-20">

        <!-- Top Navigation Bar -->
        <nav class="border-b border-slate-200 dark:border-slate-800/80 bg-white/90 dark:bg-slate-900/80 backdrop-blur sticky top-0 z-30 shadow-sm">
            <div class="max-w-4xl mx-auto px-4 h-14 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <img src="/event/assets/logos/logo-orange.png" alt="Seven&Co" class="h-7 w-auto object-contain" onerror="this.src='/event/assets/logos/logo-blue.png'; this.onerror=null;">
                </div>
                <div class="flex items-center gap-2">
                    <!-- Dark / Light Theme Toggle -->
                    <button @click="toggleTheme()" type="button"
                            class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 flex items-center justify-center transition shrink-0"
                            title="Ganti Mode Gelap / Terang"
                            aria-label="Ganti Mode Gelap / Terang">
                        <svg x-show="isDarkMode" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <svg x-show="!isDarkMode" class="w-4 h-4 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    </button>

                    <button @click="unlocked = false" class="text-xs px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 border border-slate-300 dark:border-slate-700 flex items-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Kunci
                    </button>
                    <a href="<?= $hotlineUrl ?>" target="_blank" class="text-xs px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-medium flex items-center gap-1.5 transition shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.586 1.838.88 2.796.88 3.179 0 5.765-2.588 5.765-5.766 0-3.18-2.587-5.767-5.765-5.767zm0 10.373c-.878 0-1.688-.266-2.399-.74l-.172-.113-1.78.467.475-1.734-.114-.181c-.551-.876-.842-1.742-.841-2.472.001-2.539 2.067-4.606 4.606-4.606 2.54 0 4.607 2.067 4.607 4.606 0 2.54-2.067 4.607-4.607 4.607z"/></svg>
                        Bantuan
                    </a>
                </div>
            </div>
        </nav>

        <!-- Custom Header Thumbnail / Banner (Google Form Style) -->
        <?php if (!empty($event['headerBanner']) && is_string($event['headerBanner'])): ?>
            <div class="w-full max-w-4xl mx-auto px-4 pt-4">
                <div class="w-full h-44 sm:h-56 md:h-64 rounded-3xl overflow-hidden border border-slate-200 dark:border-slate-800 shadow-md relative bg-slate-900">
                    <img src="<?= htmlspecialchars($event['headerBanner']) ?>" alt="Header Banner" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Hero Section -->
        <header class="max-w-4xl mx-auto px-4 pt-6 pb-4 w-full">
            <div class="bg-white dark:bg-gradient-to-b dark:from-slate-900/90 dark:to-slate-900/50 border border-slate-200 dark:border-slate-800/80 rounded-3xl p-6 sm:p-8 shadow-sm dark:shadow-xl relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-60 h-60 bg-blue-600/10 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight mb-2">
                        <?= htmlspecialchars($event['name'] ?? 'Tour Event') ?>
                    </h1>
                    <p class="text-slate-600 dark:text-slate-400 text-xs sm:text-sm leading-relaxed mb-6">
                        <?= htmlspecialchars($event['description'] ?? 'Detail perjalanan dan kegiatan bersama Seven&Co Tour Organizer.') ?>
                    </p>

                    <!-- Key Event Badges -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 rounded-2xl p-3.5 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 dark:text-slate-500 tracking-wider block">Jadwal Tour</span>
                                <span class="text-xs font-semibold text-slate-800 dark:text-slate-200"><?= htmlspecialchars(format_tour_date_range($event['startDate'] ?? '', $event['endDate'] ?? '')) ?></span>
                            </div>
                        </div>

                        <div class="bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 rounded-2xl p-3.5 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 dark:text-slate-500 tracking-wider block">Destinasi</span>
                                <span class="text-xs font-semibold text-slate-800 dark:text-slate-200"><?= htmlspecialchars($event['location'] ?? 'Indonesia') ?></span>
                            </div>
                        </div>

                        <div class="bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 rounded-2xl p-3.5 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <div>
                                <span class="text-[10px] uppercase font-bold text-slate-400 dark:text-slate-500 tracking-wider block">Rombongan</span>
                                <span class="text-xs font-semibold text-slate-800 dark:text-slate-200"><?= count($event['participants'] ?? []) ?> Peserta Terdaftar</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Announcements / PENTING Section -->
        <?php if (!empty($event['announcements'])): ?>
            <div class="max-w-4xl mx-auto px-4 py-2 w-full">
                <div class="bg-blue-50 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800/50 rounded-2xl p-4 flex items-start gap-3.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-500/20 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="text-xs font-bold text-slate-900 dark:text-white uppercase tracking-wider"><?= htmlspecialchars($event['announcements'][0]['title'] ?? 'Informasi Penting') ?></h3>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-500 text-slate-950">PENTING</span>
                        </div>
                        <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed"><?= htmlspecialchars($event['announcements'][0]['content'] ?? '') ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Horizontal Sliding Menu Tabs with Auto-Hiding Left/Right Arrow Indicators -->
        <div class="sticky top-14 z-20 bg-slate-100/95 dark:bg-slate-950/95 backdrop-blur border-b border-slate-200 dark:border-slate-800/80 py-2.5 max-w-4xl mx-auto px-4 w-full">
            <div class="relative flex items-center">

                <!-- Left Arrow Button (disappears when scrolled all the way to left) -->
                <button type="button"
                        x-show="canScrollLeft"
                        x-cloak
                        x-transition.opacity.duration.200ms
                        @click="scrollTabs(-1)"
                        aria-label="Geser ke kiri"
                        class="absolute left-0 z-20 w-8 h-8 rounded-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 shadow-lg text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-center transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <div x-show="canScrollLeft" x-cloak class="absolute left-0 top-0 bottom-0 w-12 bg-gradient-to-r from-slate-100 dark:from-slate-950 to-transparent pointer-events-none z-10"></div>

                <!-- Tabs Container -->
                <div x-ref="tabContainer"
                     @scroll.passive="updateScrollButtons()"
                     class="flex items-center gap-2 overflow-x-auto no-scrollbar scroll-smooth py-1 w-full px-1">
                    <button @click="activeTab = 'itinerary'"
                            :class="activeTab === 'itinerary' ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                            class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition flex items-center gap-2 shrink-0">
                        <span>📅 Itinerary</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-black/30 font-bold"><?= count($event['itinerary'] ?? []) ?></span>
                    </button>

                    <button @click="activeTab = 'tickets'"
                            :class="activeTab === 'tickets' ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                            class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition flex items-center gap-2 shrink-0">
                        <span>🎫 Tiket Transportasi</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-black/30 font-bold"><?= count($event['tickets'] ?? []) ?></span>
                    </button>

                    <button @click="activeTab = 'rooms'"
                            :class="activeTab === 'rooms' ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                            class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition flex items-center gap-2 shrink-0">
                        <span>🛏️ Daftar Kamar</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-black/30 font-bold"><?= count($event['rooms'] ?? []) ?></span>
                    </button>

                    <button @click="activeTab = 'activities'"
                            :class="activeTab === 'activities' ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                            class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition flex items-center gap-2 shrink-0">
                        <span>⭐ Detail Activity</span>
                    </button>

                    <button @click="activeTab = 'participants'"
                            :class="activeTab === 'participants' ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                            class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition flex items-center gap-2 shrink-0">
                        <span>👥 Data Peserta</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-black/30 font-bold"><?= count($event['participants'] ?? []) ?></span>
                    </button>

                    <button @click="activeTab = 'groups'"
                            :class="activeTab === 'groups' ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                            class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition flex items-center gap-2 shrink-0">
                        <span>🤝 Pembagian Kelompok</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-black/30 font-bold"><?= count($event['groups'] ?? []) ?></span>
                    </button>

                    <button @click="activeTab = 'buses'"
                            :class="activeTab === 'buses' ? 'bg-blue-600 text-white font-semibold shadow-md shadow-blue-600/30' : 'bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                            class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition flex items-center gap-2 shrink-0">
                        <span>🚌 Bus & Legalitas Supir</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-black/30 font-bold"><?= count($event['buses'] ?? []) ?></span>
                    </button>

                    <button @click="activeTab = 'emergency'"
                            :class="activeTab === 'emergency' ? 'bg-rose-600 text-white font-semibold shadow-md shadow-rose-600/30' : 'bg-white dark:bg-slate-900 text-rose-600 dark:text-rose-300 hover:bg-slate-50 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                            class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition flex items-center gap-2 shrink-0">
                        <span>🚨 Kontak Emergency</span>
                        <span class="text-[10px] px-1.5 py-0.2 rounded-full bg-black/10 dark:bg-black/30 font-bold"><?= count($event['emergencyFacilities'] ?? []) ?></span>
                    </button>
                </div>

                <!-- Right Arrow Button (disappears when scrolled all the way to right) -->
                <button type="button"
                        x-show="canScrollRight"
                        x-cloak
                        x-transition.opacity.duration.200ms
                        @click="scrollTabs(1)"
                        aria-label="Geser ke kanan"
                        class="absolute right-0 z-20 w-8 h-8 rounded-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 shadow-lg text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-center transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div x-show="canScrollRight" x-cloak class="absolute right-0 top-0 bottom-0 w-12 bg-gradient-to-l from-slate-100 dark:from-slate-950 to-transparent pointer-events-none z-10"></div>

            </div>
        </div>

        <!-- Tab Contents Area -->
        <main class="max-w-4xl mx-auto px-4 py-6 w-full flex-1">

            <!-- TAB 1: ITINERARY (WITH ESTIMATED DURATION & DATE DAY/MONTH/YEAR) -->
            <section x-show="activeTab === 'itinerary'" x-cloak class="space-y-8">
                <?php if (empty($event['itinerary'])): ?>
                    <div class="text-center p-8 bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl text-slate-500 dark:text-slate-400">
                        Jadwal itinerary belum ditambahkan untuk event ini.
                    </div>
                <?php else: ?>
                    <?php foreach ($event['itinerary'] as $dayIndex => $day): ?>
                        <div class="bg-white dark:bg-slate-900/40 border border-slate-200 dark:border-slate-800/90 rounded-3xl p-5 sm:p-7 shadow-sm dark:shadow-lg">
                            <!-- Day Header with Full Date (Tanggal / Bulan / Tahun) -->
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-6 border-b border-slate-200 dark:border-slate-800/80 gap-2">
                                <div>
                                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-blue-600/10 dark:bg-blue-600/20 text-blue-600 dark:text-blue-400 text-xs font-bold border border-blue-500/20 dark:border-blue-500/30 mb-1">
                                        <?= htmlspecialchars($day['title'] ?? ('Hari ke-' . ($dayIndex + 1))) ?>
                                    </div>
                                    <h2 class="text-base sm:text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                                        <span>📅</span>
                                        <?= format_indo_date($day['date'] ?? '') ?>
                                    </h2>
                                </div>
                                <span class="text-xs text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800/60 px-3 py-1 rounded-full self-start sm:self-auto border border-slate-200 dark:border-slate-700/50">
                                    <?= count($day['items'] ?? []) ?> Kegiatan Terjadwal
                                </span>
                            </div>

                            <!-- Timeline Items -->
                            <div class="space-y-4 relative before:absolute before:inset-0 before:left-5 before:w-0.5 before:bg-blue-600/20 dark:before:bg-blue-600/30">
                                <?php foreach ($day['items'] ?? [] as $itemIndex => $item): ?>
                                    <div class="relative pl-12 group cursor-pointer"
                                         @click="openActivityModal(<?= $dayIndex ?>, <?= $itemIndex ?>)">
                                        <!-- Timeline node circle -->
                                        <div class="absolute left-3.5 top-3.5 -translate-x-1/2 w-4 h-4 rounded-full border-2 border-blue-500 bg-white dark:bg-slate-950 group-hover:bg-blue-500 transition"></div>

                                        <div class="bg-slate-50 dark:bg-slate-900/90 hover:bg-slate-100 dark:hover:bg-slate-900 border border-slate-200 dark:border-slate-800 group-hover:border-blue-500/50 rounded-2xl p-4 transition shadow-sm">
                                            <!-- Time & Estimasi Durasi (Tanda Hijau) -->
                                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-md bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                                                        <?= htmlspecialchars($item['time'] ?? '00:00') ?>
                                                        <?php if (!empty($item['endTime'])): ?> - <?= htmlspecialchars($item['endTime']) ?><?php endif; ?>
                                                    </span>
                                                </div>

                                                <!-- Tanda Hijau Estimasi Durasi -->
                                                <?php if (!empty($item['duration'])): ?>
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 text-[11px] font-semibold">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        Estimasi: <?= htmlspecialchars($item['duration']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>

                                            <h3 class="text-sm font-bold text-slate-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition mb-1">
                                                <?= htmlspecialchars($item['title'] ?? '') ?>
                                            </h3>

                                            <?php if (!empty($item['description'])): ?>
                                                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed mb-2 line-clamp-2">
                                                    <?= htmlspecialchars($item['description']) ?>
                                                </p>
                                            <?php endif; ?>

                                            <div class="flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400 pt-2 border-t border-slate-200 dark:border-slate-800/60">
                                                <span class="flex items-center gap-1 truncate max-w-[80%]">
                                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                                    <?= htmlspecialchars($item['location'] ?? 'Lokasi Tour') ?>
                                                </span>
                                                <span class="text-blue-600 dark:text-blue-400 font-medium group-hover:underline">Detail &rarr;</span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

            <!-- TAB: TIKET TRANSPORTASI (DEDICATED MENU) -->
            <section x-show="activeTab === 'tickets'" x-cloak class="space-y-6">
                <div class="flex items-center justify-between mb-2">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">Tiket Transportasi Kereta Api & Bus Rombongan</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Jadwal resmi tiket kereta api KAI dan armada bus pariwisata terkonfirmasi.</p>
                    </div>
                    <span class="text-xs text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 px-3 py-1 rounded-full border border-slate-200 dark:border-slate-700">
                        <?= count($event['tickets'] ?? []) ?> Tiket
                    </span>
                </div>

                <?php if (empty($event['tickets'])): ?>
                    <div class="bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-800 rounded-3xl p-8 sm:p-12 text-center">
                        <span class="text-3xl sm:text-4xl block mb-2">🎫</span>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-1">Tiket Transportasi Belum Diunggah</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto">
                            Data tiket keberangkatan dan kepulangan rombongan akan segera diunggah oleh panitia Seven&Co.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($event['tickets'] as $tkt): ?>
                            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 sm:p-6 shadow-sm space-y-3.5 relative overflow-hidden hover:border-blue-500/40 transition">
                                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                                    <div class="flex items-center gap-2">
                                        <span class="text-2xl"><?= ($tkt['type'] ?? '') === 'bus' ? '🚌' : '🚆' ?></span>
                                        <div>
                                            <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($tkt['title'] ?? 'Tiket Perjalanan') ?></h3>
                                            <?php if (!empty($tkt['trainNumber'])): ?>
                                                <span class="text-[11px] font-mono text-blue-600 dark:text-blue-400 font-semibold">No: <?= htmlspecialchars($tkt['trainNumber']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <?php if (!empty($tkt['class'])): ?>
                                        <span class="text-[10px] font-bold px-2.5 py-1 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                                            <?= htmlspecialchars($tkt['class']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="grid grid-cols-2 gap-3 text-xs py-2 bg-slate-50 dark:bg-slate-950/60 p-3.5 rounded-2xl border border-slate-200 dark:border-slate-800">
                                    <div>
                                        <span class="text-[10px] text-slate-400 block mb-0.5">Keberangkatan:</span>
                                        <span class="font-bold text-slate-900 dark:text-white block"><?= htmlspecialchars($tkt['departure'] ?? '-') ?></span>
                                        <?php if (!empty($tkt['departureTime'])): ?>
                                            <span class="inline-block mt-0.5 text-xs text-blue-600 dark:text-blue-400 font-mono font-bold"><?= htmlspecialchars($tkt['departureTime']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <span class="text-[10px] text-slate-400 block mb-0.5">Tujuan / Standby:</span>
                                        <span class="font-bold text-slate-900 dark:text-white block"><?= htmlspecialchars($tkt['arrival'] ?? '-') ?></span>
                                        <?php if (!empty($tkt['arrivalTime'])): ?>
                                            <span class="inline-block mt-0.5 text-xs text-emerald-600 dark:text-emerald-400 font-mono font-bold"><?= htmlspecialchars($tkt['arrivalTime']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500 dark:text-slate-400 pt-1">
                                    <?php if (!empty($tkt['date'])): ?>
                                        <span class="font-medium flex items-center gap-1">📅 <?= format_indo_date($tkt['date']) ?></span>
                                    <?php endif; ?>
                                    <?php if (!empty($tkt['ticketNumber'])): ?>
                                        <span class="font-mono text-[11px] bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded border border-slate-200 dark:border-slate-700">Kode: <?= htmlspecialchars($tkt['ticketNumber']) ?></span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($tkt['bookingCodes'])): ?>
                                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center gap-1.5">
                                        <span class="text-[10px] text-slate-400">Kode Booking KAI:</span>
                                        <?php foreach ($tkt['bookingCodes'] as $bcode): ?>
                                            <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                                <?= htmlspecialchars($bcode) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($tkt['manifest'])): ?>
                                    <div x-data="{ openManifest: false, searchManifest: '' }" class="pt-2 border-t border-slate-100 dark:border-slate-800">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                                Manifest Penumpang (<?= count($tkt['manifest']) ?> Kursi)
                                            </span>
                                            <button type="button" @click="openManifest = !openManifest"
                                                    class="text-xs font-semibold text-blue-600 dark:text-blue-400 hover:underline flex items-center gap-1">
                                                <span x-text="openManifest ? 'Tutup Manifest ▲' : 'Buka Manifest & Kursi ▼'"></span>
                                            </button>
                                        </div>

                                        <div x-show="openManifest" x-cloak class="mt-3 space-y-2">
                                            <input type="text" x-model="searchManifest" placeholder="Cari nama atau nomor kursi..."
                                                   class="w-full px-3 py-1.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-blue-500">

                                            <div class="max-h-60 overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800/60 bg-slate-50/50 dark:bg-slate-950/40">
                                                <?php foreach ($tkt['manifest'] as $mItem): ?>
                                                    <div class="p-2.5 flex items-center justify-between text-xs hover:bg-slate-100/60 dark:hover:bg-slate-900/60 transition"
                                                         x-show="!searchManifest || '<?= strtolower(addslashes($mItem['name'] . ' ' . $mItem['seat'] . ' ' . $mItem['bookingCode'])) ?>'.includes(searchManifest.toLowerCase())">
                                                        <div class="flex items-center gap-2">
                                                            <span class="text-[10px] font-mono text-slate-400 w-5"><?= $mItem['no'] ?>.</span>
                                                            <span class="font-medium text-slate-800 dark:text-slate-200"><?= htmlspecialchars($mItem['name']) ?></span>
                                                        </div>
                                                        <div class="flex items-center gap-1.5 shrink-0">
                                                            <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                                                                <?= htmlspecialchars($mItem['seat']) ?>
                                                            </span>
                                                            <span class="font-mono text-[10px] text-slate-400 px-1.5 py-0.5 rounded bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 hidden sm:inline-block">
                                                                <?= htmlspecialchars($mItem['bookingCode']) ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php elseif (!empty($tkt['passengers'])): ?>
                                    <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                                        <span class="text-[10px] text-slate-400 block mb-1">Rombongan Penumpang:</span>
                                        <div class="flex flex-wrap gap-1">
                                            <?php foreach ($tkt['passengers'] as $psg): ?>
                                                <span class="text-[11px] px-2 py-0.5 rounded bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20 font-medium">
                                                    <?= htmlspecialchars($psg) ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- TAB 2: DAFTAR KAMAR -->
            <section x-show="activeTab === 'rooms'" x-cloak class="space-y-4">
                <div class="flex items-center justify-between mb-2">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">Pembagian Kamar & Akomodasi Hotel</h2>
                    <span class="text-xs text-slate-500 dark:text-slate-400"><?= count($event['rooms'] ?? []) ?> Kamar</span>
                </div>

                <?php if (empty($event['rooms'])): ?>
                    <div class="bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-800 rounded-3xl p-8 sm:p-12 text-center">
                        <span class="text-3xl sm:text-4xl block mb-2">🛏️</span>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-1">Daftar Pembagian Kamar Belum Dirilis</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto">
                            Alokasi nomor kamar hotel untuk peserta dan guru pendamping sedang disiapkan oleh panitia tour.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php foreach ($event['rooms'] as $room): ?>
                            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 hover:border-blue-500/50 transition shadow-sm">
                                <div class="flex items-center justify-between mb-3 pb-3 border-b border-slate-200 dark:border-slate-800">
                                    <div>
                                        <span class="text-xs font-bold text-blue-600 dark:text-blue-400 uppercase tracking-wider block">Kamar <?= htmlspecialchars($room['roomNumber'] ?? '') ?></span>
                                        <h3 class="text-sm font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($room['roomName'] ?? $room['roomType'] ?? 'Deluxe Room') ?></h3>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                        <?= htmlspecialchars($room['type'] ?? $room['roomType'] ?? 'Twin Bed') ?>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block mb-2">Daftar Penghuni:</span>
                                    <ul class="space-y-1.5">
                                        <?php 
                                        $occupants = $room['guests'] ?? $room['occupants'] ?? [];
                                        if (empty($occupants)): 
                                        ?>
                                            <li class="text-xs text-slate-400 italic">Belum ada penghuni terdaftar</li>
                                        <?php else: ?>
                                            <?php foreach ($occupants as $occ): ?>
                                                <li class="text-xs text-slate-800 dark:text-slate-200 flex items-center gap-2 bg-slate-50 dark:bg-slate-950/60 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-800">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                    <span class="font-medium"><?= htmlspecialchars($occ) ?></span>
                                                </li>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- TAB 3: DETAIL ACTIVITY (WITH PHOTOS) -->
            <section x-show="activeTab === 'activities'" x-cloak class="space-y-4">
                <div class="mb-4">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white mb-1">Destinasi & Aktivitas Utama</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Informasi detail obyek wisata, workshop edukasi, dan dokumentasi foto kegiatan.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php foreach ($event['activities'] ?? [] as $act): ?>
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl overflow-hidden hover:border-blue-500/50 transition flex flex-col justify-between shadow-sm">
                            <?php if (!empty($act['image'])): ?>
                                <div class="h-44 w-full bg-slate-200 dark:bg-slate-950 cursor-pointer overflow-hidden relative"
                                     @click="openLightbox('<?= htmlspecialchars($act['image']) ?>', '<?= htmlspecialchars($act['name'] ?? 'Foto Kegiatan') ?>')">
                                    <img src="<?= htmlspecialchars($act['image']) ?>" alt="<?= htmlspecialchars($act['name'] ?? '') ?>" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                                    <div class="absolute bottom-2 right-2 bg-black/60 backdrop-blur px-2 py-1 rounded text-[10px] text-white flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                        Perbesar
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between text-xs text-blue-600 dark:text-blue-400 mb-1 font-semibold">
                                        <span><?= htmlspecialchars($act['category'] ?? 'Edukasi & Heritage') ?></span>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2"><?= htmlspecialchars($act['name'] ?? '') ?></h3>
                                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed mb-4"><?= htmlspecialchars($act['description'] ?? '') ?></p>
                                </div>
                                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 text-[11px] text-slate-500 dark:text-slate-400 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    <?= htmlspecialchars($act['location'] ?? '') ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- TAB 5: DATA PESERTA -->
            <section x-show="activeTab === 'participants'" x-cloak class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-2">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">Daftar Lengkap Peserta Tour</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Total <?= count($event['participants'] ?? []) ?> peserta terdata.</p>
                    </div>
                    <div class="w-full sm:w-64">
                        <input type="text" x-model="participantSearch" placeholder="Cari nama peserta..."
                               class="w-full px-3.5 py-2 rounded-xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-blue-500 shadow-sm">
                    </div>
                </div>

                <div class="space-y-2">
                    <?php foreach ($event['participants'] ?? [] as $part): ?>
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:border-blue-500/50 transition shadow-sm"
                             x-show="!participantSearch || '<?= strtolower(addslashes($part['name'] ?? '')) ?>'.includes(participantSearch.toLowerCase())">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-blue-500/10 dark:bg-blue-600/20 text-blue-600 dark:text-blue-400 font-bold text-xs flex items-center justify-center shrink-0 border border-blue-500/20">
                                    <?= strtoupper(substr($part['name'] ?? 'P', 0, 1)) ?>
                                </div>
                                <div>
                                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($part['name'] ?? '') ?></h3>
                                    <span class="text-[11px] text-slate-500 dark:text-slate-400"><?= htmlspecialchars($part['role'] ?? 'Peserta') ?></span>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-1.5 self-start sm:self-auto">
                                <?php if (!empty($part['trainSeatDepart'])): ?>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border border-indigo-500/20" title="Kursi KA Berangkat (Kode: <?= htmlspecialchars($part['bookingCodeDepart'] ?? '') ?>)">
                                        🚆 Pergi: <?= htmlspecialchars($part['trainSeatDepart']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($part['trainSeatReturn']) && $part['trainSeatReturn'] !== '-'): ?>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20" title="Kursi KA Pulang (Kode: <?= htmlspecialchars($part['bookingCodeReturn'] ?? '') ?>)">
                                        🚆 Pulang: <?= htmlspecialchars($part['trainSeatReturn']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($part['groupName'])): ?>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                                        <?= htmlspecialchars($part['groupName']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($part['busNumber'])): ?>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                                        <?= htmlspecialchars($part['busNumber']) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($part['roomNumber'])): ?>
                                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                        Kamar <?= htmlspecialchars($part['roomNumber']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- TAB 6: PEMBAGIAN KELOMPOK -->
            <section x-show="activeTab === 'groups'" x-cloak class="space-y-4">
                <div class="mb-2 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">Pembagian Kelompok & Fokus Projek</h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Pembagian regu kerja dan tim riset siswa selama kegiatan.</p>
                    </div>
                    <span class="text-xs text-slate-500 dark:text-slate-400"><?= count($event['groups'] ?? []) ?> Kelompok</span>
                </div>

                <?php if (empty($event['groups'])): ?>
                    <div class="bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-800 rounded-3xl p-8 sm:p-12 text-center">
                        <span class="text-3xl sm:text-4xl block mb-2">🤝</span>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-1">Daftar Pembagian Kelompok Belum Dirilis</h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mx-auto">
                            Susunan pembagian regu/kelompok siswa sedang disiapkan oleh panitia sekolah dan Seven&Co.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <?php foreach ($event['groups'] as $grp): ?>
                            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 hover:border-blue-500/50 transition shadow-sm">
                                <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-200 dark:border-slate-800">
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($grp['name'] ?? 'Kelompok') ?></h3>
                                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20">
                                        <?= count($grp['members'] ?? []) ?> Anggota
                                    </span>
                                </div>

                                <?php if (!empty($grp['projectTopic'])): ?>
                                    <div class="mb-3 bg-slate-50 dark:bg-slate-950/60 p-2.5 rounded-xl border border-slate-200 dark:border-slate-800/80">
                                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block mb-0.5">Topik Projek:</span>
                                        <span class="text-xs text-blue-600 dark:text-blue-300 font-medium"><?= htmlspecialchars($grp['projectTopic']) ?></span>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($grp['leader'])): ?>
                                    <div class="text-xs text-slate-700 dark:text-slate-300 mb-2 flex items-center gap-1.5">
                                        <span class="text-amber-500 font-bold">👑 Ketua:</span>
                                        <span class="font-bold"><?= htmlspecialchars($grp['leader']) ?></span>
                                    </div>
                                <?php endif; ?>

                                <div>
                                    <span class="text-[11px] font-semibold text-slate-500 dark:text-slate-400 block mb-1.5">Anggota Regu:</span>
                                    <div class="flex flex-wrap gap-1.5">
                                        <?php foreach ($grp['members'] ?? [] as $m): ?>
                                            <span class="text-xs px-2.5 py-1 rounded-lg bg-slate-50 dark:bg-slate-950 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-800">
                                                <?= htmlspecialchars($m) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- TAB 7: AKOMODASI BUS & LEGALITAS SUPIR (PROMINENT VERIFIED BUTTON & MODAL) -->
            <section x-show="activeTab === 'buses'" x-cloak class="space-y-6">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white mb-1">Armada Bus & Verifikasi Legalitas Driver</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Transparansi keselamatan perjalanan Seven&Co: dokumen resmi bus dan sertifikasi driver.</p>
                </div>

                <div class="space-y-6">
                    <?php foreach ($event['buses'] ?? [] as $busIndex => $bus): ?>
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-sm dark:shadow-xl relative overflow-hidden">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 mb-4 border-b border-slate-200 dark:border-slate-800 gap-3">
                                <div>
                                    <span class="text-xs font-bold text-amber-500 dark:text-amber-400 uppercase tracking-widest block mb-0.5"><?= htmlspecialchars($bus['busNumber'] ?? 'Bus') ?></span>
                                    <h3 class="text-lg font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($bus['busName'] ?? 'Bus Pariwisata') ?></h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Plat Nomor: <span class="font-mono font-bold text-slate-800 dark:text-slate-200"><?= htmlspecialchars($bus['plateNumber'] ?? '-') ?></span> &bull; Kapasitas: <?= htmlspecialchars($bus['capacity'] ?? '30') ?> Kursi</p>
                                </div>

                                <!-- Button Lihat Legalitas Driver & Dokumen Bus -->
                                <button type="button"
                                        @click="openBusModal(<?= $busIndex ?>)"
                                        class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-md shadow-emerald-600/20 transition self-start sm:self-auto">
                                    <svg class="w-4 h-4 text-emerald-200" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd"></path></svg>
                                    Legalitas Driver & Dokumen Bus
                                </button>
                            </div>

                            <!-- Foto Unit Bus Jika Ada -->
                            <?php if (!empty($bus['busImage'])): ?>
                                <div class="mb-4 rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-950 aspect-[16/9] sm:aspect-[21/9] relative group cursor-pointer"
                                     @click="openLightbox('<?= htmlspecialchars($bus['busImage']) ?>', '<?= htmlspecialchars($bus['busName'] ?? 'Unit Bus') ?>')">
                                    <img src="<?= htmlspecialchars($bus['busImage']) ?>" alt="<?= htmlspecialchars($bus['busName'] ?? 'Unit Bus') ?>" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-300">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent flex items-end p-4">
                                        <div class="text-white">
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-blue-600 uppercase tracking-wider">Unit Resmi Rombongan</span>
                                            <p class="text-xs font-semibold mt-1 flex items-center gap-1.5">
                                                <span>🚌 <?= htmlspecialchars($bus['busName'] ?? '') ?></span>
                                                <span class="text-slate-300 font-mono">(<?= htmlspecialchars($bus['plateNumber'] ?? '') ?>)</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                                <div class="bg-slate-50 dark:bg-slate-950/60 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                                    <span class="text-[10px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Driver Resmi:</span>
                                    <span class="text-xs font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($bus['driverName'] ?? 'Pak Supir') ?></span>
                                    <?php if (!empty($bus['driverPhone'])): ?>
                                        <a href="<?= format_wa_url($bus['driverPhone']) ?>" target="_blank" class="text-xs text-emerald-600 dark:text-emerald-400 hover:underline block mt-0.5">
                                            WA: <?= htmlspecialchars($bus['driverPhone']) ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <div class="bg-slate-50 dark:bg-slate-950/60 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                                    <span class="text-[10px] uppercase font-bold text-slate-400 dark:text-slate-500 block">Tour Leader Seven&Co:</span>
                                    <span class="text-xs font-bold text-slate-900 dark:text-white"><?= htmlspecialchars($bus['tourLeader'] ?? '-') ?></span>
                                </div>
                            </div>

                            <!-- Seat Allocation Grid -->
                            <div>
                                <span class="text-xs font-semibold text-slate-700 dark:text-slate-300 block mb-2">Denah & Pembagian Kursi Penumpang:</span>
                                <?php if (empty($bus['seats'])): ?>
                                    <div class="bg-slate-50 dark:bg-slate-950/60 p-5 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800 text-center">
                                        <span class="text-xl block mb-1">💺</span>
                                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-300 mb-0.5">Denah Kursi Belum Dirilis</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Pembagian nomor kursi bus akan diatur oleh panitia saat menjelang keberangkatan.</p>
                                    </div>
                                <?php else: ?>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                        <?php foreach ($bus['seats'] as $st): ?>
                                            <div class="bg-slate-50 dark:bg-slate-950/80 p-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-xs">
                                                <span class="text-amber-600 dark:text-amber-400 font-mono font-bold block"><?= htmlspecialchars($st['seatNumber'] ?? '-') ?></span>
                                                <span class="font-semibold text-slate-900 dark:text-white block truncate"><?= htmlspecialchars($st['passengerName'] ?? 'Kosong') ?></span>
                                                <?php if (!empty($st['notes'])): ?>
                                                    <span class="text-[10px] text-slate-500 dark:text-slate-400 block truncate"><?= htmlspecialchars($st['notes']) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- TAB: KONTAK EMERGENCY (POLRES, RS, KLINIK, HOTLINE) -->
            <section x-show="activeTab === 'emergency'" x-cloak class="space-y-6">
                <div class="bg-gradient-to-r from-rose-100 to-white dark:from-rose-950/60 dark:to-slate-900 border border-rose-200 dark:border-rose-800/40 rounded-3xl p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-10 h-10 rounded-2xl bg-rose-600/10 dark:bg-rose-600/20 text-rose-600 dark:text-rose-400 flex items-center justify-center font-bold text-lg">
                            🚨
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Layanan & Kontak Darurat Terdekat</h2>
                            <p class="text-xs text-rose-700 dark:text-rose-300/80">Kontak resmi polres, rumah sakit rujukan, klinik 24 jam, dan hotline nasional.</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach ($event['emergencyFacilities'] ?? [] as $emg): ?>
                        <?php 
                        $badgeColor = 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20';
                        $icon = '🏥';
                        if (($emg['type'] ?? '') === 'police') {
                            $badgeColor = 'bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 border-indigo-500/20';
                            $icon = '👮';
                        } elseif (($emg['type'] ?? '') === 'hospital') {
                            $badgeColor = 'bg-rose-500/10 text-rose-600 dark:text-rose-400 border-rose-500/20';
                            $icon = '🏥';
                        } elseif (($emg['type'] ?? '') === 'clinic') {
                            $badgeColor = 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20';
                            $icon = '💊';
                        } else {
                            $badgeColor = 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20';
                            $icon = '📞';
                        }
                        ?>
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 hover:border-slate-300 dark:hover:border-slate-700 transition flex flex-col justify-between shadow-sm">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="text-xs uppercase font-bold px-2.5 py-0.5 rounded-full border <?= $badgeColor ?>">
                                        <?= $icon ?> <?= htmlspecialchars(strtoupper($emg['type'] ?? 'DARURAT')) ?>
                                    </span>
                                    <?php if (!empty($emg['distance'])): ?>
                                        <span class="text-[11px] text-slate-500 dark:text-slate-400 font-medium"><?= htmlspecialchars($emg['distance']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-1.5"><?= htmlspecialchars($emg['name'] ?? '') ?></h3>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mb-2 leading-relaxed"><?= htmlspecialchars($emg['address'] ?? '') ?></p>
                                <?php if (!empty($emg['notes'])): ?>
                                    <p class="text-[11px] text-slate-600 dark:text-slate-400 italic mb-4 bg-slate-50 dark:bg-slate-950/60 p-2 rounded-lg border border-slate-200 dark:border-slate-800/80">
                                        <?= htmlspecialchars($emg['notes']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="flex items-center gap-2 pt-3 border-t border-slate-200 dark:border-slate-800">
                                <?php if (!empty($emg['phone'])): ?>
                                    <a href="tel:<?= preg_replace('/[^0-9+]/', '', $emg['phone']) ?>"
                                       class="flex-1 py-2.5 px-3 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-semibold text-xs flex items-center justify-center gap-1.5 transition shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        Hubungi: <?= htmlspecialchars($emg['phone']) ?>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty($emg['mapUrl'])): ?>
                                    <a href="<?= htmlspecialchars($emg['mapUrl']) ?>" target="_blank"
                                       class="py-2.5 px-3 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 font-medium text-xs flex items-center justify-center gap-1 transition border border-slate-200 dark:border-slate-700">
                                        Maps
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>

        <!-- BUS LEGALITY MODAL -->
        <div x-show="busModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-md overflow-y-auto">
            <div @click.away="busModalOpen = false" class="w-full max-w-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl relative my-8">
                <button @click="busModalOpen = false" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 dark:hover:text-white p-2 rounded-xl bg-slate-100 dark:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-500/20 text-emerald-500 dark:text-emerald-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white" x-text="selectedBus?.busName || 'Legalitas Bus & Driver'"></h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Dokumen terverifikasi oleh manajemen Seven&Co Tour Organizer</p>
                    </div>
                </div>

                <div class="space-y-6 pt-2">
                    <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 dark:bg-slate-950 p-4 rounded-2xl border border-slate-200 dark:border-slate-800">
                        <div>
                            <span class="text-slate-500 block">Nama Driver:</span>
                            <span class="font-bold text-slate-900 dark:text-white text-sm" x-text="selectedBus?.driverName || '-'"></span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Plat Nomor:</span>
                            <span class="font-mono font-bold text-amber-500 dark:text-amber-400 text-sm" x-text="selectedBus?.plateNumber || '-'"></span>
                        </div>
                    </div>

                    <!-- 6 Legal Documents Grid -->
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600 dark:text-slate-400 mb-3">Dokumen Legalitas & Verifikasi (Klik untuk Memperbesar):</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            <!-- Foto Bus -->
                            <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 hover:border-blue-500 transition cursor-pointer"
                                 @click="openLightbox(selectedBus?.busImage, 'Foto Unit Bus')">
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 block mb-1.5">🚌 Foto Bus</span>
                                <div class="h-24 rounded-lg bg-slate-200 dark:bg-slate-900 overflow-hidden flex items-center justify-center">
                                    <template x-if="selectedBus?.busImage">
                                        <img :src="selectedBus.busImage" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedBus?.busImage">
                                        <span class="text-[10px] text-slate-500">Tidak ada foto</span>
                                    </template>
                                </div>
                            </div>

                            <!-- KTP Driver -->
                            <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 hover:border-blue-500 transition cursor-pointer"
                                 @click="openLightbox(selectedBus?.driverKtpImage, 'KTP Driver')">
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 block mb-1.5">🪪 KTP Driver</span>
                                <div class="h-24 rounded-lg bg-slate-200 dark:bg-slate-900 overflow-hidden flex items-center justify-center">
                                    <template x-if="selectedBus?.driverKtpImage">
                                        <img :src="selectedBus.driverKtpImage" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedBus?.driverKtpImage">
                                        <span class="text-[10px] text-slate-500">Tidak ada foto</span>
                                    </template>
                                </div>
                            </div>

                            <!-- SIM B1/B2 Driver -->
                            <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 hover:border-blue-500 transition cursor-pointer"
                                 @click="openLightbox(selectedBus?.driverSimImage, 'SIM B1/B2 Driver')">
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 block mb-1.5">💳 SIM B1/B2 Umum</span>
                                <div class="h-24 rounded-lg bg-slate-200 dark:bg-slate-900 overflow-hidden flex items-center justify-center">
                                    <template x-if="selectedBus?.driverSimImage">
                                        <img :src="selectedBus.driverSimImage" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedBus?.driverSimImage">
                                        <span class="text-[10px] text-slate-500">Tidak ada foto</span>
                                    </template>
                                </div>
                            </div>

                            <!-- STNK Bus -->
                            <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 hover:border-blue-500 transition cursor-pointer"
                                 @click="openLightbox(selectedBus?.stnkImage, 'STNK Bus')">
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 block mb-1.5">📄 STNK Bus</span>
                                <div class="h-24 rounded-lg bg-slate-200 dark:bg-slate-900 overflow-hidden flex items-center justify-center">
                                    <template x-if="selectedBus?.stnkImage">
                                        <img :src="selectedBus.stnkImage" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedBus?.stnkImage">
                                        <span class="text-[10px] text-slate-500">Tidak ada foto</span>
                                    </template>
                                </div>
                            </div>

                            <!-- Surat Keterangan Sehat -->
                            <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 hover:border-blue-500 transition cursor-pointer"
                                 @click="openLightbox(selectedBus?.healthCertificateImage, 'Surat Keterangan Sehat')">
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 block mb-1.5">🩺 Surat Sehat</span>
                                <div class="h-24 rounded-lg bg-slate-200 dark:bg-slate-900 overflow-hidden flex items-center justify-center">
                                    <template x-if="selectedBus?.healthCertificateImage">
                                        <img :src="selectedBus.healthCertificateImage" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedBus?.healthCertificateImage">
                                        <span class="text-[10px] text-slate-500">Tidak ada foto</span>
                                    </template>
                                </div>
                            </div>

                            <!-- Psikotes Driver -->
                            <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 hover:border-blue-500 transition cursor-pointer"
                                 @click="openLightbox(selectedBus?.psychologicalTestImage, 'Hasil Psikotes Driver')">
                                <span class="text-[11px] font-bold text-slate-700 dark:text-slate-300 block mb-1.5">🧠 Psikotes Driver</span>
                                <div class="h-24 rounded-lg bg-slate-200 dark:bg-slate-900 overflow-hidden flex items-center justify-center">
                                    <template x-if="selectedBus?.psychologicalTestImage">
                                        <img :src="selectedBus.psychologicalTestImage" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!selectedBus?.psychologicalTestImage">
                                        <span class="text-[10px] text-slate-500">Tidak ada foto</span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ACTIVITY DETAIL MODAL -->
        <div x-show="activityModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-md">
            <div @click.away="activityModalOpen = false" class="w-full max-w-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 shadow-2xl relative">
                <button @click="activityModalOpen = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 dark:hover:text-white p-2 rounded-xl bg-slate-100 dark:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-md bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20" x-text="selectedActivity?.time + (selectedActivity?.endTime ? ' - ' + selectedActivity?.endTime : '')"></span>
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full bg-emerald-500/10 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400" x-text="'Durasi: ' + (selectedActivity?.duration || '-')"></span>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2" x-text="selectedActivity?.title || ''"></h3>
                <p class="text-xs text-slate-600 dark:text-slate-300 leading-relaxed mb-4" x-text="selectedActivity?.description || 'Tidak ada deskripsi tambahan.'"></p>
                <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1.5 pt-3 border-t border-slate-200 dark:border-slate-800">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    <span x-text="selectedActivity?.location || 'Lokasi Tour'"></span>
                </div>
            </div>
        </div>

        <!-- LIGHTBOX FULLSCREEN PREVIEW -->
        <div x-show="lightboxOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/95 backdrop-blur-lg">
            <button @click="lightboxOpen = false" class="absolute top-6 right-6 text-white bg-slate-800/80 p-3 rounded-full hover:bg-slate-700 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="max-w-3xl max-h-[85vh] flex flex-col items-center">
                <h4 class="text-sm font-semibold text-white mb-3" x-text="lightboxTitle"></h4>
                <img :src="lightboxImage" class="max-w-full max-h-[75vh] object-contain rounded-2xl border border-slate-800 shadow-2xl">
            </div>
        </div>

        <!-- Quick Floating Dark/Light Mode Button -->
        <button @click="toggleTheme()" type="button"
                class="fixed bottom-6 right-6 z-40 w-12 h-12 rounded-full bg-white/95 dark:bg-slate-900/95 backdrop-blur border border-slate-300 dark:border-slate-700 shadow-2xl flex items-center justify-center text-slate-800 dark:text-amber-400 hover:scale-110 active:scale-95 transition"
                title="Ganti Mode Gelap / Terang"
                aria-label="Ganti Mode Gelap / Terang">
            <svg x-show="isDarkMode" class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            <svg x-show="!isDarkMode" class="w-5 h-5 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
        </button>

    </div>

</body>
</html>
