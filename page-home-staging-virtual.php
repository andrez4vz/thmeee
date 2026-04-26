<?php
/**
 * Template Name: Home Staging Virtual
 * Description: Página de servicio Home Staging Virtual para VISIONiQ. Incluye hero, descripción, características, before/after sliders, precios, FAQ y CTA.
 */
get_header();
?>

<!-- Decorative shapes -->
<div class="geo-shape geo-shape-1" style="top:10%;left:5%;width:80px;height:80px;border:2px solid rgba(26,31,46,0.06);border-radius:12px;transform:rotate(45deg)"></div>
<div class="geo-shape geo-shape-2" style="top:30%;right:8%;width:60px;height:60px;border:2px solid rgba(26,31,46,0.05);border-radius:50%"></div>
<div class="geo-shape geo-shape-3" style="bottom:20%;left:12%;width:50px;height:50px;border:2px solid rgba(26,31,46,0.04);clip-path:polygon(50% 0%,100% 100%,0% 100%)"></div>
<div class="geo-shape geo-shape-1" style="bottom:35%;right:15%;width:40px;height:40px;border:2px solid rgba(26,31,46,0.05);border-radius:8px;animation-delay:-5s"></div>

<div id="content" class="site-content" role="main" <?php post_class(); ?>>
    <section id="home-staging-virtual" class="pt-8 lg:pt-16">
        <!-- Hero -->
        <div class="relative min-h-[55vh] flex items-center overflow-hidden">
            <div class="diagonal-hero bg-ink/[0.03] w-full absolute inset-0 -z-10"></div>
            <div class="max-w-[1400px] mx-auto w-full grid grid-cols-1 lg:grid-cols-12 gap-8 items-center px-6 lg:px-12 py-10 lg:py-10 mb-[10px]">
                <div class="lg:col-span-6 relative z-10 order-2 lg:order-1">
                    <div class="reveal-left">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full liquid-glass text-sm tracking-widest uppercase mb-6 text-ink/50">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            Servicio Profesional
                        </div>
                        <h1 class="text-4xl lg:text-6xl xl:text-7xl font-extralight tracking-tight leading-[1.05] mb-6 text-gradient">
                            Home Staging Virtual<br><span class="italic text-ink/40">Transforma espacios </span>
                        </h1>
                        <p class="text-lg text-ink/50 max-w-lg leading-relaxed mb-4">Transforma espacios vacíos en hogares irresistibles</p>
                        <div class="flex items-center gap-4 flex-wrap">
                            <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all shadow-lg magnetic-hover budget-cta-btn">Solicitar Presupuesto</a>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-6 relative order-1 lg:order-2">
                    <div class="reveal-right" style="transition-delay:0.2s">
                        <div class="diagonal-hero-inner rounded-3xl overflow-hidden shadow-elegant">
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_012_112_Precio_del_Home_Staging_Virtual_en_Madri-1.png" alt="Home Staging Virtual" class="w-full h-auto object-cover parallax-img">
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
                    <p class="text-ink/60 leading-relaxed mb-8">El Home Staging Virtual permite transformar espacios vacíos, anticuados o poco atractivos en ambientes modernos y acogedores sin necesidad de mover un solo mueble. Mediante técnicas avanzadas de diseño digital, añadimos mobiliario, decoración, texturas e iluminación que realzan el potencial de cada estancia. Este servicio es ideal para propiedades vacías, reformas incompletas o simplemente para dar un toque contemporáneo que conecte emocionalmente con los compradores. Los estudios demuestran que el staging virtual puede aumentar el perceived value de una propiedad hasta un 20%. Ofrecemos diferentes estilos decorativos: nórdico, industrial, clásico, moderno minimalista, mediterráneo y más. Cada imagen se trabaja individualmente con atención al detalle, respetando las proporciones y la arquitectura original del espacio.</p>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="inline-flex items-center gap-2 text-sm text-ink hover:text-ink/70 transition-colors uppercase tracking-widest border-b border-ink/30 pb-1">
                        Solicitar Presupuesto <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
                <div class="reveal" style="transition-delay:0.2s">
                    <h3 class="text-xl text-gradient mb-6">¿Qué incluye?</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.05s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Varios estilos decorativos disponibles</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.1s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Mobiliario y decoración fotorrealistas</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.15s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Respeto por proporciones reales</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.2s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Múltiples propuestas por estancia</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.25s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Entrega en 48-72 horas</p>
                        </div>
                        <div class="flex items-start gap-3 reveal" style="transition-delay:0.3s">
                            <div class="w-6 h-6 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><svg class="w-3.5 h-3.5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></div>
                            <p class="text-base text-ink/60 font-light">Revisiones incluidas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Before/After Slider -->
        <div class="py-10 px-6 lg:px-12 max-w-[1000px] mx-auto">
            <div class="text-center mb-12 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Antes y Después</span>
                <h2 class="text-2xl lg:text-3xl font-extralight text-gradient mb-4">Transformación Visual</h2>
            </div>
            <div class="liquid-glass p-4 reveal">
                <div class="ba-slider-container aspect-video" data-ba-slider>
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_012_112_Precio_del_Home_Staging_Virtual_en_Madri-1.png" alt="Antes" class="w-full h-full object-cover ken-burns">
                    <img src="https://visioniq.es/wp-content/uploads/2026/04/item_013_113_Fotografia_Inmobiliaria_Profesional_en_M-1.png" alt="Después" class="ba-after-img object-cover" style="clip-path:inset(0 50% 0 0)">
                    <div class="ba-divider" style="left:50%"></div>
                    <div class="ba-handle" style="left:50%">
                        <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Before/After Sliders - Home Staging Virtual -->
        <div class="py-10 px-6 lg:px-12 max-w-[1200px] mx-auto">
            <div class="text-center mb-12 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Transformaciones</span>
                <h2 class="text-2xl lg:text-3xl font-extralight text-gradient mb-4">Antes y Después</h2>
                <p class="text-ink/40 max-w-lg mx-auto text-sm">Mueve el cursor sobre las imágenes para ver la transformación completa del espacio.</p>
            </div>
            <div class="space-y-8">
                <div class="liquid-glass p-4 reveal-scale" style="transition-delay:0.1s">
                    <div class="ba-slider-container aspect-video" data-ba-mouse>
                        <img src="https://visioniq.es/wp-content/uploads/2026/04/item_012_112_Precio_del_Home_Staging_Virtual_en_Madri-1.png" alt="Salón antes" class="w-full h-full object-cover">
                        <img src="https://visioniq.es/wp-content/uploads/2026/04/item_013_113_Fotografia_Inmobiliaria_Profesional_en_M-1.png" alt="Salón después" class="ba-after-img object-cover" style="clip-path:inset(0 50% 0 0)">
                        <div class="ba-divider" style="left:50%"></div>
                        <div class="ba-handle" style="left:50%"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18M17 8l4 4m0 0l-4 4m4-4H3"/></svg></div>
                        <span class="ba-label ba-label-before">Antes</span>
                        <span class="ba-label ba-label-after">Después</span>
                    </div>
                    <p class="text-center text-sm text-ink/40 mt-3 uppercase tracking-widest">Salón Principal — Estilo Nórdico</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="liquid-glass p-4 reveal-scale" style="transition-delay:0.2s">
                        <div class="ba-slider-container aspect-[4/3]" data-ba-mouse>
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_016_116_Planos_2D_y_3D_para_Anuncios_Inmobiliari-1.png" alt="Cocina antes" class="w-full h-full object-cover">
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_015_115_Video_Profesional_para_Vender_tu_Piso_C-1.png" alt="Cocina después" class="ba-after-img object-cover" style="clip-path:inset(0 50% 0 0)">
                            <div class="ba-divider" style="left:50%"></div>
                            <div class="ba-handle" style="left:50%"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18M17 8l4 4m0 0l-4 4m4-4H3"/></svg></div>
                            <span class="ba-label ba-label-before">Antes</span>
                            <span class="ba-label ba-label-after">Después</span>
                        </div>
                        <p class="text-center text-sm text-ink/40 mt-3 uppercase tracking-widest">Cocina — Estilo Contemporáneo</p>
                    </div>
                    <div class="liquid-glass p-4 reveal-scale" style="transition-delay:0.3s">
                        <div class="ba-slider-container aspect-[4/3]" data-ba-mouse>
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_010_110_Retocar_Fotos_de_Pisos_con_IA_Legal_o_E-1.png" alt="Dormitorio antes" class="w-full h-full object-cover">
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_014_114_Fotografia_con_Drone_para_tu_Vivienda_en-1.png" alt="Dormitorio después" class="ba-after-img object-cover" style="clip-path:inset(0 50% 0 0)">
                            <div class="ba-divider" style="left:50%"></div>
                            <div class="ba-handle" style="left:50%"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18M17 8l4 4m0 0l-4 4m4-4H3"/></svg></div>
                            <span class="ba-label ba-label-before">Antes</span>
                            <span class="ba-label ba-label-after">Después</span>
                        </div>
                        <p class="text-center text-sm text-ink/40 mt-3 uppercase tracking-widest">Dormitorio — Estilo Minimalista</p>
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
                    <p class="text-3xl text-gradient mb-1">80€</p>
                    <p class="text-sm text-ink/40 mb-6">Por imagen</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>1 estilo decorativo</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Hasta 5 imágenes</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>1 revisión por imagen</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar</a>
                </div>
                <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.2s">
                    <div class="tilt-shine"></div>
                    <div class="absolute -top-3 left-1/2 -translate-x-1/2 popular-badge text-[10px] uppercase tracking-widest px-4 py-1 rounded-full">Más Popular</div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Profesional</p>
                    <p class="text-3xl text-gradient mb-1">65€/img</p>
                    <p class="text-sm text-ink/40 mb-6">Hasta 15 imágenes</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>2 estilos decorativos</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Hasta 15 imágenes</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>2 revisiones por imagen</li>
                    </ul>
                    <a href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>" class="mt-6 block text-center px-6 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all">Solicitar</a>
                </div>
                <div class="liquid-glass p-8 card-stack-item gradient-border-card tilt-card relative reveal" style="transition-delay:0.3s">
                    <div class="tilt-shine"></div>
                    <p class="text-sm uppercase tracking-widest text-ink/40 mb-2">Premium</p>
                    <p class="text-3xl text-gradient mb-1">50€/img</p>
                    <p class="text-sm text-ink/40 mb-6">Más de 15 imágenes</p>
                    <ul class="space-y-3">
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>3+ estilos decorativos</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Más de 15 imágenes</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Revisiones ilimitadas</li>
                        <li class="flex items-center gap-2 text-base text-ink/60 font-light"><svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>Prioridad en entrega</li>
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
                    <span class="text-sm font-medium text-ink pr-4">¿Necesito fotos profesionales para el staging virtual?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">No necesariamente. Podemos trabajar con fotografías existentes aunque, para mejores resultados, recomendamos usar imágenes con buena resolución y sin distorsión excesiva.</p>
                </div>
            </div>
            <div class="accordion-item liquid-glass-solid mb-3 reveal" style="transition-delay:0.1s">
                <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                    <span class="text-sm font-medium text-ink pr-4">¿Puedo elegir el estilo de decoración?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">Por supuesto. Disponemos de múltiples estilos (nórdico, industrial, clásico, mediterráneo, minimalista…) y también podemos adaptarnos a un brief personalizado.</p>
                </div>
            </div>
            <div class="accordion-item liquid-glass-solid mb-3 reveal" style="transition-delay:0.15s">
                <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                    <span class="text-sm font-medium text-ink pr-4">¿Cuántas revisiones incluye?</span>
                    <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                </button>
                <div class="accordion-content px-5">
                    <p class="text-sm text-ink/50 pb-5">Depende del plan elegido. El plan Básico incluye 1 revisión, Profesional 2 y Premium revisiones ilimitadas hasta tu total satisfacción.</p>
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
