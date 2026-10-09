<?php
/**
 * 404 — Page not found
 *
 * @package empower
 */

get_header('section');
?>

<main id="primary" class="site-main">
	<div class="error-404-wrap">
		<div class="container-site">
			<div class="error-404-inner">

				<!-- Large decorative number -->
				<div class="error-404-code" aria-hidden="true">404</div>

				<!-- Icon -->
				<div class="error-404-icon">
					<?php echo empower_icon( 'compass', 'w-14 h-14' ); ?>
				</div>

				<h1 class="error-404-title">
					<?php esc_html_e( 'Page not found', 'empower' ); ?>
				</h1>

				<p class="error-404-desc">
					<?php esc_html_e( "The page you're looking for doesn't exist or may have been moved. Let's get you back on track.", 'empower' ); ?>
				</p>

				<div class="error-404-actions">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-lg">
						<?php echo empower_icon( 'home', 'w-4 h-4' ); ?>
						<?php esc_html_e( 'Back to Home', 'empower' ); ?>
					</a>
					<?php
					$contact_page = get_page_by_path( 'contact' );
					if ( $contact_page ) : ?>
						<a href="<?php echo esc_url( get_permalink( $contact_page ) ); ?>" class="btn btn-outline btn-lg">
							<?php echo empower_icon( 'mail', 'w-4 h-4' ); ?>
							<?php esc_html_e( 'Contact Us', 'empower' ); ?>
						</a>
					<?php endif; ?>
				</div>

			</div>
		</div>
	</div>
</main>

<?php
get_footer('section');
