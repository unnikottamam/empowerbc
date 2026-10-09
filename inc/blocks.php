<?php

/**
 * ACF Blocks
 *
 * - Restricts the block editor to paragraph + registered ACF blocks only.
 * - Registers each ACF block type.
 * - Defines all block field groups programmatically.
 * - Provides empower_base_block_fields() — shared section settings every block
 *   inherits (padding, bg colour, text colour, bg image).
 * - Provides empower_block_section_attrs() — builds the HTML attributes string
 *   for the outer <section> wrapper of every block template.
 *
 * Adding a new block
 * ──────────────────
 *  1. Call acf_register_block_type() inside empower_register_acf_blocks().
 *  2. Add 'acf/your-block-name' to empower_allowed_block_types().
 *  3. Call acf_add_local_field_group() inside empower_register_block_field_groups(),
 *     merging empower_base_block_fields('unique_prefix') for the shared options.
 *  4. Create template-parts/blocks/your-block-name.php and call
 *     empower_block_section_attrs() for the wrapper attributes.
 *
 * @package empower
 */

if (! function_exists('acf_register_block_type')) {
	return; // ACF Pro not active.
}


// ── Allowed block types ────────────────────────────────────────────────────────
// Only core/paragraph and explicitly registered ACF blocks are allowed.
// Add new ACF block slugs here as you register them.

add_filter('allowed_block_types_all', 'empower_allowed_block_types', 10, 2);

function empower_allowed_block_types($allowed_blocks, $block_editor_context): array
{
	return [
		'core/paragraph',
		'acf/content-grid',
		'acf/banner-carousel',
		'acf/banner',
		'acf/post-grid',
		'acf/contact',
		'acf/card-grid',
		'acf/team',
		'acf/icon',
		'acf/divider',
		'acf/badge',
		'acf/icon-cards',
		'acf/video',
		'acf/testimonial-slider',
	];
}


// ── Register ACF block types ───────────────────────────────────────────────────

add_action('acf/init', 'empower_register_acf_blocks');

