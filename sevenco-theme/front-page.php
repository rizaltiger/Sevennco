<?php
get_header();
?>
<main>
<!-- Hero Section -->
<section id="hero-section" class="relative min-h-screen flex flex-col justify-center overflow-hidden bg-[#1c2331]">
  <!-- Decorative background lines/glow -->
  <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-[#D4AF37]/10 rounded-full blur-[120px]"></div>
  </div>

  <div class="max-w-7xl mx-auto w-full px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center pt-24 lg:pt-0">
    <!-- Left Text Content -->
    <div class="lg:col-span-5 relative z-20">
      <h1 class="font-serif text-6xl md:text-[5.5rem] text-primary mb-4 leading-tight tracking-tight">
        <span class="block">Crafting</span>
        <span id="dynamic-text" class="font-cursive text-[#D4AF37] block -mt-4 text-7xl md:text-[8rem] leading-[0.7] transition-opacity duration-500 font-normal tracking-normal drop-shadow-sm">Bespoke</span>
        <span class="block -mt-2">Experiences</span>
      </h1>
      <p class="text-on-surface-variant text-lg md:text-xl max-w-md leading-relaxed mb-10 font-body">
        Seven&Co curates high-end corporate events and bespoke journeys for visionary brands and discerning travelers worldwide.
      </p>
      
      <a href="https://drive.google.com/drive/u/1/folders/1ghDWQJvS0qSB9AWqQO1Qb84Zy2WVroeX" target="_blank" class="inline-flex items-center gap-3 px-8 py-4 rounded-full border border-[#D4AF37] text-[#D4AF37] font-semibold hover:bg-[#D4AF37] hover:text-white transition-all duration-300 group shadow-[0_0_20px_rgba(212,175,55,0.1)] hover:shadow-[0_0_30px_rgba(212,175,55,0.3)]">
        View Portfolio <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
      </a>
    </div>

    <!-- Right Image Layout (Clean & Elegant) -->
    <div class="lg:col-span-7 relative h-[600px] hidden lg:flex items-center justify-center">
        <!-- Main Image -->
        <div class="relative w-[450px] h-[550px] rounded-[3rem] overflow-hidden shadow-[0_30px_60px_rgba(212,175,55,0.2)] border border-[#D4AF37]/30 hero-float" style="animation-delay: 0s; z-index: 2;">
            <div class="absolute inset-0 bg-gradient-to-tr from-[#D4AF37]/10 to-transparent z-10 mix-blend-overlay"></div>
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/logo/foto/hero.webp" class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
        </div>
    </div>
  </div>
</section>
<!-- Our Expertise Section -->
<section class="py-32 bg-surface-container-low overflow-hidden" id="services">
<div class="max-w-7xl mx-auto px-8">
<div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-8">
<div class="max-w-2xl">
<span class="text-primary font-bold tracking-widest text-sm uppercase block mb-4" style="">Our Expertise</span>
<h2 class="text-5xl font-extrabold tracking-tight text-neutral-900" style="">Seamless Communication. Unforgettable moments.</h2>
</div>
<div class="text-on-surface-variant text-lg" style="">
                    01 — 06 Specialized Services
                </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<!-- Event Organizer (Concert) -->
<div class="expertise-card glow-hover relative bg-surface-container-lowest p-10 rounded-custom transition-all duration-500 hover:-translate-y-2 group">
<div class="w-16 h-16 rounded-3xl bg-primary/5 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors">
<span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl" style="">music_note</span>
</div>
<h3 class="text-2xl font-bold mb-4" style="">Event Organizer (Concert)</h3>
<p class="text-on-surface-variant leading-relaxed mb-8" style="">World-class production for massive musical events and festival.</p>
<span class="text-primary font-black opacity-20 text-5xl absolute top-8 right-10" style="">01</span>
</div>
<!-- MICE -->
<div class="expertise-card glow-hover relative bg-surface-container-lowest p-10 rounded-custom transition-all duration-500 hover:-translate-y-2 group">
<div class="w-16 h-16 rounded-3xl bg-primary/5 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors">
<span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl" style="">groups</span>
</div>
<h3 class="text-2xl font-bold mb-4" style="">MICE</h3>
<p class="text-on-surface-variant leading-relaxed mb-8" style="">Strategic Meetings, Incentives, Conferences, and Exhibitions with precision.</p>
<span class="text-primary font-black opacity-20 text-5xl absolute top-8 right-10" style="">02</span>
</div>
<!-- Corporate Gathering -->
<div class="expertise-card glow-hover relative bg-surface-container-lowest p-10 rounded-custom transition-all duration-500 hover:-translate-y-2 group">
<div class="w-16 h-16 rounded-3xl bg-primary/5 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors">
<span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl" style="">business_center</span>
</div>
<h3 class="text-2xl font-bold mb-4" style="">Corporate Gathering</h3>
<p class="text-on-surface-variant leading-relaxed mb-8" style="">Fostering connections through curated brand experiences and internal retreats.</p>
<span class="text-primary font-black opacity-20 text-5xl absolute top-8 right-10" style="">03</span>
</div>
<!-- Tour Organizer -->
<div class="expertise-card glow-hover relative bg-surface-container-lowest p-10 rounded-custom transition-all duration-500 hover:-translate-y-2 group">
<div class="w-16 h-16 rounded-3xl bg-primary/5 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors">
<span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl" style="">explore</span>
</div>
<h3 class="text-2xl font-bold mb-4" style="">Tour Organizer</h3>
<p class="text-on-surface-variant leading-relaxed mb-8" style="">Bespoke itineraries for any travelers and large incentive groups.</p>
<span class="text-primary font-black opacity-20 text-5xl absolute top-8 right-10" style="">04</span>
</div>
<!-- Event Production -->
<div class="expertise-card glow-hover relative bg-surface-container-lowest p-10 rounded-custom transition-all duration-500 hover:-translate-y-2 group">
<div class="w-16 h-16 rounded-3xl bg-primary/5 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors">
<span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl" style="">precision_manufacturing</span>
</div>
<h3 class="text-2xl font-bold mb-4" style="">Event Production</h3>
<p class="text-on-surface-variant leading-relaxed mb-8" style="">Technical excellence in sound, lighting, stage design, and visuals.</p>
<span class="text-primary font-black opacity-20 text-5xl absolute top-8 right-10" style="">05</span>
</div>
<!-- Artist Handling -->
<div class="expertise-card glow-hover relative bg-surface-container-lowest p-10 rounded-custom transition-all duration-500 hover:-translate-y-2 group">
<div class="w-16 h-16 rounded-3xl bg-primary/5 flex items-center justify-center mb-8 group-hover:bg-primary transition-colors">
<span class="material-symbols-outlined text-primary group-hover:text-on-primary text-3xl" style="">star</span>
</div>
<h3 class="text-2xl font-bold mb-4" style="">Artist Handling</h3>
<p class="text-on-surface-variant leading-relaxed mb-8" style="">Seamless talent management and hospitality for performers and VIPs.</p>
<span class="text-primary font-black opacity-20 text-5xl absolute top-8 right-10" style="">06</span>
</div>
</div>
</div>
</section>
<!-- Client Showcase -->
<section class="py-24 bg-surface border-y border-outline-variant/10 overflow-hidden">
<div class="max-w-7xl mx-auto px-8 mb-12">
<p class="text-center text-xs font-bold tracking-[0.3em] uppercase text-on-surface-variant/60" style="">Trusted By :</p>
</div>
<div class="marquee-container opacity-40 hover:opacity-100 transition-opacity duration-700">
    <div class="flex items-center gap-16 px-8">
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Pemkab Wonogiri</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Pemkab Sukoharjo</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">KPU Wonogiri</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">OJK Surakarta</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">ISI Yogyakarta</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Dulux</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Bank BRI</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Kominfo Wonogiri</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">PT BPR BKK Wonogiri</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Pajero Indonesia Brotherhood</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Sekolah Cikal</span>
    </div>
    <div class="flex items-center gap-16 px-8">
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Pemkab Wonogiri</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Pemkab Sukoharjo</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">KPU Wonogiri</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">OJK Surakarta</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">ISI Yogyakarta</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Dulux</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Bank BRI</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Kominfo Wonogiri</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">PT BPR BKK Wonogiri</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Pajero Indonesia Brotherhood</span>
        <span class="text-4xl font-extrabold text-neutral-400 whitespace-nowrap">Sekolah Cikal</span>
    </div>
</div>
</section>
<!-- Featured Portfolio -->
<section class="py-32 bg-surface" id="works">
<div class="max-w-7xl mx-auto px-8">
<div class="mb-24 flex flex-col md:flex-row md:items-center justify-between gap-8">
<div class="flex flex-col">
<span class="text-primary font-bold tracking-widest text-sm uppercase block mb-4">Our Portfolio</span>
<h2 class="text-5xl md:text-7xl font-extrabold tracking-tight text-neutral-900">Recent Projects</h2>
</div>
<div class="h-px flex-grow max-w-md hidden md:block bg-outline-variant/30"></div>
<button class="text-primary font-bold hover:underline flex items-center gap-2" style="">Explore All Projects <span class="material-symbols-outlined" style="">arrow_outward</span></button>
</div>
<div id="wp-portfolio-container" class="grid grid-cols-1 md:grid-cols-3 gap-10">
<?php
$portfolio_args = array(
    'post_type' => 'post',
    'category_name' => 'portfolio', // assuming category slug is portfolio
    'posts_per_page' => 3
);
$portfolio_query = new WP_Query($portfolio_args);

if ( $portfolio_query->have_posts() ) :
    while ( $portfolio_query->have_posts() ) : $portfolio_query->the_post();
        $title = get_the_title();
        $link = get_permalink();
        $excerpt = wp_trim_words(get_the_excerpt(), 10, '');
        $img_url = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'large') : 'https://placehold.co/400x500/151618/ffffff?text=Portfolio';
