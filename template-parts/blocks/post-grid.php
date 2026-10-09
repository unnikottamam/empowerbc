<?php
/**
 * Block template: Post Grid
 *
 * Queries posts from a selected post type and renders them as equal-height
 * cards in a responsive grid.
 *
 * @var array    $block      ACF block data.
 * @var bool     $is_preview Whether this is an editor preview render.
 * @var int|null $post_id    Post ID.
 *
 * @package empower
 */

$post_type      = get_field( 'post_type' )           ?: 'post';
$columns        = get_field( 'columns' )             ?: '3';
$button_label   = trim( get_field( 'button_label' )  ?: '' ) ?: 'Read More';
$show_search    = (bool) get_field( 'show_search' );
$block_per_page = absint( get_field( 'posts_per_page' ) ?: 0 );
$heading       = get_field( 'heading' );
$heading_pos   = get_field( 'heading_position' )   ?: 'left';
$heading_align = get_field( 'heading_text_align' ) ?: 'left';
$heading_width = get_field( 'heading_width' )      ?: 'default';
$attrs         = empower_block_section_attrs();

// ── Heading classes ───────────────────────────────────────────────────────────
$heading_h_pos_classes = [
	'left'   => 'mr-auto',
	'centre' => 'mx-auto',
	'right'  => 'ml-auto',
];
$heading_width_classes = [
	'default' => 'sm:max-w-[75%]',
	'half'    => 'sm:max-w-[50%]',
	'full'    => 'max-w-full',
];
$heading_text_align_classes = [
	'left'   => 'text-left',
	'centre' => 'text-center',
	'right'  => 'text-right',
];

$heading_h_pos_class   = $heading_h_pos_classes[ $heading_pos ]        ?? 'mr-auto';
$heading_width_class   = $heading_width_classes[ $heading_width ]      ?? 'sm:max-w-[75%]';
$heading_align_class   = $heading_text_align_classes[ $heading_align ] ?? 'text-left';
$heading_class         = trim( "post-grid-heading {$heading_h_pos_class} {$heading_width_class} {$heading_align_class}" );

// Block-level override beats WP reading setting.
$per_page = $block_per_page ?: (int) get_option( 'posts_per_page', 10 );

// ── Initial query ─────────────────────────────────
$query = new WP_Query( [
	'post_type'      => $post_type,
	'post_status'    => 'publish',
	'posts_per_page' => $per_page,
	'paged'          => 1,
	'orderby'        => 'date',
	'order'          => 'DESC',
] );
$has_more = 1 < $query->max_num_pages;

// ── Column classes ────────────────────────────────────────────────────────────
$col_classes = [
	'2' => 'grid-cols-1 md:grid-cols-2',
	'3' => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
	'4' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
];
$grid_col = $col_classes[ $columns ] ?? $col_classes['3'];

// ── Section wrapper ───────────────────────────────────────────────────────────
$section_class = trim( 'empower-block relative ' . $attrs['class'] );
$section_style = $attrs['style'] ? ' style="' . esc_attr( $attrs['style'] ) . '"' : '';
$raw_id        = $attrs['block_id']      ?: ( $block['anchor']    ?? '' );
$raw_class     = $attrs['block_classes'] ?: ( $block['className'] ?? '' );
$block_id      = $raw_id    ? ' id="' . esc_attr( $raw_id ) . '"' : '';
$block_class   = $raw_class ? ' ' . esc_attr( $raw_class )        : '';

$nonce = wp_create_nonce( 'empower_post_grid' );
?>

<section class="<?php echo esc_attr( $section_class . $block_class ); ?>"<?php echo $block_id . $section_style; ?>>

	<?php if ( $attrs['overlay'] ) : ?>
		<div class="absolute inset-0 pointer-events-none"
		     style="background-color:<?php echo esc_attr( $attrs['overlay_color'] ); ?>; opacity:<?php echo esc_attr( $attrs['overlay'] ); ?>;"
		     aria-hidden="true"></div>
	<?php endif; ?>

	<?php echo empower_section_bg_caption( $attrs ); ?>

	<div class="container-site relative z-10">

		<?php if ( $heading ) : ?>
			<div class="block-heading mb-12 lg:mb-16 <?php echo esc_attr( $heading_class ); ?>">
				<?php echo wp_kses_post( $heading ); ?>
			</div>
		<?php endif; ?>

		<div>

			<?php if ( $show_search ) : ?>
				<div class="post-grid-search-bar">
					<div class="post-grid-search-field">
						<?php echo empower_icon( 'search', 'post-grid-search-icon w-4 h-4' ); ?>
						<input
							type="search"
							class="form-input post-grid-search-input"
							placeholder="<?php esc_attr_e( 'Search…', 'empower' ); ?>"
							autocomplete="off"
							aria-label="<?php esc_attr_e( 'Search posts', 'empower' ); ?>"
						>
					</div>
					<button type="button" class="btn btn-primary btn-md post-grid-search-btn">
						<?php esc_html_e( 'Search', 'empower' ); ?>
					</button>
					<button type="button" class="btn btn-ghost btn-md post-grid-search-clear" style="display:none">
						<?php echo empower_icon( 'x', 'w-4 h-4' ); ?>
						<?php esc_html_e( 'Clear', 'empower' ); ?>
					</button>
				</div>
				<p class="post-grid-search-status" aria-live="polite" hidden></p>
			<?php endif; ?>

			<div class="post-grid-wrap"
				data-post-type="<?php echo esc_attr( $post_type ); ?>"
				data-paged="2"
				data-per-page="<?php echo esc_attr( $per_page ); ?>"
				data-nonce="<?php echo esc_attr( $nonce ); ?>"
				data-button-label="<?php echo esc_attr( $button_label ); ?>"
				data-has-more="<?php echo $has_more ? '1' : '0'; ?>"
			>
				<div class="post-grid grid <?php echo esc_attr( $grid_col ); ?> gap-6 lg:gap-8">
					<?php
					if ( $query && $query->have_posts() ) {
						while ( $query->have_posts() ) {
							$query->the_post();
							empower_render_post_card( get_post(), $post_type, $button_label );
						}
						wp_reset_postdata();
					} elseif ( $is_preview ) {
						echo '<p class="empower-block-empty-state col-span-full">'
							. esc_html__( 'Post Grid — select a post type in the block settings.', 'empower' )
							. '</p>';
					}
					?>
				</div>

				<?php if ( $has_more ) : ?>
					<div class="post-grid-load-more-wrap">
						<button type="button" class="post-grid-load-more btn btn-outline btn-lg">
							<?php esc_html_e( 'Load More', 'empower' ); ?>
							<i data-lucide="chevron-down" class="w-5 h-5" aria-hidden="true"></i>
						</button>
					</div>
				<?php endif; ?>

			</div>

		</div>

	</div>
</section>
