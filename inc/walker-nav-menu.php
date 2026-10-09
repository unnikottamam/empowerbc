<?php
/**
 * Custom nav menu walkers
 *
 * Two walkers — one for the primary nav (works as inline desktop nav AND
 * a mobile slide-in drawer from the same markup), one flat walker for
 * the footer link list.
 *
 *  EMPOWER_Walker_Nav_Primary — single nav rendered once; CSS + JS make it
 *                             a horizontal header nav on desktop and a
 *                             slide-in drawer on mobile.
 *  EMPOWER_Walker_Footer      — flat footer link list.
 *
 * @package empower
 */

if ( ! class_exists( 'Walker_Nav_Menu' ) ) {
	return;
}


// ── Shared helpers ─────────────────────────────────────────────────────────────

/**
 * Build target / rel string from a nav menu item.
 */
function empower_nav_link_extras( WP_Post $item ): string {
	$out = '';
	if ( ! empty( $item->target ) ) {
		$out .= ' target="' . esc_attr( $item->target ) . '"';
	}
	if ( ! empty( $item->xfn ) ) {
		$out .= ' rel="' . esc_attr( $item->xfn ) . '"';
	}
	return $out;
}

/**
 * Lucide chevron-down icon for nav toggles.
 *
 * @param string $extra_classes Additional Tailwind classes.
 */
function empower_chevron_svg( string $extra_classes = '' ): string {
	$classes = 'w-3.5 h-3.5 transition-transform duration-200 flex-shrink-0';
	if ( $extra_classes ) {
		$classes .= ' ' . $extra_classes;
	}
	return empower_icon( 'chevron-down', $classes, 'aria-hidden="true"' );
}


// ── Primary walker (desktop inline + mobile drawer) ────────────────────────────
// Top-level items render as:
//   Mobile  — stacked block links; parent items are JS accordion toggles.
//   Desktop — horizontal flex links; parent items show CSS group-hover dropdowns.
// A single wp_nav_menu() call produces markup for both; CSS and JS handle context.

class EMPOWER_Walker_Nav_Primary extends Walker_Nav_Menu {

	/** Auto-incrementing index — pairs each toggle button with its sub-panel. */
	private int $idx = 0;

