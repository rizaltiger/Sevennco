<?php get_header(); ?>
<main class="py-24 max-w-7xl mx-auto px-6">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article class="mb-12">
            <h1 class="text-4xl font-bold mb-4"><?php the_title(); ?></h1>
            <div class="prose max-w-none">
                <?php the_content(); ?>
            </div>
        </article>
    <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
