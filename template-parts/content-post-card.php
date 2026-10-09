<?php
/**
 * Template part: Post card (used in archive.php and search.php)
 *
 * @package empower
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="post-card-thumb" tabindex="-1" aria-hidden="true">
			<?php the_post_thumbnail( 'medium_large', [ 'class' => 'post-card-img', 'loading' => 'lazy' ] ); ?>
		</a>
	<?php endif; ?>

	<div class="post-card-body">

		<?php
		$cats = get_the_category();
		if ( $cats ) :
		?>
			<div class="post-card-cats">
				<?php foreach ( array_slice( $cats, 0, 2 ) as $cat ) : ?>
					<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="post-cat-badge">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<h2 class="post-card-title">
			<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
		</h2>

		<div class="post-card-meta">
			<?php echo empower_icon( 'calendar', 'w-3.5 h-3.5' ); ?>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
			<?php if ( get_the_author() ) : ?>
				<span aria-hidden="true">·</span>
				<?php the_author(); ?>
			<?php endif; ?>
		</div>

		<?php if ( has_excerpt() || get_the_excerpt() ) : ?>
			<p class="post-card-excerpt"><?php echo wp_trim_words( get_the_excerpt(), 24 ); ?></p>
		<?php endif; ?>

		<a href="<?php the_permalink(); ?>" class="post-card-readmore" aria-label="<?php the_title_attribute( [ 'before' => esc_html__( 'Read more: ', 'empower' ) ] ); ?>">
			<?php esc_html_e( 'Read more', 'empower' ); ?>
			<?php echo empower_icon( 'arrow-right', 'w-3.5 h-3.5' ); ?>
		</a>

	</div>

</article>
