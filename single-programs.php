<?php
/**
 * Single: programs
 *
 * A modern service/program page:
 *  - Hero with program tag, title and featured/ACF image
 *  - Program content
 *  - A prominent registration form (AJAX via .org-ajax-form)
 *
 * @package empower
 */

get_header( 'section' );

while ( have_posts() ) :
	the_post();

	$post_id = get_the_ID();

	// ── ACF + core fields ──────────────────────────────────────────────────────
	$tag       = get_field( 'program_tag', $post_id );
	$body       = get_field( 'program_content', $post_id );
	$acf_img    = get_field( 'program_image', $post_id );
	$is_weekly  = (bool) get_field( 'program_is_weekly', $post_id );

	// Registration toggle — defaults to OPEN when the field has never been set.
	$reg_raw     = get_field( 'program_registration_enabled', $post_id );
	$reg_enabled = ( '' === $reg_raw || null === $reg_raw ) ? true : (bool) $reg_raw;

	// Weekly session day is set per program in the back end (default Thursday);
	// the visitor does not choose a date. The displayed week is derived from the
	// UPCOMING session date so it stays consistent with what gets registered.
	$weekly_dow     = min( 7, max( 1, (int) ( get_field( 'program_weekly_day', $post_id ) ?: 4 ) ) );
	$weekly_dt      = new DateTime( empower_weekly_session_date( $weekly_dow ) );
	$weekly_dayname = $weekly_dt->format( 'l' );          // e.g. "Thursday"
	$weekly_session = $weekly_dt->format( 'l, M j, Y' );  // e.g. "Thursday, Oct 15, 2026"
	$iso_week_num   = (int) $weekly_dt->format( 'W' );    // ISO week of the session
	$iso_week_year  = (int) $weekly_dt->format( 'o' );

	// Session time (back-end set, default 5:00 pm – 8:00 pm).
	$t_start             = get_field( 'program_weekly_start_time', $post_id ) ?: '5:00 pm';
	$t_end               = get_field( 'program_weekly_end_time', $post_id ) ?: '8:00 pm';
	$weekly_time         = $t_start . ' – ' . $t_end;
	$weekly_session_full = $weekly_session . ' · ' . $weekly_time;

	// Session location (shared by the hero + registration note).
	$grocery_addr = function_exists( 'get_field' ) ? get_field( 'grocery_donation_address', 'option' ) : '';

	// Hero image: prefer the featured image, fall back to the ACF image.
	$hero_url = '';
	$hero_alt = get_the_title();
	if ( has_post_thumbnail( $post_id ) ) {
		$hero_url = get_the_post_thumbnail_url( $post_id, 'full' );
	} elseif ( is_array( $acf_img ) && ! empty( $acf_img['url'] ) ) {
		$hero_url = $acf_img['url'];
		$hero_alt = $acf_img['alt'] ?: get_the_title();
	}
?>

