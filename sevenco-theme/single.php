<?php get_header(); ?>
<main class="py-24 bg-surface min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article class="bg-white p-8 md:p-12 rounded-[2.5rem] shadow-sm">
                <?php if(has_post_thumbnail()): ?>
                    <div class="w-full h-[400px] overflow-hidden rounded-[2rem] mb-10">
                        <?php the_post_thumbnail('full', ['class' => 'w-full h-full object-cover']); ?>
                    </div>
                <?php endif; ?>
                
                <div class="text-sm font-bold uppercase tracking-widest text-[#0047FF] mb-6">
                    <?php echo get_the_date(); ?>
                </div>
                
                <h1 class="text-4xl md:text-5xl font-headline font-black text-primary mb-8 leading-tight">
                    <?php the_title(); ?>
                </h1>
                
                <div class="prose prose-lg max-w-none prose-headings:font-headline prose-headings:text-primary prose-a:text-[#0047FF] text-on-surface-variant">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; endif; ?>
    </div>
</main>
<?php get_footer(); ?>
