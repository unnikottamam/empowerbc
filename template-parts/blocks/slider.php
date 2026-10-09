<?php
/**
 * Section: Hero Slider
 *
 * Slides come from the "Hero Slider" repeater under wp-admin → Site Settings.
 *
 * @package empower
 */

$slides = function_exists( 'get_field' ) ? get_field( 'slider_slides', 'option' ) : [];

/** Resolve a stored URL: site-relative ("/programs") → home_url(), else as-is. */
$resolve_url = static function ( $url ) {
	$url = trim( (string) $url );
	if ( $url === '' ) {
		return '#';
	}
	return ( $url[0] === '/' ) ? home_url( $url ) : $url;
};

if ( $slides ) : ?>
        <!-- Hero Slider Section -->
        <section class="org-slider-section empower-carousel splide" data-per-page="1" data-gap="0" data-dots="false">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php foreach ( $slides as $slide ) :
                        $img = is_array( $slide['slide_image'] ) ? ( $slide['slide_image']['url'] ?? '' ) : '';
                    ?>
                    <li class="splide__slide">
                        <div class="org-hero-slide org-parallax-bg"<?php echo $img ? ' style="background-image: url(\'' . esc_url( $img ) . '\');"' : ''; ?>>
                            <div class="org-container">
                                <h1><?php echo esc_html( $slide['slide_title'] ); ?></h1>
                                <?php if ( ! empty( $slide['slide_text'] ) ) : ?><p class="org-lead"><?php echo esc_html( $slide['slide_text'] ); ?></p><?php endif; ?>
                                <div class="org-hero-buttons">
                                    <?php if ( ! empty( $slide['btn1_label'] ) ) : ?>
                                    <a href="<?php echo esc_url( $resolve_url( $slide['btn1_url'] ) ); ?>" class="org-btn org-btn-primary"><?php echo esc_html( $slide['btn1_label'] ); ?></a>
                                    <?php endif; ?>
                                    <?php if ( ! empty( $slide['btn2_label'] ) ) : ?>
                                    <a href="<?php echo esc_url( $resolve_url( $slide['btn2_url'] ) ); ?>" class="org-btn org-btn-outline-white"><?php echo esc_html( $slide['btn2_label'] ); ?></a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
<?php endif;
