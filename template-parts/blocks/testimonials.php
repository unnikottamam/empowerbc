        <!-- Testimonials -->
        <section class="org-testimonials-section">
            <div class="org-container">
                <div class="org-section-title">
                    <h2>Stories of Impact</h2>
                    <p>Hear directly from the individuals and communities touched by our work.</p>
                </div>
                <div class="empower-carousel splide" data-per-page="3" data-gap="2rem">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <?php
                            $testimonials_query = new WP_Query( [
                                'post_type'      => 'testimonial',
                                'posts_per_page' => 6,
                                'orderby'        => 'date',
                                'order'          => 'DESC',
                            ] );

                            if ( $testimonials_query->have_posts() ) :
                                while ( $testimonials_query->have_posts() ) : $testimonials_query->the_post();
                                    $post_id   = get_the_ID();
                                    $name      = get_field( 'testimonial_by', $post_id ) ?: get_the_title();
                                    $subtitle  = get_field( 'testimonial_sub_title', $post_id );
                                    $content   = get_field( 'testimonial_content', $post_id );
                                    $image     = get_field( 'testimonial_image', $post_id );

                                    $image_url = get_site_icon_url( 100 );
                                    if ( ! empty( $image ) ) {
                                        if ( is_array( $image ) ) {
                                            $image_url = $image['sizes']['thumbnail'] ?? $image['url'];
                                        } else {
                                            $image_url = wp_get_attachment_image_url( $image, 'thumbnail' );
                                        }
                                    }
                                    ?>
                                    <li class="splide__slide h-auto">
                                        <div class="org-testimonial-card h-full flex flex-col">
                                            <?php if ( $content ) : ?>
                                                <p><?php echo wp_kses_post( $content ); ?></p>
                                            <?php endif; ?>
                                            <div class="org-testimonial-author mt-auto">
                                                <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $name ); ?>">
                                                <div>
                                                    <h4><?php echo esc_html( $name ); ?></h4>
                                                    <?php if ( $subtitle ) : ?>
                                                        <span><?php echo esc_html( $subtitle ); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <?php
                                endwhile;
                                wp_reset_postdata();
                            else :
                                ?>
                                <li class="splide__slide h-auto">
                                    <div class="org-testimonial-card h-full flex flex-col">
                                        <p>No testimonials found. Please add some in the admin.</p>
                                    </div>
                                </li>
                                <?php
                            endif;
                            ?>
                        </ul>
                    </div>


                </div>
            </div>
        </section>
