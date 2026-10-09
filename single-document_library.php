<?php
/**
 * Single: document_library
 *
 * Displays a single document with:
 *  - Featured-image banner (max 256 px, if set)
 *  - Back-to-library link, type badge, title, content, tags
 *  - Type-specific action card (download / external link / request access)
 *
 * @package empower
 */

get_header('section');

$doc_type_meta = [
	'file'    => [ 'label' => 'Document',       'icon' => 'file-text', 'badge' => 'doc-type-badge--file' ],
	'link'    => [ 'label' => 'Link',            'icon' => 'link-2',    'badge' => 'doc-type-badge--link' ],
	'request' => [ 'label' => 'Access Required', 'icon' => 'file-text', 'badge' => 'doc-type-badge--request' ],
];

while ( have_posts() ) :
	the_post();

	$post_id  = get_the_ID();
	$doc_type = get_field( 'doc_type', $post_id ) ?: 'link';
	$meta     = $doc_type_meta[ $doc_type ] ?? $doc_type_meta['link'];

	// ── Resolve action URL ────────────────────────────────────────────────────
	$action_url    = '';
	$action_target = '';
	$link_type     = '';

	if ( 'file' === $doc_type ) {
		$file = get_field( 'doc_file', $post_id );
		if ( ! empty( $file['url'] ) ) {
			$action_url = $file['url'];
		}
	} elseif ( 'link' === $doc_type ) {
		$link_type = get_field( 'doc_link_type', $post_id ) ?: 'internal';
		if ( 'external' === $link_type ) {
			$action_url    = get_field( 'doc_external_url', $post_id );
			$action_target = 'target="_blank" rel="noopener noreferrer"';
		}
	}

	// ── Document Library page: prefer ACF options, fall back to template search ──
	$docs_url = get_field( 'doc_library_page', 'option' );
	if ( ! $docs_url ) {
		$docs_pages = get_posts( [
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'page-documents.php',
		] );
		$docs_url = $docs_pages ? get_permalink( $docs_pages[0]->ID ) : '';
	}

	$tags = get_the_terms( $post_id, 'document_tag' );
?>

