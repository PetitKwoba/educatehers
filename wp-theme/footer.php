    <!-- Footer -->
    <footer class="footer">
        <?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('footer')) : ?>
            <?php elementor_theme_do_location('footer'); ?>
        <?php else : ?>
            <div class="footer-container">
                <!-- Main Footer Content -->
                <div class="footer-content">
                    <!-- Logo and Mission Section -->
                    <div class="footer-column footer-logo">
                        <div class="footer-brand">
                            <?php
                            if (has_custom_logo()) {
                                the_custom_logo();
                            } else {
                                ?>
                                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/logo.svg" alt="<?php bloginfo('name'); ?>" class="footer-logo-img">
                                <?php
                            }
                            ?>
                            <h3><?php bloginfo('name'); ?></h3>
                        </div>
                        <p><?php echo get_theme_mod('footer_description', __('Empowering girls and women through education, mentorship, and sustainable programs.', 'educatehers')); ?></p>
                        
                        <!-- Social Media Links -->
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

                    <!-- Quick Links Section -->
                    <div class="footer-column">
                        <h3><?php _e('Quick Links', 'educatehers'); ?></h3>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer-links',
                            'container'      => false,
                            'menu_class'     => 'footer-menu',
                            'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                            'fallback_cb'    => 'educatehers_footer_links_fallback'
                        ));
                        ?>
                    </div>

                    <!-- Programs Section -->
                    <div class="footer-column">
                        <h3><?php _e('Our Programs', 'educatehers'); ?></h3>
                        <?php
                        wp_nav_menu(array(
                            'theme_location' => 'footer-programs',
                            'container'      => false,
                            'menu_class'     => 'footer-menu',
                            'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                            'fallback_cb'    => 'educatehers_footer_programs_fallback'
                        ));
                        ?>
                    </div>

                    <!-- Contact Information Section -->
                    <div class="footer-column footer-contact">
                        <h3><?php _e('Contact Info', 'educatehers'); ?></h3>
                        <div class="contact-info">
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span><?php echo get_theme_mod('contact_address', __('Nairobi, Kenya', 'educatehers')); ?></span>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <a href="tel:<?php echo str_replace(' ', '', get_theme_mod('contact_phone', '+254700000000')); ?>">
                                    <?php echo get_theme_mod('contact_phone', '+254 700 000 000'); ?>
                                </a>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <a href="mailto:<?php echo get_option('admin_email'); ?>"><?php echo get_option('admin_email'); ?></a>
                            </div>
                        </div>
                        
                        <!-- Newsletter Signup -->
                        <div class="newsletter-signup">
                            <h4><?php _e('Stay Updated', 'educatehers'); ?></h4>
                            <p><?php _e('Subscribe to our newsletter for the latest updates', 'educatehers'); ?></p>
                            <?php
                            // Check if Contact Form 7 is active and display newsletter form
                            if (function_exists('wpcf7_contact_form')) {
                                $newsletter_form_id = get_theme_mod('newsletter_form_id');
                                if ($newsletter_form_id) {
                                    echo do_shortcode('[contact-form-7 id="' . $newsletter_form_id . '"]');
                                } else {
                                    // Fallback newsletter form
                                    ?>
                                    <form class="newsletter-form" action="#" method="post">
                                        <div class="newsletter-input-group">
                                            <input type="email" placeholder="<?php _e('Enter your email', 'educatehers'); ?>" required>
                                            <button type="submit"><?php _e('Subscribe', 'educatehers'); ?></button>
                                        </div>
                                    </form>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Footer Bottom -->
                <div class="footer-bottom">
                    <div class="footer-bottom-content">
                        <div class="copyright">
                            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. <?php _e('All rights reserved.', 'educatehers'); ?></p>
                        </div>
                        <div class="footer-bottom-links">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'footer-legal',
                                'container'      => false,
                                'menu_class'     => 'footer-legal-menu',
                                'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                                'fallback_cb'    => 'educatehers_footer_legal_fallback'
                            ));
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>

<?php
/**
 * Footer menu fallback functions
 */
function educatehers_footer_links_fallback() {
    echo '<ul class="footer-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">' . __('Home', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('about'))) . '">' . __('About', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('impact'))) . '">' . __('Impact', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_post_type_archive_link('events')) . '">' . __('Events', 'educatehers') . '</a></li>';
    echo '</ul>';
}

function educatehers_footer_programs_fallback() {
    echo '<ul class="footer-menu">';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('programs/digital-literacy'))) . '">' . __('Digital Literacy', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('programs/education-scholarships'))) . '">' . __('Education Scholarships', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('programs/mentorship'))) . '">' . __('Mentorship', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('programs/safe-learning-spaces'))) . '">' . __('Safe Learning Spaces', 'educatehers') . '</a></li>';
    echo '</ul>';
}

function educatehers_footer_legal_fallback() {
    echo '<ul class="footer-legal-menu">';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('privacy-policy'))) . '">' . __('Privacy Policy', 'educatehers') . '</a></li>';
    echo '<li><a href="' . esc_url(get_permalink(get_page_by_path('terms-of-service'))) . '">' . __('Terms of Service', 'educatehers') . '</a></li>';
    echo '</ul>';
}
?>