<main id="primary" class="site-main program-single">

	<!-- ── Hero ────────────────────────────────────────────────────────────── -->
	<section class="program-hero<?php echo $hero_url ? ' program-hero--has-image' : ''; ?>">
		<div class="org-container">
			<div class="program-hero-grid">
				<div class="program-hero-body">
					<a href="<?php echo esc_url( home_url( '/programs/' ) ); ?>" class="program-back-link">
						<?php echo empower_icon( 'arrow-left' ); ?>
						<?php esc_html_e( 'All Programs', 'empower' ); ?>
					</a>
					<?php if ( $tag ) : ?>
						<span class="org-tag program-hero-tag"><?php echo esc_html( $tag ); ?></span>
					<?php endif; ?>
					<h1 class="program-hero-title"><?php the_title(); ?></h1>
					<?php if ( $is_weekly && $reg_enabled ) : ?>
						<div class="program-week-highlight">
							<span class="program-week-highlight__num"><?php echo esc_html( sprintf( __( 'Week %1$d · %2$d', 'empower' ), $iso_week_num, $iso_week_year ) ); ?></span>
							<span class="program-week-highlight__meta">
								<?php echo empower_icon( 'calendar' ); ?>
								<?php echo esc_html( sprintf( __( 'Next session: %s', 'empower' ), $weekly_session_full ) ); ?>
							</span>
							<?php if ( $grocery_addr ) : ?>
								<span class="program-week-highlight__meta">
									<?php echo empower_icon( 'map-pin' ); ?>
									<?php echo esc_html( $grocery_addr ); ?>
								</span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					<?php if ( $reg_enabled ) : ?>
						<p class="program-hero-cta">
							<a href="#program-register" class="org-btn org-btn-primary">
								<?php esc_html_e( 'Register now', 'empower' ); ?>
								<?php echo empower_icon( 'arrow-right', 'w-4 h-4' ); ?>
							</a>
						</p>
					<?php else : ?>
						<p class="program-hero-meta program-registration-closed-note">
							<?php echo empower_icon( 'lock' ); ?>
							<?php esc_html_e( 'Registration is currently closed for this program.', 'empower' ); ?>
						</p>
					<?php endif; ?>
				</div>
				<?php if ( $hero_url ) : ?>
					<div class="program-hero-media">
						<img src="<?php echo esc_url( $hero_url ); ?>" alt="<?php echo esc_attr( $hero_alt ); ?>" loading="eager">
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- ── Content ─────────────────────────────────────────────────────────── -->
	<?php if ( $body || get_the_content() ) : ?>
		<section class="program-content org-section-padding">
			<div class="org-container">
				<div class="program-content-inner">
					<?php
					if ( get_the_content() ) {
						the_content();
					}
					if ( $body ) {
						echo '<div class="program-content-intro">' . wp_kses_post( wpautop( $body ) ) . '</div>';
					}
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- ── Registration ───────────────────────────────────────────────────── -->
	<section id="program-register" class="program-register org-section-padding org-bg-light">
		<div class="org-container">
			<?php if ( $reg_enabled ) : ?>
			<div class="org-section-title">
				<div class="org-program-badge">
					<?php echo empower_icon( 'file-text' ); ?>
					<?php esc_html_e( 'Join this program', 'empower' ); ?>
				</div>
				<h2><?php esc_html_e( 'Register your interest', 'empower' ); ?></h2>
				<p><?php esc_html_e( 'Fill out the form below and our team will get in touch to confirm your spot.', 'empower' ); ?></p>
			</div>

			<div class="org-form-container program-register-form">
				<form action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" method="POST" class="org-ajax-form">
					<input type="hidden" name="action" value="empower_program_register">
					<input type="hidden" name="program_id" value="<?php echo esc_attr( $post_id ); ?>">
					<!-- Time-trap — server render time; submissions faster than 3s are rejected -->
					<input type="hidden" name="_ts" value="<?php echo esc_attr( time() ); ?>">
					<?php wp_nonce_field( 'empower_program_register_nonce', 'nonce' ); ?>

					<!-- Honeypot — hidden from humans -->
					<div class="org-hp" aria-hidden="true" style="position:absolute;left:-9999px;top:-9999px;" tabindex="-1">
						<label for="program-hp"><?php esc_html_e( 'Leave this field empty', 'empower' ); ?></label>
						<input type="text" id="program-hp" name="_hp" tabindex="-1" autocomplete="off">
					</div>

					<div class="org-form-grid">
						<div class="org-form-group">
							<label for="program-firstname"><?php esc_html_e( 'First Name', 'empower' ); ?> *</label>
							<input type="text" id="program-firstname" name="first_name" required placeholder="<?php esc_attr_e( 'John', 'empower' ); ?>">
						</div>
						<div class="org-form-group">
							<label for="program-lastname"><?php esc_html_e( 'Last Name', 'empower' ); ?> *</label>
							<input type="text" id="program-lastname" name="last_name" required placeholder="<?php esc_attr_e( 'Doe', 'empower' ); ?>">
						</div>
					</div>

					<div class="org-form-grid">
						<div class="org-form-group">
							<label for="program-email"><?php esc_html_e( 'Email Address', 'empower' ); ?> *</label>
							<input type="email" id="program-email" name="email" required placeholder="john@example.com">
						</div>
						<div class="org-form-group">
							<label for="program-phone"><?php esc_html_e( 'Phone Number', 'empower' ); ?> *</label>
							<input type="tel" id="program-phone" name="phone" required placeholder="(123) 456-7890">
						</div>
					</div>

					<?php if ( $is_weekly ) : ?>
						<div class="program-session-note">
							<p class="program-session-note__row">
								<?php echo empower_icon( 'calendar' ); ?>
								<span>
									<?php
									printf(
										/* translators: %s: session date & time */
										esc_html__( 'You are registering for the next session on %s.', 'empower' ),
										'<strong>' . esc_html( $weekly_session_full ) . '</strong>'
									);
									?>
								</span>
							</p>
							<?php if ( $grocery_addr ) : ?>
							<p class="program-session-note__row">
								<?php echo empower_icon( 'map-pin' ); ?>
								<span>
									<?php
									printf(
										/* translators: %s: session location / address */
										esc_html__( 'Location: %s', 'empower' ),
										'<strong>' . nl2br( esc_html( $grocery_addr ) ) . '</strong>'
									);
									?>
								</span>
							</p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<div class="org-form-group">
						<label for="program-message"><?php esc_html_e( 'Message / Notes', 'empower' ); ?> (<?php esc_html_e( 'Optional', 'empower' ); ?>)</label>
						<textarea id="program-message" name="message" rows="4" placeholder="<?php esc_attr_e( 'Anything you would like us to know?', 'empower' ); ?>"></textarea>
					</div>

					<div class="org-form-submit-right">
						<button type="submit" class="org-btn org-btn-primary org-btn-submit-full"><?php esc_html_e( 'Submit Registration', 'empower' ); ?></button>
					</div>
				</form>
			</div>
			<?php else : ?>
			<div class="program-register-closed">
				<?php echo empower_icon( 'lock' ); ?>
				<h2><?php esc_html_e( 'Registration is currently closed', 'empower' ); ?></h2>
				<p><?php esc_html_e( 'This program is not accepting registrations right now. Please check back soon or get in touch for details.', 'empower' ); ?></p>
			</div>
			<?php endif; ?>
		</div>
	</section>

</main>

<?php
endwhile;

get_footer( 'section' );