<main id="primary" class="site-main">

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="cpt-banner">
			<?php the_post_thumbnail( 'full', [
				'alt'     => esc_attr( get_the_title() ),
				'loading' => 'eager',
			] ); ?>
		</div>
	<?php endif; ?>

	<div class="doc-single">
		<div class="doc-single-inner">

			<!-- Meta row: back link + type badge -->
			<div class="doc-single-meta">
				<?php if ( $docs_url ) : ?>
					<a href="<?php echo esc_url( $docs_url ); ?>" class="doc-back-link">
						<?php echo empower_icon( 'arrow-left', 'w-4 h-4' ); ?>
						Document Library
					</a>
					<span class="text-gray-300 select-none" aria-hidden="true">/</span>
				<?php endif; ?>

				<span class="doc-type-badge <?php echo esc_attr( $meta['badge'] ); ?>">
					<?php echo empower_icon( $meta['icon'], 'w-3.5 h-3.5' ); ?>
					<?php echo esc_html( $meta['label'] ); ?>
				</span>
			</div>

			<!-- Title -->
			<h1 class="doc-single-title"><?php the_title(); ?></h1>

			<!-- Post content -->
			<?php if ( get_the_content() ) : ?>
				<div class="doc-single-content block-content">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

			<!-- Tags -->
			<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
				<div class="doc-single-tags">
					<span class="doc-tags-label">
						<?php echo empower_icon( 'tag', 'w-3 h-3' ); ?>
						Tags
					</span>
					<?php foreach ( $tags as $tag ) :
						$tag_url = get_term_link( $tag, 'document_tag' );
					?>
						<a
							href="<?php echo esc_url( is_wp_error( $tag_url ) ? '#' : $tag_url ); ?>"
							class="doc-tag"
						><?php echo esc_html( $tag->name ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<!-- Action card (type-specific) -->
			<?php if ( 'file' === $doc_type && $action_url ) : ?>

				<div class="doc-action-card doc-action-card--file">
					<div class="doc-action-icon doc-action-icon--file">
						<?php echo empower_icon( 'file-text', 'w-6 h-6' ); ?>
					</div>
					<div class="doc-action-info">
						<h3>Available for Download</h3>
						<p>This document is ready to download. Click the button below to save it to your device.</p>
						<a href="<?php echo esc_url( $action_url ); ?>" download class="btn btn-primary btn-md inline-flex items-center gap-2">
							<?php echo empower_icon( 'download', 'w-4 h-4' ); ?>
							Download Document
						</a>
					</div>
				</div>

			<?php elseif ( 'link' === $doc_type && 'external' === $link_type && $action_url ) : ?>

				<div class="doc-action-card doc-action-card--link">
					<div class="doc-action-icon doc-action-icon--link">
						<?php echo empower_icon( 'external-link', 'w-6 h-6' ); ?>
					</div>
					<div class="doc-action-info">
						<h3>External Resource</h3>
						<p>This content is hosted on an external site. Click the button below to visit it in a new tab.</p>
						<a href="<?php echo esc_url( $action_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-md inline-flex items-center gap-2">
							<?php echo empower_icon( 'external-link', 'w-4 h-4' ); ?>
							Visit Resource
						</a>
					</div>
				</div>

			<?php elseif ( 'request' === $doc_type ) : ?>

				<div class="doc-action-card doc-action-card--request">
					<div class="doc-action-icon doc-action-icon--request">
						<?php echo empower_icon( 'file-text', 'w-6 h-6' ); ?>
					</div>
					<div class="doc-action-info">
						<h3>Access Required</h3>
						<p>This document requires approval before you can access it. Submit a request and we'll get back to you.</p>
						<button
							type="button"
							class="btn btn-accent btn-md inline-flex items-center gap-2 doc-request-btn"
							data-doc-title="<?php echo esc_attr( get_the_title() ); ?>"
							data-doc-id="<?php echo esc_attr( $post_id ); ?>"
						>
							<?php echo empower_icon( 'mail', 'w-4 h-4' ); ?>
							Request Access
						</button>
					</div>
				</div>

			<?php endif; ?>

		</div>
	</div>

	<!-- ── See All Documents CTA ────────────────────────────────────────────── -->
	<?php if ( $docs_url ) : ?>
		<div class="project-cta-section">
			<div class="container-site">
				<div class="project-cta-inner">
					<p class="project-cta-text"><?php esc_html_e( 'Browse the full document library', 'empower' ); ?></p>
					<a href="<?php echo esc_url( $docs_url ); ?>" class="btn btn-primary btn-lg">
						<?php echo empower_icon( 'arrow-right', 'w-5 h-5' ); ?>
						<?php esc_html_e( 'See All Documents', 'empower' ); ?>
					</a>
				</div>
			</div>
		</div>
	<?php endif; ?>

</main>

<?php if ( 'request' === $doc_type ) : ?>
<div
	id="doc-request-modal"
	class="doc-modal"
	aria-modal="true"
	role="dialog"
	aria-labelledby="doc-modal-title"
	hidden
>
	<div class="doc-modal-backdrop"></div>
	<div class="doc-modal-panel">
		<div class="doc-modal-header">
			<div class="doc-modal-header-icon">
				<?php echo empower_icon( 'mail', 'w-5 h-5' ); ?>
			</div>
			<div>
				<h2 id="doc-modal-title" class="doc-modal-title">Request Access</h2>
				<?php
				$_doc_modal_subtitle = get_field( 'doc_modal_subtitle', 'option' );
				if ( $_doc_modal_subtitle ) : ?>
					<p id="doc-modal-doc-name" class="doc-modal-subtitle"><?php echo esc_html( $_doc_modal_subtitle ); ?></p>
				<?php endif; ?>
			</div>
			<button type="button" class="doc-modal-close" aria-label="Close dialog">
				<?php echo empower_icon( 'x', 'w-5 h-5' ); ?>
			</button>
		</div>
		<form
			class="doc-modal-form"
			id="doc-request-form"
			novalidate
			aria-label="<?php esc_attr_e( 'Request document access', 'empower' ); ?>"
		>
			<?php wp_nonce_field( 'empower_request_access_nonce', 'nonce' ); ?>

			<!-- Honeypot — hidden from real users, bots fill this in -->
			<div aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;">
				<label for="req-hp">Leave this field empty</label>
				<input type="text" id="req-hp" name="_hp" tabindex="-1" autocomplete="off" value="">
			</div>

			<!-- Hidden fields — populated by JS when the modal opens -->
			<input type="hidden" id="req-doc-id"    name="doc_id"    value="">
			<input type="hidden" id="req-doc-title" name="doc_title" value="">

			<div class="doc-modal-fields-row">
				<div class="contact-form-field">
					<label for="req-first-name" class="form-label">
						<?php esc_html_e( 'First Name', 'empower' ); ?>
						<span class="contact-form-required" aria-hidden="true">*</span>
					</label>
					<input type="text" id="req-first-name" name="first_name" class="form-input" required autocomplete="given-name" aria-required="true">
				</div>
				<div class="contact-form-field">
					<label for="req-last-name" class="form-label">
						<?php esc_html_e( 'Last Name', 'empower' ); ?>
						<span class="contact-form-required" aria-hidden="true">*</span>
					</label>
					<input type="text" id="req-last-name" name="last_name" class="form-input" required autocomplete="family-name" aria-required="true">
				</div>
			</div>
			<div class="contact-form-field">
				<label for="req-email" class="form-label">
					<?php esc_html_e( 'Email Address', 'empower' ); ?>
					<span class="contact-form-required" aria-hidden="true">*</span>
				</label>
				<input type="email" id="req-email" name="email" class="form-input" required autocomplete="email" placeholder="you@example.com" aria-required="true">
			</div>
			<div class="contact-form-field">
				<label for="req-request-info" class="form-label">
					<?php esc_html_e( 'Request Information', 'empower' ); ?>
					<span class="contact-form-required" aria-hidden="true">*</span>
				</label>
				<textarea
					id="req-request-info"
					name="request_info"
					class="form-input"
					required
					minlength="10"
					rows="4"
					placeholder="<?php esc_attr_e( 'Please describe why you need access to this document and how you intend to use it…', 'empower' ); ?>"
					aria-required="true"
				></textarea>
			</div>
			<div class="doc-modal-footer">
				<button type="button" class="btn btn-ghost btn-md doc-modal-cancel">
					<?php esc_html_e( 'Cancel', 'empower' ); ?>
				</button>
				<button type="submit" class="btn btn-primary btn-md doc-request-submit">
					<?php echo empower_icon( 'send', 'w-4 h-4' ); ?>
					<?php esc_html_e( 'Submit Request', 'empower' ); ?>
				</button>
			</div>
		</form>
	</div>
</div>
<?php endif; ?>

<?php
endwhile;

get_footer('section');
