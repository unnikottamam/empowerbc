<?php
/**
 * Block template: Icon Cards
 *
 * Grid of cards each with an optional icon or image, title and description.
 *
 * @package empower
 */

// Heading fields (standardized)
$heading       = get_field( 'heading' )            ?: get_field( 'title_content' );
$heading_pos   = get_field( 'heading_position' )   ?: get_field( 'title_position' )   ?: 'left';
$heading_align = get_field( 'heading_text_align' ) ?: get_field( 'title_text_align' ) ?: 'left';
$heading_width = get_field( 'heading_width' )      ?: get_field( 'title_width' )      ?: 'default';

$cards           = get_field( 'cards' )             ?: [];
$content_align   = get_field( 'content_align' )     ?: 'left';
$columns         = (int) ( get_field( 'columns' ) ?: 3 );
$gap             = get_field( 'gap' )               ?: 'medium';
$grid_align      = get_field( 'grid_align' )        ?: 'left';
$card_width      = get_field( 'card_width' )        ?: 'default';
$attrs           = empower_block_section_attrs();

// ── Section wrapper ──────────────────────────────────────────────────────────
$section_class = trim( 'empower-block relative ' . $attrs['class'] );
$section_style = $attrs['style'] ? ' style="' . esc_attr( $attrs['style'] ) . '"' : '';
$raw_id        = $attrs['block_id']      ?: ( $block['anchor']    ?? '' );
$raw_class     = $attrs['block_classes'] ?: ( $block['className'] ?? '' );
$block_id      = $raw_id    ? ' id="' . esc_attr( $raw_id ) . '"' : '';
$block_class   = $raw_class ? ' ' . esc_attr( $raw_class )        : '';

// ── Heading classes ──────────────────────────────────────────────────────────
$h_pos_map   = [ 'left' => 'mr-auto', 'centre' => 'mx-auto', 'right' => 'ml-auto' ];
$h_width_map = [ 'default' => 'sm:max-w-[75%]', 'half' => 'sm:max-w-[50%]', 'full' => 'max-w-full' ];
$h_align_map = [ 'left' => 'text-left', 'centre' => 'text-center', 'right' => 'text-right' ];

$h_pos_class   = $h_pos_map[ $heading_pos ]     ?? 'mr-auto';
$h_width_class = $h_width_map[ $heading_width ] ?? 'sm:max-w-[75%]';
$h_align_class = $h_align_map[ $heading_align ] ?? 'text-left';

// Unified heading class
$heading_class = trim( "icards-heading {$h_pos_class} {$h_width_class} {$h_align_class}" );

// ── Grid gap ─────────────────────────────────────────────────────────────────
$gap_map = [
	'small'  => [ 'sm' => '1rem',   'lg' => '1.25rem' ],
	'medium' => [ 'sm' => '1.5rem', 'lg' => '2rem' ],
	'large'  => [ 'sm' => '2rem',   'lg' => '2.5rem' ],
];
$gap_vals = $gap_map[ $gap ] ?? $gap_map['medium'];
$gap_sm   = $gap_vals['sm'];
$gap_lg   = $gap_vals['lg'];

// ── Card content align ───────────────────────────────────────────────────────
$content_align_class = [ 'left' => 'text-left items-start', 'center' => 'text-center items-center', 'right' => 'text-right items-end' ][ $content_align ] ?? 'text-left';

// ── Grid mode: flex (for row alignment) or CSS grid ──────────────────────────
$cols_sm = min( 2, $columns );
$cols_lg = $columns;

