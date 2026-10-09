<!-- Mentorship Forms Section -->
<section class="org-mentorship-forms org-section-padding org-bg-surface">
    <div class="org-container">
        <div class="org-section-title">
            <div class="org-program-badge">
                <?php echo empower_icon( 'handshake' ); ?>
                SettleSmart Mentorship
            </div>
            <h2>Join the Program</h2>
            <p>Whether you want to share your expertise or need guidance in your new journey, we are here to connect you.</p>
        </div>

        <div class="org-tabs-container">
            <!-- Pure CSS Tabs -->
            <input type="radio" id="tab-mentor" name="mentorship-tabs" class="org-tab-input" checked>
            <input type="radio" id="tab-mentee" name="mentorship-tabs" class="org-tab-input">

            <div class="org-tab-nav">
                <label for="tab-mentor" class="org-tab-label">Become a Mentor</label>
                <label for="tab-mentee" class="org-tab-label">Request Mentorship</label>
            </div>

            <div class="org-tab-panels">
                <!-- Mentor Form Panel -->
                <div class="org-tab-panel" id="panel-mentor">
                    <div class="org-program-info">
                        <h3>About the Program</h3>
                        <p>SettleSmart connects experienced Indian-origin professionals in BC with newly arrived immigrants and students from India. Mentors support newcomers with career guidance, networking, and cultural adaptation.</p>

                        <div class="grid org-grid-2">
                            <div>
                                <h4 class="org-mentorship-heading-primary">Your Role as a Mentor:</h4>
                                <ul class="org-list-desc">
                                    <li>Volunteer-based, no legal or financial obligations</li>
                                    <li>Help mentees with career, settlement, or education goals</li>
                                    <li>Commit ~4–10 hours/month</li>
                                    <li>Maintain respectful, professional, and confidential interactions</li>
                                    <li>You can end your mentorship anytime</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="org-mentorship-heading-secondary">Impact:</h4>
                                <ul class="org-list-desc">
                                    <li>Share your experience to help build a stronger community</li>
                                    <li>Be part of a structured initiative supported by the Consulate General of India and community partners</li>
                                </ul>
                                <p class="org-mentor-highlight-note"><?php echo empower_icon( 'sparkles' ); ?> Help shape the lives of those newly arriving in BC</p>
                            </div>
                        </div>
                    </div>
                    <form action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="POST" class="org-modern-form org-ajax-form">
                        <input type="hidden" name="action" value="empower_submit_form">
                        <input type="hidden" name="form_type" value="mentor">
                        <?php wp_nonce_field('empower_form_nonce', 'nonce'); ?>

                        <div class="org-form-grid">
                            <div class="org-form-group">
                                <label for="m-firstname">First Name *</label>
                                <input type="text" id="m-firstname" name="first_name" required placeholder="John">
                            </div>
                            <div class="org-form-group">
                                <label for="m-lastname">Last Name *</label>
                                <input type="text" id="m-lastname" name="last_name" required placeholder="Doe">
                            </div>
                        </div>
                        <div class="org-form-grid">
                            <div class="org-form-group">
                                <label for="m-email">Email *</label>
                                <input type="email" id="m-email" name="email" required placeholder="john@example.com">
                            </div>
                            <div class="org-form-group">
                                <label for="m-phone">Phone Number *</label>
                                <input type="tel" id="m-phone" name="phone" required placeholder="(123) 456-7890">
                            </div>
                        </div>
                        <div class="org-form-group">
                            <label for="m-field">Your Professional Field / Area of Expertise *</label>
                            <input type="text" id="m-field" name="field" required placeholder="e.g., IT, Healthcare, Finance">
                        </div>
                        <div class="org-form-group">
                            <label>How many hours per month can you commit to mentorship? *</label>
                            <div class="org-radio-group">
                                <label><input type="radio" name="hours" value="3" required> 3 Hours</label>
                                <label><input type="radio" name="hours" value="5" required> 5 Hours</label>
                                <label><input type="radio" name="hours" value="7" required> 7 Hours</label>
                                <label><input type="radio" name="hours" value="10+" required> 10+ Hours</label>
                            </div>
                        </div>
                        <div class="org-form-group">
                            <label for="m-canada">How long have you been living in Canada?</label>
                            <select id="m-canada" name="canada_years">
                                <option value="">Select an option</option>
                                <option value="1-3">1-3 years</option>
                                <option value="3-5">3-5 years</option>
                                <option value="8-15">8-15 years</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="org-form-group">
                            <label for="m-role">Your current role in the industry?</label>
                            <input type="text" id="m-role" name="role" placeholder="e.g., Senior Software Engineer">
                        </div>
                        <div class="org-form-group">
                            <label for="m-why">Why are you interested in becoming a mentor?</label>
                            <textarea id="m-why" name="why" rows="4" placeholder="Share your motivation..."></textarea>
                        </div>
                        <button type="submit" class="org-btn org-btn-primary org-btn-submit-full">Submit Mentor Application</button>
                    </form>
                </div>

                <!-- Mentee Form Panel -->
                <div class="org-tab-panel" id="panel-mentee">
                    <div class="org-program-info">
                        <h3>About the Program</h3>
                        <p>SettleSmart offers free mentorship to Indian newcomers in BC. You’ll be paired with experienced professionals who can help you settle in, grow your network, and plan your career.</p>

                        <div class="grid org-grid-2">
                            <div>
                                <h4 class="org-mentorship-heading-primary">What You Can Expect:</h4>
                                <ul class="org-list-desc">
                                    <li>Free and voluntary participation</li>
                                    <li>Personalized guidance based on your background and needs</li>
                                    <li>Mentors can help with career, networking, education, and integration</li>
                                    <li>Respectful, confidential, and professional conversations</li>
                                    <li>You may end your mentorship at any time</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="org-mentorship-heading-secondary">Your Benefit:</h4>
                                <ul class="org-list-desc">
                                    <li>Get real-world insights from those who’ve already walked your path</li>
                                    <li>Build confidence, clarity, and connections as you navigate life in Canada</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <form action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="POST" class="org-modern-form org-ajax-form">
                        <input type="hidden" name="action" value="empower_submit_form">
                        <input type="hidden" name="form_type" value="mentee">
                        <?php wp_nonce_field('empower_form_nonce', 'nonce'); ?>

                        <div class="org-form-grid">
                            <div class="org-form-group">
                                <label for="me-firstname">First Name *</label>
                                <input type="text" id="me-firstname" name="first_name" required placeholder="Jane">
                            </div>
                            <div class="org-form-group">
                                <label for="me-lastname">Last Name *</label>
                                <input type="text" id="me-lastname" name="last_name" required placeholder="Doe">
                            </div>
                        </div>
                        <div class="org-form-grid">
                            <div class="org-form-group">
                                <label for="me-email">Email *</label>
                                <input type="email" id="me-email" name="email" required placeholder="jane@example.com">
                            </div>
                            <div class="org-form-group">
                                <label for="me-phone">Phone Number *</label>
                                <input type="tel" id="me-phone" name="phone" required placeholder="(123) 456-7890">
                            </div>
                        </div>
                        <div class="org-form-group">
                            <label for="me-college">College/University</label>
                            <input type="text" id="me-college" name="college" placeholder="e.g., University of British Columbia">
                        </div>
                        <div class="org-form-group">
                            <label>What kind of mentorship support are you looking for? *</label>
                            <div class="org-checkbox-group">
                                <label><input type="checkbox" name="support[]" value="career"> Career guidance</label>
                                <label><input type="checkbox" name="support[]" value="networking"> Networking and social connections</label>
                                <label><input type="checkbox" name="support[]" value="settlement"> Settlement support</label>
                                <label><input type="checkbox" name="support[]" value="education"> Education and credential advice</label>
                                <label><input type="checkbox" name="support[]" value="resume"> Resume/Interview preparation</label>
                            </div>
                        </div>
                        <div class="org-form-group">
                            <label for="me-bg">Your Professional or Study Background *</label>
                            <input type="text" id="me-bg" name="background" required placeholder="e.g., Business Administration Student">
                        </div>
                        <div class="org-form-group">
                            <label for="me-canada">How long have you been in Canada? *</label>
                            <input type="text" id="me-canada" name="canada_years" required placeholder="e.g., 6 months">
                        </div>
                        <div class="org-form-group">
                            <label for="me-expectations">What additional support or expectations do you have from this mentorship?</label>
                            <textarea id="me-expectations" name="expectations" rows="4" placeholder="Tell us more about your needs..."></textarea>
                        </div>
                        <button type="submit" class="org-btn org-btn-primary org-btn-submit-full">Submit Mentee Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>