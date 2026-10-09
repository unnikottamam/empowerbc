<?php
/**
 * Empower Shortcodes
 *
 * Registers [empower_icon], [empower_divider], [empower_badge] shortcodes for use
 * inside post/page content and ACF WYSIWYG fields.
 *
 * Also registers a TinyMCE toolbar button with a GUI for inserting them,
 * and an Appearance > Shortcode Reference admin page.
 *
 * @package empower
 */

// ── [empower_icon] ───────────────────────────────────────────────────────────────

/**
 * [empower_icon name="star" size="medium" shape="circle" color="primary" align="left"]
 */
function empower_icon_shortcode( $atts ) {
	$atts = shortcode_atts( [
		'name'  => 'star',
		'size'  => 'medium',
		'shape' => 'circle',
		'color' => 'primary',
		'align' => 'left',
	], $atts, 'empower_icon' );

	$size_class = [
		'small'  => 'empower-icon-wrap--sm',
		'medium' => 'empower-icon-wrap--md',
		'large'  => 'empower-icon-wrap--lg',
	];
	$shape_class = [
		'circle'  => 'empower-icon-wrap--circle',
		'rounded' => 'empower-icon-wrap--rounded',
		'square'  => 'empower-icon-wrap--square',
	];
	$icon_sz = [
		'small'  => 'w-4 h-4',
		'medium' => 'w-6 h-6',
		'large'  => 'w-8 h-8',
	];
	$align_class = [
		'left'   => 'empower-icon-block--left',
		'center' => 'empower-icon-block--center',
		'right'  => 'empower-icon-block--right',
	];

	$wrap  = 'empower-icon-wrap ' . ( $size_class[ $atts['size'] ] ?? 'empower-icon-wrap--md' ) . ' ' . ( $shape_class[ $atts['shape'] ] ?? 'empower-icon-wrap--circle' );
	$align = $align_class[ $atts['align'] ] ?? 'empower-icon-block--left';
	$sz    = $icon_sz[ $atts['size'] ] ?? 'w-6 h-6';

	ob_start();
	?>
	<div class="empower-icon-block <?php echo esc_attr( $align ); ?>">
		<div class="<?php echo esc_attr( $wrap ); ?>" data-empower-color="<?php echo esc_attr( sanitize_key( $atts['color'] ) ); ?>">
			<?php echo empower_icon( sanitize_key( $atts['name'] ), $sz, 'aria-hidden="true"' ); ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'empower_icon', 'empower_icon_shortcode' );


// ── [empower_divider] ────────────────────────────────────────────────────────────

/**
 * [empower_divider thickness="thin" length="full" color="muted" mt="md" mb="md"]
 * [empower_divider thickness="medium" length="custom" width="400" color="primary"]
 */
function empower_divider_shortcode( $atts ) {
	$atts = shortcode_atts( [
		'thickness' => 'thin',
		'length'    => 'full',
		'width'     => '',       // px value used when length="custom"
		'color'     => 'muted',
		'mt'        => 'md',
		'mb'        => 'md',
	], $atts, 'empower_divider' );

	$allowed_colors = [ 'primary', 'accent', 'success', 'info', 'warning', 'danger', 'dark', 'muted', 'light' ];
	$thickness_map  = [ 'thin' => '2px', 'medium' => '4px', 'thick' => '8px' ];
	$length_map     = [ 'full' => '100%', 'lg' => '75%', 'md' => '50%', 'sm' => '33%', 'xs' => '20%' ];
	$margin_map     = [ 'none' => '0', 'sm' => '1rem', 'md' => '2rem', 'lg' => '4rem' ];

	$color = in_array( sanitize_key( $atts['color'] ), $allowed_colors, true ) ? sanitize_key( $atts['color'] ) : 'muted';
	$h     = $thickness_map[ $atts['thickness'] ] ?? '2px';
	$mt    = $margin_map[ $atts['mt'] ] ?? '2rem';
	$mb    = $margin_map[ $atts['mb'] ] ?? '2rem';

	if ( 'custom' === $atts['length'] && $atts['width'] ) {
		$w = absint( $atts['width'] ) . 'px';
	} else {
		$w = $length_map[ $atts['length'] ] ?? '100%';
	}

	$style = sprintf(
		'display:block;height:%s;width:%s;border:0;margin-top:%s;margin-bottom:%s;',
		esc_attr( $h ), esc_attr( $w ), esc_attr( $mt ), esc_attr( $mb )
	);

	$class = 'empower-divider empower-divider--' . $color;

	return '<hr class="' . esc_attr( $class ) . '" style="' . $style . '" role="separator" aria-hidden="true">';
}
add_shortcode( 'empower_divider', 'empower_divider_shortcode' );


