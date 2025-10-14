<?php
/**
 * Theme Name: EducateHers Kenya
 * Description: A professional WordPress theme for EducateHers Kenya - empowering girls through education. Fully compatible with Elementor and essential plugins.
 * Version: 1.0.0
 * Author: EducateHers Kenya
 * Text Domain: educatehers
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.3
 * Requires PHP: 7.4
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * 
 * Tags: education, nonprofit, charity, responsive, elementor-ready, block-editor-ready
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('EDUCATEHERS_VERSION', '1.0.0');
define('EDUCATEHERS_THEME_DIR', get_template_directory());
define('EDUCATEHERS_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function educatehers_setup() {
    // Add theme support for various features
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    add_theme_support('custom-logo');
    add_theme_support('custom-header');
    add_theme_support('custom-background');
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    
    // Add GiveWP theme support
    add_theme_support('give');
    
    // Add WooCommerce support (for future e-commerce needs)
    add_theme_support('woocommerce');
    
    // Elementor support
    add_theme_support('elementor');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'educatehers'),
        'footer' => __('Footer Menu', 'educatehers'),
    ));
    
    // Set content width
    $GLOBALS['content_width'] = 1200;
}
add_action('after_setup_theme', 'educatehers_setup');

/**
 * Enqueue Scripts and Styles
 */
