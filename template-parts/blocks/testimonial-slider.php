<?php
/**
 * Block template: Testimonial Slider
 *
 * Renders a responsive carousel of testimonials from the 'testimonial' CPT.
 *
 * @package empower
 */

$count    = get_field( 'testimonial_count' ) ?: 6;
$autoplay = get_field( 'ts_autoplay' )     ? 'true' : 'false';
$interval = absint( get_field( 'ts_autoplay_interval' ) ?: 5000 );
$arrows   = get_field( 'ts_show_arrows' )  ? 'true' : 'false';
$dots     = get_field( 'ts_show_dots' )    ? 'true' : 'false';
$per_page = absint( get_field( 'ts_per_page' )    ?: 3 );

// Heading fields (standardized)
$heading       = get_field( 'heading' )            ?: get_field( 'title_content' );
$heading_pos   = get_field( 'heading_position' )   ?: get_field( 'title_position' )   ?: 'left';
$heading_align = get_field( 'heading_text_align' ) ?: get_field( 'title_text_align' ) ?: 'left';
$heading_width = get_field( 'heading_width' )      ?: get_field( 'title_width' )      ?: 'default';

$attrs = empower_block_section_attrs();

// Class & ID logic
$section_class = trim( 'empower-block testimonial-slider ' . $attrs['class'] );
$section_style = $attrs['style'] ? ' style="' . esc_attr( $attrs['style'] ) . '"' : '';
$raw_id        = $attrs['block_id'] ?: ( $block['anchor']    ?? '' );
$raw_class     = $attrs['block_classes'] ?: ( $block['className'] ?? '' );
$block_id      = $raw_id    ? ' id="' . esc_attr( $raw_id ) . '"' : '';
$block_class   = $raw_class ? ' ' . esc_attr( $raw_class ) : '';

// Heading position classes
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
$heading_class = trim( "testimonial-slider-heading {$h_pos_class} {$h_width_class} {$h_align_class}" );

// Query testimonials
$testimonials_query = new WP_Query( [
	'post_type'      => 'testimonial',
	'posts_per_page' => $count,
	'orderby'        => 'date',
	'order'          => 'DESC',
] );

?>

<section class="<?php echo esc_attr( $section_class . $block_class ); ?>"<?php echo $block_id . $section_style; ?>>

	<div class="container-site relative z-10">
		<?php if ( $heading ) : ?>
			<div class="block-heading mb-12 lg:mb-16 <?php echo esc_attr( $heading_class ); ?>">
				<?php echo wp_kses_post( $heading ); ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( $testimonials_query->have_posts() ) : ?>

		<div class="empower-carousel splide"
			 role="region"
			 aria-label="<?php esc_attr_e( 'Testimonials', 'empower' ); ?>"
			 data-autoplay="<?php echo esc_attr( $autoplay ); ?>"
			 data-interval="<?php echo esc_attr( $interval ); ?>"
			 data-arrows="<?php echo esc_attr( $arrows ); ?>"
			 data-dots="<?php echo esc_attr( $dots ); ?>"
			 data-per-page="<?php echo esc_attr( $per_page ); ?>"
			 data-gap="2.5rem"
			 data-focus="center"
			 data-post-count="<?php echo esc_attr( $testimonials_query->found_posts ); ?>">

			<div class="container-site">
				<div class="splide__track">
					<ul class="splide__list">

						<?php while ( $testimonials_query->have_posts() ) : $testimonials_query->the_post(); 
							$post_id   = get_the_ID();
							$name      = get_field( 'testimonial_by', $post_id ) ?: get_the_title();
							$subtitle  = get_field( 'testimonial_sub_title', $post_id );
							$content   = get_field( 'testimonial_content', $post_id );
							$image     = get_field( 'testimonial_image', $post_id );
						?>
						<li class="splide__slide h-auto">
							<div class="testimonial-card h-full flex flex-col items-center text-center p-8 rounded-2xl bg-white/50 backdrop-blur-sm border border-black/5 hover:border-primary/20 transition-all duration-300">
								
								<div class="testimonial-quote-icon mb-6 opacity-20">
									<svg width="32" height="24" viewBox="0 0 40 30" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
										<path d="M11.4286 0C5.12245 0 0 5.12245 0 11.4286C0 17.7347 5.12245 22.8571 11.4286 22.8571H14.2857C14.2857 26.8163 11.102 30 7.14286 30V30H11.4286C16.9388 30 21.4286 25.5102 21.4286 20V11.4286C21.4286 5.12245 16.3061 0 10 0H11.4286ZM30 0C23.6939 0 18.5714 5.12245 18.5714 11.4286C18.5714 17.7347 23.6939 22.8571 30 22.8571H32.8571C32.8571 26.8163 29.6735 30 25.7143 30V30H30C35.5102 30 40 25.5102 40 20V11.4286C40 5.12245 34.8776 0 28.5714 0H30Z"/>
									</svg>
								</div>

								<?php if ( $content ) : ?>
									<div class="testimonial-body text-base lg:text-lg italic leading-relaxed mb-8 flex-grow">
										<?php echo wp_kses_post( $content ); ?>
									</div>
								<?php endif; ?>

								<div class="testimonial-footer flex flex-col items-center gap-3 mt-auto">
									<?php 
									if ( ! empty( $image ) ) : 
										$image_url = '';
										if ( is_array( $image ) ) {
											$image_url = $image['sizes']['thumbnail'] ?? $image['url'];
										} else {
											$image_url = wp_get_attachment_image_url( $image, 'thumbnail' );
										}
										
										if ( $image_url ) :
									?>
										<div class="testimonial-avatar w-16 h-16 rounded-full overflow-hidden flex-shrink-0 mb-1">
											<img src="<?php echo esc_url( $image_url ); ?>" 
												 alt="<?php echo esc_attr( $name ); ?>" 
												 class="w-full h-full object-cover">
										</div>
									<?php else : ?>
										<div class="testimonial-avatar w-16 h-16 rounded-full overflow-hidden flex-shrink-0 mb-1 flex items-center justify-center bg-primary/10 text-primary">
											<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
										</div>
									<?php 
										endif;
									endif; 
									?>
									<div class="testimonial-meta">
										<h4 class="text-base font-bold text-black m-0 leading-tight"><?php echo esc_html( $name ); ?></h4>
										<?php if ( $subtitle ) : ?>
											<p class="text-sm text-black/60 m-0 mt-1"><?php echo esc_html( $subtitle ); ?></p>
										<?php endif; ?>
									</div>
								</div>

							</div>
						</li>
						<?php endwhile; wp_reset_postdata(); ?>

					</ul>
				</div>

				<ul class="splide__pagination mt-10 md:mt-12"></ul>
			</div>

			<div class="splide__arrows">
				<button class="splide__arrow splide__arrow--prev" type="button" aria-label="<?php esc_attr_e( 'Previous slide', 'empower' ); ?>">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
				</button>
				<button class="splide__arrow splide__arrow--next" type="button" aria-label="<?php esc_attr_e( 'Next slide', 'empower' ); ?>">
					<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
				</button>
			</div>

		</div>

	<?php elseif ( $is_preview ) : ?>

		<div class="container-site">
			<div class="empower-block-empty-state" style="min-height:200px;">
				<p><?php esc_html_e( 'Testimonial Slider — no testimonials found. Please create some Testimonial posts.', 'empower' ); ?></p>
			</div>
		</div>

	<?php endif; ?>


</section>
