<?php
/**
 * Taxonomy: document_tag
 *
 * Archive listing for a single document tag.
 * Reuses the same document-list markup as the Document Library block.
 *
 * @package empower
 */

get_header('section');

$term = get_queried_object();

$documents_query = new WP_Query( [
	'post_type'      => 'document_library',
	'posts_per_page' => -1,
	'post_status'    => 'publish',
	'orderby'        => 'title',
	'order'          => 'ASC',
	'tax_query'      => [ [
		'taxonomy' => 'document_tag',
		'field'    => 'term_id',
		'terms'    => $term->term_id,
	] ],
] );

$doc_type_map = [
	'file'    => [ 'icon' => 'file-text', 'class' => 'doc-type-icon--file',    'label' => 'Document file' ],
	'link'    => [ 'icon' => 'link-2',    'class' => 'doc-type-icon--link',    'label' => 'Link' ],
	'request' => [ 'icon' => 'lock',      'class' => 'doc-type-icon--request', 'label' => 'Access required' ],
];
?>

<main id="primary" class="site-main">

	<section class="section">
		<div class="container-site pt-md">

			<div class="doc-archive-header">
				<p class="doc-archive-eyebrow">Document Tag</p>
				<h1 class="doc-archive-title"><?php echo esc_html( $term->name ); ?></h1>
				<?php if ( $term->description ) : ?>
					<p class="doc-archive-count"><?php echo esc_html( $term->description ); ?></p>
				<?php endif; ?>
				<p class="doc-archive-count">
					<?php
					$count = $documents_query->found_posts;
					printf(
						/* translators: %d: number of documents */
						esc_html( _n( '%d document', '%d documents', $count, 'empower' ) ),
						absint( $count )
					);
					?>
				</p>
			</div>

			<div class="empower-document-library">

				<?php if ( $documents_query->have_posts() ) : ?>

					<div class="doc-search-wrap">
						<div class="doc-search-field">
							<?php echo empower_icon( 'search', 'doc-search-icon' ); ?>
							<input
								type="text"
								class="form-input doc-search-input"
								placeholder="Search documents…"
								autocomplete="off"
								aria-label="Search documents"
							>
						</div>
					</div>

					<div class="doc-list" role="list">

						<?php while ( $documents_query->have_posts() ) : $documents_query->the_post();

							$post_id  = get_the_ID();
							$doc_type = get_field( 'doc_type', $post_id ) ?: 'link';
							$td       = $doc_type_map[ $doc_type ] ?? $doc_type_map['link'];

							$action_url    = '';
							$action_target = '';
							if ( 'file' === $doc_type ) {
								$file = get_field( 'doc_file', $post_id );
								if ( ! empty( $file['url'] ) ) $action_url = $file['url'];
							} elseif ( 'link' === $doc_type ) {
								$link_type = get_field( 'doc_link_type', $post_id ) ?: 'internal';
								if ( 'external' === $link_type ) {
									$action_url    = get_field( 'doc_external_url', $post_id );
									$action_target = 'target="_blank" rel="noopener noreferrer"';
								} else {
									$action_url = get_permalink();
								}
							}

							$summary = get_the_excerpt();
							if ( ! $summary ) {
								$summary = wp_trim_words( get_the_content(), 25, '…' );
							}

							$item_tags = get_the_terms( $post_id, 'document_tag' );
						?>

						<div
							class="doc-item"
							role="listitem"
							data-title="<?php echo esc_attr( strtolower( get_the_title() ) ); ?>"
							data-type="<?php echo esc_attr( $doc_type ); ?>"
						>
							<div class="doc-type-icon <?php echo esc_attr( $td['class'] ); ?>" aria-label="<?php echo esc_attr( $td['label'] ); ?>">
								<?php echo empower_icon( $td['icon'], 'w-5 h-5' ); ?>
							</div>

							<div class="doc-item-body">

								<div class="doc-item-content">
									<h3 class="doc-item-title"><?php the_title(); ?></h3>

									<?php if ( $summary ) : ?>
										<p class="doc-item-summary"><?php echo esc_html( $summary ); ?></p>
									<?php endif; ?>

									<?php if ( $item_tags && ! is_wp_error( $item_tags ) ) : ?>
										<div class="doc-item-tags">
											<span class="doc-tags-label">
												<?php echo empower_icon( 'tag', 'w-3 h-3' ); ?>
												Tags
											</span>
											<?php foreach ( $item_tags as $tag ) :
												$tag_url = get_term_link( $tag, 'document_tag' );
											?>
												<a href="<?php echo esc_url( is_wp_error( $tag_url ) ? '#' : $tag_url ); ?>" class="doc-tag"><?php echo esc_html( $tag->name ); ?></a>
											<?php endforeach; ?>
										</div>
									<?php endif; ?>
								</div>

								<div class="doc-item-action">
									<?php if ( 'file' === $doc_type && $action_url ) : ?>

										<a href="<?php echo esc_url( $action_url ); ?>" download class="btn btn-primary btn-md doc-item-btn">
											<?php echo empower_icon( 'download', 'w-4 h-4' ); ?>
											Download
										</a>

									<?php elseif ( 'link' === $doc_type && $action_url ) : ?>

										<a href="<?php echo esc_url( $action_url ); ?>" <?php echo $action_target; ?> class="btn btn-outline btn-md doc-item-btn">
											<?php echo empower_icon( 'external-link', 'w-4 h-4' ); ?>
											View
										</a>

									<?php elseif ( 'request' === $doc_type ) : ?>

										<button
											type="button"
											class="btn btn-accent btn-md doc-item-btn doc-request-btn"
											data-doc-title="<?php echo esc_attr( get_the_title() ); ?>"
											data-doc-id="<?php echo esc_attr( $post_id ); ?>"
										>
											<?php echo empower_icon( 'lock', 'w-4 h-4' ); ?>
											Request Access
										</button>

									<?php endif; ?>
								</div>

							</div>
						</div>

						<?php endwhile; wp_reset_postdata(); ?>

					</div>

					<p class="doc-no-results-msg doc-empty-state" style="display:none;">
						No documents match your search.
					</p>

				<?php else : ?>

					<p class="doc-empty-state">No documents found for this tag.</p>

				<?php endif; ?>

			</div>

		</div>
	</section>

</main>

<!-- Request Access Modal -->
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
		<form class="doc-modal-form" id="doc-request-form" novalidate>
			<div class="doc-modal-fields-row">
				<div>
					<label for="req-first-name" class="form-label">First Name</label>
					<input type="text" id="req-first-name" name="first_name" class="form-input" required autocomplete="given-name">
				</div>
				<div>
					<label for="req-last-name" class="form-label">Last Name</label>
					<input type="text" id="req-last-name" name="last_name" class="form-input" required autocomplete="family-name">
				</div>
			</div>
			<div>
				<label for="req-email" class="form-label">Email Address</label>
				<input type="email" id="req-email" name="email" class="form-input" required autocomplete="email" placeholder="you@example.com">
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
				<button type="button" class="btn btn-ghost btn-md doc-modal-cancel">Cancel</button>
				<button type="submit" class="btn btn-primary btn-md">
					<?php echo empower_icon( 'send', 'w-4 h-4' ); ?>
					Submit Request
				</button>
			</div>
		</form>
	</div>
</div>

<?php get_footer('section'); ?>
