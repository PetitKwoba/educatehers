<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php _e('Skip to content', 'educatehers'); ?></a>

    <!-- Navigation -->
    <header id="masthead" class="site-header">
        <div class="header-container">
            <div class="logo">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    ?>
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo.svg" alt="<?php bloginfo('name'); ?>" class="logo-img">
                    <span><?php bloginfo('name'); ?></span>
                    <?php
                }
                ?>
            </div>
            
            <?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('header')) : ?>
                <?php elementor_theme_do_location('header'); ?>
            <?php else : ?>
                <nav class="main-nav" id="main-nav">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'menu_class'     => 'nav-left',
                        'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                        'fallback_cb'    => 'educatehers_default_menu'
                    ));
                    ?>
                    
                    <ul class="nav-right">
                        <!-- Search Form -->
                        <li class="search-item">
                            <form class="search-form" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                                <div class="search-input-group">
                                    <input type="search" placeholder="<?php _e('Search...', 'educatehers'); ?>" name="s" value="<?php echo get_search_query(); ?>" required>
                                    <button type="submit" aria-label="<?php _e('Submit search', 'educatehers'); ?>">
                                        <i class="fas fa-search" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </form>
                        </li>
                        
                        <!-- CTA Buttons -->
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('donate'))); ?>" class="btn btn-primary nav-cta"><?php _e('Donate', 'educatehers'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_permalink(get_page_by_path('volunteer'))); ?>" class="btn btn-outline nav-cta"><?php _e('Get Involved', 'educatehers'); ?></a></li>
                    </ul>
                    
                    <!-- Mobile Navigation Footer -->
                    <div class="mobile-nav-footer">
                        <div class="mobile-contact">
                            <h3><?php _e('Contact Us', 'educatehers'); ?></h3>
                            <p><i class="fas fa-envelope"></i> <?php echo get_option('admin_email'); ?></p>
                            <p><i class="fas fa-phone"></i> <?php echo get_theme_mod('contact_phone', '+254 700 000 000'); ?></p>
                        </div>
                        <div class="mobile-social">
                            <h3><?php _e('Follow Us', 'educatehers'); ?></h3>
                            <div class="social-links">
                                <?php if ($facebook_url = get_theme_mod('facebook_url')) : ?>
                                    <a href="<?php echo esc_url($facebook_url); ?>" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                <?php endif; ?>
                                <?php if ($twitter_url = get_theme_mod('twitter_url')) : ?>
                                    <a href="<?php echo esc_url($twitter_url); ?>" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                <?php endif; ?>
                                <?php if ($instagram_url = get_theme_mod('instagram_url')) : ?>
                                    <a href="<?php echo esc_url($instagram_url); ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                <?php endif; ?>
                                <?php if ($linkedin_url = get_theme_mod('linkedin_url')) : ?>
                                    <a href="<?php echo esc_url($linkedin_url); ?>" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <button class="mobile-close" aria-label="<?php _e('Close mobile menu', 'educatehers'); ?>">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </nav>
            <?php endif; ?>
            
            <div class="mobile-menu-toggle" aria-label="<?php _e('Toggle mobile menu', 'educatehers'); ?>" aria-expanded="false" aria-controls="main-nav">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </div>
        </div>
    </header>

<?php
/**
 * Default menu fallback
 */
function educatehers_default_menu() {
    echo '<ul class="nav-left">';
    echo '<li><a href="' . esc_url(home_url('/')) . '" class="nav-link">' . __('Home', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('about'))) . '" class="nav-link">' . __('About', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('programs')) . '" class="nav-link">' . __('Programs', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('impact'))) . '" class="nav-link">' . __('Impact', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('events')) . '" class="nav-link">' . __('Events', 'educatehers') . '</a></li>';
    echo '</ul>';
}
?>