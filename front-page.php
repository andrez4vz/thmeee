<?php
/**
 * Template Name: Inicio (Home)
 * Description: Página principal del sitio VISIONiQ — secciones dinámicas controladas por opciones del tema.
 */
get_header();

// ── Theme Options ──────────────────────────────────────────────────
$visioniq_options     = get_option( 'visioniq_theme_options', array() );
$section_order       = isset( $visioniq_options['section_order'] )
    ? $visioniq_options['section_order']
    : 'hero,stats,services,portfolio,pricing,testimonials,sobre-nosotros,cta,contact';
$section_visibility  = isset( $visioniq_options['section_visibility'] )
    ? $visioniq_options['section_visibility']
    : array();
$sections            = array_map( 'trim', explode( ',', $section_order ) );
?>

<div id="content" class="site-content" role="main">

<?php
foreach ( $sections as $section ) :

    // Skip hidden sections
    if ( isset( $section_visibility[ $section ] ) && $section_visibility[ $section ] !== 'on' ) {
        continue;
    }

    switch ( $section ) :

        /* ────────────────────────────────────────────────────────────
         * HERO
         * ──────────────────────────────────────────────────────────── */
        case 'hero':
?>
    <section id="home" class="relative min-h-[71vh] flex items-center overflow-hidden">
        <div class="diagonal-hero bg-ink/5 w-full absolute inset-0 -z-10"></div>
        <div class="max-w-[1400px] mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-center px-6 lg:px-12 pt-14 lg:pt-12 pb-12 pb-10 lg:pb-0">
            <div class="lg:col-span-6 relative z-10">
                <div class="reveal-left">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full liquid-glass text-sm tracking-widest uppercase mb-8 text-ink/50">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        La Nueva Era Inmobiliaria 2026
                    </div>
                    <div class="block lg:hidden mb-8">
                        <div class="diagonal-hero-inner rounded-3xl overflow-hidden shadow-elegant">
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_011_111_Cuanto_Cuesta_un_Tour_Virtual_360_para_t-1.png" alt="<?php esc_attr_e( 'VISIONiQ Tour Virtual', 'visioniq' ); ?>" class="w-full h-full object-cover ken-burns">
                        </div>
                    </div>
                    <h1 class="text-4xl lg:text-5xl xl:text-5xl font-extralight tracking-tight leading-[1.05] mb-8 text-gradient">
                        Transformamos<br>propiedades<br>en Experiencias<br><span class="italic text-ink/40">Digitales.</span>
                    </h1>
                    <p class="text-lg text-ink/50 max-w-lg leading-relaxed mb-10">
                        <?php esc_html_e( 'Más visitas, más impacto y mejores resultados para servicios profesionales de tours virtuales 360°, vídeo, drone y marketing digital para el sector inmobiliario y a todo tipo de espacios.', 'visioniq' ); ?>
                    </p>
                </div>
            </div>
            <div class="hidden lg:block lg:col-span-6 relative">
                <div class="reveal-right" style="transition-delay:0.2s">
                    <div class="relative">
                        <div class="diagonal-hero-inner rounded-3xl overflow-hidden shadow-elegant">
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_011_111_Cuanto_Cuesta_un_Tour_Virtual_360_para_t-1.png" alt="<?php esc_attr_e( 'VISIONiQ Tour Virtual', 'visioniq' ); ?>" class="w-full h-full object-cover ken-burns">
                        </div>
                        <div class="absolute left-4 top-2/3 -translate-y-1/2 liquid-glass p-5 rounded-2xl shadow-lg float-label">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-ink/5 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542 7z"/></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] uppercase tracking-widest text-ink/40">Experiencia</p>
                                    <p class="text-sm font-medium text-ink">360° Inmersiva</p>
                                </div>
                            </div>
                        </div>
                        <div class="absolute top-10 right-4 liquid-glass p-4 rounded-xl shadow-lg float-label" style="animation-delay:1s">
                            <p class="text-2xl text-ink">+<span class="counter" data-target="500">0</span></p>
                            <p class="text-[10px] uppercase tracking-widest text-ink/40">Proyectos</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
            break;

        /* ────────────────────────────────────────────────────────────
         * STATS
         * ──────────────────────────────────────────────────────────── */
        case 'stats':
