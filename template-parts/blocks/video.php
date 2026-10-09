<?php
/**
 * Block template: Video
 *
 * Displays a video poster image with a play button overlay. Clicking the poster
 * opens a modal and auto-plays the YouTube video. Supports three layout modes:
 *   • bottom — section heading above, centred poster below
 *   • left   — poster on the left, heading content on the right
 *   • right  — heading content on the left, poster on the right
 *
 * Audio files embedded via "Add Media" in the WYSIWYG are extracted and replaced
 * with a small trigger button; clicking it loads the track into a floating player
 * fixed at the bottom of the page.
 *
 * @package empower
 */

// Heading fields (standardized)
// Get the raw, unformatted value so [audio] shortcodes are still text (ACF
// formats the value by default which would render them as full players).
$heading       = get_field( 'heading', false, false ) ?: get_field( 'title_content', false, false ) ?: '';
$heading_pos   = get_field( 'heading_position' )      ?: get_field( 'title_position' )      ?: 'left';
$heading_align = get_field( 'heading_text_align' )    ?: get_field( 'title_text_align' )    ?: 'left';
$heading_width = get_field( 'heading_width' )         ?: get_field( 'title_width' )         ?: 'default';

$youtube_url   = get_field( 'youtube_url' )        ?: '';
$poster        = get_field( 'video_poster' )       ?: [];
$position      = get_field( 'video_position' )     ?: 'bottom';
$poster_width  = get_field( 'poster_width' )       ?: 'default';
$play_label    = get_field( 'play_label' )         ?: 'Watch Video';
$attrs         = empower_block_section_attrs();

// ── Section wrapper ───────────────────────────────────────────────────────────
$section_class = trim( 'empower-block relative ' . $attrs['class'] );
$section_style = $attrs['style'] ? ' style="' . esc_attr( $attrs['style'] ) . '"' : '';
$raw_id        = $attrs['block_id']      ?: ( $block['anchor']    ?? '' );
$raw_class     = $attrs['block_classes'] ?: ( $block['className'] ?? '' );
$block_id      = $raw_id    ? ' id="' . esc_attr( $raw_id ) . '"' : '';
$block_class   = $raw_class ? ' ' . esc_attr( $raw_class )        : '';

// ── Heading wrapper classes ───────────────────────────────────────────────────
$h_pos_classes = [
	'left'   => 'mr-auto',
	'centre' => 'mx-auto',
	'right'  => 'ml-auto',
];
$h_width_classes = [
	'default' => 'sm:max-w-[75%]',
	'half'    => 'sm:max-w-[50%]',
	'full'    => 'max-w-full',
];
$h_text_align_classes = [
	'left'   => 'text-left',
	'centre' => 'text-center',
	'right'  => 'text-right',
];

$h_pos_class   = $h_pos_classes[ $heading_pos ]        ?? 'mr-auto';
$h_width_class = $h_width_classes[ $heading_width ]      ?? 'sm:max-w-[75%]';
$h_align_class = $h_text_align_classes[ $heading_align ] ?? 'text-left';

// Unified heading class
$heading_class = trim( "video-heading {$h_pos_class} {$h_width_class} {$h_align_class}" );

// ── Extract YouTube video ID ──────────────────────────────────────────────────
$video_id = '';
if ( $youtube_url ) {
	if ( preg_match( '/(?:youtu\.be\/|[?&]v=|\/embed\/)([a-zA-Z0-9_-]{11})/', $youtube_url, $m ) ) {
		$video_id = $m[1];
	}
}

// ── Poster image source ───────────────────────────────────────────────────────
$poster_src = ! empty( $poster['url'] ) ? $poster['url'] : '';
$poster_alt = ! empty( $poster['alt'] ) ? $poster['alt'] : $play_label;
if ( ! $poster_src && $video_id ) {
	$poster_src = 'https://img.youtube.com/vi/' . $video_id . '/maxresdefault.jpg';
}

// ── Poster width class (bottom mode only) ─────────────────────────────────────
$poster_width_class = [
	'default' => 'video-poster--default',
	'half'    => 'video-poster--half',
	'full'    => 'video-poster--full',
][ $poster_width ] ?? 'video-poster--default';

// ── Layout class ─────────────────────────────────────────────────────────────
$layout_class = 'video-layout video-layout--' . esc_attr( $position );

