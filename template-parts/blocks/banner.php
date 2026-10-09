<?php
/**
 * Block template: Banner
 *
 * Full-width single banner with a background <img>, optional overlay,
 * rich-text content, and CTA buttons.
 *
 * @package empower
 */

$bg_field      = get_field( 'slide_bg' );
$bg            = is_array( $bg_field ) ? ( $bg_field['url']     ?? '' ) : ( $bg_field ?: '' );
$slide_caption = is_array( $bg_field ) ? ( $bg_field['caption'] ?? '' ) : '';
$overlay_key   = get_field( 'slide_overlay' )    ?: 'dark';
$content_scrim = get_field( 'content_scrim' )    ?: 'none';
$content       = get_field( 'slide_content' );
$ctas          = get_field( 'cta_buttons' )      ?: [];
$attrs         = empower_block_section_attrs();

$overlay_map = [
	'light'      => '0.2',
	'medium'     => '0.4',
	'dark'       => '0.6',
	'extra_dark' => '0.72',
];
$opacity     = $overlay_map[ $overlay_key ] ?? '0.6';
$has_content = $content || ! empty( $ctas );

$section_class = trim( 'empower-block empower-banner relative ' . $attrs['class'] );
$section_style = $attrs['style'] ? ' style="' . esc_attr( $attrs['style'] ) . '"' : '';
$raw_id        = $attrs['block_id'] ?: ( $block['anchor'] ?? '' );
$raw_class     = $attrs['block_classes'] ?: ( $block['className'] ?? '' );
$block_id      = $raw_id    ? ' id="' . esc_attr( $raw_id ) . '"' : '';
$block_class   = $raw_class ? ' ' . esc_attr( $raw_class ) : '';
?>

<section class="<?php echo esc_attr( $section_class . $block_class ); ?>"<?php echo $block_id . $section_style; ?>>

	<?php if ( $attrs['overlay'] ) : ?>
		<div class="absolute inset-0 pointer-events-none"
		     style="background-color:<?php echo esc_attr( $attrs['overlay_color'] ); ?>; opacity:<?php echo esc_attr( $attrs['overlay'] ); ?>;"
		     aria-hidden="true"></div>
	<?php endif; ?>

	<?php if ( $bg || $has_content ) : ?>

		<div class="slide-frame">

			<?php if ( $bg ) : ?>
				<div class="slide-media">
					<img src="<?php echo esc_url( $bg ); ?>" alt="" role="presentation" />
				</div>
			<?php endif; ?>

			<?php if ( $bg && 'none' !== $overlay_key ) : ?>
				<div class="slide-overlay"
				     style="background-color:#000; opacity:<?php echo esc_attr( $opacity ); ?>;"
				     aria-hidden="true"></div>
			<?php endif; ?>

			<?php if ( $bg && 'none' !== $content_scrim ) : ?>
				<div class="slide-content-scrim" data-scrim="<?php echo esc_attr( $content_scrim ); ?>" aria-hidden="true"></div>
			<?php endif; ?>

			<?php if ( $has_content ) : ?>
				<div class="slide-content">
					<div class="container-site w-full">

						<?php if ( $content ) : ?>
							<div class="block-content <?php echo $bg ? 'text-white' : ''; ?> max-w-3xl mx-auto lg:mx-0 text-center lg:text-left">
								<?php echo wp_kses_post( $content ); ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $ctas ) ) : ?>
							<div class="flex flex-wrap gap-3 mt-8 justify-center lg:justify-start">
								<?php foreach ( $ctas as $cta ) :
									$label = $cta['cta_label'] ?? '';
									$url   = $cta['cta_url']   ?? '';
									$type  = $cta['cta_type']  ?? 'btn-primary';
									if ( ! $label || ! $url ) continue;
								?>
								<a href="<?php echo esc_url( $url ); ?>"
								   class="<?php echo esc_attr( $type ); ?> btn-lg">
									<?php echo esc_html( $label ); ?>
								</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

					</div>
				</div>
			<?php endif; ?>

			<?php if ( $bg && $slide_caption ) : ?>
				<p class="slide-caption" aria-label="<?php esc_attr_e( 'Image credit', 'empower' ); ?>">
					<span class="slide-caption-credit">Credit:</span> <?php echo esc_html( $slide_caption ); ?>
				</p>
			<?php endif; ?>

		</div>

	<?php elseif ( $is_preview ) : ?>

		<div class="empower-block-empty-state" style="min-height:280px;">
			<p><?php esc_html_e( 'Banner — add a background image or content to get started.', 'empower' ); ?></p>
		</div>

	<?php endif; ?>

</section>