?>
    <section id="stats" class="pt-2 pb-10 px-6 lg:px-12 relative">
    <div class="absolute inset-0 band-subtle pointer-events-none rounded-[40px]"></div>
    <div class="max-w-[1400px] mx-auto relative">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="liquid-glass p-8 text-center reveal" style="transition-delay:0.1s">
                <p class="text-4xl lg:text-5xl font-extralight text-gradient mb-2">+<span class="counter" data-target="500">0</span></p>
                <p class="text-sm uppercase tracking-widest text-ink/40"><?php esc_html_e( 'Inmuebles Capturados', 'visioniq' ); ?></p>
            </div>
            <div class="liquid-glass p-8 text-center reveal" style="transition-delay:0.2s">
                <p class="text-4xl lg:text-5xl font-extralight text-gradient mb-2">+<span class="counter" data-target="150">0</span></p>
                <p class="text-sm uppercase tracking-widest text-ink/40"><?php esc_html_e( 'Clientes Satisfechos', 'visioniq' ); ?></p>
            </div>
            <div class="liquid-glass p-8 text-center reveal" style="transition-delay:0.3s">
                <p class="text-4xl lg:text-5xl font-extralight text-gradient mb-2">+<span class="counter" data-target="5">0</span></p>
                <p class="text-sm uppercase tracking-widest text-ink/40"><?php esc_html_e( 'Años de Experiencia', 'visioniq' ); ?></p>
            </div>
            <div class="liquid-glass p-8 text-center reveal" style="transition-delay:0.4s">
                <p class="text-4xl lg:text-5xl font-extralight text-gradient mb-2">98<span class="text-2xl">%</span></p>
                <p class="text-sm uppercase tracking-widest text-ink/40"><?php esc_html_e( 'Tasa de Satisfacción', 'visioniq' ); ?></p>
            </div>
        </div>
    </div>
    </section>
<?php
            break;

        /* ────────────────────────────────────────────────────────────
         * SERVICES GRID
         * ──────────────────────────────────────────────────────────── */
        case 'services':
?>
    <section id="servicios" class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
        <div class="text-center mb-6 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Nuestros Servicios</span>
            <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4">Soluciones Integrales</h2>
            <p class="text-ink/40 max-w-xl mx-auto">Desde tours virtuales hasta marketing digital, cubrimos todas las necesidades visuales de tu propiedad con tecnología de vanguardia y creatividad sin límites.</p>
        </div>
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
<?php
            break;

        /* ────────────────────────────────────────────────────────────
         * PORTFOLIO — Masonry Gallery
         * ──────────────────────────────────────────────────────────── */
        case 'portfolio':
?>
    <section id="portfolio" class="pt-10 pb-2 px-6 lg:px-12 relative">
    <div class="absolute inset-0 band-warm pointer-events-none"></div>
    <div class="max-w-[1400px] mx-auto relative">
        <div class="text-center mb-6 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block"><?php esc_html_e( 'Portafolio Visual', 'visioniq' ); ?></span>
            <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4"><?php esc_html_e( 'Galería Inmersiva', 'visioniq' ); ?></h2>
            <p class="text-ink/40 max-w-xl mx-auto"><?php esc_html_e( 'Cada espacio capturado con precisión milimétrica y procesado para ofrecer una experiencia visual sin precedentes.', 'visioniq' ); ?></p>
        </div>
        <div class="masonry-grid">
            <div class="masonry-item reveal-scale" style="transition-delay:0.05s">
                <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                    <div class="aspect-[4/5] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_013_113_Fotografia_Inmobiliaria_Profesional_en_M-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php esc_attr_e( 'Fotografía', 'visioniq' ); ?>"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e( 'Fotografía', 'visioniq' ); ?></p><h3 class="text-base text-ink"><?php esc_html_e( 'Piso Moderno Eixample', 'visioniq' ); ?></h3></div>
                </div>
            </div>
            <div class="masonry-item reveal-scale" style="transition-delay:0.1s">
                <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                    <div class="aspect-[3/4] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_011_111_Cuanto_Cuesta_un_Tour_Virtual_360_para_t-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php esc_attr_e( 'Tour 360', 'visioniq' ); ?>"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e( 'Tour 360°', 'visioniq' ); ?></p><h3 class="text-base text-ink"><?php esc_html_e( 'Ático Panorámico Madrid', 'visioniq' ); ?></h3></div>
                </div>
            </div>
            <div class="masonry-item reveal-scale" style="transition-delay:0.15s">
                <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                    <div class="aspect-square overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_012_112_Precio_del_Home_Staging_Virtual_en_Madri-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php esc_attr_e( 'Home Staging', 'visioniq' ); ?>"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e( 'Home Staging', 'visioniq' ); ?></p><h3 class="text-base text-ink"><?php esc_html_e( 'Chalet Reformado Pozuelo', 'visioniq' ); ?></h3></div>
                </div>
            </div>
            <div class="masonry-item reveal-scale" style="transition-delay:0.2s">
                <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                    <div class="aspect-[3/4] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_014_114_Fotografia_con_Drone_para_tu_Vivienda_en-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php esc_attr_e( 'Drone', 'visioniq' ); ?>"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e( 'Drone', 'visioniq' ); ?></p><h3 class="text-base text-ink"><?php esc_html_e( 'Villa de Lujo Marbella', 'visioniq' ); ?></h3></div>
                </div>
            </div>
            <div class="masonry-item reveal-scale" style="transition-delay:0.25s">
                <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                    <div class="aspect-[4/3] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_016_116_Planos_2D_y_3D_para_Anuncios_Inmobiliari-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php esc_attr_e( 'Planos', 'visioniq' ); ?>"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e( 'Planos', 'visioniq' ); ?></p><h3 class="text-base text-ink"><?php esc_html_e( 'Planta Alta Residencial', 'visioniq' ); ?></h3></div>
                </div>
            </div>
            <div class="masonry-item reveal-scale" style="transition-delay:0.3s">
                <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                    <div class="aspect-[3/5] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_015_115_Video_Profesional_para_Vender_tu_Piso_C-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php esc_attr_e( 'Video', 'visioniq' ); ?>"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e( 'Video', 'visioniq' ); ?></p><h3 class="text-base text-ink"><?php esc_html_e( 'Producción Cinematográfica', 'visioniq' ); ?></h3></div>
                </div>
            </div>
        </div>
    </div>
    </section>
