<?php
/**
 * Template Name: Preguntas Frecuentes
 * Description: Página de FAQ con acordeón interactivo
 */
get_header();
?>

<div id="content" class="site-content" role="main">

<!-- ==================== PREGUNTAS FRECUENTES ==================== -->
<section id="preguntas-frecuentes" class="pt-8 lg:pt-16">
        <div class="py-10 px-6 lg:px-12 max-w-[900px] mx-auto">
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">FAQ</span>
                <h1 class="text-4xl lg:text-6xl font-extralight text-gradient mb-4">Preguntas<br><span class="italic text-ink/40">Frecuentes</span></h1>
                
            </div>

            <div class="space-y-3">
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿Funciona el Tour Virtual 360° en móviles?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">Sí, nuestros tours son completamente responsive. Se visualizan perfectamente en smartphones, tablets y ordenadores de escritorio.</p>
                    </div>
                </div>
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿Cuánto tiempo tarda en estar listo un tour virtual?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">El tour virtual se procesa y publica en un plazo de 24 a 72 horas tras la captura, dependiendo de la complejidad del inmueble.</p>
                    </div>
                </div>
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿Necesito fotos profesionales para el staging virtual?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">No necesariamente. Podemos trabajar con fotografías existentes aunque, para mejores resultados, recomendamos usar imágenes con buena resolución y sin distorsión excesiva.</p>
                    </div>
                </div>
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿El sky replacement del retoque IA se ve natural?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">Sí, nuestro algoritmo de sky replacement utiliza reflejos, sombras y perspectiva adaptativa para que el cielo integrado se vea completamente natural y coherente con la escena.</p>
                    </div>
                </div>
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿Es legal volar un drone en cualquier zona?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">Nuestros pilotos verifican la zona de vuelo antes de cada operación y cumplen con la normativa EASA. Si hay restricciones, te informamos y buscamos alternativas viables.</p>
                    </div>
                </div>
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿Qué precisión tienen las mediciones de los planos?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">Utilizamos tecnología láser de medición que ofrece una precisión de ±2 cm. Todos los planos se verifican antes de la entrega.</p>
                    </div>
                </div>
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿Puedo integrar el tour en Idealista o Fotocasa?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">Sí, nuestros tours son compatibles con los principales portales inmobiliarios del mercado. Te proporcionamos el código de inserción y el enlace directo.</p>
                    </div>
                </div>
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿Cuánto tiempo se tarda en producir un video?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">La grabación suele durar entre 2 y 4 horas. La posproducción requiere 5 a 10 días laborables dependiendo de la complejidad del proyecto.</p>
                    </div>
                </div>
                <div class="accordion-item liquid-glass-solid mb-3 reveal">
                    <button class="w-full flex items-center justify-between p-5 text-left" onclick="this.parentElement.classList.toggle('open')">
                        <span class="text-sm font-medium text-ink pr-4">¿Cuánto presupuesto publicitario necesito para marketing digital?</span>
                        <span class="accordion-icon text-ink/40 text-xl flex-shrink-0">+</span>
                    </button>
                    <div class="accordion-content px-5">
                        <p class="text-sm text-ink/50 pb-5">Recomendamos un mínimo de 300-500€/mes en inversión publicitaria para resultados visibles. Nosotros gestionamos y optimizamos esa inversión.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
