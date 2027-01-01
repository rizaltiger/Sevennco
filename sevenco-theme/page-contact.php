<?php
/* Template Name: Contact */
get_header();
?>
<main class="pt-24 pb-32">
<!-- Hero Section -->
<section class="max-w-7xl mx-auto px-6 mb-20">
<div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
<div>
<h1 class="font-headline text-5xl md:text-7xl font-extrabold tracking-tighter text-primary mb-6 leading-[1.1]" style="">
                    Let's Curate Your <br> <span class="text-brand-indigo" style="">Next Event.</span>
</h1>
<p class="text-on-surface-variant text-lg max-w-md leading-relaxed mb-8" style="">
                    Whether it's a private tour or a large-scale event, our dedicated team is here to bring your vision to life with precision and style.
                </p>
<div class="flex items-center gap-4">
<div class="flex -space-x-3">
<img loading="lazy" alt="" class="w-10 h-10 rounded-full border-2 border-background object-cover" data-alt="portrait of a smiling professional female event curator in a bright modern office" src="<?php echo get_template_directory_uri(); ?>/logo/foto/ADK02129.webp" style="">
<img loading="lazy" alt="" class="w-10 h-10 rounded-full border-2 border-background object-cover" data-alt="portrait of a confident male tour guide in a professional setting" src="<?php echo get_template_directory_uri(); ?>/logo/foto/FIN02677.webp" style="">
<img loading="lazy" alt="" class="w-10 h-10 rounded-full border-2 border-background object-cover" data-alt="portrait of a professional female coordinator in a minimalist luxury environment" src="<?php echo get_template_directory_uri(); ?>/logo/foto/IMG_9662.webp" style="">
</div>
<span class="text-sm font-semibold text-on-surface-variant" style="">Talk to our experts</span>
</div>
</div>
<div class="relative rounded-xl overflow-hidden aspect-video lg:aspect-square bg-surface-container shadow-2xl">
<img loading="lazy" class="w-full h-full object-cover" data-alt="a beautifully decorated luxury event space with elegant table settings and soft ambient lighting" src="<?php echo get_template_directory_uri(); ?>/logo/foto/DSC00193.webp" style="">
<div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
<div class="absolute bottom-6 left-6 right-6 p-6 glass-effect rounded-lg">
<div class="flex items-center justify-between">
<div>
<p class="text-xs font-bold uppercase tracking-widest text-brand-indigo mb-1" style="">Success Story</p>
<p class="text-primary font-headline font-bold" style="">HUT SMA N 1 Wonogiri ke- 62</p>
</div>
<span class="material-symbols-outlined text-brand-indigo" style="">verified</span>
</div>
</div>
</div>
</div>
</section>
<!-- Connect With Us: Interactive Bento Grid -->
<section class="max-w-7xl mx-auto px-6 mb-24">
<h2 class="font-headline text-3xl font-bold mb-10" style="">Connect With Us</h2>
<div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
<!-- Instagram -->
<a class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest rounded-xl hover:bg-brand-indigo transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl shadow-black/5" href="https://instagram.com/seven.co.pro" target="_blank" style="">
<span class="material-symbols-outlined text-4xl mb-4 text-brand-indigo group-hover:text-white transition-colors" data-icon="photo_camera" style="">photo_camera</span>
<span class="font-headline font-bold text-sm tracking-tight group-hover:text-white transition-colors" style="">Instagram</span>
</a>
<!-- TikTok -->
<a class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest rounded-xl hover:bg-brand-indigo transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl shadow-black/5" href="https://www.tiktok.com/@seven.co.pro" target="_blank" style="">
<span class="material-symbols-outlined text-4xl mb-4 text-brand-indigo group-hover:text-white transition-colors" data-icon="play_circle" style="">play_circle</span>
<span class="font-headline font-bold text-sm tracking-tight group-hover:text-white transition-colors" style="">TikTok</span>
</a>
<!-- YouTube -->
<a class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest rounded-xl hover:bg-brand-indigo transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl shadow-black/5" href="https://www.youtube.com/@seven.co.pro.eventorganizer" target="_blank" style="">
<span class="material-symbols-outlined text-4xl mb-4 text-brand-indigo group-hover:text-white transition-colors" data-icon="movie" style="">movie</span>
<span class="font-headline font-bold text-sm tracking-tight group-hover:text-white transition-colors" style="">YouTube</span>
</a>
<!-- Threads -->
<a class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest rounded-xl hover:bg-brand-indigo transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl shadow-black/5" href="https://www.threads.com/@seven.co.pro" target="_blank" style="">
<span class="material-symbols-outlined text-4xl mb-4 text-brand-indigo group-hover:text-white transition-colors" data-icon="alternate_email" style="">alternate_email</span>
<span class="font-headline font-bold text-sm tracking-tight group-hover:text-white transition-colors" style="">Threads</span>
</a>
<!-- WhatsApp -->
<a class="group flex flex-col items-center justify-center p-8 bg-surface-container-lowest rounded-xl hover:bg-brand-indigo transition-all duration-300 transform hover:-translate-y-2 hover:shadow-xl shadow-black/5 col-span-2 md:col-span-1" href="https://wa.me/6281324345577" target="_blank" style="">
<span class="material-symbols-outlined text-4xl mb-4 text-brand-indigo group-hover:text-white transition-colors" data-icon="chat_bubble" style="">chat_bubble</span>
<span class="font-headline font-bold text-sm tracking-tight group-hover:text-white transition-colors" style="">WhatsApp</span>
</a>
</div>
</section>
<!-- Contact Form & Details -->
<section class="max-w-7xl mx-auto px-6 mb-24">
<div class="bg-surface-container-low rounded-xl overflow-hidden grid lg:grid-cols-2">
<div class="p-8 md:p-12">
<div class="mb-10">
<h3 class="font-headline text-2xl font-bold mb-4" style="">Send a Message</h3>
<p class="text-on-surface-variant" style="">Complete the form below and our curation team will contact you within 24 hours.</p>
</div>
<form class="space-y-6" onsubmit="sendEmail(event)">
<div class="grid md:grid-cols-2 gap-6">
<div class="space-y-2">
<label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant" style="">Full Name</label>
<input id="curate-name" class="w-full bg-surface-container-lowest border-none border-b-2 border-outline-variant focus:border-[#0047FF] focus:ring-0 px-4 py-3 rounded-lg transition-all" placeholder="John Doe" type="text" required>
</div>
<div class="space-y-2">
<label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant" style="">Email Address</label>
<input id="curate-email" class="w-full bg-surface-container-lowest border-none border-b-2 border-outline-variant focus:border-[#0047FF] focus:ring-0 px-4 py-3 rounded-lg transition-all" placeholder="john@example.com" type="email" required>
</div>
</div>
<div class="space-y-2">
<label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant" style="">Event Type</label>
<select id="curate-event" class="w-full bg-surface-container-lowest border-none border-b-2 border-outline-variant focus:border-[#0047FF] focus:ring-0 px-4 py-3 rounded-lg transition-all appearance-none cursor-pointer">
<option>Event Organizer (Concert)</option>
<option>MICE</option>
<option>Corporate Gathering</option>
<option>Tour Organizer</option>
<option>Event Production</option>
<option>Artist Handling</option>
<option>Others</option>
</select>
</div>
<div class="space-y-2">
<label class="text-xs font-bold uppercase tracking-widest text-on-surface-variant" style="">Message</label>
<textarea id="curate-message" class="w-full bg-surface-container-lowest border-none border-b-2 border-outline-variant focus:border-[#0047FF] focus:ring-0 px-4 py-3 rounded-lg transition-all" placeholder="How can we help you create something extraordinary?" rows="4" required></textarea>
</div>
<button type="submit" class="w-full bg-primary text-white font-headline font-bold py-4 rounded-lg hover:bg-[#0047FF] transition-colors flex items-center justify-center gap-2" style="">
                        Curate My Event
                        <span class="material-symbols-outlined text-sm" style="">arrow_forward</span>
