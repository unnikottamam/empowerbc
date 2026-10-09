<?php
/**
 * Section: Team / Advisory Board
 *
 * Renders the advisory board from the `team_member` CPT (ordered by the
 * Page Attributes "Order" field). Edit members under wp-admin → Team / Board.
 *
 * @package empower
 */

$team_query = new WP_Query( [
	'post_type'      => 'team_member',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'post_status'    => 'publish',
] );

if ( $team_query->have_posts() ) : ?>
        <!-- Team Section -->
        <section id="team" class="org-team-section org-section-padding org-bg-light">
            <div class="org-container">
                <div class="org-section-title">
                    <h2>Our Advisory Board</h2>
                    <p>Meet the dedicated individuals driving our mission forward.</p>
                </div>
                <div class="org-grid-3">
                    <?php
                    while ( $team_query->have_posts() ) :
                        $team_query->the_post();
                        $name = get_the_title();
                        $role = get_field( 'team_member_role' );
                        $img  = get_field( 'team_member_image' );
                    ?>
                    <div class="org-team-member">
                        <?php if ( is_array( $img ) && ! empty( $img['url'] ) ) : ?>
                        <div class="org-team-img">
                            <img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ?: $name ); ?>">
                        </div>
                        <?php endif; ?>
                        <h3><?php echo esc_html( $name ); ?></h3>
                        <?php if ( $role ) : ?>
                        <p><?php echo esc_html( $role ); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
<?php
	wp_reset_postdata();
endif;
