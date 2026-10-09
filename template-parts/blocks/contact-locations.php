        <?php
        $contact_email = function_exists('get_field') ? get_field('contact_email', 'option') : '';
        if ( empty( $contact_email ) ) {
            $contact_email = 'hello@empowersociety.ca';
        }
        ?>
        <!-- Contact Locations Section -->
        <section class="org-contact-locations org-section-padding org-bg-surface">
            <div class="org-container">
                <div class="org-section-title">
                    <div class="org-badge-tag">
                        <?php echo empower_icon( 'map-pin' ); ?>
                        Connect With Us
                    </div>
                    <h2>Let’s Build a Stronger Community — Together</h2>
                    <p>Have questions, ideas, or want to get involved? We’d love to hear from you. Whether you’re a newcomer seeking support, a volunteer eager to help, or a partner looking to collaborate — Empower welcomes you.</p>
                </div>

                <div class="org-grid-3">
                    <!-- Location Card 1 -->
                    <div class="org-location-card">
                        <div class="org-location-icon"><?php echo empower_icon( 'map-pin' ); ?></div>
                        <h3>Location</h3>
                        <p>Surrey, British Columbia<br>Canada</p>
                        <a href="https://maps.google.com" target="_blank" class="org-location-link">Get Directions →</a>
                    </div>

                    <!-- Location Card 2 -->
                    <div class="org-location-card">
                        <div class="org-location-icon"><?php echo empower_icon( 'mail' ); ?></div>
                        <h3>General Inquiries</h3>
                        <p>Our team is available Monday through Friday, 9am to 5pm PST.</p>
                        <a href="mailto:<?php echo esc_attr($contact_email); ?>" class="org-location-link"><?php echo esc_html($contact_email); ?></a>
                    </div>

                    <!-- Location Card 3 -->
                    <div class="org-location-card">
                        <div class="org-location-icon"><?php echo empower_icon( 'handshake' ); ?></div>
                        <h3>Partnerships</h3>
                        <p>Interested in collaborating or becoming a corporate sponsor?</p>
                        <a href="mailto:<?php echo esc_attr($contact_email); ?>" class="org-location-link"><?php echo esc_html($contact_email); ?></a>
                    </div>
                </div>

                <div class="org-contact-footer text-center mt-md text-xl">
                    <p class="font-serif font-semibold text-primary">“At Empower, every connection creates a ripple of change. Let’s create that ripple — together.”</p>
                </div>
            </div>
        </section>