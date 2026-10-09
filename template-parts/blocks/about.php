        <!-- About Section -->
        <section id="about" class="org-about-section org-bg-surface">
            <div class="org-container org-container-xl">
                <div class="org-grid-2">
                    <div class="org-about-image">
                        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/public/images/Our-Story.jpg" alt="Volunteers working together">
                    </div>
                    <div class="org-about-content">
                        <span class="org-section-subtitle subtitle-primary">Our Story</span>
                        <h2>Empower Community Service Society, Non-Profit Organization</h2>
                        <p>At Empower Community Services Society (<span class="org-highlight">EmpCom</span>), we believe that every person deserves the chance to succeed, belong, and contribute. Based in Surrey, British Columbia, <span class="org-highlight">EmpCom</span> is a volunteer-driven non-profit organization supporting students, newcomers, youth, and families through mentorship, education, and community engagement.</p>
                        <p>Our work is rooted in one simple idea — when people feel supported and connected, they flourish. Through practical programs, compassionate guidance, and meaningful partnerships, we help individuals take confident steps toward independence and success.</p>
                    </div>
                </div>

                <!-- Mission, Vision, Values - Full Width 3 Column Grid -->
                <div class="org-about-extras">

                    <!-- Mission Card -->
                    <div class="org-about-card">
                        <div class="org-about-card-bg-icon"><?php echo empower_icon( 'target' ); ?></div>
                        <div class="org-about-card-icon-wrapper wrapper-primary">
                            <?php echo empower_icon( 'target' ); ?>
                        </div>
                        <h4>Our Mission</h4>
                        <p>To empower individuals — especially newcomers, students, and families — to integrate, learn, and thrive through mentorship, skill development, and community connection.</p>
                    </div>

                    <!-- Vision Card -->
                    <div class="org-about-card">
                        <div class="org-about-card-bg-icon"><?php echo empower_icon( 'telescope' ); ?></div>
                        <div class="org-about-card-icon-wrapper wrapper-secondary">
                            <?php echo empower_icon( 'telescope' ); ?>
                        </div>
                        <h4>Our Vision</h4>
                        <p>A strong, inclusive community where everyone feels valued, supported, and empowered to reach their full potential.</p>
                    </div>

                    <!-- Core Values Card -->
                    <div class="org-about-card">
                        <div class="org-about-card-bg-icon"><?php echo empower_icon( 'sparkles' ); ?></div>
                        <div class="org-about-card-icon-wrapper wrapper-accent">
                            <?php echo empower_icon( 'sparkles' ); ?>
                        </div>
                        <h4 class="margin-lg">Our Core Values</h4>
                        <?php $core_values = function_exists('get_field') ? get_field('core_values', 'option') : []; ?>
                        <ul>
                            <?php foreach ( (array) $core_values as $val ) : ?>
                            <li><span><?php echo empower_icon( $val['value_icon'] ); ?></span> <?php echo esc_html( $val['value_title'] ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                </div>
            </div>
        </section>

        <!-- Detailed Core Values Section -->
        <section class="org-core-values-section org-bg-light">
            <div class="org-glow-blob-1"></div>
            <div class="org-glow-blob-2"></div>
            <div class="org-container">
                <div class="org-section-title">
                    <span class="org-section-subtitle subtitle-accent">Living Our Values</span>
                    <h2>What Drives Our Mission</h2>
                    <p>Our values define who we are, how we work, and the impact we strive to create every single day.</p>
                </div>
                
                <div class="org-values-grid">
                    <?php foreach ( (array) $core_values as $val ) :
                        $slug = sanitize_title( $val['value_title'] );
                    ?>
                    <div class="org-value-card val-<?php echo esc_attr( $slug ); ?>">
                        <span><?php echo empower_icon( $val['value_icon'] ); ?></span>
                        <h3><?php echo esc_html( $val['value_title'] ); ?></h3>
                        <?php if ( ! empty( $val['value_text'] ) ) : ?><p><?php echo esc_html( $val['value_text'] ); ?></p><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>