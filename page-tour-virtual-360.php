<?php
/**
 * Template Name: Tour Virtual 360°
 * Description: Página de servicio Tour Virtual 360° para VISIONiQ. Incluye hero, descripción, características, precios, beneficios, proceso, casos de éxito, FAQ y CTA.
 */
get_header();
?>

<!-- Decorative shapes -->
<div class="geo-shape geo-shape-1" style="top:10%;left:5%;width:80px;height:80px;border:2px solid rgba(26,31,46,0.06);border-radius:12px;transform:rotate(45deg)"></div>
<div class="geo-shape geo-shape-2" style="top:30%;right:8%;width:60px;height:60px;border:2px solid rgba(26,31,46,0.05);border-radius:50%"></div>
<div class="geo-shape geo-shape-3" style="bottom:20%;left:12%;width:50px;height:50px;border:2px solid rgba(26,31,46,0.04);clip-path:polygon(50% 0%,100% 100%,0% 100%)"></div>
<div class="geo-shape geo-shape-1" style="bottom:35%;right:15%;width:40px;height:40px;border:2px solid rgba(26,31,46,0.05);border-radius:8px;animation-delay:-5s"></div>

<div id="content" class="site-content" role="main" <?php post_class(); ?>>
    <section id="tour-virtual-360" class="pt-8 lg:pt-16">
        <!-- Hero -->
        <div class="relative min-h-[55vh] flex items-center overflow-hidden">
            <div class="diagonal-hero bg-ink/[0.03] w-full absolute inset-0 -z-10"></div>
            <div class="max-w-[1400px] mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-center px-6 lg:px-12 py-10 lg:py-0 mb-[10px]">
                <div class="lg:col-span-6 relative z-10 order-2 lg:order-1">
                    <div class="reveal-left">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full liquid-glass text-sm tracking-widest uppercase mb-6 text-ink/50">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Servicio Profesional
                        </div>
                        <h1 class="text-4xl lg:text-6xl xl:text-7xl font-extralight tracking-tight leading-[1.05] mb-6 text-gradient">
                            Tour Virtual 360°<br><span class="italic text-ink/40">Inmersiones virtuales</span>
                        </h1>
                        <p class="text-lg text-ink/50 max-w-lg leading-relaxed mb-4">Inmersiones virtuales que enamoran</p>
                        <div class="flex items-center gap-4 flex-wrap">
                            <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all shadow-lg magnetic-hover budget-cta-btn">Solicitar Presupuesto</a>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-6 relative order-1 lg:order-2">
                    <div class="reveal-right" style="transition-delay:0.2s">
                        <div class="diagonal-hero-inner rounded-3xl overflow-hidden shadow-elegant">
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_011_111_Cuanto_Cuesta_un_Tour_Virtual_360_para_t-1.png" alt="Tour Virtual 360°" class="w-full h-auto object-cover parallax-img">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description + Features -->
        <div class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                <div class="reveal">
                    <h2 class="text-3xl lg:text-4xl text-gradient mb-6">Sobre este Servicio</h2>
                    <p class="text-ink/60 leading-relaxed mb-8">Los tours virtuales 360° permiten a los compradores potenciales explorar cada rincón de una propiedad desde cualquier dispositivo, en cualquier momento del día. Es como una visita presencial sin moverse de casa, lo que multiplica el alcance de tu anuncio. Nuestra tecnología captura espacios completos con cámaras 360° de ultra alta resolución. El resultado es una experiencia inmersiva y fluida, con navegación intuitiva, puntos de información interactivos y compatibilidad con gafas de realidad virtual. Los tours virtuales aumentan hasta un 300% la interacción en los portales inmobiliarios y reducen el tiempo de venta al filtrar solo a compradores realmente interesados que ya han explorado la propiedad a fondo. Integramos el tour en tu web, en portales como Idealista, Fotocasa o Rightmove, y lo compartimos mediante un enlace directo o código QR para maximizar su difusión.</p>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="inline-flex items-center gap-2 text-sm text-ink hover:text-ink/70 transition-colors uppercase tracking-widest border-b border-ink/30 pb-1">
                        Solicitar Presupuesto <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                <div class="reveal" style="transition-delay:0.2s">
                    <h3 class="text-xl text-gradient mb-6">¿Qué incluye?</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.05s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-base text-ink/60 font-light">Captura 360° de ultra alta resolución</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.1s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-base text-ink/60 font-light">Navegación fluida e intuitiva</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.15s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-base text-ink/60 font-light">Puntos de información interactivos</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.2s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-base text-ink/60 font-light">Compatible con gafas de realidad virtual</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.25s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-base text-ink/60 font-light">Integración en portales inmobiliarios</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.3s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-base text-ink/60 font-light">Enlace compartible y código QR</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Plans -->
        <div class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Planes y Precios</span>
                <h2 class="text-3xl lg:text-4xl font-extralight text-gradient mb-4">Elige tu Plan</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.1s">
                    <div class="tilt-shine"></div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Básico</p>
                    <p class="text-3xl text-gradient mb-1">150€</p>
                    <p class="text-sm text-ink/40 mb-6">Por inmueble</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Hasta 10 puntos 360°</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Navegación básica</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Enlace compartible</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar</a>
                </div>
                <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.2s">
                    <div class="tilt-shine"></div>
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 popular-badge text-[10px] uppercase tracking-widest px-4 py-1 rounded-full">Más Popular</div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Profesional</p>
                    <p class="text-3xl text-gradient mb-1">250€</p>
                    <p class="text-sm text-ink/40 mb-6">Por inmueble</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Hasta 20 puntos 360°</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Puntos de información interactivos</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Etiquetas multimedia</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Integración web + portales</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar</a>
                </div>
                <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.3s">
                    <div class="tilt-shine"></div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Premium</p>
                    <p class="text-3xl text-gradient mb-1">400€</p>
                    <p class="text-sm text-ink/40 mb-6">Por inmueble</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Puntos 360° ilimitados</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Floor plan integrado</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Audio narrado</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Compatible con Meta Quest / VR</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Estadísticas de visualización</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar</a>
                </div>
            </div>
        </div>

        <!-- Beneficios -->
        <div class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Ventajas</span>
                <h2 class="text-3xl lg:text-4xl font-extralight text-gradient mb-4">Beneficios Clave</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="liquid-glass p-6 card-stack-item reveal" style="transition-delay:0.1s">
                    <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-base font-medium text-ink mb-2">Aumenta un 300% la Interacción</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Los anuncios con tour virtual reciben hasta 3 veces más clics y visitas en portales inmobiliarios.</p>
                </div>
                <div class="liquid-glass p-6 card-stack-item reveal" style="transition-delay:0.2s">
                    <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-base font-medium text-ink mb-2">Reduce el Tiempo de Venta</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Al filtrar compradores realmente interesados, la venta se acelera hasta un 50% comparado con métodos tradicionales.</p>
                </div>
                <div class="liquid-glass p-6 card-stack-item reveal" style="transition-delay:0.3s">
                    <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/></svg>
                    </div>
                    <h3 class="text-base font-medium text-ink mb-2">Llega a Compradores Internacionales</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Buyers de fuera de España pueden visitar la propiedad sin desplazarse, ampliando enormemente el mercado potencial.</p>
                </div>
                <div class="liquid-glass p-6 card-stack-item reveal" style="transition-delay:0.4s">
                    <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-base font-medium text-ink mb-2">Disponible 24/7</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Tu propiedad siempre está abierta a visitas virtuales, sin horarios ni necesidad de coordinación.</p>
                </div>
                <div class="liquid-glass p-6 card-stack-item reveal" style="transition-delay:0.5s">
                    <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-base font-medium text-ink mb-2">Compatible con VR</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Experiencia inmersiva con gafas de realidad virtual: Meta Quest, HTC Vive y más.</p>
                </div>
                <div class="liquid-glass p-6 card-stack-item reveal" style="transition-delay:0.6s">
                    <div class="w-12 h-12 rounded-xl bg-ink/5 flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                    </div>
                    <h3 class="text-base font-medium text-ink mb-2">Integración Universal</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Inserta el tour en Idealista, Fotocasa, tu web o compártelo con un enlace directo y código QR.</p>
                </div>
            </div>
        </div>

        <!-- Proceso de Trabajo -->
        <div class="py-10 px-6 lg:px-12 max-w-[1000px] mx-auto">
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Metodología</span>
                <h2 class="text-3xl lg:text-4xl font-extralight text-gradient mb-4">Proceso de Trabajo</h2>
            </div>
            <div class="space-y-8">
                <div class="flex gap-6 items-start reveal" style="transition-delay:0.1s">
                    <div class="w-12 h-12 rounded-full liquid-glass flex items-center justify-center flex-shrink-0 text-sm font-medium text-ink">1</div>
                    <div>
                        <h3 class="text-base font-medium text-ink mb-1">Análisis de la Propiedad</h3>
                        <p class="text-sm text-ink/40 leading-relaxed">Evaluamos el inmueble para planificar los puntos de captura 360° óptimos y definir la narrativa del recorrido virtual.</p>
                    </div>
                </div>
                <div class="flex gap-6 items-start reveal" style="transition-delay:0.2s">
                    <div class="w-12 h-12 rounded-full liquid-glass flex items-center justify-center flex-shrink-0 text-sm font-medium text-ink">2</div>
                    <div>
                        <h3 class="text-base font-medium text-ink mb-1">Captura 360° Profesional</h3>
                        <p class="text-sm text-ink/40 leading-relaxed">Nuestro equipo se desplaza con cámaras de ultra alta resolución y captura cada estancia con múltiples puntos de vista.</p>
                    </div>
                </div>
                <div class="flex gap-6 items-start reveal" style="transition-delay:0.3s">
                    <div class="w-12 h-12 rounded-full liquid-glass flex items-center justify-center flex-shrink-0 text-sm font-medium text-ink">3</div>
                    <div>
                        <h3 class="text-base font-medium text-ink mb-1">Procesamiento y Edición</h3>
                        <p class="text-sm text-ink/40 leading-relaxed">Empalmamos los puntos, añadimos información interactiva, hotspots, etiquetas multimedia y floor plans integrados.</p>
                    </div>
                </div>
                <div class="flex gap-6 items-start reveal" style="transition-delay:0.4s">
                    <div class="w-12 h-12 rounded-full liquid-glass flex items-center justify-center flex-shrink-0 text-sm font-medium text-ink">4</div>
                    <div>
                        <h3 class="text-base font-medium text-ink mb-1">Publicación y Entrega</h3>
                        <p class="text-sm text-ink/40 leading-relaxed">Integramos el tour en tu web, portales inmobiliarios y te proporcionamos enlace directo y código QR para máxima difusión.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Casos de Éxito -->
        <div class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Resultados</span>
                <h2 class="text-3xl lg:text-4xl font-extralight text-gradient mb-4">Casos de Éxito</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="liquid-glass rounded-2xl overflow-hidden group reveal-scale" style="transition-delay:0.1s">
                    <div class="aspect-[4/3] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_011_111_Cuanto_Cuesta_un_Tour_Virtual_360_para_t-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Caso de éxito"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Proyecto #1</p><p class="text-sm font-medium text-ink">Resultado comprobado</p></div>
                </div>
                <div class="liquid-glass rounded-2xl overflow-hidden group reveal-scale" style="transition-delay:0.2s">
                    <div class="aspect-[4/3] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_013_113_Fotografia_Inmobiliaria_Profesional_en_M-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Caso de éxito"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Proyecto #2</p><p class="text-sm font-medium text-ink">Resultado comprobado</p></div>
                </div>
                <div class="liquid-glass rounded-2xl overflow-hidden group reveal-scale" style="transition-delay:0.3s">
                    <div class="aspect-[4/3] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_012_112_Precio_del_Home_Staging_Virtual_en_Madri-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Caso de éxito"></div>
                    <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Proyecto #3</p><p class="text-sm font-medium text-ink">Resultado comprobado</p></div>
                </div>
            </div>
        </div>

        <!-- FAQ -->
        <div class="py-10 px-6 lg:px-12 max-w-[900px] mx-auto">
            <div class="text-center mb-12 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Preguntas Frecuentes</span>
                <h2 class="text-2xl lg:text-3xl font-extralight text-gradient">¿Tienes Dudas?</h2>
            </div>
            <div class="accordion-item liquid-glass-solid mb-3 reveal" style="transition-delay:0.05s">
                <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                    <span class="text-sm font-medium text-ink pr-4">¿Funciona en móviles?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">Sí, nuestros tours son completamente responsive. Se visualizan perfectamente en smartphones, tablets y ordenadores de escritorio.</p>
                </div>
            </div>
            <div class="accordion-item liquid-glass-solid mb-3 reveal" style="transition-delay:0.1s">
                <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                    <span class="text-sm font-medium text-ink pr-4">¿Cuánto tiempo tarda en estar listo?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">El tour virtual se procesa y publica en un plazo de 24 a 72 horas tras la captura, dependiendo de la complejidad del inmueble.</p>
                </div>
            </div>
            <div class="accordion-item liquid-glass-solid mb-3 reveal" style="transition-delay:0.15s">
                <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                    <span class="text-sm font-medium text-ink pr-4">¿Puedo integrarlo en Idealista o Fotocasa?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">Sí, nuestros tours son compatibles con los principales portales inmobiliarios del mercado. Te proporcionamos el código de inserción y el enlace directo.</p>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="py-10 px-6 lg:px-12 max-w-[900px] mx-auto text-center reveal">
            <div class="liquid-glass p-12">
                <h2 class="text-2xl lg:text-3xl text-gradient mb-4">¿Listo para empezar?</h2>
                <p class="text-ink/50 mb-8">Cuéntanos tu proyecto y te prepararemos una propuesta personalizada sin compromiso.</p>
                <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all shadow-lg magnetic-hover budget-cta-btn">Solicitar Presupuesto</a>
            </div>
        </div>
    </section>
</div>

<?php get_footer(); ?>
