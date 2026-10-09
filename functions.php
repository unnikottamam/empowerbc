<?php

/**
 * Empower functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package empower
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function empower_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on SNRC, use a find and replace
	 * to change 'empower' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('empower', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	// Nav menu locations.
	register_nav_menus(
		[
			'primary'   => esc_html__('Primary (Header)', 'empower'),
			'footer-1'  => esc_html__('Footer — 1', 'empower'),
			'footer-2'  => esc_html__('Footer — 2', 'empower'),
		]
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'empower_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	// Load compiled theme CSS inside the block editor so block previews
	// render exactly as they appear on the front-end.
	add_theme_support('editor-styles');
	add_editor_style('public/css/app.css');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'empower_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function empower_content_width()
{
	$GLOBALS['content_width'] = apply_filters('empower_content_width', 640);
}
add_action('after_setup_theme', 'empower_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function empower_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'empower'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'empower'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'empower_widgets_init');

/**
 * Cache-busting version string for a built theme asset.
 *
 * Uses the file's modification time so browsers fetch a fresh copy after every
 * `npm run build`, falling back to the theme version if the file is missing.
 *
 * @param string $relative_path Path relative to the theme root, e.g. 'public/js/app.js'.
 */
function empower_asset_version( string $relative_path ): string
{
	$file = get_template_directory() . '/' . ltrim( $relative_path, '/' );
	return file_exists( $file ) ? (string) filemtime( $file ) : _S_VERSION;
}

/**
 * Enqueue scripts and styles.
 */
function empower_scripts()
{
	// Inter font from Google Fonts — loaded before app CSS.
	wp_enqueue_style(
		'empower-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap',
		array(),
		null
	);

	// Compiled CSS (Tailwind + custom SCSS) — built by webpack into public/css/app.css.
	wp_enqueue_style('empower-app', get_template_directory_uri() . '/public/css/app.css', array('empower-fonts'), empower_asset_version('public/css/app.css'));

	// Compiled & minified JS — built by webpack into public/js/app.js.
	wp_enqueue_script('empower-app', get_template_directory_uri() . '/public/js/app.js', [], empower_asset_version('public/js/app.js'), true);
	wp_localize_script('empower-app', 'empowerData', [
		'ajaxUrl'             => admin_url('admin-ajax.php'),
		'recaptchaSiteKey'    => get_field('recaptcha_site_key', 'option') ?: '',
		'requestAccessNonce'  => wp_create_nonce('empower_request_access_nonce'),
	]);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'empower_scripts');

/**
 * Add preconnect hints for Google Fonts to improve load performance.
 */
function empower_preconnect_fonts()
{
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action('wp_head', 'empower_preconnect_fonts', 1);

/**
 * Restrict the block editor to pages only.
 * All other post types (posts, CPTs, etc.) fall back to the classic editor.
 */
add_filter('use_block_editor_for_post_type', 'empower_block_editor_pages_only', 10, 2);

function empower_block_editor_pages_only(bool $use_block_editor, string $post_type): bool
{
	return 'page' === $post_type;
}

/**
 * Load the compiled app JS inside the block editor so Splide (and other
 * JS modules) can initialise during ACF block preview renders.
 */
function empower_block_editor_scripts()
{
	wp_enqueue_script('empower-app', get_template_directory_uri() . '/public/js/app.js', [], empower_asset_version('public/js/app.js'), true);
}
add_action('enqueue_block_editor_assets', 'empower_block_editor_scripts');

/**
 * Enqueue customizer preview script.
 */
function empower_customizer_scripts()
{
	wp_enqueue_script('empower-customizer', get_template_directory_uri() . '/js/customizer.js', array('customize-preview'), _S_VERSION, true);
}
add_action('customize_preview_init', 'empower_customizer_scripts');

// ── Disable search ────────────────────────────────────────────────────────────
// Redirect any ?s= query to the home page (301 permanent).

add_action('template_redirect', 'empower_disable_search');

function empower_disable_search(): void
{
	if (is_search()) {
		wp_redirect(home_url('/'), 301);
		exit;
	}
}

// Remove the search form from the REST API and feed links so crawlers don't index it.
add_filter('get_search_form', '__return_empty_string');


// ── Disable comments site-wide ────────────────────────────────────────────────

// Close comments on all existing posts.
add_filter('comments_open',       '__return_false', 20, 2);
add_filter('pings_open',          '__return_false', 20, 2);

// Hide the comment count from the front-end.
add_filter('comments_array',      '__return_empty_array', 10, 2);

// Remove comment-related menu items from the admin bar.
add_action('admin_bar_menu', 'empower_remove_comment_admin_bar_items', 999);

function empower_remove_comment_admin_bar_items(WP_Admin_Bar $bar): void
{
	$bar->remove_node('comments');
}

// Remove Comments from the admin menu and dashboard widget.
add_action('admin_menu', 'empower_disable_comments_admin_menu');

function empower_disable_comments_admin_menu(): void
{
	remove_menu_page('edit-comments.php');
}

add_action('admin_init', 'empower_disable_comments_admin_init');

function empower_disable_comments_admin_init(): void
{
	// Redirect anyone trying to access the comments page directly.
	global $pagenow;
	if ('edit-comments.php' === $pagenow) {
		wp_safe_redirect(admin_url());
		exit;
	}

	// Remove comment support from all post types.
	foreach (get_post_types() as $post_type) {
		if (post_type_supports($post_type, 'comments')) {
			remove_post_type_support($post_type, 'comments');
			remove_post_type_support($post_type, 'trackbacks');
		}
	}
}

// Remove the "Discussion" dashboard widget.
add_action('wp_dashboard_setup', 'empower_remove_dashboard_comments_widget');

function empower_remove_dashboard_comments_widget(): void
{
	remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
}


/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * ACF options page and field group definitions.
 */
require get_template_directory() . '/inc/acf-options.php';

/**
 * ACF field groups for custom post types.
 */
require get_template_directory() . '/inc/acf-fields.php';

/**
 * Lucide icon helper — empower_icon().
 */
require get_template_directory() . '/inc/icons.php';

/**
 * ACF blocks — registration, field groups, allowed block types.
 */
require get_template_directory() . '/inc/blocks.php';

/**
 * All custom post types and taxonomies.
 */
require get_template_directory() . '/inc/custom-post-types.php';

/**
 * Custom nav menu walkers (desktop, mobile drawer, footer).
 */
require get_template_directory() . '/inc/walker-nav-menu.php';

/**
 * Leads module — persists every form submission as a private CPT.
 */
require get_template_directory() . '/inc/leads.php';

/**
 * Branded HTML email shell + sender (shared by all submitter confirmations).
 * Required BEFORE ajax.php and program-registration.php so its helpers exist.
 */
require get_template_directory() . '/inc/emails.php';

/**
 * AJAX handlers (post grid load more, etc.)
 */
require get_template_directory() . '/inc/ajax.php';

/**
 * Program registration — single-page form handler + grouped admin view.
 */
require get_template_directory() . '/inc/program-registration.php';

/**
 * Anti-spam — hard-disables comments & trackbacks sitewide.
 */
require get_template_directory() . '/inc/anti-spam.php';

/**
 * Shortcodes: [empower_icon], [empower_divider], [empower_badge]
 * Also registers the TinyMCE GUI plugin and admin reference page.
 */
require get_template_directory() . '/inc/shortcodes.php';

/**
 * Image Optimization — max 1600x800 center-crop for uploads.
 */
require get_template_directory() . '/inc/image-optimization.php';
