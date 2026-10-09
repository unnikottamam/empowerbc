        <!-- Impact Section -->
        <section id="impact" class="org-impact-section">
            <!-- Dynamic Background elements instead of just a static image -->
            <div class="org-impact-bg-image"></div>
            <div class="org-impact-glow-left"></div>
            <div class="org-impact-glow-right"></div>

            <div class="org-container">
                <div class="org-impact-header">
                    <span class="org-impact-badge">Supporting Newcomers. Building Community.</span>
                    <h2 class="org-impact-title">EMPOWER'S IMPACT</h2>
                </div>

                <!-- Modern Full-Width Glassmorphism Bar -->
                <?php $impact_stats = function_exists('get_field') ? get_field('impact_stats', 'option') : []; ?>
                <?php if ( $impact_stats ) : ?>
                <div class="org-impact-modern-bar">
                    <?php foreach ( $impact_stats as $stat ) : ?>
                    <div class="org-impact-stat">
                        <h3<?php echo ! empty( $stat['stat_style'] ) ? ' class="' . esc_attr( $stat['stat_style'] ) . '"' : ''; ?>><?php echo esc_html( $stat['stat_value'] ); ?></h3>
                        <p><?php echo esc_html( $stat['stat_label'] ); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </section>

