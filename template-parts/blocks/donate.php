<!-- Donate Section -->
<section class="org-donate-section org-section-padding org-bg-light">
    <div class="org-container">

        <div class="org-section-title">
            <div class="org-program-badge">
                <?php echo empower_icon( 'heart' ); ?>
                Support Our Mission
            </div>
            <h2>Empower the Community</h2>
            <p>Your contributions directly fund language programs, skills training, settlement support, community meals, and networking events for newcomers and international students in British Columbia.</p>
        </div>

        <div class="donate-grid">

            <!-- Information Panel (Where your money goes) -->
            <div class="donate-info-panel">
                <h3>Your Impact in Action</h3>
                <p>Every dollar donated helps us build resources, foster connections, and provide critical assistance to those adjusting to life in BC.</p>

                <?php $donate_tiers = function_exists('get_field') ? get_field('donate_tiers', 'option') : []; ?>
                <?php if ( $donate_tiers ) : ?>
                <div class="impact-cards">
                    <?php foreach ( $donate_tiers as $tier ) : ?>
                    <div class="impact-card">
                        <div class="impact-card-val"><?php echo esc_html( $tier['tier_amount'] ); ?></div>
                        <div class="impact-card-text">
                            <strong><?php echo esc_html( $tier['tier_title'] ); ?></strong>
                            <span><?php echo esc_html( $tier['tier_text'] ); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="alternate-donate-methods hidden">
                    <h4>Other Ways to Donate</h4>
                    <p>You can also support us by sending an Interac e-Transfer to:</p>
                    <?php $donate_email = ( function_exists('get_field') ? get_field('contact_email', 'option') : '' ) ?: 'growwithempcom@gmail.com'; ?>
                    <div class="etransfer-badge">
                        <?php echo empower_icon( 'mail' ); ?><strong><?php echo esc_html( $donate_email ); ?></strong>
                    </div>
                    <p class="etransfer-note">Please include your name and contact info in the transfer notes if you would like a receipt.</p>
                </div>
            </div>

            <!-- Form Panel -->
            <div class="org-form-container donate-form-panel">
                <h3>Make a Pledge</h3>
                <p>Select an amount and fill out the details below to pledge your support. Our team will contact you to complete your contribution.</p>

                <form action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="POST" class="org-ajax-form">
                    <input type="hidden" name="action" value="empower_submit_form">
                    <input type="hidden" name="form_type" value="donate">
                    <?php wp_nonce_field('empower_form_nonce', 'nonce'); ?>

                    <!-- Amount Selection -->
                    <div class="org-form-group">
                        <label>Select Amount (CAD) *</label>
                        <div class="donate-amount-grid">
                            <label class="amount-option">
                                <input type="radio" name="amount" value="10" required>
                                <span class="amount-box">$10</span>
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="amount" value="25">
                                <span class="amount-box">$25</span>
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="amount" value="50">
                                <span class="amount-box">$50</span>
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="amount" value="100">
                                <span class="amount-box">$100</span>
                            </label>
                            <label class="amount-option">
                                <input type="radio" name="amount" value="custom">
                                <span class="amount-box">Custom</span>
                            </label>
                        </div>
                    </div>

                    <!-- Custom Amount Input -->
                    <div class="org-form-group" id="custom-amount-wrapper" style="display: none;">
                        <label for="donate-custom-amount">Custom Amount (CAD) *</label>
                        <div class="custom-amount-input-wrap">
                            <span class="currency-symbol">$</span>
                            <input type="number" id="donate-custom-amount" name="custom_amount" min="1" step="any" placeholder="Enter custom amount">
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="org-form-grid">
                        <div class="org-form-group">
                            <label for="donate-firstname">First Name *</label>
                            <input type="text" id="donate-firstname" name="first_name" required placeholder="John">
                        </div>
                        <div class="org-form-group">
                            <label for="donate-lastname">Last Name *</label>
                            <input type="text" id="donate-lastname" name="last_name" required placeholder="Doe">
                        </div>
                    </div>

                    <div class="org-form-grid">
                        <div class="org-form-group">
                            <label for="donate-email">Email Address *</label>
                            <input type="email" id="donate-email" name="email" required placeholder="john@example.com">
                        </div>
                        <div class="org-form-group">
                            <label for="donate-phone">Phone Number</label>
                            <input type="tel" id="donate-phone" name="phone" placeholder="(123) 456-7890">
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="org-form-group">
                        <label for="donate-message">Message / Dedication (Optional)</label>
                        <textarea id="donate-message" name="message" rows="4" placeholder="If you have a preference on how we use your donation, or would like to dedicate this contribution..."></textarea>
                    </div>

                    <div class="org-form-submit-right">
                        <button type="submit" class="org-btn org-btn-primary org-btn-submit-full">Pledge Donation</button>
                    </div>
                </form>
            </div>

        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radioOpts = document.querySelectorAll('input[name="amount"]');
        const customWrapper = document.getElementById('custom-amount-wrapper');
        const customInput = document.getElementById('donate-custom-amount');

        radioOpts.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'custom') {
                    customWrapper.style.display = 'block';
                    customInput.setAttribute('required', 'required');
                    customInput.focus();
                } else {
                    customWrapper.style.display = 'none';
                    customInput.removeAttribute('required');
                    customInput.value = '';
                }
            });
        });
    });
</script>