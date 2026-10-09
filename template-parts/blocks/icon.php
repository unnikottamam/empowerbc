<?php
/**
 * Block template: Icon
 *
 * Renders a single styled Lucide icon inside a shaped, coloured container.
 *
 * @package empower
 */

// Heading fields (standardized)
$heading       = get_field( 'heading' );
$heading_pos   = get_field( 'heading_position' )   ?: 'left';
$heading_align = get_field( 'heading_text_align' ) ?: 'left';
$heading_width = get_field( 'heading_width' )      ?: 'default';

$attrs         = empower_block_section_attrs();
$section_id    = $attrs['block_id']      ? ' id="' . esc_attr( $attrs['block_id'] ) . '"' : '';
$extra_classes = $attrs['block_classes'] ? ' ' . $attrs['block_classes']                  : '';
$section_style = $attrs['style']         ? ' style="' . esc_attr( $attrs['style'] ) . '"' : '';

// ── Heading wrapper classes (position, text-align, width — independent) ───────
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
$heading_class = trim( "{$h_pos_class} {$h_width_class} {$h_align_class}" );

// Icon specific fields
$icon_name  = get_field( 'icon_name' )  ?: 'star';
$icon_size  = get_field( 'icon_size' )  ?: 'medium';
$icon_shape = get_field( 'icon_shape' ) ?: 'rounded';
$icon_color = get_field( 'icon_color' ) ?: 'primary';
$icon_align = get_field( 'icon_align' ) ?: 'left';

if ( ! $icon_name && ! $heading ) {
	if ( $is_preview ) {
		echo '<p class="empower-block-empty-state">Add an icon or heading in the block settings.</p>';
	}
	return;
}

$size_classes = [
	'small'  => 'empower-icon-wrap--sm',
	'medium' => 'empower-icon-wrap--md',
	'large'  => 'empower-icon-wrap--lg',
];
$shape_classes = [
	'circle'  => 'empower-icon-wrap--circle',
	'rounded' => 'empower-icon-wrap--rounded',
	'square'  => 'empower-icon-wrap--square',
];
$icon_size_classes = [
	'small'  => 'w-4 h-4',
	'medium' => 'w-6 h-6',
	'large'  => 'w-8 h-8',
];
$align_classes = [
	'left'   => 'empower-icon-block--left',
	'centre' => 'empower-icon-block--center', // UI uses centre
	'right'  => 'empower-icon-block--right',
];

$wrap_class = trim( implode( ' ', [
	'empower-icon-wrap',
	$size_classes[ $icon_size ] ?? 'empower-icon-wrap--md',
	$shape_classes[ $icon_shape ] ?? 'empower-icon-wrap--rounded',
] ) );
?>

<section<?php echo $section_id; ?> class="empower-block empower-icon-section <?php echo esc_attr( trim( $attrs['class'] . $extra_classes ) ); ?>"<?php echo $section_style; ?>>

	<?php if ( $attrs['overlay'] ) : ?>
		<div class="slide-overlay" style="background-color:<?php echo esc_attr( $attrs['overlay_color'] ); ?>;opacity:<?php echo esc_attr( $attrs['overlay'] ); ?>;"></div>
	<?php endif; ?>

	<?php echo empower_section_bg_caption( $attrs ); ?>

	<div class="container-site">

		<?php if ( $heading ) : ?>
			<div class="block-content w-full <?php echo esc_attr( $heading_class ); ?> pb-6">
				<?php echo wp_kses_post( $heading ); ?>
			</div>
		<?php endif; ?>

		<div class="empower-icon-block <?php echo esc_attr( $align_classes[ $icon_align ] ?? 'empower-icon-block--left' ); ?>">
			<div class="<?php echo esc_attr( $wrap_class ); ?>" data-empower-color="<?php echo esc_attr( $icon_color ); ?>">
				<?php echo empower_icon( $icon_name, $icon_size_classes[ $icon_size ] ?? 'w-6 h-6', 'aria-hidden="true"' ); ?>
			</div>
		</div>

	</div>

</section>
