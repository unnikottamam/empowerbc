<?php
/**
 * Template Name: Documents
 *
 * Page template for the Document Library landing page.
 * Add the "Document Library" ACF block via the page editor
 * to render the document listing on this page.
 *
 * @package empower
 */

get_header('section');
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', 'page' );

		endwhile;
		?>

	</main>

<?php
get_footer('section');
