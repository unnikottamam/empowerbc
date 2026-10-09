<?php
/**
 * Empower Theme Customizer
 *
 * @package empower
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function empower_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	// ── Footer Logo ──────────────────────────────────────────────────────────────
	$wp_customize->add_setting( 'footer_logo', [
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	] );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'footer_logo', [
		'label'       => __( 'Footer Logo', 'empower' ),
		'description' => __( 'Upload a separate logo for the site footer. Falls back to the Site Identity logo if not set.', 'empower' ),
		'section'     => 'title_tagline',
		'priority'    => 9,
	] ) );

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'empower_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'empower_customize_partial_blogdescription',
			)
		);
	}
}
add_action( 'customize_register', 'empower_customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function empower_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function empower_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function empower_customize_preview_js() {
	wp_enqueue_script( 'empower-customizer', get_template_directory_uri() . '/js/customizer.js', array( 'customize-preview' ), _S_VERSION, true );
}
add_action( 'customize_preview_init', 'empower_customize_preview_js' );
