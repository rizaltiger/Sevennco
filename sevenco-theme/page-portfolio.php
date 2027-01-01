<?php
/* Template Name: Portfolio */
get_header();
?>
<main>
<!-- Hero Section -->
<section class="relative min-h-[716px] flex items-center justify-center overflow-hidden bg-surface-container-low">
<div class="absolute inset-0 z-0">
<div class="w-full h-full bg-gradient-to-tr from-surface-container-low via-white to-surface-container-high opacity-60"></div>
<!-- Decorative element -->
<div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-brand-blue/5 rounded-full blur-[120px]"></div>
</div>
<div class="relative z-10 max-w-5xl mx-auto px-6 text-center">
<span class="inline-block text-brand-blue font-bold tracking-[0.2em] text-xs uppercase mb-6" style="">Established MMXII</span>
<h1 class="text-6xl md:text-8xl font-extrabold tracking-tighter text-primary mb-8 leading-[0.9]" style="">
                    Curated <br> <span class="text-brand-blue italic" style="">Legacies</span>
</h1>
<p class="text-on-surface-variant max-w-xl mx-auto text-lg md:text-xl font-light leading-relaxed mb-10" style="">
                    Crafting unparalleled experiences through meticulous planning and artistic execution. From global summits to intimate odysseys.
                </p>
<div class="flex flex-col md:flex-row items-center justify-center gap-4">
<a class="bg-primary text-white px-8 py-4 rounded-lg font-semibold hover:bg-brand-blue transition-colors duration-300" href="#gallery" style="">Explore Collection</a>
<a class="text-primary font-bold px-8 py-4 flex items-center gap-2 group" href="#" style="">
                        Our Story 
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform" style="">arrow_forward</span>
</a>
</div>
</div>
</section>
<!-- Portfolio Gallery Section -->
<section class="py-24 px-6 max-w-7xl mx-auto" id="gallery">
<div class="flex flex-col items-center text-center mb-16">
<h2 class="text-4xl font-bold tracking-tight text-primary mb-4">Selected Works</h2>
<p class="text-on-surface-variant max-w-2xl">A massive showcase of our proudest moments spanning across the years.</p>
</div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap justify-center gap-4 mb-12">
        <button class="filter-btn active px-6 py-2 rounded-full text-sm font-semibold transition-all border-2 border-brand-blue bg-brand-blue text-white" data-filter="all">All</button>
        <button class="filter-btn px-6 py-2 rounded-full text-sm font-semibold transition-all border-2 border-brand-blue/30 text-primary hover:border-brand-blue/60 hover:bg-brand-blue/5" data-filter="2026">2026</button>
        <button class="filter-btn px-6 py-2 rounded-full text-sm font-semibold transition-all border-2 border-brand-blue/30 text-primary hover:border-brand-blue/60 hover:bg-brand-blue/5" data-filter="2025">2025</button>
        <button class="filter-btn px-6 py-2 rounded-full text-sm font-semibold transition-all border-2 border-brand-blue/30 text-primary hover:border-brand-blue/60 hover:bg-brand-blue/5" data-filter="2024">2024</button>
    </div>
    
