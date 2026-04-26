<?php
/**
 * Sidebar template for VISIONiQ theme — Glassmorphism style
 * Shows services list + CTA budget button
 * @package VISIONiQ
 */

$visioniq_options = get_option('visioniq_theme_options', array());
$contact_email   = isset($visioniq_options['contact_email']) ? esc_html($visioniq_options['contact_email']) : 'info@visioniq.es';
$contact_phone   = isset($visioniq_options['contact_phone']) ? esc_html($visioniq_options['contact_phone']) : '+34 910 000 000';
$contact_address = isset($visioniq_options['contact_address']) ? esc_html($visioniq_options['contact_address']) : 'Madrid, España';

// Service data for sidebar
$services = array(
    array('slug' => 'tour-virtual-360', 'name' => 'Tour Virtual 360°', 'price' => 'Desde 150€'),
    array('slug' => 'home-staging-virtual', 'name' => 'Home Staging Virtual', 'price' => 'Desde 80€'),
    array('slug' => 'fotografia-inmobiliaria', 'name' => 'Fotografía Inmobiliaria', 'price' => 'Desde 120€'),
    array('slug' => 'retoque-fotografico-ia', 'name' => 'Retoque Fotográfico IA', 'price' => 'Desde 15€'),
    array('slug' => 'fotografia-video-drone', 'name' => 'Fotografía/Video Drone', 'price' => 'Desde 200€'),
    array('slug' => 'planos-2d-3d', 'name' => 'Planos 2D y 3D', 'price' => 'Desde 90€'),
    array('slug' => 'video-inmobiliario', 'name' => 'Video Inmobiliario', 'price' => 'Desde 250€'),
    array('slug' => 'marketing-inmobiliario-digital', 'name' => 'Marketing Digital', 'price' => 'Desde 300€/mes'),
);
?>

<aside class="visioniq-sidebar w-full lg:w-80 xl:w-96 flex-shrink-0 space-y-6" role="complementary">
    
    <!-- Services Widget -->
    <div class="liquid-glass p-6 sticky top-28">
        <h3 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-ink mb-4 pb-3" style="border-bottom: 1px solid var(--t-divider);">
            <?php esc_html_e('Nuestros Servicios', 'visioniq'); ?>
        </h3>
        <div class="space-y-1">
            <?php foreach ($services as $svc) :
                $is_active = is_page('servicios/' . $svc['slug']) || is_page($svc['slug']);
            ?>
            <a href="<?php echo esc_url(home_url('/servicios/' . $svc['slug'] . '/')); ?>" 
               class="visioniq-services-widget service-link flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all duration-300 no-underline <?php echo $is_active ? 'active-service' : ''; ?>">
                <div class="service-icon w-8 h-8 rounded-lg flex items-center justify-center" style="background:var(--t-badge-bg);">
                    <svg class="w-4 h-4" style="color:var(--t-ink);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <span class="service-name text-[13px] block leading-tight"><?php echo esc_html($svc['name']); ?></span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- CTA Budget Widget -->
    <div class="liquid-glass p-6 mt-8">
        <div class="visioniq-cta-widget cta-inner text-center rounded-2xl p-5" style="background:linear-gradient(135deg, var(--t-section-tint1) 0%, var(--t-section-tint2) 60%, var(--t-section-tint3) 100%);">
            <p class="cta-title text-[15px] font-medium mb-1" style="color:var(--t-ink);">
                <?php esc_html_e('¿Necesitas un presupuesto?', 'visioniq'); ?>
            </p>
            <p class="cta-desc text-[12px] mb-4" style="color:var(--t-ink-subtle);font-weight:300;">
                <?php esc_html_e('Cuéntanos tu proyecto y te enviamos una propuesta sin compromiso.', 'visioniq'); ?>
            </p>
            <a href="<?php echo esc_url(home_url('/presupuesto/')); ?>" class="cta-btn inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-white text-[11px] uppercase tracking-[0.12em] font-medium no-underline transition-all duration-300" style="background:var(--t-accent);">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                <?php esc_html_e('Solicitar Presupuesto', 'visioniq'); ?>
            </a>
        </div>
    </div>

    <!-- Contact Widget -->
    <div class="liquid-glass p-6">
        <h3 class="text-[11px] font-semibold uppercase tracking-[0.2em] text-ink mb-4 pb-3" style="border-bottom: 1px solid var(--t-divider);">
            <?php esc_html_e('Contacto', 'visioniq'); ?>
        </h3>
        <div class="space-y-3">
            <a href="mailto:<?php echo esc_attr($contact_email); ?>" class="flex items-center gap-3 text-sm no-underline transition-colors" style="color:var(--t-ink-soft);">
                <div class="contact-icon w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background:var(--t-badge-bg);">
                    <svg class="w-4 h-4" style="color:var(--t-ink);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <span><?php echo esc_html($contact_email); ?></span>
            </a>
            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $contact_phone)); ?>" class="flex items-center gap-3 text-sm no-underline transition-colors" style="color:var(--t-ink-soft);">
                <div class="contact-icon w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background:var(--t-badge-bg);">
                    <svg class="w-4 h-4" style="color:var(--t-ink);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <span><?php echo esc_html($contact_phone); ?></span>
            </a>
            <div class="flex items-start gap-3 text-sm" style="color:var(--t-ink-soft);">
                <div class="contact-icon w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background:var(--t-badge-bg);">
                    <svg class="w-4 h-4" style="color:var(--t-ink);" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span><?php echo esc_html($contact_address); ?></span>
            </div>
        </div>
    </div>

    <!-- Dynamic sidebar widgets -->
    <?php if (is_active_sidebar('sidebar-main')) : ?>
        <div class="liquid-glass p-6">
            <?php dynamic_sidebar('sidebar-main'); ?>
        </div>
    <?php endif; ?>

</aside>
