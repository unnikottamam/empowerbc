<?php
/**
 * Block template: Contact Info
 *
 * Displays contact details (email, phone, address) on the left and a Google
 * Maps embed on the right. Values are pulled from ACF Site Settings options.
 *
 * @var array    $block      ACF block data.
 * @var bool     $is_preview Whether this is an editor preview render.
 * @var int|null $post_id    Post ID.
 *
 * @package empower
 */

$heading     = get_field( 'heading' );
$heading_pos = get_field( 'heading_position' ) ?: 'left';
$attrs       = empower_block_section_attrs();

// ── Options data ──────────────────────────────────────────────────────────────
$email   = get_field( 'contact_email',   'option' );
$phone   = get_field( 'contact_phone',   'option' );
$address = get_field( 'contact_address', 'option' );
$map     = get_field( 'contact_map',     'option' );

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
			<div class="block-content cinfo-heading <?php echo esc_attr( $heading_class ); ?>">
				<?php echo wp_kses_post( $heading ); ?>
			</div>
		<?php endif; ?>

		<div class="cinfo-wrap">

			<!-- Left: contact details -->
			<div class="cinfo-details">

				<?php if ( $is_preview && ! $email && ! $phone && ! $address ) : ?>
					<p class="empower-block-empty-state">
						<?php esc_html_e( 'Contact Info — add details in Site Settings → Contact Information.', 'empower' ); ?>
					</p>
				<?php endif; ?>

				<?php if ( $email ) : ?>
					<div class="cinfo-item">
						<div class="cinfo-item-icon">
							<?php echo empower_icon( 'mail', 'w-5 h-5' ); ?>
						</div>
						<div class="cinfo-item-body">
							<span class="cinfo-item-label"><?php esc_html_e( 'Email', 'empower' ); ?></span>
							<a href="mailto:<?php echo esc_attr( $email ); ?>" class="cinfo-item-value cinfo-item-link">
								<?php echo esc_html( $email ); ?>
							</a>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $phone ) : ?>
					<div class="cinfo-item">
						<div class="cinfo-item-icon">
							<?php echo empower_icon( 'phone', 'w-5 h-5' ); ?>
						</div>
						<div class="cinfo-item-body">
							<span class="cinfo-item-label"><?php esc_html_e( 'Phone', 'empower' ); ?></span>
							<a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ); ?>" class="cinfo-item-value cinfo-item-link">
								<?php echo esc_html( $phone ); ?>
							</a>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $address ) : ?>
					<div class="cinfo-item">
						<div class="cinfo-item-icon">
							<?php echo empower_icon( 'map-pin', 'w-5 h-5' ); ?>
						</div>
						<div class="cinfo-item-body">
							<span class="cinfo-item-label"><?php esc_html_e( 'Address', 'empower' ); ?></span>
							<address class="cinfo-item-value cinfo-item-address">
								<?php echo nl2br( esc_html( $address ) ); ?>
							</address>
						</div>
					</div>
				<?php endif; ?>

			</div>

			<!-- Right: map embed -->
			<div class="cinfo-map">
				<?php if ( $map ) : ?>
					<div class="cinfo-map-inner">
						<?php
						// Strip any attributes that could be dangerous while keeping the iframe.
						$allowed = [
							'iframe' => [
								'src'             => true,
								'width'           => true,
								'height'          => true,
								'style'           => true,
								'frameborder'     => true,
								'allowfullscreen' => true,
								'loading'         => true,
								'referrerpolicy'  => true,
								'title'           => true,
							],
						];
						echo wp_kses( $map, $allowed );
						?>
					</div>
				<?php elseif ( $is_preview ) : ?>
					<div class="cinfo-map-placeholder">
						<?php echo empower_icon( 'map-pin', 'w-8 h-8' ); ?>
						<p><?php esc_html_e( 'Map — paste an iframe embed in Site Settings → Contact Information.', 'empower' ); ?></p>
					</div>
				<?php endif; ?>
			</div>

		</div>

	</div>
</section>
