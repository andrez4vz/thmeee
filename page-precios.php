<?php
/**
 * Template Name: Precios
 * Description: Página de precios con planes y tabla de servicios individuales
 */
get_header();
?>

<div id="content" class="site-content" role="main">

<!-- ==================== PRECIOS ==================== -->
<section id="precios" class="pt-8 lg:pt-16">
        <div class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Precios</span>
                <h1 class="text-4xl lg:text-6xl font-extralight text-gradient mb-4">Tarifas Claras</h1>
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

            <!-- Individual Services Table -->
            <div class="mt-20 reveal">
                <h3 class="text-xl text-gradient mb-8 text-center">Servicios Individuales</h3>
                <div class="liquid-glass overflow-hidden">
                    <div class="grid grid-cols-3 p-4 border-b border-ink/5 text-sm uppercase tracking-widest text-ink/40 font-medium">
                        <span>Servicio</span><span class="text-center">Desde</span><span class="text-right">Unidad</span>
                    </div>
                    <div class="grid grid-cols-3 p-4 border-b border-ink/[0.03] text-base text-ink/60 hover:bg-ink/[0.02] transition-colors">
                        <span>Tour Virtual 360°</span><span class="text-center font-medium text-ink">150€</span><span class="text-right">Por inmueble</span>
                    </div>
                    <div class="grid grid-cols-3 p-4 border-b border-ink/[0.03] text-base text-ink/60 hover:bg-ink/[0.02] transition-colors">
                        <span>Home Staging Virtual</span><span class="text-center font-medium text-ink">80€</span><span class="text-right">Por imagen</span>
                    </div>
                    <div class="grid grid-cols-3 p-4 border-b border-ink/[0.03] text-base text-ink/60 hover:bg-ink/[0.02] transition-colors">
                        <span>Fotografía Inmobiliaria</span><span class="text-center font-medium text-ink">120€</span><span class="text-right">Por sesión</span>
                    </div>
                    <div class="grid grid-cols-3 p-4 border-b border-ink/[0.03] text-base text-ink/60 hover:bg-ink/[0.02] transition-colors">
                        <span>Retoque Fotográfico IA</span><span class="text-center font-medium text-ink">15€</span><span class="text-right">Por imagen</span>
                    </div>
                    <div class="grid grid-cols-3 p-4 border-b border-ink/[0.03] text-base text-ink/60 hover:bg-ink/[0.02] transition-colors">
                        <span>Fotografía/Video Drone</span><span class="text-center font-medium text-ink">200€</span><span class="text-right">Por sesión</span>
                    </div>
                    <div class="grid grid-cols-3 p-4 border-b border-ink/[0.03] text-base text-ink/60 hover:bg-ink/[0.02] transition-colors">
                        <span>Planos 2D/3D</span><span class="text-center font-medium text-ink">90€</span><span class="text-right">Por inmueble</span>
                    </div>
                    <div class="grid grid-cols-3 p-4 border-b border-ink/[0.03] text-base text-ink/60 hover:bg-ink/[0.02] transition-colors">
                        <span>Video Inmobiliario</span><span class="text-center font-medium text-ink">250€</span><span class="text-right">Por producción</span>
                    </div>
                    <div class="grid grid-cols-3 p-4 text-base text-ink/60 hover:bg-ink/[0.02] transition-colors">
                        <span>Marketing Digital</span><span class="text-center font-medium text-ink">300€</span><span class="text-right">Por mes</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
