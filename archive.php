<?php
/**
 * Archive: default post archive
 *
 * Displays a grid of posts for category / tag / date archives and the blog index.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package empower
 */

get_header('section');
?>

<main id="primary" class="site-main">

	<?php if ( have_posts() ) : ?>

		<!-- ── Archive header ────────────────────────────────────────────────── -->
		<div class="archive-header">
			<div class="container-site">
				<?php
				the_archive_title( '<h1 class="archive-title">', '</h1>' );
				the_archive_description( '<div class="archive-description block-content">', '</div>' );
				?>
			</div>
		</div>

		<!-- ── Posts grid ────────────────────────────────────────────────────── -->
		<div class="archive-body">
			<div class="container-site">
				<div class="archive-grid">
					<?php while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'post-card' );
					endwhile; ?>
				</div>

				<!-- Pagination -->
				<div class="archive-pagination">
					<?php
					the_posts_pagination( [
						'mid_size'           => 2,
						'prev_text'          => empower_icon( 'arrow-left', 'w-4 h-4' ) . '<span class="sr-only">' . esc_html__( 'Previous', 'empower' ) . '</span>',
						'next_text'          => '<span class="sr-only">' . esc_html__( 'Next', 'empower' ) . '</span>' . empower_icon( 'arrow-right', 'w-4 h-4' ),
						'screen_reader_text' => esc_html__( 'Posts navigation', 'empower' ),
					] );
					?>
				</div>
			</div>
		</div>

	<?php else : ?>

		<div class="container-site py-20">
			<div class="archive-empty">
				<?php echo empower_icon( 'file-text', 'w-12 h-12' ); ?>
				<h2><?php esc_html_e( 'Nothing found', 'empower' ); ?></h2>
				<p><?php esc_html_e( 'No posts match your criteria. Try a different search or browse all posts.', 'empower' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-primary btn-md">
					<?php echo empower_icon( 'home', 'w-4 h-4' ); ?>
					<?php esc_html_e( 'Back to Home', 'empower' ); ?>
				</a>
			</div>
		</div>

	<?php endif; ?>

</main>

<?php
get_footer('section');
