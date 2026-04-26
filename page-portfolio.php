<?php
/**
 * Template Name: Portfolio
 * Description: Galería de portfolio con filtros por categoría y grid masonry
 */
get_header();
?>

<div id="content" class="site-content" role="main">

<!-- ==================== PORTFOLIO ==================== -->
<section id="portfolio" class="pt-8 lg:pt-16">
        <div class="py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Nuestro Trabajo</span>
                <h1 class="text-4xl lg:text-6xl font-extralight text-gradient mb-4">Portfolio</h1>
                <p class="text-ink/40 max-w-xl mx-auto">Proyectos que hablan por sí mismos. Desde apartamentos modernos en el centro de Madrid hasta mansiones en la Costa Brava.</p>
                
            </div>
            <!-- Filter tabs -->
            <div class="flex flex-wrap justify-center gap-3 mb-12 reveal">
                <button class="tab-btn active-tab px-5 py-2 rounded-full liquid-glass text-sm uppercase tracking-widest text-ink/60" onclick="filterPortfolio('all',this)">Todos</button>
                <button class="tab-btn px-5 py-2 rounded-full liquid-glass text-sm uppercase tracking-widest text-ink/60" onclick="filterPortfolio('fotografia',this)">Fotografía</button>
                <button class="tab-btn px-5 py-2 rounded-full liquid-glass text-sm uppercase tracking-widest text-ink/60" onclick="filterPortfolio('tour360',this)">Tour 360°</button>
                <button class="tab-btn px-5 py-2 rounded-full liquid-glass text-sm uppercase tracking-widest text-ink/60" onclick="filterPortfolio('drone',this)">Drone</button>
                <button class="tab-btn px-5 py-2 rounded-full liquid-glass text-sm uppercase tracking-widest text-ink/60" onclick="filterPortfolio('video',this)">Video</button>
                <button class="tab-btn px-5 py-2 rounded-full liquid-glass text-sm uppercase tracking-widest text-ink/60" onclick="filterPortfolio('staging',this)">Home Staging</button>
            </div>
            <!-- Portfolio Grid -->
            <div class="masonry-grid" id="portfolioGrid">
                <div class="masonry-item portfolio-item reveal-scale" data-cat="fotografia tour360" style="transition-delay:0.05s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-[4/5] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_013_113_Fotografia_Inmobiliaria_Profesional_en_M-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Eixample"></div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Barcelona · Fotografía + Tour 360°</p><h3 class="text-base text-ink">Piso Moderno en el Eixample</h3></div>
                    </div>
                </div>
                <div class="masonry-item portfolio-item reveal-scale" data-cat="drone fotografia" style="transition-delay:0.1s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-[3/4] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_014_114_Fotografia_con_Drone_para_tu_Vivienda_en-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Marbella"></div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Málaga · Fotografía Aérea con Drone</p><h3 class="text-base text-ink">Villa de Lujo en Marbella</h3></div>
                    </div>
                </div>
                <div class="masonry-item portfolio-item reveal-scale" data-cat="tour360 fotografia" style="transition-delay:0.15s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-square overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_011_111_Cuanto_Cuesta_un_Tour_Virtual_360_para_t-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Madrid Centro"></div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Madrid · Tour Virtual 360° + HDR</p><h3 class="text-base text-ink">Ático Panorámico Madrid Centro</h3></div>
                    </div>
                </div>
                <div class="masonry-item portfolio-item reveal-scale" data-cat="staging" style="transition-delay:0.2s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-[3/4] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_012_112_Precio_del_Home_Staging_Virtual_en_Madri-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Pozuelo"></div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Madrid · Home Staging + Retoque IA</p><h3 class="text-base text-ink">Chalet Reformado en Pozuelo</h3></div>
                    </div>
                </div>
                <div class="masonry-item portfolio-item reveal-scale" data-cat="video" style="transition-delay:0.25s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-[4/3] overflow-hidden relative">
                            <img src="https://visioniq.es/wp-content/uploads/2026/04/item_015_115_Video_Profesional_para_Vender_tu_Piso_C-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Valencia">
                            <div class="absolute inset-0 flex items-center justify-center"><div class="w-14 h-14 rounded-full play-btn-glass flex items-center justify-center cursor-pointer"><svg class="w-5 h-5 text-ink ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"/></svg></div></div>
                        </div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Valencia · Video Inmobiliario</p><h3 class="text-base text-ink">Complejo Residencial en Valencia</h3></div>
                    </div>
                </div>
                <div class="masonry-item portfolio-item reveal-scale" data-cat="fotografia drone tour360" style="transition-delay:0.3s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-[3/5] overflow-hidden"><img src="https://visioniq.es/wp-content/uploads/2026/04/item_016_116_Planos_2D_y_3D_para_Anuncios_Inmobiliari-1.png" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Ronda"></div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Málaga · Fotografía + Drone + Tour 360°</p><h3 class="text-base text-ink">Finca Rústica en Ronda</h3></div>
                    </div>
                </div>
                <div class="masonry-item portfolio-item reveal-scale" data-cat="staging fotografia" style="transition-delay:0.35s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-[4/5] overflow-hidden"><img src="https://visioniq.es/wp-content/themes/vission360-theme-v3/assets/images/portfolio-01.jpg" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Poblenou"></div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Barcelona · Home Staging + Fotografía</p><h3 class="text-base text-ink">Loft Industrial en Poblenou</h3></div>
                    </div>
                </div>
                <div class="masonry-item portfolio-item reveal-scale" data-cat="drone video" style="transition-delay:0.4s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-[3/4] overflow-hidden relative">
                            <img src="https://visioniq.es/wp-content/themes/vission360-theme-v3/assets/images/portfolio-02.jpg" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Costa Blanca">
                            <div class="absolute inset-0 flex items-center justify-center"><div class="w-14 h-14 rounded-full play-btn-glass flex items-center justify-center cursor-pointer"><svg class="w-5 h-5 text-ink ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4l12 6-12 6z"/></svg></div></div>
                        </div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Alicante · Video Aéreo con Drone 4K</p><h3 class="text-base text-ink">Urbanización en la Costa Blanca</h3></div>
                    </div>
                </div>
                <div class="masonry-item portfolio-item reveal-scale" data-cat="tour360 video fotografia" style="transition-delay:0.45s">
                    <div class="liquid-glass rounded-2xl overflow-hidden group cursor-pointer">
                        <div class="aspect-square overflow-hidden"><img src="https://visioniq.es/wp-content/themes/vission360-theme-v3/assets/images/portfolio-08.jpg" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Sevilla"></div>
                        <div class="p-5"><p class="text-sm uppercase tracking-widest text-ink/40 mb-1">Sevilla · Tour 360° + Video + Fotografía</p><h3 class="text-base text-ink">Palacio Histórico en Sevilla</h3></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
