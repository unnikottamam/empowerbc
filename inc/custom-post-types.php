<?php

/**
 * Custom Post Types & Taxonomies
 * Registers all CPTs and their dedicated taxonomies.
 *
 * @package empower
 */


// ── Label helpers ──────────────────────────────────────────────────────────────

/**
 * Generate a standard labels array for a custom post type.
 *
 * @param string $singular Singular display name (e.g. 'Document').
 * @param string $plural   Plural display name  (e.g. 'Documents').
 */
function empower_cpt_labels(string $singular, string $plural): array
{
	return [
		'name'               => $plural,
		'singular_name'      => $singular,
		'menu_name'          => $plural,
		'name_admin_bar'     => $singular,
		'add_new'            => __('Add New', 'empower'),
		/* translators: %s: post type singular name */
		'add_new_item'       => sprintf(__('Add New %s', 'empower'), $singular),
		'new_item'           => sprintf(__('New %s', 'empower'), $singular),
		'edit_item'          => sprintf(__('Edit %s', 'empower'), $singular),
		'view_item'          => sprintf(__('View %s', 'empower'), $singular),
		'all_items'          => sprintf(__('All %s', 'empower'), $plural),
		'search_items'       => sprintf(__('Search %s', 'empower'), $plural),
		'not_found'          => sprintf(__('No %s found.', 'empower'), strtolower($plural)),
		'not_found_in_trash' => sprintf(__('No %s found in Trash.', 'empower'), strtolower($plural)),
		'featured_image'     => sprintf(__('%s Cover', 'empower'), $singular),
		'archives'           => sprintf(__('%s Archive', 'empower'), $singular),
	];
}

/**
 * Generate a standard labels array for a taxonomy.
 *
 * @param string $singular     Singular display name (e.g. 'Document Category').
 * @param string $plural       Plural display name   (e.g. 'Document Categories').
 * @param bool   $hierarchical Whether the taxonomy is hierarchical (adds Parent item labels).
 */
function empower_taxonomy_labels(string $singular, string $plural, bool $hierarchical = false): array
{
	$labels = [
		'name'          => $plural,
		'singular_name' => $singular,
		'search_items'  => sprintf(__('Search %s', 'empower'), $plural),
		'all_items'     => sprintf(__('All %s', 'empower'), $plural),
		'edit_item'     => sprintf(__('Edit %s', 'empower'), $singular),
		'update_item'   => sprintf(__('Update %s', 'empower'), $singular),
		'add_new_item'  => sprintf(__('Add New %s', 'empower'), $singular),
		'new_item_name' => sprintf(__('New %s Name', 'empower'), $singular),
		'menu_name'     => $plural,
	];

	if ($hierarchical) {
		$labels['parent_item']       = sprintf(__('Parent %s', 'empower'), $singular);
		$labels['parent_item_colon'] = sprintf(__('Parent %s:', 'empower'), $singular);
	} else {
		$labels['popular_items']              = sprintf(__('Popular %s', 'empower'), $plural);
		$labels['separate_items_with_commas'] = sprintf(__('Separate %s with commas', 'empower'), strtolower($plural));
		$labels['add_or_remove_items']        = sprintf(__('Add or remove %s', 'empower'), strtolower($plural));
		$labels['choose_from_most_used']      = sprintf(__('Choose from most used %s', 'empower'), strtolower($plural));
	}

	return $labels;
}


// ── Testimonial ────────────────────────────────────────────────────────────────

function empower_register_testimonial(): void
{
	register_post_type(
		'testimonial',
		[
			'labels'             => empower_cpt_labels(
				__('Testimonial', 'empower'),
				__('Testimonials', 'empower')
			),
			'description'        => __('Manage and display testimonials.', 'empower'),
			'public'             => true,
			'publicly_queryable' => false, // No single page access
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => true,
			'has_archive'        => false, // No archive page
			'hierarchical'       => false,
			'menu_position'      => 7,
			'menu_icon'          => 'dashicons-format-quote',
			'supports'           => ['title'], // Only title, per user request
		]
	);
}
add_action('init', 'empower_register_testimonial');


// ── Program ───────────────────────────────────────────────────────────────────

function empower_register_program(): void
{
	register_post_type(
		'programs',
		[
			'labels'             => empower_cpt_labels(
				__('Program', 'empower'),
				__('Programs', 'empower')
			),
			'description'        => __('Manage and publish programs.', 'empower'),
			'public'             => true,
			'publicly_queryable' => true, // Single program pages enabled
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => true,
			'query_var'          => true,
			// Slug is singular `program` — a Page already lives at /programs/.
			'rewrite'            => ['slug' => 'program', 'with_front' => false],
			'has_archive'        => false, // No archive page
			'hierarchical'       => false,
			'menu_position'      => 8,
			'menu_icon'          => 'dashicons-grid-view',
			'supports'           => ['title', 'editor', 'thumbnail'],
		]
	);
}
add_action('init', 'empower_register_program');


// ── Team / Board Member ─────────────────────────────────────────────────────────

function empower_register_team_member(): void
{
	register_post_type(
		'team_member',
		[
			'labels'             => empower_cpt_labels(
				__('Team Member', 'empower'),
				__('Team / Board', 'empower')
			),
			'description'        => __('Manage advisory board and team members.', 'empower'),
			'public'             => true,
			'publicly_queryable' => false, // No single page access
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => true,
			'has_archive'        => false, // No archive page
			'hierarchical'       => false,
			'menu_position'      => 10,
			'menu_icon'          => 'dashicons-groups',
			'supports'           => ['title', 'page-attributes'], // title + menu_order for manual ordering
		]
	);
}
add_action('init', 'empower_register_team_member');


// ── FAQ ─────────────────────────────────────────────────────────────────────────

function empower_register_faq(): void
{
	register_post_type(
		'faq',
		[
			'labels'             => empower_cpt_labels(
				__('FAQ', 'empower'),
				__('FAQs', 'empower')
			),
			'description'        => __('Frequently asked questions (question = title, answer = content).', 'empower'),
			'public'             => true,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => true,
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 11,
			'menu_icon'          => 'dashicons-editor-help',
			'supports'           => ['title', 'editor', 'page-attributes'],
		]
	);
}
add_action('init', 'empower_register_faq');


// ── Events ────────────────────────────────────────────────────────────────────

function empower_register_event(): void
{
	register_post_type(
		'events',
		[
			'labels'             => empower_cpt_labels(
				__('Event', 'empower'),
				__('Events', 'empower')
			),
			'description'        => __('Manage and publish events.', 'empower'),
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'show_in_rest'       => true,
			'query_var'          => true,
			'rewrite'            => ['slug' => 'events', 'with_front' => false],
			'capability_type'    => 'post',
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 9,
			'menu_icon'          => 'dashicons-calendar-alt',
			'supports'           => ['title', 'editor', 'thumbnail'],
		]
	);
}
add_action('init', 'empower_register_event');

function empower_register_event_category(): void
{
	register_taxonomy(
		'event_category',
		'events',
		[
			'labels'            => empower_taxonomy_labels(
				__('Event Category', 'empower'),
				__('Event Categories', 'empower'),
				true
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => ['slug' => 'event-category'],
		]
	);
}
add_action('init', 'empower_register_event_category');
