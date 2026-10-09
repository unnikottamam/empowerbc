<?php
/**
 * ACF Field Groups — Post Types
 *
 * Registers local field groups for custom post types.
 * No JSON export/import required — all definitions are here in PHP.
 *
 * Sections
 *  • Testimonial      — sub-title, content, image.
 *  • Program          — content, image.
 *  • Event            — date.
 *  • Team Member      — role/title, photo.
 *
 * @package empower
 */

if ( ! function_exists( 'acf_add_local_field_group' ) ) {
	return; // ACF Pro not active.
}

add_action( 'acf/init', 'empower_register_cpt_field_groups' );

function empower_register_cpt_field_groups(): void {

	// ── Testimonial ────────────────────────────────────────────────────────────

	acf_add_local_field_group( [
		'key'    => 'group_empower_testimonial',
		'title'  => __( 'Testimonial Details', 'empower' ),
		'fields' => [
			[
				'key'     => 'field_testimonial_by',
				'label'   => __( 'Testimonial By', 'empower' ),
				'name'    => 'testimonial_by',
				'type'    => 'text',
				'wrapper' => [ 'width' => 50 ],
			],
			[
				'key'     => 'field_testimonial_sub_title',
				'label'   => __( 'Sub Title', 'empower' ),
				'name'    => 'testimonial_sub_title',
				'type'    => 'text',
				'wrapper' => [ 'width' => 50 ],
			],
			[
				'key'     => 'field_testimonial_content',
				'label'   => __( 'Testimonial Content', 'empower' ),
				'name'    => 'testimonial_content',
				'type'    => 'textarea',
				'rows'    => 4,
				'wrapper' => [ 'width' => 100 ],
			],
			[
				'key'           => 'field_testimonial_image',
				'label'         => __( 'Testimonial Image', 'empower' ),
				'name'          => 'testimonial_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
				'library'       => 'all',
				'wrapper'       => [ 'width' => 100 ],
			],
		],
		'location' => [
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'testimonial' ] ],
		],
		'menu_order'      => 0,
		'position'        => 'acf_after_title',
		'style'           => 'default',
		'label_placement' => 'top',
	] );
 
 
	// ── Program ─────────────────────────────────────────────────────────────────
 
	acf_add_local_field_group( [
		'key'    => 'group_empower_program',
		'title'  => __( 'Program Details', 'empower' ),
		'fields' => [
			[
				'key'     => 'field_program_tag',
				'label'   => __( 'Category Tag', 'empower' ),
				'name'    => 'program_tag',
				'type'    => 'text',
				'instructions' => __( 'e.g. "Food & Wellness".', 'empower' ),
				'wrapper' => [ 'width' => 100 ],
			],
			[
				'key'     => 'field_program_content',
				'label'   => __( 'Program Content', 'empower' ),
				'name'    => 'program_content',
				'type'    => 'textarea',
				'rows'    => 4,
				'wrapper' => [ 'width' => 100 ],
			],
			[
				'key'           => 'field_program_image',
				'label'         => __( 'Program Image', 'empower' ),
				'name'          => 'program_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
				'library'       => 'all',
				'wrapper'       => [ 'width' => 100 ],
			],
			[
				'key'           => 'field_program_is_weekly',
				'label'         => __( 'Weekly / recurring program', 'empower' ),
				'name'          => 'program_is_weekly',
				'type'          => 'true_false',
				'instructions'  => __( 'Enable if this program runs on a recurring weekly basis. Registrations are then grouped by week in the admin.', 'empower' ),
				'ui'            => 1,
				'default_value' => 0,
				'wrapper'       => [ 'width' => 100 ],
			],
			[
				'key'               => 'field_program_weekly_day',
				'label'             => __( 'Weekly session day', 'empower' ),
				'name'              => 'program_weekly_day',
				'type'              => 'select',
				'instructions'      => __( 'Day of the week this program runs. Registrations are grouped by week and assigned this day as the session date (visitors do not pick a date).', 'empower' ),
				'choices'           => [
					'1' => __( 'Monday', 'empower' ),
					'2' => __( 'Tuesday', 'empower' ),
					'3' => __( 'Wednesday', 'empower' ),
					'4' => __( 'Thursday', 'empower' ),
					'5' => __( 'Friday', 'empower' ),
					'6' => __( 'Saturday', 'empower' ),
					'7' => __( 'Sunday', 'empower' ),
				],
				'default_value'     => '4',
				'allow_null'        => 0,
				'ui'                => 1,
				'wrapper'           => [ 'width' => 100 ],
				'conditional_logic' => [ [ [
					'field'    => 'field_program_is_weekly',
					'operator' => '==',
					'value'    => '1',
				] ] ],
			],
			[
				'key'               => 'field_program_weekly_start_time',
				'label'             => __( 'Session start time', 'empower' ),
				'name'              => 'program_weekly_start_time',
				'type'              => 'time_picker',
				'display_format'    => 'g:i a',
				'return_format'     => 'g:i a',
				'default_value'     => '17:00:00',
				'wrapper'           => [ 'width' => 50 ],
				'conditional_logic' => [ [ [
					'field'    => 'field_program_is_weekly',
					'operator' => '==',
					'value'    => '1',
				] ] ],
			],
			[
				'key'               => 'field_program_weekly_end_time',
				'label'             => __( 'Session end time', 'empower' ),
				'name'              => 'program_weekly_end_time',
				'type'              => 'time_picker',
				'display_format'    => 'g:i a',
				'return_format'     => 'g:i a',
				'default_value'     => '20:00:00',
				'wrapper'           => [ 'width' => 50 ],
				'conditional_logic' => [ [ [
					'field'    => 'field_program_is_weekly',
					'operator' => '==',
					'value'    => '1',
				] ] ],
			],
			[
				'key'           => 'field_program_registration_enabled',
				'label'         => __( 'Registration open', 'empower' ),
				'name'          => 'program_registration_enabled',
				'type'          => 'true_false',
				'instructions'  => __( 'On = accepting registrations (default). Turn OFF to close registration for this program (e.g. a weekly program that is not running this period). The single page then shows a "registration closed" notice.', 'empower' ),
				'ui'            => 1,
				'ui_on_text'    => __( 'Open', 'empower' ),
				'ui_off_text'   => __( 'Closed', 'empower' ),
				'default_value' => 1,
				'wrapper'       => [ 'width' => 100 ],
			],
		],
		'location' => [
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'programs' ] ],
		],
		'menu_order'      => 0,
		'position'        => 'acf_after_title',
		'style'           => 'default',
		'label_placement' => 'top',
	] );

	// ── Events ──────────────────────────────────────────────────────────────────
 
	acf_add_local_field_group( [
		'key'    => 'group_empower_event',
		'title'  => __( 'Event Details', 'empower' ),
		'fields' => [
			[
				'key'          => 'field_event_date',
				'label'        => __( 'Event Date', 'empower' ),
				'name'         => 'event_date',
				'type'         => 'date_picker',
				'display_format' => 'F j, Y',
				'return_format'  => 'Y-m-d',
				'required'     => 1,
				'wrapper'      => [ 'width' => 100 ],
			],
		],
		'location' => [
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'events' ] ],
		],
		'menu_order'      => 0,
		'position'        => 'acf_after_title',
		'style'           => 'default',
		'label_placement' => 'top',
	] );

	// ── Team / Board Member ───────────────────────────────────────────────────────

	acf_add_local_field_group( [
		'key'    => 'group_empower_team_member',
		'title'  => __( 'Team Member Details', 'empower' ),
		'fields' => [
			[
				'key'     => 'field_team_member_role',
				'label'   => __( 'Role / Title', 'empower' ),
				'name'    => 'team_member_role',
				'type'    => 'text',
				'wrapper' => [ 'width' => 100 ],
			],
			[
				'key'           => 'field_team_member_image',
				'label'         => __( 'Photo', 'empower' ),
				'name'          => 'team_member_image',
				'type'          => 'image',
				'return_format' => 'array',
				'preview_size'  => 'thumbnail',
				'library'       => 'all',
				'wrapper'       => [ 'width' => 100 ],
			],
		],
		'location' => [
			[ [ 'param' => 'post_type', 'operator' => '==', 'value' => 'team_member' ] ],
		],
		'menu_order'      => 0,
		'position'        => 'acf_after_title',
		'style'           => 'default',
		'label_placement' => 'top',
	] );

}
