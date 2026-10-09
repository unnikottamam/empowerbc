<?php
/**
 * Section: Impact Areas grid
 *
 * Driven by the "Impact Areas" repeater under wp-admin → Site Settings.
 *
 * @package empower
 */

$impact_areas = function_exists( 'get_field' ) ? get_field( 'impact_areas', 'option' ) : [];

if ( $impact_areas ) : ?>
        <!-- Impact Areas Grid -->
        <section class="org-values-section">
            <div class="org-container">
                <div class="org-grid-5">
                    <?php foreach ( $impact_areas as $area ) : ?>
                    <div class="org-value-card">
                        <?php if ( ! empty( $area['area_icon'] ) ) : ?><div class="org-icon"><?php echo empower_icon( $area['area_icon'] ); ?></div><?php endif; ?>
                        <h3><?php echo esc_html( $area['area_title'] ); ?></h3>
                        <?php if ( ! empty( $area['area_text'] ) ) : ?><p><?php echo esc_html( $area['area_text'] ); ?></p><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
<?php endif;
