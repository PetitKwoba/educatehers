<?php
/**
 * The template for displaying all pages
 *
 * @package EducateHers
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single')) : ?>
        <?php elementor_theme_do_location('single'); ?>
    <?php else : ?>
        <div class="container">
            <?php
            while (have_posts()) :
                the_post();
                ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
                    <?php if (!is_front_page()) : ?>
                        <header class="entry-header">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="page-thumbnail">
                                    <?php the_post_thumbnail('large'); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                        </header>
                    <?php endif; ?>

                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages(array(
                            'before' => '<div class="page-links">' . __('Pages:', 'educatehers'),
                            'after'  => '</div>',
                        ));
                        ?>
                    </div>

                    <?php if (get_edit_post_link()) : ?>
                        <footer class="entry-footer">
                            <?php
                            edit_post_link(
                                sprintf(
                                    wp_kses(
                                        /* translators: %s: Post title. Only visible to screen readers. */
                                        __('Edit <span class="screen-reader-text">%s</span>', 'educatehers'),
                                        array(
                                            'span' => array(
                                                'class' => array(),
                                            ),
                                        )
                                    ),
                                    get_the_title()
                                ),
                                '<span class="edit-link">',
                                '</span>'
                            );
                            ?>
                        </footer>
                    <?php endif; ?>
                </article>

                <?php
                // If comments are open or we have at least one comment, load up the comment template.
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;

            endwhile; // End of the loop.
            ?>
        </div>
    <?php endif; ?>
</main><!-- #main -->

<?php
get_sidebar();
get_footer();
?>