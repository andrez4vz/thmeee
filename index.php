<?php get_header(); ?>
<div id="content" class="site-content" role="main">
    <section class="pt-14 lg:pt-12 pb-12 pb-16 px-6 lg:px-12 max-w-[1000px] mx-auto">
        <div class="text-center mb-12 reveal">
            <h1 class="text-4xl lg:text-6xl font-extralight text-gradient mb-4"><?php the_title(); ?></h1>
            
        </div>
        <div class="liquid-glass p-8 lg:p-12 reveal">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <div class="prose prose-lg max-w-none text-ink/60 leading-relaxed">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; endif; ?>
        </div>
    </section>
</div>
<?php get_footer(); ?>
