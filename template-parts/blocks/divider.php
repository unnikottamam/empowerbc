<?php
/**
 * Block template: Divider
 *
 * Renders a styled horizontal rule.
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

// Divider specific fields
$thickness = get_field( 'thickness' )     ?: 'thin';
$length    = get_field( 'length' )        ?: 'full';
$custom_w  = absint( get_field( 'custom_width' ) ?: 0 );
$color     = get_field( 'color' )         ?: 'muted';
$position  = get_field( 'position' )      ?: 'centre'; // Standardized to centre
$mt        = get_field( 'margin_top' )    ?: 'none';
$mb        = get_field( 'margin_bottom' ) ?: 'none';

$allowed_colors = [ 'primary', 'accent', 'success', 'info', 'warning', 'danger', 'dark', 'muted', 'light', 'white' ];
$color          = in_array( $color, $allowed_colors, true ) ? $color : 'muted';

$thickness_map = [ 'hair' => '1px', 'thin' => '2px', 'medium' => '4px', 'thick' => '8px' ];
$length_map    = [ 'full' => '100%', 'lg' => '75%', 'md' => '50%', 'sm' => '33%', 'xs' => '20%' ];
$mt_map        = [ 'none' => '0', 'sm' => '1rem', 'md' => '2rem', 'lg' => '4rem' ];
$mb_map        = [ 'none' => '0', 'sm' => '1rem', 'md' => '2rem', 'lg' => '4rem' ];
$margin_map    = [ 'centre' => 'auto', 'left' => '0 auto 0 0', 'right' => '0 0 0 auto' ]; // Adjusted to centre

$h      = $thickness_map[ $thickness ] ?? '2px';
$mt_val = $mt_map[ $mt ] ?? '0';
$mb_val = $mb_map[ $mb ] ?? '0';
$margin = $margin_map[ $position ] ?? 'auto';

if ( 'custom' === $length && $custom_w > 0 ) {
	$w = $custom_w . 'px';
} else {
	$w = $length_map[ $length ] ?? '100%';
}

// For centre/left/right we use the shorthand margin property directly
$hr_style = sprintf(
	'display:block;height:%s;width:%s;border:0;margin:%s %s;',
	esc_attr( $h ),
	esc_attr( $w ),
	esc_attr( $mt_val ),
	esc_attr( $mb_val )
);

// Append inline margin-inline for alignment when not full width
if ( 'full' !== $length && 'custom' !== $length || ( 'custom' === $length && $custom_w > 0 ) ) {
	if ( 'centre' === $position ) {
		$hr_style .= 'margin-left:auto;margin-right:auto;';
	} elseif ( 'right' === $position ) {
		$hr_style .= 'margin-left:auto;margin-right:0;';
	} else {
		$hr_style .= 'margin-left:0;margin-right:auto;';
	}
}

$hr_class = 'empower-divider empower-divider--' . $color;
?>

<section<?php echo $section_id; ?> class="empower-block empower-divider-section <?php echo esc_attr( trim( $attrs['class'] . $extra_classes ) ); ?>"<?php echo $section_style; ?>>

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

		<hr class="<?php echo esc_attr( $hr_class ); ?>" style="<?php echo $hr_style; ?>" role="separator" aria-hidden="true">

	</div>

</section>
