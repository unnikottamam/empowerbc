<?php
/**
 * Leads Module
 *
 * Persists every form submission as a private, admin-only `empower_lead` post
 * BEFORE/alongside the email dispatch, so no lead is ever lost — even if mail
 * fails or a handler ignores some posted fields. Modelled on the Coast
 * Machinery `cmg_lead` pattern.
 *
 *  • Storage   — private CPT `empower_lead`, PII visible to admins only.
 *  • Capture   — empower_record_lead() stores name/email/message + the FULL
 *                sanitized field set, delivery status, page, and IP.
 *  • Admin UI  — list columns (Name/Email/Type/Delivered/Date) + detail meta box.
 *
 * @package empower
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const EMPOWER_LEAD_POST_TYPE = 'empower_lead';

// Internal/structural POST keys never stored as "fields".
function empower_lead_ignored_keys(): array {
	return [ 'action', 'nonce', '_hp', 'recaptcha_token', 'form_type', '_wp_http_referer' ];
}


// ── Register the CPT ────────────────────────────────────────────────────────────

add_action( 'init', 'empower_register_lead_cpt' );

function empower_register_lead_cpt(): void {
	register_post_type(
		EMPOWER_LEAD_POST_TYPE,
		[
			'labels' => [
				'name'          => __( 'Leads', 'empower' ),
				'singular_name' => __( 'Lead', 'empower' ),
				'menu_name'     => __( 'Leads', 'empower' ),
				'all_items'     => __( 'All Leads', 'empower' ),
				'search_items'  => __( 'Search Leads', 'empower' ),
				'not_found'     => __( 'No leads found.', 'empower' ),
				'edit_item'     => __( 'View Lead', 'empower' ),
			],
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'hierarchical'        => false,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => [ 'title' ],
			'capabilities'        => [
				// Only PLURAL/primitive caps are remapped to manage_options so the
				// whole CPT is admin-only. The singular meta caps (edit_post/
				// read_post/delete_post) are deliberately LEFT AT DEFAULT — mapping
				// them to an existing primitive cap would register that cap as a post
				// meta-capability globally and break it site-wide (e.g. manage_options
				// → do_not_allow, locking admins out of Settings).
				'create_posts'        => 'do_not_allow', // never created by hand
				'edit_posts'          => 'manage_options',
				'edit_others_posts'   => 'manage_options',
				'delete_posts'        => 'manage_options',
				'delete_others_posts' => 'manage_options',
				'publish_posts'       => 'manage_options',
				'read_private_posts'  => 'manage_options',
			],
			'map_meta_cap' => true,
		]
	);
}


// ── Record a lead ────────────────────────────────────────────────────────────────

/**
 * Create a lead record from a submission.
 *
 * @param array $args {
 *   @type string $type      Human label, e.g. "Contact", "Mentor Application".
 *   @type string $name      Submitter name (derived from fields if empty).
 *   @type string $email     Submitter email.
 *   @type string $message   Main message/body (stored as post_content).
 *   @type bool   $delivered Whether the notification email was sent.
 *   @type array  $fields    Raw $_POST (sanitized & stored for the detail view).
 * }
 * @return int Lead post ID (0 on failure).
 */
function empower_record_lead( array $args ): int {
	$type      = sanitize_text_field( $args['type'] ?? __( 'Submission', 'empower' ) );
	$email     = sanitize_email( $args['email'] ?? '' );
	$message   = sanitize_textarea_field( $args['message'] ?? '' );
	$delivered = ! empty( $args['delivered'] );
	$raw       = is_array( $args['fields'] ?? null ) ? $args['fields'] : [];

	// Sanitize the full field set, skipping structural keys.
	$fields = [];
	foreach ( $raw as $key => $value ) {
		if ( in_array( $key, empower_lead_ignored_keys(), true ) ) {
			continue;
		}
		$label = ucwords( str_replace( [ '_', '-' ], ' ', sanitize_key( $key ) ) );
		if ( is_array( $value ) ) {
			$value = implode( ', ', array_map( 'sanitize_text_field', wp_unslash( $value ) ) );
		} else {
			$value = sanitize_text_field( wp_unslash( $value ) );
		}
		if ( '' !== $value ) {
			$fields[ $label ] = $value;
		}
	}

	$name = sanitize_text_field( $args['name'] ?? '' );
	if ( '' === $name ) {
		$name = trim( ( $fields['First Name'] ?? '' ) . ' ' . ( $fields['Last Name'] ?? '' ) );
		if ( '' === $name ) {
			$name = $fields['Full Name'] ?? $fields['Name'] ?? $email;
		}
	}

	$title = $type . ' — ' . ( $name ?: $email ?: __( 'Unknown', 'empower' ) );

	$lead_id = wp_insert_post( [
		'post_type'    => EMPOWER_LEAD_POST_TYPE,
		'post_status'  => 'private',
		'post_title'   => $title,
		'post_content' => $message,
	], true );

	if ( is_wp_error( $lead_id ) || ! $lead_id ) {
		return 0;
	}

	$ip   = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
	$page = wp_get_referer() ?: '';

	update_post_meta( $lead_id, '_empower_lead_type', $type );
	update_post_meta( $lead_id, '_empower_lead_email', $email );
	update_post_meta( $lead_id, '_empower_lead_name', $name );
	update_post_meta( $lead_id, '_empower_lead_delivered', $delivered ? '1' : '0' );
	update_post_meta( $lead_id, '_empower_lead_page', esc_url_raw( $page ) );
	update_post_meta( $lead_id, '_empower_lead_ip', $ip );
	update_post_meta( $lead_id, '_empower_lead_fields', $fields );

	return (int) $lead_id;
}