?>
        <div class="group">
            <a href="<?php echo esc_url($link); ?>" class="block">
                <div class="aspect-[4/5] overflow-hidden rounded-[2.5rem] mb-8 relative">
                    <img loading="lazy" alt="<?php echo esc_attr($title); ?>" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110" src="<?php echo esc_url($img_url); ?>">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-10">
                        <span class="text-white text-sm font-bold uppercase tracking-widest">View Project</span>
                    </div>
                </div>
                <h3 class="text-2xl font-bold group-hover:text-primary transition-colors"><?php echo $title; ?></h3>
                <p class="text-on-surface-variant/70 mt-2"><?php echo $excerpt; ?></p>
            </a>
        </div>
<?php
    endwhile;
    wp_reset_postdata();
else:
?>
    <p class="col-span-full text-center py-12 text-on-surface-variant">No projects found in 'Portfolio' category.</p>
<?php endif; ?>
</div>
</div>
</section>
<!-- Gallery Grid -->
<section class="py-32 bg-surface-container-low" id="gallery">
<div class="max-w-7xl mx-auto px-8">
<div class="text-center mb-24">
<h2 class="text-5xl font-extrabold tracking-tight mb-6" style="">Atmosphere &amp; Details</h2>
<p class="text-on-surface-variant text-lg max-w-2xl mx-auto" style="">Capturing the essence of our curated environments and journeys.</p>
</div>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
<div class="aspect-square rounded-xl overflow-hidden shadow-md group relative cursor-pointer hover:-translate-y-2 hover:shadow-2xl transition-all duration-300" onclick="openLightbox('<?php echo get_template_directory_uri(); ?>/logo/foto/DSC00193.jpg')">
<img loading="lazy" alt="Detail" class="w-full h-full object-cover" src="<?php echo get_template_directory_uri(); ?>/logo/foto/DSC00193.webp" style="">
<div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
<span class="material-symbols-outlined text-white text-5xl">zoom_in</span>
</div>
</div>
<div class="aspect-square rounded-xl overflow-hidden shadow-md group relative cursor-pointer hover:-translate-y-2 hover:shadow-2xl transition-all duration-300" onclick="openLightbox('<?php echo get_template_directory_uri(); ?>/logo/foto/IMG_9995.jpg')">
<img loading="lazy" alt="Detail" class="w-full h-full object-cover" src="<?php echo get_template_directory_uri(); ?>/logo/foto/IMG_9995.webp" style="">
<div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
<span class="material-symbols-outlined text-white text-5xl">zoom_in</span>
</div>
</div>
<div class="aspect-square rounded-xl overflow-hidden shadow-md group relative cursor-pointer hover:-translate-y-2 hover:shadow-2xl transition-all duration-300" onclick="openLightbox('<?php echo get_template_directory_uri(); ?>/logo/foto/FIN09992.jpg')">
<img loading="lazy" alt="Detail" class="w-full h-full object-cover" src="<?php echo get_template_directory_uri(); ?>/logo/foto/FIN09992.webp" style="">
<div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
<span class="material-symbols-outlined text-white text-5xl">zoom_in</span>
</div>
</div>
<div class="aspect-square rounded-xl overflow-hidden shadow-md group relative cursor-pointer hover:-translate-y-2 hover:shadow-2xl transition-all duration-300" onclick="openLightbox('<?php echo get_template_directory_uri(); ?>/logo/foto/ADK02129.jpg')">
<img loading="lazy" alt="Detail" class="w-full h-full object-cover" src="<?php echo get_template_directory_uri(); ?>/logo/foto/ADK02129.webp" style="">
<div class="absolute inset-0 bg-primary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
<span class="material-symbols-outlined text-white text-5xl">zoom_in</span>
</div>
</div>
</div>
</div>
</section>
<!-- Artistic FAQ Section -->
<section class="py-32 bg-white" id="faq">
<div class="max-w-4xl mx-auto px-8">
<div class="mb-16 text-center"><span class="text-primary font-bold tracking-widest text-sm uppercase block mb-4" style="">Pertanyaan Umum</span><h2 class="text-5xl font-extrabold tracking-tight text-neutral-900" style="">Detail Keahlian Kami</h2></div>
<div class="space-y-4"><!-- FAQ Item 1 -->
<div class="faq-item group border-b border-neutral-100 last:border-0" onclick="this.classList.toggle('active')">
<button class="w-full py-8 flex items-center justify-between text-left transition-all duration-300 hover:text-primary" style="">
<span class="text-xl md:text-2xl font-bold" style="">Bagaimana cara melakukan konsultasi layanan?</span>
<span class="material-symbols-outlined icon-plus text-primary text-3xl" style="">add</span>
</button>
<div class="faq-content">
<p class="pb-8 text-on-surface-variant text-lg leading-relaxed" style="">
                            Anda dapat menghubungi tim kami secara langsung melalui tautan WhatsApp yang tertera pada profil atau situs kami. Kami menyediakan layanan konsultasi gratis untuk mendiskusikan konsep, kebutuhan logistik, serta estimasi anggaran agar rencana Anda dapat terealisasi dengan sempurna.
                        </p>