function educatehers_scripts() {
    // Main stylesheet
    wp_enqueue_style('educatehers-style', get_stylesheet_uri(), array(), EDUCATEHERS_VERSION);
    
    // Additional stylesheets
    wp_enqueue_style('educatehers-pages', EDUCATEHERS_THEME_URI . '/assets/css/pages.css', array('educatehers-style'), EDUCATEHERS_VERSION);
    wp_enqueue_style('educatehers-accessibility', EDUCATEHERS_THEME_URI . '/assets/css/seo-accessibility.css', array('educatehers-style'), EDUCATEHERS_VERSION);
    
    // Google Fonts
    wp_enqueue_style('educatehers-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap', array(), null);
    
    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0');
    
    // Main JavaScript
    wp_enqueue_script('educatehers-main', EDUCATEHERS_THEME_URI . '/assets/js/main.js', array('jquery'), EDUCATEHERS_VERSION, true);
    
    // WordPress comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
    
    // Localize script for AJAX
    wp_localize_script('educatehers-main', 'educatehers_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('educatehers_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'educatehers_scripts');

/**
 * Register Widget Areas
 */
function educatehers_widgets_init() {
    register_sidebar(array(
        'name' => __('Primary Sidebar', 'educatehers'),
        'id' => 'primary-sidebar',
        'description' => __('Add widgets here to appear in your sidebar.', 'educatehers'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Widget Area 1', 'educatehers'),
        'id' => 'footer-1',
        'description' => __('Add widgets here to appear in the first footer column.', 'educatehers'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Widget Area 2', 'educatehers'),
        'id' => 'footer-2',
        'description' => __('Add widgets here to appear in the second footer column.', 'educatehers'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Widget Area 3', 'educatehers'),
        'id' => 'footer-3',
        'description' => __('Add widgets here to appear in the third footer column.', 'educatehers'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Widget Area 4', 'educatehers'),
        'id' => 'footer-4',
        'description' => __('Add widgets here to appear in the fourth footer column.', 'educatehers'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'educatehers_widgets_init');

/**
 * Elementor Compatibility & Full Integration
 */
function educatehers_elementor_support() {
    // Full Elementor theme support
    add_theme_support('elementor');
    
    // Elementor Pro support
    if (defined('ELEMENTOR_PRO_VERSION')) {
        add_theme_support('elementor-pro');
    }
    
    // Custom breakpoints for Elementor
    add_action('elementor/init', function() {
        \Elementor\Plugin::$instance->breakpoints->add_breakpoint('mobile', [
            'label' => esc_html__('Mobile', 'educatehers'),
            'default_value' => 767,
        ]);
        
        \Elementor\Plugin::$instance->breakpoints->add_breakpoint('tablet', [
            'label' => esc_html__('Tablet', 'educatehers'),
            'default_value' => 1024,
        ]);
    });
    
    // Register Elementor locations
    if (class_exists('\Elementor\Plugin')) {
        add_action('elementor/theme/register_locations', 'educatehers_register_elementor_locations');
    }
    
    // Add custom Elementor widgets
    add_action('elementor/widgets/widgets_registered', 'educatehers_register_custom_widgets');
    
    // Override Elementor page settings
    add_action('elementor/documents/register_controls', 'educatehers_add_elementor_page_settings_controls');
    
    // Custom CSS for Elementor
    add_action('elementor/frontend/after_enqueue_styles', function() {
        wp_enqueue_style('educatehers-elementor', EDUCATEHERS_THEME_URI . '/assets/css/elementor-compatibility.css', [], EDUCATEHERS_VERSION);
    });
    
    // Remove theme CSS when Elementor is editing
    add_action('elementor/editor/before_enqueue_scripts', function() {
        wp_dequeue_style('educatehers-style');
        wp_dequeue_style('educatehers-pages');
    });
}
add_action('after_setup_theme', 'educatehers_elementor_support');

/**
 * Register Elementor Theme Locations
 */
function educatehers_register_elementor_locations($elementor_theme_manager) {
    $elementor_theme_manager->register_location('header');
    $elementor_theme_manager->register_location('footer');
    $elementor_theme_manager->register_location('single');
    $elementor_theme_manager->register_location('archive');
    $elementor_theme_manager->register_location('404');
}

/**
 * Register Custom Elementor Widgets
 */
function educatehers_register_custom_widgets() {
    // Load widget classes
    require_once EDUCATEHERS_THEME_DIR . '/includes/elementor-widgets.php';
    
    // Register EducateHers specific widgets
    if (class_exists('EducateHers_Donation_Widget')) {
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new EducateHers_Donation_Widget());
    }
    if (class_exists('EducateHers_Events_Widget')) {
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new EducateHers_Events_Widget());
    }
    if (class_exists('EducateHers_Stats_Widget')) {
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new EducateHers_Stats_Widget());
    }
    if (class_exists('EducateHers_Programs_Widget')) {
        \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new EducateHers_Programs_Widget());
    }
}

/**
 * Add Custom Page Settings for Elementor
 */
function educatehers_add_elementor_page_settings_controls($page) {
    $page->start_controls_section(
        'educatehers_page_settings',
        [
            'label' => esc_html__('EducateHers Settings', 'educatehers'),
            'tab' => \Elementor\Controls_Manager::TAB_SETTINGS,
        ]
    );
    
    $page->add_control(
        'hide_page_title',
        [
            'label' => esc_html__('Hide Page Title', 'educatehers'),
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
        ]
    );
    
    $page->add_control(
        'custom_page_class',
        [
            'label' => esc_html__('Custom Page Class', 'educatehers'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'placeholder' => 'custom-class',
        ]
    );
    
    $page->end_controls_section();
}

/**
 * Custom Post Types
 */
function educatehers_custom_post_types() {
    // Events Post Type
    register_post_type('events', array(
        'labels' => array(
            'name' => __('Events', 'educatehers'),
            'singular_name' => __('Event', 'educatehers'),
            'add_new' => __('Add New Event', 'educatehers'),
            'add_new_item' => __('Add New Event', 'educatehers'),
            'edit_item' => __('Edit Event', 'educatehers'),
            'new_item' => __('New Event', 'educatehers'),
            'view_item' => __('View Event', 'educatehers'),
            'search_items' => __('Search Events', 'educatehers'),
            'not_found' => __('No events found', 'educatehers'),
            'not_found_in_trash' => __('No events found in trash', 'educatehers')
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'events'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon' => 'dashicons-calendar-alt',
        'show_in_rest' => true,
    ));
    
    // Programs Post Type
    register_post_type('programs', array(
        'labels' => array(
            'name' => __('Programs', 'educatehers'),
            'singular_name' => __('Program', 'educatehers'),
            'add_new' => __('Add New Program', 'educatehers'),
            'add_new_item' => __('Add New Program', 'educatehers'),
            'edit_item' => __('Edit Program', 'educatehers'),
            'new_item' => __('New Program', 'educatehers'),
            'view_item' => __('View Program', 'educatehers'),
            'search_items' => __('Search Programs', 'educatehers'),
            'not_found' => __('No programs found', 'educatehers'),
            'not_found_in_trash' => __('No programs found in trash', 'educatehers')
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'programs'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon' => 'dashicons-graduation-cap',
        'show_in_rest' => true,
    ));
    
    // Success Stories Post Type
    register_post_type('success_stories', array(
        'labels' => array(
            'name' => __('Success Stories', 'educatehers'),
            'singular_name' => __('Success Story', 'educatehers'),
            'add_new' => __('Add New Story', 'educatehers'),
            'add_new_item' => __('Add New Success Story', 'educatehers'),
            'edit_item' => __('Edit Success Story', 'educatehers'),
            'new_item' => __('New Success Story', 'educatehers'),
            'view_item' => __('View Success Story', 'educatehers'),
            'search_items' => __('Search Success Stories', 'educatehers'),
            'not_found' => __('No success stories found', 'educatehers'),
            'not_found_in_trash' => __('No success stories found in trash', 'educatehers')
        ),
        'public' => true,
        'has_archive' => true,
        'rewrite' => array('slug' => 'success-stories'),
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon' => 'dashicons-star-filled',
        'show_in_rest' => true,
    ));
}
add_action('init', 'educatehers_custom_post_types');

/**
 * Custom Meta Fields for Events
 */
function educatehers_event_meta_boxes() {
    add_meta_box(
        'event_details',
        __('Event Details', 'educatehers'),
        'educatehers_event_details_callback',
        'events',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'educatehers_event_meta_boxes');

function educatehers_event_details_callback($post) {
    wp_nonce_field('educatehers_event_meta', 'educatehers_event_nonce');
    
    $event_date = get_post_meta($post->ID, '_event_date', true);
    $event_time = get_post_meta($post->ID, '_event_time', true);
    $event_location = get_post_meta($post->ID, '_event_location', true);
    $event_type = get_post_meta($post->ID, '_event_type', true);
    $max_attendees = get_post_meta($post->ID, '_max_attendees', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="event_date">' . __('Event Date', 'educatehers') . '</label></th>';
    echo '<td><input type="date" id="event_date" name="event_date" value="' . esc_attr($event_date) . '" /></td></tr>';
    
    echo '<tr><th><label for="event_time">' . __('Event Time', 'educatehers') . '</label></th>';
    echo '<td><input type="time" id="event_time" name="event_time" value="' . esc_attr($event_time) . '" /></td></tr>';
    
    echo '<tr><th><label for="event_location">' . __('Location', 'educatehers') . '</label></th>';
    echo '<td><input type="text" id="event_location" name="event_location" value="' . esc_attr($event_location) . '" class="regular-text" /></td></tr>';
    
    echo '<tr><th><label for="event_type">' . __('Event Type', 'educatehers') . '</label></th>';
    echo '<td><select id="event_type" name="event_type">';
    echo '<option value="workshop"' . selected($event_type, 'workshop', false) . '>' . __('Workshop', 'educatehers') . '</option>';
    echo '<option value="ceremony"' . selected($event_type, 'ceremony', false) . '>' . __('Ceremony', 'educatehers') . '</option>';
    echo '<option value="training"' . selected($event_type, 'training', false) . '>' . __('Training', 'educatehers') . '</option>';
    echo '<option value="fair"' . selected($event_type, 'fair', false) . '>' . __('Fair', 'educatehers') . '</option>';
    echo '</select></td></tr>';
    
    echo '<tr><th><label for="max_attendees">' . __('Max Attendees', 'educatehers') . '</label></th>';
    echo '<td><input type="number" id="max_attendees" name="max_attendees" value="' . esc_attr($max_attendees) . '" class="small-text" /></td></tr>';
    echo '</table>';
}

/**
 * Save Event Meta Data
 */
function educatehers_save_event_meta($post_id) {
    if (!isset($_POST['educatehers_event_nonce']) || !wp_verify_nonce($_POST['educatehers_event_nonce'], 'educatehers_event_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $fields = array('event_date', 'event_time', 'event_location', 'event_type', 'max_attendees');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'educatehers_save_event_meta');

/**
 * Theme Customizer
 */
function educatehers_customize_register($wp_customize) {
    // Add custom colors
    $wp_customize->add_section('educatehers_colors', array(
        'title' => __('EducateHers Colors', 'educatehers'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('primary_color', array(
        'default' => '#ff6b35',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label' => __('Primary Color', 'educatehers'),
        'section' => 'educatehers_colors',
    )));
    
    $wp_customize->add_setting('secondary_color', array(
        'default' => '#00bcd4',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', array(
        'label' => __('Secondary Color', 'educatehers'),
        'section' => 'educatehers_colors',
    )));
}
add_action('customize_register', 'educatehers_customize_register');

/**
 * Output Custom Colors CSS
 */
function educatehers_custom_colors_css() {
    $primary_color = get_theme_mod('primary_color', '#ff6b35');
    $secondary_color = get_theme_mod('secondary_color', '#00bcd4');
    
    $css = "
    :root {
        --primary-color: {$primary_color};
        --secondary-color: {$secondary_color};
    }
    ";
    
    wp_add_inline_style('educatehers-style', $css);
}
add_action('wp_enqueue_scripts', 'educatehers_custom_colors_css');

/**
 * Plugin Compatibility
 */

// Contact Form 7 Support
function educatehers_cf7_support() {
    add_filter('wpcf7_form_class_attr', function($class) {
        return $class . ' educatehers-contact-form';
    });
}
add_action('init', 'educatehers_cf7_support');

// WooCommerce Support
function educatehers_woocommerce_support() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'educatehers_woocommerce_support');

// Yoast SEO Support
function educatehers_yoast_breadcrumbs() {
    if (function_exists('yoast_breadcrumb')) {
        yoast_breadcrumb('<nav class="breadcrumb-nav">', '</nav>');
    }
}

/**
 * Security Enhancements
 */
function educatehers_security() {
    // Remove WordPress version
    remove_action('wp_head', 'wp_generator');
    
    // Remove RSD link
    remove_action('wp_head', 'rsd_link');
    
    // Remove wlwmanifest link
    remove_action('wp_head', 'wlwmanifest_link');
    
    // Disable XML-RPC
    add_filter('xmlrpc_enabled', '__return_false');
}
add_action('init', 'educatehers_security');

/**
 * Performance Optimizations
 */
function educatehers_performance() {
    // Remove query strings from static resources
    if (!is_admin()) {
        add_filter('script_loader_src', 'educatehers_remove_script_version', 15, 1);
        add_filter('style_loader_src', 'educatehers_remove_script_version', 15, 1);
    }
}
add_action('init', 'educatehers_performance');

function educatehers_remove_script_version($src) {
    $parts = explode('?ver', $src);
    return $parts[0];
}

/**
 * Admin Customizations
 */
function educatehers_admin_css() {
    echo '<style>
        .post-type-events .dashicons-calendar-alt:before,
        .post-type-programs .dashicons-graduation-cap:before,
        .post-type-success_stories .dashicons-star-filled:before {
            color: #ff6b35;
        }
    </style>';
}
add_action('admin_head', 'educatehers_admin_css');

/**
 * Load Text Domain for Translations
 */
function educatehers_load_textdomain() {
    load_theme_textdomain('educatehers', EDUCATEHERS_THEME_DIR . '/languages');
}
add_action('after_setup_theme', 'educatehers_load_textdomain');

// ===== DONATION FUNCTIONALITY =====

// Add donation-specific customizer options
function educatehers_donation_customizer($wp_customize) {
    // Donation Section
    $wp_customize->add_section('donation_settings', array(
        'title'       => __('Donation Settings', 'educatehers'),
        'description' => __('Customize donation page content and settings', 'educatehers'),
        'priority'    => 40,
    ));

    // Hero Section
    $wp_customize->add_setting('donate_hero_title', array(
        'default'           => __('Your Generosity Creates Lasting Hope', 'educatehers'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('donate_hero_title', array(
        'label'   => __('Hero Title', 'educatehers'),
        'section' => 'donation_settings',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('donate_hero_subtitle', array(
        'default'           => __('Every donation transforms lives and builds sustainable futures for girls in Kenya. Your support creates ripple effects that strengthen entire communities.', 'educatehers'),
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('donate_hero_subtitle', array(
        'label'   => __('Hero Subtitle', 'educatehers'),
        'section' => 'donation_settings',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('donate_hero_image', array(
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'donate_hero_image', array(
        'label'   => __('Hero Image', 'educatehers'),
        'section' => 'donation_settings',
    )));

    // Stats
    for ($i = 1; $i <= 3; $i++) {
        $wp_customize->add_setting("donate_stat_{$i}", array(
            'default'           => $i == 1 ? '95%' : ($i == 2 ? '1,200+' : '50+'),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("donate_stat_{$i}", array(
            'label'   => sprintf(__('Stat %d Number', 'educatehers'), $i),
            'section' => 'donation_settings',
            'type'    => 'text',
        ));

        $wp_customize->add_setting("donate_stat_{$i}_label", array(
            'default'           => $i == 1 ? __('of funds go directly to programs', 'educatehers') : ($i == 2 ? __('girls supported this year', 'educatehers') : __('communities reached', 'educatehers')),
            'sanitize_callback' => 'sanitize_text_field',
        ));
        $wp_customize->add_control("donate_stat_{$i}_label", array(
            'label'   => sprintf(__('Stat %d Label', 'educatehers'), $i),
            'section' => 'donation_settings',
            'type'    => 'text',
        ));
    }

    // Form Settings
    $wp_customize->add_setting('donation_form_id', array(
        'sanitize_callback' => 'absint',
    ));
    $wp_customize->add_control('donation_form_id', array(
        'label'       => __('Contact Form 7 Donation Form ID', 'educatehers'),
        'description' => __('Enter the ID of your Contact Form 7 donation form (optional)', 'educatehers'),
        'section'     => 'donation_settings',
        'type'        => 'number',
    ));
}
add_action('customize_register', 'educatehers_donation_customizer');

// Enhanced donation form handler with better validation and logging
function handle_donation_form() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['donation_nonce'], 'donation_form')) {
        wp_send_json_error(__('Security check failed. Please try again.', 'educatehers'));
        return;
    }

    // Sanitize and validate input
    $first_name = sanitize_text_field($_POST['first_name'] ?? '');
    $last_name = sanitize_text_field($_POST['last_name'] ?? '');
    $email = sanitize_email($_POST['email'] ?? '');
    $phone = sanitize_text_field($_POST['phone'] ?? '');
    $amount = floatval($_POST['donation_amount'] ?? 0);
    $type = sanitize_text_field($_POST['donation_type'] ?? 'once');
    $custom_amount = floatval($_POST['custom_amount'] ?? 0);

    // Use custom amount if provided
    if ($custom_amount > 0) {
        $amount = $custom_amount;
    }

    // Validation
    $errors = [];
    if (empty($first_name)) $errors[] = __('First name is required', 'educatehers');
    if (empty($last_name)) $errors[] = __('Last name is required', 'educatehers');
    if (empty($email) || !is_email($email)) $errors[] = __('Valid email is required', 'educatehers');
    if ($amount < 1) $errors[] = __('Donation amount must be at least $1', 'educatehers');
    if ($amount > 10000) $errors[] = __('Donation amount cannot exceed $10,000', 'educatehers');

    if (!empty($errors)) {
        wp_send_json_error(implode('. ', $errors));
        return;
    }

    $full_name = $first_name . ' ' . $last_name;
    $frequency = $type === 'monthly' ? __('monthly', 'educatehers') : __('one-time', 'educatehers');

    // Log the donation attempt with more details
    $log_data = [
        'name' => $full_name,
        'email' => $email,
        'phone' => $phone,
        'amount' => $amount,
        'type' => $type,
        'timestamp' => current_time('mysql'),
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ];
    
    error_log("Donation attempt: " . json_encode($log_data));

    // Here you would integrate with your payment processor
    // For demo purposes, we'll just return success
    $message = sprintf(
        __('Thank you %s! Your %s donation of $%.2f will make a real difference in the lives of girls in Kenya. You will receive a confirmation email shortly.', 'educatehers'),
        $first_name,
        $frequency,
        $amount
    );

    // Optionally save to database for admin review
    if (get_option('educatehers_save_donations', true)) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'educatehers_donations';
        
        $wpdb->insert(
            $table_name,
            [
                'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $email,
                'phone' => $phone,
                'amount' => $amount,
                'donation_type' => $type,
                'status' => 'pending',
                'created_at' => current_time('mysql')
            ]
        );
    }

    wp_send_json_success($message);
}
add_action('wp_ajax_process_donation', 'handle_donation_form');
add_action('wp_ajax_nopriv_process_donation', 'handle_donation_form');

// Create donations table on theme activation
function educatehers_create_donations_table() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'educatehers_donations';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        first_name tinytext NOT NULL,
        last_name tinytext NOT NULL,
        email varchar(100) NOT NULL,
        phone varchar(20),
        amount decimal(10,2) NOT NULL,
        donation_type varchar(10) NOT NULL DEFAULT 'once',
        status varchar(20) NOT NULL DEFAULT 'pending',
        payment_id varchar(100),
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Add donation management to admin menu
function educatehers_admin_menu() {
    add_menu_page(
        __('Donations', 'educatehers'),
        __('Donations', 'educatehers'),
        'manage_options',
        'educatehers-donations',
        'educatehers_donations_page',
        'dashicons-heart',
        30
    );
}
add_action('admin_menu', 'educatehers_admin_menu');

// Donations admin page
function educatehers_donations_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'educatehers_donations';
    
    // Handle status updates
    if (isset($_POST['update_status']) && wp_verify_nonce($_POST['_wpnonce'], 'update_donation_status')) {
        $donation_id = intval($_POST['donation_id']);
        $new_status = sanitize_text_field($_POST['status']);
        
        $wpdb->update(
            $table_name,
            ['status' => $new_status],
            ['id' => $donation_id]
        );
        
        echo '<div class="notice notice-success"><p>' . __('Donation status updated successfully.', 'educatehers') . '</p></div>';
    }
    
    // Get donations
    $donations = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC LIMIT 50");
    
    // Get summary stats
    $total_donations = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    $total_amount = $wpdb->get_var("SELECT SUM(amount) FROM $table_name WHERE status IN ('completed', 'pending')");
    $monthly_amount = $wpdb->get_var("SELECT SUM(amount) FROM $table_name WHERE donation_type = 'monthly' AND status IN ('completed', 'pending')");
    
    ?>
    <div class="wrap">
        <h1><?php _e('Donations Management', 'educatehers'); ?></h1>
        
        <div class="donation-stats" style="display: flex; gap: 20px; margin: 20px 0;">
            <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; border-left: 4px solid #ff6b35; flex: 1;">
                <h3 style="margin: 0 0 10px 0; color: #333;"><?php _e('Total Donations', 'educatehers'); ?></h3>
                <p style="font-size: 24px; font-weight: bold; margin: 0; color: #ff6b35;"><?php echo number_format($total_donations); ?></p>
            </div>
            <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; border-left: 4px solid #00bcd4; flex: 1;">
                <h3 style="margin: 0 0 10px 0; color: #333;"><?php _e('Total Amount', 'educatehers'); ?></h3>
                <p style="font-size: 24px; font-weight: bold; margin: 0; color: #00bcd4;">$<?php echo number_format($total_amount, 2); ?></p>
            </div>
            <div class="stat-box" style="background: #fff; padding: 20px; border-radius: 8px; border-left: 4px solid #4caf50; flex: 1;">
                <h3 style="margin: 0 0 10px 0; color: #333;"><?php _e('Monthly Recurring', 'educatehers'); ?></h3>
                <p style="font-size: 24px; font-weight: bold; margin: 0; color: #4caf50;">$<?php echo number_format($monthly_amount, 2); ?></p>
            </div>
        </div>
        
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php _e('ID', 'educatehers'); ?></th>
                    <th><?php _e('Name', 'educatehers'); ?></th>
                    <th><?php _e('Email', 'educatehers'); ?></th>
                    <th><?php _e('Amount', 'educatehers'); ?></th>
                    <th><?php _e('Type', 'educatehers'); ?></th>
                    <th><?php _e('Status', 'educatehers'); ?></th>
                    <th><?php _e('Date', 'educatehers'); ?></th>
                    <th><?php _e('Actions', 'educatehers'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ($donations) : ?>
                    <?php foreach ($donations as $donation) : ?>
                        <tr>
                            <td><?php echo $donation->id; ?></td>
                            <td><?php echo esc_html($donation->first_name . ' ' . $donation->last_name); ?></td>
                            <td><a href="mailto:<?php echo esc_attr($donation->email); ?>"><?php echo esc_html($donation->email); ?></a></td>
                            <td><strong>$<?php echo number_format($donation->amount, 2); ?></strong></td>
                            <td>
                                <span class="badge <?php echo $donation->donation_type; ?>">
                                    <?php echo ucfirst($donation->donation_type); ?>
                                </span>
                            </td>
                            <td>
                                <span class="status status-<?php echo $donation->status; ?>">
                                    <?php echo ucfirst($donation->status); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y g:i A', strtotime($donation->created_at)); ?></td>
                            <td>
                                <form method="post" style="display: inline;">
                                    <?php wp_nonce_field('update_donation_status'); ?>
                                    <input type="hidden" name="donation_id" value="<?php echo $donation->id; ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="pending" <?php selected($donation->status, 'pending'); ?>><?php _e('Pending', 'educatehers'); ?></option>
                                        <option value="completed" <?php selected($donation->status, 'completed'); ?>><?php _e('Completed', 'educatehers'); ?></option>
                                        <option value="failed" <?php selected($donation->status, 'failed'); ?>><?php _e('Failed', 'educatehers'); ?></option>
                                        <option value="refunded" <?php selected($donation->status, 'refunded'); ?>><?php _e('Refunded', 'educatehers'); ?></option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px;">
                            <?php _e('No donations found. The donation form is ready to receive contributions!', 'educatehers'); ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        
        <style>
            .badge {
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 11px;
                font-weight: bold;
                text-transform: uppercase;
            }
            .badge.monthly { background: #e3f2fd; color: #1976d2; }
            .badge.once { background: #f3e5f5; color: #7b1fa2; }
            
            .status {
                padding: 4px 8px;
                border-radius: 12px;
                font-size: 11px;
                font-weight: bold;
                text-transform: uppercase;
            }
            .status-pending { background: #fff3e0; color: #f57c00; }
            .status-completed { background: #e8f5e8; color: #2e7d32; }
            .status-failed { background: #ffebee; color: #c62828; }
            .status-refunded { background: #f3e5f5; color: #7b1fa2; }
        </style>
    </div>
    <?php
}

// Create table on theme switch
add_action('after_switch_theme', 'educatehers_create_donations_table');

/**
 * GiveWP Integration Functions
 */

// Customize GiveWP form styling
function educatehers_give_form_classes($classes) {
    $classes[] = 'educatehers-donation-form';
    return $classes;
}
add_filter('give_form_html_tags', 'educatehers_give_form_classes');

// Add custom CSS for GiveWP forms
function educatehers_give_custom_styles() {
    if (function_exists('give_is_donation_form')) {
        wp_enqueue_style('educatehers-give-styles', get_template_directory_uri() . '/assets/css/give-custom.css', array(), EDUCATEHERS_VERSION);
    }
}
add_action('wp_enqueue_scripts', 'educatehers_give_custom_styles');

// Customize GiveWP email templates
function educatehers_give_email_template_tags($tags) {
    $tags['organization_name'] = 'EducateHers Kenya';
    $tags['organization_address'] = 'Nairobi, Kenya';
    $tags['organization_phone'] = '+254 700 000 000';
    $tags['organization_email'] = 'info@educateherskenya.net';
    return $tags;
}
add_filter('give_email_template_tags', 'educatehers_give_email_template_tags');

// Custom GiveWP donation receipt
function educatehers_give_donation_receipt_args($args) {
    $args['heading'] = 'Thank you for empowering girls through education!';
    $args['description'] = 'Your generous donation helps provide educational opportunities, mentorship, and safe learning spaces for girls across Kenya.';
    return $args;
}
add_filter('give_donation_receipt_args', 'educatehers_give_donation_receipt_args');

// Add custom meta fields to donation forms
function educatehers_give_custom_form_fields($form_id) {
    ?>
    <div class="give-dedication-section">
        <h3><?php _e('Dedication (Optional)', 'educatehers'); ?></h3>
        <div class="give-dedication-options">
            <label>
                <input type="radio" name="give_dedication_type" value="none" checked>
                <?php _e('No dedication', 'educatehers'); ?>
            </label>
            <label>
                <input type="radio" name="give_dedication_type" value="honor">
                <?php _e('In honor of someone', 'educatehers'); ?>
            </label>
            <label>
                <input type="radio" name="give_dedication_type" value="memory">
                <?php _e('In memory of someone', 'educatehers'); ?>
            </label>
        </div>
        <div class="give-dedication-details" style="display: none;">
            <input type="text" name="give_dedication_name" placeholder="<?php _e('Person\'s name', 'educatehers'); ?>">
            <textarea name="give_dedication_message" placeholder="<?php _e('Optional message', 'educatehers'); ?>"></textarea>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        $('input[name="give_dedication_type"]').change(function() {
            if ($(this).val() !== 'none') {
                $('.give-dedication-details').show();
            } else {
                $('.give-dedication-details').hide();
            }
        });
    });
    </script>
    <?php
}
add_action('give_donation_form_before_submit', 'educatehers_give_custom_form_fields');

// Save custom meta fields
function educatehers_give_save_custom_fields($payment_id) {
    if (isset($_POST['give_dedication_type'])) {
        give_update_payment_meta($payment_id, 'dedication_type', sanitize_text_field($_POST['give_dedication_type']));
    }
    if (isset($_POST['give_dedication_name'])) {
        give_update_payment_meta($payment_id, 'dedication_name', sanitize_text_field($_POST['give_dedication_name']));
    }
    if (isset($_POST['give_dedication_message'])) {
        give_update_payment_meta($payment_id, 'dedication_message', sanitize_textarea_field($_POST['give_dedication_message']));
    }
}
add_action('give_insert_payment', 'educatehers_give_save_custom_fields');

// Customize GiveWP success message
function educatehers_give_success_message($message, $form_id) {
    $custom_message = '<div class="give-success-message educatehers-success">';
    $custom_message .= '<h3>' . __('Thank You for Your Generosity!', 'educatehers') . '</h3>';
    $custom_message .= '<p>' . __('Your donation will help transform the lives of girls across Kenya through education, mentorship, and empowerment programs.', 'educatehers') . '</p>';
    $custom_message .= '<div class="success-next-steps">';
    $custom_message .= '<h4>' . __('What happens next:', 'educatehers') . '</h4>';
    $custom_message .= '<ul>';
    $custom_message .= '<li>' . __('You\'ll receive a confirmation email with your tax receipt', 'educatehers') . '</li>';
    $custom_message .= '<li>' . __('Your donation will be put to work immediately', 'educatehers') . '</li>';
    $custom_message .= '<li>' . __('You\'ll receive updates on the impact of your gift', 'educatehers') . '</li>';
    $custom_message .= '</ul>';
    $custom_message .= '</div>';
    $custom_message .= '</div>';
    
    return $custom_message;
}
add_filter('give_donation_receipt_donor_address', 'educatehers_give_success_message', 10, 2);

/**
 * The Events Calendar Integration
 */

// Add Events Calendar Support
function educatehers_events_calendar_support() {
    // Add theme support for Events Calendar
    add_theme_support('tribe-events-calendar');
    
    // Disable Events Calendar default styles to use our custom ones
    add_action('wp_print_styles', function() {
        if (class_exists('Tribe__Events__Main')) {
            wp_dequeue_style('tribe-events-calendar-style');
            wp_dequeue_style('tribe-events-calendar-theme');
            wp_dequeue_style('tribe-events-full-calendar-style');
        }
    }, 100);
    
    // Enqueue our custom events styles
    if (class_exists('Tribe__Events__Main')) {
        wp_enqueue_style('educatehers-events', get_template_directory_uri() . '/assets/css/events-calendar.css', array(), EDUCATEHERS_VERSION);
    }
}
add_action('after_setup_theme', 'educatehers_events_calendar_support');

// Customize Events Calendar Settings
function educatehers_customize_events_calendar() {
    if (!class_exists('Tribe__Events__Main')) {
        return;
    }
    
    // Set default view to list (matches your current design)
    add_filter('tribe_events_default_view', function() {
        return 'list';
    });
    
    // Customize events per page
    add_filter('tribe_events_query_posts_per_page', function() {
        return 12; // Show more events like your current page
    });
    
    // Add custom event categories
    add_action('init', function() {
        if (taxonomy_exists('tribe_events_cat')) {
            // Register custom event categories if they don't exist
            $categories = array(
                'workshops' => array('name' => 'Workshops', 'color' => '#ff6b35'),
                'ceremonies' => array('name' => 'Ceremonies', 'color' => '#00bcd4'),
                'training' => array('name' => 'Training', 'color' => '#4caf50'),
                'community' => array('name' => 'Community', 'color' => '#ff9800'),
            );
            
            foreach ($categories as $slug => $category) {
                if (!term_exists($category['name'], 'tribe_events_cat')) {
                    wp_insert_term($category['name'], 'tribe_events_cat', array('slug' => $slug));
                }
            }
        }
    });
}
add_action('init', 'educatehers_customize_events_calendar');

// Custom Events Calendar Shortcodes
function educatehers_events_shortcodes() {
    if (!class_exists('Tribe__Events__Main')) {
        return;
    }
    
    // Upcoming events shortcode
    add_shortcode('upcoming_events', function($atts) {
        $atts = shortcode_atts(array(
            'limit' => 6,
            'category' => '',
        ), $atts);
        
        $args = array(
            'posts_per_page' => $atts['limit'],
            'meta_query' => array(
                array(
                    'key' => '_EventStartDate',
                    'value' => current_time('Y-m-d H:i:s'),
                    'compare' => '>=',
                    'type' => 'DATETIME'
                )
            ),
            'order' => 'ASC',
            'orderby' => 'meta_value',
            'meta_key' => '_EventStartDate'
        );
        
        if (!empty($atts['category'])) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'tribe_events_cat',
                    'field' => 'slug',
                    'terms' => $atts['category']
                )
            );
        }
        
        $events = tribe_get_events($args);
        return educatehers_render_events($events, 'upcoming');
    });
    
    // Past events shortcode
    add_shortcode('past_events', function($atts) {
        $atts = shortcode_atts(array(
            'limit' => 6,
            'category' => '',
        ), $atts);
        
        $args = array(
            'posts_per_page' => $atts['limit'],
            'meta_query' => array(
                array(
                    'key' => '_EventEndDate',
                    'value' => current_time('Y-m-d H:i:s'),
                    'compare' => '<',
                    'type' => 'DATETIME'
                )
            ),
            'order' => 'DESC',
            'orderby' => 'meta_value',
            'meta_key' => '_EventStartDate'
        );
        
        if (!empty($atts['category'])) {
            $args['tax_query'] = array(
                array(
                    'taxonomy' => 'tribe_events_cat',
                    'field' => 'slug',
                    'terms' => $atts['category']
                )
            );
        }
        
        $events = tribe_get_events($args);
        return educatehers_render_events($events, 'past');
    });
}
add_action('init', 'educatehers_events_shortcodes');

// Render events in custom format
function educatehers_render_events($events, $type = 'upcoming') {
    if (empty($events)) {
        return '<div class="no-events"><p>' . __('No events found.', 'educatehers') . '</p></div>';
    }
    
    $output = '<div class="events-grid ' . $type . '-events">';
    
    foreach ($events as $event) {
        $event_id = $event->ID;
        $start_date = tribe_get_start_date($event_id, false, 'M j');
        $start_time = tribe_get_start_date($event_id, false, 'g:i A');
        $venue = tribe_get_venue($event_id);
        $event_url = get_permalink($event_id);
        $featured_image = get_the_post_thumbnail_url($event_id, 'medium');
        $categories = wp_get_post_terms($event_id, 'tribe_events_cat');
        $category_class = !empty($categories) ? 'category-' . $categories[0]->slug : '';
        
        $output .= '
        <div class="event-card ' . $type . ' ' . $category_class . '">
            <div class="event-image">
                <img src="' . ($featured_image ?: get_template_directory_uri() . '/assets/images/event-placeholder.jpg') . '" alt="' . esc_attr(get_the_title($event_id)) . '" loading="lazy">
                <div class="event-date-badge">
                    <span class="date">' . $start_date . '</span>
                    <span class="time">' . $start_time . '</span>
                </div>';
        
        if (!empty($categories)) {
            $output .= '<div class="event-category-badge">' . $categories[0]->name . '</div>';
        }
        
        $output .= '
            </div>
            <div class="event-content">
                <h3><a href="' . $event_url . '">' . get_the_title($event_id) . '</a></h3>
                <div class="event-meta">
                    <div class="event-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>' . ($venue ?: 'TBA') . '</span>
                    </div>
                </div>
                <p>' . wp_trim_words(get_the_excerpt($event_id) ?: get_the_content(), 20) . '</p>';
        
        if ($type === 'upcoming') {
            $output .= '<a href="' . $event_url . '" class="event-register-btn">Register Now</a>';
        } else {
            $output .= '<a href="' . $event_url . '" class="event-view-btn">View Details</a>';
        }
        
        $output .= '
            </div>
        </div>';
    }
    
    $output .= '</div>';
    
    return $output;
}