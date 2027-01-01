<!DOCTYPE html><html class="light" lang="en"><head>
<?php wp_head(); ?>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title><?php wp_title("|", true, "right"); bloginfo("name"); ?></title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Inter:wght@400;500;600;700;800;900&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">

</head>
<body class="bg-surface text-on-surface selection:bg-primary/10">
<!-- Top Navigation Bar - Updated to solid white with specific links -->
<nav class="sticky top-0 w-full z-50 bg-white shadow-sm shadow-neutral-200/50">
<div class="flex justify-between items-center w-full px-6 py-4 max-w-7xl mx-auto">
<div class="flex items-center gap-3">
<img loading="lazy" alt="Seven&amp;Co" class="h-8 w-auto" src="<?php echo get_template_directory_uri(); ?>/logo/sevennco-logo.png" style="">
</div>
<div class="hidden md:flex items-center gap-8">
<a class="text-[#0047FF] border-b-2 border-[#0047FF] pb-1 transition-colors text-sm font-medium tracking-wide" href="<?php echo home_url(); ?>" style="">Home</a>
<a class="text-neutral-600 hover:text-[#0047FF] transition-colors text-sm font-medium tracking-wide" href="<?php echo site_url('/service'); ?>" style="">Services</a>
<a class="text-neutral-600 hover:text-[#0047FF] transition-colors text-sm font-medium tracking-wide" href="<?php echo site_url('/portfolio'); ?>" style="">Portfolio</a>
<a class="text-neutral-600 hover:text-[#0047FF] transition-colors text-sm font-medium tracking-wide" href="<?php echo site_url('/news'); ?>" style="">News</a>
<a class="text-neutral-600 hover:text-[#0047FF] transition-colors text-sm font-medium tracking-wide" href="<?php echo site_url('/about'); ?>" style="">About</a>
<a class="text-neutral-600 hover:text-[#0047FF] transition-colors text-sm font-medium tracking-wide" href="<?php echo site_url('/contact'); ?>" style="">Contact</a>
</div>
<a href="<?php echo site_url('/connect'); ?>" class="bg-[#0047FF] text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:opacity-90 active:scale-95 transition-all duration-200 flex items-center justify-center" style="">
            Book Now
        </a>
</div>
</nav>