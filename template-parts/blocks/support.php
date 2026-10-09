        <!-- Ways to Give / Support Section -->
        <section id="support" class="org-support-section">
            <div class="org-container">
                <div class="org-section-title">
                    <h2>Your Community Needs You</h2>
                    <p>Every act of kindness matters. At <span class="org-highlight">EmpCom</span>, we make it easy for you to contribute your time, skills, or resources to create lasting impact.</p>
                </div>
                <?php $support_cards = function_exists('get_field') ? get_field('support_cards', 'option') : []; ?>
                <?php if ( $support_cards ) : ?>
                <div class="org-support-grid max-w-3xl mx-auto">
                    <?php foreach ( $support_cards as $card ) :
                        $url = trim( (string) ( $card['card_btn_url'] ?? '' ) );
                        $href = ( $url !== '' && $url[0] === '/' ) ? home_url( $url ) : ( $url ?: '#' );
                    ?>
                    <div class="org-support-card">
                        <?php if ( ! empty( $card['card_icon'] ) ) : ?><div class="org-icon"><?php echo empower_icon( $card['card_icon'] ); ?></div><?php endif; ?>
                        <h3><?php echo esc_html( $card['card_title'] ); ?></h3>
                        <?php if ( ! empty( $card['card_text'] ) ) : ?><p><?php echo esc_html( $card['card_text'] ); ?></p><?php endif; ?>
                        <?php if ( ! empty( $card['card_btn_label'] ) ) : ?><a href="<?php echo esc_url( $href ); ?>" class="org-btn org-btn-outline"><?php echo esc_html( $card['card_btn_label'] ); ?></a><?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="org-support-footer">
                    <p class="text-accent">Whether you give one hour or one month, your contribution empowers someone else to take their next step forward.</p>
                </div>
            </div>
        </section>