<div id="portfolio-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2026">
            <img loading="lazy" alt="Awarding PT BKK Wonogiri" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2026/01.01.Awarding%20PT%20BKK%20Wonogiri/ADK02129.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2026</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Awarding PT BKK Wonogiri</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2026">
            <img loading="lazy" alt="Sekolah Cikal Surabaya - Yeara 4 - Overnight Field Trip Yogyakarta" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2026/01.02.Sekolah%20Cikal%20Surabaya%20-%20Yeara%204%20-%20Overnight%20Field%20Trip%20Yogyakarta/ADK03720.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2026</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Sekolah Cikal Surabaya - Yeara 4 - Overnight Field Trip Yogyakarta</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2026">
            <img loading="lazy" alt="PT GEABH" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2026/04.01.PT%20GEABH/IMG_0235.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2026</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">PT GEABH</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2026">
            <img loading="lazy" alt="HUT Wonogiri 285" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2026/05.01.HUT%20Wonogiri%20285/FRD06746.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2026</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">HUT Wonogiri 285</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="PIBRO" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/01.01.PIBRO/PIBRO02.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">PIBRO</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Customer Gathering PT BKK Wonogiri" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/01.02.Customer%20Gathering%20PT%20BKK%20Wonogiri/IMG_7242.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Customer Gathering PT BKK Wonogiri</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="HUT SMK Pancasila 2 Jatisrono" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/FIN02677.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">HUT SMK Pancasila 2 Jatisrono</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Purna Tugas Bupati dan Wakil Bupati Wonogiri" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/01.04.Purna%20Tugas%20Bupati%20dan%20Wakil%20Bupati%20Wonogiri/SNY05166.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Purna Tugas Bupati dan Wakil Bupati Wonogiri</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="IKAPTK" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/02.01.IKAPTK/Fun%20Paintball.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">IKAPTK</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Stay on the Line" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/02.02.Stay%20on%20the%20Line/DSC06849.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Stay on the Line</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Bimtek Protokoler" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/05.01.Bimtek%20Protokoler/IMG_9543.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Bimtek Protokoler</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Sekolah Cikal Subaya - Year 4 - Overnight Field Trip Yogyakarta" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/05.02.Sekolah%20Cikal%20Subaya%20-%20Year%204%20-%20Overnight%20Field%20Trip%20Yogyakarta%20/250515-D2-00099.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Sekolah Cikal Subaya - Year 4 - Overnight Field Trip Yogyakarta</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Fesmikraf" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/05.03.Fesmikraf/FIN04096.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Fesmikraf</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Soekarno Run" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/06.01.Soekarno%20Run/IMG_7276.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Soekarno Run</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="BKK Goes to Bali" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/09.01.BKK%20Goes%20to%20Bali/DSC01037.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">BKK Goes to Bali</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Government Auto Show" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/10.01.Government%20Auto%20Show/IMG_0335.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Government Auto Show</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Spektamades" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/10.02.Spektamades/DSC08588.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Spektamades</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="FIN Expo Solo Raya" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/10.03.FIN%20Expo%20Solo%20Raya/FRD06015.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">FIN Expo Solo Raya</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Kebersamaan dalam Keberlanjutan" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/11.01.Kebersamaan%20dalam%20Keberlanjutan/DSC01244.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Kebersamaan dalam Keberlanjutan</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="FESLIGAMU" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/11.02.FESLIGAMU/IMG_6438.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">FESLIGAMU</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Sekolah Cikal Surabaya - Year 6 - Overnight Field Trip Bali" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/11.03.Sekolah%20Cikal%20Surabaya%20-%20Year%206%20-%20Overnight%20Field%20Trip%20Bali/CKL-92.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Sekolah Cikal Surabaya - Year 6 - Overnight Field Trip Bali</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="IMAPRES" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/11.04.IMAPRES/Imapres.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">IMAPRES</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="HUT SMK Pancasila 1 Wonogiri ke 60" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/12.01.HUT%20SMK%20Pancasila%201%20Wonogiri%20ke%2060/FRD06362.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">HUT SMK Pancasila 1 Wonogiri ke 60</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2025">
            <img loading="lazy" alt="Tahun Baru 2026" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2025/12.02.Tahun%20Baru%202026/ADK01020.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2025</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Tahun Baru 2026</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="Gathering BKK - Malang Bromo" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/01.01.Gathering%20BKK%20-%20Malang%20Bromo/FIN06120.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Gathering BKK - Malang Bromo</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="SMK Pancasila 2 Jatisrono" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/FIN02677.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">SMK Pancasila 2 Jatisrono</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="02.01 Apel Bawaslu" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/02.01%20Apel%20Bawaslu/IMG_9888.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">02.01 Apel Bawaslu</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="Satyam Eva Jayate - DPC PDI Pringgon" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/02.02.Satyam%20Eva%20Jayate%20-%20DPC%20PDI%20Pringgon/IMG_0259.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Satyam Eva Jayate - DPC PDI Pringgon</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="HUT SMA N 1 Wonogiri" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/08.01.HUT%20SMA%20N%201%20Wonogiri/IMG_0461.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">HUT SMA N 1 Wonogiri</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="HUT SMK S Pancasila 1 Wonogiri" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/08.02.HUT%20SMK%20S%20Pancasila%201%20Wonogiri/RZL09284.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">HUT SMK S Pancasila 1 Wonogiri</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="Gempur Rokok Ilegal Tour" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/09.01.Gempur%20Rokok%20Ilegal%20Tour/FIN05405.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Gempur Rokok Ilegal Tour</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="Sekolah Cikal" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/09.02.Sekolah%20Cikal/IMG_1134.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Sekolah Cikal</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="Spektamades" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/10.01.Spektamades/Fun%20Walk114.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Spektamades</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="Sekolah Cikal Surabaya - Overnight Field Trip" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/12.01.Sekolah%20Cikal%20Surabaya%20-%20Overnight%20Field%20Trip/1E5A9285.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Sekolah Cikal Surabaya - Overnight Field Trip</h3>
            </div>
        </div>
        
        <div class="portfolio-item relative overflow-hidden group bg-surface-container-high rounded-xl aspect-square shadow-md" data-year="2024">
            <img loading="lazy" alt="Hakordia Sukoharjo" class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110" src="<?php echo get_template_directory_uri(); ?>/logo/foto/2024/12.02.Hakordia%20Sukoharjo/IMG_5344.webp">
            <div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100 flex flex-col justify-end p-6">
                <span class="text-brand-blue font-bold text-xs tracking-widest uppercase mb-1">2024</span>
                <h3 class="text-xl font-bold text-white drop-shadow-md">Hakordia Sukoharjo</h3>
            </div>
        </div>
        </div>

