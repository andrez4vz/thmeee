<?php
/**
 * VISIONiQ Nav Walker
 *
 * Extends WordPress Walker_Nav_Menu to output navigation that matches the
 * original VISIONiQ HTML structure:
 *
 *  • Top-level items receive .nav-link .text-[13px] .uppercase .tracking-widest
 *    and the magnetic-hover liquid-glass classes.
 *  • The "Services" sub-menu is rendered as a glass dropdown panel with
 *    all service links displayed in a grid layout.
 *  • Uses aria-expanded, aria-haspopup attributes for accessibility.
 *
 * Usage in theme templates:
 *   wp_nav_menu( array(
 *       'theme_location'  => 'primary',
 *       'container'       => 'nav',
 *       'container_class' => 'hidden lg:flex items-center gap-1',
 *       'menu_class'      => 'flex items-center gap-1',
 *       'walker'          => new VisionIQ_Nav_Walker(),
 *       'fallback_cb'     => false,
 *   ) );
 *
 * @package VISIONiQ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class VisionIQ_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Which menu item ID is the "Services" parent — auto-detected from
	 * the classes on the menu item (must contain 'menu-item-has-children'
	 * and we look for a specific class 'services-dropdown' or slug match).
	 *
	 * If neither is found, every sub-menu is treated as a glass dropdown.
	 *
	 * @var int|null
	 */
	private $services_parent_id = null;

	/**
	 * Constructor — detect services parent.
	 */
	public function __construct() {
		parent::__construct();
	}

	/**
	 * Start the element output.
	 *
	 * @param string   $output  Passed by reference — append HTML.
	 * @param WP_Post  $item    Menu item data object.
	 * @param int      $depth   Depth of menu item (0 = top-level).
	 * @param stdClass $args    An object of wp_nav_menu() arguments.
	 * @param int      $id      Current item ID.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {

		// Top-level items
		if ( 0 === $depth ) {

			$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
			$class_names = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) );

			// Check if this item has children (services dropdown)
			$has_children = in_array( 'menu-item-has-children', $classes, true );

			// Detect services parent
			$is_services = false;
			if ( $has_children ) {
				// Check for custom 'services-dropdown' class or slug match
				if ( in_array( 'services-dropdown', $classes, true ) ) {
					$is_services  = true;
					$this->services_parent_id = $item->ID;
				}
				// Also check by slug
				$slug = get_post_field( 'post_name', $item->object_id );
				if ( in_array( $slug, array( 'servicios', 'services' ), true ) ) {
					$is_services  = true;
					$this->services_parent_id = $item->ID;
				}
			}

			// Build link classes
			$link_classes = array( 'nav-link', 'text-[13px]', 'uppercase', 'tracking-widest', 'font-medium' );

			if ( $has_children ) {
				$link_classes[] = 'magnetic-hover';
				$link_classes[] = 'liquid-glass';
				$link_classes[] = 'px-4';
				$link_classes[] = 'py-2';
				$link_classes[] = 'rounded-full';
				$link_classes[] = 'cursor-pointer';
			} else {
				$link_classes[] = 'relative';
				$link_classes[] = 'py-2';
				$link_classes[] = 'px-3';
				$link_classes[] = 'transition-colors';
				$link_classes[] = 'duration-300';
			}

			// Active state
			$active_classes = array_intersect( $classes, array( 'current-menu-item', 'current-page-ancestor', 'current-menu-ancestor' ) );
			if ( ! empty( $active_classes ) ) {
				$link_classes[] = 'nav-active';
			}

			$link_class_str = esc_attr( join( ' ', $link_classes ) );

			// Build the attributes
			$atts = array();
			$atts['href']   = ! empty( $item->url ) ? $item->url : '#';
			$atts['class']  = $link_class_str;

			if ( $has_children && $is_services ) {
				$atts['id']               = 'desktopServicesToggle';
				$atts['onclick']          = 'toggleDesktopServices(event)';
				$atts['aria-expanded']    = 'false';
				$atts['aria-haspopup']    = 'true';
			}

			// Build HTML
			$output .= '<a';
			foreach ( $atts as $attr => $val ) {
				$output .= ' ' . $attr . '="' . $val . '"';
			}
			$output .= '>';

			// Item title
			$title = apply_filters( 'the_title', $item->title, $item->ID );
			$output .= esc_html( $title );

			// Chevron for services
			if ( $has_children && $is_services ) {
				$output .= '<svg class="inline-block w-3 h-3 ml-1 opacity-70 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>';
			}

			$output .= '</a>';
		} else {
			// Sub-menu items (service links)
			$classes     = empty( $item->classes ) ? array() : (array) $item->classes;
			$class_names = esc_attr( join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $classes ), $item, $args, $depth ) ) );

			$atts = array();
			$atts['href']  = ! empty( $item->url ) ? $item->url : '#';
			$atts['class'] = 'block px-4 py-3 rounded-xl transition-all duration-200 hover:bg-white/20 text-sm';

			// Active state for sub-items
			if ( in_array( 'current-menu-item', $classes, true ) ) {
				$atts['class'] .= ' bg-white/15 font-medium';
			}

			$output .= '<a';
			foreach ( $atts as $attr => $val ) {
				$output .= ' ' . $attr . '="' . $val . '"';
			}
			$output .= '>';

			$title = apply_filters( 'the_title', $item->title, $item->ID );
			$output .= esc_html( $title );
			$output .= '</a>';
		}
	}

	/**
	 * Called right before the sub-menu wrapper is opened (depth > 0).
	 * We skip the default <ul> and inject our custom glass dropdown.
	 *
	 * Note: Because WordPress calls start_lvl() before start_el() for children,
	 * we'll actually build the dropdown in start_lvl().
	 *
	 * @param string   $output Passed by reference.
	 * @param int      $depth  Depth of the menu item (parent depth).
	 * @param stdClass $args   wp_nav_menu() arguments.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {

		if ( 0 === $depth && null !== $this->services_parent_id ) {
			// This is the services sub-menu — render glass dropdown
			$output .= '<div id="desktopServicesMenu" class="relative">';
			$output .= '<div id="desktopServicesDropdown" class="absolute top-full left-1/2 -translate-x-1/2 mt-2 w-[420px] rounded-2xl border border-white/10 overflow-hidden" style="backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);background:rgba(10,15,44,0.65);box-shadow:0 20px 60px rgba(0,0,0,0.4);">';
			$output .= '<div class="p-4 grid grid-cols-1 gap-1">';
		} else {
			// Fallback: generic sub-menu
			$output .= '<ul class="sub-menu">';
		}
	}

	/**
	 * Called after all sub-menu elements are rendered.
	 *
	 * @param string   $output Passed by reference.
	 * @param int      $depth  Depth of the menu item.
	 * @param stdClass $args   wp_nav_menu() arguments.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {

		if ( 0 === $depth && null !== $this->services_parent_id ) {
			$output .= '</div>';  // .p-4 .grid
			$output .= '</div>';  // #desktopServicesDropdown
			$output .= '</div>';  // #desktopServicesMenu
		} else {
			$output .= '</ul>';
		}
	}

	/**
	 * Skip the default <li> wrappers — our structure is link-based for
	 * top-level and wrapped in div for sub-menus.
	 *
	 * @param string   $output Passed by reference.
	 * @param WP_Post  $item   Menu item data object.
	 * @param int      $depth  Depth of the menu item.
	 * @param stdClass $args   wp_nav_menu() arguments.
	 */
	public function start_el_legacy( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		// Not used — overriding via start_el above.
	}
}