<?php
            break;

        /* ────────────────────────────────────────────────────────────
         * PRICING — Precios
         * ──────────────────────────────────────────────────────────── */
        case 'pricing':
?>
    <section id="precios" class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
        <div class="text-center mb-6 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Precios</span>
            <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4">Tarifas Claras</h2>
            <p class="text-ink/40 max-w-xl mx-auto">Sin costes ocultos, sin sorpresas. Las propiedades con fotografía profesional se venden hasta un 32% más rápido y alcanzan precios entre un 10% y un 15% superiores.</p>
        </div>

        <!-- Pricing Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-10">
            <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.05s">
                <div class="tilt-shine"></div>
                <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Básico</p>
                <p class="text-4xl text-gradient mb-1">189€</p>
                <p class="text-sm text-ink/40 mb-6">Por inmueble</p>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>15 fotografías profesionales HDR</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Retoque fotográfico básico</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Optimización para portales</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Entrega en 48 horas</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Inmuebles hasta 120 m²</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>1 ronda de revisiones</li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full liquid-glass text-sm tracking-widest uppercase text-ink hover:bg-ink hover:text-white transition-all">Solicitar Plan Básico</a>
            </div>

            <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.1s">
                <div class="tilt-shine"></div>
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 popular-badge text-[10px] uppercase tracking-widest px-4 py-1 rounded-full">Más Popular</div>
                <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Profesional</p>
                <p class="text-4xl text-gradient mb-1">495€</p>
                <p class="text-sm text-ink/40 mb-6">Por inmueble</p>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>30 fotografías profesionales HDR</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Retoque avanzado con IA</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Tour virtual 360° (Matterport)</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>3 fotografías aéreas con drone</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Plano 2D profesional</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Entrega en 72h · 2 revisiones</li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar Plan Profesional</a>
            </div>

            <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.15s">
                <div class="tilt-shine"></div>
                <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Premium</p>
                <p class="text-4xl text-gradient mb-1">749€</p>
                <p class="text-sm text-ink/40 mb-6">Por inmueble</p>
                <ul class="space-y-3">
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>50+ fotografías HDR</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Retoque premium con IA</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Tour 360° con dollhouse view</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Video 60 seg + 8+ fotos drone 4K</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Plano 2D + 3D + Home staging 3 estancias</li>
                    <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>48h · Revisiones ilimitadas</li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full liquid-glass text-sm tracking-widest uppercase text-ink hover:bg-ink hover:text-white transition-all">Solicitar Plan Premium</a>
            </div>
        </div>
    </section>
