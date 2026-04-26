<?php
/**
 * VISIONiQ Theme Functions
 *
 * @package VISIONiQ
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme constants
define('VISIONIQ_VERSION', '1.0.0');
define('VISIONIQ_DIR', get_template_directory());
define('VISIONIQ_URI', get_template_directory_uri());

/* ==========================================================================
   1. THEME SETUP
   ========================================================================== */

if (!function_exists('visioniq_theme_setup')) {
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     */
    function visioniq_theme_setup() {
        // Add title tag support
        add_theme_support('title-tag');

        // Add post thumbnail support
        add_theme_support('post-thumbnails');
        add_image_size('visioniq-hero', 1920, 1080, true);
        add_image_size('visioniq-card', 600, 400, true);
        add_image_size('visioniq-gallery', 800, 600, true);
        add_image_size('visioniq-thumbnail', 400, 300, true);

        // Custom logo support
        add_theme_support('custom-logo', array(
            'height'      => 60,
            'width'       => 200,
            'flex-height' => true,
            'flex-width'  => true,
        ));

        // HTML5 support
        add_theme_support('html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ));

        // Custom background
        add_theme_support('custom-background', array(
            'default-color' => 'f5f6fa',
        ));

        // Wide alignment
        add_theme_support('align-wide');

        // Register navigation menus
        register_nav_menus(array(
            'primary' => esc_html__('Menú Principal (Desktop)', 'visioniq'),
            'mobile'  => esc_html__('Menú Móvil', 'visioniq'),
            'footer'  => esc_html__('Menú Footer', 'visioniq'),
        ));

        // Load text domain for translations
        load_theme_textdomain('visioniq', VISIONIQ_DIR . '/languages');
    }
}
add_action('after_setup_theme', 'visioniq_theme_setup');

/* ==========================================================================
   2. ENQUEUE SCRIPTS & STYLES
   ========================================================================== */

if (!function_exists('visioniq_enqueue_scripts')) {
    /**
     * Enqueue scripts and styles for the theme.
     *
     * Loading strategy:
     * 1. Tailwind fallback CSS (static) — ensures page renders even if CDN is blocked
     * 2. Theme stylesheet — custom glass effects, animations, theme variables
     * 3. Tailwind CDN script (JIT) — runtime compilation for optimal output
     * 4. Google Fonts — Plus Jakarta Sans
     * 5. Main JS — interactions, tilt effects, reveals
     */
    function visioniq_enqueue_scripts() {

        // 1. TAILWIND FALLBACK CSS — critical: renders page when CDN is blocked (incognito/adblockers)
        wp_enqueue_style(
            'visioniq-tailwind-fallback',
            VISIONIQ_URI . '/assets/css/tailwind-fallback.css',
            array(),
            VISIONIQ_VERSION
        );

        // 2. THEME STYLESHEET — liquid glass, animations, theme variables, custom components
        wp_enqueue_style(
            'visioniq-style',
            get_stylesheet_uri(),
            array('visioniq-tailwind-fallback'),
            VISIONIQ_VERSION
        );

        // 3. TAILWIND CDN (Play CDN — JIT compiler for runtime)
        //    Loaded as script in head. If blocked, the fallback CSS covers all layout.
        wp_enqueue_script('tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false);
        $tailwind_config = 'tailwind.config={theme:{extend:{fontFamily:{sans:["Plus Jakarta Sans","sans-serif"]},colors:{"glass-white":"#ffffff","glass-light":"#f8f9fc","glass-border":"#e2e8f0","ink":"#1a1f2e","ink-soft":"#4a5568"}}}}';
        wp_add_inline_script('tailwind-cdn', $tailwind_config, 'before');

        // 4. GOOGLE FONTS — Plus Jakarta Sans (all weights)
        wp_enqueue_style(
            'visioniq-google-fonts',
            'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap',
            array(),
            null
        );

        // 5. MAIN JAVASCRIPT — interactions, tilt 3D, reveals, menus, sliders
        wp_enqueue_script(
            'visioniq-main',
            VISIONIQ_URI . '/assets/js/main.js',
            array(),
            VISIONIQ_VERSION,
            true
        );

        // Pass theme data to JS
        $visioniq_options = get_option('visioniq_theme_options', array());
        wp_localize_script('visioniq-main', 'visioniqData', array(
            'ajaxUrl'  => admin_url('admin-ajax.php'),
            'themeUrl' => VISIONIQ_URI,
            'nonce'    => wp_create_nonce('visioniq_nonce'),
        ));

        // Comment reply script (for single pages with comments)
        if (is_singular() && comments_open() && get_option('thread_comments')) {
            wp_enqueue_script('comment-reply');
        }
    }
}
add_action('wp_enqueue_scripts', 'visioniq_enqueue_scripts');

/* ==========================================================================
   3. CUSTOM NAV WALKER — VisionIQ_Nav_Walker
   ========================================================================== */

if (!class_exists('VisionIQ_Nav_Walker')) {
    /**
     * Custom navigation walker for VISIONiQ theme.
     *
     * Supports:
     * - Desktop service dropdown menus
     * - Liquid glass CSS classes
     * - Proper ARIA attributes
     * - Active state highlighting
     */
    class VisionIQ_Nav_Walker extends Walker_Nav_Menu {

        /**
         * Start the element output.
         *
         * @param string   $output  Used to append additional content.
         * @param WP_Post  $item    Menu item data object.
         * @param int      $depth   Depth of menu item.
         * @param stdClass $args    An object of wp_nav_menu() arguments.
         * @param int      $id      Current item ID.
         */
        public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
            $classes = empty($item->classes) ? array() : (array) $item->classes;
            $classes[] = 'menu-item-' . $item->ID;

            // Check if this is a "Servicios" parent item with children
            $has_children = in_array('menu-item-has-children', $classes);
            $is_services_parent = false;

            // Detect services parent by checking if the item URL contains 'servicios'
            // or if it has the specific class assigned in WP admin
            if ($has_children && $depth === 0) {
                $is_services_parent = $this->is_services_menu_item($item);
            }

            $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));

            // Add nav-link class for styling
            if ($depth === 0) {
                $class_names .= ' nav-link';
            }

            $atts = array();
            $atts['title']        = !empty($item->attr_title) ? $item->attr_title : '';
            $atts['target']       = !empty($item->target)     ? $item->target     : '';
            $atts['rel']          = !empty($item->xfn)        ? $item->xfn        : '';
            $atts['href']         = !empty($item->url)        ? $item->url        : '';
            $atts['class']        = '';

            // Styling classes for desktop nav links
            if ($depth === 0) {
                $atts['class'] = 'text-[13px] uppercase tracking-widest text-ink/50 hover:text-ink transition-colors';
            } elseif ($depth === 1) {
                $atts['class'] = 'block text-sm text-ink/60 hover:text-ink transition-colors py-2';
            }

            // Add active class
            if (in_array('current-menu-item', $classes) || in_array('current_page_item', $classes)) {
                $atts['class'] .= ' nav-active';
            }

            // Services toggle button class
            if ($is_services_parent) {
                $atts['class'] .= ' desktop-services-toggle inline-flex items-center gap-1';
            }

            $attributes = '';
            foreach ($atts as $attr => $value) {
                if (!empty($value)) {
                    $value       = esc_attr($value);
                    $attributes .= ' ' . $attr . '="' . $value . '"';
                }
            }

            $title = apply_filters('the_title', $item->title, $item->ID);
            $title = apply_filters('nav_menu_item_title', $title, $item, $args, $depth);

            $item_output = $args->before;
            $item_output .= '<a' . $attributes . '>';

            // Add chevron icon for services parent
            if ($is_services_parent) {
                $item_output .= $title;
                $item_output .= ' <svg class="w-3 h-3 inline-block ml-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>';
            } else {
                $item_output .= $title;
            }

            $item_output .= '</a>';
            $item_output .= $args->after;

            $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
        }

        /**
         * Start sub-menu output.
         *
         * @param string   $output Used to append additional content.
         * @param int      $depth  Depth of menu item. Used for padding.
         * @param stdClass $args   An object of wp_nav_menu() arguments.
         */
        public function start_lvl(&$output, $depth = 0, $args = null) {
            $indent  = str_repeat("\t", $depth);
            $classes = array('sub-menu');

            if ($depth === 0) {
                $classes[] = 'service-nav-dropdown';
                $classes[] = 'liquid-glass';
                $output .= "\n$indent<div id=\"desktopServicesDropdown\" class=\"" . esc_attr(join(' ', $classes)) . "\">\n";
            } else {
                $classes[] = 'mobile-submenu';
                $output .= "\n$indent<ul class=\"" . esc_attr(join(' ', $classes)) . "\">\n";
            }
        }

        /**
         * End sub-menu output.
         *
         * @param string   $output Used to append additional content.
         * @param int      $depth  Depth of menu item.
         * @param stdClass $args   An object of wp_nav_menu() arguments.
         */
        public function end_lvl(&$output, $depth = 0, $args = null) {
            $indent = str_repeat("\t", $depth);
            if ($depth === 0) {
                $output .= "\n$indent</div>\n";
            } else {
                $output .= "\n$indent</ul>\n";
            }
        }

        /**
         * Check if a menu item is the "Servicios" parent item.
         *
         * @param WP_Post $item Menu item object.
         * @return bool
         */
        private function is_services_menu_item($item) {
            // Check by URL slug
            $url = $item->url;
            if (strpos($url, 'servicios') !== false) {
                return true;
            }
            // Check by title
            $title = strtolower($item->title);
            if ($title === 'servicios' || $title === 'services') {
                return true;
            }
            // Check by CSS class
            if (in_array('is-services-parent', (array) $item->classes)) {
                return true;
            }
            // Check by object ID (if set in theme options)
            $visioniq_options = get_option('visioniq_theme_options', array());
            $services_menu_id = isset($visioniq_options['services_menu_item_id']) ? intval($visioniq_options['services_menu_item_id']) : 0;
            if ($services_menu_id && $item->ID === $services_menu_id) {
                return true;
            }
            // Default: if it has children and depth is 0, assume it's a service parent
            return true;
        }
    }
}

/* ==========================================================================
   4. CUSTOM BODY CLASSES
   ========================================================================== */

if (!function_exists('visioniq_body_classes')) {
    /**
     * Add custom body classes based on current page template.
     *
     * @param array $classes Existing body classes.
     * @return array
     */
    function visioniq_body_classes($classes) {
        // Page template classes
        if (is_page()) {
            $page_slug = get_page_uri(get_queried_object_id());
            $classes[] = 'page-' . sanitize_html_class($page_slug);
        }

        // Homepage
        if (is_front_page() || is_home()) {
            $classes[] = 'page-home';
        }

        // Sidebar toggle
        $visioniq_options = get_option('visioniq_theme_options', array());
        if (isset($visioniq_options['disable_sidebar']) && $visioniq_options['disable_sidebar']) {
            $classes[] = 'no-sidebar';
        }

        // Theme palette
        $current_theme = isset($visioniq_options['color_palette']) ? $visioniq_options['color_palette'] : 'cobalto';
        $classes[] = 'theme-' . sanitize_html_class($current_theme);

        return $classes;
    }
}
add_filter('body_class', 'visioniq_body_classes');

/* ==========================================================================
   5. THEME OPTIONS — Admin Panel (Apariencia > Opciones del Theme)
   ========================================================================== */

