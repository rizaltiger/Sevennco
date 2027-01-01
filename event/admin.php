<?php
// admin.php - Management Portal for Seven&Co Tour Organizer
require_once __DIR__ . '/helpers.php';

$isAdmin = is_admin_logged_in();
$events = list_events();
$selectedSlug = $_GET['event'] ?? ($events[0]['slug'] ?? 'cikaly6surakarta');
$currentEvent = load_event($selectedSlug);
if (!$currentEvent && !empty($events[0]['slug'])) {
    $selectedSlug = $events[0]['slug'];
    $currentEvent = load_event($selectedSlug);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal - Seven&Co Tour Organizer</title>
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
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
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
        Alpine.data('adminApp', () => ({
            isLoggedIn: <?= $isAdmin ? 'true' : 'false' ?>,
            loginUser: '',
            loginPass: '',
            loginError: '',
            activeTab: 'itinerary',
            toastMessage: '',
            toastType: 'success',
            isDarkMode: localStorage.getItem('sevenco_theme') !== 'light',
            newEventModalOpen: false,
            newEvent: {
                name: '',
                slug: '',
                password: 'tour' + new Date().getFullYear(),
                startDate: new Date().toISOString().split('T')[0],
                endDate: new Date(Date.now() + 3*86400000).toISOString().split('T')[0],
                location: '',
                useTemplate: true
            },

            showToast(msg, type = 'success') {
                this.toastMessage = msg;
                this.toastType = type;
                setTimeout(() => { this.toastMessage = ''; }, 3500);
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

            eventData: <?= json_encode($currentEvent ?: new stdClass(), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP) ?>,
            selectedDayIndex: 0,
            rundownImportText: '',
            canScrollLeft: false,
            canScrollRight: true,
            participantSearch: '',

            init() {
                if (!this.eventData.itinerary) this.eventData.itinerary = [];
                if (!this.eventData.rooms) this.eventData.rooms = [];
                if (!this.eventData.emergencyFacilities) this.eventData.emergencyFacilities = [];
                if (!this.eventData.contacts) this.eventData.contacts = [];
                if (!this.eventData.participants) this.eventData.participants = [];
                if (!this.eventData.groups) this.eventData.groups = [];
                if (!this.eventData.buses) this.eventData.buses = [];
                if (!this.eventData.tickets) this.eventData.tickets = [];
                if (typeof this.eventData.headerBanner !== 'string') this.eventData.headerBanner = '';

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
            
            doLogin() {
                fetch('/event/api.php?action=admin_login', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ username: this.loginUser, password: this.loginPass })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        window.location.reload();
                    } else {
                        this.loginError = data.message || 'Login gagal';
                    }
                })
                .catch(() => { this.loginError = 'Gagal terhubung ke server.'; });
            },

            doLogout() {
                fetch('/event/api.php?action=admin_logout', {method: 'POST'})
                .then(() => { window.location.reload(); });
            },

            createEvent() {
                if (!this.newEvent.name.trim()) {
                    alert('Mohon isi nama event tour.');
                    return;
                }
                fetch('/event/api.php?action=create_event', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(this.newEvent)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.slug) {
                        this.showToast('Event baru berhasil dibuat!');
                        window.location.href = '/event/admin?event=' + encodeURIComponent(data.slug);
                    } else {
                        alert(data.message || 'Gagal membuat event.');
                    }
                })
                .catch(() => { alert('Gagal menghubungi server.'); });
            },

            deleteCurrentEvent() {
                if (!confirm('Yakin ingin menghapus event \"' + this.eventData.name + '\"? Tindakan ini tidak dapat dibatalkan.')) {
                    return;
                }
                fetch('/event/api.php?action=delete_event', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ slug: this.eventData.slug })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        alert('Event berhasil dihapus.');
                        window.location.href = '/event/admin';
                    } else {
                        alert(data.message || 'Gagal menghapus event.');
                    }
                })
                .catch(() => { alert('Gagal menghubungi server.'); });
            },

            saveEvent() {
                fetch('/event/api.php?action=save_event', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ event: this.eventData })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        this.showToast('Perubahan event berhasil disimpan!', 'success');
                    } else {
                        this.showToast(data.message || 'Gagal menyimpan.', 'error');
                    }
                })
                .catch(() => {
                    this.showToast('Gagal menghubungi server.', 'error');
                });
            },

            uploadImage(file, callback) {
                if (!file) return;
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar (maksimal 5MB)');
                    return;
                }
                const formData = new FormData();
                formData.append('image', file);
                fetch('/event/api.php?action=upload_image', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.url) {
                        callback(data.url);
                        this.showToast('Gambar berhasil diunggah!');
                    } else {
                        alert(data.message || 'Gagal mengunggah gambar');
                    }
                })
                .catch(() => { alert('Gagal mengunggah file.'); });
            },

            recalculateSchedule(dayIndex) {
                const day = this.eventData.itinerary ? this.eventData.itinerary[dayIndex] : null;
                if (!day || !day.items || day.items.length === 0) return;
                
                let currentMinutes = this.timeToMinutes(day.items[0].time || '07:00');
                day.items.forEach((item) => {
                    item.time = this.minutesToTime(currentMinutes);
                    const durMinutes = this.parseDurationMinutes(item.duration);
                    const endMinutes = currentMinutes + durMinutes;
                    item.endTime = this.minutesToTime(endMinutes);
                    currentMinutes = endMinutes;
                });
                this.showToast('Jadwal jam berhasil disesuaikan dengan durasi!');
            },

            timeToMinutes(timeStr) {
                if (!timeStr) return 0;
                const [h, m] = timeStr.split(':').map(Number);
                return (h * 60) + (m || 0);
            },

            minutesToTime(mins) {
                const h = Math.floor(mins / 60) % 24;
                const m = mins % 60;
                return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
            },

            parseDurationMinutes(durStr) {
                if (!durStr) return 30;
                let total = 0;
                const jamMatch = durStr.match(/(\d+)\s*(?:jam|h)/i);
                const mntMatch = durStr.match(/(\d+)\s*(?:mnt|menit|m)/i);
                if (jamMatch) total += parseInt(jamMatch[1]) * 60;
                if (mntMatch) total += parseInt(mntMatch[1]);
                if (!jamMatch && !mntMatch) {
                    const num = parseInt(durStr);
                    if (!isNaN(num)) total = num;
                }
                return total || 30;
            },

            moveItem(dayIndex, itemIndex, dir) {
                const items = this.eventData.itinerary[dayIndex].items;
                const target = itemIndex + dir;
                if (target < 0 || target >= items.length) return;
                const temp = items[itemIndex];
                items[itemIndex] = items[target];
                items[target] = temp;
                this.recalculateSchedule(dayIndex);
            },

            deleteItem(dayIndex, itemIndex) {
                if (confirm('Hapus kegiatan ini?')) {
                    this.eventData.itinerary[dayIndex].items.splice(itemIndex, 1);
                    this.recalculateSchedule(dayIndex);
                }
            },

            addActivity(dayIndex) {
                if (!this.eventData.itinerary[dayIndex].items) {
                    this.eventData.itinerary[dayIndex].items = [];
                }
                const items = this.eventData.itinerary[dayIndex].items;
                const lastItem = items[items.length - 1];
                const startTime = lastItem ? lastItem.endTime : '07:00';
                items.push({
                    id: 'item-' + Date.now(),
                    time: startTime,
                    endTime: '',
                    duration: '1 jam',
                    title: 'Kegiatan Baru',
                    description: '',
                    location: 'Lokasi Acara',
                    type: 'activity'
                });
                this.recalculateSchedule(dayIndex);
            },

            importRundownText() {
                if (!this.rundownImportText.trim()) return;
                fetch('/event/api.php?action=import_rundown', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ text: this.rundownImportText })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.items && data.items.length > 0) {
                        if (!this.eventData.itinerary[this.selectedDayIndex].items) {
                            this.eventData.itinerary[this.selectedDayIndex].items = [];
                        }
                        this.eventData.itinerary[this.selectedDayIndex].items.push(...data.items);
                        this.recalculateSchedule(this.selectedDayIndex);
                        this.rundownImportText = '';
                        this.showToast('Berhasil mengimpor ' + data.items.length + ' kegiatan!');
                    } else {
                        alert('Tidak ada format rundown yang cocok ditemukan dalam teks.');
                    }
                })
                .catch(() => { alert('Gagal mengimpor rundown.'); });
            },

            // --- ARMADA BUS ---
            addBus() {
                if (!this.eventData.buses) this.eventData.buses = [];
                this.eventData.buses.push({
                    id: 'bus-' + Date.now(),
                    busNumber: 'Bus ' + (this.eventData.buses.length + 1),
                    busName: 'Big Bus Pariwisata',
                    plateNumber: '',
                    driverName: '',
                    driverPhone: '',
                    tourLeader: '',
                    capacity: 30,
                    busImage: '',
                    driverKtpImage: '',
                    driverSimImage: '',
                    stnkImage: '',
                    healthCertificateImage: '',
                    psychologicalTestImage: ''
                });
                this.showToast('Unit bus baru berhasil ditambahkan');
            },

            deleteBus(index) {
                if (confirm('Hapus unit bus ini?')) {
                    this.eventData.buses.splice(index, 1);
                    this.showToast('Unit bus berhasil dihapus');
                }
            },

            // --- TIKET TRANSPORTASI ---
            addTicket() {
                if (!this.eventData.tickets) this.eventData.tickets = [];
                this.eventData.tickets.push({
                    id: 'ticket-' + Date.now(),
                    type: 'train',
                    title: 'Kereta Api Sancaka Eksekutif',
                    trainName: 'SANCAKA',
                    trainNumber: '81B',
                    class: 'EKSEKUTIF',
                    departure: 'Stasiun Surabaya Gubeng (SGU)',
                    arrival: 'Stasiun Solo Balapan (SLO)',
                    departureTime: '07.00 WIB',
                    arrivalTime: '10.09 WIB',
                    date: this.eventData.startDate || '',
                    ticketNumber: '',
                    passengers: ['Seluruh Peserta Tour']
                });
                this.showToast('Tiket baru berhasil ditambahkan');
            },

            deleteTicket(index) {
                if (confirm('Hapus tiket ini?')) {
                    this.eventData.tickets.splice(index, 1);
                    this.showToast('Tiket berhasil dihapus');
                }
            },

            // --- PEMBAGIAN KAMAR ---
            addRoom() {
                if (!this.eventData.rooms) this.eventData.rooms = [];
                this.eventData.rooms.push({
                    id: 'room-' + Date.now(),
                    roomNumber: String(this.eventData.rooms.length + 101),
                    roomType: 'Deluxe Twin',
                    hotel: this.eventData.location ? 'Hotel ' + this.eventData.location : 'Hotel Utama',
                    floor: '1',
                    guests: [],
                    checkIn: this.eventData.startDate || '',
                    checkOut: this.eventData.endDate || '',
                    notes: ''
                });
                this.showToast('Kamar baru berhasil ditambahkan');
            },

            deleteRoom(index) {
                if (confirm('Hapus data kamar ini?')) {
                    this.eventData.rooms.splice(index, 1);
                    this.showToast('Kamar berhasil dihapus');
                }
            },

            addRoomGuest(roomIndex, guestName) {
                if (!guestName || !guestName.trim()) return;
                if (!this.eventData.rooms[roomIndex].guests) {
                    this.eventData.rooms[roomIndex].guests = [];
                }
                this.eventData.rooms[roomIndex].guests.push(guestName.trim());
                this.showToast('Penghuni berhasil ditambahkan');
            },

            removeRoomGuest(roomIndex, guestIndex) {
                this.eventData.rooms[roomIndex].guests.splice(guestIndex, 1);
            },

            // --- KONTAK EMERGENCY & PENDAMPING ---
            addEmergencyFacility() {
                if (!this.eventData.emergencyFacilities) this.eventData.emergencyFacilities = [];
                this.eventData.emergencyFacilities.push({
                    id: 'emg-' + Date.now(),
                    name: 'Fasilitas Medis / Polisi Baru',
                    type: 'hospital',
                    address: '',
                    phone: '',
                    distance: '',
                    mapUrl: '',
                    notes: ''
                });
                this.showToast('Fasilitas darurat berhasil ditambahkan');
            },

            deleteEmergencyFacility(index) {
                if (confirm('Hapus fasilitas darurat ini?')) {
                    this.eventData.emergencyFacilities.splice(index, 1);
                    this.showToast('Fasilitas darurat berhasil dihapus');
                }
            },

            addContact() {
                if (!this.eventData.contacts) this.eventData.contacts = [];
                this.eventData.contacts.push({
                    id: 'contact-' + Date.now(),
                    name: 'Nama Pendamping',
                    role: 'Tour Leader',
                    phone: '6281324345577',
                    avatar: ''
                });
                this.showToast('Kontak pendamping ditambahkan');
            },

            deleteContact(index) {
                if (confirm('Hapus kontak ini?')) {
                    this.eventData.contacts.splice(index, 1);
                    this.showToast('Kontak berhasil dihapus');
                }
            },

            // --- DATA PESERTA & KELOMPOK ---
            addParticipant() {
                if (!this.eventData.participants) this.eventData.participants = [];
                this.eventData.participants.push({
                    id: 'p-' + Date.now(),
                    name: 'Peserta Baru',
                    role: 'Siswa',
                    gender: 'L',
                    institution: '',
                    phone: '',
                    roomNumber: '',
                    busNumber: '',
                    groupName: '',
                    emergencyContact: '',
                    notes: ''
                });
                this.showToast('Peserta baru berhasil ditambahkan');
            },

            deleteParticipant(index) {
                if (confirm('Hapus data peserta ini?')) {
                    this.eventData.participants.splice(index, 1);
                    this.showToast('Peserta berhasil dihapus');
                }
            },

            addGroup() {
                if (!this.eventData.groups) this.eventData.groups = [];
                this.eventData.groups.push({
                    id: 'grp-' + Date.now(),
                    name: 'Kelompok ' + (this.eventData.groups.length + 1),
                    leader: '',
                    mentor: '',
                    projectTopic: '',
                    members: [],
                    notes: ''
                });
                this.showToast('Kelompok baru berhasil ditambahkan');
            },

            deleteGroup(index) {
                if (confirm('Hapus kelompok ini?')) {
                    this.eventData.groups.splice(index, 1);
                    this.showToast('Kelompok berhasil dihapus');
                }
            },

            addGroupMember(groupIndex, memberName) {
                if (!memberName || !memberName.trim()) return;
                if (!this.eventData.groups[groupIndex].members) {
                    this.eventData.groups[groupIndex].members = [];
                }
                this.eventData.groups[groupIndex].members.push(memberName.trim());
                this.showToast('Anggota ditambahkan ke kelompok');
            },

            removeGroupMember(groupIndex, memberIndex) {
                this.eventData.groups[groupIndex].members.splice(memberIndex, 1);
            }
        }));
    });
    </script>
