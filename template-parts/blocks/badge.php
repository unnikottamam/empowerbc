<?php
/**
 * Block template: Badge
 *
 * Renders a small pill/label element with optional icon.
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

// Badge specific fields
$badge_text    = get_field( 'badge_text' )    ?: '';
$icon_name     = get_field( 'icon_name' )     ?: '';
$icon_position = get_field( 'icon_position' ) ?: 'left';
$badge_shape   = get_field( 'badge_shape' )   ?: 'pill';
$badge_size    = get_field( 'badge_size' )    ?: 'medium';
$badge_color   = get_field( 'badge_color' )   ?: 'primary';
$badge_align   = get_field( 'badge_align' )   ?: 'left';

if ( ! $badge_text && ! $icon_name && ! $heading ) {
	if ( $is_preview ) {
		echo '<p class="empower-block-empty-state">Add badge text or heading in the block settings.</p>';
	}
	return;
}

$shape_class = [
	'pill'    => 'empower-badge--pill',
	'rounded' => 'empower-badge--rounded',
	'square'  => 'empower-badge--square',
];
$size_class = [
	'small'  => 'empower-badge--sm',
	'medium' => 'empower-badge--md',
	'large'  => 'empower-badge--lg',
];
$align_class = [
	'left'   => 'empower-badge-wrap--left',
	'centre' => 'empower-badge-wrap--center', // UI uses centre
	'right'  => 'empower-badge-wrap--right',
];
$icon_size_class = [
	'small'  => 'w-3 h-3',
	'medium' => 'w-3.5 h-3.5',
	'large'  => 'w-4 h-4',
];

$badge_classes = trim( implode( ' ', [
	'empower-badge',
	$shape_class[ $badge_shape ] ?? 'empower-badge--pill',
	$size_class[ $badge_size ] ?? 'empower-badge--md',
] ) );
?>

<section<?php echo $section_id; ?> class="empower-block empower-badge-section <?php echo esc_attr( trim( $attrs['class'] . $extra_classes ) ); ?>"<?php echo $section_style; ?>>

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

		<?php if ( $badge_text || $icon_name ) : ?>
			<div class="empower-badge-wrap <?php echo esc_attr( $align_class[ $badge_align ] ?? 'empower-badge-wrap--left' ); ?>">
				<span
					class="<?php echo esc_attr( $badge_classes ); ?>"
					data-empower-color="<?php echo esc_attr( $badge_color ); ?>"
				>
					<?php if ( $icon_name && 'left' === $icon_position ) : ?>
						<?php echo empower_icon( $icon_name, $icon_size_class[ $badge_size ] ?? 'w-3.5 h-3.5', 'aria-hidden="true"' ); ?>
					<?php endif; ?>

					<?php if ( $badge_text ) : ?>
						<span class="empower-badge-text"><?php echo esc_html( $badge_text ); ?></span>
					<?php endif; ?>

					<?php if ( $icon_name && 'right' === $icon_position ) : ?>
						<?php echo empower_icon( $icon_name, $icon_size_class[ $badge_size ] ?? 'w-3.5 h-3.5', 'aria-hidden="true"' ); ?>
					<?php endif; ?>
				</span>
			</div>
		<?php endif; ?>

	</div>

</section>
