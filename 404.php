<?php get_header(); ?>
<div id="content" class="site-content" role="main">
    <section class="pt-32 pb-14 px-6 lg:px-12 max-w-[1400px] mx-auto text-center">
        <div class="liquid-glass p-12 lg:p-16 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Error 404</span>
            <h1 class="text-5xl lg:text-7xl font-extralight text-gradient mb-6">Página no encontrada</h1>
            <p class="text-ink/50 mb-8 max-w-md mx-auto">Lo sentimos, la página que buscas no existe o ha sido movida.</p>
            <div class="flex items-center justify-center gap-4 flex-wrap">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all shadow-lg">Volver al Inicio</a>
                <a href="<?php echo esc_url(home_url('/contacto')); ?>" class="px-8 py-4 rounded-full liquid-glass text-sm tracking-widest uppercase text-ink hover:bg-ink hover:text-white transition-all">Contacto</a>
            </div>
        </div>
    </section>
</div>
<?php get_footer(); ?>