// ── [empower_badge] ──────────────────────────────────────────────────────────────

/**
 * [empower_badge text="Featured" icon="star" icon_pos="left" shape="pill" size="medium" color="primary" align="left"]
 */
function empower_badge_shortcode( $atts ) {
	$atts = shortcode_atts( [
		'text'     => '',
		'icon'     => '',
		'icon_pos' => 'left',
		'shape'    => 'pill',
		'size'     => 'medium',
		'color'    => 'primary',
		'align'    => 'left',
	], $atts, 'empower_badge' );

	if ( ! $atts['text'] && ! $atts['icon'] ) {
		return '';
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
		'center' => 'empower-badge-wrap--center',
		'right'  => 'empower-badge-wrap--right',
	];
	$icon_sz = [
		'small'  => 'w-3 h-3',
		'medium' => 'w-3.5 h-3.5',
		'large'  => 'w-4 h-4',
	];

	$badge_class = 'empower-badge ' . ( $shape_class[ $atts['shape'] ] ?? 'empower-badge--pill' ) . ' ' . ( $size_class[ $atts['size'] ] ?? 'empower-badge--md' );
	$wrap_align  = $align_class[ $atts['align'] ] ?? 'empower-badge-wrap--left';
	$sz          = $icon_sz[ $atts['size'] ] ?? 'w-3.5 h-3.5';
	$icon_name   = sanitize_key( $atts['icon'] );
	$color       = sanitize_key( $atts['color'] );

	ob_start();
	?>
	<div class="empower-badge-wrap <?php echo esc_attr( $wrap_align ); ?>">
		<span class="<?php echo esc_attr( $badge_class ); ?>" data-empower-color="<?php echo esc_attr( $color ); ?>">
			<?php if ( $icon_name && 'left' === $atts['icon_pos'] ) : ?>
				<?php echo empower_icon( $icon_name, $sz, 'aria-hidden="true"' ); ?>
			<?php endif; ?>
			<?php if ( $atts['text'] ) : ?>
				<span class="empower-badge-text"><?php echo esc_html( $atts['text'] ); ?></span>
			<?php endif; ?>
			<?php if ( $icon_name && 'right' === $atts['icon_pos'] ) : ?>
				<?php echo empower_icon( $icon_name, $sz, 'aria-hidden="true"' ); ?>
			<?php endif; ?>
		</span>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'empower_badge', 'empower_badge_shortcode' );


// ── TinyMCE Plugin ────────────────────────────────────────────────────────────

/**
 * Register the standalone TinyMCE plugin JS file.
 * Only loaded in admin when the user can edit content.
 */
function empower_mce_external_plugins( $plugins ) {
	if ( current_user_can( 'edit_posts' ) || current_user_can( 'edit_pages' ) ) {
		$plugins['empower_shortcodes'] = get_template_directory_uri() . '/public/js/tinymce-shortcodes.js';
	}
	return $plugins;
}
add_filter( 'mce_external_plugins', 'empower_mce_external_plugins' );

/**
 * Add the button to the TinyMCE toolbar (row 1).
 */
function empower_mce_buttons( $buttons ) {
	$buttons[] = 'empower_shortcodes';
	return $buttons;
}
add_filter( 'mce_buttons', 'empower_mce_buttons' );


// ── Admin Reference Page ──────────────────────────────────────────────────────

function empower_shortcodes_admin_menu() {
	add_theme_page(
		'Shortcode Reference',
		'Shortcode Reference',
		'edit_posts',
		'empower-shortcodes',
		'empower_shortcodes_render_reference'
	);
}
add_action( 'admin_menu', 'empower_shortcodes_admin_menu' );