</section>

    <script>
    document.addEventListener("DOMContentLoaded", () => {
        const btns = document.querySelectorAll('.filter-btn');
        const items = document.querySelectorAll('.portfolio-item');
        
        btns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active button
                btns.forEach(b => {
                    b.classList.remove('bg-brand-blue', 'text-white', 'border-brand-blue');
                    b.classList.add('border-brand-blue/30', 'text-primary');
                });
                btn.classList.add('bg-brand-blue', 'text-white', 'border-brand-blue');
                btn.classList.remove('border-brand-blue/30', 'text-primary');
                
                const filter = btn.getAttribute('data-filter');
                
                items.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-year') === filter) {
                        item.style.display = 'block';
                        // trigger reflow
                        void item.offsetWidth;
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'scale(0.9)';
                        setTimeout(() => { item.style.display = 'none'; }, 300);
                    }
                });
            });
        });
    });
    </script>
    
<!-- CTA Section -->
<section class="py-24 px-6">
<div class="max-w-7xl mx-auto bg-primary-container rounded-2xl p-12 md:p-24 relative overflow-hidden text-center md:text-left">
<div class="absolute top-0 right-0 w-1/2 h-full opacity-10">
<svg class="w-full h-full fill-white" viewBox="0 0 100 100">
<path d="M0,100 C30,80 70,80 100,100 L100,0 L0,0 Z"></path>
</svg>
</div>
<div class="relative z-10 grid md:grid-cols-2 items-center gap-12">
<div>
<h2 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight" style="">Ready to craft your next legacy?</h2>
<p class="text-on-primary-container text-lg mb-8 max-w-md" style="">Our team of master curators is ready to bring your vision to life with precision and artistry.</p>
<div class="flex flex-col sm:flex-row gap-4">
<a href="contact.html" class="bg-[#0047FF] text-white px-8 py-4 rounded-lg font-bold hover:brightness-110 transition-all inline-block text-center" style="">Start Planning</a>
<a href="https://drive.google.com/drive/folders/1ghDWQJvS0qSB9AWqQO1Qb84Zy2WVroeX?usp=sharing" target="_blank" class="bg-white/10 text-white backdrop-blur-md px-8 py-4 rounded-lg font-bold hover:bg-white/20 transition-all inline-block text-center" style="">Download Portfolio</a>
</div>
</div>
<div class="hidden md:block">
<div class="flex justify-center">
<div class="w-64 h-64 border-2 border-brand-blue/30 rounded-full flex items-center justify-center p-4">
<div class="w-full h-full bg-brand-blue rounded-full flex items-center justify-center">
<span class="material-symbols-outlined text-white text-6xl" style="">calendar_today</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
</main>
<!-- Footer -->
<?php get_footer(); ?>