if (!class_exists('VisionIQ_Theme_Options')) {
    /**
     * Theme Options Admin Panel Class.
     *
     * Creates an admin page under Appearance > Opciones del Theme with
     * comprehensive settings for the VISIONiQ theme.
     */
    class VisionIQ_Theme_Options {

        /**
         * Option name used in wp_options table.
         */
        private $option_name = 'visioniq_theme_options';

        /**
         * Default option values.
         */
        private $defaults = array(
            // Section order & visibility
            'section_order'       => 'hero,stats,services,portfolio,pricing,testimonials,faq,cta,contact',
            'section_visibility'  => array(
                'hero'       => 'on',
                'stats'      => 'on',
                'services'   => 'on',
                'portfolio'  => 'on',
                'pricing'    => 'on',
                'testimonials' => 'on',
                'sobre-nosotros' => 'on',
                'faq'        => 'on',
                'cta'        => 'on',
                'contact'    => 'on',
            ),

            // Layout options
            'disable_sidebar'     => false,
            'related_services'    => true,

            // Service page toggles
            'service_iframe'      => true,
            'service_carousel'    => true,
            'service_before_after'=> true,

            // Color palette
            'color_palette'       => 'cobalto',

            // Contact info
            'contact_email'       => 'info@visioniq.es',
            'contact_phone'       => '+34 910 000 000',
            'contact_address'     => 'Madrid, España',

            // Social media
            'social_instagram'    => '',
            'social_facebook'     => '',
            'social_linkedin'     => '',
            'social_youtube'      => '',
            'social_tiktok'       => '',
            'social_twitter'      => '',
            'social_whatsapp'     => '',

            // Services menu item ID (for dropdown detection)
            'services_menu_item_id' => 0,

            // Theme settings
            'disable_animations'  => false,
            'disable_parallax'    => false,
        );

        /**
         * Constructor — hooks into WordPress admin.
         */
        public function __construct() {
            add_action('admin_menu', array($this, 'add_admin_menu'));
            add_action('admin_init', array($this, 'register_settings'));
            add_action('admin_enqueue_scripts', array($this, 'admin_scripts'));
        }

        /**
         * Enqueue admin scripts and styles.
         *
         * @param string $hook Current admin page hook.
         */
        public function admin_scripts($hook) {
            if ($hook !== 'appearance_page_visioniq-theme-options') {
                return;
            }
            wp_enqueue_style('wp-color-picker');
            wp_enqueue_script('wp-color-picker');
            wp_add_inline_style('wp-admin', '
                .visioniq-admin-wrap { max-width: 800px; margin: 20px auto; }
                .visioniq-admin-wrap .visioniq-card { background: #fff; border: 1px solid #ccd0d4; border-radius: 12px; padding: 24px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
                .visioniq-admin-wrap h2 { margin-top: 0; padding-bottom: 12px; border-bottom: 1px solid #eee; }
                .visioniq-admin-wrap .form-table th { width: 220px; font-weight: 600; }
                .visioniq-admin-wrap .visioniq-section-toggle { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }
                .visioniq-admin-wrap .visioniq-section-toggle label { margin: 0; }
                .visioniq-admin-wrap .visioniq-description { color: #666; font-style: italic; margin-top: 4px; font-size: 12px; }
                .visioniq-admin-wrap .visioniq-notice { background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px 16px; margin-bottom: 20px; border-radius: 4px; }
            ');
        }

        /**
         * Add admin menu page.
         */
        public function add_admin_menu() {
            add_theme_page(
                esc_html__('Opciones del Theme', 'visioniq'),
                esc_html__('Opciones VISIONiQ', 'visioniq'),
                'edit_theme_options',
                'visioniq-theme-options',
                array($this, 'render_admin_page'),
                2
            );
        }

        /**
         * Register settings and fields.
         */
        public function register_settings() {
            register_setting(
                'visioniq_theme_options_group',
                $this->option_name,
                array($this, 'sanitize_options')
            );
        }

        /**
         * Sanitize and validate options on save.
         *
         * @param array $input Raw input.
         * @return array Sanitized options.
         */
        public function sanitize_options($input) {
            $sanitized = $this->defaults;
            $current   = get_option($this->option_name, $this->defaults);

            // Section order
            if (isset($input['section_order']) && is_string($input['section_order'])) {
                $sections = array_map('trim', explode(',', $input['section_order']));
                $allowed  = array('hero', 'stats', 'services', 'portfolio', 'pricing', 'testimonials', 'sobre-nosotros', 'faq', 'cta', 'contact');
                $valid    = array_filter($sections, function($s) use ($allowed) {
                    return in_array($s, $allowed);
                });
                $sanitized['section_order'] = implode(',', $valid);
            } else {
                $sanitized['section_order'] = $current['section_order'];
            }

            // Section visibility
            if (isset($input['section_visibility']) && is_array($input['section_visibility'])) {
                $sanitized['section_visibility'] = array_map(function($v) {
                    return $v === 'on' ? 'on' : 'off';
                }, $input['section_visibility']);
            }

            // Boolean toggles
            $bool_fields = array(
                'disable_sidebar',
                'related_services',
                'service_iframe',
                'service_carousel',
                'service_before_after',
                'disable_animations',
                'disable_parallax',
            );
            foreach ($bool_fields as $field) {
                $sanitized[$field] = !empty($input[$field]);
            }

            // Color palette
            $allowed_palettes = array('cobalto', 'sage', 'copper');
            if (isset($input['color_palette']) && in_array($input['color_palette'], $allowed_palettes)) {
                $sanitized['color_palette'] = $input['color_palette'];
            }

            // Contact info (sanitized text)
            $text_fields = array(
                'contact_email'   => 'sanitize_email',
                'contact_phone'   => 'sanitize_text_field',
                'contact_address' => 'sanitize_text_field',
            );
            foreach ($text_fields as $field => $sanitize_func) {
                if (isset($input[$field])) {
                    $sanitized[$field] = $sanitize_func($input[$field]);
                }
            }

            // Social media URLs
            $social_fields = array(
                'social_instagram', 'social_facebook', 'social_linkedin',
                'social_youtube', 'social_tiktok', 'social_twitter', 'social_whatsapp',
            );
            foreach ($social_fields as $field) {
                $sanitized[$field] = isset($input[$field]) ? esc_url_raw($input[$field]) : '';
            }

            // Services menu item ID
            if (isset($input['services_menu_item_id'])) {
                $sanitized['services_menu_item_id'] = absint($input['services_menu_item_id']);
            }

            return $sanitized;
        }

        /**
         * Get current options with defaults applied.
         *
         * @return array
         */
        public function get_options() {
            $saved = get_option($this->option_name, array());
            return wp_parse_args($saved, $this->defaults);
        }

        /**
         * Render the admin settings page.
         */
        public function render_admin_page() {
            $options = $this->get_options();
            ?>
            <div class="wrap visioniq-admin-wrap">
                <h1><span class="dashicons dashicons-admin-customizer" style="margin-right: 8px;"></span><?php esc_html_e('Opciones del Theme VISIONiQ', 'visioniq'); ?></h1>

                <div class="visioniq-notice">
                    <p><?php esc_html_e('Configura las secciones, visibilidad, contacto y opciones de visualización del tema VISIONiQ.', 'visioniq'); ?></p>
                </div>

                <form method="post" action="options.php">
                    <?php settings_fields('visioniq_theme_options_group'); ?>

                    <!-- ===== SECCIONES DEL HOME ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('📋 Secciones del Home', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="section_order"><?php esc_html_e('Orden de secciones', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="text" name="visioniq_theme_options[section_order]" id="section_order"
                                        value="<?php echo esc_attr($options['section_order']); ?>"
                                        class="regular-text" />
                                    <p class="visioniq-description">
                                        <?php esc_html_e('Nombres separados por coma: hero, stats, services, portfolio, pricing, testimonials, faq, cta, contact. Arrastra reordena en el Customizer.', 'visioniq'); ?>
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <h3 style="margin-top: 20px;"><?php esc_html_e('Visibilidad de secciones', 'visioniq'); ?></h3>
                        <?php
                        $all_sections = array(
                            'hero'        => __('Hero Principal', 'visioniq'),
                            'stats'       => __('Estadísticas', 'visioniq'),
                            'services'    => __('Servicios', 'visioniq'),
                            'portfolio'   => __('Portfolio', 'visioniq'),
                            'pricing'     => __('Precios', 'visioniq'),
                            'testimonials'=> __('Testimonios', 'visioniq'),
                            'sobre-nosotros' => __('Sobre Nosotros', 'visioniq'),
                            'faq'         => __('Preguntas Frecuentes', 'visioniq'),
                            'cta'         => __('Call to Action', 'visioniq'),
                            'contact'     => __('Contacto', 'visioniq'),
                        );
                        foreach ($all_sections as $key => $label) :
                            $checked = isset($options['section_visibility'][$key]) && $options['section_visibility'][$key] === 'on' ? 'checked' : '';
                        ?>
                        <div class="visioniq-section-toggle">
                            <input type="checkbox" name="visioniq_theme_options[section_visibility][<?php echo esc_attr($key); ?>]"
                                id="vis_<?php echo esc_attr($key); ?>" value="on" <?php echo $checked; ?> />
                            <label for="vis_<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- ===== LAYOUT ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('🎨 Layout', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php esc_html_e('Sidebar desactivado', 'visioniq'); ?></th>
                                <td>
                                    <label for="disable_sidebar">
                                        <input type="checkbox" name="visioniq_theme_options[disable_sidebar]" id="disable_sidebar"
                                            value="1" <?php checked($options['disable_sidebar']); ?> />
                                        <?php esc_html_e('Desactivar sidebar en todas las páginas', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Servicios relacionados', 'visioniq'); ?></th>
                                <td>
                                    <label for="related_services">
                                        <input type="checkbox" name="visioniq_theme_options[related_services]" id="related_services"
                                            value="1" <?php checked($options['related_services']); ?> />
                                        <?php esc_html_e('Mostrar servicios relacionados en páginas de servicio', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="color_palette"><?php esc_html_e('Paleta de colores', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <select name="visioniq_theme_options[color_palette]" id="color_palette">
                                        <option value="cobalto" <?php selected($options['color_palette'], 'cobalto'); ?>><?php esc_html_e('Cobalto (azul marino)', 'visioniq'); ?></option>
                                        <option value="sage" <?php selected($options['color_palette'], 'sage'); ?>><?php esc_html_e('Sage (verde salvia)', 'visioniq'); ?></option>
                                        <option value="copper" <?php selected($options['color_palette'], 'copper'); ?>><?php esc_html_e('Copper (cobre cálido)', 'visioniq'); ?></option>
                                    </select>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== SECCIONES DE SERVICIO ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('🔧 Secciones por página de servicio', 'visioniq'); ?></h2>
                        <p class="visioniq-description" style="margin-bottom: 16px;">
                            <?php esc_html_e('Activa o desactiva las secciones adicionales que aparecen en cada página de servicio individual.', 'visioniq'); ?>
                        </p>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php esc_html_e('Iframe / Tour 360', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[service_iframe]"
                                            value="1" <?php checked($options['service_iframe']); ?> />
                                        <?php esc_html_e('Mostrar sección iframe/tour embebido', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Carrusel de imágenes', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[service_carousel]"
                                            value="1" <?php checked($options['service_carousel']); ?> />
                                        <?php esc_html_e('Mostrar carrusel de galería', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Before / After', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[service_before_after]"
                                            value="1" <?php checked($options['service_before_after']); ?> />
                                        <?php esc_html_e('Mostrar slider antes/después', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== EFECTOS VISUALES ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('✨ Efectos Visuales', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row"><?php esc_html_e('Desactivar animaciones', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[disable_animations]"
                                            value="1" <?php checked($options['disable_animations']); ?> />
                                        <?php esc_html_e('Desactivar todas las animaciones (reveal, tilt, etc.)', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row"><?php esc_html_e('Desactivar parallax', 'visioniq'); ?></th>
                                <td>
                                    <label>
                                        <input type="checkbox" name="visioniq_theme_options[disable_parallax]"
                                            value="1" <?php checked($options['disable_parallax']); ?> />
                                        <?php esc_html_e('Desactivar efectos parallax e imágenes con movimiento', 'visioniq'); ?>
                                    </label>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== CONTACTO ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('📞 Información de Contacto', 'visioniq'); ?></h2>
                        <p class="visioniq-description" style="margin-bottom: 16px;">
                            <?php esc_html_e('Estos datos se muestran en el footer y en las secciones de contacto del sitio.', 'visioniq'); ?>
                        </p>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="contact_email"><?php esc_html_e('Email', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="email" name="visioniq_theme_options[contact_email]" id="contact_email"
                                        value="<?php echo esc_attr($options['contact_email']); ?>" class="regular-text" />
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="contact_phone"><?php esc_html_e('Teléfono', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="text" name="visioniq_theme_options[contact_phone]" id="contact_phone"
                                        value="<?php echo esc_attr($options['contact_phone']); ?>" class="regular-text" />
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">
                                    <label for="contact_address"><?php esc_html_e('Dirección', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="text" name="visioniq_theme_options[contact_address]" id="contact_address"
                                        value="<?php echo esc_attr($options['contact_address']); ?>" class="regular-text" />
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== REDES SOCIALES ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('🌐 Redes Sociales', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <?php
                            $social_networks = array(
                                'social_instagram' => 'Instagram',
                                'social_facebook'  => 'Facebook',
                                'social_linkedin'  => 'LinkedIn',
                                'social_youtube'   => 'YouTube',
                                'social_tiktok'    => 'TikTok',
                                'social_twitter'   => 'X (Twitter)',
                                'social_whatsapp'  => 'WhatsApp',
                            );
                            foreach ($social_networks as $key => $label) :
                            ?>
                            <tr>
                                <th scope="row">
                                    <label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
                                </th>
                                <td>
                                    <input type="url" name="visioniq_theme_options[<?php echo esc_attr($key); ?>]"
                                        id="<?php echo esc_attr($key); ?>"
                                        value="<?php echo esc_attr($options[$key]); ?>"
                                        class="regular-text" placeholder="https://..." />
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>

                    <!-- ===== AVANZADO ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('⚙️ Avanzado', 'visioniq'); ?></h2>
                        <table class="form-table">
                            <tr>
                                <th scope="row">
                                    <label for="services_menu_item_id"><?php esc_html_e('ID del item "Servicios"', 'visioniq'); ?></label>
                                </th>
                                <td>
                                    <input type="number" name="visioniq_theme_options[services_menu_item_id]"
                                        id="services_menu_item_id"
                                        value="<?php echo esc_attr($options['services_menu_item_id']); ?>"
                                        class="small-text" min="0" />
                                    <p class="visioniq-description">
                                        <?php esc_html_e('ID numérico del item de menú "Servicios" en Apariencia > Menús. Se usa para el dropdown del menú desktop.', 'visioniq'); ?>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <!-- ===== SHORTCODE BUILDER ===== -->
                    <div class="visioniq-card">
                        <h2><?php esc_html_e('📎 Shortcode Builder', 'visioniq'); ?></h2>
                        <p class="visioniq-description" style="margin-bottom: 16px;">
                            <?php esc_html_e('Usa estos shortcodes en cualquier página o entrada para insertar secciones del tema. Copia y pega el código en el editor.', 'visioniq'); ?>
                        </p>
                        <table class="widefat fixed striped" style="margin-bottom:0;">
                            <thead>
                                <tr>
                                    <th style="width:25%;"><?php esc_html_e('Shortcode', 'visioniq'); ?></th>
                                    <th style="width:20%;"><?php esc_html_e('Atributos', 'visioniq'); ?></th>
                                    <th><?php esc_html_e('Descripción / Ejemplo', 'visioniq'); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>[visioniq_related_services]</code></td>
                                    <td><code>ids</code>, <code>count</code>, <code>title</code></td>
                                    <td>
                                        <?php esc_html_e('Muestra una cuadrícula de tarjetas de servicios. Ejemplo:', 'visioniq'); ?><br>
                                        <code style="font-size:11px;word-break:break-all;">[visioniq_related_services ids="tour-virtual-360,home-staging-virtual,fotografia-inmobiliaria" count="3" title="Servicios Relacionados"]</code>
                                    </td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_presupuesto]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Sección CTA "Solicitar Presupuesto" con estilo glassmorphism.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_testimonios]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Muestra 3 tarjetas de testimonios con estilo glassmorphism.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_precios]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Muestra 3 tarjetas de precios (Básico, Profesional, Premium) con glassmorphism.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_contacto]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Sección de contacto simplificada con formulario e información.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_sobre_nosotros]</code></td>
                                    <td><?php esc_html_e('Ninguno', 'visioniq'); ?></td>
                                    <td><?php esc_html_e('Sección resumida "Sobre Nosotros" con estadísticas y misión/visión/valores.', 'visioniq'); ?></td>
                                </tr>
                                <tr>
                                    <td><code>[visioniq_section]</code></td>
                                    <td><code>type</code>, <code>title</code></td>
                                    <td>
                                        <?php esc_html_e('Inserta una sección completa del tema. Tipos disponibles: presupuesto, testimonios, portfolio, precios, contacto, sobre-nosotros. Ejemplo:', 'visioniq'); ?><br>
                                        <code style="font-size:11px;word-break:break-all;">[visioniq_section type="presupuesto" title="Solicita tu Presupuesto"]</code>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <?php submit_button(__('Guardar Cambios', 'visioniq')); ?>
                </form>
            </div>
            <?php
        }
    }

    // Initialize the admin panel
    new VisionIQ_Theme_Options();
}

/* ==========================================================================
   6. CUSTOMIZER SUPPORT
   ========================================================================== */

if (!function_exists('visioniq_customize_register')) {
    /**
     * Register Customizer settings and controls.
     *
     * @param WP_Customize_Manager $wp_customize Customizer object.
     */
    function visioniq_customize_register($wp_customize) {

        // --- VISIONiQ Panel ---
        $wp_customize->add_panel('visioniq_panel', array(
            'title'    => esc_html__('VISIONiQ', 'visioniq'),
            'priority' => 30,
        ));

        // --- Color Palette Section ---
        $wp_customize->add_section('visioniq_colors', array(
            'title' => esc_html__('Paleta de Colores', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $wp_customize->add_setting('visioniq_color_palette', array(
            'default'           => 'cobalto',
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'refresh',
        ));

        $wp_customize->add_control('visioniq_color_palette', array(
            'label'   => esc_html__('Tema de color', 'visioniq'),
            'section' => 'visioniq_colors',
            'type'    => 'select',
            'choices' => array(
                'cobalto' => esc_html__('Cobalto (azul marino)', 'visioniq'),
                'sage'    => esc_html__('Sage (verde salvia)', 'visioniq'),
                'copper'  => esc_html__('Copper (cobre cálido)', 'visioniq'),
            ),
        ));

        // --- Contact Section ---
        $wp_customize->add_section('visioniq_contact', array(
            'title' => esc_html__('Información de Contacto', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $contact_fields = array(
            'visioniq_email'   => array('label' => __('Email', 'visioniq'), 'default' => 'info@visioniq.es'),
            'visioniq_phone'   => array('label' => __('Teléfono', 'visioniq'), 'default' => '+34 910 000 000'),
            'visioniq_address' => array('label' => __('Dirección', 'visioniq'), 'default' => 'Madrid, España'),
        );

        foreach ($contact_fields as $setting_id => $field) {
            $wp_customize->add_setting($setting_id, array(
                'default'           => $field['default'],
                'sanitize_callback' => 'sanitize_text_field',
            ));
            $wp_customize->add_control($setting_id, array(
                'label'   => $field['label'],
                'section' => 'visioniq_contact',
                'type'    => 'text',
            ));
        }

        $wp_customize->add_setting('visioniq_forms_recipient_email', array(
            'default'           => 'info@visioniq.es',
            'sanitize_callback' => 'sanitize_email',
        ));
        $wp_customize->add_control('visioniq_forms_recipient_email', array(
            'label'       => esc_html__('Email receptor formularios', 'visioniq'),
            'description' => esc_html__('Dirección que recibirá solicitudes de contacto y presupuesto.', 'visioniq'),
            'section'     => 'visioniq_contact',
            'type'        => 'email',
        ));

        // --- Footer Section ---
        $wp_customize->add_section('visioniq_footer', array(
            'title' => esc_html__('Footer', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $wp_customize->add_setting('visioniq_footer_text', array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_textarea_field',
        ));
        $wp_customize->add_control('visioniq_footer_text', array(
            'label'   => esc_html__('Texto adicional del footer', 'visioniq'),
            'section' => 'visioniq_footer',
            'type'    => 'textarea',
        ));

        // --- Social Links Section ---
        $wp_customize->add_section('visioniq_social', array(
            'title' => esc_html__('Redes Sociales', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $social_links = array(
            'visioniq_instagram' => 'Instagram',
            'visioniq_facebook'  => 'Facebook',
            'visioniq_linkedin'  => 'LinkedIn',
            'visioniq_youtube'   => 'YouTube',
            'visioniq_tiktok'    => 'TikTok',
        );

        foreach ($social_links as $setting_id => $label) {
            $wp_customize->add_setting($setting_id, array(
                'default'           => '',
                'sanitize_callback' => 'esc_url_raw',
            ));
            $wp_customize->add_control($setting_id, array(
                'label'       => $label,
                'section'     => 'visioniq_social',
                'type'        => 'url',
                'input_attrs' => array('placeholder' => 'https://...'),
            ));
        }

        // --- Typography Section ---
        $wp_customize->add_section('visioniq_typography', array(
            'title' => esc_html__('Tipografía', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $wp_customize->add_setting('visioniq_base_font_size', array(
            'default'           => '16',
            'sanitize_callback' => 'absint',
        ));
        $wp_customize->add_control('visioniq_base_font_size', array(
            'label'       => esc_html__('Tamaño de letra base (px)', 'visioniq'),
            'section'     => 'visioniq_typography',
            'type'        => 'number',
            'input_attrs' => array('min' => 12, 'max' => 22, 'step' => 1),
        ));

        $wp_customize->add_setting('visioniq_heading_scale', array(
            'default'           => '1.1',
            'sanitize_callback' => 'floatval',
        ));
        $wp_customize->add_control('visioniq_heading_scale', array(
            'label'       => esc_html__('Escala de títulos', 'visioniq'),
            'description' => esc_html__('Multiplicador del tamaño de títulos (1.0 = normal)', 'visioniq'),
            'section'     => 'visioniq_typography',
            'type'        => 'number',
            'input_attrs' => array('min' => 0.8, 'max' => 1.5, 'step' => 0.05),
        ));

        // --- Header Colors Section ---
        $wp_customize->add_section('visioniq_header_colors', array(
            'title' => esc_html__('Colores del Header', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $wp_customize->add_setting('visioniq_header_bg', array(
            'default'           => 'rgba(255,255,255,0.72)',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_header_bg', array(
            'label'   => esc_html__('Color de fondo del header', 'visioniq'),
            'section' => 'visioniq_header_colors',
        )));

        $wp_customize->add_setting('visioniq_header_text', array(
            'default'           => '#1a1f2e',
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_header_text', array(
            'label'   => esc_html__('Color de texto del header', 'visioniq'),
            'section' => 'visioniq_header_colors',
        )));

        $wp_customize->add_setting('visioniq_header_link', array(
            'default'           => 'rgba(26,31,46,0.5)',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_header_link', array(
            'label'   => esc_html__('Color de enlaces del header', 'visioniq'),
            'section' => 'visioniq_header_colors',
        )));

        // --- Footer Colors Section ---
        $wp_customize->add_section('visioniq_footer_colors', array(
            'title' => esc_html__('Colores del Footer', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $wp_customize->add_setting('visioniq_footer_bg', array(
            'default'           => 'rgba(255,255,255,0.72)',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_footer_bg', array(
            'label'   => esc_html__('Color de fondo del footer', 'visioniq'),
            'section' => 'visioniq_footer_colors',
        )));

        $wp_customize->add_setting('visioniq_footer_text', array(
            'default'           => '#1a1f2e',
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_footer_text', array(
            'label'   => esc_html__('Color de texto del footer', 'visioniq'),
            'section' => 'visioniq_footer_colors',
        )));

        $wp_customize->add_setting('visioniq_footer_link', array(
            'default'           => 'rgba(26,31,46,0.5)',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_footer_link', array(
            'label'   => esc_html__('Color de enlaces del footer', 'visioniq'),
            'section' => 'visioniq_footer_colors',
        )));

        $wp_customize->add_setting('visioniq_footer_heading', array(
            'default'           => 'rgba(26,31,46,0.4)',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_footer_heading', array(
            'label'   => esc_html__('Color de títulos del footer', 'visioniq'),
            'section' => 'visioniq_footer_colors',
        )));

        // --- Sidebar Colors Section ---
        $wp_customize->add_section('visioniq_sidebar_colors', array(
            'title' => esc_html__('Colores del Sidebar', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $wp_customize->add_setting('visioniq_sidebar_text', array(
            'default'           => '#1a1f2e',
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_sidebar_text', array(
            'label'   => esc_html__('Color de texto del sidebar', 'visioniq'),
            'section' => 'visioniq_sidebar_colors',
        )));

        $wp_customize->add_setting('visioniq_sidebar_link', array(
            'default'           => 'rgba(26,31,46,0.55)',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_sidebar_link', array(
            'label'   => esc_html__('Color de enlaces del sidebar', 'visioniq'),
            'section' => 'visioniq_sidebar_colors',
        )));

        $wp_customize->add_setting('visioniq_sidebar_heading', array(
            'default'           => '#1a1f2e',
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_sidebar_heading', array(
            'label'   => esc_html__('Color de títulos del sidebar', 'visioniq'),
            'section' => 'visioniq_sidebar_colors',
        )));

        // --- Section Colors (Global) ---
        $wp_customize->add_section('visioniq_section_colors', array(
            'title' => esc_html__('Colores de Secciones', 'visioniq'),
            'panel' => 'visioniq_panel',
        ));

        $wp_customize->add_setting('visioniq_section_title', array(
            'default'           => '#1a1f2e',
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_section_title', array(
            'label'   => esc_html__('Color de títulos de sección', 'visioniq'),
            'section' => 'visioniq_section_colors',
        )));

        $wp_customize->add_setting('visioniq_section_text', array(
            'default'           => 'rgba(26,31,46,0.6)',
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_section_text', array(
            'label'   => esc_html__('Color de texto de sección', 'visioniq'),
            'section' => 'visioniq_section_colors',
        )));

        $wp_customize->add_setting('visioniq_section_accent', array(
            'default'           => '#0f1f3d',
            'sanitize_callback' => 'sanitize_hex_color',
        ));
        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'visioniq_section_accent', array(
            'label'   => esc_html__('Color de acento (botones, badges)', 'visioniq'),
            'section' => 'visioniq_section_colors',
        )));

    }
}
add_action('customize_register', 'visioniq_customize_register');

/**
 * Output Customizer color palette as inline CSS / data-theme attribute.
 */
if (!function_exists('visioniq_customizer_css')) {
    function visioniq_customizer_css() {
        $palette = get_theme_mod('visioniq_color_palette', 'cobalto');
        // Sync with theme options if needed
        $options = get_option('visioniq_theme_options', array());
        if (isset($options['color_palette'])) {
            $palette = $options['color_palette'];
        }

        $theme_css_map = array(
            'sage'   => ':root { --t-bg:#f5f7f5; --t-bg-alt1:#edf2ed; --t-bg-alt2:#e5ede5; --t-card-bg:rgba(255,255,255,0.72); --t-card-bg-solid:rgba(255,255,255,0.85); --t-card-bg-dark:rgba(255,255,255,0.92); --t-card-border:rgba(30,60,40,0.07); --t-ink:#1a3d2a; --t-ink-soft:#3a6a50; --t-ink-subtle:#98a89f; --t-ink-ultra:#c6cfca; --t-accent:#1a3d2a; --t-accent-hover:rgba(26,61,42,0.8); --t-blob1:rgba(160,220,170,0.5); --t-blob2:rgba(180,210,160,0.4); --t-blob3:rgba(170,200,190,0.45); --t-blob4:rgba(210,220,180,0.3); --t-section-tint1:rgba(180,220,180,0.18); --t-section-tint2:rgba(200,220,170,0.13); --t-section-tint3:rgba(220,215,200,0.22); --t-gradient-from:#1a3d2a; --t-gradient-mid:#2a5a3e; --t-gradient-to:#4a7a5a; --t-badge-bg:rgba(26,61,42,0.05); --t-badge-border:rgba(26,61,42,0.09); --t-popular:linear-gradient(135deg,#1a3d2a,#2a5a3e); --t-nav-line:rgba(26,61,42,0.15); --t-divider:rgba(26,61,42,0.08); --t-glass-hover-bg:rgba(255,255,255,0.88); --t-glass-hover-shadow:rgba(26,61,42,0.14); }',
            'copper' => ':root { --t-bg:#f7f4f1; --t-bg-alt1:#f2ede8; --t-bg-alt2:#ede5dd; --t-card-bg:rgba(255,255,255,0.72); --t-card-bg-solid:rgba(255,255,255,0.85); --t-card-bg-dark:rgba(255,255,255,0.92); --t-card-border:rgba(80,50,30,0.07); --t-ink:#3d2a1a; --t-ink-soft:#6a5040; --t-ink-subtle:#a89f98; --t-ink-ultra:#cfcac6; --t-accent:#3d2a1a; --t-accent-hover:rgba(61,42,26,0.8); --t-blob1:rgba(240,200,160,0.5); --t-blob2:rgba(220,180,160,0.4); --t-blob3:rgba(230,195,170,0.45); --t-blob4:rgba(210,190,170,0.3); --t-section-tint1:rgba(240,210,180,0.18); --t-section-tint2:rgba(230,195,170,0.13); --t-section-tint3:rgba(240,220,200,0.22); --t-gradient-from:#3d2a1a; --t-gradient-mid:#6a4530; --t-gradient-to:#8a6a50; --t-badge-bg:rgba(61,42,26,0.05); --t-badge-border:rgba(61,42,26,0.09); --t-popular:linear-gradient(135deg,#3d2a1a,#6a4530); --t-nav-line:rgba(61,42,26,0.15); --t-divider:rgba(61,42,26,0.08); --t-glass-hover-bg:rgba(255,255,255,0.88); --t-glass-hover-shadow:rgba(61,42,26,0.14); }',
        );

        if ($palette !== 'cobalto' && isset($theme_css_map[$palette])) {
            wp_add_inline_style('visioniq-style', $theme_css_map[$palette]);
        }

        // Customizer color overrides
        $custom_css = '';

        // Typography
        $base_font = get_theme_mod('visioniq_base_font_size', '16');
        $custom_css .= ':root { --t-base-font-size: ' . intval($base_font) . 'px; }';
        $custom_css .= 'body { font-size: ' . intval($base_font) . 'px !important; }';
        $heading_scale = get_theme_mod('visioniq_heading_scale', '1.1');
        if ($heading_scale != '1.1') {
            $custom_css .= '.text-gradient, h1, h2, h3, h4, h5, h6 { font-size: calc(inherit * ' . floatval($heading_scale) . '); }';
        }

        // Header colors
        $header_bg = get_theme_mod('visioniq_header_bg', '');
        if ($header_bg) {
            $custom_css .= 'nav .liquid-glass-dark, header .liquid-glass-dark { background: ' . esc_attr($header_bg) . ' !important; }';
        }
        $header_text = get_theme_mod('visioniq_header_text', '');
        if ($header_text) {
            $custom_css .= 'nav .text-ink, header .text-ink { color: ' . esc_attr($header_text) . ' !important; }';
        }
        $header_link = get_theme_mod('visioniq_header_link', '');
        if ($header_link) {
            $custom_css .= 'nav .nav-link, header .nav-link { color: ' . esc_attr($header_link) . ' !important; }';
        }

        // Footer colors
        $footer_bg = get_theme_mod('visioniq_footer_bg', '');
        if ($footer_bg) {
            $custom_css .= 'footer .liquid-glass { background: ' . esc_attr($footer_bg) . ' !important; }';
        }
        $footer_text = get_theme_mod('visioniq_footer_text', '');
        if ($footer_text) {
            $custom_css .= 'footer p, footer span { color: ' . esc_attr($footer_text) . ' !important; }';
        }
        $footer_link = get_theme_mod('visioniq_footer_link', '');
        if ($footer_link) {
            $custom_css .= 'footer a:not(.cta-btn) { color: ' . esc_attr($footer_link) . ' !important; }';
        }
        $footer_heading = get_theme_mod('visioniq_footer_heading', '');
        if ($footer_heading) {
            $custom_css .= 'footer .uppercase { color: ' . esc_attr($footer_heading) . ' !important; }';
        }

        // Sidebar colors
        $sidebar_text = get_theme_mod('visioniq_sidebar_text', '');
        if ($sidebar_text) {
            $custom_css .= '.visioniq-sidebar { color: ' . esc_attr($sidebar_text) . ' !important; }';
        }
        $sidebar_link = get_theme_mod('visioniq_sidebar_link', '');
        if ($sidebar_link) {
            $custom_css .= '.visioniq-sidebar a, .visioniq-sidebar .service-name { color: ' . esc_attr($sidebar_link) . ' !important; }';
        }
        $sidebar_heading = get_theme_mod('visioniq_sidebar_heading', '');
        if ($sidebar_heading) {
            $custom_css .= '.visioniq-sidebar h3, .visioniq-sidebar .widget-title { color: ' . esc_attr($sidebar_heading) . ' !important; }';
        }

        // Section colors
        $section_title = get_theme_mod('visioniq_section_title', '');
        if ($section_title) {
            $custom_css .= '.text-gradient { background: ' . esc_attr($section_title) . ' !important; -webkit-background-clip: text !important; -webkit-text-fill-color: transparent !important; background-clip: text !important; }';
        }
        $section_text = get_theme_mod('visioniq_section_text', '');
        if ($section_text) {
            $custom_css .= '.prose, .prose p, .prose li, .prose span { color: ' . esc_attr($section_text) . ' !important; }';
        }
        $section_accent = get_theme_mod('visioniq_section_accent', '');
        if ($section_accent) {
            $custom_css .= ':root { --t-accent: ' . esc_attr($section_accent) . ' !important; --t-ink: ' . esc_attr($section_accent) . ' !important; }';
        }

        if ($custom_css) {
            wp_add_inline_style('visioniq-style', $custom_css);
        }
    }
}
add_action('wp_enqueue_scripts', 'visioniq_customizer_css', 20);

/* ==========================================================================
   7. HELPER FUNCTIONS
   ========================================================================== */

if (!function_exists('visioniq_get_option')) {
    /**
     * Get a theme option value with fallback.
     *
     * @param string $key     Option key.
     * @param mixed  $default Default value.
     * @return mixed
     */
    function visioniq_get_option($key, $default = null) {
        $options = get_option('visioniq_theme_options', array());
        if (isset($options[$key])) {
            return $options[$key];
        }
        return $default;
    }
}

if (!function_exists('visioniq_get_sections')) {
    /**
     * Get ordered and visible sections for the home page.
     *
     * @return array Array of visible section slugs in order.
     */
    function visioniq_get_sections() {
        $options     = get_option('visioniq_theme_options', array());
        $order       = isset($options['section_order']) ? $options['section_order'] : 'hero,stats,services,portfolio,pricing,testimonials,faq,cta,contact';
        $visibility  = isset($options['section_visibility']) ? $options['section_visibility'] : array();

        $sections    = array_map('trim', explode(',', $order));
        $visible     = array();

        foreach ($sections as $section) {
            if (empty($section)) {
                continue;
            }
            // Show if explicitly on, or if visibility not configured (default = show)
            if (!isset($visibility[$section]) || $visibility[$section] === 'on') {
                $visible[] = $section;
            }
        }

        return $visible;
    }
}

if (!function_exists('visioniq_is_section_visible')) {
    /**
     * Check if a specific section should be displayed.
     *
     * @param string $section Section slug.
     * @return bool
     */
    function visioniq_is_section_visible($section) {
        $options    = get_option('visioniq_theme_options', array());
        $visibility = isset($options['section_visibility']) ? $options['section_visibility'] : array();

        // If not configured, default to visible
        if (!isset($visibility[$section])) {
            return true;
        }

        return $visibility[$section] === 'on';
    }
}

if (!function_exists('visioniq_get_forms_recipient_email')) {
    /**
     * Resolve destination email for contact/quote forms.
     *
     * @return string
     */
    function visioniq_get_forms_recipient_email() {
        $recipient = sanitize_email(get_theme_mod('visioniq_forms_recipient_email', ''));

        if (empty($recipient)) {
            $recipient = sanitize_email(visioniq_get_option('contact_email', ''));
        }
        if (empty($recipient)) {
            $recipient = sanitize_email(get_theme_mod('visioniq_email', ''));
        }
        if (empty($recipient)) {
            $recipient = sanitize_email(get_option('admin_email'));
        }

        return $recipient;
    }
}

if (!function_exists('visioniq_get_form_feedback_html')) {
    /**
     * Render traditional redirect feedback for a form.
     *
     * @param string $form_type Form key: contact|quote.
     * @return string
     */
    function visioniq_get_form_feedback_html($form_type) {
        if (!isset($_GET['visioniq_form_status'], $_GET['visioniq_form_type'])) {
            return '';
        }

        $status      = sanitize_key(wp_unslash($_GET['visioniq_form_status']));
        $current     = sanitize_key(wp_unslash($_GET['visioniq_form_type']));
        $message_raw = isset($_GET['visioniq_form_message']) ? wp_unslash($_GET['visioniq_form_message']) : '';
        $message     = sanitize_text_field($message_raw);

        if ($current !== $form_type || !in_array($status, array('success', 'error'), true)) {
            return '';
        }

        if (empty($message)) {
            $message = ($status === 'success')
                ? __('Tu solicitud se ha enviado correctamente. Te responderemos en breve.', 'visioniq')
                : __('No hemos podido enviar tu solicitud. Revisa los datos e inténtalo de nuevo.', 'visioniq');
        }

        $classes = ($status === 'success')
            ? 'border border-emerald-200 bg-emerald-50 text-emerald-700'
            : 'border border-red-200 bg-red-50 text-red-700';

        return sprintf(
            '<div class="%1$s rounded-2xl px-4 py-3 text-sm mb-4">%2$s</div>',
            esc_attr($classes),
            esc_html($message)
        );
    }
}

if (!function_exists('visioniq_get_form_service_labels')) {
    /**
     * Service labels used in contact and quote forms.
     *
     * @return array
     */
    function visioniq_get_form_service_labels() {
        return array(
            'tour-virtual-360'            => 'Tour Virtual 360°',
            'home-staging-virtual'        => 'Home Staging Virtual',
            'fotografia-inmobiliaria'     => 'Fotografía Inmobiliaria',
            'retoque-fotografico-ia'      => 'Retoque Fotográfico IA',
            'fotografia-video-drone'      => 'Fotografía/Video Drone',
            'planos-2d-3d'                => 'Planos 2D/3D',
            'video-inmobiliario'          => 'Video Inmobiliario',
            'marketing-inmobiliario-digital' => 'Marketing Inmobiliario Digital',
            'pack-completo'               => 'Pack Completo',
        );
    }
}

if (!function_exists('visioniq_build_form_email_html')) {
    /**
     * Build styled HTML email for form submissions.
     *
     * @param string $title Email title.
     * @param string $subtitle Email subtitle.
     * @param array  $rows Table rows.
     * @return string
     */
    function visioniq_build_form_email_html($title, $subtitle, $rows) {
        $table_rows = '';
        foreach ($rows as $label => $value) {
            if ($value === '' || $value === null) {
                continue;
            }
            $safe_label = esc_html($label);
            $safe_value = nl2br(esc_html((string) $value));
            $table_rows .= '<tr>'
                . '<td style="padding:12px 14px;border-bottom:1px solid #eef2f7;background:#f8fafc;font-weight:600;color:#1e293b;width:32%;">' . $safe_label . '</td>'
                . '<td style="padding:12px 14px;border-bottom:1px solid #eef2f7;color:#334155;">' . $safe_value . '</td>'
                . '</tr>';
        }

        return '<!DOCTYPE html><html><body style="margin:0;padding:24px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">'
            . '<div style="max-width:760px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;">'
            . '<div style="padding:24px 28px;background:linear-gradient(135deg,#0f172a,#1e3a8a,#312e81);color:#ffffff;">'
            . '<h1 style="margin:0;font-size:22px;line-height:1.25;">' . esc_html($title) . '</h1>'
            . '<p style="margin:10px 0 0;font-size:14px;opacity:.92;">' . esc_html($subtitle) . '</p>'
            . '</div>'
            . '<div style="padding:24px 28px;">'
            . '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">'
            . $table_rows
            . '</table>'
            . '<p style="margin:18px 0 0;color:#64748b;font-size:12px;">Enviado desde el sitio ' . esc_html(home_url('/')) . '</p>'
            . '</div>'
            . '</div>'
            . '</body></html>';
    }
}

if (!function_exists('visioniq_validate_form_submission')) {
    /**
     * Validate and sanitize form payload.
     *
     * @param array  $request Request data.
     * @param string $form_type Form type.
     * @return array|WP_Error
     */
    function visioniq_validate_form_submission($request, $form_type) {
        $request = wp_unslash($request);

        if (!isset($request['visioniq_form_nonce']) || !wp_verify_nonce($request['visioniq_form_nonce'], 'visioniq_submit_form')) {
            return new WP_Error('invalid_nonce', __('Token de seguridad inválido.', 'visioniq'));
        }

        $honeypot = isset($request['visioniq_website']) ? trim((string) $request['visioniq_website']) : '';
        if ($honeypot !== '') {
            return new WP_Error('spam_detected', __('Solicitud bloqueada.', 'visioniq'));
        }

        $services_map = visioniq_get_form_service_labels();

        if ($form_type === 'contact') {
            $name    = isset($request['contact_name']) ? sanitize_text_field($request['contact_name']) : '';
            $email   = isset($request['contact_email']) ? sanitize_email($request['contact_email']) : '';
            $phone   = isset($request['contact_phone']) ? sanitize_text_field($request['contact_phone']) : '';
            $service = isset($request['contact_service']) ? sanitize_key($request['contact_service']) : '';
            $message = isset($request['contact_message']) ? sanitize_textarea_field($request['contact_message']) : '';

            if ($name === '') {
                return new WP_Error('missing_name', __('El nombre es obligatorio.', 'visioniq'));
            }
            if ($email === '' || !is_email($email)) {
                return new WP_Error('invalid_email', __('El email no es válido.', 'visioniq'));
            }
            if ($message === '') {
                return new WP_Error('missing_message', __('El mensaje es obligatorio.', 'visioniq'));
            }

            return array(
                'name'    => $name,
                'email'   => $email,
                'phone'   => $phone,
                'service' => isset($services_map[$service]) ? $services_map[$service] : '',
                'message' => $message,
            );
        }

        if ($form_type === 'quote') {
            $property_map = array(
                'piso'    => 'Piso / Apartamento',
                'casa'    => 'Casa / Chalet',
                'atico'   => 'Ático',
                'duplex'  => 'Dúplex',
                'estudio' => 'Estudio / Loft',
                'local'   => 'Local comercial',
                'oficina' => 'Oficina',
                'terreno' => 'Terreno / Solar',
                'nave'    => 'Nave industrial',
                'otro'    => 'Otro',
            );
            $urgency_map = array(
                'normal'  => 'Sin prisa (entrega estándar)',
                'semana'  => 'Esta semana',
                'urgente' => 'Urgente (1-2 días)',
            );

            $name          = isset($request['quote_name']) ? sanitize_text_field($request['quote_name']) : '';
            $email         = isset($request['quote_email']) ? sanitize_email($request['quote_email']) : '';
            $phone         = isset($request['quote_phone']) ? sanitize_text_field($request['quote_phone']) : '';
            $company       = isset($request['quote_company']) ? sanitize_text_field($request['quote_company']) : '';
            $property_type = isset($request['quote_property_type']) ? sanitize_key($request['quote_property_type']) : '';
            $size          = isset($request['quote_property_size']) ? absint($request['quote_property_size']) : 0;
            $address       = isset($request['quote_address']) ? sanitize_text_field($request['quote_address']) : '';
            $rooms         = isset($request['quote_rooms']) ? absint($request['quote_rooms']) : 0;
            $urgency       = isset($request['quote_urgency']) ? sanitize_key($request['quote_urgency']) : 'normal';
            $date          = isset($request['quote_date']) ? sanitize_text_field($request['quote_date']) : '';
            $message       = isset($request['quote_message']) ? sanitize_textarea_field($request['quote_message']) : '';
            $privacy       = !empty($request['quote_privacy']);

            $services_input  = isset($request['quote_services']) && is_array($request['quote_services']) ? $request['quote_services'] : array();
            $services_labels = array();
            foreach ($services_input as $service_key) {
                $service_key = sanitize_key($service_key);
                if (isset($services_map[$service_key])) {
                    $services_labels[] = $services_map[$service_key];
                }
            }

            if ($name === '') {
                return new WP_Error('missing_name', __('El nombre es obligatorio.', 'visioniq'));
            }
            if ($email === '' || !is_email($email)) {
                return new WP_Error('invalid_email', __('El email no es válido.', 'visioniq'));
            }
            if ($phone === '') {
                return new WP_Error('missing_phone', __('El teléfono es obligatorio.', 'visioniq'));
            }
            if (!isset($property_map[$property_type])) {
                return new WP_Error('invalid_property', __('Debes seleccionar un tipo de inmueble válido.', 'visioniq'));
            }
            if (!$privacy) {
                return new WP_Error('missing_privacy', __('Debes aceptar la política de privacidad.', 'visioniq'));
            }

            if ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
                $date = '';
            }

            return array(
                'name'          => $name,
                'email'         => $email,
                'phone'         => $phone,
                'company'       => $company,
                'property_type' => $property_map[$property_type],
                'property_size' => $size > 0 ? $size . ' m²' : '',
                'address'       => $address,
                'rooms'         => $rooms > 0 ? (string) $rooms : '',
                'services'      => !empty($services_labels) ? implode(', ', $services_labels) : '',
                'urgency'       => isset($urgency_map[$urgency]) ? $urgency_map[$urgency] : $urgency_map['normal'],
                'date'          => $date,
                'message'       => $message,
            );
        }

        return new WP_Error('invalid_form', __('Formulario no reconocido.', 'visioniq'));
    }
}

if (!function_exists('visioniq_send_form_email')) {
    /**
     * Send form email using wp_mail.
     *
     * @param string $form_type Form type.
     * @param array  $data Clean submission data.
     * @return bool
     */
    function visioniq_send_form_email($form_type, $data) {
        $recipient = visioniq_get_forms_recipient_email();
        if (empty($recipient) || !is_email($recipient)) {
            return false;
        }

        if ($form_type === 'contact') {
            $subject = sprintf('[VISIONiQ] Nuevo contacto de %s', $data['name']);
            $html    = visioniq_build_form_email_html(
                'Nueva Solicitud de Contacto',
                'Se ha recibido una nueva solicitud desde el formulario de contacto.',
                array(
                    'Nombre'              => $data['name'],
                    'Email'               => $data['email'],
                    'Teléfono'            => $data['phone'],
                    'Servicio de interés' => $data['service'],
                    'Mensaje'             => $data['message'],
                )
            );
        } else {
            $subject = sprintf('[VISIONiQ] Nuevo presupuesto de %s', $data['name']);
            $html    = visioniq_build_form_email_html(
                'Nueva Solicitud de Presupuesto',
                'Se ha recibido una nueva solicitud desde el formulario de presupuesto.',
                array(
                    'Nombre'                => $data['name'],
                    'Email'                 => $data['email'],
                    'Teléfono'              => $data['phone'],
                    'Empresa / Agencia'     => $data['company'],
                    'Tipo de inmueble'      => $data['property_type'],
                    'Superficie aproximada' => $data['property_size'],
                    'Dirección'             => $data['address'],
                    'Nº de habitaciones'    => $data['rooms'],
                    'Servicios solicitados' => $data['services'],
                    'Urgencia'              => $data['urgency'],
                    'Fecha preferida'       => $data['date'],
                    'Mensaje'               => $data['message'],
                )
            );
        }

        $headers = array('Content-Type: text/html; charset=UTF-8');
        if (!empty($data['email']) && is_email($data['email'])) {
            $headers[] = 'Reply-To: ' . sanitize_text_field($data['name']) . ' <' . $data['email'] . '>';
        }

        return wp_mail($recipient, $subject, $html, $headers);
    }
}

if (!function_exists('visioniq_build_form_redirect_url')) {
    /**
     * Build redirect URL after traditional form submit.
     *
     * @param string $status success|error.
     * @param string $form_type Form key.
     * @param string $message Feedback.
     * @return string
     */
    function visioniq_build_form_redirect_url($status, $form_type, $message) {
        $referer = wp_get_referer();
        if (!$referer) {
            $referer = home_url('/');
        }

        $referer = remove_query_arg(
            array('visioniq_form_status', 'visioniq_form_type', 'visioniq_form_message'),
            $referer
        );

        return add_query_arg(
            array(
                'visioniq_form_status'  => $status,
                'visioniq_form_type'    => $form_type,
                'visioniq_form_message' => $message,
            ),
            $referer
        );
    }
}

if (!function_exists('visioniq_handle_form_submission')) {
    /**
     * Handle non-AJAX form posts.
     *
     * @return void
     */
    function visioniq_handle_form_submission() {
        $form_type = isset($_POST['visioniq_form_type']) ? sanitize_key(wp_unslash($_POST['visioniq_form_type'])) : '';

        $validated = visioniq_validate_form_submission($_POST, $form_type);
        if (is_wp_error($validated)) {
            $url = visioniq_build_form_redirect_url(
                'error',
                $form_type ?: 'contact',
                $validated->get_error_message()
            );
            wp_safe_redirect($url);
            exit;
        }

        $sent = visioniq_send_form_email($form_type, $validated);
        if (!$sent) {
            $url = visioniq_build_form_redirect_url(
                'error',
                $form_type,
                __('No se pudo enviar el email. Inténtalo de nuevo en unos minutos.', 'visioniq')
            );
            wp_safe_redirect($url);
            exit;
        }

        $url = visioniq_build_form_redirect_url(
            'success',
            $form_type,
            __('Solicitud enviada correctamente. Gracias por contactar con VISIONiQ.', 'visioniq')
        );
        wp_safe_redirect($url);
        exit;
    }
}
add_action('admin_post_nopriv_visioniq_submit_form', 'visioniq_handle_form_submission');
add_action('admin_post_visioniq_submit_form', 'visioniq_handle_form_submission');

if (!function_exists('visioniq_handle_form_submission_ajax')) {
    /**
     * Handle AJAX form posts.
     *
     * @return void
     */
    function visioniq_handle_form_submission_ajax() {
        $form_type = isset($_POST['visioniq_form_type']) ? sanitize_key(wp_unslash($_POST['visioniq_form_type'])) : '';

        $validated = visioniq_validate_form_submission($_POST, $form_type);
        if (is_wp_error($validated)) {
            wp_send_json_error(
                array('message' => $validated->get_error_message()),
                400
            );
        }

        $sent = visioniq_send_form_email($form_type, $validated);
        if (!$sent) {
            wp_send_json_error(
                array('message' => __('No se pudo enviar el email. Inténtalo de nuevo en unos minutos.', 'visioniq')),
                500
            );
        }

        wp_send_json_success(array(
            'message' => __('Solicitud enviada correctamente. Gracias por contactar con VISIONiQ.', 'visioniq'),
        ));
    }
}
add_action('wp_ajax_nopriv_visioniq_submit_form_ajax', 'visioniq_handle_form_submission_ajax');
add_action('wp_ajax_visioniq_submit_form_ajax', 'visioniq_handle_form_submission_ajax');

if (!function_exists('visioniq_social_links')) {
    /**
     * Output social media links as HTML.
     *
     * @param string $context Context for filtering (e.g., 'footer', 'header').
     * @return void
     */
    function visioniq_social_links($context = 'footer') {
        $options  = get_option('visioniq_theme_options', array());
        $networks = array(
            'social_instagram' => array(
                'label' => 'Instagram',
                'icon'  => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>',
            ),
            'social_facebook' => array(
                'label' => 'Facebook',
                'icon'  => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
            ),
            'social_linkedin' => array(
                'label' => 'LinkedIn',
                'icon'  => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
            ),
            'social_youtube' => array(
                'label' => 'YouTube',
                'icon'  => '<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
            ),
        );

        $has_links = false;
        foreach ($networks as $key => $network) {
            $url = isset($options[$key]) ? esc_url($options[$key]) : '';
            if (empty($url)) {
                continue;
            }
            $has_links = true;
            ?>
            <a href="<?php echo $url; ?>" target="_blank" rel="noopener noreferrer"
                class="text-ink/40 hover:text-ink transition-colors"
                aria-label="<?php echo esc_attr($network['label']); ?>">
                <?php echo $network['icon']; ?>
            </a>
            <?php
        }

        // WhatsApp special link
        $whatsapp = isset($options['social_whatsapp']) ? esc_url($options['social_whatsapp']) : '';
        if (!empty($whatsapp)) {
            ?>
            <a href="<?php echo $whatsapp; ?>" target="_blank" rel="noopener noreferrer"
                class="text-ink/40 hover:text-ink transition-colors"
                aria-label="WhatsApp">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            </a>
            <?php
        }

        return $has_links;
    }
}

/* ==========================================================================
   8. EXCERPT & CONTENT FILTERS
   ========================================================================== */

/**
 * Customize excerpt length.
 *
 * @param int $length Default excerpt length.
 * @return int
 */
function visioniq_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'visioniq_excerpt_length');

/**
 * Customize excerpt more string.
 *
 * @param string $more Default more string.
 * @return string
 */
function visioniq_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'visioniq_excerpt_more');

/* ==========================================================================
   9. WIDGET AREAS
   ========================================================================== */

/**
 * Register widget areas.
 */
function visioniq_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar Principal', 'visioniq'),
        'id'            => 'sidebar-main',
        'description'   => esc_html__('Sidebar para páginas interiores.', 'visioniq'),
        'before_widget' => '<div id="%1$s" class="widget liquid-glass p-6 rounded-2xl mb-6 %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="text-sm uppercase tracking-widest text-ink/40 mb-4">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 1', 'visioniq'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Primera columna de widgets del footer.', 'visioniq'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="text-sm uppercase tracking-widest text-ink/40 mb-4">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'visioniq_widgets_init');

/* ==========================================================================
   10. ADD DATA-THEME ATTRIBUTE FROM OPTIONS
   ========================================================================== */

/**
 * Add the data-theme attribute to the html element based on theme options.
 */
function visioniq_data_theme_attribute($output) {
    $options = get_option('visioniq_theme_options', array());
    $palette = isset($options['color_palette']) ? $options['color_palette'] : 'cobalto';

    if ($palette !== 'cobalto') {
        $output = preg_replace('/<html\s+/', '<html data-theme="' . esc_attr($palette) . '" ', $output, 1);
    }

    return $output;
}
add_filter('language_attributes', 'visioniq_data_theme_attribute');

/* ==========================================================================
   11. DISABLE ANIMATIONS IF OPTION SET (ACCESSIBILITY)
   ========================================================================== */

/**
 * Add no-animations class to body if animations are disabled.
 *
 * @param array $classes Body classes.
 * @return array
 */
function visioniq_accessibility_classes($classes) {
    $options = get_option('visioniq_theme_options', array());

    if (!empty($options['disable_animations'])) {
        $classes[] = 'no-animations';
    }
    if (!empty($options['disable_parallax'])) {
        $classes[] = 'no-parallax';
    }

    return $classes;
}
add_filter('body_class', 'visioniq_accessibility_classes');

/**
 * Inline CSS for no-animations / no-parallax modes.
 */
function visioniq_accessibility_css() {
    $options = get_option('visioniq_theme_options', array());
    $css = '';

    if (!empty($options['disable_animations'])) {
        $css .= '
            .no-animations .reveal,
            .no-animations .reveal-left,
            .no-animations .reveal-right,
            .no-animations .reveal-scale { opacity:1 !important; transform:none !important; transition:none !important; }
            .no-animations .tilt-card { transform:none !important; }
            .no-animations .tilt-shine { display:none !important; }
            .no-animations .blob { animation:none !important; }
            .no-animations .organic-shape { animation:none !important; }
            .no-animations .ken-burns { animation:none !important; }
            /* particle-dot removed */
            .no-animations .geo-shape { animation:none !important; }
            .no-animations .float-label { animation:none !important; }
            .no-animations .gradient-border-card::before { animation:none !important; }
            .no-animations .diagonal-hero-inner { animation:none !important; }
        ';
    }

    if (!empty($options['disable_parallax'])) {
        $css .= '
            .no-parallax .parallax-img { transform:none !important; }
            .no-parallax .tilt-card { transform-style:flat !important; }
        ';
    }

    if (!empty($css)) {
        wp_add_inline_style('visioniq-style', $css);
    }
}
add_action('wp_enqueue_scripts', 'visioniq_accessibility_css', 30);

/* ==========================================================================
   12. SECURITY & PERFORMANCE
   ========================================================================== */

/**
 * Remove WordPress version from head for security.
 */
remove_action('wp_head', 'wp_generator');

/**
 * Disable emoji scripts for performance.
 */
function visioniq_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'visioniq_disable_emojis');

/* ==========================================================================
   13. SIDEBAR REGISTRATION — Additional Sidebars
   ========================================================================== */

if (!function_exists('visioniq_register_additional_sidebars')) {
    /**
     * Register additional widget areas for the theme.
     * Note: sidebar-main and footer-1 are registered in Section 9 (visioniq_widgets_init).
     */
    function visioniq_register_additional_sidebars() {
        register_sidebar(array(
            'name'          => esc_html__('Sidebar Servicios', 'visioniq'),
            'id'            => 'sidebar-services',
            'description'   => esc_html__('Sidebar para las páginas de servicios.', 'visioniq'),
            'before_widget' => '<div id="%1$s" class="widget liquid-glass p-6 rounded-2xl mb-6 %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="text-sm uppercase tracking-widest text-ink/40 mb-4">',
            'after_title'   => '</h3>',
        ));
    }
}
add_action('widgets_init', 'visioniq_register_additional_sidebars');

/* ==========================================================================
   14. CUSTOM BODY CLASSES — Tilt Effects Detection
   ========================================================================== */

if (!function_exists('visioniq_tilt_effects_body_class')) {
    /**
     * Add 'has-tilt-effects' body class for custom page templates.
     *
     * Adds the class for all page templates EXCEPT the generic page.php template,
     * and does NOT add it on single posts or generic pages.
     *
     * @param array $classes Existing body classes.
     * @return array Modified body classes.
     */
    function visioniq_tilt_effects_body_class($classes) {
        // Only for pages, not single posts, archives, etc.
        if (!is_page()) {
            return $classes;
        }

        // Get the current page template
        $template = get_page_template_slug(get_queried_object_id());

        // If no specific template is assigned (uses default page.php), skip
        if (empty($template)) {
            return $classes;
        }

        // Extract just the filename from the path
        $template_file = basename($template);

        // Known custom page templates that should have tilt effects
        $tilt_templates = array(
            'front-page.php',
            'page-servicios.php',
            'page-contacto.php',
            'page-portfolio.php',
            'page-precios.php',
            'page-testimonios.php',
            'page-sobre-nosotros.php',
            'page-preguntas-frecuentes.php',
            'page-presupuesto.php',
        );

        // Add for known templates
        if (in_array($template_file, $tilt_templates, true)) {
            $classes[] = 'has-tilt-effects';
        }
        // Add for any page template starting with 'page-' (service pages, etc.)
        elseif (strpos($template_file, 'page-') === 0) {
            $classes[] = 'has-tilt-effects';
        }

        return $classes;
    }
}
add_filter('body_class', 'visioniq_tilt_effects_body_class');

/* ==========================================================================
   15. CUSTOM SIDEBAR WIDGETS
   ========================================================================== */

// --- VisionIQ Contact Widget ---
if (!class_exists('VisionIQ_Contact_Widget')) {
    /**
     * Contact info widget with glassmorphism card styling.
     * Displays email, phone, and address from theme options.
     */
    class VisionIQ_Contact_Widget extends WP_Widget {

        /**
         * Constructor.
         */
        public function __construct() {
            parent::__construct(
                'visioniq_contact_widget',
                esc_html__('VISIONiQ — Contacto', 'visioniq'),
                array(
                    'description' => esc_html__('Muestra información de contacto con estilo glassmorphism.', 'visioniq'),
                )
            );
        }

        /**
         * Front-end display.
         *
         * @param array $args     Widget arguments.
         * @param array $instance Saved widget values.
         */
        public function widget($args, $instance) {
            echo $args['before_widget'];

            if (!empty($instance['title'])) {
                echo $args['before_title'] . esc_html($instance['title']) . $args['after_title'];
            }

            $options = get_option('visioniq_theme_options', array());
            $email   = !empty($options['contact_email']) ? esc_html($options['contact_email']) : '';
            $phone   = !empty($options['contact_phone']) ? esc_html($options['contact_phone']) : '';
            $address = !empty($options['contact_address']) ? esc_html($options['contact_address']) : '';

            echo '<div class="space-y-3">';
            if ($email) {
                echo '<div class="flex items-center gap-3 text-sm text-ink/70">';
                echo '<svg class="w-4 h-4 flex-shrink-0 text-ink/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>';
                echo '<a href="' . esc_url('mailto:' . $email) . '" class="hover:text-ink transition-colors">' . esc_html($email) . '</a>';
                echo '</div>';
            }
            if ($phone) {
                echo '<div class="flex items-center gap-3 text-sm text-ink/70">';
                echo '<svg class="w-4 h-4 flex-shrink-0 text-ink/40" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>';
                echo '<a href="' . esc_url('tel:' . preg_replace('/[^0-9+]/', '', $phone)) . '" class="hover:text-ink transition-colors">' . esc_html($phone) . '</a>';
                echo '</div>';
            }
            if ($address) {
                echo '<div class="flex items-start gap-3 text-sm text-ink/70">';
                echo '<svg class="w-4 h-4 flex-shrink-0 text-ink/40 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>';
                echo '<span>' . esc_html($address) . '</span>';
                echo '</div>';
            }
            echo '</div>';

            echo $args['after_widget'];
        }

        /**
         * Back-end widget form.
         *
         * @param array $instance Current widget values.
         */
        public function form($instance) {
            $title = !empty($instance['title']) ? esc_attr($instance['title']) : esc_html__('Contacto', 'visioniq');
            ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                    <?php esc_html_e('Título:', 'visioniq'); ?>
                </label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                    type="text" value="<?php echo esc_attr($title); ?>" />
            </p>
            <p class="description">
                <?php esc_html_e('Los datos de contacto se toman de Apariencia > Opciones VISIONiQ.', 'visioniq'); ?>
            </p>
            <?php
        }

        /**
         * Sanitize widget form values on save.
         *
         * @param array $new_instance New values.
         * @param array $old_instance Previous values.
         * @return array Sanitized values.
         */
        public function update($new_instance, $old_instance) {
            $instance          = array();
            $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
            return $instance;
        }
    }
}

// --- VisionIQ Services Widget ---
if (!class_exists('VisionIQ_Services_Widget')) {
    /**
     * Services list widget with icons and links.
     * Displays the 8 VISIONiQ services.
     */
    class VisionIQ_Services_Widget extends WP_Widget {

        /**
         * Available services data.
         */
        private $services = array();

        /**
         * Constructor.
         */
        public function __construct() {
            parent::__construct(
                'visioniq_services_widget',
                esc_html__('VISIONiQ — Servicios', 'visioniq'),
                array(
                    'description' => esc_html__('Muestra una lista de los 8 servicios con iconos y enlaces.', 'visioniq'),
                )
            );

            $this->services = array(
                array(
                    'slug' => 'tour-virtual-360',
                    'name' => __('Tour Virtual 360°', 'visioniq'),
                    'url'  => '/servicios/tour-virtual-360/',
                    'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                ),
                array(
                    'slug' => 'home-staging-virtual',
                    'name' => __('Home Staging Virtual', 'visioniq'),
                    'url'  => '/servicios/home-staging-virtual/',
                    'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
                ),
                array(
                    'slug' => 'fotografia-inmobiliaria',
                    'name' => __('Fotografía Inmobiliaria', 'visioniq'),
                    'url'  => '/servicios/fotografia-inmobiliaria/',
                    'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
                ),
                array(
                    'slug' => 'retoque-fotografico-ia',
                    'name' => __('Retoque Fotográfico IA', 'visioniq'),
                    'url'  => '/servicios/retoque-fotografico-ia/',
                    'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
                ),
                array(
                    'slug' => 'fotografia-video-drone',
                    'name' => __('Fotografía/Video Drone', 'visioniq'),
                    'url'  => '/servicios/fotografia-video-drone/',
                    'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>',
                ),
                array(
                    'slug' => 'planos-2d-3d',
                    'name' => __('Planos 2D y 3D', 'visioniq'),
                    'url'  => '/servicios/planos-2d-3d/',
                    'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>',
                ),
                array(
                    'slug' => 'video-inmobiliario',
                    'name' => __('Video Inmobiliario', 'visioniq'),
                    'url'  => '/servicios/video-inmobiliario/',
                    'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
                ),
                array(
                    'slug' => 'marketing-inmobiliario-digital',
                    'name' => __('Marketing Digital', 'visioniq'),
                    'url'  => '/servicios/marketing-inmobiliario-digital/',
                    'icon' => '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>',
                ),
            );
        }

        /**
         * Front-end display.
         *
         * @param array $args     Widget arguments.
         * @param array $instance Saved widget values.
         */
        public function widget($args, $instance) {
            echo $args['before_widget'];

            if (!empty($instance['title'])) {
                echo $args['before_title'] . esc_html($instance['title']) . $args['after_title'];
            }

            echo '<ul class="space-y-2">';
            foreach ($this->services as $service) {
                $is_active = is_page($service['slug']) || get_page_template_slug() === 'page-' . $service['slug'] . '.php';
                $active_class = $is_active ? 'text-ink font-medium' : 'text-ink/60 hover:text-ink';
                echo '<li>';
                echo '<a href="' . esc_url(home_url($service['url'])) . '" class="flex items-center gap-2.5 text-sm ' . esc_attr($active_class) . ' transition-colors">';
                echo '<span class="text-ink/40">' . $service['icon'] . '</span>';
                echo '<span>' . esc_html($service['name']) . '</span>';
                echo '</a>';
                echo '</li>';
            }
            echo '</ul>';

            echo $args['after_widget'];
        }

        /**
         * Back-end widget form.
         *
         * @param array $instance Current widget values.
         */
        public function form($instance) {
            $title = !empty($instance['title']) ? esc_attr($instance['title']) : esc_html__('Nuestros Servicios', 'visioniq');
            ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                    <?php esc_html_e('Título:', 'visioniq'); ?>
                </label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                    type="text" value="<?php echo esc_attr($title); ?>" />
            </p>
            <?php
        }

        /**
         * Sanitize widget form values on save.
         *
         * @param array $new_instance New values.
         * @param array $old_instance Previous values.
         * @return array Sanitized values.
         */
        public function update($new_instance, $old_instance) {
            $instance          = array();
            $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
            return $instance;
        }
    }
}

// --- VisionIQ CTA Widget ---
if (!class_exists('VisionIQ_CTA_Widget')) {
    /**
     * Call-to-action widget with glassmorphism styling.
     * Shows a "Solicitar Presupuesto" button.
     */
    class VisionIQ_CTA_Widget extends WP_Widget {

        /**
         * Constructor.
         */
        public function __construct() {
            parent::__construct(
                'visioniq_cta_widget',
                esc_html__('VISIONiQ — CTA Presupuesto', 'visioniq'),
                array(
                    'description' => esc_html__('Muestra un CTA "Solicitar Presupuesto" con estilo glass.', 'visioniq'),
                )
            );
        }

        /**
         * Front-end display.
         *
         * @param array $args     Widget arguments.
         * @param array $instance Saved widget values.
         */
        public function widget($args, $instance) {
            echo $args['before_widget'];

            $cta_text    = !empty($instance['cta_text']) ? esc_html($instance['cta_text']) : esc_html__('Solicitar Presupuesto', 'visioniq');
            $cta_desc    = !empty($instance['cta_desc']) ? esc_html($instance['cta_desc']) : esc_html__('¿Tienes un proyecto en mente? Cuéntanos y te enviamos una propuesta sin compromiso.', 'visioniq');
            $cta_url     = !empty($instance['cta_url']) ? esc_url($instance['cta_url']) : esc_url(home_url('/presupuesto/'));

            echo '<div class="text-center">';
            if (!empty($instance['title'])) {
                echo $args['before_title'] . esc_html($instance['title']) . $args['after_title'];
            }
            echo '<p class="text-sm text-ink/60 mb-4">' . esc_html($cta_desc) . '</p>';
            echo '<a href="' . $cta_url . '" class="inline-flex items-center gap-2 bg-ink text-white text-sm uppercase tracking-widest px-6 py-3 rounded-full hover:bg-ink/80 transition-colors">';
            echo '<svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>';
            echo esc_html($cta_text);
            echo '</a>';
            echo '</div>';

            echo $args['after_widget'];
        }

        /**
         * Back-end widget form.
         *
         * @param array $instance Current widget values.
         */
        public function form($instance) {
            $title    = !empty($instance['title']) ? esc_attr($instance['title']) : '';
            $cta_text = !empty($instance['cta_text']) ? esc_attr($instance['cta_text']) : esc_html__('Solicitar Presupuesto', 'visioniq');
            $cta_desc = !empty($instance['cta_desc']) ? esc_attr($instance['cta_desc']) : esc_html__('¿Tienes un proyecto en mente? Cuéntanos y te enviamos una propuesta sin compromiso.', 'visioniq');
            $cta_url  = !empty($instance['cta_url']) ? esc_attr($instance['cta_url']) : home_url('/presupuesto/');
            ?>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">
                    <?php esc_html_e('Título (opcional):', 'visioniq'); ?>
                </label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                    type="text" value="<?php echo esc_attr($title); ?>" />
            </p>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('cta_text')); ?>">
                    <?php esc_html_e('Texto del botón:', 'visioniq'); ?>
                </label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('cta_text')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('cta_text')); ?>"
                    type="text" value="<?php echo esc_attr($cta_text); ?>" />
            </p>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('cta_desc')); ?>">
                    <?php esc_html_e('Descripción:', 'visioniq'); ?>
                </label>
                <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('cta_desc')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('cta_desc')); ?>"
                    rows="3"><?php echo esc_textarea($cta_desc); ?></textarea>
            </p>
            <p>
                <label for="<?php echo esc_attr($this->get_field_id('cta_url')); ?>">
                    <?php esc_html_e('URL del enlace:', 'visioniq'); ?>
                </label>
                <input class="widefat" id="<?php echo esc_attr($this->get_field_id('cta_url')); ?>"
                    name="<?php echo esc_attr($this->get_field_name('cta_url')); ?>"
                    type="url" value="<?php echo esc_attr($cta_url); ?>" />
            </p>
            <?php
        }

        /**
         * Sanitize widget form values on save.
         *
         * @param array $new_instance New values.
         * @param array $old_instance Previous values.
         * @return array Sanitized values.
         */
        public function update($new_instance, $old_instance) {
            $instance           = array();
            $instance['title']   = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
            $instance['cta_text'] = (!empty($new_instance['cta_text'])) ? sanitize_text_field($new_instance['cta_text']) : '';
            $instance['cta_desc'] = (!empty($new_instance['cta_desc'])) ? sanitize_textarea_field($new_instance['cta_desc']) : '';
            $instance['cta_url']  = (!empty($new_instance['cta_url'])) ? esc_url_raw($new_instance['cta_url']) : '';
            return $instance;
        }
    }
}

/**
 * Register custom VISIONiQ widgets.
 */
if (!function_exists('visioniq_register_custom_widgets')) {
    function visioniq_register_custom_widgets() {
        register_widget('VisionIQ_Contact_Widget');
        register_widget('VisionIQ_Services_Widget');
        register_widget('VisionIQ_CTA_Widget');
    }
}
add_action('widgets_init', 'visioniq_register_custom_widgets');

/* ==========================================================================
   16. SHORTCODES
   ========================================================================== */

/**
 * Service data used by shortcodes.
 */
if (!function_exists('visioniq_get_services_data')) {
    /**
     * Get the full services data array.
     *
     * @return array Array of service data keyed by slug.
     */
    function visioniq_get_services_data() {
        return array(
            'tour-virtual-360' => array(
                'name'        => 'Tour Virtual 360°',
                'price'       => 'Desde 150€',
                'slug'        => 'tour-virtual-360',
                'url'         => '/servicios/tour-virtual-360/',
                'icon_path'   => 'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9',
                'image'       => 'https://visioniq.es/wp-content/uploads/2026/04/item_011_111_Cuanto_Cuesta_un_Tour_Virtual_360_para_t-1.png',
                'description' => 'Inmersiones virtuales interactivas que permiten explorar cada rincón de tu propiedad desde cualquier dispositivo, aumentando el interés y las visitas.',
            ),
            'home-staging-virtual' => array(
                'name'        => 'Home Staging Virtual',
                'price'       => 'Desde 80€',
                'slug'        => 'home-staging-virtual',
                'url'         => '/servicios/home-staging-virtual/',
                'icon_path'   => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                'image'       => 'https://visioniq.es/wp-content/uploads/2026/04/item_012_112_Precio_del_Home_Staging_Virtual_en_Madri-1.png',
                'description' => 'Transforma espacios vacíos en ambientes acogedores con muebles y decoración virtual, ayudando al comprador a visualizar su futuro hogar.',
            ),
            'fotografia-inmobiliaria' => array(
                'name'        => 'Fotografía Inmobiliaria',
                'price'       => 'Desde 120€',
                'slug'        => 'fotografia-inmobiliaria',
                'url'         => '/servicios/fotografia-inmobiliaria/',
                'icon_path'   => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z',
                'icon_path2'  => 'M15 13a3 3 0 11-6 0 3 3 0 016 0z',
                'image'       => 'https://visioniq.es/wp-content/uploads/2026/04/item_013_113_Fotografia_Inmobiliaria_Profesional_en_M-1.png',
                'description' => 'Imágenes profesionales HDR que capturan la esencia y luminosidad de cada estancia, destacando tu propiedad frente a la competencia.',
            ),
            'retoque-fotografico-ia' => array(
                'name'        => 'Retoque Fotográfico IA',
                'price'       => 'Desde 15€',
                'slug'        => 'retoque-fotografico-ia',
                'url'         => '/servicios/retoque-fotografico-ia/',
                'icon_path'   => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                'image'       => 'https://visioniq.es/wp-content/uploads/2026/04/item_010_110_Retocar_Fotos_de_Pisos_con_IA_Legal_o_E-1.png',
                'description' => 'Mejora inteligente de imágenes con inteligencia artificial: ajuste de luz, eliminación de objetos y realce de espacios para un resultado impecable.',
            ),
            'fotografia-video-drone' => array(
                'name'        => 'Fotografía/Video Drone',
                'price'       => 'Desde 200€',
                'slug'        => 'fotografia-video-drone',
                'url'         => '/servicios/fotografia-video-drone/',
                'icon_path'   => 'M12 19l9 2-9-18-9 18 9-2zm0 0v-8',
                'image'       => 'https://visioniq.es/wp-content/uploads/2026/04/item_014_114_Fotografia_con_Drone_para_tu_Vivienda_en-1.png',
                'description' => 'Perspectivas aéreas espectaculares que muestran el entorno y las vistas de tu propiedad, creando una experiencia visual impactante y diferenciadora.',
            ),
            'planos-2d-3d' => array(
                'name'        => 'Planos 2D y 3D',
                'price'       => 'Desde 90€',
                'slug'        => 'planos-2d-3d',
                'url'         => '/servicios/planos-2d-3d/',
                'icon_path'   => 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2',
                'image'       => 'https://visioniq.es/wp-content/uploads/2026/04/item_016_116_Planos_2D_y_3D_para_Anuncios_Inmobiliari-1.png',
                'description' => 'Planos precisos y visualmente atractivos que facilitan la comprensión de la distribución, ideales para portales inmobiliarios y fichas de propiedad.',
            ),
            'video-inmobiliario' => array(
                'name'        => 'Video Inmobiliario',
                'price'       => 'Desde 250€',
                'slug'        => 'video-inmobiliario',
                'url'         => '/servicios/video-inmobiliario/',
                'icon_path'   => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z',
                'icon_path2'  => 'M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                'image'       => 'https://visioniq.es/wp-content/uploads/2026/04/item_015_115_Video_Profesional_para_Vender_tu_Piso_C-1.png',
                'description' => 'Producciones cinematográficas que cuentan la historia de tu propiedad, generando conexión emocional y multiplicando el alcance en redes sociales.',
            ),
            'marketing-inmobiliario-digital' => array(
                'name'        => 'Marketing Digital',
                'price'       => 'Desde 300€/mes',
                'slug'        => 'marketing-inmobiliario-digital',
                'url'         => '/servicios/marketing-inmobiliario-digital/',
                'icon_path'   => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z',
                'icon_path2'  => 'M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z',
                'image'       => 'https://visioniq.es/wp-content/uploads/2026/04/item_023_123_7_Claves_para_Vender_tu_Piso_en_la_Mejor-1.png',
                'description' => 'Estrategias de marketing enfocadas en el sector inmobiliario: campañas digitales, posicionamiento y visibilidad para vender más rápido.',
            ),
        );
    }
}

// Helper: SVG icons map for shortcodes — MIRRORS exact icons from front-page.php
if (!function_exists('visioniq_get_svg_icon')) {
    /**
     * Get SVG icon markup by icon name.
     *
     * @param string $icon Icon name key.
     * @param string $class Additional CSS classes.
     * @return string SVG markup or empty string.
     */
    function visioniq_get_svg_icon($icon, $class = 'w-6 h-6') {
        $icons = array(
            'globe'       => '<svg class="' . esc_attr($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>',
            'home'        => '<svg class="' . esc_attr($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>',
            'camera'      => '<svg class="' . esc_attr($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
            'desktop'     => '<svg class="' . esc_attr($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
            'plane'       => '<svg class="' . esc_attr($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>',
            'building'    => '<svg class="' . esc_attr($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/></svg>',
            'play-circle' => '<svg class="' . esc_attr($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
            'chart'       => '<svg class="' . esc_attr($class) . '" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>',
        );
        return isset($icons[$icon]) ? $icons[$icon] : '';
    }
}

// --- [visioniq_related_services] ---
if (!function_exists('visioniq_shortcode_related_services')) {
    /**
     * Shortcode: Render a grid of service cards.
     * Exact copy of <!-- HOME: Services Grid --> from visioniq.html
     * Protected against .prose (Tailwind Typography) inheritance.
     */
    function visioniq_shortcode_related_services($atts) {
        $atts = shortcode_atts(array(
            'ids'   => '',
            'count' => 4,
            'title' => '',
        ), $atts, 'visioniq_related_services');

        $count = max(1, min(8, intval($atts['count'])));
        $all_services = visioniq_get_services_data();

        // Determine which services to show
        $requested_slugs = array();
        if (!empty($atts['ids'])) {
            $requested_slugs = array_map('trim', explode(',', $atts['ids']));
        } else {
            $requested_slugs = array_keys($all_services);
        }

        $services = array();
        foreach ($requested_slugs as $slug) {
            if (isset($all_services[$slug])) {
                $services[] = $all_services[$slug];
            }
            if (count($services) >= $count) {
                break;
            }
        }

        if (empty($services)) {
            return '';
        }

        ob_start();
        ?>
        <!-- visioniq_related_services: exact replica of HOME Services Grid -->
        <section class="visioniq-shortcode-services py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
            <?php if (!empty($atts['title'])) : ?>
            <div class="text-center mb-6 reveal">
                <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block"><?php echo esc_html($atts['title']); ?></span>
                <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4">Soluciones Integrales</h2>
                <p class="text-ink/40 max-w-xl mx-auto">Desde tours virtuales hasta marketing digital, cubrimos todas las necesidades visuales de tu propiedad con tecnología de vanguardia y creatividad sin límites.</p>
            </div>
            <?php endif; ?>
            <?php
            $grid_cols_lg = count($services) <= 2 ? 'lg:grid-cols-2' : (count($services) === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4');
            ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 <?php echo esc_attr($grid_cols_lg); ?> gap-6">
                <?php
                $delay = 0.1;
                foreach ($services as $service) :
                    // Build SVG paths exactly as in visioniq.html
                    $svg_paths = '';
                    if (!empty($service['icon_path'])) {
                        $svg_paths .= '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="' . esc_attr($service['icon_path']) . '"/>';
                    }
                    if (!empty($service['icon_path2'])) {
                        $svg_paths .= '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="' . esc_attr($service['icon_path2']) . '"/>';
                    }
                ?>
                <a href="<?php echo esc_url(home_url($service['url'])); ?>" class="liquid-glass p-0 tilt-card group reveal overflow-hidden relative" style="transition-delay:<?php echo esc_attr($delay); ?>s">
                    <div class="tilt-shine"></div>
                    <div class="h-40 overflow-hidden">
                        <img src="<?php echo esc_url($service['image']); ?>" alt="<?php echo esc_attr($service['name']); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    <div class="p-6">
                        <div class="w-10 h-10 rounded-xl bg-ink/5 flex items-center justify-center mb-3 group-hover:bg-ink/10 transition-colors">
                            <svg class="w-5 h-5 text-ink" fill="none" viewBox="0 0 24 24" stroke="currentColor"><?php echo $svg_paths; ?></svg>
                        </div>
                        <h3 class="text-lg font-medium text-ink mb-2"><?php echo esc_html($service['name']); ?></h3>
                        <p class="text-sm text-ink/50 mb-3 leading-relaxed"><?php echo esc_html($service['description']); ?></p>
                        <span class="text-sm price-badge px-3 py-1 rounded-full"><?php echo esc_html($service['price']); ?></span>
                    </div>
                </a>
                <?php
                    $delay += 0.1;
                endforeach;
                ?>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }
}
add_shortcode('visioniq_related_services', 'visioniq_shortcode_related_services');

// --- [visioniq_section] ---
if (!function_exists('visioniq_shortcode_section')) {
    function visioniq_shortcode_section($atts) {
        $atts = shortcode_atts(array(
            'type'  => 'presupuesto',
            'title' => '',
        ), $atts, 'visioniq_section');

        $allowed_types = array('presupuesto', 'testimonios', 'portfolio', 'precios', 'contacto', 'sobre-nosotros');
        if (!in_array($atts['type'], $allowed_types)) {
            return '<!-- visioniq_section: invalid type "' . esc_attr($atts['type']) . '" -->';
        }

        ob_start();
        $section_title = !empty($atts['title']) ? $atts['title'] : '';

        switch ($atts['type']) {
            case 'presupuesto':
                ?>
                <div class="visioniq-shortcode-section py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
                    <div class="liquid-glass rounded-3xl p-10 lg:p-14 text-center reveal relative overflow-hidden">
                        <div class="absolute inset-0 band-subtle pointer-events-none"></div>
                        <div class="relative z-10">
                            <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block"><?php esc_html_e('Estamos aquí para ti', 'visioniq'); ?></span>
                            <h2 class="text-3xl lg:text-4xl font-extralight text-gradient mb-4"><?php echo esc_html($section_title) ?: esc_html__('Solicita tu Presupuesto', 'visioniq'); ?></h2>
                            <p class="text-ink/50 max-w-xl mx-auto mb-8"><?php esc_html_e('Cuéntanos sobre tu proyecto y te prepararemos una propuesta personalizada sin compromiso.', 'visioniq'); ?></p>
                            <a href="<?php echo esc_url(home_url('/presupuesto/')); ?>" class="inline-flex items-center gap-2 px-8 py-4 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/90 transition-colors">
                                <?php esc_html_e('Solicitar Presupuesto', 'visioniq'); ?>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
                <?php
                break;

            case 'testimonios':
                ?>
                <div class="visioniq-shortcode-section py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
                    <div class="text-center mb-8 reveal">
                        <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block"><?php esc_html_e('Testimonios', 'visioniq'); ?></span>
                        <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4"><?php echo esc_html($section_title) ?: esc_html__('Lo que Dicen Nuestros Clientes', 'visioniq'); ?></h2>
                        <div class="line-decoration mx-auto mt-6"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php
                        $testimonials = array(
                            array('name' => 'María García López', 'role' => 'Directora Comercial, RE/MAX Madrid', 'text' => 'VISIONiQ transformó completamente la forma en que presentamos nuestras propiedades. Los tours virtuales 360° aumentaron las visitas un 40% en el primer mes. El nivel de profesionalidad y atención al detalle es excepcional, cada proyecto se entrega impecable y en los plazos acordados.'),
                            array('name' => 'Carlos Fernández Ruiz', 'role' => 'CEO, Inmobiliaria Premium Barcelona', 'text' => 'El servicio de fotografía con drone y marketing digital de VISIONiQ nos dio una ventaja competitiva enorme. Nuestras propiedades se venden un 25% más rápido desde que trabajamos con ellos. La inversión se amortizó en el primer mes de colaboración.'),
                            array('name' => 'Ana Martínez Sánchez', 'role' => 'Gerente, Idealista Partner', 'text' => 'Profesionales de primer nivel. El home staging virtual y los planos 3D son imprescindibles para nuestro catálogo de propiedades. La calidad de sus trabajos habla por sí sola y nuestros clientes quedan encantados con las presentaciones.'),
                        );
                        $i = 0;
                        foreach ($testimonials as $t) :
                            $i++;
                        ?>
                        <div class="liquid-glass p-8 card-stack-item reveal" style="transition-delay:<?php echo $i * 0.1; ?>s">
                            <div class="flex items-center gap-1 mb-4">
                                <?php for ($s = 0; $s < 5; $s++) : ?>
                                <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <?php endfor; ?>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed mb-6 italic">"<?php echo esc_html($t['text']); ?>"</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-sm font-medium text-gray-700"><?php echo esc_html(mb_substr($t['name'], 0, 1)) . esc_html(mb_substr(explode(' ', $t['name'])[1] ?? '', 0, 1)); ?></div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900"><?php echo esc_html($t['name']); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo esc_html($t['role']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php
                break;

            case 'contacto':
                ?>
                <div class="visioniq-shortcode-section py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
                    <div class="text-center mb-8 reveal">
                        <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block"><?php esc_html_e('Contacto', 'visioniq'); ?></span>
                        <h2 class="text-3xl lg:text-5xl font-extralight text-gradient mb-4"><?php echo esc_html($section_title) ?: esc_html__('Hablemos de tu Proyecto', 'visioniq'); ?></h2>
                        <div class="line-decoration mx-auto mt-6"></div>
                    </div>
                    <div class="liquid-glass p-8 lg:p-12 max-w-[800px] mx-auto reveal">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm uppercase tracking-widest text-ink/40 mb-2"><?php esc_html_e('Nombre', 'visioniq'); ?></label>
                                <input type="text" class="glass-input w-full px-4 py-3 text-sm" placeholder="<?php esc_attr_e('Tu nombre', 'visioniq'); ?>">
                            </div>
                            <div>
                                <label class="block text-sm uppercase tracking-widest text-ink/40 mb-2"><?php esc_html_e('Email', 'visioniq'); ?></label>
                                <input type="email" class="glass-input w-full px-4 py-3 text-sm" placeholder="<?php esc_attr_e('tu@email.com', 'visioniq'); ?>">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm uppercase tracking-widest text-ink/40 mb-2"><?php esc_html_e('Mensaje', 'visioniq'); ?></label>
                            <textarea class="glass-input w-full px-4 py-3 text-sm" rows="4" placeholder="<?php esc_attr_e('Cuéntanos sobre tu proyecto...', 'visioniq'); ?>"></textarea>
                        </div>
                        <div class="mt-6 text-center">
                            <button type="button" class="px-8 py-3 rounded-full bg-ink text-white text-sm tracking-widest uppercase hover:bg-ink/90 transition-colors"><?php esc_html_e('Enviar Mensaje', 'visioniq'); ?></button>
                        </div>
                    </div>
                </div>
                <?php
                break;

            case 'precios':
            case 'portfolio':
            case 'sobre-nosotros':
                ?>
                <div class="visioniq-shortcode-section py-10 px-6 lg:px-12 max-w-[1400px] mx-auto">
                    <div class="liquid-glass rounded-3xl p-10 lg:p-14 text-center reveal">
                        <span class="text-[10px] uppercase tracking-[0.35em] text-ink/40 mb-4 block"><?php esc_html_e('Sección', 'visioniq'); ?></span>
                        <h2 class="text-3xl lg:text-4xl font-extralight text-gradient mb-4"><?php echo esc_html($section_title) ?: ucfirst($atts['type']); ?></h2>
                        <p class="text-ink/50 max-w-lg mx-auto">
                            <?php
                            printf(
                                /* translators: %s: section type */
                                esc_html__('Para ver la sección completa de %s, visita la página dedicada.', 'visioniq'),
                                esc_html($atts['type'])
                            );
                            ?>
                        </p>
                        <a href="<?php echo esc_url(home_url('/' . $atts['type'] . '/')); ?>" class="inline-flex items-center gap-2 mt-6 px-6 py-3 rounded-full liquid-glass text-sm tracking-widest uppercase text-ink hover:bg-ink hover:text-white transition-all">
                            <?php esc_html_e('Ver más', 'visioniq'); ?>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
                <?php
                break;
        }

        return ob_get_clean();
    }
}
add_shortcode('visioniq_section', 'visioniq_shortcode_section');

// --- [visioniq_presupuesto] ---
if (!function_exists('visioniq_shortcode_presupuesto')) {
    /**
     * Shortcode: Render a "Solicitar Presupuesto" CTA section.
     *
     * @param array $atts Shortcode attributes.
     * @return string HTML output.
     */
    function visioniq_shortcode_presupuesto($atts) {
        ob_start();
        ?>
        <div class="visioniq-shortcode-presupuesto py-20 px-6">
            <div class="max-w-4xl mx-auto text-center reveal">
                <div class="bg-white border border-gray-200 rounded-3xl p-12 md:p-16 shadow-lg relative overflow-hidden">
                    <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-gradient-to-br from-blue-400/10 to-purple-400/10 blur-3xl"></div>
                    <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-gradient-to-br from-green-400/10 to-teal-400/10 blur-3xl"></div>
                    <div class="relative z-10">
                        <div class="inline-flex items-center gap-2 bg-gray-100 border border-gray-200 text-gray-600 text-sm uppercase tracking-widest px-4 py-2 rounded-full mb-6">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <?php esc_html_e('Respuesta en 24h', 'visioniq'); ?>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-semibold text-ink tracking-tight mb-4"><?php esc_html_e('¿Listo para transformar tu propiedad?', 'visioniq'); ?></h2>
                        <p class="text-lg text-ink/60 mb-8 max-w-2xl mx-auto"><?php esc_html_e('Solicita un presupuesto personalizado y sin compromiso. Nuestro equipo analizará tu proyecto y te enviará una propuesta adaptada a tus necesidades.', 'visioniq'); ?></p>
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <a href="<?php echo esc_url(home_url('/presupuesto/')); ?>" class="inline-flex items-center gap-2 bg-ink text-white text-sm uppercase tracking-widest px-8 py-3.5 rounded-full hover:bg-ink/80 transition-colors shadow-lg shadow-ink/20">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <?php esc_html_e('Solicitar Presupuesto', 'visioniq'); ?>
                            </a>
                            <a href="https://wa.me/34910000000" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm uppercase tracking-widest text-ink/50 hover:text-ink transition-colors font-medium">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                <?php esc_html_e('WhatsApp', 'visioniq'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
add_shortcode('visioniq_presupuesto', 'visioniq_shortcode_presupuesto');

// --- [visioniq_testimonios] ---
if (!function_exists('visioniq_shortcode_testimonios')) {
    /**
     * Shortcode: Render 3 testimonial cards.
     *
     * @param array $atts Shortcode attributes.
     * @return string HTML output.
     */
    function visioniq_shortcode_testimonios($atts) {
        $testimonials = array(
            array(
                'name'    => 'María García López',
                'role'    => 'Agente Inmobiliario',
                'content' => 'Desde que trabajamos con VISIONiQ, las visitas virtuales de nuestras propiedades se han multiplicado por 3. La calidad del Tour Virtual 360° es impresionante y nuestros clientes lo adoran.',
                'stars'   => 5,
            ),
            array(
                'name'    => 'Carlos Rodríguez Martín',
                'role'    => 'Promotor Inmobiliario',
                'content' => 'El home staging virtual nos ha permitido vender viviendas nuevas sin finalizar la obra. Los compradores pueden visualizar cómo quedará su futuro hogar. Increíble relación calidad-precio.',
                'stars'   => 5,
            ),
            array(
                'name'    => 'Ana Belén Fernández',
                'role'    => 'Propietaria',
                'content' => 'Las fotografías con drone y el vídeo profesional de mi chalet fueron espectaculares. Vendí mi propiedad un 20% por encima del precio de mercado en solo 3 semanas.',
                'stars'   => 5,
            ),
        );

        ob_start();
        ?>
        <div class="visioniq-shortcode-testimonios py-16 px-6">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12 reveal">
                    <h2 class="text-3xl md:text-4xl font-semibold text-ink tracking-tight"><?php esc_html_e('Lo que dicen nuestros clientes', 'visioniq'); ?></h2>
                    <p class="text-ink/50 mt-3 max-w-xl mx-auto"><?php esc_html_e('Historias reales de profesionales y propietarios que confiaron en nosotros.', 'visioniq'); ?></p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php foreach ($testimonials as $index => $t) : ?>
                        <div class="tilt-card bg-white border border-gray-200 rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-500 reveal" style="transition-delay: <?php echo esc_attr($index * 100); ?>ms;">
                            <div class="flex items-center gap-1 mb-4">
                                <?php for ($i = 0; $i < $t['stars']; $i++) : ?>
                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <?php endfor; ?>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed mb-6">"<?php echo esc_html($t['content']); ?>"</p>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center">
                                    <span class="text-sm font-semibold text-gray-700"><?php echo esc_html(mb_substr($t['name'], 0, 1)); ?></span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900"><?php echo esc_html($t['name']); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo esc_html($t['role']); ?></p>
                                </div>
                            </div>
                            <div class="tilt-shine absolute inset-0 rounded-2xl pointer-events-none opacity-0 hover:opacity-100 transition-opacity duration-500"
                                 style="background: radial-gradient(circle at var(--tilt-x, 50%) var(--tilt-y, 50%), rgba(255,255,255,0.2) 0%, transparent 60%);"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
add_shortcode('visioniq_testimonios', 'visioniq_shortcode_testimonios');

// --- [visioniq_precios] ---
if (!function_exists('visioniq_shortcode_precios')) {
    /**
     * Shortcode: Render 3 pricing cards with glassmorphism.
     *
     * @param array $atts Shortcode attributes.
     * @return string HTML output.
     */
    function visioniq_shortcode_precios($atts) {
        $plans = array(
            array(
                'name'        => 'Básico',
                'price'       => '189€',
                'period'      => __('por proyecto', 'visioniq'),
                'description' => __('Ideal para propiedades individuales que necesitan un impacto visual profesional.', 'visioniq'),
                'features'    => array(
                    __('Fotografía profesional HDR', 'visioniq'),
                    __('Hasta 20 fotografías', 'visioniq'),
                    __('Retoque básico', 'visioniq'),
                    __('Entrega en 48h', 'visioniq'),
                    __('1 revisión incluida', 'visioniq'),
                ),
                'popular'     => false,
            ),
            array(
                'name'        => 'Profesional',
                'price'       => '495€',
                'period'      => __('por proyecto', 'visioniq'),
                'description' => __('Pack completo para destacar tu propiedad en portales inmobiliarios y redes sociales.', 'visioniq'),
                'features'    => array(
                    __('Todo del plan Básico', 'visioniq'),
                    __('Tour Virtual 360°', 'visioniq'),
                    __('Video profesional', 'visioniq'),
                    __('Fotografía con drone', 'visioniq'),
                    __('Planos 2D/3D', 'visioniq'),
                    __('Home staging virtual', 'visioniq'),
                    __('3 revisiones incluidas', 'visioniq'),
                ),
                'popular'     => true,
            ),
            array(
                'name'        => 'Premium',
                'price'       => '749€',
                'period'      => __('por proyecto', 'visioniq'),
                'description' => __('Transformación total de la presencia digital de tu propiedad o promoción inmobiliaria.', 'visioniq'),
                'features'    => array(
                    __('Todo del plan Profesional', 'visioniq'),
                    __('Retoque fotográfico con IA', 'visioniq'),
                    __('Video cinematográfico', 'visioniq'),
                    __('Marketing digital (1 mes)', 'visioniq'),
                    __('Optimización SEO', 'visioniq'),
                    __('Publicación en portales', 'visioniq'),
                    __('Revisiones ilimitadas', 'visioniq'),
                    __('Soporte prioritario', 'visioniq'),
                ),
                'popular'     => false,
            ),
        );

        ob_start();
        ?>
        <div class="visioniq-shortcode-precios py-6 px-4">
            <div class="max-w-5xl mx-auto">
                <div class="text-center mb-12 reveal">
                    <h2 class="text-3xl md:text-4xl font-semibold text-ink tracking-tight"><?php esc_html_e('Planes y Precios', 'visioniq'); ?></h2>
                    <p class="text-ink/50 mt-3 max-w-xl mx-auto"><?php esc_html_e('Elige el plan que mejor se adapte a tus necesidades. Todos incluyen garantía de satisfacción.', 'visioniq'); ?></p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                    <?php foreach ($plans as $index => $plan) : ?>
                        <div class="tilt-card relative rounded-2xl shadow-sm hover:shadow-xl transition-all duration-500 reveal <?php echo $plan['popular'] ? 'md:-mt-4 md:mb-[-16px]' : ''; ?>"
                             style="transition-delay: <?php echo esc_attr($index * 100); ?>ms;">
                            <div class="bg-white border border-gray-200 rounded-2xl p-8 h-full flex flex-col shadow-sm relative overflow-hidden">
                                <?php if ($plan['popular']) : ?>
                                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 rounded-t-2xl"></div>
                                <?php endif; ?>
                                <?php if ($plan['popular']) : ?>
                                    <span class="inline-block self-start text-[10px] uppercase tracking-widest bg-ink text-white px-3 py-1 rounded-full mb-4 mt-2"><?php esc_html_e('Más popular', 'visioniq'); ?></span>
                                <?php endif; ?>
                                <h3 class="text-xl font-semibold text-ink mb-1"><?php echo esc_html($plan['name']); ?></h3>
                                <p class="text-sm text-ink/50 mb-4"><?php echo esc_html($plan['description']); ?></p>
                                <div class="mb-6">
                                    <span class="text-4xl font-bold text-ink"><?php echo esc_html($plan['price']); ?></span>
                                    <span class="text-sm text-ink/40 ml-1"><?php echo esc_html($plan['period']); ?></span>
                                </div>
                                <ul class="space-y-3 mb-8 flex-grow">
                                    <?php foreach ($plan['features'] as $feature) : ?>
                                        <li class="flex items-start gap-2.5 text-sm text-ink/70">
                                            <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            <span><?php echo esc_html($feature); ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                                <a href="<?php echo esc_url(home_url('/presupuesto/')); ?>"
                                   class="block text-center text-sm uppercase tracking-widest px-6 py-3 rounded-full transition-colors text-white <?php echo $plan['popular'] ? 'bg-ink hover:bg-ink/80 shadow-lg shadow-ink/20' : 'bg-ink/80 hover:bg-ink'; ?>">
                                    <?php esc_html_e('Elegir plan', 'visioniq'); ?>
                                </a>
                            </div>
                            <div class="tilt-shine absolute inset-0 rounded-2xl pointer-events-none opacity-0 hover:opacity-100 transition-opacity duration-500"
                                 style="background: radial-gradient(circle at var(--tilt-x, 50%) var(--tilt-y, 50%), rgba(255,255,255,0.2) 0%, transparent 60%);"></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
add_shortcode('visioniq_precios', 'visioniq_shortcode_precios');

// --- [visioniq_contacto] ---
if (!function_exists('visioniq_shortcode_contacto')) {
    /**
     * Shortcode: Render a contact section with form and info cards.
     *
     * @param array $atts Shortcode attributes.
     * @return string HTML output.
     */
    function visioniq_shortcode_contacto($atts) {
        $options = get_option('visioniq_theme_options', array());
        $email   = !empty($options['contact_email']) ? esc_html($options['contact_email']) : 'info@visioniq.es';
        $phone   = !empty($options['contact_phone']) ? esc_html($options['contact_phone']) : '+34 910 000 000';
        $address = !empty($options['contact_address']) ? esc_html($options['contact_address']) : 'Madrid, España';

        ob_start();
        ?>
        <div class="visioniq-shortcode-contacto py-16 px-6">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12 reveal">
                    <h2 class="text-3xl md:text-4xl font-semibold text-ink tracking-tight"><?php esc_html_e('Contacta con nosotros', 'visioniq'); ?></h2>
                    <p class="text-ink/50 mt-3 max-w-xl mx-auto"><?php esc_html_e('Estamos aquí para ayudarte. Cuéntanos sobre tu proyecto y te responderemos lo antes posible.', 'visioniq'); ?></p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
                    <!-- Contact Info Cards -->
                    <div class="lg:col-span-2 space-y-4 reveal">
                        <!-- Email -->
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 flex items-start gap-4 shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e('Email', 'visioniq'); ?></h4>
                                <a href="<?php echo esc_url('mailto:' . $email); ?>" class="text-sm text-ink/70 hover:text-ink transition-colors"><?php echo esc_html($email); ?></a>
                            </div>
                        </div>
                        <!-- Phone -->
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 flex items-start gap-4 shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e('Teléfono', 'visioniq'); ?></h4>
                                <a href="<?php echo esc_url('tel:' . preg_replace('/[^0-9+]/', '', $phone)); ?>" class="text-sm text-ink/70 hover:text-ink transition-colors"><?php echo esc_html($phone); ?></a>
                            </div>
                        </div>
                        <!-- Address -->
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 flex items-start gap-4 shadow-sm hover:shadow-md transition-shadow">
                            <div class="w-10 h-10 rounded-xl bg-gray-100 border border-gray-200 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-sm uppercase tracking-widest text-ink/40 mb-1"><?php esc_html_e('Ubicación', 'visioniq'); ?></h4>
                                <p class="text-sm text-ink/70"><?php echo esc_html($address); ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="lg:col-span-3 reveal">
                        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">
                            <?php echo visioniq_get_form_feedback_html('contact'); ?>
                            <form class="space-y-5" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" data-visioniq-form="contact">
                                <input type="hidden" name="action" value="visioniq_submit_form">
                                <input type="hidden" name="visioniq_form_type" value="contact">
                                <?php wp_nonce_field('visioniq_submit_form', 'visioniq_form_nonce'); ?>
                                <div style="position:absolute;left:-9999px;opacity:0;pointer-events:none;" aria-hidden="true">
                                    <label for="visioniq_hp_shortcode_contact"><?php esc_html_e('No rellenar', 'visioniq'); ?></label>
                                    <input type="text" id="visioniq_hp_shortcode_contact" name="visioniq_website" tabindex="-1" autocomplete="off">
                                </div>
                                <div class="hidden rounded-2xl px-4 py-3 text-sm mb-4" data-form-feedback></div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-sm uppercase tracking-widest text-ink/40 mb-2"><?php esc_html_e('Nombre', 'visioniq'); ?></label>
                                        <input type="text" name="contact_name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:border-gray-400 transition-all" placeholder="<?php esc_attr_e('Tu nombre', 'visioniq'); ?>" required />
                                    </div>
                                    <div>
                                        <label class="block text-sm uppercase tracking-widest text-gray-500 mb-2"><?php esc_html_e('Email', 'visioniq'); ?></label>
                                        <input type="email" name="contact_email" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:border-gray-400 transition-all" placeholder="<?php esc_attr_e('tu@email.com', 'visioniq'); ?>" required />
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm uppercase tracking-widest text-ink/40 mb-2"><?php esc_html_e('Teléfono', 'visioniq'); ?></label>
                                    <input type="tel" name="contact_phone" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:border-gray-400 transition-all" placeholder="<?php esc_attr_e('+34 600 000 000', 'visioniq'); ?>" />
                                </div>
                                <div>
                                    <label class="block text-sm uppercase tracking-widest text-ink/40 mb-2"><?php esc_html_e('Servicio de interés', 'visioniq'); ?></label>
                                    <select name="contact_service" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:border-gray-400 transition-all">
                                        <option value=""><?php esc_html_e('Selecciona un servicio...', 'visioniq'); ?></option>
                                        <option value="tour-virtual-360"><?php esc_html_e('Tour Virtual 360°', 'visioniq'); ?></option>
                                        <option value="home-staging-virtual"><?php esc_html_e('Home Staging Virtual', 'visioniq'); ?></option>
                                        <option value="fotografia-inmobiliaria"><?php esc_html_e('Fotografía Inmobiliaria', 'visioniq'); ?></option>
                                        <option value="retoque-fotografico-ia"><?php esc_html_e('Retoque Fotográfico IA', 'visioniq'); ?></option>
                                        <option value="fotografia-video-drone"><?php esc_html_e('Fotografía/Video Drone', 'visioniq'); ?></option>
                                        <option value="planos-2d-3d"><?php esc_html_e('Planos 2D y 3D', 'visioniq'); ?></option>
                                        <option value="video-inmobiliario"><?php esc_html_e('Video Inmobiliario', 'visioniq'); ?></option>
                                        <option value="marketing-inmobiliario-digital"><?php esc_html_e('Marketing Digital', 'visioniq'); ?></option>
                                        <option value="pack-completo"><?php esc_html_e('Pack Completo', 'visioniq'); ?></option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm uppercase tracking-widest text-ink/40 mb-2"><?php esc_html_e('Mensaje', 'visioniq'); ?></label>
                                    <textarea rows="4" name="contact_message" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300 focus:border-gray-400 transition-all resize-none" placeholder="<?php esc_attr_e('Cuéntanos sobre tu proyecto...', 'visioniq'); ?>" required></textarea>
                                </div>
                                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-ink text-white text-sm uppercase tracking-widest px-8 py-3.5 rounded-full hover:bg-ink/80 transition-colors shadow-lg shadow-ink/20">
                                    <?php esc_html_e('Enviar mensaje', 'visioniq'); ?>
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
add_shortcode('visioniq_contacto', 'visioniq_shortcode_contacto');

// --- [visioniq_sobre_nosotros] ---
if (!function_exists('visioniq_shortcode_sobre_nosotros')) {
    /**
     * Shortcode: Render a "Sobre Nosotros" summary section.
     *
     * @param array $atts Shortcode attributes.
     * @return string HTML output.
     */
    function visioniq_shortcode_sobre_nosotros($atts) {
        $stats = array(
            array('number' => '500+', 'label' => __('Proyectos realizados', 'visioniq')),
            array('number' => '98%', 'label' => __('Clientes satisfechos', 'visioniq')),
            array('number' => '150+', 'label' => __('Agentes inmobiliarios', 'visioniq')),
            array('number' => '7', 'label' => __('Años de experiencia', 'visioniq')),
        );

        ob_start();
        ?>
        <div class="visioniq-shortcode-sobre-nosotros py-16 px-6">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-12 reveal">
                    <h2 class="text-3xl md:text-4xl font-semibold text-ink tracking-tight"><?php esc_html_e('Sobre VISIONiQ', 'visioniq'); ?></h2>
                    <p class="text-ink/50 mt-3 max-w-2xl mx-auto"><?php esc_html_e('Somos un equipo apasionado por la fotografía inmobiliaria y la tecnología, dedicados a transformar la forma en que se venden propiedades en España.', 'visioniq'); ?></p>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-16">
                    <?php foreach ($stats as $index => $stat) : ?>
                        <div class="tilt-card bg-white/70 backdrop-blur-lg border border-white/50 rounded-2xl p-6 text-center shadow-sm hover:shadow-xl transition-all duration-500 reveal" style="transition-delay: <?php echo esc_attr($index * 100); ?>ms;">
                            <div class="text-3xl md:text-4xl font-bold text-ink mb-1"><?php echo esc_html($stat['number']); ?></div>
                            <div class="text-sm uppercase tracking-widest text-ink/40"><?php echo esc_html($stat['label']); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Mission / Vision / Values -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Misión -->
                    <div class="tilt-card bg-white/70 backdrop-blur-lg border border-white/50 rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-500 reveal">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-ink mb-3"><?php esc_html_e('Misión', 'visioniq'); ?></h3>
                        <p class="text-sm text-ink/60 leading-relaxed"><?php esc_html_e('Transformar el sector inmobiliario mediante tecnología visual de vanguardia, ayudando a nuestros clientes a vender sus propiedades más rápido y al mejor precio.', 'visioniq'); ?></p>
                    </div>
                    <!-- Visión -->
                    <div class="tilt-card bg-white/70 backdrop-blur-lg border border-white/50 rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-500 reveal" style="transition-delay: 100ms;">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-100 to-purple-50 flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-ink mb-3"><?php esc_html_e('Visión', 'visioniq'); ?></h3>
                        <p class="text-sm text-ink/60 leading-relaxed"><?php esc_html_e('Ser la empresa líder en fotografía inmobiliaria y marketing digital en España, siendo el referente en innovación y calidad del sector.', 'visioniq'); ?></p>
                    </div>
                    <!-- Valores -->
                    <div class="tilt-card bg-white/70 backdrop-blur-lg border border-white/50 rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-500 reveal" style="transition-delay: 200ms;">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-100 to-green-50 flex items-center justify-center mb-5">
                            <svg class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-semibold text-ink mb-3"><?php esc_html_e('Valores', 'visioniq'); ?></h3>
                        <p class="text-sm text-ink/60 leading-relaxed"><?php esc_html_e('Calidad, innovación, profesionalismo y compromiso con nuestros clientes. Cada proyecto es único y merece un trato excepcional.', 'visioniq'); ?></p>
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
}
add_shortcode('visioniq_sobre_nosotros', 'visioniq_shortcode_sobre_nosotros');

/* ==========================================================================
   10. PER-PAGE SETTINGS — Meta Box for Sidebar/Parallax/Animations
   ========================================================================== */

// Register post meta for per-page overrides
add_action('init', function() {
    register_post_meta('page', 'visioniq_disable_sidebar', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'boolean',
        'sanitize_callback' => 'rest_sanitize_boolean',
        'default'           => false,
    ));
    register_post_meta('page', 'visioniq_disable_parallax', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'boolean',
        'sanitize_callback' => 'rest_sanitize_boolean',
        'default'           => false,
    ));
    register_post_meta('page', 'visioniq_disable_animations', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'boolean',
        'sanitize_callback' => 'rest_sanitize_boolean',
        'default'           => false,
    ));
    register_post_meta('post', 'visioniq_disable_sidebar', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'boolean',
        'sanitize_callback' => 'rest_sanitize_boolean',
        'default'           => false,
    ));
    register_post_meta('post', 'visioniq_disable_parallax', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'boolean',
        'sanitize_callback' => 'rest_sanitize_boolean',
        'default'           => false,
    ));
    register_post_meta('post', 'visioniq_disable_animations', array(
        'show_in_rest'      => true,
        'single'            => true,
        'type'              => 'boolean',
        'sanitize_callback' => 'rest_sanitize_boolean',
        'default'           => false,
    ));
});

// Add meta box for Classic Editor (also appears as sidebar panel in Gutenberg)
add_action('add_meta_boxes', function() {
    add_meta_box(
        'visioniq_page_settings',
        __('Opciones de Página VISIONiQ', 'visioniq'),
        'visioniq_render_page_settings_meta_box',
        array('page', 'post'),
        'side',
        'high'
    );
});

function visioniq_render_page_settings_meta_box($post) {
    wp_nonce_field('visioniq_page_settings_nonce', 'visioniq_page_settings_nonce_field');
    $disable_sidebar     = get_post_meta($post->ID, 'visioniq_disable_sidebar', true);
    $disable_parallax    = get_post_meta($post->ID, 'visioniq_disable_parallax', true);
    $disable_animations  = get_post_meta($post->ID, 'visioniq_disable_animations', true);
    ?>
    <style>
        .visioniq-metabox label { display: block; margin-bottom: 12px; cursor: pointer; }
        .visioniq-metabox label:last-child { margin-bottom: 0; }
        .visioniq-metabox input[type="checkbox"] { margin-right: 8px; vertical-align: middle; }
        .visioniq-metabox p { color: #666; font-size: 11px; margin: 2px 0 0 24px; }
    </style>
    <div class="visioniq-metabox">
        <label>
            <input type="checkbox" name="visioniq_disable_sidebar" value="1" <?php checked($disable_sidebar); ?> />
            <strong><?php esc_html_e('Desactivar Sidebar', 'visioniq'); ?></strong>
            <p><?php esc_html_e('Oculta la barra lateral en esta página.', 'visioniq'); ?></p>
        </label>
        <label>
            <input type="checkbox" name="visioniq_disable_parallax" value="1" <?php checked($disable_parallax); ?> />
            <strong><?php esc_html_e('Desactivar Parallax', 'visioniq'); ?></strong>
            <p><?php esc_html_e('Desactiva efectos parallax en esta página.', 'visioniq'); ?></p>
        </label>
        <label>
            <input type="checkbox" name="visioniq_disable_animations" value="1" <?php checked($disable_animations); ?> />
            <strong><?php esc_html_e('Desactivar Animaciones', 'visioniq'); ?></strong>
            <p><?php esc_html_e('Desactiva reveal, tilt y animaciones en esta página.', 'visioniq'); ?></p>
        </label>
    </div>
    <?php
}

// Save meta box values
add_action('save_post', function($post_id) {
    if (!isset($_POST['visioniq_page_settings_nonce_field'])) {
        return;
    }
    if (!wp_verify_nonce($_POST['visioniq_page_settings_nonce_field'], 'visioniq_page_settings_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = array('visioniq_disable_sidebar', 'visioniq_disable_parallax', 'visioniq_disable_animations');
    foreach ($fields as $field) {
        $value = isset($_POST[$field]) && $_POST[$field] === '1' ? true : false;
        update_post_meta($post_id, $field, $value);
    }
});

// Add body classes for per-page settings
add_filter('body_class', function($classes) {
    if (is_singular()) {
        $post_id = get_queried_object_id();
        if (get_post_meta($post_id, 'visioniq_disable_sidebar', true)) {
            $classes[] = 'no-sidebar';
        }
        if (get_post_meta($post_id, 'visioniq_disable_parallax', true)) {
            $classes[] = 'no-parallax';
        }
        if (get_post_meta($post_id, 'visioniq_disable_animations', true)) {
            $classes[] = 'no-animations';
        }
    }
    return $classes;
});

// Output per-page JS flags via wp_localize_script
add_filter('visioniq_localize_script_data', function($data) {
    if (is_singular()) {
        $post_id = get_queried_object_id();
        $data['disableParallax']   = get_post_meta($post_id, 'visioniq_disable_parallax', true);
        $data['disableAnimations'] = get_post_meta($post_id, 'visioniq_disable_animations', true);
    }
    // Also check global options
    $options = get_option('visioniq_theme_options', array());
    if (empty($data['disableParallax'])) {
        $data['disableParallax'] = !empty($options['disable_parallax']);
    }
    if (empty($data['disableAnimations'])) {
        $data['disableAnimations'] = !empty($options['disable_animations']);
    }
    return $data;
});

/* ==========================================================================
   15. EMAIL LOG (THEME ADMIN: EMAILS)
   ========================================================================== */

if (!function_exists('visioniq_email_log_table_name')) {
    /**
     * Get table name for stored emails.
     *
     * @return string
     */
    function visioniq_email_log_table_name() {
        global $wpdb;
        return $wpdb->prefix . 'visioniq_email_log';
    }
}

if (!function_exists('visioniq_create_email_log_table')) {
    /**
     * Create the email log table if it does not exist.
     *
     * @return void
     */
    function visioniq_create_email_log_table() {
        global $wpdb;

        $table_name      = visioniq_email_log_table_name();
        $table_exists    = $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table_name));
        if ($table_exists === $table_name) {
            return;
        }
        $charset_collate = $wpdb->get_charset_collate();

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $sql = "CREATE TABLE {$table_name} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            created_at datetime NOT NULL,
            recipient text NOT NULL,
            subject text NOT NULL,
            body_html longtext NOT NULL,
            PRIMARY KEY  (id),
            KEY created_at (created_at)
        ) {$charset_collate};";

        dbDelta($sql);
    }
}
add_action('after_switch_theme', 'visioniq_create_email_log_table');
add_action('admin_init', 'visioniq_create_email_log_table');

if (!function_exists('visioniq_wp_mail_from_theme')) {
    /**
     * Detect if wp_mail call originated from current theme files.
     *
     * @return bool
     */
    function visioniq_wp_mail_from_theme() {
        $theme_dir    = wp_normalize_path(get_template_directory());
        $core_includes = wp_normalize_path(ABSPATH . 'wp-includes/');
        $core_admin    = wp_normalize_path(ABSPATH . 'wp-admin/');

        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 30);
        $skip_current = false;

        foreach ($trace as $frame) {
            $file = isset($frame['file']) ? wp_normalize_path($frame['file']) : '';
            if ($file === '') {
                continue;
            }

            if (!$skip_current && isset($frame['function']) && $frame['function'] === 'visioniq_capture_theme_wp_mail') {
                $skip_current = true;
                continue;
            }

            if (strpos($file, $core_includes) === 0 || strpos($file, $core_admin) === 0) {
                continue;
            }

            return strpos($file, $theme_dir) === 0;
        }

        return false;
    }
}

if (!function_exists('visioniq_trim_email_log')) {
    /**
     * Keep only the most recent 50 emails in log.
     *
     * @return void
     */
    function visioniq_trim_email_log() {
        global $wpdb;
        $table_name = visioniq_email_log_table_name();
        $wpdb->query(
            "DELETE FROM {$table_name}
             WHERE id NOT IN (
                SELECT keep.id FROM (
                    SELECT id FROM {$table_name} ORDER BY created_at DESC, id DESC LIMIT 50
                ) AS keep
             )"
        );
    }
}

if (!function_exists('visioniq_capture_theme_wp_mail')) {
    /**
     * Intercept wp_mail from the theme and log a copy.
     *
     * @param array $args wp_mail args.
     * @return array
     */
    function visioniq_capture_theme_wp_mail($args) {
        if (!visioniq_wp_mail_from_theme()) {
            return $args;
        }

        visioniq_create_email_log_table();

        global $wpdb;
        $table_name = visioniq_email_log_table_name();

        $recipient = '';
        if (isset($args['to'])) {
            if (is_array($args['to'])) {
                $recipient = implode(', ', array_map('sanitize_text_field', $args['to']));
            } else {
                $recipient = sanitize_text_field((string) $args['to']);
            }
        }

        $subject = isset($args['subject']) ? sanitize_text_field((string) $args['subject']) : '';
        $message = isset($args['message']) ? (string) $args['message'] : '';

        $wpdb->insert(
            $table_name,
            array(
                'created_at' => current_time('mysql'),
                'recipient'  => $recipient,
                'subject'    => $subject,
                'body_html'  => $message,
            ),
            array('%s', '%s', '%s', '%s')
        );

        visioniq_trim_email_log();

        return $args;
    }
}
add_filter('wp_mail', 'visioniq_capture_theme_wp_mail', 1000, 1);

if (!function_exists('visioniq_register_emails_admin_page')) {
    /**
     * Register top-level WP admin page: Emails.
     *
     * @return void
     */
    function visioniq_register_emails_admin_page() {
        add_menu_page(
            __('Emails', 'visioniq'),
            __('Emails', 'visioniq'),
            'manage_options',
            'visioniq-emails',
            'visioniq_render_emails_admin_page',
            'dashicons-email-alt2',
            59
        );
    }
}
add_action('admin_menu', 'visioniq_register_emails_admin_page');

if (!function_exists('visioniq_clear_email_log_handler')) {
    /**
     * Clear saved emails.
     *
     * @return void
     */
    function visioniq_clear_email_log_handler() {
        if (!current_user_can('manage_options')) {
            wp_die(esc_html__('No tienes permisos para esta acción.', 'visioniq'));
        }

        check_admin_referer('visioniq_clear_emails_log', 'visioniq_clear_emails_nonce');

        visioniq_create_email_log_table();

        global $wpdb;
        $table_name = visioniq_email_log_table_name();
        $wpdb->query("DELETE FROM {$table_name}");

        $redirect = add_query_arg(
            array(
                'page'    => 'visioniq-emails',
                'cleared' => '1',
            ),
            admin_url('admin.php')
        );

        wp_safe_redirect($redirect);
        exit;
    }
}
add_action('admin_post_visioniq_clear_emails_log', 'visioniq_clear_email_log_handler');

if (!function_exists('visioniq_render_emails_admin_page')) {
    /**
     * Render the Emails admin page.
     *
     * @return void
     */
    function visioniq_render_emails_admin_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        visioniq_create_email_log_table();

        global $wpdb;
        $table_name = visioniq_email_log_table_name();
        $email_id   = isset($_GET['email_id']) ? absint($_GET['email_id']) : 0;

        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Emails', 'visioniq') . '</h1>';

        if (isset($_GET['cleared']) && $_GET['cleared'] === '1') {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Historial de emails vaciado.', 'visioniq') . '</p></div>';
        }

        echo '<p>' . esc_html__('Historial de emails enviados por el theme (máximo 50).', 'visioniq') . '</p>';

        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '" style="margin:12px 0 20px;">';
        echo '<input type="hidden" name="action" value="visioniq_clear_emails_log">';
        wp_nonce_field('visioniq_clear_emails_log', 'visioniq_clear_emails_nonce');
        submit_button(__('Vaciar historial', 'visioniq'), 'delete', 'submit', false, array(
            'onclick' => "return confirm('" . esc_js(__('¿Seguro que quieres vaciar el historial de emails?', 'visioniq')) . "');",
        ));
        echo '</form>';

        if ($email_id > 0) {
            $email = $wpdb->get_row(
                $wpdb->prepare("SELECT * FROM {$table_name} WHERE id = %d", $email_id)
            );

            if ($email) {
                $back_url = admin_url('admin.php?page=visioniq-emails');
                echo '<p><a class="button" href="' . esc_url($back_url) . '">' . esc_html__('Volver al listado', 'visioniq') . '</a></p>';
                echo '<div style="margin:10px 0 12px;">';
                echo '<strong>' . esc_html__('Fecha:', 'visioniq') . '</strong> ' . esc_html($email->created_at) . ' | ';
                echo '<strong>' . esc_html__('Destinatario:', 'visioniq') . '</strong> ' . esc_html($email->recipient) . ' | ';
                echo '<strong>' . esc_html__('Asunto:', 'visioniq') . '</strong> ' . esc_html($email->subject);
                echo '</div>';

                echo '<iframe sandbox="" style="width:100%;height:calc(100vh - 250px);border:1px solid #ccd0d4;border-radius:8px;background:#fff;" srcdoc="' . esc_attr($email->body_html) . '"></iframe>';
            } else {
                echo '<div class="notice notice-error"><p>' . esc_html__('Email no encontrado.', 'visioniq') . '</p></div>';
            }

            echo '</div>';
            return;
        }

        $emails = $wpdb->get_results("SELECT id, created_at, subject, recipient FROM {$table_name} ORDER BY created_at DESC, id DESC LIMIT 50");

        echo '<table class="widefat striped">';
        echo '<thead><tr>';
        echo '<th>' . esc_html__('Fecha', 'visioniq') . '</th>';
        echo '<th>' . esc_html__('Asunto', 'visioniq') . '</th>';
        echo '<th>' . esc_html__('Destinatario', 'visioniq') . '</th>';
        echo '</tr></thead><tbody>';

        if (!empty($emails)) {
            foreach ($emails as $row) {
                $view_url = add_query_arg(
                    array(
                        'page'     => 'visioniq-emails',
                        'email_id' => absint($row->id),
                    ),
                    admin_url('admin.php')
                );
                echo '<tr>';
                echo '<td>' . esc_html($row->created_at) . '</td>';
                echo '<td><a href="' . esc_url($view_url) . '">' . esc_html($row->subject) . '</a></td>';
                echo '<td>' . esc_html($row->recipient) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="3">' . esc_html__('Aún no hay emails registrados.', 'visioniq') . '</td></tr>';
        }

        echo '</tbody></table>';
        echo '</div>';
    }
}

/* ==========================================================================
   END OF FUNCTIONS.PHP
   ========================================================================== */
