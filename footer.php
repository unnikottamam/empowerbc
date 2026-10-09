<?php
/**
 * Site footer
 *
 * Social links, contact info, and footer content are pulled from the
 * ACF "Site Settings" options page.
 *
 * @package empower
 */

// ── ACF option helpers ─────────────────────────────────────────────────────────
$social_links     = function_exists( 'get_field' ) ? ( get_field( 'social_links',    'option' ) ?: [] ) : [];
$contact_email    = function_exists( 'get_field' ) ? get_field( 'contact_email',   'option' ) : '';
$contact_phone    = function_exists( 'get_field' ) ? get_field( 'contact_phone',   'option' ) : '';
$contact_address  = function_exists( 'get_field' ) ? get_field( 'contact_address', 'option' ) : '';
$contact_map      = function_exists( 'get_field' ) ? get_field( 'contact_map',     'option' ) : '';
$footer_content   = function_exists( 'get_field' ) ? get_field( 'footer_content',  'option' ) : '';
$show_crafted_by  = function_exists( 'get_field' ) ? get_field( 'show_crafted_by',  'option' ) : false;
$crafted_by_text  = function_exists( 'get_field' ) ? get_field( 'crafted_by_text',  'option' ) : '';
$crafted_by_url   = function_exists( 'get_field' ) ? get_field( 'crafted_by_url',   'option' ) : '';
?>

<footer id="site-footer" class="bg-dark text-white">

    <div class="container-site py-14 lg:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12">

            <div class="sm:col-span-2 lg:col-span-2">

                <?php
                $footer_logo_url = get_theme_mod('footer_logo');
                if (!$footer_logo_url && has_custom_logo()) {
                    $logo_id = get_theme_mod('custom_logo');
                    $logo_src = $logo_id ? wp_get_attachment_image_src($logo_id, 'full') : false;
                    $footer_logo_url = $logo_src ? $logo_src[0] : '';
                }
                ?>
                <?php if ($footer_logo_url) : ?>
                    <div class="footer-logo-wrap mb-3">
						<span class="bg-white py-1.5 px-3 rounded-lg inline-block">
							<img src="<?php echo esc_url($footer_logo_url); ?>"
                                 alt="<?php echo esc_attr(get_bloginfo('name')); ?>"
                                 class="footer-logo-img">
						</span>
                    </div>
                <?php endif; ?>

                <?php if ($footer_content) : ?>
                    <div class="footer-brand-content text-sm text-white/70 leading-relaxed mb-3 max-w-xs">
                        <?php echo wp_kses_post($footer_content); ?>
                    </div>
                <?php else : ?>
                    <?php $tagline = get_bloginfo('description', 'display'); ?>
                    <?php if ($tagline) : ?>
                        <p class="text-sm text-white/70 leading-relaxed mb-3 max-w-xs">
                            <?php echo esc_html($tagline); ?>
                        </p>
                    <?php endif; ?>
                <?php endif; ?>


            </div>

            <div>
                <h3 class="footer-heading"><?php esc_html_e('Quick Links', 'empower'); ?></h3>
                <?php
                wp_nav_menu([
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'space-y-2.5',
                        'depth'          => 1,
                        'fallback_cb'    => false,
                        'walker'         => new EMPOWER_Walker_Footer(),
                ]);
                ?>
            </div>

            <div>
                <h3 class="footer-heading"><?php esc_html_e('Contact Us', 'empower'); ?></h3>
                <ul class="space-y-3">

                    <?php if ($contact_email) : ?>
                        <li class="flex items-center gap-3 text-sm text-white/70">
                            <?php echo empower_icon('mail', 'w-4 h-4 flex-shrink-0 footer-contact-icon', 'aria-hidden="true"'); ?>
                            <a href="mailto:<?php echo esc_attr($contact_email); ?>"
                               class="hover:text-white transition-colors duration-150">
                                <?php echo esc_html($contact_email); ?>
                            </a>
                        </li>
                        <li class="flex items-center pt-1 pb-1">
                            <?php get_template_part('template-parts/social-links'); ?>
                        </li>
                    <?php endif; ?>

                    <?php if ($contact_address) : ?>
                        <li class="flex items-start gap-3 text-sm text-white/70">
                            <?php echo empower_icon('map-pin', 'w-4 h-4 mt-0.5 flex-shrink-0 footer-contact-icon', 'aria-hidden="true"'); ?>
                            <span><?php echo nl2br(esc_html($contact_address)); ?></span>
                        </li>
                    <?php endif; ?>

                    <?php if ($contact_phone) : ?>
                        <li class="flex items-center gap-3 text-sm text-white/70">
                            <?php echo empower_icon('phone', 'w-4 h-4 flex-shrink-0 footer-contact-icon', 'aria-hidden="true"'); ?>
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $contact_phone)); ?>"
                               class="hover:text-white transition-colors duration-150">
                                <?php echo esc_html($contact_phone); ?>
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </div>

	<!-- Copyright bar — darker background -->
	<div class="footer-copyright-bar">
		<div class="container-site py-5 flex flex-col lg:flex-row items-center justify-between gap-3">
			<p>
				<?php
				printf(
					/* translators: %1$s = year, %2$s = site name */
					esc_html__( '© %1$s %2$s. All rights reserved.', 'empower' ),
					esc_html( date_i18n( 'Y' ) ),
					esc_html( get_bloginfo( 'name' ) )
				);
				?>
			</p>
			<div class="flex items-center gap-5">
				<a href="<?php echo esc_url( home_url( '/privacy-policy' ) ); ?>"
				   class="hover:text-white transition-colors duration-150">
					<?php esc_html_e( 'Privacy Policy', 'empower' ); ?>
				</a>
				<?php if ( $show_crafted_by && $crafted_by_text ) : ?>
					<span class="footer-crafted-by">
						<?php esc_html_e( 'Crafted by', 'empower' ); ?>
						<?php if ( $crafted_by_url ) : ?>
							<a href="<?php echo esc_url( $crafted_by_url ); ?>"
							   target="_blank"
							   rel="noopener noreferrer"
							   class="footer-crafted-by__link">
								<?php echo esc_html( $crafted_by_text ); ?>
							</a>
						<?php else : ?>
							<span class="footer-crafted-by__link"><?php echo esc_html( $crafted_by_text ); ?></span>
						<?php endif; ?>
					</span>
				<?php endif; ?>
			</div>
		</div>
	</div>

</footer>

<?php wp_footer(); ?>

</body>
</html>
