<?php
/**
 * Search results template
 */
get_header();
?>
<div id="content" class="site-content" role="main">
    <section class="pt-14 lg:pt-12 pb-12 pb-16 px-6 lg:px-12 max-w-[1000px] mx-auto">
        <div class="text-center mb-12 reveal">
            <h1 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4">
                <?php printf(esc_html__('Resultados para: %s', 'visioniq'), '<span class="italic text-ink/40">' . get_search_query() . '</span>'); ?>
            </h1>
        </div>
        <?php if (have_posts()) : ?>
            <div class="space-y-6">
                <?php while (have_posts()) : the_post(); ?>
                    <article class="liquid-glass p-8 card-stack-item reveal">
                        <h2 class="text-xl font-medium text-ink mb-2">
                            <a href="<?php the_permalink(); ?>" class="hover:text-ink/70 transition-colors"><?php the_title(); ?></a>
                        </h2>
                        <p class="text-sm text-ink/40 mb-3"><?php echo get_the_date(); ?></p>
                        <p class="text-sm text-ink/50 leading-relaxed"><?php echo wp_trim_words(get_the_excerpt(), 30); ?></p>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else : ?>
            <div class="liquid-glass p-12 text-center reveal">
                <p class="text-ink/50 font-light">No se encontraron resultados para tu búsqueda.</p>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php get_footer(); ?>
