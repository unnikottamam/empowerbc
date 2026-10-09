<?php
/**
 * Single: default post
 *
 * Displays a single blog post with:
 *  - Featured image banner (if set)
 *  - Category badges, title, meta (date + author)
 *  - Post content
 *  - Tags
 *  - Previous / Next post navigation
 *
 * @package empower
 */

get_header('section');

while ( have_posts() ) :
	the_post();

	$post_id    = get_the_ID();
	$categories = get_the_category( $post_id );
	$tags       = get_the_tags( $post_id );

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

	<!-- ── Post body ────────────────────────────────────────────────────────── -->
	<div class="post-single">
		<div class="post-single-inner">

			<!-- Categories -->
			<?php if ( $categories ) : ?>
				<div class="post-single-cats">
					<?php foreach ( $categories as $cat ) : ?>
						<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"
						   class="post-cat-badge">
							<?php echo esc_html( $cat->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

			<!-- Title -->
			<h1 class="post-single-title"><?php the_title(); ?></h1>

			<!-- Meta -->
			<div class="post-single-meta">
				<?php echo empower_icon( 'calendar', 'w-4 h-4' ); ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
				<?php if ( get_the_author() ) : ?>
					<span class="post-meta-sep" aria-hidden="true">·</span>
					<?php echo empower_icon( 'user', 'w-4 h-4' ); ?>
					<span><?php the_author(); ?></span>
				<?php endif; ?>
			</div>

			<!-- Content -->
			<div class="post-single-content block-content">
				<?php
				the_content();
				wp_link_pages( [
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'empower' ),
					'after'  => '</div>',
				] );
				?>
			</div>

			<!-- Tags -->
			<?php if ( $tags ) : ?>
				<div class="post-single-tags">
					<?php echo empower_icon( 'tag', 'w-3.5 h-3.5' ); ?>
					<?php foreach ( $tags as $tag ) : ?>
						<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>"
						   class="post-tag">
							<?php echo esc_html( $tag->name ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>

		</div>
	</div>

	<!-- ── Prev / Next navigation ──────────────────────────────────────────── -->
	<?php if ( $prev_post || $next_post ) : ?>
		<div class="project-nav-wrap">
			<div class="container-site">
				<nav class="project-nav" aria-label="<?php esc_attr_e( 'Post navigation', 'empower' ); ?>">

					<?php if ( $prev_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $prev_post ) ); ?>" class="project-nav-item project-nav-item--prev">
							<span class="project-nav-arrow"><?php echo empower_icon( 'arrow-left', 'w-5 h-5' ); ?></span>
							<span class="project-nav-text">
								<span class="project-nav-label"><?php esc_html_e( 'Previous', 'empower' ); ?></span>
								<span class="project-nav-title"><?php echo esc_html( get_the_title( $prev_post ) ); ?></span>
							</span>
						</a>
					<?php else : ?>
						<div></div>
					<?php endif; ?>

					<?php if ( $next_post ) : ?>
						<a href="<?php echo esc_url( get_permalink( $next_post ) ); ?>" class="project-nav-item project-nav-item--next">
							<span class="project-nav-text project-nav-text--right">
								<span class="project-nav-label"><?php esc_html_e( 'Next', 'empower' ); ?></span>
								<span class="project-nav-title"><?php echo esc_html( get_the_title( $next_post ) ); ?></span>
							</span>
							<span class="project-nav-arrow"><?php echo empower_icon( 'arrow-right', 'w-5 h-5' ); ?></span>
						</a>
					<?php endif; ?>

				</nav>
			</div>
		</div>
	<?php endif; ?>

</main>

<?php
endwhile;

get_footer('section');
