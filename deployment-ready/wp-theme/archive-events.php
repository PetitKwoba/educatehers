<?php
/**
 * The template for displaying archive pages for Events
 *
 * @package EducateHers
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('archive')) : ?>
        <?php elementor_theme_do_location('archive'); ?>
    <?php else : ?>
        <div class="container">
            <header class="page-header">
                <h1 class="page-title"><?php _e('Upcoming Events', 'educatehers'); ?></h1>
                <p class="page-description"><?php _e('Join us at our upcoming events and be part of the change we\'re creating in communities across Kenya.', 'educatehers'); ?></p>
            </header>

            <!-- Event Filters -->
            <div class="event-filters">
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all"><?php _e('All Events', 'educatehers'); ?></button>
                    <button class="filter-btn" data-filter="upcoming"><?php _e('Upcoming', 'educatehers'); ?></button>
                    <button class="filter-btn" data-filter="workshop"><?php _e('Workshops', 'educatehers'); ?></button>
                    <button class="filter-btn" data-filter="fundraising"><?php _e('Fundraising', 'educatehers'); ?></button>
                    <button class="filter-btn" data-filter="community"><?php _e('Community', 'educatehers'); ?></button>
                </div>
                
                <div class="filter-search">
                    <form class="event-search-form" method="get">
                        <input type="search" name="event_search" placeholder="<?php _e('Search events...', 'educatehers'); ?>" value="<?php echo isset($_GET['event_search']) ? esc_attr($_GET['event_search']) : ''; ?>">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
            </div>

            <?php if (have_posts()) : ?>
                <div class="events-grid" id="events-container">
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
                        
                        // Format date
                        $formatted_date = '';
                        $event_status = 'upcoming';
                        if ($event_date) {
                            $date_obj = DateTime::createFromFormat('Y-m-d', $event_date);
                            if ($date_obj) {
                                $formatted_date = $date_obj->format('M j, Y');
                                $event_status = $date_obj < new DateTime() ? 'past' : 'upcoming';
                            }
                        }
                        ?>
                        
                        <article class="event-card" data-category="<?php echo esc_attr($event_type); ?>" data-status="<?php echo esc_attr($event_status); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="event-image">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium_large'); ?>
                                    </a>
                                    <?php if ($event_status === 'past') : ?>
                                        <span class="event-status past"><?php _e('Past Event', 'educatehers'); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="event-content">
                                <div class="event-meta">
                                    <?php if ($formatted_date) : ?>
                                        <span class="event-date">
                                            <i class="fas fa-calendar-alt"></i>
                                            <?php echo esc_html($formatted_date); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($event_time) : ?>
                                        <span class="event-time">
                                            <i class="fas fa-clock"></i>
                                            <?php echo esc_html($event_time); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($event_location) : ?>
                                        <span class="event-location">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <?php echo esc_html($event_location); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($event_type) : ?>
                                        <span class="event-type <?php echo esc_attr($event_type); ?>">
                                            <?php echo esc_html(ucfirst($event_type)); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <h2 class="event-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                
                                <div class="event-excerpt">
                                    <?php the_excerpt(); ?>
                                </div>
                                
                                <div class="event-footer">
                                    <?php if ($event_capacity) : ?>
                                        <span class="event-capacity">
                                            <i class="fas fa-users"></i>
                                            <?php printf(__('Capacity: %s', 'educatehers'), esc_html($event_capacity)); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <div class="event-actions">
                                        <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-small">
                                            <?php _e('Learn More', 'educatehers'); ?>
                                        </a>
                                        
                                        <?php if ($registration_url && $event_status === 'upcoming') : ?>
                                            <a href="<?php echo esc_url($registration_url); ?>" class="btn btn-primary btn-small" target="_blank" rel="noopener">
                                                <?php _e('Register', 'educatehers'); ?>
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </article>
                        
                        <?php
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
                
                <div class="no-events">
                    <div class="no-events-content">
                        <i class="fas fa-calendar-times"></i>
                        <h3><?php _e('No Events Found', 'educatehers'); ?></h3>
                        <p><?php _e('There are currently no events scheduled. Please check back later or subscribe to our newsletter to stay updated.', 'educatehers'); ?></p>
                        
                        <div class="no-events-actions">
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
                                <?php _e('Return Home', 'educatehers'); ?>
                            </a>
                        </div>
                    </div>
                </div>
                
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main><!-- #main -->

<?php
get_sidebar();
get_footer();
?>