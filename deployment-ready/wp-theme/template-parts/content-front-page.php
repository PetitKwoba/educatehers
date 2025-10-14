<?php
/**
 * Template part for displaying front page content
 *
 * @package EducateHers
 */
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-text">
            <h1><?php echo get_theme_mod('hero_title', __('Empowering Girls Through Education', 'educatehers')); ?></h1>
            <p><?php echo get_theme_mod('hero_subtitle', __('Building sustainable futures for girls and women in underserved communities through education, mentorship, and skills development.', 'educatehers')); ?></p>
            <div class="hero-cta">
                <a href="<?php echo esc_url(get_theme_mod('hero_primary_button_url', '#donate')); ?>" class="btn btn-primary btn-large">
                    <?php echo get_theme_mod('hero_primary_button_text', __('Support Our Cause', 'educatehers')); ?>
                </a>
                <a href="<?php echo esc_url(get_theme_mod('hero_secondary_button_url', '#learn-more')); ?>" class="btn btn-outline btn-large">
                    <?php echo get_theme_mod('hero_secondary_button_text', __('Learn More', 'educatehers')); ?>
                </a>
            </div>
        </div>
        <div class="hero-image">
            <?php 
            $hero_image = get_theme_mod('hero_image');
            if ($hero_image) : ?>
                <img src="<?php echo esc_url($hero_image); ?>" alt="<?php _e('Girls learning together', 'educatehers'); ?>">
            <?php else : ?>
                <div class="hero-placeholder">
                    <i class="fas fa-graduation-cap"></i>
                    <p><?php _e('Hero Image Placeholder', 'educatehers'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Impact Stats Section -->
<section class="impact-stats" id="impact">
    <div class="container">
        <h2><?php echo get_theme_mod('stats_title', __('Our Impact in Numbers', 'educatehers')); ?></h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number"><?php echo get_theme_mod('stat_1_number', '1,200+'); ?></div>
                <div class="stat-label"><?php echo get_theme_mod('stat_1_label', __('Girls Educated', 'educatehers')); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo get_theme_mod('stat_2_number', '50+'); ?></div>
                <div class="stat-label"><?php echo get_theme_mod('stat_2_label', __('Communities Reached', 'educatehers')); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo get_theme_mod('stat_3_number', '95%'); ?></div>
                <div class="stat-label"><?php echo get_theme_mod('stat_3_label', __('Program Completion Rate', 'educatehers')); ?></div>
            </div>
            <div class="stat-item">
                <div class="stat-number"><?php echo get_theme_mod('stat_4_number', '300+'); ?></div>
                <div class="stat-label"><?php echo get_theme_mod('stat_4_label', __('Scholarships Awarded', 'educatehers')); ?></div>
            </div>
        </div>
    </div>
</section>

<!-- Programs Overview -->
<section class="programs-preview" id="programs">
    <div class="container">
        <div class="section-header">
            <h2><?php _e('Our Programs', 'educatehers'); ?></h2>
            <p><?php _e('Comprehensive programs designed to address different aspects of girls\' education and empowerment', 'educatehers'); ?></p>
        </div>
        
        <div class="programs-grid">
            <?php
            // Get featured programs
            $programs = get_posts(array(
                'post_type' => 'programs',
                'numberposts' => 4,
                'meta_query' => array(
                    array(
                        'key' => '_program_featured',
                        'value' => '1',
                        'compare' => '='
                    )
                )
            ));
            
            if ($programs) :
                foreach ($programs as $program) :
                    $program_icon = get_post_meta($program->ID, '_program_icon', true);
                    ?>
                    <div class="program-card">
                        <div class="program-icon">
                            <?php if ($program_icon) : ?>
                                <i class="<?php echo esc_attr($program_icon); ?>"></i>
                            <?php else : ?>
                                <i class="fas fa-graduation-cap"></i>
                            <?php endif; ?>
                        </div>
                        <h3><?php echo get_the_title($program->ID); ?></h3>
                        <p><?php echo wp_trim_words(get_the_excerpt($program->ID), 20); ?></p>
                        <a href="<?php echo get_permalink($program->ID); ?>" class="program-link">
                            <?php _e('Learn More', 'educatehers'); ?>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <?php
                endforeach;
            else :
                // Fallback static programs
                ?>
                <div class="program-card">
                    <div class="program-icon"><i class="fas fa-laptop"></i></div>
                    <h3><?php _e('Digital Literacy', 'educatehers'); ?></h3>
                    <p><?php _e('Teaching essential computer and internet skills to bridge the digital divide.', 'educatehers'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('programs/digital-literacy'))); ?>" class="program-link">
                        <?php _e('Learn More', 'educatehers'); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="program-card">
                    <div class="program-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3><?php _e('Education Scholarships', 'educatehers'); ?></h3>
                    <p><?php _e('Financial support to ensure girls can complete their education without barriers.', 'educatehers'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('programs/education-scholarships'))); ?>" class="program-link">
                        <?php _e('Learn More', 'educatehers'); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="program-card">
                    <div class="program-icon"><i class="fas fa-users"></i></div>
                    <h3><?php _e('Mentorship Program', 'educatehers'); ?></h3>
                    <p><?php _e('Connecting girls with role models and professional guidance for career development.', 'educatehers'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('programs/mentorship'))); ?>" class="program-link">
                        <?php _e('Learn More', 'educatehers'); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="program-card">
                    <div class="program-icon"><i class="fas fa-home"></i></div>
                    <h3><?php _e('Safe Learning Spaces', 'educatehers'); ?></h3>
                    <p><?php _e('Creating secure environments where girls can learn and thrive without fear.', 'educatehers'); ?></p>
                    <a href="<?php echo esc_url(get_permalink(get_page_by_path('programs/safe-learning-spaces'))); ?>" class="program-link">
                        <?php _e('Learn More', 'educatehers'); ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <?php
            endif;
            ?>
        </div>
        
        <div class="section-cta">
            <a href="<?php echo esc_url(get_post_type_archive_link('programs')); ?>" class="btn btn-outline">
                <?php _e('View All Programs', 'educatehers'); ?>
            </a>
        </div>
    </div>
