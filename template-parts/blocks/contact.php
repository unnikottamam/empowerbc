        <?php
        $social_links     = function_exists('get_field') ? (get_field('social_links',    'option') ?: []) : [];
        $contact_email    = function_exists('get_field') ? get_field('contact_email',   'option') : '';
        $contact_phone    = function_exists('get_field') ? get_field('contact_phone',   'option') : '';
        $contact_address  = function_exists('get_field') ? get_field('contact_address', 'option') : '';
        ?>
        <!-- Contact Us Section -->
        <section id="contact-us" class="org-contact-section org-section-padding org-bg-light">
            <div class="org-container">
                <div class="org-section-title">
                    <h2>Let’s Build a Stronger Community — Together</h2>
                    <p>Have questions, ideas, or want to get involved? We’d love to hear from you. Whether you’re a newcomer seeking support, a volunteer eager to help, or a partner looking to collaborate — <span class="org-highlight">EmpCom</span> welcomes you.</p>
                </div>

                <div class="org-contact-modern-block">
                    <div class="org-contact-sidebar">
                        <h3>Contact Information</h3>
                        <p>Fill up the form and our Team will get back to you within 24 hours.</p>

                        <div class="org-contact-details">
                            <?php if ($contact_phone) : ?>
                                <div class="org-contact-item">
                                    <span class="org-icon"><?php echo empower_icon( 'phone' ); ?></span>
                                    <div>
                                        <strong>Phone</strong>
                                        <span><a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', $contact_phone)); ?>"><?php echo esc_html($contact_phone); ?></a></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($contact_email) : ?>
                                <div class="org-contact-item">
                                    <span class="org-icon"><?php echo empower_icon( 'mail' ); ?></span>
                                    <div>
                                        <strong>Email</strong>
                                        <span><a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($contact_address) : ?>
                                <div class="org-contact-item">
                                    <span class="org-icon"><?php echo empower_icon( 'map-pin' ); ?></span>
                                    <div>
                                        <strong>Location</strong>
                                        <span><?php echo nl2br(esc_html($contact_address)); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php get_template_part('template-parts/social-links', null, array(
                            'class' => 'org-contact-socials'
                        )); ?>
                    </div>

                    <div class="org-form-container org-contact-form-area">
                        <form action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="POST" class="org-ajax-form">
                            <input type="hidden" name="action" value="empower_submit_form">
                            <input type="hidden" name="form_type" value="contact">
                            <?php wp_nonce_field('empower_form_nonce', 'nonce'); ?>

                            <div class="org-form-grid">
                                <div class="org-form-group">
                                    <label for="contact-name">Full Name *</label>
                                    <input type="text" id="contact-name" name="full_name" required placeholder="Jane Doe">
                                </div>
                                <div class="org-form-group">
                                    <label for="contact-email">Email Address *</label>
                                    <input type="email" id="contact-email" name="email" required placeholder="jane@example.com">
                                </div>
                            </div>
                            <div class="org-form-group">
                                <label for="contact-subject">Subject *</label>
                                <select id="contact-subject" name="subject" required>
                                    <option value="">How can we help you?</option>
                                    <option value="general">General Inquiry</option>
                                    <option value="donation">Donation Support</option>
                                    <option value="partnership">Partnership Opportunity</option>
                                    <option value="press">Press & Media</option>
                                </select>
                            </div>
                            <div class="org-form-group">
                                <label for="contact-message">Message *</label>
                                <textarea id="contact-message" name="message" required placeholder="Write your message here..."></textarea>
                            </div>
                            <div class="org-form-submit-right">
                                <button type="submit" class="org-btn org-btn-primary">Send Message</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>