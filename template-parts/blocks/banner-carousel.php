<?php
/**
 * Block template: Banner Carousel
 *
 * Full-width banner slider powered by Splide.js.
 *
 * @package empower
 */

$items    = get_field( 'banner_items' ) ?: [];
$autoplay = get_field( 'autoplay' )     ? 'true' : 'false';
$interval = absint( get_field( 'autoplay_interval' ) ?: 5000 );
$arrows   = get_field( 'show_arrows' )  ? 'true' : 'false';
$dots     = get_field( 'show_dots' )    ? 'true' : 'false';
$attrs    = empower_block_section_attrs();

$overlay_map = [
	'light'      => '0.2',
	'medium'     => '0.4',
	'dark'       => '0.6',
	'extra_dark' => '0.72',
];

$section_class = trim( 'empower-block text-xl ' . $attrs['class'] );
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

	<?php if ( ! empty( $items ) ) : ?>

		<div class="empower-carousel splide"
		     role="region"
		     aria-label="<?php esc_attr_e( 'Banner carousel', 'empower' ); ?>"
		     data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
		     data-interval="<?php echo esc_attr( $interval ); ?>"
		     data-arrows="<?php echo esc_attr( $arrows ); ?>"
		     data-dots="<?php echo esc_attr( $dots ); ?>">

			<div class="splide__track">
				<ul class="splide__list">

					<?php
					$first = true;
					foreach ( $items as $item ) :
						$bg_field      = $item['slide_bg'] ?? null;
						$bg            = is_array( $bg_field ) ? ( $bg_field['url']     ?? '' ) : ( $bg_field ?: '' );
						$slide_caption = is_array( $bg_field ) ? ( $bg_field['caption'] ?? '' ) : '';
						$overlay_key   = $item['slide_overlay'] ?? 'dark';
						$opacity       = $overlay_map[ $overlay_key ] ?? '0.6';
						$content_scrim = $item['content_scrim'] ?? 'none';
						$content       = $item['slide_content'] ?? '';
						$ctas          = $item['cta_buttons']   ?? [];
						$has_content   = $content || ! empty( $ctas );
					?>
					<li class="splide__slide">
						<div class="slide-frame">

							<?php if ( $bg ) : ?>
								<div class="slide-media">
									<img
										src="<?php echo esc_url( $bg ); ?>"
										alt=""
										role="presentation"
										<?php echo $first ? '' : 'loading="lazy"'; ?>
									/>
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
												   class="<?php echo esc_attr( $type ); ?> btn-xl px-8 rounded-full">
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
					</li>
					<?php
					$first = false;
					endforeach;
					?>

				</ul>
			</div>

			<div class="splide__arrows">
				<button class="splide__arrow splide__arrow--prev" type="button" aria-label="<?php esc_attr_e( 'Previous slide', 'empower' ); ?>">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
				</button>
				<button class="splide__arrow splide__arrow--next" type="button" aria-label="<?php esc_attr_e( 'Next slide', 'empower' ); ?>">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
				</button>
			</div>

			<ul class="splide__pagination"></ul>
		</div>

	<?php elseif ( $is_preview ) : ?>

		<div class="empower-block-empty-state" style="min-height:300px;">
			<p><?php esc_html_e( 'Banner Carousel — add slides to get started.', 'empower' ); ?></p>
		</div>

	<?php endif; ?>

</section>
