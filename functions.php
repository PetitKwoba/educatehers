<?php
// functions.php - WordPress theme functions (if using WordPress)

// Theme setup
function educatehers_theme_setup() {
    // Add theme support for various features
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => 'Primary Menu',
        'footer' => 'Footer Menu'
    ));
    
    // Add image sizes
    add_image_size('hero-image', 1200, 800, true);
    add_image_size('story-image', 600, 400, true);
    add_image_size('team-image', 400, 400, true);
}
add_action('after_setup_theme', 'educatehers_theme_setup');

// Enqueue scripts and styles
function educatehers_scripts() {
    wp_enqueue_style('educatehers-style', get_stylesheet_uri());
    wp_enqueue_style('educatehers-pages', get_template_directory_uri() . '/assets/css/pages.css');
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap');
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
    
    wp_enqueue_script('educatehers-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('educatehers-main', 'educatehers_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('educatehers_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'educatehers_scripts');

// Custom post type for Success Stories
function create_success_stories_post_type() {
    register_post_type('success_stories',
        array(
            'labels' => array(
                'name' => 'Success Stories',
                'singular_name' => 'Success Story',
                'add_new' => 'Add New Story',
                'add_new_item' => 'Add New Success Story',
                'edit_item' => 'Edit Success Story',
                'new_item' => 'New Success Story',
                'view_item' => 'View Success Story',
                'search_items' => 'Search Success Stories',
                'not_found' => 'No success stories found',
                'not_found_in_trash' => 'No success stories found in trash'
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
            'menu_icon' => 'dashicons-awards',
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'stories')
        )
    );
}
add_action('init', 'create_success_stories_post_type');

// Custom post type for Programs
function create_programs_post_type() {
    register_post_type('programs',
        array(
            'labels' => array(
                'name' => 'Programs',
                'singular_name' => 'Program',
                'add_new' => 'Add New Program',
                'add_new_item' => 'Add New Program',
                'edit_item' => 'Edit Program',
                'new_item' => 'New Program',
                'view_item' => 'View Program',
                'search_items' => 'Search Programs',
                'not_found' => 'No programs found',
                'not_found_in_trash' => 'No programs found in trash'
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
            'menu_icon' => 'dashicons-book-alt',
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'programs')
        )
    );
}
add_action('init', 'create_programs_post_type');

// Custom post type for Team Members
function create_team_post_type() {
    register_post_type('team_members',
        array(
            'labels' => array(
                'name' => 'Team Members',
                'singular_name' => 'Team Member',
                'add_new' => 'Add New Member',
                'add_new_item' => 'Add New Team Member',
                'edit_item' => 'Edit Team Member',
                'new_item' => 'New Team Member',
                'view_item' => 'View Team Member',
                'search_items' => 'Search Team Members',
                'not_found' => 'No team members found',
                'not_found_in_trash' => 'No team members found in trash'
            ),
            'public' => true,
            'has_archive' => false,
            'supports' => array('title', 'editor', 'thumbnail'),
            'menu_icon' => 'dashicons-groups',
            'show_in_rest' => true
        )
    );
}
add_action('init', 'create_team_post_type');

// Add custom fields for team members
function add_team_member_meta_boxes() {
    add_meta_box(
        'team_member_details',
        'Team Member Details',
        'team_member_details_callback',
        'team_members',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_team_member_meta_boxes');

function team_member_details_callback($post) {
    wp_nonce_field('team_member_details_nonce', 'team_member_details_nonce_field');
    
    $position = get_post_meta($post->ID, '_team_position', true);
    $linkedin = get_post_meta($post->ID, '_team_linkedin', true);
    $twitter = get_post_meta($post->ID, '_team_twitter', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="team_position">Position</label></th>';
    echo '<td><input type="text" id="team_position" name="team_position" value="' . esc_attr($position) . '" /></td></tr>';
    echo '<tr><th><label for="team_linkedin">LinkedIn URL</label></th>';
    echo '<td><input type="url" id="team_linkedin" name="team_linkedin" value="' . esc_attr($linkedin) . '" /></td></tr>';
    echo '<tr><th><label for="team_twitter">Twitter URL</label></th>';
    echo '<td><input type="url" id="team_twitter" name="team_twitter" value="' . esc_attr($twitter) . '" /></td></tr>';
    echo '</table>';
}

function save_team_member_details($post_id) {
    if (!isset($_POST['team_member_details_nonce_field']) || 
        !wp_verify_nonce($_POST['team_member_details_nonce_field'], 'team_member_details_nonce')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['team_position'])) {
        update_post_meta($post_id, '_team_position', sanitize_text_field($_POST['team_position']));
    }
    
    if (isset($_POST['team_linkedin'])) {
        update_post_meta($post_id, '_team_linkedin', esc_url_raw($_POST['team_linkedin']));
    }
    
    if (isset($_POST['team_twitter'])) {
        update_post_meta($post_id, '_team_twitter', esc_url_raw($_POST['team_twitter']));
    }
}
add_action('save_post', 'save_team_member_details');

// Custom fields for success stories
function add_story_meta_boxes() {
    add_meta_box(
        'story_details',
        'Story Details',
        'story_details_callback',
        'success_stories',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_story_meta_boxes');

function story_details_callback($post) {
    wp_nonce_field('story_details_nonce', 'story_details_nonce_field');
    
    $location = get_post_meta($post->ID, '_story_location', true);
    $graduation_year = get_post_meta($post->ID, '_graduation_year', true);
    $current_status = get_post_meta($post->ID, '_current_status', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="story_location">Location</label></th>';
    echo '<td><input type="text" id="story_location" name="story_location" value="' . esc_attr($location) . '" /></td></tr>';
    echo '<tr><th><label for="graduation_year">Graduation Year</label></th>';
    echo '<td><input type="text" id="graduation_year" name="graduation_year" value="' . esc_attr($graduation_year) . '" /></td></tr>';
    echo '<tr><th><label for="current_status">Current Status</label></th>';
    echo '<td><input type="text" id="current_status" name="current_status" value="' . esc_attr($current_status) . '" /></td></tr>';
    echo '</table>';
}

function save_story_details($post_id) {
    if (!isset($_POST['story_details_nonce_field']) || 
        !wp_verify_nonce($_POST['story_details_nonce_field'], 'story_details_nonce')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    if (isset($_POST['story_location'])) {
        update_post_meta($post_id, '_story_location', sanitize_text_field($_POST['story_location']));
    }
    
    if (isset($_POST['graduation_year'])) {
        update_post_meta($post_id, '_graduation_year', sanitize_text_field($_POST['graduation_year']));
    }
    
    if (isset($_POST['current_status'])) {
        update_post_meta($post_id, '_current_status', sanitize_text_field($_POST['current_status']));
    }
}
add_action('save_post', 'save_story_details');

// Contact form handler
function handle_contact_form() {
    if (!wp_verify_nonce($_POST['nonce'], 'educatehers_nonce')) {
        wp_die('Security check failed');
    }
    
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $subject = sanitize_text_field($_POST['subject']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Send email
    $to = get_option('admin_email');
    $email_subject = 'Contact Form: ' . $subject;
    $email_message = "Name: $name\nEmail: $email\n\nMessage:\n$message";
    $headers = array('Reply-To: ' . $email);
    
    $sent = wp_mail($to, $email_subject, $email_message, $headers);
    
    if ($sent) {
        wp_send_json_success('Thank you for your message. We will get back to you soon!');
    } else {
        wp_send_json_error('Sorry, there was an error sending your message. Please try again.');
    }
}
add_action('wp_ajax_contact_form', 'handle_contact_form');
add_action('wp_ajax_nopriv_contact_form', 'handle_contact_form');

// Donation form handler (placeholder - integrate with payment gateway)
function handle_donation_form() {
    if (!wp_verify_nonce($_POST['nonce'], 'educatehers_nonce')) {
        wp_die('Security check failed');
    }
    
    $amount = floatval($_POST['amount']);
    $email = sanitize_email($_POST['email']);
    $name = sanitize_text_field($_POST['name']);
    
    // Here you would integrate with payment gateway (Stripe, PayPal, M-PESA)
    // For now, just log the donation attempt
    
    error_log("Donation attempt: $name ($email) - $amount USD");
    
    wp_send_json_success("Thank you $name! Your donation of $$amount will make a real difference.");
}
add_action('wp_ajax_donation_form', 'handle_donation_form');
add_action('wp_ajax_nopriv_donation_form', 'handle_donation_form');

// Add admin dashboard widget
function educatehers_dashboard_widget() {
    wp_add_dashboard_widget(
        'educatehers_stats',
        'EducateHers Kenya Stats',
        'educatehers_dashboard_widget_content'
    );
}
add_action('wp_dashboard_setup', 'educatehers_dashboard_widget');

function educatehers_dashboard_widget_content() {
    $stories_count = wp_count_posts('success_stories')->publish;
    $programs_count = wp_count_posts('programs')->publish;
    $team_count = wp_count_posts('team_members')->publish;
    
    echo '<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; text-align: center;">';
    echo '<div><strong>' . $stories_count . '</strong><br>Success Stories</div>';
    echo '<div><strong>' . $programs_count . '</strong><br>Programs</div>';
    echo '<div><strong>' . $team_count . '</strong><br>Team Members</div>';
    echo '</div>';
}

// Custom login page styling
function educatehers_login_styles() {
    wp_enqueue_style('educatehers-login', get_template_directory_uri() . '/assets/css/login.css');
}
add_action('login_enqueue_scripts', 'educatehers_login_styles');

// Custom logo for login page
function educatehers_login_logo() {
    $custom_logo_id = get_theme_mod('custom_logo');
    $logo = wp_get_attachment_image_src($custom_logo_id, 'full');
    
    if ($logo) {
        echo '<style type="text/css">
            #login h1 a, .login h1 a {
                background-image: url(' . $logo[0] . ');
                height: 80px;
                width: 100%;
                background-size: contain;
                background-repeat: no-repeat;
                padding-bottom: 30px;
            }
        </style>';
    }
}
add_action('login_enqueue_scripts', 'educatehers_login_logo');

// Customizer settings
function educatehers_customize_register($wp_customize) {
    // Contact Information Section
    $wp_customize->add_section('contact_info', array(
        'title' => 'Contact Information',
        'priority' => 30,
    ));
    
    // Phone setting
    $wp_customize->add_setting('contact_phone', array(
        'default' => '+254 700 000 000',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_phone', array(
        'label' => 'Phone Number',
        'section' => 'contact_info',
        'type' => 'text',
    ));
    
    // Email setting
    $wp_customize->add_setting('contact_email', array(
        'default' => 'info@educateherskenya.net',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label' => 'Email Address',
        'section' => 'contact_info',
        'type' => 'email',
    ));
    
    // Address setting
    $wp_customize->add_setting('contact_address', array(
        'default' => 'Nairobi, Kenya',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_address', array(
        'label' => 'Address',
        'section' => 'contact_info',
        'type' => 'text',
    ));
    
    // Social Media Section
    $wp_customize->add_section('social_media', array(
        'title' => 'Social Media Links',
        'priority' => 35,
    ));
    
    $social_networks = array('facebook', 'twitter', 'instagram', 'linkedin');
    
    foreach ($social_networks as $network) {
        $wp_customize->add_setting('social_' . $network, array(
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control('social_' . $network, array(
            'label' => ucfirst($network) . ' URL',
            'section' => 'social_media',
            'type' => 'url',
        ));
    }
}
add_action('customize_register', 'educatehers_customize_register');

// Security enhancements
function educatehers_security_headers() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
}
add_action('send_headers', 'educatehers_security_headers');

// Remove unnecessary WordPress features for security
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
?>