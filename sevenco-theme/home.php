<?php
/* Blog Index */
get_header();
?>
<main class="">
<!-- Hero Section -->
<section class="px-6 md:px-12 py-12 max-w-7xl mx-auto">
<div class="relative group overflow-hidden bg-surface-container-low">
<div class="flex flex-col lg:flex-row items-stretch">
<div class="lg:w-7/12 overflow-hidden">
<img loading="lazy" class="w-full h-[500px] lg:h-[700px] object-cover group-hover:scale-105 transition-transform duration-700" data-alt="Minimalist luxury event space with dramatic architectural lighting, clean lines, and sophisticated floral arrangements in a high-end gallery setting" src="<?php echo get_template_directory_uri(); ?>/logo/foto/IMG_9662.webp" style="">
</div>
<div class="lg:w-5/12 p-8 lg:p-16 flex flex-col justify-center bg-white">
<span class="text-secondary font-bold uppercase tracking-[0.2em] text-xs mb-6" style="">Featured Narrative</span>
<h1 class="text-4xl lg:text-6xl font-extrabold tracking-tighter leading-[0.9] text-primary mb-8" style="">The Art of the Event</h1>
<p class="text-on-surface-variant text-lg leading-relaxed mb-10 font-body" style="">Exploring the intersection of architectural precision and emotional resonance in modern high-end event curation. Discover how space defines experience.</p>
<a class="inline-flex items-center gap-4 text-blue-600 font-bold uppercase tracking-widest text-sm group/link" href="#" style="">
                        Read the Feature 
                        <span class="material-symbols-outlined transition-transform group-hover/link:translate-x-2" style="">arrow_forward</span>
</a>
</div>
</div>
</div>
</section>
<!-- Category Filter -->
<section class="bg-surface-container-low py-4 px-6 md:px-12 mb-16">
<div class="max-w-7xl mx-auto flex gap-8 overflow-x-auto no-scrollbar py-2">
<button class="whitespace-nowrap text-xs font-bold uppercase tracking-widest text-primary border-b-2 border-primary" style="">All Stories</button>
<button class="whitespace-nowrap text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors" style="">Concert Highlights</button>
<button class="whitespace-nowrap text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors" style="">Tour Diaries</button>
<button class="whitespace-nowrap text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors" style="">Industry Trends</button>
<button class="whitespace-nowrap text-xs font-bold uppercase tracking-widest text-on-surface-variant hover:text-primary transition-colors" style="">Collaborations</button>
</div>
</section>
<!-- Bento Grid Articles -->
<section class="px-6 md:px-12 pb-24 max-w-7xl mx-auto">
<div id="wp-news-container" class="grid grid-cols-1 md:grid-cols-12 gap-8">
<?php
if ( have_posts() ) :
    $post_idx = 0;
    while ( have_posts() ) : the_post();
        $cats = get_the_category();
        $cat_name = !empty($cats) ? esc_html($cats[0]->name) : 'News';
        $title = get_the_title();
        $link = get_permalink();
        $excerpt = wp_trim_words(get_the_excerpt(), 15, '...');
        $img_url = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'large') : 'https://placehold.co/600x400/151618/ffffff?text=Seven%26Co';
        $modulo = $post_idx % 4;

        if ($modulo === 0) : // Large Card 1
?>
            <article class="md:col-span-8 bg-surface-container-lowest p-6 rounded-xl flex flex-col md:flex-row gap-8 hover:bg-white transition-colors">
                <div class="md:w-1/2 overflow-hidden rounded-lg">
                    <img loading="lazy" class="w-full h-full object-cover aspect-[4/3] hover:scale-105 transition-transform duration-500" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>">
                </div>
                <div class="md:w-1/2 flex flex-col justify-center">
                    <span class="text-secondary font-bold uppercase tracking-widest text-[10px] mb-3"><?php echo $cat_name; ?></span>
                    <h3 class="text-2xl font-bold tracking-tight mb-4 text-primary"><?php echo $title; ?></h3>
                    <p class="text-on-surface-variant text-sm mb-6 leading-relaxed"><?php echo $excerpt; ?></p>
                    <a class="text-[#0047FF] font-bold uppercase tracking-widest text-xs inline-flex items-center gap-2" href="<?php echo esc_url($link); ?>">
                        Read More <span class="material-symbols-outlined text-sm">north_east</span>
                    </a>
                </div>
            </article>