</div>
</div>
<!-- FAQ Item 2 -->
<div class="faq-item group border-b border-neutral-100 last:border-0" onclick="this.classList.toggle('active')">
<button class="w-full py-8 flex items-center justify-between text-left transition-all duration-300 hover:text-primary" style="">
<span class="text-xl md:text-2xl font-bold" style="">Jenis acara apa saja yang dapat dikelola oleh Seven&amp;Co?</span>
<span class="material-symbols-outlined icon-plus text-primary text-3xl" style="">add</span>
</button>
<div class="faq-content">
<p class="pb-8 text-on-surface-variant text-lg leading-relaxed" style="">
                            Kami memiliki spesialisasi dalam mengelola berbagai skala acara, mulai dari <strong class="text-on-surface">Corporate Events</strong> (konser, product launching, dan gathering), <strong class="text-on-surface">School Events</strong> (pensi dan perpisahan), hingga <strong class="text-on-surface">Government Projects</strong> (acara resmi pemerintahan). Kami memastikan setiap detail teknis dan koordinasi di lapangan berjalan sesuai standar profesional.
                        </p>
</div>
</div>
<!-- FAQ Item 3 -->
<div class="faq-item group border-b border-neutral-100 last:border-0" onclick="this.classList.toggle('active')">
<button class="w-full py-8 flex items-center justify-between text-left transition-all duration-300 hover:text-primary" style="">
<span class="text-xl md:text-2xl font-bold" style="">Apakah Seven&amp;Co melayani perjalanan wisata internasional?</span>
<span class="material-symbols-outlined icon-plus text-primary text-3xl" style="">add</span>
</button>
<div class="faq-content">
<p class="pb-8 text-on-surface-variant text-lg leading-relaxed" style="">
                            Tentu saja. Selain menangani perjalanan domestik, kami menyediakan layanan <strong class="text-on-surface">International Tour Management</strong>. Kami mengelola seluruh aspek perjalanan, mulai dari penyusunan itinerary, akomodasi, hingga transportasi, guna memastikan pengalaman perjalanan luar negeri Anda berjalan nyaman dan berkesan.
                        </p>
