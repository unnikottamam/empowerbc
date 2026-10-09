<?php

/**
 * Site header
 *
 * Outputs the <head>, <body> open, skip link, and sticky navigation header.
 * The primary nav is rendered once: it becomes a CSS horizontal nav on desktop
 * and a JS slide-in drawer on mobile — no duplicate markup.
 *
 * @package empower
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<a class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[100] btn-primary btn-sm"
		href="#primary">
		<?php esc_html_e('Skip to content', 'empower'); ?>
	</a>

	<header
		id="site-header"
		class="sticky top-0 z-50 w-full bg-primary-dark transition-shadow duration-300 overflow-visible">
		<div class="container-site overflow-visible">
			<div class="flex items-end justify-between h-[80px]">

				<?php if (has_custom_logo()) : ?>
					<div class="custom-logo-wrap flex-shrink-0">
						<?php the_custom_logo(); ?>
					</div>
				<?php endif; ?>


				<div
					id="nav-drawer"
					class="fixed top-0 right-0 h-full w-72 bg-white z-50 flex flex-col shadow-2xl
				       translate-x-full transition-transform duration-300 ease-[cubic-bezier(0.32,0.72,0,1)]
				       lg:static lg:h-full lg:w-auto lg:translate-x-0 lg:shadow-none lg:bg-transparent
				       lg:flex-row lg:items-stretch lg:transition-none">

					<div class="flex items-center justify-between px-4 h-16 border-b border-gray-100 flex-shrink-0 lg:hidden">
						<span class="text-xs font-semibold text-muted uppercase tracking-widest">
							<?php esc_html_e('Menu', 'empower'); ?>
						</span>
						<button
							id="menu-close"
							class="flex items-center justify-center w-12 h-12 rounded-lg
						       text-muted hover:bg-gray-100 hover:text-dark transition-colors duration-150"
							aria-label="<?php esc_attr_e('Close menu', 'empower'); ?>">
							<?php echo empower_icon('x', 'w-6 h-6', 'aria-hidden="true"'); ?>
						</button>
					</div>

					<nav
						class="flex-1 overflow-y-auto px-3 py-3
					       lg:flex lg:gap-0 lg:items-stretch lg:self-stretch
					       lg:overflow-visible lg:flex-none lg:px-0 lg:py-0"
						aria-label="<?php esc_attr_e('Primary', 'empower'); ?>">
						<?php
						wp_nav_menu([
							'theme_location' => 'primary',
							'container'      => false,
							'items_wrap'     => '%3$s',
							'fallback_cb'    => false,
							'walker'         => new EMPOWER_Walker_Nav_Primary(),
						]);
						?>
					</nav>
				</div>


				<button
					id="menu-open"
					class="lg:hidden flex items-center justify-center w-16 h-16 rounded-lg
				       text-white hover:bg-white/10 transition-colors duration-150"
					aria-label="<?php esc_attr_e('Open navigation menu', 'empower'); ?>"
					aria-controls="nav-drawer"
					aria-expanded="false">
					<?php echo empower_icon('menu', 'w-8 h-8', 'aria-hidden="true"'); ?>
				</button>

			</div>
		</div>
	</header>

	<div
		id="drawer-overlay"
		class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40
	       opacity-0 invisible transition-all duration-300 lg:hidden"
		aria-hidden="true"></div>