<?php
            break;

        /* ────────────────────────────────────────────────────────────
         * TESTIMONIALS — Testimonios
         * ──────────────────────────────────────────────────────────── */
        case 'testimonials':
?>
    <section id="testimonios" class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
        <div class="text-center mb-6 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Testimonios</span>
            <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4">Lo que Dicen<br><span class="italic text-ink/40">Nuestros Clientes</span></h2>
            
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="liquid-glass p-8 card-stack-item reveal" style="transition-delay:0.05s">
                <div class="flex items-center gap-1 mb-4">
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <p class="text-base text-ink/60 leading-relaxed mb-6 italic">"Desde que trabajamos con VISIONiQ, nuestras propiedades reciben un 40% más de consultas. El tour virtual 360° ha sido un antes y un después en nuestra agencia."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-ink/10 flex items-center justify-center text-sm font-medium text-ink">MC</div>
                    <div><p class="text-sm font-medium text-ink">María Castro</p><p class="text-sm text-ink/40">Directora, Castro Inmobiliaria</p></div>
                </div>
            </div>
            <div class="liquid-glass p-8 card-stack-item reveal" style="transition-delay:0.1s">
                <div class="flex items-center gap-1 mb-4">
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <p class="text-base text-ink/60 leading-relaxed mb-6 italic">"El home staging virtual transformó completamente nuestros pisos vacíos. Ahora los compradores pueden visualizar el potencial de cada espacio. Resultados increíbles."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-ink/10 flex items-center justify-center text-sm font-medium text-ink">JR</div>
                    <div><p class="text-sm font-medium text-ink">Javier Rodríguez</p><p class="text-sm text-ink/40">CEO, Rodrígez &amp; Partners</p></div>
                </div>
            </div>
            <div class="liquid-glass p-8 card-stack-item reveal" style="transition-delay:0.15s">
                <div class="flex items-center gap-1 mb-4">
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                </div>
                <p class="text-base text-ink/60 leading-relaxed mb-6 italic">"Las fotos con drone y el video inmobiliario nos dieron una presencia premium en portales. Vendimos nuestro chalet en 3 semanas. Servicio impecable."</p>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-ink/10 flex items-center justify-center text-sm font-medium text-ink">AL</div>
                    <div><p class="text-sm font-medium text-ink">Ana López</p><p class="text-sm text-ink/40">Propietaria, Chalet Pozuelo</p></div>
                </div>
            </div>
        </div>
    </section>
<?php
            break;

        /* ────────────────────────────────────────────────────────────
         * SOBRE NOSOTROS — Summary (intro + stats + mission/vision/values)
         * ──────────────────────────────────────────────────────────── */
        case 'sobre-nosotros':