</button>
</form>

<script>
function sendEmail(e) {
    e.preventDefault();
    const name = document.getElementById('curate-name').value;
    const email = document.getElementById('curate-email').value;
    const eventType = document.getElementById('curate-event').value;
    const message = document.getElementById('curate-message').value;

    const subject = encodeURIComponent(`Event Inquiry: ${eventType} from ${name}`);
    const body = encodeURIComponent(`Name: ${name}\nEmail: ${email}\nEvent Type: ${eventType}\n\nMessage:\n${message}`);

    window.location.href = `mailto:marketing@sevenco.pro?subject=${subject}&body=${body}`;
}
</script>
</div>
<div class="relative h-[400px] lg:h-auto bg-surface-container-highest flex flex-col">
<div class="flex-grow relative min-h-[300px]">
<iframe allowfullscreen="" class="absolute inset-0 w-full h-full grayscale hover:grayscale-0 transition-all duration-500 border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q=-7.8155659,110.9360783&t=&z=15&ie=UTF8&iwloc=&output=embed">
</iframe>
</div>
<div class="p-8 relative z-10">
<div class="glass-effect p-8 rounded-xl w-full">
<h4 class="font-headline font-bold text-xl mb-6" style="">Our Studio</h4>
<div class="space-y-4">
<div class="flex gap-4">
<span class="material-symbols-outlined text-brand-indigo" style="">location_on</span>
<p class="text-sm leading-relaxed" style="">Jl. Pudak 1, Pokoh, Wonoboyo<br>Wonogiri 57615</p>
</div>
<div class="flex gap-4">
<span class="material-symbols-outlined text-brand-indigo" style="">mail</span>
<p class="text-sm" style="">sapta.adinatasakti@gmail.com</p>
</div>
<div class="flex gap-4">
<span class="material-symbols-outlined text-brand-indigo" style="">call</span>
<p class="text-sm" style="">+62 813 2434 5577</p>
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