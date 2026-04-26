<?php
/**
 * Template Name: Contacto
 * Description: Página de contacto con formulario, mapa e información de contacto
 */
get_header();
?>

<div id="content" class="site-content" role="main">

<!-- ==================== CONTACTO ==================== -->
<section id="contacto" class="pt-8 lg:pt-16">
        <div class="py-10 px-6 lg:px-12 max-w-[1200px] mx-auto">
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block">Contacto</span>
                <h1 class="text-4xl lg:text-6xl font-extralight text-gradient mb-4">Cuéntanos<br><span class="italic text-ink/40">tu Proyecto</span></h1>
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
                            <label for="visioniq_hp_contact">No rellenar</label>
                            <input type="text" id="visioniq_hp_contact" name="visioniq_website" tabindex="-1" autocomplete="off">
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
        </div>
    </section>

</div>

<?php get_footer(); ?>