	/**
	 * Open the sub-menu panel.
	 * Mobile  : accordion (max-h-0 → JS toggles to max-h-96).
	 * Desktop : absolute CSS hover dropdown.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== $depth ) {
			return;
		}

		$output .=
			'<div id="nav-sub-' . $this->idx . '" '
			. 'class="overflow-hidden max-h-0 transition-all duration-300 '
			. 'lg:max-h-none lg:overflow-visible lg:absolute lg:top-full lg:left-0 lg:pt-2 lg:w-52 lg:z-50 '
			. 'lg:opacity-0 lg:invisible lg:translate-y-1 lg:pointer-events-none '
			. 'lg:group-hover:opacity-100 lg:group-hover:visible lg:group-hover:translate-y-0 '
			. 'lg:group-hover:pointer-events-auto lg:transition-all lg:duration-200" '
			. 'aria-hidden="true">'
			. '<div class="pl-4 ml-3 border-l-2 border-primary/20 py-1 space-y-0.5 mb-1 '
			. 'lg:bg-white lg:rounded-xl lg:shadow-lg lg:border lg:border-gray-100 '
			. 'lg:overflow-hidden lg:py-1.5 lg:pl-0 lg:ml-0 lg:border-l-0 lg:border-gray-100 lg:space-y-0">';
	}

	/** Close the sub-menu panel. */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		if ( 0 !== $depth ) {
			return;
		}
		$output .= '</div></div>';
	}

	/** Render one nav item. */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item      = $data_object;
		$classes   = empty( $item->classes ) ? [] : (array) $item->classes;
		$has_child = in_array( 'menu-item-has-children', $classes, true );
		$is_active = in_array( 'current-menu-item', $classes, true )
		          || in_array( 'current-menu-ancestor', $classes, true )
		          || in_array( 'current-page-ancestor', $classes, true );

		$title    = apply_filters( 'the_title', $item->title, $item->ID );
		$url      = $item->url;
		$extras   = empower_nav_link_extras( $item );
		$aria_cur = $item->current ? ' aria-current="page"' : '';

		if ( 0 === $depth ) {
			// Wrapper: group for CSS hover (desktop), plain block (mobile).
			$output .= '<div class="relative group lg:h-full lg:flex lg:items-stretch">';

			if ( $has_child ) {
				// Increment here — start_lvl fires next and reads the same idx.
				$this->idx++;
				$panel_id = 'nav-sub-' . $this->idx;

				$output .= '<button '
				         . 'class="nav-link justify-between lg:justify-start gap-1" '
				         . 'data-drawer-toggle '
				         . 'aria-haspopup="true" aria-expanded="false" '
				         . 'aria-controls="' . esc_attr( $panel_id ) . '">'
				         . '<span>' . esc_html( $title ) . '</span>'
				         . empower_chevron_svg( 'mt-px group-hover:rotate-180' )
				         . '</button>';
			} else {
				$active  = $is_active ? ' nav-link-active' : '';
				$output .= '<a href="' . esc_url( $url ) . '" class="nav-link' . $active . '"'
				         . $extras . $aria_cur . '>'
				         . '<span>' . esc_html( $title ) . '</span>'
				         . '</a>';
			}
		} else {
			// Sub-item — same markup works for both accordion and dropdown contexts.
			$output .= '<a href="' . esc_url( $url ) . '" class="dropdown-item"'
			         . ' role="menuitem"' . $extras . $aria_cur . '>'
			         . esc_html( $title )
			         . '</a>';
		}
	}

	/** Close each top-level item wrapper. */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		if ( 0 !== $depth ) {
			return;
		}
		$output .= '</div>';
	}
}


// ── Footer walker ──────────────────────────────────────────────────────────────
// Flat link list — sub-menus are ignored; only top-level items are rendered.

class EMPOWER_Walker_Footer extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		// Intentionally empty — footer menu is flat.
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		// Intentionally empty.
	}

	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		if ( $depth > 0 ) {
			return; // skip sub-menu items
		}

		$item     = $data_object;
		$title    = apply_filters( 'the_title', $item->title, $item->ID );
		$url      = $item->url;
		$extras   = empower_nav_link_extras( $item );
		$aria_cur = $item->current ? ' aria-current="page"' : '';

		$output .= '<li>'
		         . '<a href="' . esc_url( $url ) . '" class="footer-link"' . $extras . $aria_cur . '>'
		         . esc_html( $title )
		         . '</a>'
		         . '</li>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		// Already self-closed in start_el.
	}
}


// ── Simple walker (outputs only <a> tags) ─────────────────────────────────────
// Used in header-section.php to match the static HTML structure.

class EMPOWER_Walker_Nav_Simple extends Walker_Nav_Menu {
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item     = $data_object;
		$title    = apply_filters( 'the_title', $item->title, $item->ID );
		$url      = $item->url;
		$extras   = empower_nav_link_extras( $item );
		$aria_cur = $item->current ? ' aria-current="page"' : '';

		$classes = empty( $item->classes ) ? [] : (array) $item->classes;
		$is_active = in_array( 'current-menu-item', $classes, true )
		          || in_array( 'current-menu-ancestor', $classes, true )
		          || in_array( 'current-page-ancestor', $classes, true );
		$active_class = $is_active ? ' class="active"' : '';

		$output .= '<a href="' . esc_url( $url ) . '"' . $active_class . $extras . $aria_cur . '>'
		         . esc_html( $title )
		         . '</a>';
	}

	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		// No self-closing tag needed as we only output <a>.
	}

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		// Flat menu, ignore sub-menus.
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		// Flat menu, ignore sub-menus.
	}
}