</head>
<body x-data="adminApp" class="bg-slate-100 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen selection:bg-blue-600 selection:text-white transition-colors duration-200">

    <!-- Toast Notification -->
    <div x-show="toastMessage" x-cloak
         class="fixed bottom-6 right-6 z-50 px-5 py-3 rounded-2xl shadow-2xl text-xs font-semibold flex items-center gap-2 transition"
         :class="toastType === 'success' ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white'">
        <span x-text="toastMessage"></span>
    </div>

    <!-- Login Modal if Not Logged In -->
    <div x-show="!isLoggedIn" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/95 backdrop-blur-md">
        <div class="w-full max-w-md bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-8 shadow-2xl text-center">
            <img src="/event/assets/logos/logo-orange.png" alt="Seven&Co" class="h-9 mx-auto mb-6 object-contain" onerror="this.src='/event/assets/logos/logo-blue.png'; this.onerror=null;">
            <h2 class="text-xl font-bold text-slate-900 dark:text-white mb-1">Admin Seven&Co Tour</h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">Masuk untuk mengelola jadwal, peserta, kamar, dan armada tour.</p>

            <form @submit.prevent="doLogin" class="space-y-4">
                <div>
                    <input type="text" x-model="loginUser" placeholder="Username (admin)" required
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <input type="password" x-model="loginPass" placeholder="Password (se7ennco)" required
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-slate-900 dark:text-white text-sm focus:outline-none focus:border-blue-500">
                </div>
                <template x-if="loginError">
                    <p class="text-xs text-rose-500 font-medium" x-text="loginError"></p>
                </template>
                <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl text-sm transition shadow-lg shadow-blue-600/30">
                    Masuk Dashboard
                </button>
            </form>
            <div class="mt-6 text-xs text-slate-500">
                <a href="/event/" class="hover:text-blue-500">&larr; Kembali ke Beranda</a>
            </div>
        </div>
    </div>

    <!-- Admin Panel (Logged In) -->
    <div x-show="isLoggedIn" x-cloak class="min-h-screen flex flex-col">

        <!-- Top Bar -->
        <header class="border-b border-slate-200 dark:border-slate-800 bg-white/90 dark:bg-slate-900/90 backdrop-blur sticky top-0 z-40">
            <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <img src="/event/assets/logos/logo-orange.png" alt="Seven&Co" class="h-7 w-auto" onerror="this.src='/event/assets/logos/logo-blue.png'; this.onerror=null;">
                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400 px-2 py-0.5 rounded bg-blue-500/10 border border-blue-500/20">MANAJEMEN TOUR</span>
                </div>

                <!-- Action Controls: Selector, Create Event, Theme Toggle, Save, View -->
                <div class="flex items-center gap-2 sm:gap-3 flex-wrap justify-end">
                    <!-- Event Selector -->
                    <select onchange="window.location.href='/event/admin?event=' + this.value"
                            class="bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs rounded-xl px-3 py-2 text-slate-800 dark:text-slate-200 focus:outline-none focus:border-blue-500 font-medium">
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= htmlspecialchars($ev['slug']) ?>" <?= $ev['slug'] === $selectedSlug ? 'selected' : '' ?>>
                                <?= htmlspecialchars($ev['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <!-- Button + Tambah Event Baru -->
                    <button @click="newEventModalOpen = true"
                            class="px-3 py-2 bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs rounded-xl transition shadow-sm flex items-center gap-1">
                        <span>+</span> Event Baru
                    </button>

                    <!-- Save Event -->
                    <button @click="saveEvent" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl transition shadow-lg shadow-emerald-600/20 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan
                    </button>

                    <!-- Dark / Light Mode Toggle -->
                    <button @click="toggleTheme()" type="button" class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 border border-slate-200 dark:border-slate-700 flex items-center justify-center transition shrink-0" title="Ganti Mode Gelap / Terang">
                        <svg x-show="isDarkMode" class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <svg x-show="!isDarkMode" class="w-4 h-4 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                    </button>

                    <!-- View Web -->
                    <a :href="'/event/' + eventData.slug" target="_blank" class="px-3 py-2 bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs rounded-xl border border-slate-300 dark:border-slate-700 transition">
                        Buka Web &rarr;
                    </a>

                    <button @click="doLogout" class="text-xs text-rose-500 hover:text-rose-600 p-2">Keluar</button>
                </div>
            </div>
        </header>

        <!-- Admin Navigation Tabs with Auto-Hiding Left/Right Arrow Indicators -->
        <div class="bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800 sticky top-16 z-30 shadow-sm py-1.5">
            <div class="max-w-6xl mx-auto px-4 relative flex items-center">

                <!-- Left Arrow Button -->
                <button type="button"
                        x-show="canScrollLeft"
                        x-cloak
                        x-transition.opacity.duration.200ms
                        @click="scrollTabs(-1)"
                        aria-label="Geser ke kiri"
                        class="absolute left-2 z-20 w-8 h-8 rounded-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 shadow-md text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-center transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <div x-show="canScrollLeft" x-cloak class="absolute left-0 top-0 bottom-0 w-12 bg-gradient-to-r from-white dark:from-slate-900 to-transparent pointer-events-none z-10"></div>

                <!-- Tabs Container -->
                <div x-ref="tabContainer"
                     @scroll.passive="updateScrollButtons()"
                     class="flex items-center gap-2 overflow-x-auto no-scrollbar scroll-smooth py-1 w-full px-1">
                    <button @click="activeTab = 'general'" :class="activeTab === 'general' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'" class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition shrink-0">
                        ⚙️ Info Umum & Banner
                    </button>
                    <button @click="activeTab = 'itinerary'" :class="activeTab === 'itinerary' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'" class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition shrink-0">
                        📅 Itinerary & Durasi Otomatis
                    </button>
                    <button @click="activeTab = 'tickets'" :class="activeTab === 'tickets' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'" class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition shrink-0">
                        🎫 Tiket Transportasi
                    </button>
                    <button @click="activeTab = 'buses'" :class="activeTab === 'buses' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'" class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition shrink-0">
                        🚌 Bus & Legalitas Supir
                    </button>
                    <button @click="activeTab = 'rooms'" :class="activeTab === 'rooms' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'" class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition shrink-0">
                        🛏️ Pembagian Kamar
                    </button>
                    <button @click="activeTab = 'participants'" :class="activeTab === 'participants' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'" class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition shrink-0">
                        👥 Peserta & Kelompok
                    </button>
                    <button @click="activeTab = 'emergency'" :class="activeTab === 'emergency' ? 'bg-rose-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'" class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition shrink-0">
                        🚨 Kontak Emergency
                    </button>
                    <button @click="activeTab = 'import'" :class="activeTab === 'import' ? 'bg-purple-600 text-white font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800'" class="px-4 py-2 rounded-xl text-xs whitespace-nowrap transition shrink-0">
                        ⚡ Impor Rundown Teks / PDF
                    </button>
                </div>

                <!-- Right Arrow Button -->
                <button type="button"
                        x-show="canScrollRight"
                        x-cloak
                        x-transition.opacity.duration.200ms
                        @click="scrollTabs(1)"
                        aria-label="Geser ke kanan"
                        class="absolute right-2 z-20 w-8 h-8 rounded-full bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 shadow-md text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-center transition active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path></svg>
                </button>
                <div x-show="canScrollRight" x-cloak class="absolute right-0 top-0 bottom-0 w-12 bg-gradient-to-l from-white dark:from-slate-900 to-transparent pointer-events-none z-10"></div>

            </div>
        </div>

        <!-- Main Form Area -->
        <main class="max-w-6xl mx-auto px-4 py-8 flex-1 w-full">

            <!-- TAB: GENERAL INFO & HEADER BANNER -->
            <section x-show="activeTab === 'general'" class="space-y-6 max-w-3xl">
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 space-y-4 shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                        <h3 class="text-base font-bold text-slate-900 dark:text-white">Informasi Utama Event</h3>
                        <button type="button" @click="deleteCurrentEvent" class="text-xs font-semibold text-rose-500 hover:text-rose-600 flex items-center gap-1">
                            🗑️ Hapus Event Ini
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Nama Event</label>
                            <input type="text" x-model="eventData.name" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">URL Slug (misal: cikaly6surakarta)</label>
                            <input type="text" x-model="eventData.slug" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Password Akses Peserta</label>
                            <input type="text" x-model="eventData.password" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Tanggal Mulai</label>
                            <input type="text" x-model="eventData.startDate" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Tanggal Selesai</label>
                            <input type="text" x-model="eventData.endDate" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Destinasi / Lokasi</label>
                        <input type="text" x-model="eventData.location" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                    </div>

                    <div>
                        <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Deskripsi Tour</label>
                        <textarea x-model="eventData.description" rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white"></textarea>
                    </div>

                    <!-- Header Banner (Google Form Style) & Cover Event -->
                    <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-5">
                        <!-- Banner Atas Tampilan Peserta -->
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="text-xs font-bold text-slate-900 dark:text-white">Foto Header Banner (Gaya Google Form)</label>
                                <span class="text-[10px] text-blue-600 dark:text-blue-400 font-semibold">Tersimpan di File Manager Web (/event/uploads/)</span>
                            </div>
                            <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-2.5 leading-relaxed">
                                Foto banner lebar di bagian paling atas tampilan peserta. Anda dapat mengunggah langsung lewat tombol <strong>Upload Banner</strong> di bawah, atau ketik nama file yang Anda upload manual di cPanel File Manager (contoh: <code class="text-blue-500 font-mono">/event/uploads/banner.jpg</code>).
                            </p>

                            <div class="flex items-center gap-3">
                                <input type="text" x-model="eventData.headerBanner" placeholder="Contoh: /event/uploads/banner.jpg atau upload langsung..."
                                       class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                                
                                <label class="px-4 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs rounded-xl cursor-pointer transition shrink-0 shadow-sm flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    <span>Upload Banner</span>
                                    <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { eventData.headerBanner = url; })">
                                </label>
                            </div>

                            <template x-if="eventData.headerBanner">
                                <div class="mt-3 h-36 rounded-2xl overflow-hidden border border-slate-300 dark:border-slate-800 relative group bg-slate-950">
                                    <img :src="eventData.headerBanner" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent flex items-end justify-between p-3 opacity-90 group-hover:opacity-100 transition">
                                        <span class="text-[11px] font-mono text-slate-200 truncate" x-text="eventData.headerBanner"></span>
                                        <button type="button" @click="eventData.headerBanner = ''" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-[10px] font-bold shadow hover:bg-rose-500 shrink-0">
                                            Hapus Banner
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Foto Cover Event (Thumbnail Card) -->
                        <div>
                            <label class="text-xs font-bold text-slate-900 dark:text-white block mb-1">Foto Cover / Kartu Event (Opsional)</label>
                            <div class="flex items-center gap-3">
                                <input type="text" x-model="eventData.coverImage" placeholder="Contoh: /event/uploads/cover.jpg..."
                                       class="flex-1 px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                                
                                <label class="px-3.5 py-2 bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white font-semibold text-xs rounded-xl cursor-pointer transition shrink-0">
                                    <span>Upload Cover</span>
                                    <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { eventData.coverImage = url; })">
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB: ITINERARY & AUTO DURATION RECALCULATION -->
            <section x-show="activeTab === 'itinerary'" class="space-y-6">
                <!-- Days Tab Bar -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 overflow-x-auto">
                        <template x-for="(day, dIdx) in eventData.itinerary" :key="day.id || dIdx">
                            <button @click="selectedDayIndex = dIdx"
                                    :class="selectedDayIndex === dIdx ? 'bg-blue-600 text-white font-bold' : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 border border-slate-200 dark:border-slate-800'"
                                    class="px-4 py-2 rounded-xl text-xs transition whitespace-nowrap shadow-sm">
                                <span x-text="'Hari ' + (dIdx + 1)"></span>
                            </button>
                        </template>
                    </div>

                    <button @click="recalculateSchedule(selectedDayIndex)"
                            class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold rounded-xl flex items-center gap-1.5 transition shadow-sm">
                        ⚡ Sesuaikan Jam Berdasarkan Durasi
                    </button>
                </div>

                <!-- Current Selected Day Details -->
                <template x-if="eventData.itinerary && eventData.itinerary[selectedDayIndex]">
                    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 space-y-6 shadow-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-4 border-b border-slate-200 dark:border-slate-800">
                            <div>
                                <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Judul Hari (misal: Hari 1: Keberangkatan Kereta...)</label>
                                <input type="text" x-model="eventData.itinerary[selectedDayIndex].title" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                            </div>
                            <div>
                                <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Tanggal (YYYY-MM-DD, misal: 2026-11-24)</label>
                                <input type="text" x-model="eventData.itinerary[selectedDayIndex].date" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                            </div>
                        </div>

                        <!-- Activities List -->
                        <div class="space-y-4">
                            <template x-for="(item, iIdx) in eventData.itinerary[selectedDayIndex].items" :key="item.id || iIdx">
                                <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800/80 rounded-2xl p-4 space-y-3">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-mono font-bold text-blue-600 dark:text-blue-400" x-text="'#' + (iIdx + 1)"></span>
                                            <!-- Up / Down buttons -->
                                            <button @click="moveItem(selectedDayIndex, iIdx, -1)" class="p-1 rounded bg-white dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 text-xs border border-slate-200 dark:border-slate-700">&uarr;</button>
                                            <button @click="moveItem(selectedDayIndex, iIdx, 1)" class="p-1 rounded bg-white dark:bg-slate-900 hover:bg-slate-200 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-400 text-xs border border-slate-200 dark:border-slate-700">&darr;</button>
                                        </div>

                                        <button @click="deleteItem(selectedDayIndex, iIdx)" class="text-xs text-rose-500 hover:text-rose-600 font-medium">Hapus</button>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                        <div>
                                            <label class="text-[10px] text-slate-500 uppercase block mb-1">Jam Mulai</label>
                                            <input type="text" x-model="item.time" @change="recalculateSchedule(selectedDayIndex)" class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                                        </div>
                                        <div>
                                            <label class="text-[10px] text-slate-500 uppercase block mb-1">Jam Selesai</label>
                                            <input type="text" x-model="item.endTime" class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                                        </div>
                                        <div>
                                            <label class="text-[10px] text-emerald-600 dark:text-emerald-400 font-bold uppercase block mb-1">Durasi Kegiatan</label>
                                            <input type="text" x-model="item.duration" @change="recalculateSchedule(selectedDayIndex)" placeholder="misal: 1 jam 30 mnt" class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-emerald-500/50 text-xs text-emerald-600 dark:text-emerald-300 font-medium">
                                        </div>
                                        <div>
                                            <label class="text-[10px] text-slate-500 uppercase block mb-1">Kategori</label>
                                            <select x-model="item.type" class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                                <option value="activity">Aktivitas</option>
                                                <option value="transport">Transport</option>
                                                <option value="meal">Makan</option>
                                                <option value="hotel">Hotel</option>
                                                <option value="meeting">Meeting</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="text-[10px] text-slate-500 uppercase block mb-1">Nama Kegiatan</label>
                                            <input type="text" x-model="item.title" class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-bold">
                                        </div>
                                        <div>
                                            <label class="text-[10px] text-slate-500 uppercase block mb-1">Lokasi</label>
                                            <input type="text" x-model="item.location" class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-[10px] text-slate-500 uppercase block mb-1">Deskripsi Tambahan</label>
                                        <input type="text" x-model="item.description" class="w-full px-3 py-1.5 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-700 dark:text-slate-300">
                                    </div>

                                    <!-- Upload Foto Kegiatan (Maks 500kb) -->
                                    <div class="pt-2 border-t border-slate-200 dark:border-slate-900 flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-2">
                                            <label class="text-[11px] text-blue-600 dark:text-blue-400 hover:underline font-semibold cursor-pointer">
                                                📷 Upload Foto Kegiatan (Maks 500 KB)
                                                <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { item.photo = url; })">
                                            </label>
                                            <span class="text-[10px] text-slate-500" x-text="item.photo ? 'Foto terpasang' : 'Belum ada foto'"></span>
                                        </div>
                                        <template x-if="item.photo">
                                            <button @click="item.photo = ''" class="text-[10px] text-rose-500">Hapus Foto</button>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <button @click="addActivity(selectedDayIndex)"
                                class="w-full py-3 bg-slate-50 dark:bg-slate-950 hover:bg-slate-100 dark:hover:bg-slate-800 border border-dashed border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 rounded-2xl text-xs font-semibold transition">
                            + Tambah Kegiatan Baru
                        </button>
                    </div>
                </template>
            </section>

            <!-- TAB: TIKET TRANSPORTASI -->
            <section x-show="activeTab === 'tickets'" class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span>🎫 Tiket Transportasi Kereta Api & Bus Rombongan</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 font-semibold" x-text="(eventData.tickets?.length || 0) + ' Tiket'"></span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Jadwal tiket keberangkatan dan kepulangan kereta api KAI serta armada bus rombongan.</p>
                    </div>
                    <button type="button" @click="addTicket()" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 transition shadow-sm w-fit">
                        <span>+ Tambah Tiket</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="(tkt, tIdx) in (eventData.tickets || [])" :key="tkt.id || tIdx">
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 space-y-3.5 shadow-sm hover:border-blue-500/40 transition">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                                <div class="flex items-center gap-2">
                                    <select x-model="tkt.type" class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs font-semibold text-slate-900 dark:text-white">
                                        <option value="train">🚆 Kereta Api</option>
                                        <option value="bus">🚌 Bus Pariwisata</option>
                                        <option value="flight">✈️ Pesawat</option>
                                    </select>
                                </div>
                                <button type="button" @click="deleteTicket(tIdx)" class="text-xs text-rose-500 hover:text-rose-700 dark:hover:text-rose-400 p-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/50 transition" title="Hapus Tiket">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                                <div class="sm:col-span-2">
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Judul Tiket</label>
                                    <input type="text" x-model="tkt.title" placeholder="Kereta Api Sancaka Eksekutif..." class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Kelas</label>
                                    <input type="text" x-model="tkt.class" placeholder="EKSEKUTIF" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Nama KA / Armada</label>
                                    <input type="text" x-model="tkt.trainName" placeholder="SANCAKA" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Nomor KA / Plat</label>
                                    <input type="text" x-model="tkt.trainNumber" placeholder="81B" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Stasiun / Titik Berangkat</label>
                                    <input type="text" x-model="tkt.departure" placeholder="Stasiun Surabaya Gubeng (SGU)" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Jam Berangkat</label>
                                    <input type="text" x-model="tkt.departureTime" placeholder="07.00 WIB" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Stasiun / Titik Tiba</label>
                                    <input type="text" x-model="tkt.arrival" placeholder="Stasiun Solo Balapan (SLO)" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Jam Tiba</label>
                                    <input type="text" x-model="tkt.arrivalTime" placeholder="10.09 WIB" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-xs">
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Tanggal</label>
                                    <input type="text" x-model="tkt.date" placeholder="2026-11-24" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Kode Tiket / Booking</label>
                                    <input type="text" x-model="tkt.ticketNumber" placeholder="81B / SGU - SLO" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>

                            <template x-if="tkt.bookingCodes && tkt.bookingCodes.length">
                                <div class="pt-2 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center gap-1.5">
                                    <span class="text-[10px] text-slate-400">Kode Booking KAI:</span>
                                    <template x-for="bcode in tkt.bookingCodes" :key="bcode">
                                        <span class="font-mono text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20" x-text="bcode"></span>
                                    </template>
                                </div>
                            </template>

                            <template x-if="tkt.manifest && tkt.manifest.length">
                                <div class="pt-2 border-t border-slate-100 dark:border-slate-800" x-data="{ openAdminManifest: false }">
                                    <div class="flex items-center justify-between">
                                        <span class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-wider" x-text="'Manifest Penumpang (' + tkt.manifest.length + ' Kursi)'"></span>
                                        <button type="button" @click="openAdminManifest = !openAdminManifest" class="text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:underline" x-text="openAdminManifest ? 'Tutup ▲' : 'Lihat ' + tkt.manifest.length + ' Kursi ▼'"></button>
                                    </div>
                                    <div x-show="openAdminManifest" class="mt-2 max-h-48 overflow-y-auto rounded-xl border border-slate-200 dark:border-slate-800 divide-y divide-slate-100 dark:divide-slate-800/60 bg-slate-50/50 dark:bg-slate-950/40 text-xs">
                                        <template x-for="m in tkt.manifest" :key="m.no">
                                            <div class="p-2 flex items-center justify-between">
                                                <div class="flex items-center gap-1.5 truncate">
                                                    <span class="text-[10px] font-mono text-slate-400" x-text="m.no + '.'"></span>
                                                    <span class="font-medium truncate" x-text="m.name"></span>
                                                </div>
                                                <div class="flex items-center gap-1 shrink-0">
                                                    <span class="font-mono text-[10px] font-bold px-1.5 py-0.5 rounded bg-blue-500/10 text-blue-600 dark:text-blue-400 border border-blue-500/20" x-text="m.seat"></span>
                                                    <span class="font-mono text-[9px] text-slate-400 hidden sm:inline" x-text="m.bookingCode"></span>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </section>

            <!-- TAB: BUS & LEGALITAS SUPIR (6 DOKUMEN) -->
            <section x-show="activeTab === 'buses'" class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span>🚌 Armada Bus & Kelengkapan Legalitas Supir</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 font-semibold" x-text="(eventData.buses?.length || 0) + ' Unit Bus'"></span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Data supir, nomor plat, kontak WA, serta 6 dokumen sertifikasi & kesehatan driver.</p>
                    </div>
                    <button type="button" @click="addBus()" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 transition shadow-sm w-fit">
                        <span>+ Tambah Bus</span>
                    </button>
                </div>

                <!-- Empty State -->
                <template x-if="!eventData.buses || eventData.buses.length === 0">
                    <div class="bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-800 rounded-3xl p-10 text-center">
                        <span class="text-3xl block mb-2">🚌</span>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Belum ada unit bus terdaftar</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Tambahkan armada bus dan supir untuk event tour ini.</p>
                        <button type="button" @click="addBus()" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-semibold">
                            + Tambah Bus Pertama
                        </button>
                    </div>
                </template>

                <div class="space-y-6">
                    <template x-for="(bus, bIdx) in eventData.buses" :key="bus.id || bIdx">
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 space-y-4 shadow-sm hover:border-blue-500/40 transition">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                                <span class="text-xs font-bold text-blue-600 dark:text-blue-400" x-text="'Armada ' + (bus.busNumber || ('Bus ' + (bIdx + 1)))"></span>
                                <button type="button" @click="deleteBus(bIdx)" class="text-xs text-rose-500 hover:text-rose-700 dark:hover:text-rose-400 p-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/50 transition" title="Hapus Bus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Nomor Bus</label>
                                    <input type="text" x-model="bus.busNumber" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Tipe / Merk Bus</label>
                                    <input type="text" x-model="bus.busName" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Plat Nomor</label>
                                    <input type="text" x-model="bus.plateNumber" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div>
                                    <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Nama Driver</label>
                                    <input type="text" x-model="bus.driverName" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">No HP Driver (WA)</label>
                                    <input type="text" x-model="bus.driverPhone" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Tour Leader Pendamping</label>
                                    <input type="text" x-model="bus.tourLeader" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>

                            <!-- 6 Upload Legal Documents -->
                            <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
                                <h4 class="text-xs font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-3">Upload Dokumen Legalitas (Maks 500 KB):</h4>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                                    <!-- Foto Bus -->
                                    <div class="bg-slate-50 dark:bg-slate-950 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                                        <span class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">🚌 Foto Unit Bus</span>
                                        <input type="text" x-model="bus.busImage" placeholder="URL Foto..." class="w-full px-2 py-1 mb-2 rounded bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-[11px] text-slate-900 dark:text-white">
                                        <label class="text-[10px] text-blue-600 dark:text-blue-400 font-bold cursor-pointer">
                                            Upload File
                                            <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { bus.busImage = url; })">
                                        </label>
                                    </div>

                                    <!-- KTP Driver -->
                                    <div class="bg-slate-50 dark:bg-slate-950 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                                        <span class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">🪪 Foto KTP Driver</span>
                                        <input type="text" x-model="bus.driverKtpImage" placeholder="URL KTP..." class="w-full px-2 py-1 mb-2 rounded bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-[11px] text-slate-900 dark:text-white">
                                        <label class="text-[10px] text-blue-600 dark:text-blue-400 font-bold cursor-pointer">
                                            Upload File
                                            <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { bus.driverKtpImage = url; })">
                                        </label>
                                    </div>

                                    <!-- SIM Driver -->
                                    <div class="bg-slate-50 dark:bg-slate-950 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                                        <span class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">💳 SIM B1/B2 Driver</span>
                                        <input type="text" x-model="bus.driverSimImage" placeholder="URL SIM..." class="w-full px-2 py-1 mb-2 rounded bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-[11px] text-slate-900 dark:text-white">
                                        <label class="text-[10px] text-blue-600 dark:text-blue-400 font-bold cursor-pointer">
                                            Upload File
                                            <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { bus.driverSimImage = url; })">
                                        </label>
                                    </div>

                                    <!-- STNK Bus -->
                                    <div class="bg-slate-50 dark:bg-slate-950 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                                        <span class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">📄 STNK Bus</span>
                                        <input type="text" x-model="bus.stnkImage" placeholder="URL STNK..." class="w-full px-2 py-1 mb-2 rounded bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-[11px] text-slate-900 dark:text-white">
                                        <label class="text-[10px] text-blue-600 dark:text-blue-400 font-bold cursor-pointer">
                                            Upload File
                                            <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { bus.stnkImage = url; })">
                                        </label>
                                    </div>

                                    <!-- Surat Sehat -->
                                    <div class="bg-slate-50 dark:bg-slate-950 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                                        <span class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">🩺 Surat Sehat Driver</span>
                                        <input type="text" x-model="bus.healthCertificateImage" placeholder="URL Surat..." class="w-full px-2 py-1 mb-2 rounded bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-[11px] text-slate-900 dark:text-white">
                                        <label class="text-[10px] text-blue-600 dark:text-blue-400 font-bold cursor-pointer">
                                            Upload File
                                            <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { bus.healthCertificateImage = url; })">
                                        </label>
                                    </div>

                                    <!-- Psikotes Driver -->
                                    <div class="bg-slate-50 dark:bg-slate-950 p-3 rounded-xl border border-slate-200 dark:border-slate-800">
                                        <span class="block font-semibold text-slate-700 dark:text-slate-300 mb-1">🧠 Hasil Psikotes</span>
                                        <input type="text" x-model="bus.psychologicalTestImage" placeholder="URL Psikotes..." class="w-full px-2 py-1 mb-2 rounded bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-[11px] text-slate-900 dark:text-white">
                                        <label class="text-[10px] text-blue-600 dark:text-blue-400 font-bold cursor-pointer">
                                            Upload File
                                            <input type="file" accept="image/*" class="hidden" @change="uploadImage($event.target.files[0], (url) => { bus.psychologicalTestImage = url; })">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            <!-- TAB: PEMBAGIAN KAMAR -->
            <section x-show="activeTab === 'rooms'" class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span>🛏️ Pembagian Kamar & Akomodasi Hotel</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 font-semibold" x-text="(eventData.rooms?.length || 0) + ' Kamar'"></span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Atur alokasi nomor kamar, tipe ranjang, hotel, serta nama-nama penghuni kamar.</p>
                    </div>
                    <button type="button" @click="addRoom()" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 transition shadow-sm w-fit">
                        <span>+ Tambah Kamar</span>
                    </button>
                </div>

                <!-- Empty State -->
                <template x-if="!eventData.rooms || eventData.rooms.length === 0">
                    <div class="bg-white dark:bg-slate-900 border border-dashed border-slate-300 dark:border-slate-800 rounded-3xl p-10 text-center">
                        <span class="text-3xl block mb-2">🛏️</span>
                        <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1">Belum ada data kamar</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Tambahkan pembagian kamar hotel untuk peserta tour.</p>
                        <button type="button" @click="addRoom()" class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-semibold">
                            + Tambah Kamar Pertama
                        </button>
                    </div>
                </template>

                <!-- Rooms Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="(room, rIdx) in (eventData.rooms || [])" :key="room.id || rIdx">
                        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 space-y-4 shadow-sm hover:border-blue-500/40 transition">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800/60">
                                        #<span x-text="room.roomNumber || (rIdx + 1)"></span>
                                    </span>
                                    <span class="text-xs font-semibold text-slate-700 dark:text-slate-300" x-text="room.roomType || 'Deluxe Twin'"></span>
                                </div>
                                <button type="button" @click="deleteRoom(rIdx)" class="text-xs text-rose-500 hover:text-rose-700 dark:hover:text-rose-400 p-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/50 transition" title="Hapus Kamar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                                <div>
                                    <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Nomor Kamar</label>
                                    <input type="text" x-model="room.roomNumber" placeholder="301" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Tipe Kamar / Bed</label>
                                    <input type="text" x-model="room.roomType" placeholder="Deluxe Twin" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div class="col-span-2 sm:col-span-1">
                                    <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Hotel / Penginapan</label>
                                    <input type="text" x-model="room.hotel" placeholder="Hotel Solo" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>

                            <div>
                                <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Catatan Kamar (Opsional)</label>
                                <input type="text" x-model="room.notes" placeholder="Connecting door ke 302 / Non-smoking" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                            </div>

                            <!-- Occupants / Penghuni Kamar -->
                            <div class="pt-2 border-t border-slate-100 dark:border-slate-800">
                                <label class="text-[11px] font-bold text-slate-700 dark:text-slate-300 block mb-2 flex items-center justify-between">
                                    <span>Penghuni Kamar:</span>
                                    <span class="text-[10px] text-slate-400" x-text="(room.guests?.length || 0) + ' Orang'"></span>
                                </label>

                                <!-- Chips List -->
                                <div class="flex flex-wrap gap-1.5 mb-2.5">
                                    <template x-for="(guest, gIdx) in (room.guests || [])" :key="gIdx">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-200 text-xs border border-slate-200 dark:border-slate-700">
                                            <span x-text="guest"></span>
                                            <button type="button" @click="removeRoomGuest(rIdx, gIdx)" class="text-slate-400 hover:text-rose-500 font-bold ml-1 text-sm leading-none">&times;</button>
                                        </span>
                                    </template>
                                    <template x-if="!room.guests || room.guests.length === 0">
                                        <span class="text-[11px] text-slate-400 italic">Belum ada penghuni terdaftar</span>
                                    </template>
                                </div>

                                <!-- Add Guest Input -->
                                <div class="flex items-center gap-1.5" x-data="{ newName: '' }">
                                    <input type="text" x-model="newName" @keydown.enter.prevent="if(newName.trim()){ addRoomGuest(rIdx, newName); newName = ''; }" placeholder="Ketik nama penghuni..." class="flex-1 px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    <button type="button" @click="if(newName.trim()){ addRoomGuest(rIdx, newName); newName = ''; }" class="px-3 py-1.5 bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-semibold shrink-0">
                                        + Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            <!-- TAB: KONTAK EMERGENCY -->
            <section x-show="activeTab === 'emergency'" class="space-y-6">
                <!-- Header -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span>🚨 Kontak Emergency & Fasilitas Medis</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 font-semibold" x-text="(eventData.emergencyFacilities?.length || 0) + ' Fasilitas'"></span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Kontak rumah sakit, IGD, kepolisian terdekat, serta hotline tim Seven&Co 24/7.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="addContact()" class="px-3.5 py-2 bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 transition shadow-sm">
                            <span>+ Tim Seven&Co</span>
                        </button>
                        <button type="button" @click="addEmergencyFacility()" class="px-3.5 py-2 bg-rose-600 hover:bg-rose-500 text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 transition shadow-sm">
                            <span>+ Fasilitas Darurat</span>
                        </button>
                    </div>
                </div>

                <!-- PART A: Tim Pendamping & Hotline Seven&Co -->
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 space-y-4 shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span>📞 Tim Pendamping & Medis Seven&Co</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 font-semibold">Siaga Tour</span>
                        </h4>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <template x-for="(contact, cIdx) in (eventData.contacts || [])" :key="contact.id || cIdx">
                            <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-2.5 relative">
                                <button type="button" @click="deleteContact(cIdx)" class="absolute top-3 right-3 text-slate-400 hover:text-rose-500 text-sm font-bold" title="Hapus kontak">&times;</button>
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Nama Petugas / Tim</label>
                                    <input type="text" x-model="contact.name" placeholder="Nama..." class="w-full px-2.5 py-1 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Peran / Jabatan</label>
                                    <input type="text" x-model="contact.role" placeholder="Tour Leader / PIC Medis..." class="w-full px-2.5 py-1 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                                <div>
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Nomor WhatsApp / Telepon</label>
                                    <input type="text" x-model="contact.phone" placeholder="6281324345577" class="w-full px-2.5 py-1 rounded-lg bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- PART B: Fasilitas Medis & Darurat Sekitar Rute -->
                <div class="space-y-4">
                    <h4 class="text-sm font-bold text-slate-900 dark:text-white">🏥 Daftar Rumah Sakit, Klinik & Kepolisian</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="(emg, eIdx) in (eventData.emergencyFacilities || [])" :key="emg.id || eIdx">
                            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 space-y-3.5 shadow-sm hover:border-rose-500/40 transition">
                                <div class="flex items-center justify-between pb-3 border-b border-slate-100 dark:border-slate-800">
                                    <div class="flex items-center gap-2">
                                        <select x-model="emg.type" class="px-2 py-1 rounded-lg bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs font-semibold text-slate-900 dark:text-white">
                                            <option value="hospital">🏥 Rumah Sakit / IGD</option>
                                            <option value="clinic">🩺 Klinik / Puskesmas</option>
                                            <option value="police">👮 Polsek / Polres</option>
                                            <option value="callcenter">📞 Call Center / SAR</option>
                                            <option value="other">🚨 Lainnya</option>
                                        </select>
                                    </div>
                                    <button type="button" @click="deleteEmergencyFacility(eIdx)" class="text-xs text-rose-500 hover:text-rose-700 dark:hover:text-rose-400 p-1 rounded hover:bg-rose-50 dark:hover:bg-rose-950/50 transition" title="Hapus Fasilitas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Nama Fasilitas</label>
                                        <input type="text" x-model="emg.name" placeholder="RS PKU Muhammadiyah..." class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Nomor Telepon Emergency</label>
                                        <input type="text" x-model="emg.phone" placeholder="+62 271 714545" class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Jarak / Lokasi Relatif</label>
                                        <input type="text" x-model="emg.distance" placeholder="1.2 km dari Hotel..." class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Link Google Maps</label>
                                        <input type="text" x-model="emg.mapUrl" placeholder="https://maps.google.com/?q=..." class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                </div>

                                <div class="text-xs">
                                    <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Alamat Lengkap</label>
                                    <input type="text" x-model="emg.address" placeholder="Jl. Slamet Riyadi No. ..." class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>

                                <div class="text-xs">
                                    <label class="text-[11px] text-slate-500 dark:text-slate-400 block mb-1">Catatan Layanan</label>
                                    <input type="text" x-model="emg.notes" placeholder="IGD 24 Jam, kerjasama BPJS..." class="w-full px-2.5 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <!-- TAB: DATA PESERTA & KELOMPOK -->
            <section x-show="activeTab === 'participants'" class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
                            <span>👥 Peserta & Pembagian Kelompok</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 font-semibold" x-text="(eventData.participants?.length || 0) + ' Peserta'"></span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Kelola daftar seluruh peserta, alokasi bus & kamar, serta kelompok projek riset.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="addGroup()" class="px-3.5 py-2 bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 transition shadow-sm">
                            <span>+ Tambah Kelompok</span>
                        </button>
                        <button type="button" @click="addParticipant()" class="px-3.5 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-semibold flex items-center gap-1.5 transition shadow-sm">
                            <span>+ Tambah Peserta</span>
                        </button>
                    </div>
                </div>

                <!-- PART A: Daftar Peserta Tour -->
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 space-y-4 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 pb-3">
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">Daftar Lengkap Peserta</h4>
                        <div class="w-full sm:w-64">
                            <input type="text" x-model="participantSearch" placeholder="Cari nama peserta..." class="w-full px-3 py-1.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div class="space-y-3">
                        <template x-for="(part, pIdx) in (eventData.participants || [])" :key="part.id || pIdx">
                            <div x-show="!participantSearch || (part.name && part.name.toLowerCase().includes(participantSearch.toLowerCase()))"
                                 class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-2xl p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-blue-600 dark:text-blue-400" x-text="'Peserta #' + (pIdx + 1)"></span>
                                    <button type="button" @click="deleteParticipant(pIdx)" class="text-xs text-rose-500 hover:text-rose-700 dark:hover:text-rose-400 p-1 rounded" title="Hapus Peserta">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs">
                                    <div class="sm:col-span-2">
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Nama Lengkap</label>
                                        <input type="text" x-model="part.name" placeholder="Nama Peserta" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Role / Peran</label>
                                        <input type="text" x-model="part.role" placeholder="Siswa / Guru" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Gender</label>
                                        <select x-model="part.gender" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                            <option value="L">Laki-laki (L)</option>
                                            <option value="P">Perempuan (P)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs">
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Armada Bus</label>
                                        <input type="text" x-model="part.busNumber" placeholder="Bus 1" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Nomor Kamar</label>
                                        <input type="text" x-model="part.roomNumber" placeholder="301" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Nama Kelompok</label>
                                        <input type="text" x-model="part.groupName" placeholder="Kelompok 1" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-xs">
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">🚆 Kursi KA Pergi</label>
                                        <input type="text" x-model="part.trainSeatDepart" placeholder="EKS-3/7A" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">🎫 Kode Booking Pergi</label>
                                        <input type="text" x-model="part.bookingCodeDepart" placeholder="T4X91UK" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">🚆 Kursi KA Pulang</label>
                                        <input type="text" x-model="part.trainSeatReturn" placeholder="EKS-3/6D" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">🎫 Kode Booking Pulang</label>
                                        <input type="text" x-model="part.bookingCodeReturn" placeholder="T999T6T" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Kontak Darurat / Ortu</label>
                                        <input type="text" x-model="part.emergencyContact" placeholder="+62 811... (Orang Tua)" class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Catatan Khusus (Alergi/Medis)</label>
                                        <input type="text" x-model="part.notes" placeholder="Alergi seafood / ada asma..." class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- PART B: Pembagian Kelompok -->
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 space-y-4 shadow-sm">
                    <div class="border-b border-slate-100 dark:border-slate-800 pb-3">
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">🤝 Pembagian Kelompok Riset / Tim Siswa</h4>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Atur pembagian kelompok, topik project riset, ketua, dan anggota regu.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="(grp, gIdx) in (eventData.groups || [])" :key="grp.id || gIdx">
                            <div class="bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 space-y-3.5">
                                <div class="flex items-center justify-between pb-2 border-b border-slate-200 dark:border-slate-800">
                                    <input type="text" x-model="grp.name" placeholder="Nama Kelompok..." class="font-bold text-sm bg-transparent border-b border-dashed border-slate-400 dark:border-slate-600 focus:outline-none focus:border-blue-500 text-slate-900 dark:text-white">
                                    <button type="button" @click="deleteGroup(gIdx)" class="text-xs text-rose-500 hover:text-rose-700 dark:hover:text-rose-400 p-1 rounded" title="Hapus Kelompok">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Ketua Kelompok</label>
                                        <input type="text" x-model="grp.leader" placeholder="Nama Ketua..." class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                    <div>
                                        <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Guru Pendamping / Mentor</label>
                                        <input type="text" x-model="grp.mentor" placeholder="Nama Guru..." class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                    </div>
                                </div>

                                <div class="text-xs">
                                    <label class="text-[10px] text-slate-500 dark:text-slate-400 block mb-1">Topik Projek / Fokus Riset</label>
                                    <input type="text" x-model="grp.projectTopic" placeholder="Ekologi sungai & museum..." class="w-full px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                </div>

                                <!-- Member list -->
                                <div class="pt-2 border-t border-slate-200 dark:border-slate-800">
                                    <label class="text-[11px] font-bold text-slate-700 dark:text-slate-300 block mb-2 flex items-center justify-between">
                                        <span>Anggota Kelompok:</span>
                                        <span class="text-[10px] text-slate-400" x-text="(grp.members?.length || 0) + ' Siswa'"></span>
                                    </label>

                                    <div class="flex flex-wrap gap-1.5 mb-2.5">
                                        <template x-for="(member, mIdx) in (grp.members || [])" :key="mIdx">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-200 text-xs border border-slate-200 dark:border-slate-700">
                                                <span x-text="member"></span>
                                                <button type="button" @click="removeGroupMember(gIdx, mIdx)" class="text-slate-400 hover:text-rose-500 font-bold ml-1 text-sm leading-none">&times;</button>
                                            </span>
                                        </template>
                                        <template x-if="!grp.members || grp.members.length === 0">
                                            <span class="text-[11px] text-slate-400 italic">Belum ada anggota</span>
                                        </template>
                                    </div>

                                    <div class="flex items-center gap-1.5" x-data="{ newMem: '' }">
                                        <input type="text" x-model="newMem" @keydown.enter.prevent="if(newMem.trim()){ addGroupMember(gIdx, newMem); newMem = ''; }" placeholder="Ketik nama anggota..." class="flex-1 px-2.5 py-1.5 rounded-xl bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                                        <button type="button" @click="if(newMem.trim()){ addGroupMember(gIdx, newMem); newMem = ''; }" class="px-3 py-1.5 bg-slate-800 dark:bg-slate-700 hover:bg-slate-700 dark:hover:bg-slate-600 text-white rounded-xl text-xs font-semibold shrink-0">
                                            + Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </section>

            <!-- TAB: IMPORT RUNDOWN TEKS / PDF -->
            <section x-show="activeTab === 'import'" class="space-y-6 max-w-2xl">
                <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 space-y-4 shadow-sm">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Impor Rundown Otomatis dari Teks / PDF</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                        Salin (copy) jadwal rundown dari file PDF atau pesan WhatsApp Anda, lalu tempel di bawah. Sistem akan otomatis mendeteksi jam, durasi, dan nama aktivitas untuk dimasukkan ke hari yang dipilih.
                    </p>

                    <div>
                        <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Pilih Hari Tujuan:</label>
                        <select x-model="selectedDayIndex" class="w-full px-3 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white mb-3">
                            <template x-for="(day, dIdx) in eventData.itinerary" :key="dIdx">
                                <option :value="dIdx" x-text="'Hari ' + (dIdx + 1) + ': ' + (day.title || '')"></option>
                            </template>
                        </select>

                        <label class="text-xs text-slate-500 dark:text-slate-400 block mb-1">Tempel Teks Rundown:</label>
                        <textarea x-model="rundownImportText" rows="8" placeholder="Contoh:&#10;07:00 - 10:07 3:07 Berangkat dari Gubeng&#10;10:07 - 10:30 Perjalanan ke Resto Soga&#10;10:30 - 12:00 Makan Siang dan Ishoma"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono"></textarea>
                    </div>

                    <button @click="importRundownText" class="w-full py-3 bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs rounded-xl transition shadow-lg shadow-purple-600/25">
                        ⚡ Ekstrak & Masukkan ke Itinerary
                    </button>
                </div>
            </section>

        </main>

        <!-- MODAL: TAMBAH EVENT BARU -->
        <div x-show="newEventModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm overflow-y-auto">
            <div @click.away="newEventModalOpen = false" class="w-full max-w-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl relative my-8">
                <button @click="newEventModalOpen = false" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 dark:hover:text-white p-2 rounded-xl bg-slate-100 dark:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <div class="mb-5">
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Buat Event Tour Baru</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Tambahkan agenda tour untuk sekolah, perusahaan, atau rombongan baru.</p>
                </div>

                <form @submit.prevent="createEvent" class="space-y-4">
                    <div>
                        <label class="text-xs font-semibold text-slate-700 dark:text-slate-300 block mb-1">Nama Event Tour *</label>
                        <input type="text" x-model="newEvent.name" placeholder="misal: Study Tour SMA 1 Bandung ke Yogyakarta" required
                               @input="if(!newEvent.slug || newEvent.slug.startsWith('event-')) { newEvent.slug = newEvent.name.toLowerCase().replace(/[^a-z0-9]/g, '') }"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-semibold text-slate-700 dark:text-slate-300 block mb-1">URL Slug</label>
                            <input type="text" x-model="newEvent.slug" placeholder="misal: sman1bandungjogja" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                            <span class="text-[10px] text-slate-400 block mt-0.5">sevenco.pro/event/[slug]</span>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-700 dark:text-slate-300 block mb-1">Password Akses</label>
                            <input type="text" x-model="newEvent.password" placeholder="misal: tour2026" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-semibold text-slate-700 dark:text-slate-300 block mb-1">Tanggal Mulai</label>
                            <input type="date" x-model="newEvent.startDate" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-slate-700 dark:text-slate-300 block mb-1">Tanggal Selesai</label>
                            <input type="date" x-model="newEvent.endDate" class="w-full px-3.5 py-2 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-slate-700 dark:text-slate-300 block mb-1">Destinasi / Lokasi</label>
                        <input type="text" x-model="newEvent.location" placeholder="misal: Yogyakarta & Magelang, Jawa Tengah"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-300 dark:border-slate-800 text-xs text-slate-900 dark:text-white">
                    </div>

                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                        <label class="flex items-center gap-2 cursor-pointer text-xs text-slate-700 dark:text-slate-300 font-medium">
                            <input type="checkbox" x-model="newEvent.useTemplate" class="rounded text-blue-600 focus:ring-blue-500">
                            Isi contoh struktur jadwal (rundown starter & 1 unit bus)
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs rounded-xl transition shadow-lg shadow-blue-600/25">
                        Simpan & Kelola Event Ini
                    </button>
                </form>
            </div>
        </div>

    </div>

</body>
</html>
