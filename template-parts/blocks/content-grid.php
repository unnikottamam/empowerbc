<?php
/**
 * Block template: Content Grid
 *
 * Renders a responsive grid of 1–4 columns, each containing rich-text content.
 * Optional title block sits above the grid with independent position, text-align
 * and width controls. Grid items can be vertically and horizontally aligned.
 * Optionally centres incomplete last rows via a flex layout.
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

$columns              = get_field( 'columns' )            ?: '3';
$gap                  = get_field( 'column_gap' )         ?: 'md';
$valign               = get_field( 'vertical_align' )     ?: 'top';
$halign               = get_field( 'horizontal_align' )   ?: 'left';
$grid_align           = get_field( 'grid_align' )         ?: 'left';
$mobile_content_align = get_field( 'mobile_content_align' ) ?: 'default';
$items                = get_field( 'grid_items' )            ?: [];
$cta_buttons          = get_field( 'cta_buttons' )          ?: [];
$cta_alignment        = get_field( 'cta_alignment' )        ?: 'none';
$attrs                = empower_block_section_attrs();

// ── Gap class ───────────────────────────────────────────────────────────────
$gap_classes = [
	'sm' => 'gap-4 lg:gap-6',
	'md' => 'gap-6 lg:gap-8',
	'lg' => 'gap-8 lg:gap-12',
];
$grid_gap = $gap_classes[ $gap ] ?? $gap_classes['md'];

// ── Vertical alignment — align-items on the grid ───────────────────────────
$valign_classes = [
	'top'    => 'items-start',
	'centre' => 'items-center',
	'bottom' => 'items-end',
];
$grid_valign = $valign_classes[ $valign ] ?? 'items-start';

// ── Horizontal alignment — text alignment within each item ─────────────────
// When a mobile override is selected, use responsive classes so the desktop
// alignment is restored at sm+ (e.g. "text-center sm:text-left").
$halign_classes = [
	'left'   => 'text-left',
	'centre' => 'text-center',
	'right'  => 'text-right',
];
$item_halign = $halign_classes[ $halign ] ?? 'text-left';

if ( 'default' !== $mobile_content_align ) {
	$mobile_align_map = [
		'left'   => 'text-left',
		'centre' => 'text-center',
		'right'  => 'text-right',
	];
	$sm_restore_map = [
		'left'   => 'sm:text-left',
		'centre' => 'sm:text-center',
		'right'  => 'sm:text-right',
	];
	$mobile_class = $mobile_align_map[ $mobile_content_align ] ?? 'text-left';
	$sm_class     = $sm_restore_map[ $halign ] ?? 'sm:text-left';
	$item_halign  = $mobile_class . ' ' . $sm_class;
}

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
$heading_class = trim( "content-grid-heading {$h_pos_class} {$h_width_class} {$h_align_class}" );

// ── Grid / flex classes and CSS vars ──────────────────────────────────────────
if ( 'left' !== $grid_align ) {

	$cols_sm_map = [ '1' => 1, '2' => 2, '3' => 2, '4' => 2 ];
	$cols_lg_map = [ '1' => 1, '2' => 2, '3' => 3, '4' => 4 ];
	$gap_sm_map  = [ 'sm' => '1rem',    'md' => '1.5rem', 'lg' => '2rem' ];
	$gap_lg_map  = [ 'sm' => '1.5rem',  'md' => '2rem',   'lg' => '3rem' ];

	$cols_sm = $cols_sm_map[ $columns ] ?? 2;
	$cols_lg = $cols_lg_map[ $columns ] ?? 3;
	$gap_sm  = $gap_sm_map[ $gap ]      ?? '1.5rem';
	$gap_lg  = $gap_lg_map[ $gap ]      ?? '2rem';

	$align_map   = [ 'center' => 'center', 'right' => 'flex-end' ];
	$cg_align    = $align_map[ $grid_align ] ?? 'center';
	$grid_class  = 'content-grid--flex ' . esc_attr( $grid_gap . ' ' . $grid_valign );
	$grid_inline = ' style="--cg-align:' . $cg_align . ';--cg-cols-sm:' . $cols_sm . ';--cg-cols-lg:' . $cols_lg . ';--cg-gap:' . $gap_sm . ';--cg-gap-lg:' . $gap_lg . ';"';

} else {

	$col_classes = [
		'1' => 'grid-cols-1',
		'2' => 'grid-cols-1 md:grid-cols-2',
		'3' => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
		'4' => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
	];
	$grid_cols = $col_classes[ $columns ] ?? $col_classes['3'];

	$grid_class  = 'grid ' . esc_attr( "$grid_cols $grid_gap $grid_valign" );
	$grid_inline = '';
}

// ── Outer wrapper ───────────────────────────────────────────────────────────
$section_class = trim( 'empower-block relative ' . $attrs['class'] );
$section_style = $attrs['style'] ? ' style="' . esc_attr( $attrs['style'] ) . '"' : '';

$raw_id      = $attrs['block_id'] ?: ( $block['anchor'] ?? '' );
$raw_class   = $attrs['block_classes'] ?: ( $block['className'] ?? '' );
$block_id    = $raw_id    ? ' id="' . esc_attr( $raw_id ) . '"' : '';
$block_class = $raw_class ? ' ' . esc_attr( $raw_class ) : '';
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

		<?php if ( ! empty( $items ) ) : ?>

			<div class="<?php echo esc_attr( $grid_class ); ?>"<?php echo $grid_inline; ?>>
				<?php foreach ( $items as $item ) : ?>
					<div class="empower-block-item <?php echo esc_attr( $item_halign ); ?>">
						<?php if ( ! empty( $item['content'] ) ) : ?>
							<div class="block-content">
								<?php echo wp_kses_post( $item['content'] ); ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

		<?php elseif ( $is_preview ) : ?>

			<div class="empower-block-empty-state">
				<p><?php esc_html_e( 'Content Grid — add items in the block editor to get started.', 'empower' ); ?></p>
			</div>

		<?php endif; ?>

		<?php if ( $cta_buttons ) :
			$cta_align_classes = [
				'none'   => 'justify-start',
				'left'   => 'justify-start',
				'center' => 'justify-center',
				'right'  => 'justify-end',
			];
			$cta_flex_class = $cta_align_classes[ $cta_alignment ] ?? 'justify-start';
		?>
			<div class="flex flex-wrap gap-3 mt-10 <?php echo esc_attr( $cta_flex_class ); ?>">
				<?php foreach ( $cta_buttons as $btn ) :
					$link     = $btn['button']      ?? null;
					$btn_type = $btn['button_type'] ?? 'primary';
					if ( empty( $link['url'] ) ) continue;
				?>
					<a
						href="<?php echo esc_url( $link['url'] ); ?>"
						class="btn btn-<?php echo esc_attr( $btn_type ); ?> btn-lg"
						<?php if ( ! empty( $link['target'] ) ) echo 'target="_blank" rel="noopener noreferrer"'; ?>
					>
						<?php echo esc_html( $link['title'] ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

	</div>
</section>
