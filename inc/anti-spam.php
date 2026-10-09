<?php
/**
 * Anti-Spam Module — Hard-disable comments & trackbacks sitewide.
 *
 * Spam hardening for empowerbc.ca. This module makes it impossible for any
 * comment or ping/trackback to be added, displayed, or managed anywhere on the
 * site. User registration and the comment/ping defaults are closed separately
 * via wp-cli options (users_can_register, default_comment_status,
 * default_ping_status) and existing content is closed in bulk, so no option
 * values are hardcoded here.
 *
 * Behaviour:
 *   • init                       — strips `comments` + `trackbacks` support from
 *                                  every registered post type.
 *   • comments_open / pings_open — always forced to false.
 *   • comments_array             — always returns an empty array so any legacy
 *                                  comments never render.
 *   • admin_menu                 — removes the Comments menu page.
 *   • admin bar                  — removes the Comments node.
 *   • admin_init                 — redirects direct hits on edit-comments.php to
 *                                  the dashboard.
 *   • wp_dashboard_setup         — removes the recent-comments dashboard widget.
 *
 * @package empower
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Remove `comments` and `trackbacks` support from all registered post types.
 *
 * @return void
 */
function empower_disable_comment_support(): void
{
	foreach ( get_post_types() as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
		}
		if ( post_type_supports( $post_type, 'trackbacks' ) ) {
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}
add_action( 'init', 'empower_disable_comment_support' );

/**
 * Force comments and pings closed for every post, regardless of stored status.
 *
 * @param bool $open    Whether comments/pings are currently open.
 * @param int  $post_id The post ID being checked.
 * @return bool Always false.
 */
function empower_force_comments_closed( $open, $post_id ): bool
{
	return false;
}
add_filter( 'comments_open', 'empower_force_comments_closed', 20, 2 );
add_filter( 'pings_open', 'empower_force_comments_closed', 20, 2 );

/**
 * Return an empty comment set so existing comments never display on the front end.
 *
 * @param array $comments The queried comments.
 * @param int   $post_id  The post ID.
 * @return array Always an empty array.
 */
function empower_hide_existing_comments( $comments, $post_id ): array
{
	return array();
}
add_filter( 'comments_array', 'empower_hide_existing_comments', 20, 2 );

/**
 * Remove the Comments item from the admin menu.
 *
 * @return void
 */
function empower_remove_comments_admin_menu(): void
{
	remove_menu_page( 'edit-comments.php' );
}
add_action( 'admin_menu', 'empower_remove_comments_admin_menu' );

/**
 * Remove the Comments node from the admin bar (front end and admin).
 *
 * @param WP_Admin_Bar $wp_admin_bar The admin bar instance.
 * @return void
 */
function empower_remove_comments_admin_bar( $wp_admin_bar ): void
{
	$wp_admin_bar->remove_node( 'comments' );
}
add_action( 'admin_bar_menu', 'empower_remove_comments_admin_bar', 999 );

/**
 * Redirect any direct access to the Comments admin screen back to the dashboard.
 *
 * @return void
 */
function empower_block_comments_admin_screen(): void
{
	global $pagenow;

	if ( 'edit-comments.php' === $pagenow ) {
		wp_safe_redirect( admin_url() );
		exit;
	}
}
add_action( 'admin_init', 'empower_block_comments_admin_screen' );

/**
 * Remove the recent-comments dashboard widget.
 *
 * @return void
 */
function empower_remove_comments_dashboard_widget(): void
{
	remove_meta_box( 'dashboard_recent_comments', 'dashboard', 'normal' );
}
add_action( 'wp_dashboard_setup', 'empower_remove_comments_dashboard_widget' );