</section>

<!-- Success Stories -->
<section class="success-stories">
    <div class="container">
        <div class="section-header">
            <h2><?php _e('Success Stories', 'educatehers'); ?></h2>
            <p><?php _e('Real stories from the girls and women whose lives have been transformed through our programs', 'educatehers'); ?></p>
        </div>
        
        <div class="stories-grid">
            <?php
            // Get featured success stories
            $stories = get_posts(array(
                'post_type' => 'success_stories',
                'numberposts' => 3,
                'meta_query' => array(
                    array(
                        'key' => '_story_featured',
                        'value' => '1',
                        'compare' => '='
                    )
                )
            ));
            
            if ($stories) :
                foreach ($stories as $story) :
                    $story_image = get_the_post_thumbnail_url($story->ID, 'medium');
                    $person_age = get_post_meta($story->ID, '_story_person_age', true);
                    $person_location = get_post_meta($story->ID, '_story_person_location', true);
                    ?>
                    <div class="story-card">
                        <?php if ($story_image) : ?>
                            <div class="story-image">
                                <img src="<?php echo esc_url($story_image); ?>" alt="<?php echo esc_attr(get_the_title($story->ID)); ?>">
                            </div>
                        <?php endif; ?>
                        <div class="story-content">
                            <h3><?php echo get_the_title($story->ID); ?></h3>
                            <?php if ($person_age || $person_location) : ?>
                                <div class="story-meta">
                                    <?php if ($person_age) : ?>
                                        <span><?php printf(__('Age: %s', 'educatehers'), $person_age); ?></span>
                                    <?php endif; ?>
                                    <?php if ($person_location) : ?>
                                        <span><?php printf(__('Location: %s', 'educatehers'), $person_location); ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <p><?php echo wp_trim_words(get_the_excerpt($story->ID), 25); ?></p>
                            <a href="<?php echo get_permalink($story->ID); ?>" class="story-link">
                                <?php _e('Read Full Story', 'educatehers'); ?>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <?php
                endforeach;
            else :
                // Fallback content
                ?>
                <div class="story-card">
                    <div class="story-content">
                        <h3><?php _e('Amina\'s Journey', 'educatehers'); ?></h3>
                        <div class="story-meta">
                            <span><?php _e('Age: 16', 'educatehers'); ?></span>
                            <span><?php _e('Location: Nairobi', 'educatehers'); ?></span>
                        </div>
                        <p><?php _e('From struggling with basic literacy to becoming a coding enthusiast, Amina\'s transformation through our digital literacy program is truly inspiring.', 'educatehers'); ?></p>
                    </div>
                </div>
                <?php
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2><?php echo get_theme_mod('cta_title', __('Join Us in Making a Difference', 'educatehers')); ?></h2>
            <p><?php echo get_theme_mod('cta_subtitle', __('Every contribution, no matter how small, helps us reach more girls and create lasting change in communities.', 'educatehers')); ?></p>
            <div class="cta-buttons">
                <a href="<?php echo esc_url(get_theme_mod('cta_primary_button_url', '#donate')); ?>" class="btn btn-primary btn-large">
                    <?php echo get_theme_mod('cta_primary_button_text', __('Donate Now', 'educatehers')); ?>
                </a>
                <a href="<?php echo esc_url(get_theme_mod('cta_secondary_button_url', '#volunteer')); ?>" class="btn btn-outline btn-large">
                    <?php echo get_theme_mod('cta_secondary_button_text', __('Volunteer', 'educatehers')); ?>
                </a>
            </div>
        </div>
    </div>
</section>