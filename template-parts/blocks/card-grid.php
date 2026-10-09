<?php
/**
 * Block template: Card Grid
 *
 * A responsive grid of image cards, each with title, subtitle, text content
 * and an optional CTA button.
 *
 * Block settings: image shape, column count, card gap, text alignment,
 *                 optional heading (position / text-align / width),
 *                 centre-incomplete-rows toggle.
 *
 * @var array    $block      ACF block data.
 * @var bool     $is_preview Whether this is an editor preview render.
 * @var int|null $post_id    Post ID.
 *
 * @package empower
 */

// Heading fields (standardized)
$heading       = get_field( 'heading' )            ?: get_field( 'title_content' );
$heading_pos   = get_field( 'heading_position' )   ?: get_field( 'title_position' )   ?: 'left';
$heading_align = get_field( 'heading_text_align' ) ?: get_field( 'title_text_align' ) ?: 'left';
$heading_width = get_field( 'heading_width' )      ?: get_field( 'title_width' )      ?: 'default';

$columns          = get_field( 'columns' )            ?: '3';
$shape            = get_field( 'image_shape' )        ?: 'normal';
$ratio            = ( 'circle' !== $shape ) ? ( get_field( 'image_ratio' ) ?: 'square' ) : 'square';
$gap              = get_field( 'card_gap' )           ?: 'md';
$text_align       = get_field( 'text_align' )         ?: 'left';
$grid_align       = get_field( 'grid_align' )         ?: 'left';
$cards            = get_field( 'cards' )              ?: [];
$attrs            = empower_block_section_attrs();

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
$heading_class = trim( "card-grid-heading {$h_pos_class} {$h_width_class} {$h_align_class}" );

// ── Gap classes ───────────────────────────────────────────────────────────────
$gap_classes = [
	'sm' => 'gap-4 lg:gap-5',
	'md' => 'gap-6 lg:gap-8',
	'lg' => 'gap-8 lg:gap-12',
];
$grid_gap = $gap_classes[ $gap ] ?? $gap_classes['md'];

// ── Text alignment class ──────────────────────────────────────────────────────
$align_classes = [
	'left'   => 'text-left',
	'center' => 'text-center',
	'right'  => 'text-right',
];
$align_class = $align_classes[ $text_align ] ?? $align_classes['left'];

// ── Grid / flex classes and inline CSS vars ───────────────────────────────────
// When centering incomplete rows, switch to a flex layout driven by CSS vars.
// Otherwise use Tailwind's grid classes (simpler, fully fluid).

if ( 'left' !== $grid_align ) {

	// Column counts at each breakpoint
	$cols_sm_map = [ '2' => 2, '3' => 2, '4' => 2 ];
	$cols_lg_map = [ '2' => 2, '3' => 3, '4' => 4 ];

	// Gap values matching the Tailwind gap classes used above
	$gap_sm_map = [ 'sm' => '1rem',    'md' => '1.5rem', 'lg' => '2rem' ];
	$gap_lg_map = [ 'sm' => '1.25rem', 'md' => '2rem',   'lg' => '3rem' ];

	$cols_sm = $cols_sm_map[ $columns ] ?? 2;
	$cols_lg = $cols_lg_map[ $columns ] ?? 3;
	$gap_sm  = $gap_sm_map[ $gap ]      ?? '1.5rem';
	$gap_lg  = $gap_lg_map[ $gap ]      ?? '2rem';

	$align_map   = [ 'center' => 'center', 'right' => 'flex-end' ];
	$cg_align    = $align_map[ $grid_align ] ?? 'center';
	$grid_class  = 'card-grid card-grid--flex card-grid--' . esc_attr( $shape ) . ' card-grid--ratio-' . esc_attr( $ratio );
	$grid_inline = ' style="--cg-align:' . $cg_align . ';--cg-cols-sm:' . $cols_sm . ';--cg-cols-lg:' . $cols_lg . ';--cg-gap:' . $gap_sm . ';--cg-gap-lg:' . $gap_lg . ';"';

} else {

	$col_classes = [
		'2' => 'grid-cols-1 sm:grid-cols-2',
		'3' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3',
		'4' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
	];
	$grid_cols = $col_classes[ $columns ] ?? $col_classes['3'];

	$grid_class     = 'card-grid grid ' . esc_attr( "$grid_cols $grid_gap" ) . ' card-grid--' . esc_attr( $shape ) . ' card-grid--ratio-' . esc_attr( $ratio );
	$grid_gap_class = '';   // already embedded above
	$grid_inline    = '';
}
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

		<?php if ( $cards ) : ?>

			<div class="<?php echo esc_attr( $grid_class ); ?>"<?php echo $grid_inline; ?>>

				<?php foreach ( $cards as $card ) :
					$image      = $card['image']        ?? [];
					$title      = $card['title']        ?? '';
					$subtitle   = $card['subtitle']     ?? '';
					$content    = $card['content']      ?? '';
					$btn_label  = $card['button_label'] ?? '';
					$btn_url    = $card['button_url']   ?? '';
					$btn_type   = ! empty( $card['button_type'] ) ? $card['button_type'] : 'outline';
					$btn_target = ! empty( $card['button_new_tab'] ) ? ' target="_blank" rel="noopener noreferrer"' : '';
				?>

					<div class="card-item <?php echo esc_attr( $align_class ); ?>">

						<?php if ( ! empty( $image['url'] ) ) : ?>
							<div class="card-item-media">
								<img
									src="<?php echo esc_url( $image['url'] ); ?>"
									alt="<?php echo esc_attr( $image['alt'] ?? $title ); ?>"
									class="card-item-img"
									loading="lazy"
									width="<?php echo esc_attr( $image['width'] ?? 300 ); ?>"
									height="<?php echo esc_attr( $image['height'] ?? 300 ); ?>"
								>
							</div>
						<?php endif; ?>

						<div class="card-item-body">

							<?php if ( $title ) : ?>
								<h3 class="card-item-title"><?php echo esc_html( $title ); ?></h3>
							<?php endif; ?>

							<?php if ( $subtitle ) : ?>
								<p class="card-item-subtitle"><?php echo esc_html( $subtitle ); ?></p>
							<?php endif; ?>

							<?php if ( $content ) : ?>
								<p class="card-item-content"><?php echo nl2br( esc_html( $content ) ); ?></p>
							<?php endif; ?>

							<?php if ( $btn_label && $btn_url ) : ?>
								<div class="card-item-footer">
									<a
										href="<?php echo esc_url( $btn_url ); ?>"
										class="btn btn-<?php echo esc_attr( $btn_type ); ?> btn-md card-item-btn"
										<?php echo $btn_target; ?>
									>
										<?php echo esc_html( $btn_label ); ?>
										<?php echo empower_icon( 'arrow-right', 'w-3.5 h-3.5' ); ?>
									</a>
								</div>
							<?php endif; ?>

						</div>

					</div>

				<?php endforeach; ?>

			</div>

		<?php elseif ( $is_preview ) : ?>

			<p class="empower-block-empty-state">
				<?php esc_html_e( 'Card Grid — add cards in the block settings.', 'empower' ); ?>
			</p>

		<?php endif; ?>

	</div>
</section>
