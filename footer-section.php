        <!-- Footer -->
        <footer class="org-footer border-t border-primary/30">
            <div class="org-container">
                <div class="org-footer-grid">
                    <div class="org-footer-brand">
                        <div class="org-logo">
                            <?php
                            if (function_exists('the_custom_logo') && has_custom_logo()) {
                                the_custom_logo();
                            } else {
                                echo 'Empower';
                            }
                            ?>
                        </div>
                        <?php
                        $footer_content = function_exists('get_field') ? get_field('footer_content', 'option') : '';
                        if ( $footer_content ) {
                            echo '<div class="org-footer-brand-content">' . wp_kses_post( $footer_content ) . '</div>';
                        } else {
                            echo '<p>Empowering Newcomers, Students, and Families to Thrive in British Columbia</p>';
                        }
                        ?>
                        <a href="<?php echo home_url('/donate'); ?>" class="org-btn org-btn-secondary">Donate Now</a>
                    </div>
                    <div>
                        <h4>
                            <?php
                            $theme_locations = get_nav_menu_locations();
                            $menu_1_title = __('Quick Links', 'empower');
                            if (isset($theme_locations['footer-1'])) {
                                $menu_obj = wp_get_nav_menu_object($theme_locations['footer-1']);
                                if ($menu_obj) {
                                    $menu_1_title = $menu_obj->name;
                                }
                            }
                            echo esc_html($menu_1_title);
                            ?></h4>
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'footer-1',
                                'container'      => false,
                                'fallback_cb'    => '__return_false',
                            )
                        );
                        ?>
                    </div>
                    <div>
                        <h4>
                            <?php
                            $theme_locations = get_nav_menu_locations();
                            $menu_2_title = __('Get Involved', 'empower');
                            if (isset($theme_locations['footer-2'])) {
                                $menu_obj = wp_get_nav_menu_object($theme_locations['footer-2']);
                                if ($menu_obj) {
                                    $menu_2_title = $menu_obj->name;
                                }
                            }
                            echo esc_html($menu_2_title);
                            ?></h4>
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'footer-2',
                                'container'      => false,
                                'fallback_cb'    => '__return_false',
                            )
                        );
                        ?>
                    </div>
                    <?php
                    $social_links     = function_exists('get_field') ? (get_field('social_links',    'option') ?: []) : [];
                    $contact_email    = function_exists('get_field') ? get_field('contact_email',   'option') : '';
                    $contact_phone    = function_exists('get_field') ? get_field('contact_phone',   'option') : '';
                    $contact_address  = function_exists('get_field') ? get_field('contact_address', 'option') : '';
                    ?>
                    <div>
                        <h4>Contact Us</h4>
                        <div class="org-footer-contact-details" style="display: flex; flex-direction: column; gap: 0.50rem;">
                            <?php if ($contact_email) : ?>
                                <p style="margin: 0;">Email: <a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a></p>
                                <?php get_template_part('template-parts/social-links', null, array(
                                    'class' => 'org-footer-socials'
                                )); ?>
                            <?php endif; ?>

                            <?php if ($contact_address) : ?>
                                <p style="margin: 0;"><?php echo nl2br(esc_html($contact_address)); ?></p>
                            <?php endif; ?>

                            <?php if ($contact_phone) : ?>
                                <p style="margin: 0;">Phone: <a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $contact_phone)); ?>"><?php echo esc_html($contact_phone); ?></a></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="org-footer-bottom">
                    <p>&copy; <?php echo esc_html( date_i18n('Y') ); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
                    <?php
                    $show_crafted = function_exists('get_field') ? get_field('show_crafted_by', 'option') : false;
                    $crafted_text = function_exists('get_field') ? get_field('crafted_by_text', 'option') : '';
                    $crafted_url  = function_exists('get_field') ? get_field('crafted_by_url', 'option') : '';
                    if ( $show_crafted && $crafted_text ) :
                    ?>
                    <p class="org-footer-crafted">
                        <?php esc_html_e('Crafted by', 'empower'); ?>
                        <?php if ( $crafted_url ) : ?>
                            <a href="<?php echo esc_url($crafted_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($crafted_text); ?></a>
                        <?php else : ?>
                            <?php echo esc_html($crafted_text); ?>
                        <?php endif; ?>
                    </p>
                    <?php endif; ?>
                </div>
            </div>
        </footer>

        <!-- Native Dialog Lightbox -->
        <dialog id="org-gallery-dialog" class="org-lightbox">
            <button class="org-lightbox-close" aria-label="Close" autofocus>&times;</button>
            <img id="org-gallery-dialog-img" src="" alt="Full size image">
        </dialog>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const dialog = document.getElementById('org-gallery-dialog');
                const dialogImg = document.getElementById('org-gallery-dialog-img');
                const closeBtn = dialog.querySelector('.org-lightbox-close');
                const galleryImages = document.querySelectorAll('.org-gallery-img');

                galleryImages.forEach(img => {
                    img.addEventListener('click', () => {
                        dialogImg.src = img.src;
                        dialogImg.alt = img.alt;
                        dialog.showModal();
                        document.body.style.overflow = 'hidden'; // prevent background scrolling
                    });
                });

                const closeModal = () => {
                    dialog.close();
                    document.body.style.overflow = '';
                };

                closeBtn.addEventListener('click', closeModal);

                // Close when clicking on the backdrop
                dialog.addEventListener('click', (e) => {
                    if (e.target === dialog) {
                        closeModal();
                    }
                });
            });
        </script>
        </div>
        <?php wp_footer(); ?>
        </body>

        </html>