?>
    <section id="sobre-nosotros" class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
        <!-- Intro -->
        <div class="text-center mb-10 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Sobre Nosotros</span>
            <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4">Sobre <span class="italic text-ink/40">VISIONiQ</span></h2>
            <p class="text-ink/50 max-w-2xl mx-auto leading-relaxed">Transformamos la forma en que se comercializan los inmuebles en España mediante tecnología de vanguardia, creatividad visual y un compromiso inquebrantable con la excelencia. Nacimos con una visión clara: revolucionar el sector inmobiliario.</p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="liquid-glass p-8 text-center reveal" style="transition-delay:0.05s">
                <p class="text-4xl font-extralight text-gradient mb-2">+<span class="counter" data-target="500">0</span></p>
                <p class="text-sm uppercase tracking-widest text-ink/40"><?php esc_html_e( 'Inmuebles Capturados', 'visioniq' ); ?></p>
            </div>
            <div class="liquid-glass p-8 text-center reveal" style="transition-delay:0.1s">
                <p class="text-4xl font-extralight text-gradient mb-2">+<span class="counter" data-target="150">0</span></p>
                <p class="text-sm uppercase tracking-widest text-ink/40"><?php esc_html_e( 'Clientes Satisfechos', 'visioniq' ); ?></p>
            </div>
            <div class="liquid-glass p-8 text-center reveal" style="transition-delay:0.15s">
                <p class="text-4xl font-extralight text-gradient mb-2">+<span class="counter" data-target="5">0</span></p>
                <p class="text-sm uppercase tracking-widest text-ink/40"><?php esc_html_e( 'Años de Experiencia', 'visioniq' ); ?></p>
            </div>
            <div class="liquid-glass p-8 text-center reveal" style="transition-delay:0.2s">
                <p class="text-4xl font-extralight text-gradient mb-2">98<span class="text-2xl">%</span></p>
                <p class="text-sm uppercase tracking-widest text-ink/40"><?php esc_html_e( 'Tasa de Satisfacción', 'visioniq' ); ?></p>
            </div>
        </div>

        <!-- Mission, Vision, Values -->
        <div class="text-center mb-6 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Misión, Visión y Valores</span>
            <h3 class="text-3xl lg:text-4xl font-extralight text-gradient mb-4">Los Pilares que nos Guían</h3>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="liquid-glass p-8 card-stack-item reveal" style="transition-delay:0.05s">
                <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h4 class="text-xl font-medium text-ink mb-4">Nuestra Misión</h4>
                <p class="text-sm text-ink/50 leading-relaxed">Potenciar la venta y alquiler de inmuebles mediante servicios visuales de alta calidad que destacan las propiedades de nuestros clientes. Nos comprometemos a ofrecer soluciones digitales innovadoras que aumenten la visibilidad, el atractivo y el valor percibido de cada inmueble, contribuyendo directamente al éxito comercial de nuestros socios estratégicos en el sector inmobiliario.</p>
            </div>
            <div class="liquid-glass p-8 card-stack-item reveal" style="transition-delay:0.1s">
                <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h4 class="text-xl font-medium text-ink mb-4">Nuestra Visión</h4>
                <p class="text-sm text-ink/50 leading-relaxed">Ser la empresa líder en servicios de visualización y marketing digital para el sector inmobiliario en España y Europa, reconocida por la calidad excepcional de nuestros trabajos, nuestra innovación tecnológica constante y el impacto medible que generamos en los resultados de nuestros clientes. Aspiramos a establecer nuevos estándares en la presentación de propiedades.</p>
            </div>
            <div class="liquid-glass p-8 card-stack-item reveal" style="transition-delay:0.15s">
                <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-6">
                    <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <h4 class="text-xl font-medium text-ink mb-4">Nuestros Valores</h4>
                <p class="text-sm text-ink/50 leading-relaxed">La excelencia profesional es nuestro estándar. Creemos en la transparencia total, la puntualidad en cada entrega, el trato personalizado con cada cliente y la innovación continua. Cada proyecto es una oportunidad para superar expectativas y demostrar por qué cientos de profesionales del sector inmobiliario confían en VISIONiQ para sus necesidades visuales.</p>
            </div>
        </div>
    </section>
<?php
            break;

        /* ────────────────────────────────────────────────────────────
         * CTA — Presupuesto
         * ──────────────────────────────────────────────────────────── */
        case 'cta':
?>
    <section id="cta" class="py-10 px-6 lg:px-12">
        <div class="max-w-[1400px] mx-auto">
            <div class="liquid-glass rounded-3xl p-12 lg:p-16 text-center reveal relative overflow-hidden">
                <div class="absolute inset-0 band-subtle pointer-events-none"></div>
                <div class="relative z-10">
                    <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">¿Listo para empezar?</span>
                    <h2 class="text-2xl lg:text-4xl font-extralight text-gradient mb-4">Solicita tu presupuesto gratis</h2>
                    <p class="text-ink/50 max-w-md mx-auto mb-8">Sin compromiso. Te respondemos en menos de 2 horas.</p>
                    <a href="<?php echo esc_url( home_url( '/presupuesto/' ) ); ?>" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">
                        Pedir presupuesto
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
<?php
            break;

        /* ────────────────────────────────────────────────────────────
         * CONTACT — Contacto (form + info + service zones)
         * ──────────────────────────────────────────────────────────── */
        case 'contact':
