<?php
/**
 * EducateHers Custom Elementor Widgets
 * 
 * @package EducateHers_Kenya
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * EducateHers Donation Widget
 */
class EducateHers_Donation_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'educatehers_donation';
    }
    
    public function get_title() {
        return esc_html__('EducateHers Donation', 'educatehers');
    }
    
    public function get_icon() {
        return 'eicon-heart';
    }
    
    public function get_categories() {
        return ['educatehers'];
    }
    
    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Donation Content', 'educatehers'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'educatehers'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Support Our Mission', 'educatehers'),
                'placeholder' => esc_html__('Type your title here', 'educatehers'),
            ]
        );
        
        $this->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'educatehers'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => esc_html__('Your donation helps empower girls through education.', 'educatehers'),
                'placeholder' => esc_html__('Type your description here', 'educatehers'),
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        echo '<div class="educatehers-donation-widget">';
        echo '<h3>' . esc_html($settings['title']) . '</h3>';
        echo '<p>' . esc_html($settings['description']) . '</p>';
        
        // Add donation form shortcode or HTML here
        if (function_exists('give_get_forms')) {
            $forms = give_get_forms();
            if (!empty($forms)) {
                echo do_shortcode('[give_form id="' . $forms[0]->ID . '"]');
            }
        } else {
            echo '<div class="donation-placeholder">';
            echo '<p>' . esc_html__('Install GiveWP plugin to enable donations.', 'educatehers') . '</p>';
            echo '</div>';
        }
        
        echo '</div>';
    }
}

/**
 * EducateHers Events Widget
 */
class EducateHers_Events_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'educatehers_events';
    }
    
    public function get_title() {
        return esc_html__('EducateHers Events', 'educatehers');
    }
    
    public function get_icon() {
        return 'eicon-calendar';
    }
    
    public function get_categories() {
        return ['educatehers'];
    }
    
    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Events Content', 'educatehers'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'educatehers'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Upcoming Events', 'educatehers'),
                'placeholder' => esc_html__('Type your title here', 'educatehers'),
            ]
        );
        
        $this->add_control(
            'events_count',
            [
                'label' => esc_html__('Number of Events', 'educatehers'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 12,
                'step' => 1,
                'default' => 6,
            ]
        );
        
        $this->add_control(
            'event_type',
            [
                'label' => esc_html__('Event Type', 'educatehers'),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'upcoming',
                'options' => [
                    'upcoming' => esc_html__('Upcoming', 'educatehers'),
                    'past' => esc_html__('Past', 'educatehers'),
                    'all' => esc_html__('All', 'educatehers'),
                ],
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        echo '<div class="educatehers-events-widget">';
        echo '<h3>' . esc_html($settings['title']) . '</h3>';
        
        // Display events based on type
        if (function_exists('tribe_get_events')) {
            $event_type = $settings['event_type'];
            $count = $settings['events_count'];
            
            if ($event_type === 'upcoming') {
                echo do_shortcode('[upcoming_events limit="' . $count . '"]');
            } elseif ($event_type === 'past') {
                echo do_shortcode('[past_events limit="' . $count . '"]');
            } else {
                // All events
                $events = tribe_get_events(['posts_per_page' => $count]);
                if ($events) {
                    echo '<div class="events-grid">';
                    foreach ($events as $event) {
                        echo educatehers_render_single_event($event->ID);
                    }
                    echo '</div>';
                }
            }
        } else {
            echo '<div class="events-placeholder">';
            echo '<p>' . esc_html__('Install The Events Calendar plugin to display events.', 'educatehers') . '</p>';
            echo '</div>';
        }
        
        echo '</div>';
    }
}

/**
 * EducateHers Stats Widget
 */
class EducateHers_Stats_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'educatehers_stats';
    }
    
    public function get_title() {
        return esc_html__('EducateHers Stats', 'educatehers');
    }
    
    public function get_icon() {
        return 'eicon-counter';
    }
    
    public function get_categories() {
        return ['educatehers'];
    }
    
    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Stats Content', 'educatehers'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'stats',
            [
                'label' => esc_html__('Statistics', 'educatehers'),
                'type' => \Elementor\Controls_Manager::REPEATER,
                'fields' => [
                    [
                        'name' => 'number',
                        'label' => esc_html__('Number', 'educatehers'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => '100+',
                    ],
                    [
                        'name' => 'label',
                        'label' => esc_html__('Label', 'educatehers'),
                        'type' => \Elementor\Controls_Manager::TEXT,
                        'default' => 'Girls Supported',
                    ],
                    [
                        'name' => 'icon',
                        'label' => esc_html__('Icon', 'educatehers'),
                        'type' => \Elementor\Controls_Manager::ICONS,
                    ],
                ],
                'default' => [
                    [
                        'number' => '1,200+',
                        'label' => 'Girls Supported',
                    ],
                    [
                        'number' => '95%',
                        'label' => 'Funds to Programs',
                    ],
                    [
                        'number' => '50+',
                        'label' => 'Communities Reached',
                    ],
                ],
                'title_field' => '{{{ label }}}',
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        echo '<div class="educatehers-stats-widget">';
        echo '<div class="stats-container">';
        
        foreach ($settings['stats'] as $stat) {
            echo '<div class="stat-item">';
            
            if (!empty($stat['icon']['value'])) {
                echo '<div class="stat-icon">';
                \Elementor\Icons_Manager::render_icon($stat['icon'], ['aria-hidden' => 'true']);
                echo '</div>';
            }
            
            echo '<div class="stat-number">' . esc_html($stat['number']) . '</div>';
            echo '<div class="stat-label">' . esc_html($stat['label']) . '</div>';
            echo '</div>';
        }
        
        echo '</div>';
        echo '</div>';
    }
}