// ── Replace [audio] shortcodes inline with trigger buttons ────────────────────
// WordPress stores audio as [audio mp3="url"] or [audio src="url"] depending
// on file type, so we check src= and all format-specific attributes.
// TinyMCE splits a block element (h1–h6, p) into two when audio is inserted
// mid-sentence, e.g. </h3>\n[audio ...]\n<h3>. We re-merge the split tags
// first so the trigger button appears inline within the original element.
$heading_clean = wp_kses_post( $heading );
if ( $heading_clean ) {
	// Step 1 — merge TinyMCE-split block elements around the shortcode.
	// TinyMCE breaks </h3>[audio][/audio]<h3> when audio is inserted mid-sentence.
	// Pull the shortcode out and re-join the two halves into one element.
	$heading_clean = preg_replace(
		'/<\/(h[1-6]|p)>\s*(\[audio[^\]]*\](?:\[\/audio\])?)\s*<\1(?:\s[^>]*)?>/',
		'$2',
		$heading_clean
	);
	// After merging, any literal newlines inside the element (line breaks the
	// user typed with Shift+Enter, or preserved by TinyMCE) become invisible
	// in HTML. Convert them to <br> so they stay visible.
	$heading_clean = nl2br( $heading_clean );

	// Step 2 — replace the shortcode itself with the trigger button.
	$heading_clean = preg_replace_callback(
		'/\[audio([^\]]*)\](?:\[\/audio\])?/i',
		function ( $match ) {
			$attrs_str = $match[1];
			$src       = '';
			foreach ( [ 'src', 'mp3', 'ogg', 'wav', 'm4a', 'flac', 'wma' ] as $attr ) {
				if ( preg_match( '/' . $attr . '=["\']([^"\']+)["\']/', $attrs_str, $sm ) ) {
					$src = $sm[1];
					break;
				}
			}
			if ( ! $src ) return '';
			$src  = esc_url( $src );
			$name = rawurldecode( pathinfo( $src, PATHINFO_FILENAME ) );
			$name = str_replace( [ '-', '_' ], ' ', $name );
			return ' <button type="button" class="empower-audio-trigger" '
				. 'data-src="' . esc_attr( $src ) . '" '
				. 'data-title="' . esc_attr( $name ) . '" '
				. 'aria-label="' . esc_attr__( 'Play audio', 'empower' ) . '">'
				. empower_icon( 'volume-2', 'w-4 h-4', 'aria-hidden="true"' )
				. '<span>' . esc_html__( 'Listen', 'empower' ) . '</span>'
				. '</button> ';
		},
		$heading_clean
	);
}
$has_content = trim( strip_tags( $heading_clean ) ) !== '';

// ── Build poster button HTML ──────────────────────────────────────────────────
ob_start();
if ( $video_id ) : ?>
	<button
		type="button"
		class="empower-video-play-btn"
		data-video-id="<?php echo esc_attr( $video_id ); ?>"
		aria-label="<?php echo esc_attr( $play_label ); ?>"
	>
		<?php if ( $poster_src ) : ?>
			<img
				src="<?php echo esc_url( $poster_src ); ?>"
				alt="<?php echo esc_attr( $poster_alt ); ?>"
				class="video-poster-img"
				loading="lazy"
			>
		<?php else : ?>
			<div class="video-poster-placeholder" aria-hidden="true"></div>
		<?php endif; ?>

		<span class="video-play-icon" aria-hidden="true">
			<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
				<circle cx="40" cy="40" r="40" fill="currentColor" class="video-play-circle"/>
				<polygon points="32,24 58,40 32,56" fill="white"/>
			</svg>
		</span>

		<span class="video-play-label"><?php echo esc_html( $play_label ); ?></span>
	</button>
<?php elseif ( $is_preview ) : ?>
	<div class="video-poster-placeholder">
		<span><?php esc_html_e( 'Add a YouTube URL in the block settings.', 'empower' ); ?></span>
	</div>
<?php endif;
$poster_html = ob_get_clean();
?>

<section class="<?php echo esc_attr( $section_class . $block_class ); ?>"<?php echo $block_id . $section_style; ?>>

	<?php if ( $attrs['overlay'] ) : ?>
		<div class="absolute inset-0 pointer-events-none"
		     style="background-color:<?php echo esc_attr( $attrs['overlay_color'] ); ?>; opacity:<?php echo esc_attr( $attrs['overlay'] ); ?>;"
		     aria-hidden="true"></div>
	<?php endif; ?>

	<?php echo empower_section_bg_caption( $attrs ); ?>

	<div class="container-site relative z-10">

		<?php if ( 'bottom' === $position ) : ?>

			<?php if ( $has_content ) : ?>
				<div class="block-heading mb-12 lg:mb-16 <?php echo esc_attr( $heading_class ); ?>">
					<?php echo $heading_clean; ?>
				</div>
			<?php endif; ?>

			<?php if ( $poster_html ) : ?>
				<div class="video-poster-wrap video-poster-wrap--bottom">
					<div class="video-poster <?php echo esc_attr( $poster_width_class ); ?>">
						<?php echo $poster_html; ?>
					</div>
				</div>
			<?php endif; ?>

		<?php else : ?>

			<?php
			$content_order = ( 'left' === $position ) ? 'order-last' : 'order-first';
			$poster_order  = ( 'left' === $position ) ? 'order-first' : 'order-last';
			?>

			<div class="<?php echo esc_attr( $layout_class ); ?>">

				<?php if ( $has_content ) : ?>
					<div class="video-side-content <?php echo esc_attr( "$content_order $h_align_class" ); ?>">
						<div class="block-content">
							<?php echo $heading_clean; ?>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $poster_html ) : ?>
					<div class="video-poster-col <?php echo esc_attr( $poster_order ); ?>">
						<div class="video-poster video-poster--full">
							<?php echo $poster_html; ?>
						</div>
					</div>
				<?php endif; ?>

			</div>

		<?php endif; ?>

	</div>

</section>