// ── Admin list columns ────────────────────────────────────────────────────────────

add_filter( 'manage_' . EMPOWER_LEAD_POST_TYPE . '_posts_columns', 'empower_lead_columns' );

function empower_lead_columns( array $columns ): array {
	return [
		'cb'         => $columns['cb'] ?? '<input type="checkbox" />',
		'title'      => __( 'Lead', 'empower' ),
		'lead_email' => __( 'Email', 'empower' ),
		'lead_type'  => __( 'Type', 'empower' ),
		'lead_page'  => __( 'Page', 'empower' ),
		'lead_sent'  => __( 'Delivered', 'empower' ),
		'date'       => __( 'Received', 'empower' ),
	];
}

add_action( 'manage_' . EMPOWER_LEAD_POST_TYPE . '_posts_custom_column', 'empower_lead_column_content', 10, 2 );

function empower_lead_column_content( string $column, int $post_id ): void {
	switch ( $column ) {
		case 'lead_email':
			$email = get_post_meta( $post_id, '_empower_lead_email', true );
			echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—';
			break;
		case 'lead_type':
			echo esc_html( get_post_meta( $post_id, '_empower_lead_type', true ) ?: '—' );
			break;
		case 'lead_page':
			$page = get_post_meta( $post_id, '_empower_lead_page', true );
			echo $page ? '<a href="' . esc_url( $page ) . '" target="_blank" rel="noopener">' . esc_html( wp_parse_url( $page, PHP_URL_PATH ) ?: $page ) . '</a>' : '—';
			break;
		case 'lead_sent':
			$sent = '1' === get_post_meta( $post_id, '_empower_lead_delivered', true );
			printf(
				'<span style="color:%s;font-weight:600;">%s</span>',
				$sent ? '#0a7c71' : '#c0392b',
				$sent ? esc_html__( 'Sent', 'empower' ) : esc_html__( 'Email failed', 'empower' )
			);
			break;
	}
}


// ── Detail meta box ────────────────────────────────────────────────────────────────

add_action( 'add_meta_boxes', 'empower_lead_meta_box' );

function empower_lead_meta_box(): void {
	add_meta_box(
		'empower_lead_details',
		__( 'Lead Details', 'empower' ),
		'empower_lead_render_details',
		EMPOWER_LEAD_POST_TYPE,
		'normal',
		'high'
	);
}

function empower_lead_render_details( WP_Post $post ): void {
	$fields    = get_post_meta( $post->ID, '_empower_lead_fields', true );
	$email     = get_post_meta( $post->ID, '_empower_lead_email', true );
	$type      = get_post_meta( $post->ID, '_empower_lead_type', true );
	$page      = get_post_meta( $post->ID, '_empower_lead_page', true );
	$ip        = get_post_meta( $post->ID, '_empower_lead_ip', true );
	$delivered = '1' === get_post_meta( $post->ID, '_empower_lead_delivered', true );

	echo '<table class="widefat striped" style="margin-top:8px;">';
	printf( '<tr><th style="width:180px;">%s</th><td>%s</td></tr>', esc_html__( 'Type', 'empower' ), esc_html( $type ) );
	printf( '<tr><th>%s</th><td><a href="mailto:%2$s">%2$s</a></td></tr>', esc_html__( 'Email', 'empower' ), esc_html( $email ) );

	if ( is_array( $fields ) ) {
		foreach ( $fields as $label => $value ) {
			printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ) ) );
		}
	}

	if ( $post->post_content ) {
		printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'Message', 'empower' ), nl2br( esc_html( $post->post_content ) ) );
	}
	if ( $page ) {
		printf( '<tr><th>%s</th><td><a href="%1$s" target="_blank" rel="noopener">%1$s</a></td></tr>', esc_url( $page ) );
	}
	printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html__( 'IP Address', 'empower' ), esc_html( $ip ) );
	printf(
		'<tr><th>%s</th><td style="color:%s;font-weight:600;">%s</td></tr>',
		esc_html__( 'Email Delivery', 'empower' ),
		$delivered ? '#0a7c71' : '#c0392b',
		$delivered ? esc_html__( 'Sent', 'empower' ) : esc_html__( 'Failed — follow up manually', 'empower' )
	);
	echo '</table>';
}
