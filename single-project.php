<?php
/**
 * Single: project
 *
 * Displays a single project with:
 *  - Featured-image banner (max 256 px, if set)
 *  - Status badge (ongoing / completed) + completion date
 *  - Title
 *  - Project images carousel (within container, just before content)
 *  - Post content
 *  - Previous / Next project navigation
 *  - "See All Projects" CTA (page selected in ACF Site Settings)
 *
 * @package empower
 */

get_header('section');

while ( have_posts() ) :
	the_post();

	$post_id = get_the_ID();

	// ── ACF fields ─────────────────────────────────────────────────────────────
	$status         = get_field( 'project_status', $post_id ) ?: 'ongoing';
	$completed_date = ( 'completed' === $status ) ? get_field( 'project_completed_date', $post_id ) : '';
	$images         = get_field( 'project_images', $post_id );

	$project_amount      = get_field( 'project_amount', $post_id );
	$project_intake_year = get_field( 'project_intake_year', $post_id );
	$project_region      = get_field( 'project_region', $post_id );
	$project_theme       = get_field( 'project_theme', $post_id );

	$project_info_fields = array_filter( [
		'Project Amount' => $project_amount,
		'Intake Year'    => $project_intake_year,
		'Region'         => $project_region,
		'Project Theme'  => $project_theme,
	] );

	// ── All Projects page from options ─────────────────────────────────────────
	$all_projects_url = get_field( 'all_projects_page', 'option' );

	// ── Prev / Next ────────────────────────────────────────────────────────────
	$prev_post = get_previous_post();
	$next_post = get_next_post();
?>

<main id="primary" class="site-main">

	<!-- ── Featured image banner ───────────────────────────────────────────── -->
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="cpt-banner">
			<?php the_post_thumbnail( 'full', [
				'alt'     => esc_attr( get_the_title() ),
				'loading' => 'eager',
			] ); ?>
		</div>
	<?php endif; ?>

	<!-- ── Project body ────────────────────────────────────────────────────── -->
	<div class="project-single">
		<div class="project-single-inner">

			<!-- Back link + status badge -->
			<div class="project-meta-row">
				<?php if ( $all_projects_url ) : ?>
					<a href="<?php echo esc_url( $all_projects_url ); ?>" class="project-back-link">
						<?php echo empower_icon( 'arrow-left', 'w-4 h-4' ); ?>
						All Projects
					</a>
					<span class="text-gray-300 select-none" aria-hidden="true">/</span>
				<?php endif; ?>

				<?php if ( 'completed' === $status ) : ?>
					<span class="project-status-badge project-status-badge--completed">
						<?php echo empower_icon( 'check-circle-2', 'w-3.5 h-3.5' ); ?>
						<?php esc_html_e( 'Completed', 'empower' ); ?>
					</span>
				<?php elseif ( 'proposed' === $status ) : ?>
					<span class="project-status-badge project-status-badge--proposed">
						<?php echo empower_icon( 'lightbulb', 'w-3.5 h-3.5' ); ?>
						<?php esc_html_e( 'Proposed', 'empower' ); ?>
					</span>
				<?php else : ?>
					<span class="project-status-badge project-status-badge--ongoing">
						<?php echo empower_icon( 'clock', 'w-3.5 h-3.5' ); ?>
						<?php esc_html_e( 'Ongoing', 'empower' ); ?>
					</span>
				<?php endif; ?>
			</div>

			<!-- Title -->
			<h1 class="project-single-title"><?php the_title(); ?></h1>

			<!-- Completion date -->
			<?php if ( $completed_date ) : ?>
				<p class="project-completion-date">
					<?php echo empower_icon( 'calendar', 'w-4 h-4' ); ?>
					<span class="project-completion-label"><?php esc_html_e( 'Completed:', 'empower' ); ?></span>
					<?php echo esc_html( $completed_date ); ?>
				</p>
			<?php endif; ?>

			<!-- Project images carousel — just before content -->
			<?php if ( ! empty( $images ) ) : ?>
				<div class="project-gallery-wrap">
					<div class="empower-carousel splide"
						role="region"
						aria-label="<?php esc_attr_e( 'Project images', 'empower' ); ?>"
						data-autoplay="true"
						data-arrows="true"
						data-dots="true"
					>
						<div class="splide__track">
							<ul class="splide__list">
								<?php foreach ( $images as $img ) : ?>
									<li class="splide__slide">
										<div class="slide-frame">
											<div class="slide-media">
												<img
													src="<?php echo esc_url( $img['url'] ); ?>"
													alt="<?php echo esc_attr( $img['alt'] ?: get_the_title() ); ?>"
													width="<?php echo absint( $img['width'] ); ?>"
													height="<?php echo absint( $img['height'] ); ?>"
													data-full="<?php echo esc_url( $img['url'] ); ?>"
													loading="lazy"
												>
											</div>
										</div>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<!-- Project info grid -->
			<?php if ( ! empty( $project_info_fields ) ) : ?>
				<div class="project-info-grid">
					<?php foreach ( $project_info_fields as $label => $value ) : ?>
						<div class="project-info-item">
							<span class="project-info-label"><?php echo esc_html( $label ); ?></span>
							<span class="project-info-value"><?php echo esc_html( $value ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<!-- Post content -->
			<?php if ( get_the_content() ) : ?>
				<div class="project-single-content block-content">
					<?php the_content(); ?>
				</div>
			<?php endif; ?>

		</div>
	</div>

	<!-- ── Prev / Next navigation ──────────────────────────────────────────── -->
	<?php if ( $prev_post || $next_post ) : ?>
		<div class="project-nav-wrap">
			<div class="container-site">
				<nav class="project-nav" aria-label="<?php esc_attr_e( 'Project navigation', 'empower' ); ?>">

					<?php if ( $prev_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="project-nav-item project-nav-item--prev">
							<span class="project-nav-arrow"><?php echo empower_icon( 'arrow-left', 'w-5 h-5' ); ?></span>
							<span class="project-nav-text">
								<span class="project-nav-label"><?php esc_html_e( 'Previous Project', 'empower' ); ?></span>
								<span class="project-nav-title hidden sm:block"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
							</span>
						</a>
					<?php else : ?>
						<div></div>
					<?php endif; ?>

					<?php if ( $next_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="project-nav-item project-nav-item--next">
							<span class="project-nav-text project-nav-text--right">
								<span class="project-nav-label"><?php esc_html_e( 'Next Project', 'empower' ); ?></span>
								<span class="project-nav-title hidden sm:block"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
							</span>
							<span class="project-nav-arrow"><?php echo empower_icon( 'arrow-right', 'w-5 h-5' ); ?></span>
						</a>
					<?php endif; ?>

				</nav>
			</div>
		</div>
	<?php endif; ?>

	<!-- ── See All Projects CTA ────────────────────────────────────────────── -->
	<?php if ( $all_projects_url ) : ?>
		<div class="project-cta-section">
			<div class="container-site">
				<div class="project-cta-inner">
					<p class="project-cta-text"><?php esc_html_e( 'Explore more of our work', 'empower' ); ?></p>
					<a href="<?php echo esc_url( $all_projects_url ); ?>" class="btn btn-primary btn-lg">
						<?php echo empower_icon( 'arrow-right', 'w-5 h-5' ); ?>
						<?php esc_html_e( 'See All Projects', 'empower' ); ?>
					</a>
				</div>
			</div>
		</div>
	<?php endif; ?>

</main>

<?php
endwhile;

get_footer('section');