function empower_shortcodes_render_reference() {
	$icons = [
		// Arrows & Navigation
		'arrow-right'    => 'Arrow Right',
		'arrow-left'     => 'Arrow Left',
		'arrow-up'       => 'Arrow Up',
		'arrow-down'     => 'Arrow Down',
		'chevron-right'  => 'Chevron Right',
		'chevron-up'     => 'Chevron Up',
		'external-link'  => 'External Link',
		// Communication
		'mail'           => 'Mail',
		'phone'          => 'Phone',
		'send'           => 'Send',
		'users'          => 'Users',
		'handshake'      => 'Handshake',
		'heart'          => 'Heart',
		// Business
		'briefcase'      => 'Briefcase',
		'building-2'     => 'Building',
		'settings'       => 'Settings',
		'layers'         => 'Layers',
		'target'         => 'Target',
		'trending-up'    => 'Trending Up',
		'bar-chart-2'    => 'Bar Chart',
		'award'          => 'Award',
		'badge-check'    => 'Badge Check',
		'rocket'         => 'Rocket',
		// Content & Info
		'info'           => 'Info',
		'help-circle'    => 'Help / FAQ',
		'alert-triangle' => 'Warning',
		'star'           => 'Star',
		'lightbulb'      => 'Lightbulb',
		'zap'            => 'Zap',
		'shield'         => 'Shield',
		'home'           => 'Home',
		'globe'          => 'Globe',
		'map-pin'        => 'Map Pin',
		'calendar'       => 'Calendar',
		'clock'          => 'Clock',
		'search'         => 'Search',
		// Files
		'file-text'      => 'Document',
		'download'       => 'Download',
		// Other
		'leaf'           => 'Leaf',
		'plus'           => 'Plus',
		'lock'           => 'Lock',
		'tag'            => 'Tag',
	];

	$colors = [ 'primary', 'accent', 'success', 'info', 'warning', 'danger', 'dark', 'muted', 'light' ];

	?>
	<div class="wrap empower-sc-ref">
		<h1>Empower Shortcode Reference</h1>
		<p class="description">Copy and paste shortcodes into any WordPress content area, WYSIWYG field, or use the <strong>{ } Shortcodes</strong> button in the visual editor toolbar.</p>

		<style>
			.empower-sc-ref { max-width: 900px; }
			.empower-sc-card { background: #fff; border: 1px solid #e0e0e0; border-radius: 8px; padding: 24px 28px; margin-bottom: 24px; }
			.empower-sc-card h2 { font-size: 16px; margin: 0 0 4px; color: #1d2327; display: flex; align-items: center; gap: 8px; }
			.empower-sc-card h2 span.empower-sc-tag { font-size: 12px; font-weight: 400; background: #f0f0f1; border-radius: 4px; padding: 2px 8px; font-family: monospace; color: #555; }
			.empower-sc-card > p { color: #666; font-size: 13px; margin: 0 0 16px; }
			.empower-sc-examples { display: flex; flex-direction: column; gap: 10px; }
			.empower-sc-example { }
			.empower-sc-example label { display: block; font-size: 12px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: .04em; margin-bottom: 4px; }
			.empower-sc-code { display: flex; align-items: center; gap: 8px; }
			.empower-sc-code code { flex: 1; display: block; background: #f6f7f7; border: 1px solid #e0e0e0; border-radius: 5px; padding: 8px 12px; font-size: 13px; font-family: monospace; color: #23282d; white-space: pre-wrap; word-break: break-all; }
			.empower-sc-copy { flex-shrink: 0; cursor: pointer; background: #2271b1; color: #fff; border: none; border-radius: 5px; padding: 7px 14px; font-size: 12px; font-weight: 600; transition: background .15s; }
			.empower-sc-copy:hover { background: #135e96; }
			.empower-sc-copy.copied { background: #00a32a; }
			.empower-sc-params { margin-top: 16px; border-collapse: collapse; width: 100%; font-size: 13px; }
			.empower-sc-params th { background: #f6f7f7; text-align: left; padding: 7px 12px; border: 1px solid #e0e0e0; font-size: 12px; font-weight: 600; color: #555; }
			.empower-sc-params td { padding: 7px 12px; border: 1px solid #e0e0e0; vertical-align: top; }
			.empower-sc-params code { background: #f0f0f1; border-radius: 3px; padding: 1px 5px; font-size: 12px; }
			.empower-sc-params .empower-vals { color: #555; line-height: 1.7; }
			.empower-sc-toggle { background: none; border: none; color: #2271b1; font-size: 12px; cursor: pointer; padding: 4px 0; margin-top: 8px; text-decoration: underline; }
			details summary { cursor: pointer; font-size: 12px; color: #2271b1; margin-top: 12px; }
			details[open] summary { margin-bottom: 8px; }
		</style>

		<?php
		// ── Icon card ──────────────────────────────────────────────────────────
		?>
		<div class="empower-sc-card">
			<h2>Icon <span class="empower-sc-tag">[empower_icon]</span></h2>
			<p>Display a Lucide icon inside a styled, coloured container. Great for section intros or standalone feature icons.</p>

			<div class="empower-sc-examples">
				<?php
				$icon_examples = [
					'Default (star, medium, circle, primary)'  => '[empower_icon name="star" size="medium" shape="circle" color="primary" align="left"]',
					'Large shield, rounded, accent, centered'  => '[empower_icon name="shield" size="large" shape="rounded" color="accent" align="center"]',
					'Small rocket, square, success'             => '[empower_icon name="rocket" size="small" shape="square" color="success" align="left"]',
				];
				foreach ( $icon_examples as $label => $code ) :
				?>
					<div class="empower-sc-example">
						<label><?php echo esc_html( $label ); ?></label>
						<div class="empower-sc-code">
							<code><?php echo esc_html( $code ); ?></code>
							<button class="empower-sc-copy" data-code="<?php echo esc_attr( $code ); ?>">Copy</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<details>
				<summary>View all parameters</summary>
				<table class="empower-sc-params">
					<tr><th>Parameter</th><th>Default</th><th>Options</th></tr>
					<tr><td><code>name</code></td><td><code>star</code></td><td class="empower-vals"><?php echo implode( ', ', array_map( fn($v) => "<code>$v</code>", array_keys( $icons ) ) ); ?></td></tr>
					<tr><td><code>size</code></td><td><code>medium</code></td><td class="empower-vals"><code>small</code> <code>medium</code> <code>large</code></td></tr>
					<tr><td><code>shape</code></td><td><code>circle</code></td><td class="empower-vals"><code>circle</code> <code>rounded</code> <code>square</code></td></tr>
					<tr><td><code>color</code></td><td><code>primary</code></td><td class="empower-vals"><?php echo implode( ' ', array_map( fn($c) => "<code>$c</code>", $colors ) ); ?></td></tr>
					<tr><td><code>align</code></td><td><code>left</code></td><td class="empower-vals"><code>left</code> <code>center</code> <code>right</code></td></tr>
				</table>
			</details>
		</div>

		<?php
		// ── Divider card ───────────────────────────────────────────────────────
		?>
		<div class="empower-sc-card">
			<h2>Divider <span class="empower-sc-tag">[empower_divider]</span></h2>
			<p>A horizontal rule with configurable thickness, length, colour, and vertical spacing.</p>

			<div class="empower-sc-examples">
				<?php
				$divider_examples = [
					'Default (thin, full width, muted)'       => '[empower_divider]',
					'Medium, 50% width, primary colour'       => '[empower_divider thickness="medium" length="md" color="primary"]',
					'Thick, custom 300px, accent, no margins' => '[empower_divider thickness="thick" length="custom" width="300" color="accent" mt="none" mb="none"]',
					'Thin, large length, centred look'        => '[empower_divider length="lg" color="light" mt="lg" mb="lg"]',
				];
				foreach ( $divider_examples as $label => $code ) :
				?>
					<div class="empower-sc-example">
						<label><?php echo esc_html( $label ); ?></label>
						<div class="empower-sc-code">
							<code><?php echo esc_html( $code ); ?></code>
							<button class="empower-sc-copy" data-code="<?php echo esc_attr( $code ); ?>">Copy</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<details>
				<summary>View all parameters</summary>
				<table class="empower-sc-params">
					<tr><th>Parameter</th><th>Default</th><th>Options</th></tr>
					<tr><td><code>thickness</code></td><td><code>thin</code></td><td class="empower-vals"><code>thin</code> (2px) &nbsp;<code>medium</code> (4px) &nbsp;<code>thick</code> (8px)</td></tr>
					<tr><td><code>length</code></td><td><code>full</code></td><td class="empower-vals"><code>full</code> <code>lg</code> (75%) <code>md</code> (50%) <code>sm</code> (33%) <code>xs</code> (20%) <code>custom</code></td></tr>
					<tr><td><code>width</code></td><td>—</td><td class="empower-vals">Pixel value used when <code>length="custom"</code>, e.g. <code>width="400"</code></td></tr>
					<tr><td><code>color</code></td><td><code>muted</code></td><td class="empower-vals"><?php echo implode( ' ', array_map( fn($c) => "<code>$c</code>", $colors ) ); ?></td></tr>
					<tr><td><code>mt</code></td><td><code>md</code></td><td class="empower-vals"><code>none</code> <code>sm</code> <code>md</code> <code>lg</code></td></tr>
					<tr><td><code>mb</code></td><td><code>md</code></td><td class="empower-vals"><code>none</code> <code>sm</code> <code>md</code> <code>lg</code></td></tr>
				</table>
			</details>
		</div>

		<?php
		// ── Badge card ─────────────────────────────────────────────────────────
		?>
		<div class="empower-sc-card">
			<h2>Badge <span class="empower-sc-tag">[empower_badge]</span></h2>
			<p>A small pill or label — ideal for status tags, category labels, or section eyebrows. Supports an optional icon on the left or right.</p>

			<div class="empower-sc-examples">
				<?php
				$badge_examples = [
					'Simple label'                          => '[empower_badge text="Featured" color="primary"]',
					'With left icon, pill shape'            => '[empower_badge text="New" icon="star" color="accent" shape="pill"]',
					'Right icon, large, rounded'            => '[empower_badge text="Verified" icon="badge-check" icon_pos="right" size="large" color="success" shape="rounded"]',
					'Square, dark, centered'                => '[empower_badge text="Coming Soon" color="dark" shape="square" align="center"]',
					'Icon only badge'                       => '[empower_badge icon="rocket" color="info" shape="circle" size="small"]',
				];
				foreach ( $badge_examples as $label => $code ) :
				?>
					<div class="empower-sc-example">
						<label><?php echo esc_html( $label ); ?></label>
						<div class="empower-sc-code">
							<code><?php echo esc_html( $code ); ?></code>
							<button class="empower-sc-copy" data-code="<?php echo esc_attr( $code ); ?>">Copy</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<details>
				<summary>View all parameters</summary>
				<table class="empower-sc-params">
					<tr><th>Parameter</th><th>Default</th><th>Options</th></tr>
					<tr><td><code>text</code></td><td>—</td><td class="empower-vals">Any text string</td></tr>
					<tr><td><code>icon</code></td><td>—</td><td class="empower-vals"><?php echo implode( ', ', array_map( fn($v) => "<code>$v</code>", array_keys( $icons ) ) ); ?></td></tr>
					<tr><td><code>icon_pos</code></td><td><code>left</code></td><td class="empower-vals"><code>left</code> <code>right</code></td></tr>
					<tr><td><code>shape</code></td><td><code>pill</code></td><td class="empower-vals"><code>pill</code> <code>rounded</code> <code>square</code></td></tr>
					<tr><td><code>size</code></td><td><code>medium</code></td><td class="empower-vals"><code>small</code> <code>medium</code> <code>large</code></td></tr>
					<tr><td><code>color</code></td><td><code>primary</code></td><td class="empower-vals"><?php echo implode( ' ', array_map( fn($c) => "<code>$c</code>", $colors ) ); ?></td></tr>
					<tr><td><code>align</code></td><td><code>left</code></td><td class="empower-vals"><code>left</code> <code>center</code> <code>right</code></td></tr>
				</table>
			</details>
		</div>

	</div>

	<script>
	document.querySelectorAll( '.empower-sc-copy' ).forEach( function( btn ) {
		btn.addEventListener( 'click', function() {
			var code = btn.getAttribute( 'data-code' );
			navigator.clipboard.writeText( code ).then( function() {
				btn.textContent = 'Copied!';
				btn.classList.add( 'copied' );
				setTimeout( function() {
					btn.textContent = 'Copy';
					btn.classList.remove( 'copied' );
				}, 2000 );
			} );
		} );
	} );
	</script>
	<?php
}