?>
    <section id="contacto" class="py-10 px-6 lg:px-12 max-w-[1200px] mx-auto">
        <div class="text-center mb-6 reveal">
            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Contacto</span>
            <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4">Cuéntanos<br><span class="italic text-ink/40">tu Proyecto</span></h2>
            <p class="text-ink/40 max-w-lg mx-auto">Solicita un presupuesto gratuito y descubre cómo nuestros servicios pueden ayudar a vender o alquilar tus inmuebles más rápido.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            <!-- Contact Form -->
            <div class="liquid-glass p-8 lg:p-10 reveal">
                <h3 class="text-lg font-medium text-ink mb-6">Solicitar Presupuesto</h3>
                <?php echo visioniq_get_form_feedback_html('contact'); ?>
                <form class="space-y-5" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-visioniq-form="contact">
                    <input type="hidden" name="action" value="visioniq_submit_form">
                    <input type="hidden" name="visioniq_form_type" value="contact">
                    <?php wp_nonce_field('visioniq_submit_form', 'visioniq_form_nonce'); ?>
                    <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                        <label for="visioniq_hp_home_contact">No rellenar</label>
                        <input type="text" id="visioniq_hp_home_contact" name="visioniq_website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="hidden rounded-2xl px-4 py-3 text-sm mb-4" data-form-feedback></div>
                    <div>
                        <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Nombre completo</label>
                        <input type="text" name="contact_name" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="Tu nombre" required>
                    </div>
                    <div>
                        <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Email</label>
                        <input type="email" name="contact_email" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="tu@email.com" required>
                    </div>
                    <div>
                        <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Teléfono</label>
                        <input type="tel" name="contact_phone" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="+34 600 000 000">
                    </div>
                    <div>
                        <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Servicio de interés</label>
                        <select name="contact_service" class="glass-input w-full px-5 py-3 text-sm text-ink/60">
                            <option value="">Selecciona un servicio</option>
                            <option value="tour-virtual-360">Tour Virtual 360°</option>
                            <option value="home-staging-virtual">Home Staging Virtual</option>
                            <option value="fotografia-inmobiliaria">Fotografía Inmobiliaria</option>
                            <option value="retoque-fotografico-ia">Retoque Fotográfico IA</option>
                            <option value="fotografia-video-drone">Fotografía/Video Drone</option>
                            <option value="planos-2d-3d">Planos 2D/3D</option>
                            <option value="video-inmobiliario">Video Inmobiliario</option>
                            <option value="marketing-inmobiliario-digital">Marketing Inmobiliario Digital</option>
                            <option value="pack-completo">Pack Completo</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Mensaje</label>
                        <textarea name="contact_message" class="glass-input w-full px-5 py-3 text-sm text-ink h-32 resize-none" placeholder="Cuéntanos sobre tu propiedad y necesidades..." required></textarea>
                    </div>
                    <button type="submit" class="w-full px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all shadow-lg">Enviar Solicitud</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="space-y-6 reveal" style="transition-delay:0.2s">
                <div class="liquid-glass p-6 card-stack-item">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center">
                            <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Email</p>
                            <p class="text-sm font-medium text-ink">info@visioniq.es</p>
                        </div>
                    </div>
                </div>
                <div class="liquid-glass p-6 card-stack-item">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center">
                            <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Teléfono</p>
                            <p class="text-sm font-medium text-ink">+34 910 000 000</p>
                        </div>
                    </div>
                </div>
                <div class="liquid-glass p-6 card-stack-item">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center">
                            <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Ubicación</p>
                            <p class="text-sm font-medium text-ink">Madrid, España</p>
                            <p class="text-sm text-ink/40 mt-1">Cobertura en toda España</p>
                        </div>
                    </div>
                </div>
                <div class="liquid-glass p-6 card-stack-item">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center">
                            <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Horario</p>
                            <p class="text-sm font-medium text-ink">Lunes a Viernes: 9:00 - 19:00</p>
                            <p class="text-sm text-ink/40 mt-1">Respuesta en menos de 24h</p>
                        </div>
                    </div>
                </div>
                <!-- Zonas -->
                <div class="liquid-glass p-6">
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-3">Zonas de servicio</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-sm px-3 py-1 rounded-full bg-ink/5 text-ink/50">Madrid Centro</span>
                        <span class="text-sm px-3 py-1 rounded-full bg-ink/5 text-ink/50">Salamanca / Chamberí</span>
                        <span class="text-sm px-3 py-1 rounded-full bg-ink/5 text-ink/50">Pozuelo / Majadahonda</span>
                        <span class="text-sm px-3 py-1 rounded-full bg-ink/5 text-ink/50">La Moraleja / Alcobendas</span>
                        <span class="text-sm px-3 py-1 rounded-full bg-ink/5 text-ink/50">Boadilla / Villaviciosa</span>
                        <span class="text-sm px-3 py-1 rounded-full popular-badge text-[10px]">Toda España</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
            break;

    endswitch; // end switch
endforeach;   // end foreach sections
?>

</div>

<?php get_footer(); ?>