function empower_register_acf_blocks(): void
{

	acf_register_block_type([
		'name'            => 'banner',
		'title'           => __('Banner', 'empower'),
		'description'     => __('Full-width banner with a background image, rich-text content, and CTA buttons.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/banner.php',
		'category'        => 'layout',
		'icon'            => 'format-image',
		'keywords'        => ['banner', 'hero', 'image', 'header'],
		'mode'            => 'preview',
		'align'           => 'full',
		'supports'        => [
			'align' => ['full'],
			'mode'  => true,
			'jsx'   => false,
		],
	]);

	acf_register_block_type([
		'name'            => 'banner-carousel',
		'title'           => __('Banner Carousel', 'empower'),
		'description'     => __('Full-width banner slider with text content, CTA buttons, and per-slide background images.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/banner-carousel.php',
		'category'        => 'layout',
		'icon'            => 'slides',
		'keywords'        => ['banner', 'slider', 'carousel', 'hero'],
		'mode'            => 'preview',
		'align'           => 'full',
		'supports'        => [
			'align' => ['full'],
			'mode'  => true,
			'jsx'   => false,
		],
	]);

	acf_register_block_type([
		'name'            => 'content-grid',
		'title'           => __('Content Grid', 'empower'),
		'description'     => __('A flexible grid of 1–4 columns, each with rich-text content.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/content-grid.php',
		'category'        => 'layout',
		'icon'            => 'grid-view',
		'keywords'        => ['grid', 'columns', 'content', 'layout'],
		// 'edit'  — fields appear inline inside the block canvas (not the right sidebar).
		// The mode toggle lets editors switch to a front-end preview at any time.
		'mode'            => 'edit',
		'supports'        => [
			'align' => false,
			'mode'  => true,  // show edit ↔ preview toggle
			'jsx'   => false, // no InnerBlocks
		],
	]);

	acf_register_block_type([
		'name'            => 'post-grid',
		'title'           => __('Post Grid', 'empower'),
		'description'     => __('Displays posts or programs in a responsive 2/3/4-column card grid with Load More.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/post-grid.php',
		'category'        => 'layout',
		'icon'            => 'grid-view',
		'keywords'        => ['posts', 'grid', 'cards', 'programs', 'loop'],
		'mode'            => 'preview',
		'supports'        => [
			'align' => false,
			'mode'  => true,
			'jsx'   => false,
		],
	]);

	acf_register_block_type([
		'name'            => 'card-grid',
		'title'           => __('Card Grid', 'empower'),
		'description'     => __('A grid of image cards with title, subtitle, content and an optional CTA button.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/card-grid.php',
		'category'        => 'layout',
		'icon'            => 'grid-view',
		'keywords'        => ['cards', 'grid', 'features', 'icons', 'image'],
		'mode'            => 'preview',
		'supports'        => [
			'align' => false,
			'mode'  => true,
			'jsx'   => false,
		],
	]);

	acf_register_block_type([
		'name'            => 'team',
		'title'           => __('Team', 'empower'),
		'description'     => __('A grid of team member cards with photo, name, role, bio and social links.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/team.php',
		'category'        => 'layout',
		'icon'            => 'groups',
		'keywords'        => ['team', 'people', 'staff', 'members'],
		'mode'            => 'preview',
		'supports'        => [
			'align' => false,
			'mode'  => true,
			'jsx'   => false,
		],
	]);

	acf_register_block_type([
		'name'            => 'contact',
		'title'           => __('Contact', 'empower'),
		'description'     => __('Contact form on the left with contact info and map on the right.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/contact.php',
		'category'        => 'layout',
		'icon'            => 'email',
		'keywords'        => ['contact', 'form', 'map', 'email', 'address'],
		'mode'            => 'preview',
		'supports'        => [
			'align' => false,
			'mode'  => true,
			'jsx'   => false,
		],
	]);

	acf_register_block_type([
		'name'            => 'icon',
		'title'           => __('Icon', 'empower'),
		'description'     => __('A styled icon with size, shape and colour options.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/icon.php',
		'category'        => 'layout',
		'icon'            => 'star-filled',
		'keywords'        => ['icon', 'symbol', 'lucide'],
		'mode'            => 'preview',
		'supports'        => ['align' => false, 'mode' => true, 'jsx' => false],
	]);

	acf_register_block_type([
		'name'            => 'divider',
		'title'           => __('Divider', 'empower'),
		'description'     => __('Horizontal rule with thickness, length and colour options.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/divider.php',
		'category'        => 'layout',
		'icon'            => 'minus',
		'keywords'        => ['divider', 'rule', 'separator', 'line'],
		'mode'            => 'preview',
		'supports'        => ['align' => false, 'mode' => true, 'jsx' => false],
	]);

	acf_register_block_type([
		'name'            => 'badge',
		'title'           => __('Badge', 'empower'),
		'description'     => __('A small pill label with optional icon and text.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/badge.php',
		'category'        => 'layout',
		'icon'            => 'tag',
		'keywords'        => ['badge', 'pill', 'label', 'tag'],
		'mode'            => 'preview',
		'supports'        => ['align' => false, 'mode' => true, 'jsx' => false],
	]);

	acf_register_block_type([
		'name'            => 'icon-cards',
		'title'           => __('Icon Cards', 'empower'),
		'description'     => __('A grid of cards each with an icon, title and description.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/icon-cards.php',
		'category'        => 'layout',
		'icon'            => 'grid-view',
		'keywords'        => ['icon', 'cards', 'grid', 'features'],
		'mode'            => 'preview',
		'supports'        => ['align' => false, 'mode' => true, 'jsx' => false],
	]);

	acf_register_block_type([
		'name'            => 'video',
		'title'           => __('Video', 'empower'),
		'description'     => __('A video poster with a play button that opens a YouTube video in a modal.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/video.php',
		'category'        => 'media',
		'icon'            => 'video-alt3',
		'keywords'        => ['video', 'youtube', 'media', 'embed', 'modal'],
		'mode'            => 'preview',
		'supports'        => ['align' => false, 'mode' => true, 'jsx' => false],
	]);

	acf_register_block_type([
		'name'            => 'testimonial-slider',
		'title'           => __('Testimonial Slider', 'empower'),
		'description'     => __('Displays a responsive carousel of testimonials from the Testimonial post type.', 'empower'),
		'render_template' => get_template_directory() . '/template-parts/blocks/testimonial-slider.php',
		'category'        => 'layout',
		'icon'            => 'format-quote',
		'keywords'        => ['testimonial', 'slider', 'carousel', 'quotes'],
		'mode'            => 'preview',
		'supports'        => ['align' => false, 'mode' => true, 'jsx' => false],
	]);
}


// ── Shared base field definitions ──────────────────────────────────────────────
// Returns the section-settings fields every block should include.
// Pass a unique $key_prefix per block to keep ACF field keys globally unique.

// $overrides — optional per-block defaults, e.g. [ 'section_padding' => 'none' ]
function empower_base_block_fields(string $key_prefix, array $overrides = []): array
{
	$fields = [];

	// ── Tab: Heading ──────────────────────────────────────────────────────
	if (! ($overrides['skip_heading'] ?? false)) {
		$fields[] = [
			'key'   => 'field_' . $key_prefix . '_tab_heading',
			'label' => __('Heading', 'empower'),
			'name'  => '',
			'type'  => 'tab',
		];
		$fields[] = [
			'key'          => 'field_' . $key_prefix . '_heading',
			'label'        => __('Section Heading', 'empower'),
			'name'         => 'heading',
			'type'         => 'wysiwyg',
			'tabs'         => 'all',
			'toolbar'      => 'full',
			'media_upload' => 0,
			'wrapper'      => ['width' => 100],
		];
		$fields[] = [
			'key'               => 'field_' . $key_prefix . '_heading_pos',
			'label'             => __('Heading Position', 'empower'),
			'name'              => 'heading_position',
			'type'              => 'button_group',
			'choices'           => [
				'left'   => __('Left', 'empower'),
				'centre' => __('Centre', 'empower'),
				'right'  => __('Right', 'empower'),
			],
			'default_value'     => 'left',
			'layout'            => 'horizontal',
			'conditional_logic' => [[
				'field'    => 'field_' . $key_prefix . '_heading',
				'operator' => '!=empty',
			]],
			'wrapper'           => ['width' => 34],
		];
		$fields[] = [
			'key'               => 'field_' . $key_prefix . '_heading_text_align',
			'label'             => __('Heading Text Align', 'empower'),
			'name'              => 'heading_text_align',
			'type'              => 'button_group',
			'choices'           => [
				'left'   => __('Left', 'empower'),
				'centre' => __('Centre', 'empower'),
				'right'  => __('Right', 'empower'),
			],
			'default_value'     => 'left',
			'layout'            => 'horizontal',
			'conditional_logic' => [[
				'field'    => 'field_' . $key_prefix . '_heading',
				'operator' => '!=empty',
			]],
			'wrapper'           => ['width' => 33],
		];
		$fields[] = [
			'key'               => 'field_' . $key_prefix . '_heading_width',
			'label'             => __('Heading Width', 'empower'),
			'name'              => 'heading_width',
			'type'              => 'button_group',
			'choices'           => [
				'default' => __('Default', 'empower'),
				'half'    => __('Half', 'empower'),
				'full'    => __('Full', 'empower'),
			],
			'default_value'     => 'default',
			'layout'            => 'horizontal',
			'conditional_logic' => [[
				'field'    => 'field_' . $key_prefix . '_heading',
				'operator' => '!=empty',
			]],
			'wrapper'           => ['width' => 33],
		];
	}

	// ── Tab: Section Settings ─────────────────────────────────────────────
	$fields[] = [
		'key'   => 'field_' . $key_prefix . '_tab_section',
		'label' => __('Section Settings', 'empower'),
		'name'  => '',
		'type'  => 'tab',
	];

	return array_merge($fields, [

		// ── Vertical padding preset ───────────────────────────────────────────
		[
			'key'           => 'field_' . $key_prefix . '_section_padding',
			'label'         => __('Vertical Padding', 'empower'),
			'name'          => 'section_padding',
			'type'          => 'button_group',
			'choices'       => [
				'none'    => __('None', 'empower'),
				'small'   => __('Small', 'empower'),
				'default' => __('Default', 'empower'),
				'large'   => __('Large', 'empower'),
				'custom'  => __('Custom', 'empower'),
			],
			'default_value' => $overrides['section_padding'] ?? 'default',
			'layout'        => 'horizontal',
			'wrapper'       => ['width' => 100],
		],

		// ── Custom padding top ────────────────────────────────────────────────
		[
			'key'               => 'field_' . $key_prefix . '_padding_top',
			'label'             => __('Padding Top (px)', 'empower'),
			'name'              => 'padding_top',
			'type'              => 'number',
			'min'               => 0,
			'max'               => 300,
			'step'              => 4,
			'placeholder'       => 80,
			'conditional_logic' => [[
				'field'    => 'field_' . $key_prefix . '_section_padding',
				'operator' => '==',
				'value'    => 'custom',
			]],
			'wrapper' => ['width' => 50],
		],

		// ── Custom padding bottom ─────────────────────────────────────────────
		[
			'key'               => 'field_' . $key_prefix . '_padding_bottom',
			'label'             => __('Padding Bottom (px)', 'empower'),
			'name'              => 'padding_bottom',
			'type'              => 'number',
			'min'               => 0,
			'max'               => 300,
			'step'              => 4,
			'placeholder'       => 80,
			'conditional_logic' => [[
				'field'    => 'field_' . $key_prefix . '_section_padding',
				'operator' => '==',
				'value'    => 'custom',
			]],
			'wrapper' => ['width' => 50],
		],

		// ── Background colour ─────────────────────────────────────────────────
		[
			'key'            => 'field_' . $key_prefix . '_bg_color',
			'label'          => __('Background Colour', 'empower'),
			'name'           => 'bg_color',
			'type'           => 'color_picker',
			'default_value'  => '#ffffff',
			'enable_opacity' => 0,
			'wrapper'        => ['width' => 25],
		],

		// ── Text colour ───────────────────────────────────────────────────────
		// Default #0F172A (theme dark) passes WCAG AA on white/light backgrounds.
		[
			'key'            => 'field_' . $key_prefix . '_text_color',
			'label'          => __('Text Colour', 'empower'),
			'name'           => 'text_color',
			'type'           => 'color_picker',
			'default_value'  => '#0F172A',
			'enable_opacity' => 0,
			'wrapper'        => ['width' => 25],
		],

		// ── Background image ──────────────────────────────────────────────────
		[
			'key'           => 'field_' . $key_prefix . '_bg_image',
			'label'         => __('Background Image', 'empower'),
			'name'          => 'bg_image',
			'type'          => 'image',
			'return_format' => 'url',
			'preview_size'  => 'thumbnail',
			'wrapper'       => ['width' => 25],
		],

		// ── Image overlay ─────────────────────────────────────────────────────
		// Adds a dark translucent layer over the bg image so text stays readable.
		// Only shown when a background image is selected.
		[
			'key'               => 'field_' . $key_prefix . '_bg_overlay',
			'label'             => __('Image Overlay', 'empower'),
			'name'              => 'bg_overlay',
			'type'              => 'select',
			'choices'           => [
				'none'       => __('None', 'empower'),
				'light'      => __('Light — 20%', 'empower'),
				'medium'     => __('Medium — 40%', 'empower'),
				'dark'       => __('Dark — 60%', 'empower'),
				'extra_dark' => __('Extra Dark — 72%', 'empower'),
			],
			'default_value'     => 'medium',
			'conditional_logic' => [[
				'field'    => 'field_' . $key_prefix . '_bg_image',
				'operator' => '!=empty',
			]],
			'wrapper'           => ['width' => 25],
		],

		// ── Section overlay ──────────────────────────────────────────────────────
		// Adds a translucent colour layer over the entire section.
		// Works with or without a background image.
		// When no colour is selected the bg_color is used as fallback.
		[
			'key'           => 'field_' . $key_prefix . '_section_overlay',
			'label'         => __('Section Overlay', 'empower'),
			'name'          => 'section_overlay',
			'type'          => 'true_false',
			'message'       => __('Add a colour overlay over this section', 'empower'),
			'default_value' => 0,
			'ui'            => 1,
			'wrapper'       => ['width' => 25],
		],
		[
			'key'               => 'field_' . $key_prefix . '_section_overlay_color',
			'label'             => __('Overlay Colour', 'empower'),
			'name'              => 'section_overlay_color',
			'type'              => 'color_picker',
			'enable_opacity'    => 1,
			'default_value'     => 'rgba(0,0,0,0.4)',
			'conditional_logic' => [[
				[
					'field'    => 'field_' . $key_prefix . '_section_overlay',
					'operator' => '==',
					'value'    => '1',
				],
			]],
			'wrapper'           => ['width' => 25],
		],

		// ── Block ID ──────────────────────────────────────────────────────────
		[
			'key'          => 'field_' . $key_prefix . '_block_id',
			'label'        => __('Block ID', 'empower'),
			'name'         => 'block_id',
			'type'         => 'text',
			'placeholder'  => 'e.g. about-section',
			'instructions' => __('Sets the HTML id — use for anchor links (#about-section).', 'empower'),
			'wrapper'      => ['width' => 50],
		],

		// ── Additional CSS classes ─────────────────────────────────────────────
		[
			'key'          => 'field_' . $key_prefix . '_block_classes',
			'label'        => __('Additional CSS Classes', 'empower'),
			'name'         => 'block_classes',
			'type'         => 'text',
			'placeholder'  => 'e.g. my-class another-class',
			'instructions' => __('Space-separated class names appended to the section wrapper.', 'empower'),
			'wrapper'      => ['width' => 50],
		],

	]);
}


// ── Section wrapper attribute helper ──────────────────────────────────────────
// Call from inside a block render template to get the class + style strings
// for the outer <section> element.
//
// Returns: [ 'class' => string, 'style' => string ]

function empower_block_section_attrs(): array
{
	$padding = get_field('section_padding') ?: 'default';

	$padding_classes = [
		'none'    => '',
		'small'   => 'py-8 lg:py-14',
		'default' => 'py-14 lg:py-20',
		'large'   => 'py-20 lg:py-28',
		'custom'  => '',
	];

	$class = $padding_classes[$padding] ?? $padding_classes['default'];

	$styles = [];

	$bg_color   = get_field('bg_color');
	$text_color = get_field('text_color');
	$bg_image_raw     = get_field('bg_image');
	$bg_image_url     = is_array($bg_image_raw) ? ($bg_image_raw['url']     ?? '') : ($bg_image_raw ?: '');
	$bg_image_caption = is_array($bg_image_raw) ? ($bg_image_raw['caption'] ?? '') : '';
	$bg_image         = $bg_image_url;

	// Only emit inline style when the value differs from the site default.
	if ($bg_color && '#ffffff' !== strtolower($bg_color)) {
		$styles[] = 'background-color:' . $bg_color;
	}
	if ($text_color && '#0f172a' !== strtolower($text_color)) {
		$styles[] = 'color:' . $text_color;
	}
	if ($bg_image_url) {
		$styles[] = 'background-image:url(' . esc_url($bg_image_url) . ')';
		$styles[] = 'background-size:cover';
		$styles[] = 'background-position:center center';
		$styles[] = 'background-repeat:no-repeat';
	}

	// Custom padding values override the class-based padding.
	if ('custom' === $padding) {
		$pt = get_field('padding_top');
		$pb = get_field('padding_bottom');
		if ('' !== $pt && null !== $pt) {
			$styles[] = 'padding-top:' . absint($pt) . 'px';
		}
		if ('' !== $pb && null !== $pb) {
			$styles[] = 'padding-bottom:' . absint($pb) . 'px';
		}
	}

	// ── Overlay (only relevant when a bg image is set) ───────────────────────
	// Color: uses the bg_color value so the tint matches the section palette.
	// Falls back to black (#000000) when no bg_color is chosen.
	$overlay_map = [
		'light'      => '0.2',
		'medium'     => '0.4',
		'dark'       => '0.6',
		'extra_dark' => '0.72',
	];
	$bg_overlay      = get_field('bg_overlay') ?: 'none';
	$overlay_opacity = ($bg_image && isset($overlay_map[$bg_overlay]))
		? $overlay_map[$bg_overlay]
		: '';

	// Resolve overlay colour: bg_color → fallback black.
	$raw_bg_color    = get_field('bg_color');
	$overlay_color   = ($raw_bg_color && '#ffffff' !== strtolower($raw_bg_color))
		? $raw_bg_color
		: '#000000';

	// ── General section overlay (works with or without bg_image) ───────────
	// Takes priority over the image overlay when both are set.
	// The color picker has opacity enabled, so $overlay_opacity is set to '1'
	// and transparency is carried by the rgba value itself.
	$section_overlay       = get_field('section_overlay');
	$section_overlay_color = get_field('section_overlay_color');
	if ($section_overlay) {
		if ($section_overlay_color) {
			$overlay_color = $section_overlay_color;
		} elseif ($raw_bg_color && '#ffffff' !== strtolower($raw_bg_color)) {
			$overlay_color = $raw_bg_color;
		} else {
			$overlay_color = 'rgba(0,0,0,0.4)';
		}
		$overlay_opacity = '1';
	}

	// Detect dark sections so CSS can flip heading colours automatically.
	// A section is considered dark when: (a) a text colour close to white is
	// explicitly chosen, or (b) the bg colour itself is a known dark value.
	$is_dark_section = false;
	if ($text_color) {
		// Strip #, normalise to lowercase 6-char hex, compute rough luminance.
		$hex = ltrim(strtolower($text_color), '#');
		if (strlen($hex) === 3) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if (strlen($hex) === 6) {
			$r        = hexdec(substr($hex, 0, 2)) / 255;
			$g        = hexdec(substr($hex, 2, 2)) / 255;
			$b        = hexdec(substr($hex, 4, 2)) / 255;
			$luminance = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
			if ($luminance > 0.6) {
				$is_dark_section = true; // light text => dark background
			}
		}
	}
	if (! $is_dark_section && $bg_color) {
		$hex = ltrim(strtolower($bg_color), '#');
		if (strlen($hex) === 3) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if (strlen($hex) === 6) {
			$r        = hexdec(substr($hex, 0, 2)) / 255;
			$g        = hexdec(substr($hex, 2, 2)) / 255;
			$b        = hexdec(substr($hex, 4, 2)) / 255;
			$luminance = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
			if ($luminance < 0.2) {
				$is_dark_section = true; // very dark background
			}
		}
	}
	if ($is_dark_section) {
		$class = trim($class . ' section-dark');
	}

	$block_id      = sanitize_html_class(get_field('block_id') ?: '');
	$block_classes = esc_attr(get_field('block_classes') ?: '');

	return [
		'class'         => $class,
		'style'         => $styles ? implode('; ', $styles) : '',
		'overlay'       => $overlay_opacity,  // '0.2' – '0.72', or '' for none
		'overlay_color' => $overlay_color,    // hex/rgba colour for the overlay tint
		'bg_caption'    => $bg_image_caption, // attachment caption for the bg image
		'block_id'      => $block_id,         // HTML id attribute value
		'block_classes' => $block_classes,    // extra class names
	];
}

/**
 * Return HTML for a section background image caption.
 * Drop inside any block template that uses empower_block_section_attrs().
 *
 * @param array $attrs  Return value of empower_block_section_attrs().
 * @return string
 */
function empower_section_bg_caption(array $attrs): string
{
	if (empty($attrs['bg_caption'])) return '';
	return '<p class="section-bg-caption" aria-label="' . esc_attr__('Image credit', 'empower') . '">' . esc_html($attrs['bg_caption']) . '</p>';
}


/**
 * Curated Lucide icon choices for ACF select fields.
 * Keys are kebab-case icon slugs; values are human-readable labels.
 */
function empower_icon_choices(): array
{
	return [
		// Arrows & Navigation
		'arrow-right'     => 'Arrow Right',
		'arrow-left'      => 'Arrow Left',
		'arrow-up'        => 'Arrow Up',
		'arrow-down'      => 'Arrow Down',
		'chevron-right'   => 'Chevron Right',
		'chevron-up'      => 'Chevron Up',
		'external-link'   => 'External Link',
		// Communication & People
		'mail'            => 'Mail',
		'phone'           => 'Phone',
		'send'            => 'Send',
		'users'           => 'Users / Team',
		'handshake'       => 'Handshake',
		'heart'           => 'Heart',
		// Business & Work
		'briefcase'       => 'Briefcase',
		'building-2'      => 'Building',
		'settings'        => 'Settings',
		'layers'          => 'Layers',
		'target'          => 'Target',
		'trending-up'     => 'Trending Up',
		'bar-chart-2'     => 'Bar Chart',
		'award'           => 'Award',
		'badge-check'     => 'Badge Check',
		'rocket'          => 'Rocket',
		// Content & Info
		'info'            => 'Info',
		'help-circle'     => 'Help / FAQ',
		'alert-triangle'  => 'Warning',
		'star'            => 'Star',
		'lightbulb'       => 'Lightbulb / Idea',
		'zap'             => 'Zap / Lightning',
		'shield'          => 'Shield',
		'home'            => 'Home',
		'globe'           => 'Globe',
		'map-pin'         => 'Map Pin',
		'calendar'        => 'Calendar',
		'clock'           => 'Clock',
		'search'          => 'Search',
		// Files & Media
		'file-text'       => 'Document',
		'download'        => 'Download',
		// Nonprofit / programs / values
		'compass'         => 'Compass / Guidance',
		'graduation-cap'  => 'Graduation Cap / Learning',
		'soup'            => 'Soup / Meals',
		'hand-heart'      => 'Helping Hand',
		'credit-card'     => 'Donation / Card',
		'telescope'       => 'Telescope / Vision',
		'sparkles'        => 'Sparkles / Values',
		'sprout'          => 'Sprout / Growth',
		// Nature & Other
		'leaf'            => 'Leaf / Eco',
		'plus'            => 'Plus',
		'lock'            => 'Lock',
		'tag'             => 'Tag',
		// Industry & Materials
		'beaker'          => 'Beaker / Lab',
		'droplet'         => 'Droplet / Water',
		'stone'           => 'Stone / Rock',
		'hard-hat'        => 'Hard Hat / Safety',
	];
}

/**
 * Theme colour choices for icon/badge/card colour pickers.
 */
function empower_color_choices(): array
{
	return [
		'primary' => 'Primary',
		'accent'  => 'Accent',
		'success' => 'Success',
		'info'    => 'Info',
		'warning' => 'Warning',
		'danger'  => 'Danger',
		'dark'    => 'Dark',
		'muted'   => 'Muted',
	];
}


function empower_button_type_choices(): array
{
	return [
		'primary'   => __('Primary', 'empower'),
		'secondary' => __('Secondary', 'empower'),
		'accent'    => __('Accent', 'empower'),
		'success'   => __('Success', 'empower'),
		'danger'    => __('Danger', 'empower'),
		'outline'   => __('Outline', 'empower'),
		'ghost'     => __('Ghost', 'empower'),
	];
}


// ── Field groups ───────────────────────────────────────────────────────────────

add_action('acf/init', 'empower_register_block_field_groups');

function empower_register_block_field_groups(): void
{
	if (! function_exists('acf_add_local_field_group')) {
		return;
	}

	// ── Content Grid ──────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_block_content_grid',
		'title'  => __('Content Grid', 'empower'),
		'fields' => array_merge(

			// ── Content tab ───────────────────────────────────────────────────
			[
				[
					'key'   => 'field_cgrid_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],

				// Columns — 50 % so it pairs with Column Gap to fill one row
				[
					'key'           => 'field_cgrid_columns',
					'label'         => __('Columns', 'empower'),
					'name'          => 'columns',
					'type'          => 'button_group',
					'choices'       => [
						'1' => '1',
						'2' => '2',
						'3' => '3',
						'4' => '4',
					],
					'default_value' => '3',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 50],
				],

				// Gap — 50 % fills the rest of row 1
				[
					'key'           => 'field_cgrid_gap',
					'label'         => __('Column Gap', 'empower'),
					'name'          => 'column_gap',
					'type'          => 'button_group',
					'choices'       => [
						'sm' => __('Small', 'empower'),
						'md' => __('Medium', 'empower'),
						'lg' => __('Large', 'empower'),
					],
					'default_value' => 'md',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 50],
				],

				// Vertical alignment — 50 % starts row 2
				[
					'key'           => 'field_cgrid_valign',
					'label'         => __('Vertical Alignment', 'empower'),
					'name'          => 'vertical_align',
					'type'          => 'button_group',
					'choices'       => [
						'top'    => __('Top', 'empower'),
						'centre' => __('Centre', 'empower'),
						'bottom' => __('Bottom', 'empower'),
					],
					'default_value' => 'top',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 50],
				],

				// Horizontal alignment — 50 % fills the rest of row 2
				[
					'key'           => 'field_cgrid_halign',
					'label'         => __('Horizontal Alignment', 'empower'),
					'name'          => 'horizontal_align',
					'type'          => 'button_group',
					'choices'       => [
						'left'   => __('Left', 'empower'),
						'centre' => __('Centre', 'empower'),
						'right'  => __('Right', 'empower'),
					],
					'default_value' => 'left',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 50],
				],

				// Grid row alignment
				[
					'key'           => 'field_cgrid_grid_align',
					'label'         => __('Grid Row Alignment', 'empower'),
					'name'          => 'grid_align',
					'type'          => 'button_group',
					'choices'       => [
						'left'   => __('Left', 'empower'),
						'center' => __('Centre', 'empower'),
						'right'  => __('Right', 'empower'),
					],
					'default_value' => 'left',
					'layout'        => 'horizontal',
					'instructions'  => __('How to align an incomplete last row (e.g. 2 items in a 3-column grid).', 'empower'),
					'wrapper'       => ['width' => 100],
				],

				// Grid items repeater
				[
					'key'          => 'field_cgrid_items',
					'label'        => __('Grid Items', 'empower'),
					'name'         => 'grid_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __('Add Item', 'empower'),
					'sub_fields'   => [
						[
							'key'          => 'field_cgrid_item_content',
							'label'        => __('Content', 'empower'),
							'name'         => 'content',
							'type'         => 'wysiwyg',
							'tabs'         => 'all',
							'toolbar'      => 'full',
							'media_upload' => 1,
						],
					],
				],

				// CTA Buttons — displayed below the grid
				[
					'key'          => 'field_cgrid_cta_buttons',
					'label'        => __('CTA Buttons', 'empower'),
					'name'         => 'cta_buttons',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __('Add Button', 'empower'),
					'wrapper'      => ['width' => 100],
					'sub_fields'   => [
						[
							'key'           => 'field_cgrid_cta_btn',
							'label'         => __('Button', 'empower'),
							'name'          => 'button',
							'type'          => 'link',
							'return_format' => 'array',
							'wrapper'       => ['width' => 60],
						],
						[
							'key'           => 'field_cgrid_cta_btn_type',
							'label'         => __('Button Type', 'empower'),
							'name'          => 'button_type',
							'type'          => 'select',
							'choices'       => empower_button_type_choices(),
							'default_value' => 'primary',
							'wrapper'       => ['width' => 40],
						],
					],
				],
				[
					'key'               => 'field_cgrid_cta_align',
					'label'             => __('Button Alignment', 'empower'),
					'name'              => 'cta_alignment',
					'type'              => 'button_group',
					'choices'           => [
						'none'   => __('None (default)', 'empower'),
						'left'   => __('Left', 'empower'),
						'center' => __('Centre', 'empower'),
						'right'  => __('Right', 'empower'),
					],
					'default_value'     => 'none',
					'layout'            => 'horizontal',
					'conditional_logic' => [[[
						'field'    => 'field_cgrid_cta_buttons',
						'operator' => '!=empty',
					]]],
					'wrapper'           => ['width' => 100],
				],
			],

			// ── Section settings tab (shared) ──────────────────────────────────
			empower_base_block_fields('cgrid')
		),

		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/content-grid']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Banner Carousel ────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_block_banner_carousel',
		'title'  => __('Banner Carousel', 'empower'),
		'fields' => array_merge(

			// ── Slides tab ────────────────────────────────────────────────────
			[
				[
					'key'   => 'field_carousel_tab_slides',
					'label' => __('Slides', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],

				// Banner items repeater
				[
					'key'          => 'field_carousel_items',
					'label'        => __('Banner Items', 'empower'),
					'name'         => 'banner_items',
					'type'         => 'repeater',
					'layout'       => 'block',
					'min'          => 1,
					'button_label' => __('Add Slide', 'empower'),
					'sub_fields'   => [

						// Slide background image
						[
							'key'           => 'field_carousel_item_bg',
							'label'         => __('Background Image', 'empower'),
							'name'          => 'slide_bg',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
							'wrapper'       => ['width' => 30],
						],

						// Slide overlay strength
						[
							'key'           => 'field_carousel_item_overlay',
							'label'         => __('Slide Overlay', 'empower'),
							'name'          => 'slide_overlay',
							'type'          => 'select',
							'choices'       => [
								'none'       => __('None', 'empower'),
								'light'      => __('Light — 20%', 'empower'),
								'medium'     => __('Medium — 40%', 'empower'),
								'dark'       => __('Dark — 60%', 'empower'),
								'extra_dark' => __('Extra Dark — 72%', 'empower'),
							],
							'default_value' => 'dark',
							'wrapper'       => ['width' => 20],
						],

						// Content area scrim (gradient over image behind text)
						[
							'key'           => 'field_carousel_item_content_scrim',
							'label'         => __('Content Scrim', 'empower'),
							'name'          => 'content_scrim',
							'type'          => 'select',
							'instructions'  => __('Gradient behind the text that fades into the image. Left→transparent on desktop, bottom→transparent on mobile.', 'empower'),
							'choices'       => [
								'none'   => __('None', 'empower'),
								'light'  => __('Light', 'empower'),
								'medium' => __('Medium', 'empower'),
								'dark'   => __('Dark', 'empower'),
							],
							'default_value' => 'none',
							'wrapper'       => ['width' => 20],
						],

						// Rich text content
						[
							'key'          => 'field_carousel_item_content',
							'label'        => __('Content', 'empower'),
							'name'         => 'slide_content',
							'type'         => 'wysiwyg',
							'tabs'         => 'all',
							'toolbar'      => 'full',
							'media_upload' => 0,
						],

						// CTA buttons repeater (up to 2)
						[
							'key'          => 'field_carousel_item_ctas',
							'label'        => __('CTA Buttons', 'empower'),
							'name'         => 'cta_buttons',
							'type'         => 'repeater',
							'layout'       => 'table',
							'max'          => 3,
							'button_label' => __('Add Button', 'empower'),
							'wrapper'      => ['width' => 100],
							'sub_fields'   => [
								[
									'key'     => 'field_carousel_cta_label',
									'label'   => __('Label', 'empower'),
									'name'    => 'cta_label',
									'type'    => 'text',
									'wrapper' => ['width' => 30],
								],
								[
									'key'     => 'field_carousel_cta_url',
									'label'   => __('URL', 'empower'),
									'name'    => 'cta_url',
									'type'    => 'url',
									'wrapper' => ['width' => 45],
								],
								[
									'key'           => 'field_carousel_cta_type',
									'label'         => __('Style', 'empower'),
									'name'          => 'cta_type',
									'type'          => 'select',
									'choices'       => [
										'btn-primary'  => __('Primary', 'empower'),
										'btn-secondary' => __('Secondary', 'empower'),
										'btn-accent'   => __('Accent', 'empower'),
										'btn-outline'  => __('Outline', 'empower'),
										'btn-ghost'    => __('Ghost', 'empower'),
									],
									'default_value' => 'btn-primary',
									'wrapper'       => ['width' => 25],
								],
							],
						],
					],
				],
			],

			// ── Carousel settings tab ─────────────────────────────────────────
			[
				[
					'key'   => 'field_carousel_tab_settings',
					'label' => __('Carousel Settings', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],
				[
					'key'           => 'field_carousel_autoplay',
					'label'         => __('Autoplay', 'empower'),
					'name'          => 'autoplay',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'               => 'field_carousel_interval',
					'label'             => __('Autoplay Speed (ms)', 'empower'),
					'name'              => 'autoplay_interval',
					'type'              => 'number',
					'default_value'     => 5000,
					'min'               => 1000,
					'max'               => 15000,
					'step'              => 500,
					'conditional_logic' => [[
						'field'    => 'field_carousel_autoplay',
						'operator' => '==',
						'value'    => '1',
					]],
					'wrapper'           => ['width' => 25],
				],
				[
					'key'           => 'field_carousel_arrows',
					'label'         => __('Show Arrows', 'empower'),
					'name'          => 'show_arrows',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'           => 'field_carousel_dots',
					'label'         => __('Show Dots', 'empower'),
					'name'          => 'show_dots',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => ['width' => 25],
				],
			],

			// ── Section settings tab (shared) ─────────────────────────────────
			empower_base_block_fields('carousel', ['section_padding' => 'none', 'skip_heading' => true])
		),

		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/banner-carousel']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Banner ─────────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_block_banner',
		'title'  => __('Banner', 'empower'),
		'fields' => array_merge(

			[
				[
					'key'   => 'field_banner_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],

				// Background image
				[
					'key'           => 'field_banner_bg',
					'label'         => __('Background Image', 'empower'),
					'name'          => 'slide_bg',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'wrapper'       => ['width' => 30],
				],

				// Overlay strength
				[
					'key'               => 'field_banner_overlay',
					'label'             => __('Overlay', 'empower'),
					'name'              => 'slide_overlay',
					'type'              => 'select',
					'choices'           => [
						'none'       => __('None', 'empower'),
						'light'      => __('Light — 20%', 'empower'),
						'medium'     => __('Medium — 40%', 'empower'),
						'dark'       => __('Dark — 60%', 'empower'),
						'extra_dark' => __('Extra Dark — 72%', 'empower'),
					],
					'default_value'     => 'dark',
					'conditional_logic' => [[
						'field'    => 'field_banner_bg',
						'operator' => '!=empty',
					]],
					'wrapper'           => ['width' => 20],
				],

				// Content area scrim (gradient over image behind text)
				[
					'key'               => 'field_banner_content_scrim',
					'label'             => __('Content Scrim', 'empower'),
					'name'              => 'content_scrim',
					'type'              => 'select',
					'instructions'      => __('Gradient behind the text that fades into the image. Left→transparent on desktop, bottom→transparent on mobile.', 'empower'),
					'choices'           => [
						'none'   => __('None', 'empower'),
						'light'  => __('Light', 'empower'),
						'medium' => __('Medium', 'empower'),
						'dark'   => __('Dark', 'empower'),
					],
					'default_value'     => 'none',
					'conditional_logic' => [[
						'field'    => 'field_banner_bg',
						'operator' => '!=empty',
					]],
					'wrapper'           => ['width' => 20],
				],

				// Rich text content
				[
					'key'          => 'field_banner_content',
					'label'        => __('Content', 'empower'),
					'name'         => 'slide_content',
					'type'         => 'wysiwyg',
					'tabs'         => 'all',
					'toolbar'      => 'full',
					'media_upload' => 0,
				],

				// CTA buttons
				[
					'key'          => 'field_banner_ctas',
					'label'        => __('CTA Buttons', 'empower'),
					'name'         => 'cta_buttons',
					'type'         => 'repeater',
					'layout'       => 'table',
					'max'          => 3,
					'button_label' => __('Add Button', 'empower'),
					'wrapper'      => ['width' => 100],
					'sub_fields'   => [
						[
							'key'     => 'field_banner_cta_label',
							'label'   => __('Label', 'empower'),
							'name'    => 'cta_label',
							'type'    => 'text',
							'wrapper' => ['width' => 30],
						],
						[
							'key'     => 'field_banner_cta_url',
							'label'   => __('URL', 'empower'),
							'name'    => 'cta_url',
							'type'    => 'url',
							'wrapper' => ['width' => 45],
						],
						[
							'key'           => 'field_banner_cta_type',
							'label'         => __('Style', 'empower'),
							'name'          => 'cta_type',
							'type'          => 'select',
							'choices'       => [
								'btn-primary'   => __('Primary', 'empower'),
								'btn-secondary' => __('Secondary', 'empower'),
								'btn-accent'    => __('Accent', 'empower'),
								'btn-outline'   => __('Outline', 'empower'),
								'btn-ghost'     => __('Ghost', 'empower'),
							],
							'default_value' => 'btn-primary',
							'wrapper'       => ['width' => 25],
						],
					],
				],
			],

			empower_base_block_fields('banner', ['section_padding' => 'none', 'skip_heading' => true])
		),

		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/banner']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Post Grid ──────────────────────────────────────────────────────────────
	acf_add_local_field_group([
		'key'    => 'group_empower_block_post_grid',
		'title'  => __('Post Grid', 'empower'),
		'fields' => array_merge(
			// ── Content tab ───────────────────────────────────────────────────
			[
				[
					'key'   => 'field_pgrid_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],
				// Post type selector
				[
					'key'           => 'field_pgrid_post_type',
					'label'         => __('Post Type', 'empower'),
					'name'          => 'post_type',
					'type'          => 'button_group',
					'choices'       => [
						'post'     => __('Posts', 'empower'),
						'programs' => __('Programs', 'empower'),
					],
					'default_value' => 'post',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 100],
				],
				// Columns
				[
					'key'           => 'field_pgrid_columns',
					'label'         => __('Columns', 'empower'),
					'name'          => 'columns',
					'type'          => 'button_group',
					'choices'       => ['2' => '2', '3' => '3', '4' => '4'],
					'default_value' => '3',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 33],
				],
				// Posts per page
				[
					'key'           => 'field_pgrid_per_page',
					'label'         => __('Posts Per Page', 'empower'),
					'name'          => 'posts_per_page',
					'type'          => 'number',
					'default_value' => 6,
					'min'           => 1,
					'max'           => 50,
					'wrapper'       => ['width' => 33],
				],
				// Search bar toggle
				[
					'key'           => 'field_pgrid_show_search',
					'label'         => __('Show Search', 'empower'),
					'name'          => 'show_search',
					'type'          => 'true_false',
					'ui'            => 1,
					'default_value' => 0,
					'wrapper'       => ['width' => 34],
				],
				// Button label
				[
					'key'           => 'field_pgrid_btn_label',
					'label'         => __('Button Label', 'empower'),
					'name'          => 'button_label',
					'type'          => 'text',
					'placeholder'   => __('Read More', 'empower'),
					'wrapper'       => ['width' => 50],
				],
			],

			// ── Section settings tab (shared) ──────────────────────────────────
			empower_base_block_fields('pgrid')
		),

		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/post-grid']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Contact (form + info) ──────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_block_contact',
		'title'  => __('Contact', 'empower'),
		'fields' => array_merge(

			[
				[
					'key'   => 'field_contact_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],

				// Form intro content — shown above the contact form
				[
					'key'          => 'field_contact_form_heading',
					'label'        => __('Form Intro Content', 'empower'),
					'name'         => 'form_heading',
					'type'         => 'wysiwyg',
					'tabs'         => 'all',
					'toolbar'      => 'full',
					'media_upload' => 0,
					'instructions' => __('Optional content displayed above the contact form.', 'empower'),
					'wrapper'      => ['width' => 100],
				],
				// Form intro text alignment (desktop) — conditional
				[
					'key'               => 'field_contact_form_heading_align',
					'label'             => __('Form Intro Align', 'empower'),
					'name'              => 'form_heading_align',
					'type'              => 'button_group',
					'choices'           => [
						'left'   => __('Left', 'empower'),
						'center' => __('Centre', 'empower'),
						'right'  => __('Right', 'empower'),
					],
					'default_value'     => 'left',
					'layout'            => 'horizontal',
					'conditional_logic' => [[['field' => 'field_contact_form_heading', 'operator' => '!=empty']]],
					'wrapper'           => ['width' => 50],
				],
				// Form intro mobile text alignment — conditional
				[
					'key'               => 'field_contact_form_heading_mobile_align',
					'label'             => __('Form Intro Mobile Align', 'empower'),
					'name'              => 'form_heading_mobile_align',
					'type'              => 'button_group',
					'choices'           => [
						'default' => __('Default', 'empower'),
						'left'    => __('Left', 'empower'),
						'center'  => __('Centre', 'empower'),
						'right'   => __('Right', 'empower'),
					],
					'default_value'     => 'default',
					'layout'            => 'horizontal',
					'conditional_logic' => [[['field' => 'field_contact_form_heading', 'operator' => '!=empty']]],
					'wrapper'           => ['width' => 50],
				],

				// Submit button label
				[
					'key'         => 'field_contact_submit_label',
					'label'       => __('Submit Button Label', 'empower'),
					'name'        => 'submit_label',
					'type'        => 'text',
					'placeholder' => __('Send Message', 'empower'),
					'wrapper'     => ['width' => 50],
				],
			],

			empower_base_block_fields('contact')
		),

		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/contact']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Card Grid ──────────────────────────────────────────────────────────────

	// Shared display-settings fields reused by both Card Grid and Team.
	$card_display_fields = static function (string $prefix): array {
		return [
			[
				'key'           => 'field_' . $prefix . '_columns',
				'label'         => __('Columns', 'empower'),
				'name'          => 'columns',
				'type'          => 'button_group',
				'choices'       => ['2' => '2', '3' => '3', '4' => '4'],
				'default_value' => '3',
				'layout'        => 'horizontal',
				'wrapper'       => ['width' => 50],
			],
			[
				'key'           => 'field_' . $prefix . '_image_shape',
				'label'         => __('Image Shape', 'empower'),
				'name'          => 'image_shape',
				'type'          => 'button_group',
				'choices'       => [
					'normal' => __('Normal', 'empower'),
					'curved' => __('Curved', 'empower'),
					'circle' => __('Circle', 'empower'),
				],
				'default_value' => 'normal',
				'layout'        => 'horizontal',
				'wrapper'       => ['width' => 50],
			],
			[
				'key'               => 'field_' . $prefix . '_image_ratio',
				'label'             => __('Image Ratio', 'empower'),
				'name'              => 'image_ratio',
				'type'              => 'button_group',
				'choices'           => [
					'square' => __('1:1 Square', 'empower'),
					'wide'   => __('16:9 Wide', 'empower'),
				],
				'default_value'     => 'square',
				'layout'            => 'horizontal',
				'conditional_logic' => [[
					['field' => 'field_' . $prefix . '_image_shape', 'operator' => '!=', 'value' => 'circle'],
				]],
				'wrapper'           => ['width' => 50],
			],
			[
				'key'           => 'field_' . $prefix . '_gap',
				'label'         => __('Card Gap', 'empower'),
				'name'          => 'card_gap',
				'type'          => 'button_group',
				'choices'       => [
					'sm' => __('Small', 'empower'),
					'md' => __('Medium', 'empower'),
					'lg' => __('Large', 'empower'),
				],
				'default_value' => 'md',
				'layout'        => 'horizontal',
				'wrapper'       => ['width' => 50],
			],
			[
				'key'           => 'field_' . $prefix . '_text_align',
				'label'         => __('Text Alignment', 'empower'),
				'name'          => 'text_align',
				'type'          => 'button_group',
				'choices'       => [
					'left'   => __('Left', 'empower'),
					'center' => __('Centre', 'empower'),
					'right'  => __('Right', 'empower'),
				],
				'default_value' => 'left',
				'layout'        => 'horizontal',
				'wrapper'       => ['width' => 50],
			],
			[
				'key'           => 'field_' . $prefix . '_grid_align',
				'label'         => __('Grid Row Alignment', 'empower'),
				'name'          => 'grid_align',
				'type'          => 'button_group',
				'choices'       => [
					'left'   => __('Left', 'empower'),
					'center' => __('Centre', 'empower'),
					'right'  => __('Right', 'empower'),
				],
				'default_value' => 'left',
				'layout'        => 'horizontal',
				'instructions'  => __('How to align an incomplete last row (e.g. 2 cards in a 3-column grid).', 'empower'),
				'wrapper'       => ['width' => 100],
			],
		];
	};

	acf_add_local_field_group([
		'key'    => 'group_empower_block_card_grid',
		'title'  => __('Card Grid', 'empower'),
		'fields' => array_merge(

			[
				[
					'key'   => 'field_cgrd_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],
			],

			$card_display_fields('cgrd'),

			[
				// Cards repeater
				[
					'key'          => 'field_cgrd_cards',
					'label'        => __('Cards', 'empower'),
					'name'         => 'cards',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __('Add Card', 'empower'),
					'wrapper'      => ['width' => 100],
					'sub_fields'   => [
						[
							'key'           => 'field_cgrd_card_image',
							'label'         => __('Image', 'empower'),
							'name'          => 'image',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
							'wrapper'       => ['width' => 25],
						],
						[
							'key'     => 'field_cgrd_card_title',
							'label'   => __('Title', 'empower'),
							'name'    => 'title',
							'type'    => 'text',
							'wrapper' => ['width' => 35],
						],
						[
							'key'     => 'field_cgrd_card_subtitle',
							'label'   => __('Subtitle', 'empower'),
							'name'    => 'subtitle',
							'type'    => 'text',
							'wrapper' => ['width' => 40],
						],
						[
							'key'     => 'field_cgrd_card_content',
							'label'   => __('Content', 'empower'),
							'name'    => 'content',
							'type'    => 'textarea',
							'rows'    => 3,
							'wrapper' => ['width' => 100],
						],
						[
							'key'     => 'field_cgrd_card_btn_label',
							'label'   => __('Button Label', 'empower'),
							'name'    => 'button_label',
							'type'    => 'text',
							'wrapper' => ['width' => 30],
						],
						[
							'key'     => 'field_cgrd_card_btn_url',
							'label'   => __('Button URL', 'empower'),
							'name'    => 'button_url',
							'type'    => 'url',
							'wrapper' => ['width' => 35],
						],
						[
							'key'           => 'field_cgrd_card_btn_type',
							'label'         => __('Button Type', 'empower'),
							'name'          => 'button_type',
							'type'          => 'select',
							'choices'       => empower_button_type_choices(),
							'default_value' => 'outline',
							'wrapper'       => ['width' => 20],
						],
						[
							'key'           => 'field_cgrd_card_btn_target',
							'label'         => __('Open in new tab', 'empower'),
							'name'          => 'button_new_tab',
							'type'          => 'true_false',
							'default_value' => 0,
							'ui'            => 1,
							'wrapper'       => ['width' => 15],
						],
					],
				],
			],

			empower_base_block_fields('cgrd')
		),

		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/card-grid']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Team ───────────────────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_block_team',
		'title'  => __('Team', 'empower'),
		'fields' => array_merge(

			[
				[
					'key'   => 'field_team_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],
			],

			$card_display_fields('team'),

			[
				// Members repeater
				[
					'key'          => 'field_team_members',
					'label'        => __('Team Members', 'empower'),
					'name'         => 'members',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __('Add Member', 'empower'),
					'wrapper'      => ['width' => 100],
					'sub_fields'   => [
						[
							'key'           => 'field_team_member_photo',
							'label'         => __('Photo', 'empower'),
							'name'          => 'photo',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
							'wrapper'       => ['width' => 20],
						],
						[
							'key'     => 'field_team_member_name',
							'label'   => __('Name', 'empower'),
							'name'    => 'name',
							'type'    => 'text',
							'wrapper' => ['width' => 35],
						],
						[
							'key'     => 'field_team_member_role',
							'label'   => __('Role / Title', 'empower'),
							'name'    => 'role',
							'type'    => 'text',
							'wrapper' => ['width' => 35],
						],
						[
							'key'     => 'field_team_member_bio',
							'label'   => __('Bio', 'empower'),
							'name'    => 'bio',
							'type'    => 'textarea',
							'rows'    => 3,
							'wrapper' => ['width' => 100],
						],
						// Social links sub-repeater
						[
							'key'          => 'field_team_member_social',
							'label'        => __('Social Links', 'empower'),
							'name'         => 'social_links',
							'type'         => 'repeater',
							'layout'       => 'table',
							'max'          => 5,
							'button_label' => __('Add Link', 'empower'),
							'wrapper'      => ['width' => 100],
							'sub_fields'   => [
								[
									'key'     => 'field_team_social_platform',
									'label'   => __('Platform', 'empower'),
									'name'    => 'platform',
									'type'    => 'select',
									'choices' => [
										'linkedin'  => __('LinkedIn', 'empower'),
										'twitter'   => __('X / Twitter', 'empower'),
										'facebook'  => __('Facebook', 'empower'),
										'instagram' => __('Instagram', 'empower'),
										'youtube'   => __('YouTube', 'empower'),
									],
									'default_value' => 'linkedin',
									'wrapper'       => ['width' => 35],
								],
								[
									'key'     => 'field_team_social_url',
									'label'   => __('URL', 'empower'),
									'name'    => 'url',
									'type'    => 'url',
									'wrapper' => ['width' => 65],
								],
							],
						],
					],
				],
			],

			empower_base_block_fields('team')
		),

		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/team']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Icon block ────────────────────────────────────────────────────────────────
	acf_add_local_field_group([
		'key'    => 'group_empower_icon',
		'title'  => __('Icon', 'empower'),
		'fields' => array_merge(
			[
				[
					'key'           => 'field_icon_blk_name',
					'label'         => __('Icon', 'empower'),
					'name'          => 'icon_name',
					'type'          => 'select',
					'choices'       => empower_icon_choices(),
					'default_value' => 'star',
					'allow_null'    => 0,
					'wrapper'       => ['width' => 100],
				],
				[
					'key'           => 'field_icon_blk_size',
					'label'         => __('Size', 'empower'),
					'name'          => 'icon_size',
					'type'          => 'button_group',
					'choices'       => [
						'small'  => __('Small', 'empower'),
						'medium' => __('Medium', 'empower'),
						'large'  => __('Large', 'empower'),
					],
					'default_value' => 'medium',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 34],
				],
				[
					'key'           => 'field_icon_blk_shape',
					'label'         => __('Shape', 'empower'),
					'name'          => 'icon_shape',
					'type'          => 'button_group',
					'choices'       => [
						'circle'  => __('Circle', 'empower'),
						'rounded' => __('Rounded', 'empower'),
						'square'  => __('Square', 'empower'),
					],
					'default_value' => 'rounded',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 33],
				],
				[
					'key'           => 'field_icon_blk_color',
					'label'         => __('Colour', 'empower'),
					'name'          => 'icon_color',
					'type'          => 'button_group',
					'choices'       => empower_color_choices(),
					'default_value' => 'primary',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 33],
				],
				[
					'key'           => 'field_icon_blk_align',
					'label'         => __('Alignment', 'empower'),
					'name'          => 'icon_align',
					'type'          => 'button_group',
					'choices'       => [
						'left'   => __('Left', 'empower'),
						'center' => __('Centre', 'empower'),
						'right'  => __('Right', 'empower'),
					],
					'default_value' => 'left',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 100],
				],
			],
			empower_base_block_fields('icon')
		),
		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/icon']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Divider block ─────────────────────────────────────────────────────────────
	acf_add_local_field_group([
		'key'    => 'group_empower_divider',
		'title'  => __('Divider', 'empower'),
		'fields' => array_merge(
			[
				[
					'key'           => 'field_divider_thickness',
					'label'         => __('Thickness', 'empower'),
					'name'          => 'thickness',
					'type'          => 'select',
					'choices'       => [
						'hair'   => __('Hairline (1px)', 'empower'),
						'thin'   => __('Thin (2px)', 'empower'),
						'medium' => __('Medium (4px)', 'empower'),
						'thick'  => __('Thick (8px)', 'empower'),
					],
					'default_value' => 'thin',
					'ui'            => 0,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'           => 'field_divider_color',
					'label'         => __('Colour', 'empower'),
					'name'          => 'color',
					'type'          => 'select',
					'choices'       => [
						'muted'   => __('Muted (default)', 'empower'),
						'light'   => __('Light', 'empower'),
						'white'   => __('White', 'empower'),
						'primary' => __('Primary', 'empower'),
						'accent'  => __('Accent', 'empower'),
						'success' => __('Success', 'empower'),
						'info'    => __('Info', 'empower'),
						'warning' => __('Warning', 'empower'),
						'danger'  => __('Danger', 'empower'),
						'dark'    => __('Dark', 'empower'),
					],
					'default_value' => 'muted',
					'ui'            => 0,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'           => 'field_divider_length',
					'label'         => __('Length', 'empower'),
					'name'          => 'length',
					'type'          => 'select',
					'choices'       => [
						'full'   => __('Full width', 'empower'),
						'lg'     => __('Three quarters — 75%', 'empower'),
						'md'     => __('Half — 50%', 'empower'),
						'sm'     => __('One third — 33%', 'empower'),
						'xs'     => __('Narrow — 20%', 'empower'),
						'custom' => __('Custom (px)', 'empower'),
					],
					'default_value' => 'full',
					'ui'            => 0,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'           => 'field_divider_position',
					'label'         => __('Position', 'empower'),
					'name'          => 'position',
					'type'          => 'select',
					'choices'       => [
						'center' => __('Centre', 'empower'),
						'left'   => __('Left', 'empower'),
						'right'  => __('Right', 'empower'),
					],
					'default_value' => 'center',
					'ui'            => 0,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'               => 'field_divider_custom_width',
					'label'             => __('Custom Width (px)', 'empower'),
					'name'              => 'custom_width',
					'type'              => 'number',
					'min'               => 10,
					'max'               => 2000,
					'step'              => 10,
					'placeholder'       => 200,
					'conditional_logic' => [[['field' => 'field_divider_length', 'operator' => '==', 'value' => 'custom']]],
					'wrapper'           => ['width' => 25],
				],
				[
					'key'           => 'field_divider_margin_top',
					'label'         => __('Spacing Above', 'empower'),
					'name'          => 'margin_top',
					'type'          => 'select',
					'choices'       => [
						'none' => __('None', 'empower'),
						'sm'   => __('Small', 'empower'),
						'md'   => __('Medium', 'empower'),
						'lg'   => __('Large', 'empower'),
					],
					'default_value' => 'none',
					'ui'            => 0,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'           => 'field_divider_margin_bottom',
					'label'         => __('Spacing Below', 'empower'),
					'name'          => 'margin_bottom',
					'type'          => 'select',
					'choices'       => [
						'none' => __('None', 'empower'),
						'sm'   => __('Small', 'empower'),
						'md'   => __('Medium', 'empower'),
						'lg'   => __('Large', 'empower'),
					],
					'default_value' => 'none',
					'ui'            => 0,
					'wrapper'       => ['width' => 25],
				],
			],
			empower_base_block_fields('divider')
		),
		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/divider']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Badge block ───────────────────────────────────────────────────────────────
	acf_add_local_field_group([
		'key'    => 'group_empower_badge',
		'title'  => __('Badge', 'empower'),
		'fields' => array_merge(
			[
				[
					'key'         => 'field_badge_blk_text',
					'label'       => __('Text', 'empower'),
					'name'        => 'badge_text',
					'type'        => 'text',
					'placeholder' => __('Our Services', 'empower'),
					'wrapper'     => ['width' => 100],
				],
				[
					'key'           => 'field_badge_blk_icon',
					'label'         => __('Icon (optional)', 'empower'),
					'name'          => 'icon_name',
					'type'          => 'select',
					'choices'       => array_merge(['' => '— None —'], empower_icon_choices()),
					'default_value' => '',
					'allow_null'    => 1,
					'wrapper'       => ['width' => 50],
				],
				[
					'key'               => 'field_badge_blk_icon_pos',
					'label'             => __('Icon Position', 'empower'),
					'name'              => 'icon_position',
					'type'              => 'button_group',
					'choices'           => ['left' => __('Left', 'empower'), 'right' => __('Right', 'empower')],
					'default_value'     => 'left',
					'layout'            => 'horizontal',
					'conditional_logic' => [[['field' => 'field_badge_blk_icon', 'operator' => '!=empty']]],
					'wrapper'           => ['width' => 50],
				],
				[
					'key'           => 'field_badge_blk_shape',
					'label'         => __('Shape', 'empower'),
					'name'          => 'badge_shape',
					'type'          => 'button_group',
					'choices'       => [
						'pill'    => __('Pill', 'empower'),
						'rounded' => __('Rounded', 'empower'),
						'square'  => __('Square', 'empower'),
					],
					'default_value' => 'pill',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 34],
				],
				[
					'key'           => 'field_badge_blk_size',
					'label'         => __('Size', 'empower'),
					'name'          => 'badge_size',
					'type'          => 'button_group',
					'choices'       => [
						'small'  => __('Small', 'empower'),
						'medium' => __('Medium', 'empower'),
						'large'  => __('Large', 'empower'),
					],
					'default_value' => 'medium',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 33],
				],
				[
					'key'           => 'field_badge_blk_color',
					'label'         => __('Colour', 'empower'),
					'name'          => 'badge_color',
					'type'          => 'button_group',
					'choices'       => empower_color_choices(),
					'default_value' => 'primary',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 33],
				],
				[
					'key'           => 'field_badge_blk_align',
					'label'         => __('Alignment', 'empower'),
					'name'          => 'badge_align',
					'type'          => 'button_group',
					'choices'       => [
						'left'   => __('Left', 'empower'),
						'centre' => __('Centre', 'empower'),
						'right'  => __('Right', 'empower'),
					],
					'default_value' => 'left',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 100],
				],
			],
			empower_base_block_fields('badge')
		),
		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/badge']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Icon Cards block ──────────────────────────────────────────────────────────
	acf_add_local_field_group([
		'key'    => 'group_empower_icon_cards',
		'title'  => __('Icon Cards', 'empower'),
		'fields' => array_merge(
			[
				// ── Content tab ───────────────────────────────────────────────────
				[
					'key'   => 'field_icards_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],

				// Cards repeater
				[
					'key'          => 'field_icards_cards',
					'label'        => __('Cards', 'empower'),
					'name'         => 'cards',
					'type'         => 'repeater',
					'layout'       => 'block',
					'button_label' => __('Add Card', 'empower'),
					'wrapper'      => ['width' => 100],
					'sub_fields'   => [
						[
							'key'           => 'field_icards_card_icon',
							'label'         => __('Icon (optional)', 'empower'),
							'name'          => 'icon',
							'type'          => 'select',
							'choices'       => array_merge(['' => '— None —'], empower_icon_choices()),
							'default_value' => '',
							'allow_null'    => 1,
							'wrapper'       => ['width' => 25],
						],
						[
							'key'               => 'field_icards_card_icon_color',
							'label'             => __('Icon Colour', 'empower'),
							'name'              => 'icon_color',
							'type'              => 'select',
							'choices'           => empower_color_choices(),
							'default_value'     => 'primary',
							'conditional_logic' => [[['field' => 'field_icards_card_icon', 'operator' => '!=empty']]],
							'wrapper'           => ['width' => 25],
						],
						[
							'key'           => 'field_icards_card_image',
							'label'         => __('Image (optional)', 'empower'),
							'name'          => 'image',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'medium',
							'wrapper'       => ['width' => 50],
						],
						[
							'key'     => 'field_icards_card_title',
							'label'   => __('Title', 'empower'),
							'name'    => 'title',
							'type'    => 'text',
							'wrapper' => ['width' => 50],
						],
						[
							'key'     => 'field_icards_card_content',
							'label'   => __('Content', 'empower'),
							'name'    => 'content',
							'type'    => 'textarea',
							'rows'    => 3,
							'wrapper' => ['width' => 100],
						],
						[
							'key'           => 'field_icards_card_link',
							'label'         => __('Link (optional)', 'empower'),
							'name'          => 'link',
							'type'          => 'link',
							'return_format' => 'array',
							'wrapper'       => ['width' => 50],
						],
						[
							'key'           => 'field_icards_card_card_color',
							'label'         => __('Card Colour', 'empower'),
							'name'          => 'card_color',
							'type'          => 'select',
							'choices'       => [
								'white'   => __('White', 'empower'),
								'light'   => __('Light', 'empower'),
								'primary' => __('Primary', 'empower'),
								'accent'  => __('Accent', 'empower'),
								'success' => __('Success', 'empower'),
								'info'    => __('Info', 'empower'),
								'warning' => __('Warning', 'empower'),
								'danger'  => __('Danger', 'empower'),
								'dark'    => __('Dark', 'empower'),
							],
							'default_value' => 'white',
							'wrapper'       => ['width' => 50],
						],
					],
				],

				// ── Display tab ───────────────────────────────────────────────────
				[
					'key'   => 'field_icards_tab_display',
					'label' => __('Display', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],

				[
					'key'           => 'field_icards_content_align',
					'label'         => __('Content Alignment', 'empower'),
					'name'          => 'content_align',
					'type'          => 'button_group',
					'choices'       => ['left' => 'Left', 'center' => 'Centre', 'right' => 'Right'],
					'default_value' => 'left',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 34],
				],
				[
					'key'           => 'field_icards_columns',
					'label'         => __('Columns', 'empower'),
					'name'          => 'columns',
					'type'          => 'button_group',
					'choices'       => ['1' => '1', '2' => '2', '3' => '3', '4' => '4'],
					'default_value' => '3',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 33],
				],
				[
					'key'           => 'field_icards_gap',
					'label'         => __('Card Gap', 'empower'),
					'name'          => 'gap',
					'type'          => 'button_group',
					'choices'       => ['small' => 'Small', 'medium' => 'Medium', 'large' => 'Large'],
					'default_value' => 'medium',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 33],
				],
				[
					'key'           => 'field_icards_grid_align',
					'label'         => __('Row Alignment', 'empower'),
					'name'          => 'grid_align',
					'type'          => 'button_group',
					'choices'       => ['left' => 'Left', 'center' => 'Centre', 'right' => 'Right'],
					'default_value' => 'left',
					'layout'        => 'horizontal',
					'instructions'  => __('Aligns cards when the last row is incomplete.', 'empower'),
					'wrapper'       => ['width' => 50],
				],
				[
					'key'           => 'field_icards_card_width',
					'label'         => __('Card Width', 'empower'),
					'name'          => 'card_width',
					'type'          => 'button_group',
					'choices'       => [
						'default' => __('Default', 'empower'),
						'large'   => __('Large (70%)', 'empower'),
						'half'    => __('Half (50%)', 'empower'),
						'full'    => __('Full', 'empower'),
					],
					'default_value' => 'default',
					'layout'        => 'horizontal',
					'instructions'  => __('Overrides card width — useful when you have fewer cards than columns.', 'empower'),
					'wrapper'       => ['width' => 50],
				],
			],
			empower_base_block_fields('icards')
		),
		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/icon-cards']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);

	// ── Video block ───────────────────────────────────────────────────────────────
	acf_add_local_field_group([
		'key'    => 'group_empower_video',
		'title'  => __('Video', 'empower'),
		'fields' => array_merge(
			[
				// ── Content tab ───────────────────────────────────────────────────
				[
					'key'   => 'field_vid_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],

				[
					'key'         => 'field_vid_youtube_url',
					'label'       => __('YouTube URL', 'empower'),
					'name'        => 'youtube_url',
					'type'        => 'url',
					'placeholder' => 'https://www.youtube.com/watch?v=...',
					'instructions' => __('Paste a YouTube video URL. Supports standard, short (youtu.be), and embed URLs.', 'empower'),
					'wrapper'     => ['width' => 70],
				],
				[
					'key'         => 'field_vid_poster',
					'label'       => __('Video Poster', 'empower'),
					'name'        => 'video_poster',
					'type'        => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'instructions'  => __('Poster image displayed before the video plays. Uses a YouTube thumbnail if left empty.', 'empower'),
					'wrapper'     => ['width' => 30],
				],

				// ── Display tab ───────────────────────────────────────────────────
				[
					'key'   => 'field_vid_tab_display',
					'label' => __('Display', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],

				[
					'key'           => 'field_vid_video_position',
					'label'         => __('Video Position', 'empower'),
					'name'          => 'video_position',
					'type'          => 'button_group',
					'choices'       => [
						'bottom' => 'Bottom',
						'left'   => 'Left',
						'right'  => 'Right',
					],
					'default_value' => 'bottom',
					'layout'        => 'horizontal',
					'instructions'  => __('Bottom: heading above, video below. Left/Right: video and content side by side.', 'empower'),
					'wrapper'       => ['width' => 50],
				],
				[
					'key'               => 'field_vid_poster_width',
					'label'             => __('Poster Width', 'empower'),
					'name'              => 'poster_width',
					'type'              => 'button_group',
					'choices'           => [
						'default' => 'Default (70%)',
						'half'    => 'Half (50%)',
						'full'    => 'Full',
					],
					'default_value'     => 'default',
					'layout'            => 'horizontal',
					'instructions'      => __('Applied when Video Position is "Bottom". On side layouts the poster fills its column.', 'empower'),
					'conditional_logic' => [[['field' => 'field_vid_video_position', 'operator' => '==', 'value' => 'bottom']]],
					'wrapper'           => ['width' => 50],
				],
				[
					'key'           => 'field_vid_play_label',
					'label'         => __('Play Button Label', 'empower'),
					'name'          => 'play_label',
					'type'          => 'text',
					'default_value' => 'Watch Video',
					'instructions'  => __('Accessible label shown below the play button (and used for aria-label).', 'empower'),
					'wrapper'       => ['width' => 50],
				],
			],
			empower_base_block_fields('vid')
		),
		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/video']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);
	// ── Testimonial Slider ─────────────────────────────────────────────────────

	acf_add_local_field_group([
		'key'    => 'group_empower_block_testimonial_slider',
		'title'  => __('Testimonial Slider', 'empower'),
		'fields' => array_merge(

			// ── Content tab ───────────────────────────────────────────────────
			[
				[
					'key'   => 'field_tslider_tab_content',
					'label' => __('Content', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],
				[
					'key'           => 'field_tslider_count',
					'label'         => __('Testimonials Count', 'empower'),
					'name'          => 'testimonial_count',
					'type'          => 'number',
					'default_value' => 6,
					'min'           => 1,
					'max'           => 20,
					'step'          => 1,
					'wrapper'       => ['width' => 50],
				],
			],

			// ── Slider settings tab ───────────────────────────────────────────
			[
				[
					'key'   => 'field_tslider_tab_settings',
					'label' => __('Slider Settings', 'empower'),
					'name'  => '',
					'type'  => 'tab',
				],
				[
					'key'           => 'field_tslider_autoplay',
					'label'         => __('Autoplay', 'empower'),
					'name'          => 'ts_autoplay',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'               => 'field_tslider_interval',
					'label'             => __('Autoplay Speed (ms)', 'empower'),
					'name'              => 'ts_autoplay_interval',
					'type'              => 'number',
					'default_value'     => 5000,
					'min'               => 1000,
					'max'               => 15000,
					'step'              => 500,
					'conditional_logic' => [[['field' => 'field_tslider_autoplay', 'operator' => '==', 'value' => '1']]],
					'wrapper'           => ['width' => 25],
				],
				[
					'key'           => 'field_tslider_arrows',
					'label'         => __('Show Arrows', 'empower'),
					'name'          => 'ts_show_arrows',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'           => 'field_tslider_dots',
					'label'         => __('Show Dots', 'empower'),
					'name'          => 'ts_show_dots',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
					'wrapper'       => ['width' => 25],
				],
				[
					'key'           => 'field_tslider_per_page',
					'label'         => __('Slides Per Page (Desktop)', 'empower'),
					'name'          => 'ts_per_page',
					'type'          => 'button_group',
					'choices'       => [
						'1' => '1',
						'2' => '2',
						'3' => '3',
					],
					'default_value' => '3',
					'layout'        => 'horizontal',
					'wrapper'       => ['width' => 50],
				],
			],

			// ── Section settings tab (shared) ──────────────────────────────────
			empower_base_block_fields('tslider')
		),

		'location' => [
			[['param' => 'block', 'operator' => '==', 'value' => 'acf/testimonial-slider']],
		],
		'menu_order' => 0,
		'style'      => 'default',
	]);
}
