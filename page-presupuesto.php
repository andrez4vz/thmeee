<?php
/**
 * Template Name: Presupuesto
 * Description: Página de solicitud de presupuesto con formulario multi-paso
 */
get_header();
?>

<div id="content" class="site-content" role="main">

    <section id="presupuesto" class="pt-8 lg:pt-16">
        <!-- Hero Banner -->
        <div class="relative overflow-hidden py-12 lg:py-14 px-6" style="background: var(--t-section-tint1);">
            <div class="max-w-[1200px] mx-auto text-center relative z-10">
                <div class="reveal">
                    <span class="inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-6 block">
                        <span class="w-2 h-2 rounded-full bg-ink/20"></span>
                        Presupuesto
                    </span>
                    <h1 class="text-4xl lg:text-6xl font-extralight text-gradient mb-4">Solicitar<br><span class="italic text-ink/40">Presupuesto</span></h1>
                    <p class="text-ink/40 max-w-lg mx-auto">Cuéntanos los detalles de tu proyecto y te prepararemos una propuesta personalizada sin compromiso. Respuesta garantizada en menos de 2 horas.</p>
                </div>
            </div>
            <!-- Decorative shapes -->
            <div class="absolute top-10 left-10 w-20 h-20 border border-ink/5 rounded-full geo-shape geo-shape-1"></div>
            <div class="absolute bottom-10 right-20 w-16 h-16 border border-ink/5 geo-shape geo-shape-2" style="transform:rotate(45deg)"></div>
        </div>

        <!-- Intro Section -->

        <!-- How It Works Steps -->
        <div class="py-6 px-6 lg:px-12 max-w-[1200px] mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="liquid-glass p-6 text-center reveal" style="transition-delay:0s">
                    <div class="w-10 h-10 rounded-full bg-ink/5 flex items-center justify-center mx-auto mb-4">
                        <span class="font-semibold text-ink text-lg">1</span>
                    </div>
                    <h3 class="text-sm font-medium text-ink mb-2">Rellena el Formulario</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Completa los datos sobre tu inmueble y los servicios que necesitas. Cuanta más información nos des, mejor podremos ajustar la propuesta.</p>
                </div>
                <div class="liquid-glass p-6 text-center reveal" style="transition-delay:0.1s">
                    <div class="w-10 h-10 rounded-full bg-ink/5 flex items-center justify-center mx-auto mb-4">
                        <span class="font-semibold text-ink text-lg">2</span>
                    </div>
                    <h3 class="text-sm font-medium text-ink mb-2">Recibe tu Presupuesto</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Nuestro equipo analiza tu solicitud y te envía una propuesta personalizada en menos de 2 horas durante horario laboral.</p>
                </div>
                <div class="liquid-glass p-6 text-center reveal" style="transition-delay:0.2s">
                    <div class="w-10 h-10 rounded-full bg-ink/5 flex items-center justify-center mx-auto mb-4">
                        <span class="font-semibold text-ink text-lg">3</span>
                    </div>
                    <h3 class="text-sm font-medium text-ink mb-2">Confirma y Agendamos</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Si estás de acuerdo, confirmas la propuesta y coordinamos la fecha para realizar el servicio en tu inmueble.</p>
                </div>
                <div class="liquid-glass p-6 text-center reveal" style="transition-delay:0.3s">
                    <div class="w-10 h-10 rounded-full bg-ink/5 flex items-center justify-center mx-auto mb-4">
                        <span class="font-semibold text-ink text-lg">4</span>
                    </div>
                    <h3 class="text-sm font-medium text-ink mb-2">Recibe el Material</h3>
                    <p class="text-sm text-ink/40 leading-relaxed">Una vez finalizado el servicio, recibes todo el material profesional listo para publicar en portales, redes sociales y tu web.</p>
                </div>
            </div>
        </div>

        <!-- Quote Form -->
        <div class="py-10 px-6 lg:px-12 max-w-[1200px] mx-auto">
            <div class="max-w-[900px] mx-auto">
                <div class="liquid-glass p-8 lg:p-10 reveal">
                    <?php echo visioniq_get_form_feedback_html('quote'); ?>
                    <form id="VISIONiQ-quote-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-visioniq-form="quote">
                        <input type="hidden" name="action" value="visioniq_submit_form">
                        <input type="hidden" name="visioniq_form_type" value="quote">
                        <?php wp_nonce_field('visioniq_submit_form', 'visioniq_form_nonce'); ?>
                        <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                            <label for="visioniq_hp_quote">No rellenar</label>
                            <input type="text" id="visioniq_hp_quote" name="visioniq_website" tabindex="-1" autocomplete="off">
                        </div>
                        <div class="hidden rounded-2xl px-4 py-3 text-sm mb-4" data-form-feedback></div>

                        <!-- STEP 1: Personal Info -->
                        <div class="mb-10">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-full bg-ink text-white flex items-center justify-center font-semibold text-lg">1</div>
                                <div>
                                    <h3 class="text-lg font-medium text-ink">Datos Personales</h3>
                                    <p class="text-sm text-ink/40">Información básica para poder contactarte</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Nombre completo *</label>
                                    <input type="text" name="quote_name" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="Tu nombre y apellidos" required>
                                </div>
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Email *</label>
                                    <input type="email" name="quote_email" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="tu@email.com" required>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Teléfono *</label>
                                    <input type="tel" name="quote_phone" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="+34600000000" required>
                                </div>
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Empresa / Agencia</label>
                                    <input type="text" name="quote_company" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="Nombre de tu empresa (opcional)">
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: Property Info -->
                        <div class="mb-10">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-full bg-ink text-white flex items-center justify-center font-semibold text-lg">2</div>
                                <div>
                                    <h3 class="text-lg font-medium text-ink">Datos del Inmueble</h3>
                                    <p class="text-sm text-ink/40">Información sobre la propiedad a fotografiar</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Tipo de inmueble *</label>
                                    <select name="quote_property_type" class="glass-input w-full px-5 py-3 text-sm text-ink/60" required>
                                        <option value="">Selecciona el tipo</option>
                                        <option value="piso">Piso / Apartamento</option>
                                        <option value="casa">Casa / Chalet</option>
                                        <option value="atico">Ático</option>
                                        <option value="duplex">Dúplex</option>
                                        <option value="estudio">Estudio / Loft</option>
                                        <option value="local">Local comercial</option>
                                        <option value="oficina">Oficina</option>
                                        <option value="terreno">Terreno / Solar</option>
                                        <option value="nave">Nave industrial</option>
                                        <option value="otro">Otro</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Superficie aproximada (m²)</label>
                                    <input type="number" name="quote_property_size" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="Ej: 120" min="1">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Dirección del inmueble</label>
                                    <input type="text" name="quote_address" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="Calle, número, ciudad, código postal">
                                </div>
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Nº de habitaciones</label>
                                    <input type="number" name="quote_rooms" class="glass-input w-full px-5 py-3 text-sm text-ink" placeholder="Ej: 3" min="1">
                                </div>
                            </div>
                        </div>

                        <!-- STEP 3: Services -->
                        <div class="mb-10">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-full bg-ink text-white flex items-center justify-center font-semibold text-lg">3</div>
                                <div>
                                    <h3 class="text-lg font-medium text-ink">Servicios Necesarios</h3>
                                    <p class="text-sm text-ink/40">Selecciona todos los servicios que necesitas para tu inmueble</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-ink/[0.02] border border-ink/[0.06] cursor-pointer hover:bg-ink/[0.04] transition-all text-sm text-ink font-medium">
                                    <input type="checkbox" name="quote_services[]" value="tour-virtual-360" class="w-[18px] h-[18px] accent-ink cursor-pointer rounded">
                                    Tour Virtual 360°
                                </label>
                                <label class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-ink/[0.02] border border-ink/[0.06] cursor-pointer hover:bg-ink/[0.04] transition-all text-sm text-ink font-medium">
                                    <input type="checkbox" name="quote_services[]" value="home-staging-virtual" class="w-[18px] h-[18px] accent-ink cursor-pointer rounded">
                                    Home Staging Virtual
                                </label>
                                <label class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-ink/[0.02] border border-ink/[0.06] cursor-pointer hover:bg-ink/[0.04] transition-all text-sm text-ink font-medium">
                                    <input type="checkbox" name="quote_services[]" value="fotografia-inmobiliaria" class="w-[18px] h-[18px] accent-ink cursor-pointer rounded">
                                    Fotografía Inmobiliaria
                                </label>
                                <label class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-ink/[0.02] border border-ink/[0.06] cursor-pointer hover:bg-ink/[0.04] transition-all text-sm text-ink font-medium">
                                    <input type="checkbox" name="quote_services[]" value="retoque-fotografico-ia" class="w-[18px] h-[18px] accent-ink cursor-pointer rounded">
                                    Retoque Fotográfico IA
                                </label>
                                <label class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-ink/[0.02] border border-ink/[0.06] cursor-pointer hover:bg-ink/[0.04] transition-all text-sm text-ink font-medium">
                                    <input type="checkbox" name="quote_services[]" value="fotografia-video-drone" class="w-[18px] h-[18px] accent-ink cursor-pointer rounded">
                                    Fotografía/Video Drone
                                </label>
                                <label class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-ink/[0.02] border border-ink/[0.06] cursor-pointer hover:bg-ink/[0.04] transition-all text-sm text-ink font-medium">
                                    <input type="checkbox" name="quote_services[]" value="planos-2d-3d" class="w-[18px] h-[18px] accent-ink cursor-pointer rounded">
                                    Planos 2D/3D
                                </label>
                                <label class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-ink/[0.02] border border-ink/[0.06] cursor-pointer hover:bg-ink/[0.04] transition-all text-sm text-ink font-medium">
                                    <input type="checkbox" name="quote_services[]" value="video-inmobiliario" class="w-[18px] h-[18px] accent-ink cursor-pointer rounded">
                                    Video Inmobiliario
                                </label>
                                <label class="flex items-center gap-3 px-4 py-3.5 rounded-2xl bg-ink/[0.02] border border-ink/[0.06] cursor-pointer hover:bg-ink/[0.04] transition-all text-sm text-ink font-medium">
                                    <input type="checkbox" name="quote_services[]" value="marketing-inmobiliario-digital" class="w-[18px] h-[18px] accent-ink cursor-pointer rounded">
                                    Marketing Inmobiliario Digital
                                </label>
                            </div>
                        </div>

                        <!-- STEP 4: Additional Details -->
                        <div class="mb-8">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 rounded-full bg-ink text-white flex items-center justify-center font-semibold text-lg">4</div>
                                <div>
                                    <h3 class="text-lg font-medium text-ink">Detalles Adicionales</h3>
                                    <p class="text-sm text-ink/40">Cuéntanos más sobre tu proyecto para ajustar mejor el presupuesto</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Urgencia</label>
                                    <select name="quote_urgency" class="glass-input w-full px-5 py-3 text-sm text-ink/60">
                                        <option value="normal">Sin prisa (entrega estándar)</option>
                                        <option value="semana">Esta semana</option>
                                        <option value="urgente">Urgente (1-2 días)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Fecha preferida para el servicio</label>
                                    <input type="date" name="quote_date" class="glass-input w-full px-5 py-3 text-sm text-ink">
                                </div>
                            </div>
                            <div class="mt-5">
                                <label class="text-sm uppercase tracking-widest text-ink/40 mb-2 block">Mensaje / Comentarios adicionales</label>
                                <textarea name="quote_message" class="glass-input w-full px-5 py-3 text-sm text-ink h-32 resize-none" placeholder="Cuéntanos cualquier detalle relevante: ¿el inmueble está vacío o amueblado? ¿necesitas algo especial? ¿tienes alguna duda?"></textarea>
                            </div>
                            <div class="mt-5">
                                <label class="flex items-start gap-3 cursor-pointer text-sm text-ink/40 leading-relaxed">
                                    <input type="checkbox" name="quote_privacy" value="1" required class="w-4 h-4 accent-ink mt-0.5 cursor-pointer rounded">
                                    He leído y acepto la política de privacidad. Acepto que mis datos sean utilizados para gestionar mi solicitud de presupuesto.
                                </label>
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="w-full px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/80 transition-all shadow-lg">
                            Enviar Solicitud de Presupuesto
                        </button>
                        <p class="text-center text-sm text-ink/30 mt-4">Tus datos están seguros. No compartimos tu información con terceros.</p>
                    </form>
                </div>
            </div>
        </div>
    </section>

</div>

<?php get_footer(); ?>
