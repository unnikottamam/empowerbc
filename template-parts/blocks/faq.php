<?php
/**
 * Section: Frequently Asked Questions
 *
 * Renders FAQs from the `faq` CPT (question = title, answer = content),
 * ordered by the Page Attributes "Order" field. Edit under wp-admin → FAQs.
 *
 * @package empower
 */

$faq_query = new WP_Query( [
	'post_type'      => 'faq',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'post_status'    => 'publish',
] );

if ( $faq_query->have_posts() ) : ?>
        <!-- FAQ Section -->
        <section class="org-faq-section">
            <div class="org-container">
                <div class="org-section-title">
                    <h2>Frequently Asked Questions</h2>
                    <p>Learn more about our organization and how we operate.</p>
                </div>
                <div class="org-faq-container">
                    <?php
                    $first = true;
                    while ( $faq_query->have_posts() ) :
                        $faq_query->the_post();
                    ?>
                    <details class="org-faq-item"<?php echo $first ? ' open' : ''; ?>>
                        <summary>
                            <h3><?php echo esc_html( get_the_title() ); ?></h3>
                        </summary>
                        <?php the_content(); ?>
                    </details>
                    <?php
                        $first = false;
                    endwhile;
                    ?>
                </div>
            </div>
        </section>
<?php
	wp_reset_postdata();
endif;
