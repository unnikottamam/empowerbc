<?php
get_header('section');
?>

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        
        <?php
        $event_date = get_field( 'event_date' );
        $current_date = date('Y-m-d');
        $is_past = $event_date < $current_date;
        ?>

        <?php get_template_part('template-parts/blocks/page-header'); ?>

        <div class="org-single-event-page org-section-padding">
            <div class="org-container">

                <div class="org-event-meta-bar" style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 3rem; flex-wrap: wrap;">
                    <?php if ( $event_date ) : ?>
                        <div class="org-event-badge" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border-radius: 9999px; font-weight: 600; font-size: 0.85rem; color: white; <?php echo $is_past ? 'background: #ef4444; box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);' : 'background: #10b981; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);'; ?>">
                            <span><?php echo $is_past ? '⏱️ Past' : '📅 Upcoming'; ?></span>
                            <span style="opacity: 0.7;">•</span>
                            <span><?php echo esc_html( date('M j, Y', strtotime($event_date)) ); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php
                    $categories = get_the_terms( get_the_ID(), 'event_category' );
                    if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
                        $category = $categories[0];
                        $cat_link = get_term_link( $category );
                        ?>
                        <a href="<?php echo esc_url( $cat_link ); ?>" class="org-event-cat-badge" style="display: inline-flex; align-items: center; padding: 0.5rem 1rem; border-radius: 9999px; font-weight: 600; font-size: 0.85rem; background: #f3f4f6; color: #4b5563; text-decoration: none; border: 1px solid #e5e7eb; transition: all 0.2s;" onmouseover="this.style.background='#e5e7eb';this.style.color='#1f2937';" onmouseout="this.style.background='#f3f4f6';this.style.color='#4b5563';">
                            <span style="margin-right: 0.25rem;">📁</span>
                            <?php echo esc_html( $category->name ); ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="org-event-content" style="max-width: 800px; margin: 0 auto 4rem; font-size: 1.1rem; line-height: 1.8; color: rgba(0,0,0,0.7);">
                    <?php the_content(); ?>
                </div>

                <!-- Prev/Next Navigation -->
                <div class="org-event-navigation" style="display: flex; justify-content: space-between; border-top: 1px solid rgba(0,0,0,0.1); padding-top: 2rem; max-width: 800px; margin: 0 auto;">
                    <div class="prev-event">
                        <?php previous_post_link('%link', '← Previous Event'); ?>
                    </div>
                    <div class="next-event">
                        <?php next_post_link('%link', 'Next Event →'); ?>
                    </div>
                </div>

            <?php endwhile; endif; ?>
        </div>
    </div>

<?php get_footer('section'); ?>
