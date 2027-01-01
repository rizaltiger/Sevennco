<?php
/* Template Name: Connect */
get_header();
?>
<main class="pt-32 pb-24 min-h-screen flex flex-col items-center justify-start bg-surface-container-low">
    <!-- Profile Section -->
    <div class="flex flex-col items-center mb-12">
      <div class="w-24 h-24 rounded-full overflow-hidden mb-6 ring-4 ring-white shadow-lg bg-white flex items-center justify-center p-2">
        <img loading="lazy" alt="Seven&amp;Co" class="w-full h-full object-contain"
          src="<?php echo get_template_directory_uri(); ?>/logo/sevennco-logo-blue.png"
          style="">
      </div>
      <h1 class="font-headline text-3xl font-extrabold tracking-tight text-primary mb-2" style="">Seven&amp;Co</h1>
      <p class="text-on-surface-variant font-medium text-sm" style="">Wonogiri | Yogyakarta </p> Event Organizer • Tour
      Organizer
    </div>
    <!-- Links Container -->
    <div class="w-full max-w-md px-6 space-y-4">
      <!-- Link 1: WhatsApp -->
      <a class="connect-pill flex items-center p-4 bg-surface-container-lowest rounded-xl transition-all duration-300 group"
        href="https://wa.me/6281324345577" target="_blank" rel="noopener noreferrer" style="">
        <div
          class="w-12 h-12 flex items-center justify-center bg-secondary/10 rounded-lg text-secondary mr-4 transition-colors group-hover:bg-secondary group-hover:text-white">
          <span class="material-symbols-outlined" data-icon="chat" style="">chat</span>
        </div>
        <div class="flex-1">
          <span class="font-headline font-bold text-primary block" style="">WhatsApp</span>
          <span class="text-xs text-on-surface-variant" style="">Chat with our consultants</span>
        </div>
        <span class="material-symbols-outlined text-outline-variant group-hover:text-secondary transition-colors"
          style="">arrow_forward</span>
      </a>
      <!-- Link 2: Instagram -->
      <a class="connect-pill flex items-center p-4 bg-surface-container-lowest rounded-xl transition-all duration-300 group"
        href="https://instagram.com/seven.co.pro" target="_blank" rel="noopener noreferrer" style="">
        <div
          class="w-12 h-12 flex items-center justify-center bg-secondary/10 rounded-lg text-secondary mr-4 transition-colors group-hover:bg-secondary group-hover:text-white">
          <span class="material-symbols-outlined" data-icon="photo_camera" style="">photo_camera</span>
        </div>
        <div class="flex-1">
          <span class="font-headline font-bold text-primary block" style="">Instagram</span>
          <span class="text-xs text-on-surface-variant" style="">Behind the scenes &amp; visual stories</span>
        </div>
        <span class="material-symbols-outlined text-outline-variant group-hover:text-secondary transition-colors"
          style="">arrow_forward</span>
      </a>
      <!-- Link 3: TikTok -->
      <a class="connect-pill flex items-center p-4 bg-surface-container-lowest rounded-xl transition-all duration-300 group"
        href="https://www.tiktok.com/@seven.co.pro" target="_blank" rel="noopener noreferrer" style="">
        <div
          class="w-12 h-12 flex items-center justify-center bg-secondary/10 rounded-lg text-secondary mr-4 transition-colors group-hover:bg-secondary group-hover:text-white">
          <span class="material-symbols-outlined" data-icon="movie" style="">movie</span>
        </div>
        <div class="flex-1">
          <span class="font-headline font-bold text-primary block" style="">TikTok</span>
          <span class="text-xs text-on-surface-variant" style="">Quick design tips &amp; trends</span>
        </div>
        <span class="material-symbols-outlined text-outline-variant group-hover:text-secondary transition-colors"
          style="">arrow_forward</span>
      </a>
      <!-- Link 4: YouTube -->
      <a class="connect-pill flex items-center p-4 bg-surface-container-lowest rounded-xl transition-all duration-300 group"
        href="https://www.youtube.com/@seven.co.pro.eventorganizer" target="_blank" rel="noopener noreferrer" style="">
        <div
          class="w-12 h-12 flex items-center justify-center bg-secondary/10 rounded-lg text-secondary mr-4 transition-colors group-hover:bg-secondary group-hover:text-white">
          <span class="material-symbols-outlined" data-icon="play_circle" style="">play_circle</span>
        </div>
        <div class="flex-1">
          <span class="font-headline font-bold text-primary block" style="">YouTube</span>
          <span class="text-xs text-on-surface-variant" style="">Case studies &amp; deep dives</span>
        </div>
        <span class="material-symbols-outlined text-outline-variant group-hover:text-secondary transition-colors"
          style="">arrow_forward</span>
      </a>
      <!-- Link 5: Threads -->
      <a class="connect-pill flex items-center p-4 bg-surface-container-lowest rounded-xl transition-all duration-300 group"
        href="https://www.threads.com/@seven.co.pro" target="_blank" rel="noopener noreferrer" style="">
        <div
          class="w-12 h-12 flex items-center justify-center bg-secondary/10 rounded-lg text-secondary mr-4 transition-colors group-hover:bg-secondary group-hover:text-white">
          <span class="material-symbols-outlined" data-icon="alternate_email" style="">alternate_email</span>
        </div>
        <div class="flex-1">
          <span class="font-headline font-bold text-primary block" style="">Threads</span>
          <span class="text-xs text-on-surface-variant" style="">Join the conversation</span>
        </div>
        <span class="material-symbols-outlined text-outline-variant group-hover:text-secondary transition-colors"
          style="">arrow_forward</span>
      </a>
      <!-- Link 6: Facebook -->
      <a class="connect-pill flex items-center p-4 bg-surface-container-lowest rounded-xl transition-all duration-300 group"
        href="https://www.facebook.com/profile.php?id=61584859583324" target="_blank" rel="noopener noreferrer"
        style="">
        <div
          class="w-12 h-12 flex items-center justify-center bg-secondary/10 rounded-lg text-secondary mr-4 transition-colors group-hover:bg-secondary group-hover:text-white">
          <span class="material-symbols-outlined" data-icon="thumb_up" style="">thumb_up</span>
        </div>
        <div class="flex-1">
          <span class="font-headline font-bold text-primary block" style="">Facebook</span>
          <span class="text-xs text-on-surface-variant" style="">Connect with our community</span>
        </div>
        <span class="material-symbols-outlined text-outline-variant group-hover:text-secondary transition-colors"
          style="">arrow_forward</span>
      </a>
    </div>
    <!-- Featured Section -->
    <div class="mt-16 w-full max-w-4xl px-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-primary-container p-8 rounded-xl text-white relative overflow-hidden group">
          <div class="relative z-10">
            <h3 class="font-headline text-2xl font-bold mb-2" style="">Our Portfolio</h3>
            <p class="text-on-primary-container text-sm mb-6" style="">Explore our curated collection of award-winning
              digital experiences.</p>
            <a class="inline-flex items-center text-sm font-bold text-secondary group-hover:translate-x-1 transition-transform"
              href="https://drive.google.com/drive/u/1/folders/1ghDWQJvS0qSB9AWqQO1Qb84Zy2WVroeX" target="_blank" rel="noopener noreferrer" style="">
              View Work <span class="material-symbols-outlined ml-2 text-sm" style="">north_east</span>
            </a>
          </div>
          <div class="absolute -right-12 -bottom-12 w-48 h-48 bg-secondary/10 rounded-full blur-3xl"></div>
        </div>
        <div class="bg-white p-8 rounded-xl border border-outline-variant/30 group">
          <h3 class="font-headline text-2xl font-bold mb-2 text-primary" style="">Services</h3>
          <p class="text-on-surface-variant text-sm mb-6" style="">From identity design to high-end development, we
            build for the future.</p>
          <a class="inline-flex items-center text-sm font-bold text-secondary group-hover:translate-x-1 transition-transform"
            href="https://sevenco.pro/service.html" style="">
            How we help <span class="material-symbols-outlined ml-2 text-sm" style="">north_east</span>
          </a>
        </div>
      </div>
    </div>
  </main>
  <!-- Footer -->
<?php get_footer(); ?>