<?php
/**
 * VISIONiQ Theme Options
 *
 * Adds an admin page under Appearances > Theme Options with sections for:
 *   1. Home Sections (sortable order, visibility checkboxes)
 *   2. Service Page Sections (visibility checkboxes)
 *   3. Sidebar Options (global toggle, per-page)
 *   4. Related Services toggle
 *   5. Contact Information
 *   6. Social Media Links
 *
 * @package VISIONiQ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class VisionIQ_Theme_Options {

	/**
	 * Option key stored in wp_options.
	 */
	private $option_name = 'visioniq_theme_options';

	/**
	 * Settings group slug used by the Settings API.
	 */
	private $settings_group = 'visioniq_options_group';

	/* ----------------------------------------------------------------
	 * Constructor — hooks
	 * -------------------------------------------------------------- */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
	}

	/* ----------------------------------------------------------------
	 * Add the admin page under Appearance
	 * -------------------------------------------------------------- */
	public function add_admin_menu() {
		add_theme_page(
			'Opciones del Theme',
			'Opciones del Theme',
			'edit_theme_options',
			'visioniq-theme-options',
			array( $this, 'render_admin_page' )
		);
	}

	/* ----------------------------------------------------------------
	 * Register the option so WP handles sanitisation.
	 * -------------------------------------------------------------- */
	public function register_settings() {
		register_setting( $this->settings_group, $this->option_name, array(
			'sanitize_callback' => array( $this, 'sanitize_options' ),
		) );
	}

	/* ----------------------------------------------------------------
	 * Sanitise all incoming options.
	 * -------------------------------------------------------------- */
	public function sanitize_options( $input ) {
		$sanitized = array();

		// Home section order — whitelist
		$allowed_home_sections = array(
			'hero', 'services', 'stats', 'gallery', 'cta',
			'features', 'testimonials', 'partners', 'blog',
		);
		if ( isset( $input['home_sections_order'] ) && is_array( $input['home_sections_order'] ) ) {
			$sanitized['home_sections_order'] = array_filter(
				$input['home_sections_order'],
				function ( $s ) use ( $allowed_home_sections ) {
					return in_array( $s, $allowed_home_sections, true );
				}
			);
			$sanitized['home_sections_order'] = array_values( $sanitized['home_sections_order'] );
		}

		// Home section visibility — 1 or empty string
		if ( isset( $input['home_sections_visible'] ) && is_array( $input['home_sections_visible'] ) ) {
			$sanitized['home_sections_visible'] = array_map( function ( $v ) {
				return ! empty( $v ) ? '1' : '0';
			}, $input['home_sections_visible'] );
		}

		// Service page sections visibility
		$allowed_service_sections = array(
			'hero', 'description', 'features', 'pricing', 'benefits',
			'process', 'cases', 'gallery', 'before_after', 'iframe',
			'faq', 'related_services', 'cta',
		);
		if ( isset( $input['service_sections'] ) && is_array( $input['service_sections'] ) ) {
			$sanitized['service_sections'] = array();
			foreach ( $allowed_service_sections as $sec ) {
				$sanitized['service_sections'][ $sec ] =
					( isset( $input['service_sections'][ $sec ] ) && $input['service_sections'][ $sec ] ) ? '1' : '0';
			}
		}

		// Related services toggle
		$sanitized['services_related'] = ! empty( $input['services_related'] ) ? '1' : '0';

		// Sidebar
		$sanitized['sidebar_enabled'] = ! empty( $input['sidebar_enabled'] ) ? '1' : '0';

		// Contact info — plain text
		$text_fields = array(
			'contact_phone',
			'contact_email',
			'contact_address',
			'contact_hours',
		);
		foreach ( $text_fields as $field ) {
			$sanitized[ $field ] = isset( $input[ $field ] ) ? sanitize_text_field( $input[ $field ] ) : '';
		}

		// Social links — esc_url_raw
		$social_fields = array(
			'social_instagram',
			'social_facebook',
			'social_linkedin',
			'social_youtube',
		);
		foreach ( $social_fields as $field ) {
			$sanitized[ $field ] = isset( $input[ $field ] ) ? esc_url_raw( $input[ $field ] ) : '';
		}

		return $sanitized;
	}

	/* ----------------------------------------------------------------
	 * Retrieve options with defaults.
	 * -------------------------------------------------------------- */
	public function get_options() {
		$defaults = array(
			'home_sections_order'    => array( 'hero', 'services', 'stats', 'gallery', 'cta' ),
			'home_sections_visible'  => array(
				'hero'     => '1',
				'services' => '1',
				'stats'    => '1',
				'gallery'  => '1',
				'cta'      => '1',
			),
			'service_sections'       => array(
				'hero'            => '1',
				'description'     => '1',
				'features'        => '1',
				'pricing'         => '1',
				'benefits'        => '1',
				'process'         => '1',
				'cases'           => '1',
				'gallery'         => '1',
				'before_after'    => '1',
				'iframe'          => '1',
				'faq'             => '1',
				'related_services' => '1',
				'cta'             => '1',
			),
			'services_related'       => '1',
			'contact_phone'          => '+34 910 000 000',
			'contact_email'          => 'info@visioniq.es',
			'contact_address'        => 'Madrid, Espa\u00f1a',
			'contact_hours'          => 'Lunes a Viernes: 9:00 - 19:00',
			'social_instagram'       => '',
			'social_facebook'        => '',
			'social_linkedin'        => '',
			'social_youtube'         => '',
			'sidebar_enabled'        => '0',
		);
		return get_option( $this->option_name, $defaults );
	}

	/* ----------------------------------------------------------------
	 * Static helpers — used in templates.
	 * -------------------------------------------------------------- */

	/**
	 * Check whether a section is visible.
	 *
	 * @param string $section_id  e.g. 'hero', 'services'.
	 * @param string $page_type   'home' | 'service'.
	 * @return bool
	 */
	public static function is_section_visible( $section_id, $page_type = 'home' ) {
		$options = get_option( 'visioniq_theme_options' );
		if ( $page_type === 'home' ) {
			return ! empty( $options['home_sections_visible'][ $section_id ] );
		}
		return ! empty( $options['service_sections'][ $section_id ] );
	}

	/**
	 * Get the ordered array of section IDs for a page type.
	 *
	 * @param string $page_type  'home' | 'service'.
	 * @return array
	 */
	public static function get_section_order( $page_type = 'home' ) {
		$options = get_option( 'visioniq_theme_options' );
		if ( $page_type === 'home' ) {
			return ! empty( $options['home_sections_order'] )
				? array_values( $options['home_sections_order'] )
				: array();
		}
		return array();
	}

	/* ----------------------------------------------------------------
	 * Render the full admin page.
	 * -------------------------------------------------------------- */
	public function render_admin_page() {
		$options = $this->get_options();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Opciones del Theme — VISIONiQ', 'visioniq' ); ?></h1>

			<?php settings_errors( 'visioniq_options_group' ); ?>

			<form method="post" action="options.php">
				<?php
				settings_fields( $this->settings_group );
				wp_nonce_field( $this->settings_group . '_options', '_wpnonce', false );
				?>

				<!-- ===================================================
					 TAB NAVIGATION
					 =================================================== -->
				<h2 class="nav-tab-wrapper visioniq-admin-tabs">
					<a href="#" class="nav-tab nav-tab-active" data-tab="home-sections">
						<span class="dashicons dashicons-layout" style="vertical-align:middle;margin-right:4px;"></span>
						<?php esc_html_e( 'Secciones Inicio', 'visioniq' ); ?>
					</a>
					<a href="#" class="nav-tab" data-tab="service-sections">
						<span class="dashicons dashicons-list-view" style="vertical-align:middle;margin-right:4px;"></span>
						<?php esc_html_e( 'Secciones Servicio', 'visioniq' ); ?>
					</a>
					<a href="#" class="nav-tab" data-tab="contact">
						<span class="dashicons dashicons-phone" style="vertical-align:middle;margin-right:4px;"></span>
						<?php esc_html_e( 'Contacto', 'visioniq' ); ?>
					</a>
					<a href="#" class="nav-tab" data-tab="social">
						<span class="dashicons dashicons-share-alt2" style="vertical-align:middle;margin-right:4px;"></span>
						<?php esc_html_e( 'Redes Sociales', 'visioniq' ); ?>
					</a>
					<a href="#" class="nav-tab" data-tab="extras">
						<span class="dashicons dashicons-admin-generic" style="vertical-align:middle;margin-right:4px;"></span>
						<?php esc_html_e( 'Extras', 'visioniq' ); ?>
					</a>
				</h2>

				<!-- ===================================================
					 TAB: HOME SECTIONS
					 =================================================== -->
				<div class="visioniq-tab-panel" id="visioniq-tab-home-sections">

					<h2><?php esc_html_e( 'Secciones de la p\u00e1gina de inicio', 'visioniq' ); ?></h2>
					<p class="description">
						<?php esc_html_e( 'Arrastra las secciones para cambiar el orden. Marca o desmarca para mostrar u ocultar.', 'visioniq' ); ?>
					</p>

					<table class="widefat striped visioniq-sortable-table" id="visioniq-home-sections-sortable" style="max-width:700px;">
						<thead>
							<tr>
								<th style="width:30px;"></th>
								<th><?php esc_html_e( 'Secci\u00f3n', 'visioniq' ); ?></th>
								<th style="width:80px;text-align:center;"><?php esc_html_e( 'Visible', 'visioniq' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							$home_section_labels = array(
								'hero'        => __( 'Hero', 'visioniq' ),
								'services'    => __( 'Servicios', 'visioniq' ),
								'features'    => __( 'Caracter\u00edsticas', 'visioniq' ),
								'stats'       => __( 'Estad\u00edsticas', 'visioniq' ),
								'gallery'     => __( 'Galer\u00eda', 'visioniq' ),
								'testimonials' => __( 'Testimonios', 'visioniq' ),
								'partners'    => __( 'Socios', 'visioniq' ),
								'blog'        => __( 'Blog', 'visioniq' ),
								'cta'         => __( 'Call to Action', 'visioniq' ),
							);

							$home_order   = isset( $options['home_sections_order'] ) ? $options['home_sections_order'] : array_keys( $home_section_labels );
							$home_visible = isset( $options['home_sections_visible'] ) ? $options['home_sections_visible'] : array();

							// Add any sections present in labels but not in order
							foreach ( array_keys( $home_section_labels ) as $sid ) {
								if ( ! in_array( $sid, $home_order, true ) ) {
									$home_order[] = $sid;
								}
							}

							foreach ( $home_order as $sid ) :
								$label = isset( $home_section_labels[ $sid ] ) ? $home_section_labels[ $sid ] : $sid;
								$checked = ! empty( $home_visible[ $sid ] ) ? ' checked' : '';
								?>
								<tr class="visioniq-sortable-row">
									<td class="visioniq-sort-handle">
										<span class="dashicons dashicons-menu"></span>
									</td>
									<td>
										<strong><?php echo esc_html( $label ); ?></strong>
										<input type="hidden" name="<?php echo esc_attr( $this->option_name ); ?>[home_sections_order][]" value="<?php echo esc_attr( $sid ); ?>" class="visioniq-section-id" />
									</td>
									<td style="text-align:center;">
										<input type="checkbox" name="<?php echo esc_attr( $this->option_name ); ?>[home_sections_visible][<?php echo esc_attr( $sid ); ?>]" value="1" <?php echo $checked; ?> />
									</td>
								</tr>
								<?php
							endforeach;
							?>
						</tbody>
					</table>

				</div>
				<!-- / home-sections -->

				<!-- ===================================================
					 TAB: SERVICE PAGE SECTIONS
					 =================================================== -->
				<div class="visioniq-tab-panel" id="visioniq-tab-service-sections" style="display:none;">

					<h2><?php esc_html_e( 'Secciones de las p\u00e1ginas de servicio', 'visioniq' ); ?></h2>
					<p class="description">
						<?php esc_html_e( 'Marca las secciones que deben mostrarse en las p\u00e1ginas de servicio individuales.', 'visioniq' ); ?>
					</p>

					<table class="widefat striped" style="max-width:700px;">
						<thead>
							<tr>
								<th><?php esc_html_e( 'Secci\u00f3n', 'visioniq' ); ?></th>
								<th style="width:80px;text-align:center;"><?php esc_html_e( 'Visible', 'visioniq' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php
							$service_section_labels = array(
								'hero'             => __( 'Hero', 'visioniq' ),
								'description'      => __( 'Descripci\u00f3n', 'visioniq' ),
								'features'         => __( 'Caracter\u00edsticas', 'visioniq' ),
								'pricing'          => __( 'Precios', 'visioniq' ),
								'benefits'         => __( 'Beneficios', 'visioniq' ),
								'process'          => __( 'Proceso', 'visioniq' ),
								'cases'            => __( 'Casos de \u00e9xito', 'visioniq' ),
								'gallery'          => __( 'Galer\u00eda', 'visioniq' ),
								'before_after'     => __( 'Antes / Despu\u00e9s', 'visioniq' ),
								'iframe'           => __( 'Iframe / Tour 360', 'visioniq' ),
								'faq'              => __( 'FAQ', 'visioniq' ),
								'related_services' => __( 'Servicios Relacionados', 'visioniq' ),
								'cta'              => __( 'Call to Action', 'visioniq' ),
							);

							$svc_sections = isset( $options['service_sections'] ) ? $options['service_sections'] : array();

							foreach ( $service_section_labels as $sid => $label ) :
								$checked = ! empty( $svc_sections[ $sid ] ) ? ' checked' : '';
								?>
								<tr>
									<td><strong><?php echo esc_html( $label ); ?></strong></td>
									<td style="text-align:center;">
										<input type="checkbox" name="<?php echo esc_attr( $this->option_name ); ?>[service_sections][<?php echo esc_attr( $sid ); ?>]" value="1" <?php echo $checked; ?> />
									</td>
								</tr>
								<?php
							endforeach;
							?>
						</tbody>
					</table>

				</div>
				<!-- / service-sections -->

				<!-- ===================================================
					 TAB: CONTACT
					 =================================================== -->
				<div class="visioniq-tab-panel" id="visioniq-tab-contact" style="display:none;">

					<h2><?php esc_html_e( 'Informaci\u00f3n de Contacto', 'visioniq' ); ?></h2>

					<table class="form-table" style="max-width:700px;">
						<tr>
							<th scope="row">
								<label for="visioniq-contact-phone">
									<?php esc_html_e( 'Tel\u00e9fono', 'visioniq' ); ?>
								</label>
							</th>
							<td>
								<input type="text"
									id="visioniq-contact-phone"
									name="<?php echo esc_attr( $this->option_name ); ?>[contact_phone]"
									value="<?php echo esc_attr( $options['contact_phone'] ); ?>"
									class="regular-text" />
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="visioniq-contact-email">
									<?php esc_html_e( 'Email', 'visioniq' ); ?>
								</label>
							</th>
							<td>
								<input type="email"
									id="visioniq-contact-email"
									name="<?php echo esc_attr( $this->option_name ); ?>[contact_email]"
									value="<?php echo esc_attr( $options['contact_email'] ); ?>"
									class="regular-text" />
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="visioniq-contact-address">
									<?php esc_html_e( 'Direcci\u00f3n', 'visioniq' ); ?>
								</label>
							</th>
							<td>
								<input type="text"
									id="visioniq-contact-address"
									name="<?php echo esc_attr( $this->option_name ); ?>[contact_address]"
									value="<?php echo esc_attr( $options['contact_address'] ); ?>"
									class="regular-text" />
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="visioniq-contact-hours">
									<?php esc_html_e( 'Horario', 'visioniq' ); ?>
								</label>
							</th>
							<td>
								<input type="text"
									id="visioniq-contact-hours"
									name="<?php echo esc_attr( $this->option_name ); ?>[contact_hours]"
									value="<?php echo esc_attr( $options['contact_hours'] ); ?>"
									class="regular-text" />
							</td>
						</tr>
					</table>

				</div>
				<!-- / contact -->

				<!-- ===================================================
					 TAB: SOCIAL
					 =================================================== -->
				<div class="visioniq-tab-panel" id="visioniq-tab-social" style="display:none;">

					<h2><?php esc_html_e( 'Redes Sociales', 'visioniq' ); ?></h2>

					<table class="form-table" style="max-width:700px;">
						<tr>
							<th scope="row">
								<label for="visioniq-social-instagram">Instagram</label>
							</th>
							<td>
								<input type="url"
									id="visioniq-social-instagram"
									name="<?php echo esc_attr( $this->option_name ); ?>[social_instagram]"
									value="<?php echo esc_attr( $options['social_instagram'] ); ?>"
									class="regular-text"
									placeholder="https://instagram.com/..." />
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="visioniq-social-facebook">Facebook</label>
							</th>
							<td>
								<input type="url"
									id="visioniq-social-facebook"
									name="<?php echo esc_attr( $this->option_name ); ?>[social_facebook]"
									value="<?php echo esc_attr( $options['social_facebook'] ); ?>"
									class="regular-text"
									placeholder="https://facebook.com/..." />
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="visioniq-social-linkedin">LinkedIn</label>
							</th>
							<td>
								<input type="url"
									id="visioniq-social-linkedin"
									name="<?php echo esc_attr( $this->option_name ); ?>[social_linkedin]"
									value="<?php echo esc_attr( $options['social_linkedin'] ); ?>"
									class="regular-text"
									placeholder="https://linkedin.com/..." />
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="visioniq-social-youtube">YouTube</label>
							</th>
							<td>
								<input type="url"
									id="visioniq-social-youtube"
									name="<?php echo esc_attr( $this->option_name ); ?>[social_youtube]"
									value="<?php echo esc_attr( $options['social_youtube'] ); ?>"
									class="regular-text"
									placeholder="https://youtube.com/..." />
							</td>
						</tr>
					</table>

				</div>
				<!-- / social -->

				<!-- ===================================================
					 TAB: EXTRAS
					 =================================================== -->
				<div class="visioniq-tab-panel" id="visioniq-tab-extras" style="display:none;">

					<h2><?php esc_html_e( 'Opciones Adicionales', 'visioniq' ); ?></h2>

					<h3><?php esc_html_e( 'Servicios Relacionados', 'visioniq' ); ?></h3>
					<table class="form-table" style="max-width:700px;">
						<tr>
							<th>
								<label for="visioniq-services-related">
									<?php esc_html_e( 'Mostrar servicios relacionados', 'visioniq' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox"
										id="visioniq-services-related"
										name="<?php echo esc_attr( $this->option_name ); ?>[services_related]"
										value="1" <?php checked( $options['services_related'], '1' ); ?> />
									<?php esc_html_e( 'Activar secci\u00f3n de servicios relacionados en las p\u00e1ginas de servicio.', 'visioniq' ); ?>
								</label>
							</td>
						</tr>
					</table>

					<hr style="margin:24px 0;" />

					<h3><?php esc_html_e( 'Sidebar', 'visioniq' ); ?></h3>
					<table class="form-table" style="max-width:700px;">
						<tr>
							<th>
								<label for="visioniq-sidebar-enabled">
									<?php esc_html_e( 'Activar Sidebar', 'visioniq' ); ?>
								</label>
							</th>
							<td>
								<label>
									<input type="checkbox"
										id="visioniq-sidebar-enabled"
										name="<?php echo esc_attr( $this->option_name ); ?>[sidebar_enabled]"
										value="1" <?php checked( $options['sidebar_enabled'], '1' ); ?> />
									<?php esc_html_e( 'Mostrar la barra lateral en las p\u00e1ginas de servicio.', 'visioniq' ); ?>
								</label>
							</td>
						</tr>
					</table>

				</div>
				<!-- / extras -->

				<!-- ===================================================
					 SAVE BUTTON
					 =================================================== -->
				<p class="submit" style="margin-top:20px;">
					<?php submit_button( __( 'Guardar Cambios', 'visioniq' ), 'primary large', 'submit', false ); ?>
				</p>

			</form>
		</div>

		<!-- ==============================================================
			 INLINE JS — Tab switching & jQuery UI Sortable
			 ============================================================== -->
		<script type="text/javascript">
		jQuery( function( $ ) {

			// --- Tab switching ---
			$( '.visioniq-admin-tabs' ).on( 'click', 'a', function( e ) {
				e.preventDefault();
				var tab = $( this ).data( 'tab' );
				$( '.visioniq-admin-tabs .nav-tab' ).removeClass( 'nav-tab-active' );
				$( this ).addClass( 'nav-tab-active' );
				$( '.visioniq-tab-panel' ).hide();
				$( '#visioniq-tab-' + tab ).show();
			});

			// --- Sortable for home sections ---
			if ( $.fn.sortable ) {
				$( '#visioniq-home-sections-sortable tbody' ).sortable({
					handle: '.visioniq-sort-handle',
					placeholder: 'visioniq-sort-placeholder',
					axis: 'y',
					tolerance: 'pointer',
					cursor: 'grabbing',
					helper: function( e, tr ) {
						var $originals = tr.children();
						var $helper = tr.clone();
						$helper.children().each( function( index ) {
							$( this ).width( $originals.eq( index ).width() );
						});
						return $helper;
					},
					start: function() {
						$( this ).addClass( 'visioniq-sorting' );
					},
					stop: function() {
						$( this ).removeClass( 'visioniq-sorting' );
					}
				});
			}
		});
		</script>

		<!-- ==============================================================
			 INLINE CSS — Admin page styles
			 ============================================================== -->
		<style>
		.visioniq-admin-tabs {
			margin-bottom: 15px;
		}
		.visioniq-admin-tabs .nav-tab:focus {
			box-shadow: none;
		}
		#visioniq-home-sections-sortable tbody tr {
			cursor: default;
		}
		.visioniq-sort-handle {
			cursor: grab;
			text-align: center;
			vertical-align: middle;
		}
		.visioniq-sort-handle .dashicons {
			color: #999;
			vertical-align: middle;
		}
		.visioniq-sort-handle:hover .dashicons {
			color: #0073aa;
		}
		.visioniq-sort-placeholder {
			background: #f0f6fc !important;
			border: 2px dashed #0073aa;
			height: 42px;
			visibility: visible !important;
		}
		.visioniq-sorting tr {
			transition: none;
		}
		.visioniq-tab-panel {
			padding-top: 10px;
		}
		.visioniq-tab-panel h2 {
			margin-top: 0;
		}
		.visioniq-tab-panel h3 {
			margin-top: 24px;
		}
		</style>

		<?php
	}
}