/**
 * EducateHers Programs Widget
 */
class EducateHers_Programs_Widget extends \Elementor\Widget_Base {
    
    public function get_name() {
        return 'educatehers_programs';
    }
    
    public function get_title() {
        return esc_html__('EducateHers Programs', 'educatehers');
    }
    
    public function get_icon() {
        return 'eicon-posts-grid';
    }
    
    public function get_categories() {
        return ['educatehers'];
    }
    
    protected function _register_controls() {
        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Programs Content', 'educatehers'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );
        
        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'educatehers'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Our Programs', 'educatehers'),
                'placeholder' => esc_html__('Type your title here', 'educatehers'),
            ]
        );
        
        $this->add_control(
            'programs_count',
            [
                'label' => esc_html__('Number of Programs', 'educatehers'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 12,
                'step' => 1,
                'default' => 4,
            ]
        );
        
        $this->end_controls_section();
    }
    
    protected function render() {
        $settings = $this->get_settings_for_display();
        
        echo '<div class="educatehers-programs-widget">';
        echo '<h3>' . esc_html($settings['title']) . '</h3>';
        
        // Get programs
        $programs = get_posts([
            'post_type' => 'programs',
            'posts_per_page' => $settings['programs_count'],
            'post_status' => 'publish'
        ]);
        
        if ($programs) {
            echo '<div class="programs-grid">';
            foreach ($programs as $program) {
                echo '<div class="program-card">';
                
                $featured_image = get_the_post_thumbnail_url($program->ID, 'medium');
                if ($featured_image) {
                    echo '<div class="program-image">';
                    echo '<img src="' . esc_url($featured_image) . '" alt="' . esc_attr($program->post_title) . '">';
                    echo '</div>';
                }
                
                echo '<div class="program-content">';
                echo '<h4><a href="' . get_permalink($program->ID) . '">' . esc_html($program->post_title) . '</a></h4>';
                echo '<p>' . wp_trim_words($program->post_excerpt ?: $program->post_content, 20) . '</p>';
                echo '<a href="' . get_permalink($program->ID) . '" class="program-link">Learn More</a>';
                echo '</div>';
                
                echo '</div>';
            }
            echo '</div>';
        } else {
            echo '<div class="programs-placeholder">';
            echo '<p>' . esc_html__('No programs found. Create some programs to display here.', 'educatehers') . '</p>';
            echo '</div>';
        }
        
        echo '</div>';
    }
}

/**
 * Register EducateHers Elementor Widget Category
 */
function educatehers_add_elementor_widget_categories($elements_manager) {
    $elements_manager->add_category(
        'educatehers',
        [
            'title' => esc_html__('EducateHers', 'educatehers'),
            'icon' => 'fa fa-graduation-cap',
        ]
    );
}
add_action('elementor/elements/categories_registered', 'educatehers_add_elementor_widget_categories');