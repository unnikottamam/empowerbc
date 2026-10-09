        <!-- Volunteer Section -->
        <section id="volunteer" class="org-volunteer-section org-section-padding org-bg-surface">
            <div class="org-container">
                <div class="org-section-title">
                    <h2>Become a Volunteer</h2>
                    <p>Join our global community of changemakers. Your time and skills can make a massive difference in the lives of those who need it most.</p>
                </div>

                <div class="org-volunteer-collage">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/images/volunteer/volunteer-1.jpg" alt="Volunteer 1" class="vol-img-1">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/images/volunteer/volunteer-2.jpg" alt="Volunteer 2" class="vol-img-2">
                    <img src="<?php echo get_template_directory_uri(); ?>/public/images/volunteer/volunteer-3.jpg" alt="Volunteer 3" class="vol-img-3">
                </div>

                <div class="org-form-container org-form-centered">
                    <form action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="POST" class="org-ajax-form">
                        <input type="hidden" name="action" value="empower_submit_form">
                        <input type="hidden" name="form_type" value="volunteer">
                        <?php wp_nonce_field('empower_form_nonce', 'nonce'); ?>

                        <div class="org-form-grid">
                            <div class="org-form-group">
                                <label for="vol-first-name">First Name *</label>
                                <input type="text" id="vol-first-name" name="first_name" required placeholder="John">
                            </div>
                            <div class="org-form-group">
                                <label for="vol-last-name">Last Name *</label>
                                <input type="text" id="vol-last-name" name="last_name" required placeholder="Doe">
                            </div>
                        </div>
                        <div class="org-form-grid">
                            <div class="org-form-group">
                                <label for="vol-email">Email Address *</label>
                                <input type="email" id="vol-email" name="email" required placeholder="john@example.com">
                            </div>
                            <div class="org-form-group">
                                <label for="vol-phone">Phone Number *</label>
                                <input type="tel" id="vol-phone" name="phone" required placeholder="+1 (555) 000-0000">
                            </div>
                        </div>
                        <div class="org-form-group">
                            <label for="vol-interest">Area of Interest *</label>
                            <select id="vol-interest" name="interest" required>
                                <option value="">Select an area...</option>
                                <option value="education">Education & Tutoring</option>
                                <option value="health">Health & Sanitation</option>
                                <option value="environment">Environmental Sustainability</option>
                                <option value="events">Event Organization</option>
                            </select>
                        </div>
                        <div class="org-form-group">
                            <label for="vol-message">Why do you want to volunteer? *</label>
                            <textarea id="vol-message" name="message" required placeholder="Tell us a bit about your motivation..."></textarea>
                        </div>
                        <div class="org-form-submit-centered">
                            <button type="submit" class="org-btn org-btn-primary org-btn-submit-lg">Submit Application</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>