<?php   elseif ($modulo === 1 || $modulo === 2) : // Small Card ?>
            <article class="md:col-span-4 bg-surface-container-lowest p-6 rounded-xl flex flex-col hover:bg-white transition-colors">
                <div class="overflow-hidden rounded-lg mb-6">
                    <img loading="lazy" class="w-full h-48 object-cover hover:scale-105 transition-transform duration-500" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>">
                </div>
                <span class="text-secondary font-bold uppercase tracking-widest text-[10px] mb-3"><?php echo $cat_name; ?></span>
                <h3 class="text-xl font-bold tracking-tight mb-3 text-primary"><?php echo $title; ?></h3>
                <p class="text-on-surface-variant text-xs mb-6 leading-relaxed"><?php echo $excerpt; ?></p>
                <a class="mt-auto text-[#0047FF] font-bold uppercase tracking-widest text-xs inline-flex items-center gap-2" href="<?php echo esc_url($link); ?>">
                    Read More <span class="material-symbols-outlined text-sm">north_east</span>
                </a>
            </article>
<?php   elseif ($modulo === 3) : // Large Card 2 ?>
            <article class="md:col-span-8 bg-surface-container-lowest p-6 rounded-xl flex flex-col md:flex-row-reverse gap-8 hover:bg-white transition-colors">
                <div class="md:w-1/2 overflow-hidden rounded-lg">
                    <img loading="lazy" class="w-full h-full object-cover aspect-[4/3] hover:scale-105 transition-transform duration-500" src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?>">
                </div>
                <div class="md:w-1/2 flex flex-col justify-center">
                    <span class="text-secondary font-bold uppercase tracking-widest text-[10px] mb-3"><?php echo $cat_name; ?></span>
                    <h3 class="text-2xl font-bold tracking-tight mb-4 text-primary"><?php echo $title; ?></h3>
                    <p class="text-on-surface-variant text-sm mb-6 leading-relaxed"><?php echo $excerpt; ?></p>
                    <a class="text-[#0047FF] font-bold uppercase tracking-widest text-xs inline-flex items-center gap-2" href="<?php echo esc_url($link); ?>">
                        Read More <span class="material-symbols-outlined text-sm">north_east</span>
                    </a>
                </div>
            </article>
<?php   
        endif;
        $post_idx++;
    endwhile; 
else: 
?>
    <p class="col-span-full text-center py-12 text-on-surface-variant">No articles found.</p>
<?php endif; ?>
</div>

<!-- Pagination -->
<div class="mt-20 flex justify-center items-center gap-4">
    <?php
    echo paginate_links(array(
        'prev_text' => '<span class="material-symbols-outlined w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-colors">chevron_left</span>',
        'next_text' => '<span class="material-symbols-outlined w-10 h-10 rounded-full bg-surface-container-high flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-colors">chevron_right</span>',
    ));
    ?>
</div>
</section>
<!-- Newsletter Section -->
<section class="bg-primary py-24 px-6">
<div class="max-w-3xl mx-auto text-center">
<h2 class="text-on-primary text-4xl font-extrabold tracking-tighter mb-6 italic" style="">The Seven&amp;Co Dispatch</h2>
<p class="text-on-primary-container text-lg mb-12" style="">Curated insights on design, sound, and culture, delivered to your inbox every Friday.</p>
<form class="flex flex-col md:flex-row gap-4">
<input class="flex-1 bg-surface-container-high/10 border-none text-white p-4 focus:ring-1 focus:ring-secondary text-sm rounded-lg" placeholder="Your email address" type="email">
<button class="bg-secondary text-white px-10 py-4 font-bold uppercase tracking-widest text-xs rounded-lg hover:brightness-110 transition-all" style="">Join the Inner Circle</button>
</form>
</div>
</section>
</main>
<!-- Footer (Identical to SCREEN_4) -->
<?php get_footer(); ?>