</div>
</div>
<!-- FAQ Item 4 -->
<div class="faq-item group border-b border-neutral-100 last:border-0" onclick="this.classList.toggle('active')">
<button class="w-full py-8 flex items-center justify-between text-left transition-all duration-300 hover:text-primary" style="">
<span class="text-xl md:text-2xl font-bold" style="">Berapa lama waktu yang dibutuhkan untuk persiapan produksi sebuah acara?</span>
<span class="material-symbols-outlined icon-plus text-primary text-3xl" style="">add</span>
</button>
<div class="faq-content">
<p class="pb-8 text-on-surface-variant text-lg leading-relaxed" style="">
                            Idealnya, diskusi dan perencanaan dimulai 1 bulan sebelum hari pelaksanaan guna memastikan ketersediaan vendor dan kematangan konsep. Namun, kami memiliki sistem kerja yang adaptif dan efisien, sehingga tetap mampu mengakomodasi kebutuhan produksi dalam waktu yang lebih singkat dengan manajemen waktu yang seefektif mungkin.
                        </p>
</div>
</div>
<!-- FAQ Item 5 -->
<div class="faq-item group border-b border-neutral-100 last:border-0" onclick="this.classList.toggle('active')">
<button class="w-full py-8 flex items-center justify-between text-left transition-all duration-300 hover:text-primary" style="">
<span class="text-xl md:text-2xl font-bold" style="">Bagaimana sistem manajemen artis yang disediakan?</span>
<span class="material-symbols-outlined icon-plus text-primary text-3xl" style="">add</span>
</button>
<div class="faq-content">
<p class="pb-8 text-on-surface-variant text-lg leading-relaxed" style="">
                            Kami menyediakan layanan <strong class="text-on-surface">Artist Management &amp; Hospitality</strong> yang komprehensif. Tim kami akan menangani seluruh kebutuhan talenta mulai dari penyediaan Liaison Officer (LO), pemenuhan poin-poin riders, penyediaan refreshment, hingga pengaturan akomodasi dan transportasi artis selama kegiatan berlangsung.
                        </p>
