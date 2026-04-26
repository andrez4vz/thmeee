<?php
/**
 * The header for VISIONiQ theme
 *
 * @package VISIONiQ
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class('antialiased selection:bg-ink/10 selection:text-ink'); ?>>
<?php wp_body_open(); ?>
    <div class="ambient-bg">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        <div class="blob blob-4"></div>
    </div>

    <!-- NAVIGATION -->
    <nav class="fixed top-0 left-0 right-0 z-50 px-4 lg:px-8 pt-4" role="navigation" aria-label="Navegación principal">
        <div class="max-w-[1400px] mx-auto liquid-glass-dark rounded-full px-6 py-3 flex items-center justify-between shadow-sm">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2" rel="home">
                <?php if (has_custom_logo()) : ?>
                    <?php the_custom_logo(); ?>
                <?php else : ?>
                <div class="w-8 h-8 rounded-lg bg-ink/5 flex items-center justify-center">
                    <svg class="w-4 h-4 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" /></svg>
                </div>
                <span class="font-semibold text-sm tracking-wide text-ink">VISIONiQ</span>
                <?php endif; ?>
            </a>
            <!-- Desktop Nav using wp_nav_menu -->
            <div class="hidden md:flex items-center gap-6 desktop-nav">
                <?php
                if (has_nav_menu('primary')) {
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'depth'          => 2,
                        'walker'         => new VisionIQ_Nav_Walker(),
                    ));
                } else {
                    // Fallback menu when no menu is assigned
                ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link text-[13px] uppercase tracking-widest text-ink/50 hover:text-ink transition-colors">Inicio</a>
                <a href="<?php echo esc_url(home_url('/servicios')); ?>" class="nav-link text-[13px] uppercase tracking-widest text-ink/50 hover:text-ink transition-colors">Servicios</a>
                <a href="<?php echo esc_url(home_url('/sobre-nosotros')); ?>" class="nav-link text-[13px] uppercase tracking-widest text-ink/50 hover:text-ink transition-colors">Nosotros</a>
                <a href="<?php echo esc_url(home_url('/portfolio')); ?>" class="nav-link text-[13px] uppercase tracking-widest text-ink/50 hover:text-ink transition-colors">Portfolio</a>
                <a href="<?php echo esc_url(home_url('/precios')); ?>" class="nav-link text-[13px] uppercase tracking-widest text-ink/50 hover:text-ink transition-colors">Precios</a>
                <a href="<?php echo esc_url(home_url('/testimonios')); ?>" class="nav-link text-[13px] uppercase tracking-widest text-ink/50 hover:text-ink transition-colors">Testimonios</a>
                <?php } ?>
                <a href="<?php echo esc_url(home_url('/presupuesto')); ?>" class="text-[13px] uppercase tracking-widest px-5 py-2 liquid-glass rounded-full text-ink hover:bg-ink hover:text-white transition-colors budget-cta-btn nav-budget-btn">Presupuesto</a>
            </div>
            <!-- Mobile Toggle -->
            <button class="mobile-toggle w-10 h-10 rounded-full liquid-glass flex items-center justify-center md:hidden" id="mobileToggle" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobileMenu">
                <svg id="mobileIconOpen" class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg id="mobileIconClose" class="w-5 h-5 text-ink hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 6l12 12M18 6l-12 12"/></svg>
            </button>
        </div>
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="mobile-menu mt-2 liquid-glass rounded-2xl p-6 max-w-[1400px] mx-auto" role="navigation" aria-label="Menú móvil">
            <?php
            if (has_nav_menu('mobile')) {
                wp_nav_menu(array(
                    'theme_location' => 'mobile',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                    'depth'          => 2,
                ));
            } else {
                // Fallback mobile menu
            ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="block py-2 text-sm text-ink/60 hover:text-ink">Inicio</a>
            <a href="<?php echo esc_url(home_url('/servicios')); ?>" class="block py-2 text-sm text-ink/60 hover:text-ink">Servicios</a>
            <a href="<?php echo esc_url(home_url('/sobre-nosotros')); ?>" class="block py-2 text-sm text-ink/60 hover:text-ink">Sobre Nosotros</a>
            <a href="<?php echo esc_url(home_url('/portfolio')); ?>" class="block py-2 text-sm text-ink/60 hover:text-ink">Portfolio</a>
            <a href="<?php echo esc_url(home_url('/precios')); ?>" class="block py-2 text-sm text-ink/60 hover:text-ink">Precios</a>
            <a href="<?php echo esc_url(home_url('/testimonios')); ?>" class="block py-2 text-sm text-ink/60 hover:text-ink">Testimonios</a>
            <a href="<?php echo esc_url(home_url('/preguntas-frecuentes')); ?>" class="block py-2 text-sm text-ink/60 hover:text-ink">FAQ</a>
            <a href="<?php echo esc_url(home_url('/presupuesto')); ?>" class="block py-2 text-sm font-medium text-ink">Presupuesto</a>
            <a href="<?php echo esc_url(home_url('/contacto')); ?>" class="block py-2 text-sm font-medium text-ink">Contacto</a>
            <?php } ?>
        </div>
    </nav>