if ( 'left' !== $grid_align ) {
	$align_val = 'center' === $grid_align ? 'center' : 'flex-end';
	$max_w_sm  = 'full' === $card_width ? '100%' : ( 'large' === $card_width ? 'calc(70% - ' . $gap_sm . ' / 2)' : ( 'half' === $card_width ? 'calc(50% - ' . $gap_sm . ' / 2)' : 'calc(100% / ' . $cols_sm . ' - (' . $cols_sm . ' - 1) / ' . $cols_sm . ' * ' . $gap_sm . ')' ) );
	$max_w_lg  = 'full' === $card_width ? '100%' : ( 'large' === $card_width ? 'calc(70% - ' . $gap_lg . ' / 2)' : ( 'half' === $card_width ? 'calc(50% - ' . $gap_lg . ' / 2)' : 'calc(100% / ' . $cols_lg . ' - (' . $cols_lg . ' - 1) / ' . $cols_lg . ' * ' . $gap_lg . ')' ) );

	$grid_style = sprintf(
		'--ic-align:%s;--ic-cols-sm:%d;--ic-cols-lg:%d;--ic-gap:%s;--ic-gap-lg:%s;--ic-max-sm:%s;--ic-max-lg:%s;',
		$align_val, $cols_sm, $cols_lg, $gap_sm, $gap_lg, $max_w_sm, $max_w_lg
	);
	$grid_class = 'icards-grid icards-grid--flex';
} else {
	// Pure CSS grid
	$grid_style = sprintf( '--ic-cols-sm:%d;--ic-cols-lg:%d;--ic-gap:%s;--ic-gap-lg:%s;', $cols_sm, $cols_lg, $gap_sm, $gap_lg );
	$grid_class = 'icards-grid icards-grid--css';
	// Apply card_width as max-width on the grid itself in single-col layouts
	if ( 'full' === $card_width ) {
		$grid_style .= '--ic-card-max:100%;';
	} elseif ( 'large' === $card_width ) {
		$grid_style .= '--ic-card-max:70%;';
	} elseif ( 'half' === $card_width ) {
		$grid_style .= '--ic-card-max:50%;';
	}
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
			<div class="<?php echo esc_attr( $grid_class ); ?>" style="<?php echo esc_attr( $grid_style ); ?>">
				<?php foreach ( $cards as $card ) :
					$c_icon       = $card['icon']       ?? '';
					$c_color      = $card['icon_color'] ?? 'primary';
					$c_image      = $card['image']      ?? null;
					$c_title      = $card['title']      ?? '';
					$c_content    = $card['content']    ?? '';
					$c_link       = $card['link']        ?? null;
					$c_card_color = $card['card_color'] ?? 'white';
				?>
					<div class="icards-card<?php echo 'center' === $content_align ? ' icards-card--icon-center' : ''; ?>" data-card-color="<?php echo esc_attr( $c_card_color ); ?>">

						<?php if ( $c_icon ) : ?>
							<div class="icards-card-icon" data-empower-color="<?php echo esc_attr( $c_color ); ?>"
							     data-card-color="<?php echo esc_attr( $c_card_color ); ?>">
								<?php echo empower_icon( $c_icon, 'w-6 h-6', 'aria-hidden="true"' ); ?>
							</div>
						<?php endif; ?>

						<div class="icards-card-body <?php echo esc_attr( $content_align_class ); ?>">

							<?php if ( $c_image && ! empty( $c_image['url'] ) ) : ?>
								<div class="icards-card-image">
									<img
										src="<?php echo esc_url( $c_image['url'] ); ?>"
										alt="<?php echo esc_attr( $c_image['alt'] ?? $c_title ); ?>"
										width="<?php echo esc_attr( $c_image['width'] ?? '' ); ?>"
										height="<?php echo esc_attr( $c_image['height'] ?? '' ); ?>"
										loading="lazy"
                                        class="mx-auto mb-4"
									>
								</div>
							<?php endif; ?>

							<?php if ( $c_title ) : ?>
								<h3 class="icards-card-title"><?php echo esc_html( $c_title ); ?></h3>
							<?php endif; ?>

							<?php if ( $c_content ) : ?>
								<p class="icards-card-content"><?php echo nl2br( esc_html( $c_content ) ); ?></p>
							<?php endif; ?>

							<?php if ( $c_link && ! empty( $c_link['url'] ) ) : ?>
								<a
									href="<?php echo esc_url( $c_link['url'] ); ?>"
									class="icards-card-link"
									<?php if ( ! empty( $c_link['target'] ) ) echo 'target="' . esc_attr( $c_link['target'] ) . '" rel="noopener noreferrer"'; ?>
								>
									<?php echo esc_html( $c_link['title'] ?: 'Learn More' ); ?>
									<?php echo empower_icon( 'arrow-right', 'w-4 h-4', 'aria-hidden="true"' ); ?>
								</a>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

		<?php elseif ( $is_preview ) : ?>
			<p class="empower-block-empty-state">Add cards using the block settings.</p>
		<?php endif; ?>

	</div>

</section>
