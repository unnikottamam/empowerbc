<?php
/**
 * Section: Programs
 *
 * Renders the `programs` CPT (ordered by Page Attributes "Order").
 * Edit under wp-admin → Programs (tag, content, image per program).
 *
 * @package empower
 */

$programs_query = new WP_Query( [
	'post_type'      => 'programs',
	'posts_per_page' => -1,
	'orderby'        => 'menu_order',
	'order'          => 'ASC',
	'post_status'    => 'publish',
] );

if ( $programs_query->have_posts() ) : ?>
        <!-- Campaigns / Programs Section -->
        <section id="programs" class="org-campaigns-section org-section-padding org-bg-light">
            <div class="org-container">
                <div class="org-section-title">
                    <h2>Programs</h2>
                    <p>Our programs are built with care, backed by experience, and driven by heart.</p>
                </div>
                <div class="org-grid-3">
                    <?php
                    while ( $programs_query->have_posts() ) :
                        $programs_query->the_post();
                        $tag  = get_field( 'program_tag' );
                        $body = get_field( 'program_content' );
                        $img  = get_field( 'program_image' );
                        $p_reg_raw = get_field( 'program_registration_enabled' );
                        $p_reg     = ( '' === $p_reg_raw || null === $p_reg_raw ) ? true : (bool) $p_reg_raw;
                        $p_weekly  = (bool) get_field( 'program_is_weekly' );
                    ?>
                    <div class="org-campaign-card">
                        <?php if ( is_array( $img ) && ! empty( $img['url'] ) ) : ?>
                        <div class="org-campaign-img">
                            <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                <img src="<?php echo esc_url( $img['url'] ); ?>" alt="<?php echo esc_attr( $img['alt'] ?: get_the_title() ); ?>">
                            </a>
                        </div>
                        <?php endif; ?>
                        <div class="org-campaign-content">
                            <?php if ( $tag ) : ?><span class="org-tag"><?php echo esc_html( $tag ); ?></span><?php endif; ?>
                            <?php
                            if ( $p_weekly && $p_reg ) :
                                $c_date = ( new DateTime( empower_weekly_session_date( (int) ( get_field( 'program_weekly_day' ) ?: 4 ) ) ) )->format( 'D, M j' );
                            ?><span class="org-week-chip"><?php echo empower_icon( 'calendar' ); ?><?php echo esc_html( sprintf( __( 'Next session · %s', 'empower' ), $c_date ) ); ?></span><?php endif; ?>
                            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                            <?php if ( $body ) : ?><p><?php echo wp_kses_post( $body ); ?></p><?php endif; ?>
                            <a href="<?php the_permalink(); ?>" class="org-btn org-btn-primary org-campaign-register">
                                <?php echo $p_reg ? esc_html__( 'Register', 'empower' ) : esc_html__( 'Learn more', 'empower' ); ?>
                                <?php echo empower_icon( 'arrow-right', 'w-4 h-4' ); ?>
                            </a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
<?php
	wp_reset_postdata();
endif;
