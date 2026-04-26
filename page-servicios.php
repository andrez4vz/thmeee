<?php
/**
 * Template Name: Servicios
 * Description: Página principal de servicios - Muestra todos los servicios disponibles
 */
get_header();
?>

<div id="content" class="site-content" role="main">

<!-- ==================== SERVICIOS ==================== -->
    <!-- Hero -->
    <section class="pt-8 lg:pt-16">
        <div class="relative min-h-[45vh] flex items-center overflow-hidden">
            <div class="diagonal-hero bg-ink/5 w-full absolute inset-0 -z-10"></div>
            <div class="max-w-[1400px] mx-auto w-full px-6 lg:px-12 py-20">
                <div class="reveal">
                    <!-- Breadcrumb -->
                    <nav class="mb-6">
                        <ol class="flex items-center gap-2 text-sm text-ink/40">
                            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-ink transition-colors"><?php esc_html_e( 'Inicio', 'visioniq' ); ?></a></li>
                            <li class="w-1 h-1 rounded-full bg-ink/20"></li>
                            <li class="text-ink/70"><?php esc_html_e( 'Servicios', 'visioniq' ); ?></li>
                        </ol>
                    </nav>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full liquid-glass text-sm tracking-widest uppercase mb-6 text-ink/50">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <?php esc_html_e( 'Lo que hacemos', 'visioniq' ); ?>
                    </div>
                    <h1 class="text-4xl lg:text-5xl xl:text-6xl font-extralight tracking-tight leading-[1.05] mb-6 text-gradient">
                        <?php esc_html_e( 'Nuestros Servicios', 'visioniq' ); ?>
                    </h1>
                    <p class="text-lg text-ink/50 max-w-2xl leading-relaxed">
                        <?php esc_html_e( 'Desde tours virtuales hasta marketing digital, cubrimos todas las necesidades visuales de tu propiedad con tecnología de vanguardia y creatividad sin límites.', 'visioniq' ); ?>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <a href="<?php echo esc_url( home_url( '/servicios/tour-virtual-360/' ) ); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:0.1s">
                <div class="tilt-shine"></div>
                <div class="h-40 overflow-hidden">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_011_111_Cuanto_Cuesta_un_Tour_Virtual_360_para_t-1.png" alt="<?php esc_attr_e( 'Tour Virtual 360°', 'visioniq' ); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    </div>
                    <h3 class="text-lg font-medium text-ink mb-2"><?php esc_html_e( 'Tour Virtual 360°', 'visioniq' ); ?></h3>
                    <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php esc_html_e( 'Inmersiones virtuales interactivas que permiten explorar cada rincón de tu propiedad desde cualquier dispositivo, aumentando el interés y las visitas.', 'visioniq' ); ?></p>
                    <span class="text-sm price-badge px-3 py-1 rounded-full">Desde 150€</span>
                </div>
            </a>
            <a href="<?php echo esc_url( home_url( '/servicios/home-staging-virtual/' ) ); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:0.2s">
                <div class="tilt-shine"></div>
                <div class="h-40 overflow-hidden">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_012_112_Precio_del_Home_Staging_Virtual_en_Madri-1.png" alt="<?php esc_attr_e( 'Home Staging Virtual', 'visioniq' ); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <h3 class="text-lg font-medium text-ink mb-2"><?php esc_html_e( 'Home Staging Virtual', 'visioniq' ); ?></h3>
                    <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php esc_html_e( 'Transforma espacios vacíos en ambientes acogedores con muebles y decoración virtual, ayudando al comprador a visualizar su futuro hogar.', 'visioniq' ); ?></p>
                    <span class="text-sm price-badge px-3 py-1 rounded-full">Desde 80€</span>
                </div>
            </a>
            <a href="<?php echo esc_url( home_url( '/servicios/fotografia-inmobiliaria/' ) ); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:0.3s">
                <div class="tilt-shine"></div>
                <div class="h-40 overflow-hidden">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_013_113_Fotografia_Inmobiliaria_Profesional_en_M-1.png" alt="<?php esc_attr_e( 'Fotografía Inmobiliaria', 'visioniq' ); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-medium text-ink mb-2"><?php esc_html_e( 'Fotografía Inmobiliaria', 'visioniq' ); ?></h3>
                    <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php esc_html_e( 'Imágenes profesionales HDR que capturan la esencia y luminosidad de cada estancia, destacando tu propiedad frente a la competencia.', 'visioniq' ); ?></p>
                    <span class="text-sm price-badge px-3 py-1 rounded-full">Desde 120€</span>
                </div>
            </a>
            <a href="<?php echo esc_url( home_url( '/servicios/retoque-fotografico-ia/' ) ); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:0.4s">
                <div class="tilt-shine"></div>
                <div class="h-40 overflow-hidden">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_010_110_Retocar_Fotos_de_Pisos_con_IA_Legal_o_E-1.png" alt="<?php esc_attr_e( 'Retoque Fotográfico IA', 'visioniq' ); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-lg font-medium text-ink mb-2"><?php esc_html_e( 'Retoque Fotográfico IA', 'visioniq' ); ?></h3>
                    <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php esc_html_e( 'Mejora inteligente de imágenes con inteligencia artificial: ajuste de luz, eliminación de objetos y realce de espacios para un resultado impecable.', 'visioniq' ); ?></p>
                    <span class="text-sm price-badge px-3 py-1 rounded-full">Desde 15€</span>
                </div>
            </a>
            <a href="<?php echo esc_url( home_url( '/servicios/fotografia-video-drone/' ) ); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:0.5s">
                <div class="tilt-shine"></div>
                <div class="h-40 overflow-hidden">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_014_114_Fotografia_con_Drone_para_tu_Vivienda_en-1.png" alt="<?php esc_attr_e( 'Fotografía/Video Drone', 'visioniq' ); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    </div>
                    <h3 class="text-lg font-medium text-ink mb-2"><?php esc_html_e( 'Fotografía/Video Drone', 'visioniq' ); ?></h3>
                    <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php esc_html_e( 'Perspectivas aéreas espectaculares que muestran el entorno y las vistas de tu propiedad, creando una experiencia visual impactante y diferenciadora.', 'visioniq' ); ?></p>
                    <span class="text-sm price-badge px-3 py-1 rounded-full">Desde 200€</span>
                </div>
            </a>
            <a href="<?php echo esc_url( home_url( '/servicios/planos-2d-3d/' ) ); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:0.6s">
                <div class="tilt-shine"></div>
                <div class="h-40 overflow-hidden">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_016_116_Planos_2D_y_3D_para_Anuncios_Inmobiliari-1.png" alt="<?php esc_attr_e( 'Planos 2D y 3D', 'visioniq' ); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>
                    </div>
                    <h3 class="text-lg font-medium text-ink mb-2"><?php esc_html_e( 'Planos 2D y 3D', 'visioniq' ); ?></h3>
                    <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php esc_html_e( 'Planos precisos y visualmente atractivos que facilitan la comprensión de la distribución, ideales para portales inmobiliarios y fichas de propiedad.', 'visioniq' ); ?></p>
                    <span class="text-sm price-badge px-3 py-1 rounded-full">Desde 90€</span>
                </div>
            </a>
            <a href="<?php echo esc_url( home_url( '/servicios/video-inmobiliario/' ) ); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:0.7s">
                <div class="tilt-shine"></div>
                <div class="h-40 overflow-hidden">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_015_115_Video_Profesional_para_Vender_tu_Piso_C-1.png" alt="<?php esc_attr_e( 'Video Inmobiliario', 'visioniq' ); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-lg font-medium text-ink mb-2"><?php esc_html_e( 'Video Inmobiliario', 'visioniq' ); ?></h3>
                    <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php esc_html_e( 'Producciones cinematográficas que cuentan la historia de tu propiedad, generando conexión emocional y multiplicando el alcance en redes sociales.', 'visioniq' ); ?></p>
                    <span class="text-sm price-badge px-3 py-1 rounded-full">Desde 250€</span>
                </div>
            </a>
            <a href="<?php echo esc_url( home_url( '/servicios/marketing-inmobiliario-digital/' ) ); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:0.8s">
                <div class="tilt-shine"></div>
                <div class="h-40 overflow-hidden">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_023_123_7_Claves_para_Vender_tu_Piso_en_la_Mejor-1.png" alt="<?php esc_attr_e( 'Marketing Digital', 'visioniq' ); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </div>
                <div class="p-6">
                    <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                    </div>
                    <h3 class="text-lg font-medium text-ink mb-2"><?php esc_html_e( 'Marketing Digital', 'visioniq' ); ?></h3>
                    <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php esc_html_e( 'Estrategias de marketing enfocadas en el sector inmobiliario: campañas digitales, posicionamiento y visibilidad para vender más rápido.', 'visioniq' ); ?></p>
                    <span class="text-sm price-badge px-3 py-1 rounded-full">Desde 300€/mes</span>
                </div>
            </a>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-10 px-6 lg:px-12 relative">
        <div class="max-w-[1400px] mx-auto">
            <div class="liquid-glass rounded-3xl p-12 lg:p-16 text-center reveal relative overflow-hidden">
                <div class="absolute inset-0 band-subtle pointer-events-none"></div>
                <div class="relative z-10">
                    <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block"><?php esc_html_e( '¿Necesitas algo más?', 'visioniq' ); ?></span>
                    <h2 class="text-3xl lg:text-4xl font-extralight text-gradient mb-4"><?php esc_html_e( 'Hablemos de tu proyecto', 'visioniq' ); ?></h2>
                    <p class="text-ink/50 max-w-xl mx-auto mb-8"><?php esc_html_e( 'Cada propiedad es única. Cuéntanos qué necesitas y te prepararemos una propuesta personalizada sin compromiso.', 'visioniq' ); ?></p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="<?php echo esc_url( home_url( '/presupuesto/' ) ); ?>" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/90 transition-colors">
                            <?php esc_html_e( 'Solicitar Presupuesto', 'visioniq' ); ?>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full liquid-glass text-sm tracking-widest uppercase text-ink/70 hover:text-ink transition-colors">
                            <?php esc_html_e( 'Contactar', 'visioniq' ); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
