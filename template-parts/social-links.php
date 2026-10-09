<?php
/**
 * Template part for rendering social media links
 *
 * @package empower
 */
$social_links = function_exists('get_field') ? (get_field('social_links', 'option') ?: []) : [];
$class = isset($args['class']) ? $args['class'] : '';
$style = isset($args['style']) ? $args['style'] : '';

if (!empty($social_links)) : ?>
    <div class="org-social-links-container <?php echo esc_attr($class); ?>" style="<?php echo esc_attr($style); ?>">
        <?php foreach ($social_links as $row) :
            $platform = sanitize_key($row['platform'] ?? '');
            $url = esc_url($row['url'] ?? '');
            $icon = empower_social_icon($platform);
            $label = empower_social_label($platform);
            if (!$url || !$icon) continue;
            ?>
            <a href="<?php echo $url; ?>"
               class="org-social-link-item"
               aria-label="<?php echo esc_attr($label); ?>"
               target="_blank" rel="noopener noreferrer">
                <span><?php echo $icon; ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
