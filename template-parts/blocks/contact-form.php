<?php
/**
 * Block template: Contact Form
 *
 * Renders a contact form with first name, last name, email, phone, and message
 * fields. All fields are required. Form submission handling is added separately.
 *
 * @var array    $block      ACF block data.
 * @var bool     $is_preview Whether this is an editor preview render.
 * @var int|null $post_id    Post ID.
 *
 * @package empower
 */

$heading      = get_field( 'heading' );
$heading_pos  = get_field( 'heading_position' ) ?: 'left';
$submit_label = trim( get_field( 'submit_label' ) ?: '' ) ?: __( 'Send Message', 'empower' );
$attrs        = empower_block_section_attrs();

// ── Section wrapper ───────────────────────────────────────────────────────────
$section_class = trim( 'empower-block relative ' . $attrs['class'] );
$section_style = $attrs['style'] ? ' style="' . esc_attr( $attrs['style'] ) . '"' : '';
$raw_id        = $attrs['block_id']      ?: ( $block['anchor']    ?? '' );
$raw_class     = $attrs['block_classes'] ?: ( $block['className'] ?? '' );
$block_id      = $raw_id    ? ' id="' . esc_attr( $raw_id ) . '"' : '';
$block_class   = $raw_class ? ' ' . esc_attr( $raw_class )        : '';

// ── Heading alignment ─────────────────────────────────────────────────────────
$heading_pos_classes = [
	'left'   => 'mr-auto text-left',
	'centre' => 'mx-auto text-center',
	'right'  => 'ml-auto text-right',
];
$heading_class = $heading_pos_classes[ $heading_pos ] ?? $heading_pos_classes['left'];
?>

<section class="<?php echo esc_attr( $section_class . $block_class ); ?>"<?php echo $block_id . $section_style; ?>>

	<?php if ( $attrs['overlay'] ) : ?>
		<div class="absolute inset-0 pointer-events-none"
		     style="background-color:<?php echo esc_attr( $attrs['overlay_color'] ); ?>; opacity:<?php echo esc_attr( $attrs['overlay'] ); ?>;"
		     aria-hidden="true"></div>
	<?php endif; ?>

	<?php echo empower_section_bg_caption( $attrs ); ?>

	<div class="container-site relative z-10">

		<?php if ( $heading ) : ?>
			<div class="block-content contact-form-heading <?php echo esc_attr( $heading_class ); ?>">
				<?php echo wp_kses_post( $heading ); ?>
			</div>
		<?php endif; ?>

		<div class="contact-form-wrap">
			<form
				class="contact-form"
				id="empower-contact-form"
				novalidate
				<?php if ( $is_preview ) : ?>aria-hidden="true"<?php endif; ?>
			>

				<?php if ( $is_preview ) : ?>
					<p class="empower-block-empty-state">
						<?php esc_html_e( 'Contact Form — preview of form layout.', 'empower' ); ?>
					</p>
				<?php endif; ?>

				<!-- Row: First name + Last name -->
				<div class="contact-form-row">
					<div class="contact-form-field">
						<label for="cf-first-name" class="form-label">
							<?php esc_html_e( 'First Name', 'empower' ); ?>
							<span class="contact-form-required" aria-hidden="true">*</span>
						</label>
						<input
							type="text"
							id="cf-first-name"
							name="first_name"
							class="form-input"
							required
							autocomplete="given-name"
							placeholder="<?php esc_attr_e( 'John', 'empower' ); ?>"
						>
					</div>

					<div class="contact-form-field">
						<label for="cf-last-name" class="form-label">
							<?php esc_html_e( 'Last Name', 'empower' ); ?>
							<span class="contact-form-required" aria-hidden="true">*</span>
						</label>
						<input
							type="text"
							id="cf-last-name"
							name="last_name"
							class="form-input"
							required
							autocomplete="family-name"
							placeholder="<?php esc_attr_e( 'Smith', 'empower' ); ?>"
						>
					</div>
				</div>

				<!-- Row: Email + Phone -->
				<div class="contact-form-row">
					<div class="contact-form-field">
						<label for="cf-email" class="form-label">
							<?php esc_html_e( 'Email Address', 'empower' ); ?>
							<span class="contact-form-required" aria-hidden="true">*</span>
						</label>
						<input
							type="email"
							id="cf-email"
							name="email"
							class="form-input"
							required
							autocomplete="email"
							placeholder="<?php esc_attr_e( 'you@example.com', 'empower' ); ?>"
						>
					</div>

					<div class="contact-form-field">
						<label for="cf-phone" class="form-label">
							<?php esc_html_e( 'Contact Number', 'empower' ); ?>
							<span class="contact-form-required" aria-hidden="true">*</span>
						</label>
						<input
							type="tel"
							id="cf-phone"
							name="phone"
							class="form-input"
							required
							autocomplete="tel"
							placeholder="<?php esc_attr_e( '+1 (555) 000-0000', 'empower' ); ?>"
						>
					</div>
				</div>

				<!-- Message -->
				<div class="contact-form-field">
					<label for="cf-message" class="form-label">
						<?php esc_html_e( 'Message', 'empower' ); ?>
						<span class="contact-form-required" aria-hidden="true">*</span>
					</label>
					<textarea
						id="cf-message"
						name="message"
						class="form-input form-textarea contact-form-message"
						required
						rows="6"
						placeholder="<?php esc_attr_e( 'How can we help you?', 'empower' ); ?>"
					></textarea>
				</div>

				<!-- Submit -->
				<div class="contact-form-footer">
					<p class="contact-form-note">
						<?php esc_html_e( 'Fields marked with * are required.', 'empower' ); ?>
					</p>
					<button type="submit" class="btn btn-primary btn-lg contact-form-submit">
						<?php echo empower_icon( 'send', 'w-4 h-4' ); ?>
						<?php echo esc_html( $submit_label ); ?>
					</button>
				</div>

			</form>
		</div>

	</div>
</section>
