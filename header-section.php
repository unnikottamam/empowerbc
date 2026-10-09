<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <!-- Inline styles to fix custom logo sizing within our template -->
    <style>
        .org-header .org-logo img.custom-logo {
            height: 66px;
            width: 260px;
            object-fit: contain;
            object-position: left center;
        }

        @media (max-width: 768px) {
            .org-header .org-logo img.custom-logo {
                height: 46px;
                width: 180px;
            }
        }

        .org-footer-brand .org-logo img.custom-logo {
            max-height: 45px;
            width: auto;
        }

        .org-logo a {
            display: flex;
            align-items: center;
        }
    </style>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <div class="modern-org-template">

        <!-- Header & Top Bar -->
        <header class="org-header">
            <div class="org-main-nav">
                <div class="org-logo">
                    <?php
                    if (function_exists('the_custom_logo') && has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        echo '<a href="' . esc_url(home_url('/')) . '" style="color: inherit; text-decoration: none;">Empower</a>';
                    }
                    ?>
                </div>
                <button class="org-mobile-menu-btn" aria-label="Toggle Menu" style="display: none; background: none; border: none; cursor: pointer; color: var(--org-dark); position: relative; z-index: 1002;">
                    <svg class="hamburger-icon" viewBox="0 0 24 24" width="28" height="28" stroke="currentColor" stroke-width="2" fill="none">
                        <line x1="4" y1="6" x2="20" y2="6"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="18" x2="20" y2="18"></line>
                    </svg>
                    <svg class="close-icon" viewBox="0 0 24 24" width="28" height="28" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
                <nav class="org-nav-links">
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary',
                            'container'      => false,
                            'items_wrap'     => '%3$s',
                            'walker'         => new EMPOWER_Walker_Nav_Simple(),
                            'fallback_cb'    => '__return_false',
                        )
                    );
                    ?>
                    <a href="<?php echo home_url('/donate'); ?>" class="org-btn org-btn-primary">Donate</a>
                </nav>
            </div>
        </header>