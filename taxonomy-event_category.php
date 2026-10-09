<?php
/**
 * Taxonomy template for Event Categories.
 * Uses the same layout as the Events Page template.
 *
 * @package empower
 */

get_header('section');

$term = get_queried_object();
?>

        <?php get_template_part('template-parts/blocks/page-header'); ?>

        <section class="org-events-section org-section-padding">
            <div class="org-container">
                <div class="org-section-title" style="margin-bottom: 4rem;">
                    <div style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: color-mix(in srgb, var(--org-primary) 10%, transparent); color: var(--org-primary); border-radius: 2rem; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 1.5rem; border: 1px solid color-mix(in srgb, var(--org-primary) 20%, transparent);">
                        <span style="font-size: 1rem;">📅</span>
                        <?php echo esc_html( $term->name ); ?>
                    </div>
                    <h2>Events in: <?php echo esc_html( $term->name ); ?></h2>
                    <p><?php echo esc_html( $term->description ?: 'Browse events in this category.' ); ?></p>
                </div>

                <div class="org-grid-3" id="events-grid">
                    <?php
                    $args = [
                        'post_type'      => 'events',
                        'post_status'    => 'publish',
                        'posts_per_page' => 6,
                        'paged'          => 1,
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                        'tax_query'      => [
                            [
                                'taxonomy' => 'event_category',
                                'field'    => 'term_id',
                                'terms'    => $term->term_id,
                            ],
                        ],
                    ];
                    $query = new WP_Query( $args );

                    if ( $query->have_posts() ) :
                        while ( $query->have_posts() ) : $query->the_post();
                            empower_render_post_card( get_post(), 'events', 'View Event' );
                        endwhile;
                        wp_reset_postdata();
                    else :
                        echo '<p>No events found in this category.</p>';
                    endif;
                    ?>
                </div>

                <?php if ( $query->max_num_pages > 1 ) : ?>
                    <div style="text-align: center; margin-top: 3rem;">
                        <button id="load-more-events" class="org-btn org-btn-primary" data-paged="2" data-max-pages="<?php echo $query->max_num_pages; ?>">Load More Events</button>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- AJAX Script -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const loadMoreBtn = document.getElementById('load-more-events');
            if (!loadMoreBtn) return;

            loadMoreBtn.addEventListener('click', function() {
                const paged = this.getAttribute('data-paged');
                const maxPages = this.getAttribute('data-max-pages');
                const grid = document.getElementById('events-grid');

                this.innerText = 'Loading...';
                this.disabled = true;

                const formData = new FormData();
                formData.append('action', 'empower_post_grid_load_more');
                formData.append('nonce', '<?php echo wp_create_nonce("empower_post_grid"); ?>');
                formData.append('post_type', 'events');
                formData.append('paged', paged);
                formData.append('button_label', 'View Event');
                formData.append('taxonomy', 'event_category');
                formData.append('term_id', '<?php echo $term->term_id; ?>');

                fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        grid.insertAdjacentHTML('beforeend', data.data.html);
                        this.setAttribute('data-paged', parseInt(paged) + 1);
                        this.innerText = 'Load More Events';
                        this.disabled = false;

                        if (parseInt(paged) >= parseInt(maxPages)) {
                            this.style.display = 'none';
                        }
                    } else {
                        alert('Error loading posts.');
                        this.innerText = 'Load More Events';
                        this.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.innerText = 'Load More Events';
                    this.disabled = false;
                });
            });
        });
        </script>

<?php get_footer('section'); ?>
