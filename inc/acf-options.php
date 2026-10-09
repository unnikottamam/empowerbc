<?php

/**
 * ACF Options Page — Site Settings
 *
 * Registers a top-level "Site Settings" options page and defines all field
 * groups programmatically so no JSON export/import is required.
 *
 * Sections
 *  • Social Media  — repeater: platform (select) + URL
 *  • Contact Info  — email, phone, address, Google Map iframe
 *  • Footer        — rich-text content displayed after the footer logo
 *
 * @package empower
 */

if (! function_exists('acf_add_options_page')) {
	return; // ACF Pro not active.
}


// ── Options page ───────────────────────────────────────────────────────────────

add_action('acf/init', 'empower_register_acf_options_page');

function empower_register_acf_options_page(): void
{
	acf_add_options_page([
		'page_title' => __('Site Settings', 'empower'),
		'menu_title' => __('Site Settings', 'empower'),
		'menu_slug'  => 'empower-site-settings',
		'capability' => 'manage_options',
		'icon_url'   => 'dashicons-admin-settings',
		'position'   => 2,
		'redirect'   => false,
	]);
}


// ── Field groups ───────────────────────────────────────────────────────────────

add_action('acf/init', 'empower_register_acf_option_fields');

function empower_register_acf_option_fields(): void
{

	// ── Social Media ────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'      => 'group_empower_social_media',
		'title'    => __('Social Media', 'empower'),
		'fields'   => [
			[
				'key'          => 'field_empower_social_links',
				'label'        => __('Social Links', 'empower'),
				'name'         => 'social_links',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => __('Add Social Link', 'empower'),
				'sub_fields'   => [
					[
						'key'     => 'field_empower_social_platform',
						'label'   => __('Platform', 'empower'),
						'name'    => 'platform',
						'type'    => 'select',
						'choices' => [
							'twitter'   => __('X / Twitter', 'empower'),
							'facebook'  => __('Facebook', 'empower'),
							'instagram' => __('Instagram', 'empower'),
							'linkedin'  => __('LinkedIn', 'empower'),
							'youtube'   => __('YouTube', 'empower'),
						],
						'default_value' => 'twitter',
						'column_width'  => 30,
					],
					[
						'key'          => 'field_empower_social_url',
						'label'        => __('URL', 'empower'),
						'name'         => 'url',
						'type'         => 'url',
						'placeholder'  => 'https://',
						'column_width' => 70,
					],
				],
			],
		],
		'location' => [
			[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']],
		],
		'menu_order'  => 10,
		'style'       => 'default',
	]);


	// ── Contact Information ─────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_contact_info',
		'title'  => __('Contact Information', 'empower'),
		'fields' => [
			[
				'key'         => 'field_empower_contact_email',
				'label'       => __('Email Address', 'empower'),
				'name'        => 'contact_email',
				'type'        => 'email',
				'placeholder' => 'info@example.com',
			],
			[
				'key'         => 'field_empower_contact_phone',
				'label'       => __('Phone Number', 'empower'),
				'name'        => 'contact_phone',
				'type'        => 'text',
				'placeholder' => '+1 (123) 456-7890',
			],
			[
				'key'   => 'field_empower_contact_address',
				'label' => __('Address', 'empower'),
				'name'  => 'contact_address',
				'type'  => 'textarea',
				'rows'  => 3,
			],
			[
				'key'          => 'field_empower_grocery_donation_address',
				'label'        => __('Grocery Donation Address', 'empower'),
				'name'         => 'grocery_donation_address',
				'type'         => 'textarea',
				'rows'         => 2,
				'instructions' => __('Location shown to weekly-program registrants as the session location.', 'empower'),
			],
			[
				'key'          => 'field_empower_contact_map',
				'label'        => __('Google Map Embed', 'empower'),
				'name'         => 'contact_map',
				'type'         => 'textarea',
				'instructions' => __('Paste the full <iframe> embed code from Google Maps.', 'empower'),
				'rows'         => 4,
			],
		],
		'location' => [
			[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']],
		],
		'menu_order' => 20,
		'style'      => 'default',
	]);


	// ── Integrations (reCAPTCHA) ─────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_integrations',
		'title'  => __('Integrations', 'empower'),
		'fields' => [
			[
				'key'          => 'field_empower_recaptcha_site_key',
				'label'        => __('reCAPTCHA Site Key', 'empower'),
				'name'         => 'recaptcha_site_key',
				'type'         => 'text',
				'instructions' => __('Google reCAPTCHA v3 site key (public). Displayed in the browser.', 'empower'),
				'placeholder'  => '6Lc...',
				'wrapper'      => ['width' => 50],
			],
			[
				'key'          => 'field_empower_recaptcha_secret_key',
				'label'        => __('reCAPTCHA Secret Key', 'empower'),
				'name'         => 'recaptcha_secret_key',
				'type'         => 'text',
				'instructions' => __('Google reCAPTCHA v3 secret key (private). Used server-side only.', 'empower'),
				'placeholder'  => '6Lc...',
				'wrapper'      => ['width' => 50],
			],
		],
		'location' => [
			[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']],
		],
		'menu_order' => 28,
		'style'      => 'default',
	]);


	// ── Hero Slider ───────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_slider',
		'title'  => __('Hero Slider', 'empower'),
		'fields' => [[
			'key'          => 'field_empower_slider_slides',
			'label'        => __('Slides', 'empower'),
			'name'         => 'slider_slides',
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __('Add Slide', 'empower'),
			'sub_fields'   => [
				[ 'key' => 'field_empower_slide_image', 'label' => __('Background Image', 'empower'), 'name' => 'slide_image', 'type' => 'image', 'return_format' => 'array', 'preview_size' => 'medium' ],
				[ 'key' => 'field_empower_slide_title', 'label' => __('Heading', 'empower'), 'name' => 'slide_title', 'type' => 'text', 'wrapper' => ['width' => 50] ],
				[ 'key' => 'field_empower_slide_text', 'label' => __('Lead Text', 'empower'), 'name' => 'slide_text', 'type' => 'textarea', 'rows' => 3, 'wrapper' => ['width' => 50] ],
				[ 'key' => 'field_empower_slide_btn1_label', 'label' => __('Button 1 Label', 'empower'), 'name' => 'btn1_label', 'type' => 'text', 'wrapper' => ['width' => 25] ],
				[ 'key' => 'field_empower_slide_btn1_url', 'label' => __('Button 1 URL', 'empower'), 'name' => 'btn1_url', 'type' => 'text', 'wrapper' => ['width' => 25] ],
				[ 'key' => 'field_empower_slide_btn2_label', 'label' => __('Button 2 Label', 'empower'), 'name' => 'btn2_label', 'type' => 'text', 'wrapper' => ['width' => 25] ],
				[ 'key' => 'field_empower_slide_btn2_url', 'label' => __('Button 2 URL', 'empower'), 'name' => 'btn2_url', 'type' => 'text', 'wrapper' => ['width' => 25] ],
			],
		]],
		'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']]],
		'menu_order' => 21,
		'style'      => 'default',
	]);


	// ── Impact Stats ────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_impact_stats',
		'title'  => __('Impact Stats', 'empower'),
		'fields' => [[
			'key'          => 'field_empower_impact_stats',
			'label'        => __('Stats', 'empower'),
			'name'         => 'impact_stats',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __('Add Stat', 'empower'),
			'sub_fields'   => [
				[ 'key' => 'field_empower_stat_value', 'label' => __('Value', 'empower'), 'name' => 'stat_value', 'type' => 'text', 'column_width' => 20 ],
				[ 'key' => 'field_empower_stat_label', 'label' => __('Label', 'empower'), 'name' => 'stat_label', 'type' => 'text', 'column_width' => 60 ],
				[ 'key' => 'field_empower_stat_style', 'label' => __('Accent', 'empower'), 'name' => 'stat_style', 'type' => 'select', 'choices' => [ '' => __('Default', 'empower'), 'gradient-sec' => __('Secondary', 'empower'), 'gradient-acc' => __('Accent', 'empower') ], 'allow_null' => 0, 'column_width' => 20 ],
			],
		]],
		'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']]],
		'menu_order' => 22,
		'style'      => 'default',
	]);


	// ── Impact Areas ──────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_impact_areas',
		'title'  => __('Impact Areas', 'empower'),
		'fields' => [[
			'key'          => 'field_empower_impact_areas',
			'label'        => __('Areas', 'empower'),
			'name'         => 'impact_areas',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __('Add Area', 'empower'),
			'sub_fields'   => [
				[ 'key' => 'field_empower_area_icon', 'label' => __('Icon', 'empower'), 'name' => 'area_icon', 'type' => 'select', 'choices' => empower_icon_choices(), 'ui' => 1, 'allow_null' => 0, 'column_width' => 25 ],
				[ 'key' => 'field_empower_area_title', 'label' => __('Title', 'empower'), 'name' => 'area_title', 'type' => 'text', 'column_width' => 35 ],
				[ 'key' => 'field_empower_area_text', 'label' => __('Description', 'empower'), 'name' => 'area_text', 'type' => 'textarea', 'rows' => 2, 'column_width' => 55 ],
			],
		]],
		'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']]],
		'menu_order' => 23,
		'style'      => 'default',
	]);


	// ── Core Values ───────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_core_values',
		'title'  => __('Core Values', 'empower'),
		'fields' => [[
			'key'          => 'field_empower_core_values',
			'label'        => __('Values', 'empower'),
			'name'         => 'core_values',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __('Add Value', 'empower'),
			'sub_fields'   => [
				[ 'key' => 'field_empower_value_icon', 'label' => __('Icon', 'empower'), 'name' => 'value_icon', 'type' => 'select', 'choices' => empower_icon_choices(), 'ui' => 1, 'allow_null' => 0, 'column_width' => 25 ],
				[ 'key' => 'field_empower_value_title', 'label' => __('Title', 'empower'), 'name' => 'value_title', 'type' => 'text', 'column_width' => 30 ],
				[ 'key' => 'field_empower_value_text', 'label' => __('Description', 'empower'), 'name' => 'value_text', 'type' => 'textarea', 'rows' => 2, 'column_width' => 60 ],
			],
		]],
		'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']]],
		'menu_order' => 24,
		'style'      => 'default',
	]);


	// ── Donate Tiers ────────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_donate_tiers',
		'title'  => __('Donate Tiers', 'empower'),
		'fields' => [[
			'key'          => 'field_empower_donate_tiers',
			'label'        => __('Tiers', 'empower'),
			'name'         => 'donate_tiers',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __('Add Tier', 'empower'),
			'sub_fields'   => [
				[ 'key' => 'field_empower_tier_amount', 'label' => __('Amount', 'empower'), 'name' => 'tier_amount', 'type' => 'text', 'column_width' => 15 ],
				[ 'key' => 'field_empower_tier_title', 'label' => __('Title', 'empower'), 'name' => 'tier_title', 'type' => 'text', 'column_width' => 30 ],
				[ 'key' => 'field_empower_tier_text', 'label' => __('Description', 'empower'), 'name' => 'tier_text', 'type' => 'textarea', 'rows' => 2, 'column_width' => 55 ],
			],
		]],
		'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']]],
		'menu_order' => 25,
		'style'      => 'default',
	]);


	// ── Support / Ways to Give ──────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_support_cards',
		'title'  => __('Ways to Give (Support)', 'empower'),
		'fields' => [[
			'key'          => 'field_empower_support_cards',
			'label'        => __('Support Cards', 'empower'),
			'name'         => 'support_cards',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __('Add Card', 'empower'),
			'sub_fields'   => [
				[ 'key' => 'field_empower_support_icon', 'label' => __('Icon', 'empower'), 'name' => 'card_icon', 'type' => 'select', 'choices' => empower_icon_choices(), 'ui' => 1, 'allow_null' => 0, 'column_width' => 20 ],
				[ 'key' => 'field_empower_support_title', 'label' => __('Title', 'empower'), 'name' => 'card_title', 'type' => 'text', 'column_width' => 22 ],
				[ 'key' => 'field_empower_support_text', 'label' => __('Description', 'empower'), 'name' => 'card_text', 'type' => 'textarea', 'rows' => 2, 'column_width' => 40 ],
				[ 'key' => 'field_empower_support_btn_label', 'label' => __('Button Label', 'empower'), 'name' => 'card_btn_label', 'type' => 'text', 'column_width' => 15 ],
				[ 'key' => 'field_empower_support_btn_url', 'label' => __('Button URL', 'empower'), 'name' => 'card_btn_url', 'type' => 'text', 'column_width' => 15 ],
			],
		]],
		'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']]],
		'menu_order' => 26,
		'style'      => 'default',
	]);


	// ── Approach Pillars (Programs page) ──────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_approach_pillars',
		'title'  => __('Approach Pillars', 'empower'),
		'fields' => [[
			'key'          => 'field_empower_approach_pillars',
			'label'        => __('Pillars', 'empower'),
			'name'         => 'approach_pillars',
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __('Add Pillar', 'empower'),
			'instructions' => __('Steps are numbered automatically (01, 02, …) in order.', 'empower'),
			'sub_fields'   => [
				[ 'key' => 'field_empower_pillar_icon', 'label' => __('Icon', 'empower'), 'name' => 'pillar_icon', 'type' => 'select', 'choices' => empower_icon_choices(), 'ui' => 1, 'allow_null' => 0, 'column_width' => 25 ],
				[ 'key' => 'field_empower_pillar_title', 'label' => __('Title', 'empower'), 'name' => 'pillar_title', 'type' => 'text', 'column_width' => 25 ],
				[ 'key' => 'field_empower_pillar_text', 'label' => __('Description', 'empower'), 'name' => 'pillar_text', 'type' => 'textarea', 'rows' => 2, 'column_width' => 50 ],
			],
		]],
		'location'   => [[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']]],
		'menu_order' => 27,
		'style'      => 'default',
	]);


	// ── Footer ──────────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_footer',
		'title'  => __('Footer', 'empower'),
		'fields' => [
			[
				'key'          => 'field_empower_footer_content',
				'label'        => __('Footer Content', 'empower'),
				'name'         => 'footer_content',
				'type'         => 'wysiwyg',
				'instructions' => __('Text displayed below the logo in the footer brand column.', 'empower'),
				'tabs'         => 'all',
				'toolbar'      => 'basic',
				'media_upload' => 0,
			],
			[
				'key'           => 'field_empower_show_crafted_by',
				'label'         => __('Show "Crafted by" Credit', 'empower'),
				'name'          => 'show_crafted_by',
				'type'          => 'true_false',
				'instructions'  => __('Display a "Crafted by" credit line in the footer copyright bar.', 'empower'),
				'ui'            => 1,
				'ui_on_text'    => __('Show', 'empower'),
				'ui_off_text'   => __('Hide', 'empower'),
				'default_value' => 1,
				'wrapper'       => ['width' => 100],
			],
			[
				'key'               => 'field_empower_crafted_by_text',
				'label'             => __('Credit Text', 'empower'),
				'name'              => 'crafted_by_text',
				'type'              => 'text',
				'instructions'      => __('e.g. Increa Digital', 'empower'),
				'placeholder'       => __('Increa Digital', 'empower'),
				'wrapper'           => ['width' => 50],
				'conditional_logic' => [[[
					'field'    => 'field_empower_show_crafted_by',
					'operator' => '==',
					'value'    => '1',
				]]],
			],
			[
				'key'               => 'field_empower_crafted_by_url',
				'label'             => __('Credit URL', 'empower'),
				'name'              => 'crafted_by_url',
				'type'              => 'url',
				'instructions'      => __('Link for the credit text. Leave blank for plain text only.', 'empower'),
				'placeholder'       => 'https://',
				'wrapper'           => ['width' => 50],
				'conditional_logic' => [[[
					'field'    => 'field_empower_show_crafted_by',
					'operator' => '==',
					'value'    => '1',
				]]],
			],
		],
		'location' => [
			[['param' => 'options_page', 'operator' => '==', 'value' => 'empower-site-settings']],
		],
		'menu_order' => 30,
		'style'      => 'default',
	]);
}


// ── Template helpers ───────────────────────────────────────────────────────────

/**
 * Return the SVG markup for a given social platform.
 *
 * @param string $platform  Slug: twitter | facebook | instagram | linkedin | youtube.
 * @return string  Safe SVG string (no user input inside SVG attributes).
 */
function empower_social_icon(string $platform): string
{
	$icons = [
		'twitter'   => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.73-8.835L1.254 2.25H8.08l4.254 5.622L18.244 2.25zm-1.161 17.52h1.833L7.084 4.126H5.117L17.083 19.77z"/></svg>',
		'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>',
		'linkedin'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
		'youtube'   => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>',
	];

	return $icons[$platform] ?? '';
}

/**
 * Return the human-readable label for a social platform slug.
 *
 * @param string $platform
 * @return string
 */
function empower_social_label(string $platform): string
{
	$labels = [
		'twitter'   => 'X / Twitter',
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'youtube'   => 'YouTube',
	];
	return $labels[$platform] ?? ucfirst($platform);
}
