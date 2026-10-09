<?php
// Disable parallax for single posts/CPTs, taxonomies, categories, and archives
$is_no_parallax = is_single() || is_archive() || is_home() || is_search();
$header_classes = 'org-page-header';
if ( ! $is_no_parallax ) {
    $header_classes .= ' org-parallax-bg';
}
?>
        <!-- Page Header Section -->
        <section class="<?php echo esc_attr( $header_classes ); ?>" style="background-image: url('<?php echo has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(), 'full') : get_template_directory_uri() . '/public/images/empcom-banner.jpg'; ?>');">
            <div class="org-page-header-overlay"></div>
            <div class="org-container org-page-header-content">
                <h1 class="text-light-light"><?php the_title(); ?></h1>
                <div class="org-breadcrumbs">
                    <a href="<?php echo home_url(); ?>">Home</a>
                    <span class="org-breadcrumb-separator">/</span>
                    <span class="org-breadcrumb-current"><?php the_title(); ?></span>
                </div>
            </div>
        </section>