</div>
</div></div>
</div>
</section>
<!-- CTA Section -->
<section class="py-32 px-8">
<div class="max-w-7xl mx-auto rounded-[3rem] bg-neutral-900 p-16 md:p-32 text-center relative overflow-hidden group">
<div class="absolute inset-0 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-primary/30 via-transparent to-transparent opacity-50 group-hover:scale-125 transition-transform duration-1000"></div>
<div class="relative z-10">
<h2 class="text-4xl md:text-7xl font-extrabold text-white tracking-tighter mb-12" style="">
                    Start Your Journey
                </h2>
<p class="text-neutral-400 text-lg md:text-xl max-w-2xl mx-auto mb-16 leading-relaxed" style="">
                    Ready to elevate your next event or plan a curated tour? Our team is available for consultations regarding your upcoming projects.
                </p>
<a class="inline-block bg-primary text-on-primary px-12 py-6 rounded-full font-black text-xl hover:bg-primary/90 transition-colors shadow-xl shadow-primary/20" href="mailto:marketing@sevenco.pro" style="">
                    Contact Our Planners
                </a>
</div>
</div>
</section>
</main>
<!-- Footer - Identical to SCREEN_14 -->
<?php get_footer(); ?>
<!-- Hero Effects Script -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Dynamic Text
    const words = ["Exceptional", "Unforgettable", "Bespoke", "Memorable"];
    const textElement = document.getElementById('dynamic-text');
    let wordIndex = 0;
    
    if(textElement) {
        setInterval(() => {
            textElement.style.opacity = 0;
            setTimeout(() => {
                wordIndex = (wordIndex + 1) % words.length;
                textElement.innerText = words[wordIndex];
                textElement.style.opacity = 1;
            }, 500); // Wait for fade out
        }, 3000); // Rotate every 3 seconds
    }

    // 2. Mouse Parallax
    const heroSection = document.getElementById('hero-section');
    const parallaxLayer = document.getElementById('hero-parallax');
    
    if(heroSection && parallaxLayer) {
        heroSection.addEventListener('mousemove', (e) => {
            // Calculate movement based on mouse position
            const x = (window.innerWidth - e.pageX * 2) / 90;
            const y = (window.innerHeight - e.pageY * 2) / 90;
            // Apply transform while preserving the -50% translateY from Tailwind
            parallaxLayer.style.transform = `translate(${x}px, calc(-50% + ${y}px))`;
        });
        
        heroSection.addEventListener('mouseleave', () => {
            // Reset to default on mouse leave
            parallaxLayer.style.transform = `translate(0px, -50%)`;
        });
    }
});
</script>
