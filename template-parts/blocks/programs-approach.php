<?php
/**
 * Section: Our Community Impact Model (approach pillars)
 *
 * Driven by the "Approach Pillars" repeater under wp-admin → Site Settings.
 * Step numbers (01, 02, …) are generated automatically from the order.
 *
 * @package empower
 */

$approach_pillars = function_exists( 'get_field' ) ? get_field( 'approach_pillars', 'option' ) : [];

if ( $approach_pillars ) : ?>
        <!-- Programs Approach Section -->
        <section class="org-programs-approach org-section-padding">
            <div class="org-container">
                <div class="org-section-title">
                    <h2>Our Community Impact Model</h2>
                    <p>Our three-pillar approach to creating lasting, positive change in the community.</p>
                </div>

                <div class="org-grid-3">
                    <?php foreach ( $approach_pillars as $i => $pillar ) : ?>
                    <div class="org-approach-card">
                        <div class="org-approach-step"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></div>
                        <?php if ( ! empty( $pillar['pillar_icon'] ) ) : ?><div class="org-approach-icon"><?php echo empower_icon( $pillar['pillar_icon'] ); ?></div><?php endif; ?>
                        <h3><?php echo esc_html( $pillar['pillar_title'] ); ?></h3>
                        <?php if ( ! empty( $pillar['pillar_text'] ) ) : ?><p><?php echo esc_html( $pillar['pillar_text'] ); ?></p><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
<?php endif;
