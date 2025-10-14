<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 *
 * @package EducateHers
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single') || elementor_theme_do_location('archive')) : ?>
        <?php 
        // Let Elementor handle the layout
        if (is_singular()) {
            elementor_theme_do_location('single');
        } else {
            elementor_theme_do_location('archive');
        }
        ?>
    <?php else : ?>
        <div class="container">
            <?php if (have_posts()) : ?>
                
                <?php if (is_home() && !is_front_page()) : ?>
                    <header class="page-header">
                        <h1 class="page-title screen-reader-text"><?php single_post_title(); ?></h1>
                    </header>
                <?php endif; ?>

                <?php if (is_front_page()) : ?>
                    <!-- Front Page Content -->
                    <?php get_template_part('template-parts/content', 'front-page'); ?>
                    
                <?php elseif (is_archive()) : ?>
                    <!-- Archive Header -->
                    <header class="page-header">
                        <?php
                        the_archive_title('<h1 class="page-title">', '</h1>');
                        the_archive_description('<div class="archive-description">', '</div>');
                        ?>
                    </header>
                    
                    <!-- Archive Content -->
                    <div class="posts-grid">
                        <?php
                        while (have_posts()) :
                            the_post();
                            get_template_part('template-parts/content', get_post_type());
                        endwhile;
                        ?>
                    </div>
                    
                    <?php
                    // Pagination
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('Previous', 'educatehers'),
                        'next_text' => __('Next', 'educatehers'),
                    ));
                    ?>
                    
                <?php else : ?>
                    <!-- Blog/Posts Listing -->
                    <div class="blog-header">
                        <h1><?php _e('Latest News & Updates', 'educatehers'); ?></h1>
                        <p><?php _e('Stay informed about our latest initiatives, success stories, and community impact.', 'educatehers'); ?></p>
                    </div>
                    
                    <div class="posts-grid">
                        <?php
                        while (have_posts()) :
                            the_post();
                            get_template_part('template-parts/content', 'post');
                        endwhile;
                        ?>
                    </div>
                    
                    <?php
                    // Pagination
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => __('Previous', 'educatehers'),
                        'next_text' => __('Next', 'educatehers'),
                    ));
                    ?>
                <?php endif; ?>

            <?php else : ?>
                
                <?php get_template_part('template-parts/content', 'none'); ?>
                
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main><!-- #main -->

<?php
get_sidebar();
get_footer();
?>