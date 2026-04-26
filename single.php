<?php
/**
 * Single post template
 */
get_header();
$visioniq_options = get_option('visioniq_theme_options', array());

// Per-page sidebar override
$page_disable_sidebar = get_post_meta(get_queried_object_id(), 'visioniq_disable_sidebar', true);
$show_sidebar = (empty($visioniq_options['disable_sidebar']) && !$page_disable_sidebar);
?>
<div id="content" class="site-content" role="main">
    <div class="px-6 lg:px-12 max-w-[1400px] mx-auto">
        <!-- Title section - full width, above the grid -->
        <div class="pt-14 lg:pt-12 pb-12 mb-8 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">
                <?php echo get_the_date(); ?>
            </span>
            <h1 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4"><?php the_title(); ?></h1>
            <div class="line-decoration mt-6"></div>
        </div>
        <!-- Content + Sidebar grid - aligned at glass card level -->
        <div class="grid grid-cols-1 <?php echo $show_sidebar ? 'lg:grid-cols-3' : ''; ?> gap-8 pb-16 items-start">
            <article class="<?php echo $show_sidebar ? 'lg:col-span-2' : 'max-w-[900px] mx-auto w-full'; ?>" <?php post_class(); ?>>
                <div class="liquid-glass no-tilt p-8 lg:p-10 reveal">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="mb-8 rounded-2xl overflow-hidden">
                                <?php the_post_thumbnail('large', array('class' => 'w-full h-auto')); ?>
                            </div>
                        <?php endif; ?>
                        <div class="prose prose-lg max-w-none text-ink/60 leading-relaxed">
                            <?php the_content(); ?>
                        </div>
                    <?php endwhile; ?>
                </div>
            </article>
            <?php if ($show_sidebar) get_sidebar(); ?>
        </div>
    </div>
</div>
<?php get_footer(); ?>
