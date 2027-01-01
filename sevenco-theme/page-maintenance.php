<?php
/* Template Name: Maintenance */
// DO NOT GET HEADER OR FOOTER - Full screen custom page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Maintenance | Seven&Co</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "primary": "#151618",
                    "on-primary": "#ffffff",
                    "surface-variant": "#e3e2e6",
                    "on-surface-variant": "#45474a",
                    "brand-blue": "#0047FF",
            },
            "fontFamily": {
                    "headline": ["Plus Jakarta Sans"],
                    "body": ["Inter"],
            }
          },
        },
      }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="bg-[#1c2331] text-on-primary font-body min-h-screen flex flex-col items-center justify-center relative overflow-hidden">
    <!-- Interactive Background Image -->
    <div id="maintenance-bg" class="absolute inset-0 z-0 w-full h-full scale-110 transition-transform duration-[0.1s] ease-out">
        <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/logo/foto/FIN09992.webp" class="w-full h-full object-cover opacity-30 object-center">
        <div class="absolute inset-0 bg-gradient-to-t from-[#1c2331] via-[#1c2331]/90 to-[#1c2331]/50"></div>
    </div>
    

    <!-- Content -->
    <div class="relative z-20 text-center px-6 max-w-3xl mx-auto flex flex-col items-center w-full">
        <!-- Logo -->
        <img loading="lazy" alt="Seven&Co" class="h-10 w-auto mb-12 md:mb-16 brightness-0 invert" src="<?php echo get_template_directory_uri(); ?>/logo/sevennco-logo.png">
        
        <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-[#0047FF] uppercase bg-[#0047FF]/20 rounded-full font-headline border border-[#0047FF]/30">System Update</span>
        
        <h1 class="text-5xl md:text-7xl font-extrabold text-white font-headline leading-tight mb-8">
            Curating Something <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-[#0047FF]">Extraordinary</span>
        </h1>
        
        <p class="text-base md:text-xl text-white/70 max-w-xl mx-auto leading-relaxed mb-12">
            Our website is currently undergoing scheduled maintenance to improve your experience. We will be back online shortly.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 items-center justify-center w-full">
            <a href="https://wa.me/6281324345577" target="_blank" class="w-full sm:w-auto bg-[#0047FF] text-white px-8 py-4 rounded-lg font-bold hover:opacity-90 transition-all flex items-center justify-center gap-3">
                <span class="material-symbols-outlined text-xl">chat_bubble</span> WhatsApp Us
            </a>
            <a href="mailto:marketing@sevenco.pro" class="w-full sm:w-auto border-2 border-white/20 text-white px-8 py-4 rounded-lg font-bold hover:bg-white/10 transition-all flex items-center justify-center gap-3">
                <span class="material-symbols-outlined text-xl">mail</span> Email Us
            </a>
        </div>
    </div>

    <!-- Social Links at Bottom -->
    <div class="absolute bottom-8 left-0 w-full z-20 flex justify-center gap-6">
        <a href="https://instagram.com/seven.co.pro" target="_blank" class="text-white/50 hover:text-white transition-colors"><span class="material-symbols-outlined">photo_camera</span></a>
        <a href="https://www.tiktok.com/@seven.co.pro" target="_blank" class="text-white/50 hover:text-white transition-colors"><span class="material-symbols-outlined">play_circle</span></a>
        <a href="https://www.youtube.com/@seven.co.pro.eventorganizer" target="_blank" class="text-white/50 hover:text-white transition-colors"><span class="material-symbols-outlined">movie</span></a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const bg = document.getElementById('maintenance-bg');
            if (bg) {
                document.body.addEventListener('mousemove', (e) => {
                    const x = (window.innerWidth / 2 - e.pageX) / 40;
                    const y = (window.innerHeight / 2 - e.pageY) / 40;
                    bg.style.transform = `translate(${x}px, ${y}px) scale(1.1)`;
                });
                document.body.addEventListener('mouseleave', () => {
                    bg.style.transform = `translate(0px, 0px) scale(1.1)`;
                });
            }
        });
    </script>
</body>

</html>
