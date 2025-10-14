<?php
/**
 * The template for displaying all single posts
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
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
                    <header class="entry-header">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="entry-meta">
                            <span class="posted-on">
                                <i class="fas fa-calendar-alt"></i>
                                <time datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                                    <?php echo get_the_date(); ?>
                                </time>
                            </span>
                            
                            <?php if (get_the_category()) : ?>
                                <span class="cat-links">
                                    <i class="fas fa-folder"></i>
                                    <?php the_category(', '); ?>
                                </span>
                            <?php endif; ?>
                            
                            <?php if (get_the_tags()) : ?>
                                <span class="tags-links">
                                    <i class="fas fa-tags"></i>
                                    <?php the_tags('', ', '); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                    </header>

                    <div class="entry-content">
                        <?php
                        the_content();

                        wp_link_pages(array(
                            'before' => '<div class="page-links">' . __('Pages:', 'educatehers'),
                            'after'  => '</div>',
                        ));
                        ?>
                    </div>

                    <footer class="entry-footer">
                        <?php
                        // Share buttons
                        $post_url = get_permalink();
                        $post_title = get_the_title();
                        ?>
                        <div class="social-share">
                            <h4><?php _e('Share this post:', 'educatehers'); ?></h4>
                            <div class="share-buttons">
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($post_url); ?>" target="_blank" rel="noopener" class="share-btn facebook">
                                    <i class="fab fa-facebook-f"></i> Facebook
                                </a>
                                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($post_url); ?>&text=<?php echo urlencode($post_title); ?>" target="_blank" rel="noopener" class="share-btn twitter">
                                    <i class="fab fa-twitter"></i> Twitter
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($post_url); ?>" target="_blank" rel="noopener" class="share-btn linkedin">
                                    <i class="fab fa-linkedin-in"></i> LinkedIn
                                </a>
                                <a href="mailto:?subject=<?php echo urlencode($post_title); ?>&body=<?php echo urlencode($post_url); ?>" class="share-btn email">
                                    <i class="fas fa-envelope"></i> Email
                                </a>
                            </div>
                        </div>
                    </footer>
                </article>

                <?php
                // Author bio
                if (get_the_author_meta('description')) :
                    ?>
                    <div class="author-bio">
                        <div class="author-avatar">
                            <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
                        </div>
                        <div class="author-info">
                            <h4><?php printf(__('About %s', 'educatehers'), get_the_author()); ?></h4>
                            <p><?php echo wp_kses_post(get_the_author_meta('description')); ?></p>
                        </div>
                    </div>
                    <?php
                endif;

                // Navigation to next/previous posts
                the_post_navigation(array(
                    'prev_text' => '<span class="nav-subtitle">' . __('Previous:', 'educatehers') . '</span> <span class="nav-title">%title</span>',
                    'next_text' => '<span class="nav-subtitle">' . __('Next:', 'educatehers') . '</span> <span class="nav-title">%title</span>',
                ));

                // Related posts
                $related_posts = get_posts(array(
                    'category__in'   => wp_get_post_categories(get_the_ID()),
                    'numberposts'    => 3,
                    'post__not_in'   => array(get_the_ID()),
                    'orderby'        => 'rand'
                ));

                if ($related_posts) :
                    ?>
                    <div class="related-posts">
                        <h3><?php _e('Related Posts', 'educatehers'); ?></h3>
                        <div class="related-posts-grid">
                            <?php foreach ($related_posts as $related_post) : ?>
                                <article class="related-post">
                                    <?php if (has_post_thumbnail($related_post->ID)) : ?>
                                        <div class="related-post-thumbnail">
                                            <a href="<?php echo get_permalink($related_post->ID); ?>">
                                                <?php echo get_the_post_thumbnail($related_post->ID, 'medium'); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="related-post-content">
                                        <h4><a href="<?php echo get_permalink($related_post->ID); ?>"><?php echo get_the_title($related_post->ID); ?></a></h4>
                                        <div class="related-post-meta">
                                            <time datetime="<?php echo esc_attr(get_the_date('c', $related_post->ID)); ?>">
                                                <?php echo get_the_date('', $related_post->ID); ?>
                                            </time>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php
                endif;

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