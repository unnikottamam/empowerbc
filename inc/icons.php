<?php
/**
 * Icon helper — Lucide icon system
 *
 * PHP-side counterpart to src/js/icons.js.
 * Outputs an <i data-lucide="name"> placeholder that Lucide JS replaces
 * with an inline <svg> on DOMContentLoaded, transferring all HTML attributes.
 *
 * Usage:
 *   echo empower_icon( 'mail' );
 *   echo empower_icon( 'mail', 'w-4 h-4 text-primary flex-shrink-0' );
 *   echo empower_icon( 'mail', 'w-4 h-4', 'aria-hidden="true"' );
 *
 * Icon names use kebab-case and match Lucide's data attribute convention.
 * Full list: https://lucide.dev/icons/
 *
 * Only icons imported in src/js/icons.js are bundled — add new ones there
 * before using them here.
 *
 * @package empower
 */

/**
 * Return an inline Lucide icon placeholder.
 *
 * @param string $name         Lucide icon name in kebab-case (e.g. 'chevron-down').
 * @param string $class        CSS classes applied to the rendered <svg>.
 * @param string $extra_attrs  Any additional HTML attributes (already escaped).
 * @return string
 */
function empower_icon( string $name, string $class = '', string $extra_attrs = '' ): string {
	$class_attr = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	$extra      = $extra_attrs ? ' ' . $extra_attrs : '';

	return '<i data-lucide="' . esc_attr( $name ) . '"' . $class_attr . $extra . '></i>';
}
