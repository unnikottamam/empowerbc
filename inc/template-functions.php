<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package empower
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function empower_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'empower_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function empower_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'empower_pingback_header' );

/**
 * Inject data-full="<original-url>" onto every .zoom-img <img> in post content.
 *
 * WordPress stores a resized URL in src but adds a wp-image-{id} class.
 * We use that ID to retrieve the original full-size attachment URL and write
 * it as data-full so the lightbox can open the unscaled version.
 *
 * Skips images that already carry a data-full attribute.
 *
 * @param string $content Post content HTML.
 * @return string Modified HTML.
 */
function empower_add_zoom_full_url( string $content ): string {
	if ( ! str_contains( $content, 'zoom-img' ) ) {
		return $content;
	}

	return preg_replace_callback(
		'/<img\s[^>]+>/i',
		static function ( array $matches ): string {
			$tag = $matches[0];

			// Only touch images that carry the zoom-img class.
			if ( ! preg_match( '/\bclass=["\'][^"\']*\bzoom-img\b/i', $tag ) ) {
				return $tag;
			}

			// Skip if data-full is already present.
			if ( str_contains( $tag, 'data-full=' ) ) {
				return $tag;
			}

			// Extract attachment ID from the wp-image-{id} class WP adds.
			if ( ! preg_match( '/\bwp-image-(\d+)\b/i', $tag, $id_match ) ) {
				return $tag;
			}

			$full = wp_get_attachment_image_src( (int) $id_match[1], 'full' );
			if ( empty( $full[0] ) ) {
				return $tag;
			}

			// Insert data-full just before the closing >.
			return rtrim( $tag, '>' ) . ' data-full="' . esc_url( $full[0] ) . '">';
		},
		$content
	);
}
add_filter( 'the_content', 'empower_add_zoom_full_url', 12 );
