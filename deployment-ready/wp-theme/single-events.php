<?php
/**
 * The template for displaying all single events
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
                
                // Get event meta data
                $event_date = get_post_meta(get_the_ID(), '_event_date', true);
                $event_time = get_post_meta(get_the_ID(), '_event_time', true);
                $event_location = get_post_meta(get_the_ID(), '_event_location', true);
                $event_type = get_post_meta(get_the_ID(), '_event_type', true);
                $event_capacity = get_post_meta(get_the_ID(), '_event_capacity', true);
                $registration_url = get_post_meta(get_the_ID(), '_event_registration_url', true);
                $contact_email = get_post_meta(get_the_ID(), '_event_contact_email', true);
                $contact_phone = get_post_meta(get_the_ID(), '_event_contact_phone', true);
                
                // Format date
                $formatted_date = '';
                $formatted_day = '';
                $event_status = 'upcoming';
                if ($event_date) {
                    $date_obj = DateTime::createFromFormat('Y-m-d', $event_date);
                    if ($date_obj) {
                        $formatted_date = $date_obj->format('F j, Y');
                        $formatted_day = $date_obj->format('l');
                        $event_status = $date_obj < new DateTime() ? 'past' : 'upcoming';
                    }
                }
                ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('single-event'); ?>>
                    <header class="entry-header">
                        <div class="event-header-meta">
                            <nav class="breadcrumb">
                                <a href="<?php echo esc_url(home_url('/')); ?>"><?php _e('Home', 'educatehers'); ?></a>
                                <span class="separator">/</span>
                                <a href="<?php echo esc_url(get_post_type_archive_link('events')); ?>"><?php _e('Events', 'educatehers'); ?></a>
                                <span class="separator">/</span>
                                <span class="current"><?php the_title(); ?></span>
                            </nav>
                            
                            <?php if ($event_type) : ?>
                                <span class="event-type-badge <?php echo esc_attr($event_type); ?>">
                                    <?php echo esc_html(ucfirst($event_type)); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                        
                        <div class="event-summary-meta">
                            <?php if ($formatted_date) : ?>
                                <div class="event-date-large">
                                    <span class="day"><?php echo esc_html($formatted_day); ?></span>
                                    <span class="date"><?php echo esc_html($formatted_date); ?></span>
                                    <?php if ($event_time) : ?>
                                        <span class="time"><?php echo esc_html($event_time); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="event-quick-info">
                                <?php if ($event_location) : ?>
                                    <div class="quick-info-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?php echo esc_html($event_location); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($event_capacity) : ?>
                                    <div class="quick-info-item">
                                        <i class="fas fa-users"></i>
                                        <span><?php printf(__('Capacity: %s', 'educatehers'), esc_html($event_capacity)); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($event_status === 'past') : ?>
                                    <div class="quick-info-item">
                                        <span class="event-status past"><?php _e('This event has ended', 'educatehers'); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="event-featured-image">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>
                    </header>

                    <div class="event-content-wrapper">
                        <div class="event-main-content">
                            <div class="entry-content">
                                <?php
                                the_content();

                                wp_link_pages(array(
                                    'before' => '<div class="page-links">' . __('Pages:', 'educatehers'),
                                    'after'  => '</div>',
                                ));
                                ?>
                            </div>
                            
                            <!-- Event Gallery -->
                            <?php
                            $gallery_images = get_post_meta(get_the_ID(), '_event_gallery', true);
                            if ($gallery_images) :
                                $images = explode(',', $gallery_images);
                                if (count($images) > 0) :
                                    ?>
                                    <div class="event-gallery">
                                        <h3><?php _e('Event Gallery', 'educatehers'); ?></h3>
                                        <div class="gallery-grid">
                                            <?php foreach ($images as $image_id) :
                                                $image = wp_get_attachment_image_src($image_id, 'medium');
                                                $image_full = wp_get_attachment_image_src($image_id, 'full');
                                                if ($image) :
                                                    ?>
                                                    <a href="<?php echo esc_url($image_full[0]); ?>" class="gallery-item" data-lightbox="event-gallery">
                                                        <img src="<?php echo esc_url($image[0]); ?>" alt="<?php echo esc_attr(get_post_meta($image_id, '_wp_attachment_image_alt', true)); ?>">
                                                    </a>
                                                    <?php
                                                endif;
                                            endforeach; ?>
                                        </div>
                                    </div>
                                    <?php
                                endif;
                            endif;
                            ?>
                        </div>
                        
                        <aside class="event-sidebar">
                            <!-- Registration/Contact Card -->
                            <div class="event-info-card">
                                <h3><?php _e('Event Information', 'educatehers'); ?></h3>
                                
                                <?php if ($registration_url && $event_status === 'upcoming') : ?>
                                    <div class="registration-section">
                                        <a href="<?php echo esc_url($registration_url); ?>" class="btn btn-primary btn-large btn-full" target="_blank" rel="noopener">
                                            <?php _e('Register Now', 'educatehers'); ?>
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="event-details">
                                    <?php if ($formatted_date) : ?>
                                        <div class="detail-item">
                                            <i class="fas fa-calendar-alt"></i>
                                            <div>
                                                <strong><?php _e('Date', 'educatehers'); ?></strong>
                                                <span><?php echo esc_html($formatted_date); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($event_time) : ?>
                                        <div class="detail-item">
                                            <i class="fas fa-clock"></i>
                                            <div>
                                                <strong><?php _e('Time', 'educatehers'); ?></strong>
                                                <span><?php echo esc_html($event_time); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($event_location) : ?>
                                        <div class="detail-item">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <div>
                                                <strong><?php _e('Location', 'educatehers'); ?></strong>
                                                <span><?php echo esc_html($event_location); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($event_capacity) : ?>
                                        <div class="detail-item">
                                            <i class="fas fa-users"></i>
                                            <div>
                                                <strong><?php _e('Capacity', 'educatehers'); ?></strong>
                                                <span><?php echo esc_html($event_capacity); ?></span>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($contact_email || $contact_phone) : ?>
                                    <div class="contact-section">
                                        <h4><?php _e('Contact Information', 'educatehers'); ?></h4>
                                        <?php if ($contact_email) : ?>
                                            <div class="contact-item">
                                                <i class="fas fa-envelope"></i>
                                                <a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if ($contact_phone) : ?>
                                            <div class="contact-item">
                                                <i class="fas fa-phone"></i>
                                                <a href="tel:<?php echo esc_attr(str_replace(' ', '', $contact_phone)); ?>"><?php echo esc_html($contact_phone); ?></a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Share buttons -->
                                <div class="share-section">
                                    <h4><?php _e('Share this event:', 'educatehers'); ?></h4>
                                    <div class="share-buttons">
                                        <?php
                                        $event_url = get_permalink();
                                        $event_title = get_the_title();
                                        ?>
                                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($event_url); ?>" target="_blank" rel="noopener" class="share-btn facebook">
                                            <i class="fab fa-facebook-f"></i>
                                        </a>
                                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($event_url); ?>&text=<?php echo urlencode($event_title); ?>" target="_blank" rel="noopener" class="share-btn twitter">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($event_url); ?>" target="_blank" rel="noopener" class="share-btn linkedin">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                        <a href="mailto:?subject=<?php echo urlencode($event_title); ?>&body=<?php echo urlencode($event_url); ?>" class="share-btn email">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    </div>
                </article>

                <?php
                // Navigation to next/previous events
                $prev_post = get_previous_post();
                $next_post = get_next_post();
                
                if ($prev_post || $next_post) :
                    ?>
                    <nav class="event-navigation">
                        <div class="nav-links">
                            <?php if ($prev_post) : ?>
                                <div class="nav-previous">
                                    <a href="<?php echo get_permalink($prev_post->ID); ?>" rel="prev">
                                        <span class="nav-direction"><?php _e('Previous Event', 'educatehers'); ?></span>
                                        <span class="nav-title"><?php echo get_the_title($prev_post->ID); ?></span>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($next_post) : ?>
                                <div class="nav-next">
                                    <a href="<?php echo get_permalink($next_post->ID); ?>" rel="next">
                                        <span class="nav-direction"><?php _e('Next Event', 'educatehers'); ?></span>
                                        <span class="nav-title"><?php echo get_the_title($next_post->ID); ?></span>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </nav>
                    <?php
                endif;

                // Related events
                $related_events = get_posts(array(
                    'post_type'      => 'events',
                    'numberposts'    => 3,
                    'post__not_in'   => array(get_the_ID()),
                    'meta_query'     => array(
                        array(
                            'key'     => '_event_type',
                            'value'   => $event_type,
                            'compare' => '='
                        )
                    ),
                    'orderby'        => 'meta_value',
                    'meta_key'       => '_event_date',
                    'order'          => 'ASC'
                ));

                if ($related_events) :
                    ?>
                    <div class="related-events">
                        <h3><?php _e('Related Events', 'educatehers'); ?></h3>
                        <div class="related-events-grid">
                            <?php foreach ($related_events as $related_event) :
                                $related_date = get_post_meta($related_event->ID, '_event_date', true);
                                $related_location = get_post_meta($related_event->ID, '_event_location', true);
                                ?>
                                <article class="related-event">
                                    <?php if (has_post_thumbnail($related_event->ID)) : ?>
                                        <div class="related-event-image">
                                            <a href="<?php echo get_permalink($related_event->ID); ?>">
                                                <?php echo get_the_post_thumbnail($related_event->ID, 'medium'); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="related-event-content">
                                        <h4><a href="<?php echo get_permalink($related_event->ID); ?>"><?php echo get_the_title($related_event->ID); ?></a></h4>
                                        <div class="related-event-meta">
                                            <?php if ($related_date) : ?>
                                                <span class="event-date">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <?php echo date('M j, Y', strtotime($related_date)); ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($related_location) : ?>
                                                <span class="event-location">
                                                    <i class="fas fa-map-marker-alt"></i>
                                                    <?php echo esc_html($related_location); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php
                endif;

            endwhile; // End of the loop.
            ?>
        </div>
    <?php endif; ?>
</main><!-- #main -->

<?php
get_footer();
?>