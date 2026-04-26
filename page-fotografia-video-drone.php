<?php
/**
 * Template Name: Fotografía/Video Drone
 * Description: Página de servicio Fotografía y Video con Drone para VISIONiQ. Incluye hero, descripción, características, precios, FAQ y CTA.
 */
get_header();
?>

<!-- Decorative shapes -->
<div class="geo-shape geo-shape-1" style="top:10%;left:5%;width:80px;height:80px;border:2px solid rgba(26,31,46,0.06);border-radius:12px;transform:rotate(45deg)"></div>
<div class="geo-shape geo-shape-2" style="top:30%;right:8%;width:60px;height:60px;border:2px solid rgba(26,31,46,0.05);border-radius:50%"></div>
<div class="geo-shape geo-shape-3" style="bottom:20%;left:12%;width:50px;height:50px;border:2px solid rgba(26,31,46,0.04);clip-path:polygon(50% 0%,100% 100%,0% 100%)"></div>
<div class="geo-shape geo-shape-1" style="bottom:35%;right:15%;width:40px;height:40px;border:2px solid rgba(26,31,46,0.05);border-radius:8px;animation-delay:-5s"></div>

<div id="content" class="site-content" role="main" <?php post_class(); ?>>
    <section id="fotografia-video-drone" class="pt-8 lg:pt-16">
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
                            Fotografía<br><span class="italic text-ink/40">Perspectivas aéreas </span>
                        </h1>
                        <p class="text-lg text-ink/50 max-w-lg leading-relaxed mb-4">Perspectivas aéreas espectaculares</p>
                        <div class="flex items-center gap-4 flex-wrap">
                            <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all shadow-lg magnetic-hover budget-cta-btn">Solicitar Presupuesto</a>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-6 relative order-1 lg:order-2">
                    <div class="reveal-right" style="transition-delay:0.2s">
                        <div class="diagonal-hero-inner rounded-3xl overflow-hidden shadow-elegant">
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_014_114_Fotografia_con_Drone_para_tu_Vivienda_en-1.png" alt="Fotografía y Video con Drone" class="w-full h-auto object-cover parallax-img">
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
                    <p class="text-ink/60 leading-relaxed mb-8">Las imágenes aéreas aportan una dimensión única a cualquier propiedad. Con nuestros drones de última generación capturamos vistas panorámicas impresionantes que muestran el entorno completo, la ubicación privilegiada y las características exteriores que no se aprecian desde el suelo. Nuestros pilotos cuentan con licencia ENAC/EASA y seguro de responsabilidad civil completo. Operamos con drones equipados con cámaras de 4K y estabilización gimbal de 3 ejes para garantizar tomas suaves y nítidas en cualquier condición. Ideal para fincas, propiedades con terreno, chalets, urbanizaciones y proyectos inmobiliarios en promoción. Las tomas aéreas aportan prestigio y contexto que marcan la diferencia en cualquier campaña de marketing inmobiliario.</p>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="inline-flex items-center gap-2 text-sm text-ink hover:text-ink/70 transition-colors uppercase tracking-widest border-b border-ink/30 pb-1">
                        Solicitar Presupuesto <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                <div class="reveal" style="transition-delay:0.2s">
                    <h3 class="text-xl text-gradient mb-6">¿Qué incluye?</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.05s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Fotos aéreas en alta resolución (20MP)</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.1s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Video 4K a 60fps con estabilización</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.15s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Pilotos con licencia EASA</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.2s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Seguro de responsabilidad civil incluido</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.25s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Edición y color grading profesional</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.3s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Cumplimiento normativo aéreo garantizado</p>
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
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Fotos Aéreas</p>
                    <p class="text-3xl text-gradient mb-1">200€</p>
                    <p class="text-sm text-ink/40 mb-6">Por sesión</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Hasta 15 fotos aéreas editadas</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Vistas cenitales y panorámicas</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Entrega en 48h</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar</a>
                </div>
                <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.2s">
                    <div class="tilt-shine"></div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Video Aéreo</p>
                    <p class="text-3xl text-gradient mb-1">350€</p>
                    <p class="text-sm text-ink/40 mb-6">Por sesión</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Video 4K editado (1-2 min)</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Transiciones y color grading</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Música con licencia</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar</a>
                </div>
                <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.3s">
                    <div class="tilt-shine"></div>
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 popular-badge text-[10px] uppercase tracking-widest px-4 py-1 rounded-full">Más Popular</div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Combo Foto + Video</p>
                    <p class="text-3xl text-gradient mb-1">450€</p>
                    <p class="text-sm text-ink/40 mb-6">Por sesión</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Fotos + Video completo</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Ahorro del 20% frente a separado</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Todas las entregas en 72h</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar</a>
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
                    <span class="text-sm font-medium text-ink pr-4">¿Es legal volar un drone en cualquier zona?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">Nuestros pilotos verifican la zona de vuelo antes de cada operación y cumplen con la normativa EASA. Si hay restricciones, te informamos y buscamos alternativas viables.</p>
                </div>
            </div>
            <div class="accordion-item liquid-glass-solid mb-3 reveal" style="transition-delay:0.1s">
                <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                    <span class="text-sm font-medium text-ink pr-4">¿Qué pasa si hay mal tiempo?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">La seguridad es nuestra prioridad. Si las condiciones meteorológicas no son adecuadas, reprogramamos la sesión sin coste adicional.</p>
                </div>
            </div>
            <div class="accordion-item liquid-glass-solid mb-3 reveal" style="transition-delay:0.15s">
                <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                    <span class="text-sm font-medium text-ink pr-4">¿Puedo pedir un recorrido 3D con drone?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">Sí, ofrecemos modelos fotogramétricos y mapas 3D del terreno como servicio complementario. Consúltanos para un presupuesto personalizado.</p>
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
