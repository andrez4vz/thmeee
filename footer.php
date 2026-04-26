<?php
/**
 * The footer for VISIONiQ theme
 *
 * @package VISIONiQ
 */

$visioniq_options = get_option('visioniq_theme_options', array());
$contact_email   = isset($visioniq_options['contact_email'])   ? esc_html($visioniq_options['contact_email'])   : 'info@visioniq.es';
$contact_phone   = isset($visioniq_options['contact_phone'])   ? esc_html($visioniq_options['contact_phone'])   : '+34 910 000 000';
$contact_address = isset($visioniq_options['contact_address']) ? esc_html($visioniq_options['contact_address']) : 'Madrid, España';
?>
    </div><!-- end main content wrapper -->

    <!-- ==================== FOOTER ==================== -->
    <footer class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto mt-10">
        <div class="liquid-glass p-10 rounded-3xl">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">
                <!-- Column 1: Logo + Description -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <?php if (has_custom_logo()) : ?>
                            <?php the_custom_logo(); ?>
                        <?php else : ?>
                        <div class="w-8 h-8 rounded-lg bg-ink/5 flex items-center justify-center">
                            <svg class="w-4 h-4 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                        </div>
                        <span class="font-semibold text-sm text-ink">VISIONiQ</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-sm text-ink/40 leading-relaxed">Líderes en visualización inmobiliaria en España. Tecnología 360°, drones, inteligencia artificial y marketing digital al servicio de la venta de tu propiedad.</p>
                </div>
                <!-- Column 2: Services -->
                <div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-4"><?php esc_html_e('Servicios', 'visioniq'); ?></p>
                    <div class="space-y-2">
                        <a href="<?php echo esc_url(home_url('/servicios/tour-virtual-360')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Tour Virtual 360°</a>
                        <a href="<?php echo esc_url(home_url('/servicios/home-staging-virtual')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Home Staging Virtual</a>
                        <a href="<?php echo esc_url(home_url('/servicios/fotografia-inmobiliaria')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Fotografía Inmobiliaria</a>
                        <a href="<?php echo esc_url(home_url('/servicios/retoque-fotografico-ia')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Retoque Fotográfico IA</a>
                        <a href="<?php echo esc_url(home_url('/servicios/fotografia-video-drone')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Fotografía/Video Drone</a>
                        <a href="<?php echo esc_url(home_url('/servicios/planos-2d-3d')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Planos 2D/3D</a>
                        <a href="<?php echo esc_url(home_url('/servicios/video-inmobiliario')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Video Inmobiliario</a>
                        <a href="<?php echo esc_url(home_url('/servicios/marketing-inmobiliario-digital')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Marketing Digital</a>
                    </div>
                </div>
                <!-- Column 3: Company -->
                <div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-4"><?php esc_html_e('Empresa', 'visioniq'); ?></p>
                    <div class="space-y-2">
                        <a href="<?php echo esc_url(home_url('/sobre-nosotros')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Sobre Nosotros</a>
                        <a href="<?php echo esc_url(home_url('/portfolio')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Portfolio</a>
                        <a href="<?php echo esc_url(home_url('/precios')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Precios</a>
                        <a href="<?php echo esc_url(home_url('/testimonios')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Testimonios</a>
                        <a href="<?php echo esc_url(home_url('/preguntas-frecuentes')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Preguntas Frecuentes</a>
                        <a href="<?php echo esc_url(home_url('/contacto')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Contacto</a>
                        <a href="<?php echo esc_url(home_url('/presupuesto')); ?>" class="block text-sm text-ink/50 hover:text-ink transition-colors">Presupuesto</a>
                    </div>
                </div>
                <!-- Column 4: Contact -->
                <div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-4"><?php esc_html_e('Contacto', 'visioniq'); ?></p>
                    <div class="space-y-2">
                        <p class="text-sm text-ink/50"><?php echo $contact_email; ?></p>
                        <p class="text-sm text-ink/50"><?php echo $contact_phone; ?></p>
                        <p class="text-sm text-ink/50"><?php echo $contact_address; ?></p>
                        <p class="text-sm text-ink/50 mt-2"><?php esc_html_e('Cobertura en toda España', 'visioniq'); ?></p>
                    </div>
                </div>
            </div>
            <div class="border-t border-ink/5 pt-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-sm text-ink/30">&copy; <?php echo date('Y'); ?> VISIONiQ. <?php esc_html_e('Todos los derechos reservados.', 'visioniq'); ?></p>
                <div class="flex items-center gap-4">
                    <a href="<?php echo esc_url(home_url('/aviso-legal')); ?>" class="text-sm text-ink/30 hover:text-ink/50 transition-colors"><?php esc_html_e('Aviso Legal', 'visioniq'); ?></a>
                    <a href="<?php echo esc_url(home_url('/politica-privacidad')); ?>" class="text-sm text-ink/30 hover:text-ink/50 transition-colors"><?php esc_html_e('Política de Privacidad', 'visioniq'); ?></a>
                    <a href="<?php echo esc_url(home_url('/cookies')); ?>" class="text-sm text-ink/30 hover:text-ink/50 transition-colors"><?php esc_html_e('Cookies', 'visioniq'); ?></a>
                </div>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
