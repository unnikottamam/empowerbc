<?php
/**
 * The template for displaying all pages
 *
 * - Pages built with ACF blocks: blocks render full-width inside their own
 *   <section> wrappers — no extra container needed.
 * - Pages with classic / fallback content: wrapped in a centred container
 *   with full prose typography via .page-content.
 *
 * @package empower
 */

get_header('section');

while ( have_posts() ) :
	the_post();

	$has_blocks = has_blocks( get_the_content() );
?>

<main id="primary" class="site-main">

	<?php if ( $has_blocks ) : ?>

		<?php
		// Block-based pages — output blocks directly; each block carries its
		// own section wrapper, padding and container-site.
		the_content();
		?>

	<?php else : ?>

		<?php
		// Classic / empty pages — render inside a styled prose container so
		// headings, paragraphs, lists, etc. look polished.
		?>
		<div class="page-content-wrap">
			<div class="container-site">

				<?php if ( get_the_title() ) : ?>
					<h1 class="page-content-title"><?php the_title(); ?></h1>
				<?php endif; ?>

				<div class="page-content block-content">
					<?php
					the_content();

					wp_link_pages( [
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'empower' ),
						'after'  => '</div>',
					] );
					?>
				</div>

			</div>
		</div>
	<?php endif; ?>
</main>

<?php
endwhile;

get_footer('section');
