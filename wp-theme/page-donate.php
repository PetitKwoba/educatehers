<?php
/**
 * Template Name: Donate Page
 * 
 * The template for displaying the donation page
 *
 * @package EducateHers
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single')) : ?>
        <?php elementor_theme_do_location('single'); ?>
    <?php else : ?>
        <?php
        while (have_posts()) :
            the_post();
            ?>
            
            <!-- Hero Section -->
            <section class="donate-hero">
                <div class="container">
                    <div class="hero-content">
                        <div class="hero-text">
                            <h1>Empower Girls Through Education</h1>
                            <p class="hero-subtitle">Your donation creates lasting change by providing educational opportunities, mentorship, and safe learning spaces for girls across Kenya.</p>
                            
                            <div class="impact-stats">
                                <div class="stat-item">
                                    <div class="stat-number">2,500+</div>
                                    <div class="stat-label">Girls Educated</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">50+</div>
                                    <div class="stat-label">Communities Reached</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">85%</div>
                                    <div class="stat-label">Graduation Rate</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number">15</div>
                                    <div class="stat-label">Programs Running</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="hero-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-donation.jpg" alt="Girls learning together" loading="lazy">
                            <div class="hero-badge">
                                <div class="badge-icon">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <div class="badge-text">
                                    <strong>Trusted Nonprofit</strong>
                                    <span>Tax-deductible donations</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- GiveWP Donation Form Section -->
            <section class="donation-form-section">
                <div class="container">
                    <div class="form-intro">
                        <h2>Make Your Impact Today</h2>
                        <p>Choose an amount below to get started. Every donation, no matter the size, makes a real difference in a girl's life.</p>
                    </div>
                    
                    <div class="donation-form-container">
                        <?php
                        // Display GiveWP donation form
                        if (function_exists('give_form')) {
                            // Try to get form ID from page meta, fallback to first available form
                            $form_id = get_post_meta(get_the_ID(), 'give_form_id', true);
                            if (!$form_id) {
                                // Get the first available GiveWP form
                                $forms = get_posts(array(
                                    'post_type' => 'give_forms',
                                    'posts_per_page' => 1,
                                    'post_status' => 'publish'
                                ));
                                if ($forms) {
                                    $form_id = $forms[0]->ID;
                                }
                            }
                            
                            if ($form_id) {
                                echo give_form($form_id);
                            } else {
                                // Show setup instructions
                                echo '<div class="give-setup-notice">';
                                echo '<h3>Setup Required</h3>';
                                echo '<p>Please create a donation form in <strong>Donations > All Forms > Add New</strong> in your WordPress admin.</p>';
                                if (current_user_can('manage_options')) {
                                    echo '<a href="' . admin_url('post-new.php?post_type=give_forms') . '" class="btn btn-primary">Create Donation Form</a>';
                                }
                                echo '</div>';
                            }
                        } else {
                            // Fallback if GiveWP is not active
                            echo '<div class="plugin-notice">';
                            echo '<h3>GiveWP Plugin Required</h3>';
                            echo '<p>Please install and activate the GiveWP plugin to enable donation processing.</p>';
                            if (current_user_can('manage_options')) {
                                echo '<a href="' . admin_url('plugin-install.php?s=givewp&tab=search&type=term') . '" class="btn btn-primary">Install GiveWP</a>';
                            }
                            echo '</div>';
                        }
                        ?>
                                    <span class="stat-label"><?php echo get_theme_mod('donate_stat_1_label', __('of funds go directly to programs', 'educatehers')); ?></span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number"><?php echo get_theme_mod('donate_stat_2', '1,200+'); ?></span>
                                    <span class="stat-label"><?php echo get_theme_mod('donate_stat_2_label', __('girls supported this year', 'educatehers')); ?></span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number"><?php echo get_theme_mod('donate_stat_3', '50+'); ?></span>
                                    <span class="stat-label"><?php echo get_theme_mod('donate_stat_3_label', __('communities reached', 'educatehers')); ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="hero-image">
                            <?php 
                            $hero_image = get_theme_mod('donate_hero_image');
                            if ($hero_image) : ?>
                                <img src="<?php echo esc_url($hero_image); ?>" alt="<?php _e('Girls studying together in Kenya', 'educatehers'); ?>" loading="lazy">
                            <?php else : ?>
                                <div class="hero-placeholder">
                                    <i class="fas fa-heart"></i>
                                    <p><?php _e('Donation Hero Image', 'educatehers'); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Donation Form Section -->
            <section class="donation-section">
                <div class="container">
                    <div class="donation-wrapper">
                        <!-- Impact Preview -->
                        <div class="donation-sidebar">
                            <div class="impact-preview">
                                <h3><?php _e('Your Impact', 'educatehers'); ?></h3>
                                <div class="impact-breakdown" id="impact-breakdown">
                                    <div class="impact-item">
                                        <div class="impact-icon">
                                            <i class="fas fa-graduation-cap"></i>
                                        </div>
                                        <div class="impact-text">
                                            <p><strong>$25</strong> <?php _e('provides school supplies for one girl for a month', 'educatehers'); ?></p>
                                        </div>
                                    </div>
                                    <div class="impact-item">
                                        <div class="impact-icon">
                                            <i class="fas fa-laptop"></i>
                                        </div>
                                        <div class="impact-text">
                                            <p><strong>$50</strong> <?php _e('funds digital literacy training for one girl', 'educatehers'); ?></p>
                                        </div>
                                    </div>
                                    <div class="impact-item">
                                        <div class="impact-icon">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div class="impact-text">
                                            <p><strong>$100</strong> <?php _e('sponsors a full month of mentorship program', 'educatehers'); ?></p>
                                        </div>
                                    </div>
                                    <div class="impact-item">
                                        <div class="impact-icon">
                                            <i class="fas fa-home"></i>
                                        </div>
                                        <div class="impact-text">
                                            <p><strong>$250</strong> <?php _e('helps create safe learning spaces', 'educatehers'); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Trust Indicators -->
                            <div class="trust-indicators">
                                <h4><?php _e('Give with Confidence', 'educatehers'); ?></h4>
                                <div class="trust-badges">
                                    <div class="trust-badge">
                                        <i class="fas fa-shield-alt"></i>
                                        <span><?php _e('Secure SSL Encryption', 'educatehers'); ?></span>
                                    </div>
                                    <div class="trust-badge">
                                        <i class="fas fa-chart-line"></i>
                                        <span><?php _e('Transparent Impact Reporting', 'educatehers'); ?></span>
                                    </div>
                                    <div class="trust-badge">
                                        <i class="fas fa-award"></i>
                                        <span><?php _e('Registered Nonprofit', 'educatehers'); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Main Donation Form -->
                        <div class="donation-main">
                            <div class="donation-form-card">
                                <div class="form-header">
                                    <h2><?php _e('Transform a Life Today', 'educatehers'); ?></h2>
                                    <p><?php _e('Choose how you\'d like to make an impact. Monthly gifts provide steady support that helps us plan ahead and create lasting change.', 'educatehers'); ?></p>
                                </div>

                                <?php
                                // Check if WooCommerce is active for payment processing
                                if (class_exists('WooCommerce')) {
                                    // Display WooCommerce donation products or payment form
                                    echo do_shortcode('[woocommerce_cart]');
                                } else {
                                    // Display Contact Form 7 form if available
                                    $donation_form_id = get_theme_mod('donation_form_id');
                                    if ($donation_form_id && function_exists('wpcf7_contact_form')) {
                                        echo do_shortcode('[contact-form-7 id="' . $donation_form_id . '"]');
                                    } else {
                                        // Fallback donation form
                                        ?>
                                        <form class="donation-form" id="donation-form" action="<?php echo esc_url(admin_url('admin-ajax.php')); ?>" method="post">
                                            <?php wp_nonce_field('donation_form', 'donation_nonce'); ?>
                                            <input type="hidden" name="action" value="process_donation">
                                            
                                            <!-- Donation Type -->
                                            <div class="donation-type">
                                                <div class="type-buttons">
                                                    <button type="button" class="type-btn active" data-type="monthly">
                                                        <i class="fas fa-sync-alt"></i>
                                                        <span><?php _e('Monthly', 'educatehers'); ?></span>
                                                    </button>
                                                    <button type="button" class="type-btn" data-type="once">
                                                        <i class="fas fa-heart"></i>
                                                        <span><?php _e('Give Once', 'educatehers'); ?></span>
                                                    </button>
                                                </div>
                                                <p class="type-description active" data-type="monthly">
                                                    <?php _e('Your monthly gift provides steady, predictable support, allowing us to plan ahead and create long-term impact.', 'educatehers'); ?>
                                                </p>
                                                <p class="type-description" data-type="once">
                                                    <?php _e('A one-time gift makes an immediate impact and helps us respond to urgent needs in our communities.', 'educatehers'); ?>
                                                </p>
                                            </div>

                                            <!-- Amount Selection -->
                                            <div class="amount-selection">
                                                <h3><?php _e('Select Amount', 'educatehers'); ?></h3>
                                                <div class="amount-buttons">
                                                    <button type="button" class="amount-btn" data-amount="25">$25</button>
                                                    <button type="button" class="amount-btn active" data-amount="50">$50</button>
                                                    <button type="button" class="amount-btn" data-amount="100">$100</button>
                                                    <button type="button" class="amount-btn" data-amount="250">$250</button>
                                                    <button type="button" class="amount-btn" data-amount="500">$500</button>
                                                    <button type="button" class="amount-btn" data-amount="custom"><?php _e('Other', 'educatehers'); ?></button>
                                                </div>
                                                <div class="custom-amount" id="custom-amount">
                                                    <div class="amount-input-group">
                                                        <span class="currency-symbol">$</span>
                                                        <input type="number" id="custom-amount-input" name="custom_amount" placeholder="0" min="1" max="10000">
                                                    </div>
                                                </div>
                                                <input type="hidden" name="donation_amount" id="donation-amount" value="50">
                                                <input type="hidden" name="donation_type" id="donation-type" value="monthly">
                                            </div>

                                            <!-- Donor Information -->
                                            <div class="donor-info">
                                                <h3><?php _e('Your Information', 'educatehers'); ?></h3>
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <input type="text" name="first_name" placeholder="<?php _e('First Name', 'educatehers'); ?>" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <input type="text" name="last_name" placeholder="<?php _e('Last Name', 'educatehers'); ?>" required>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <input type="email" name="email" placeholder="<?php _e('Email Address', 'educatehers'); ?>" required>
                                                </div>
                                                <div class="form-group">
                                                    <input type="tel" name="phone" placeholder="<?php _e('Phone Number (Optional)', 'educatehers'); ?>">
                                                </div>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="form-submit">
                                                <button type="submit" class="donate-submit-btn">
                                                    <span class="btn-text"><?php _e('Complete Donation', 'educatehers'); ?></span>
                                                    <span class="btn-amount">$50</span>
                                                    <i class="fas fa-heart"></i>
                                                </button>
                                                <p class="security-note">
                                                    <i class="fas fa-lock"></i>
                                                    <?php _e('This is a demo form. Please integrate with a payment processor.', 'educatehers'); ?>
                                                </p>
                                            </div>
                                        </form>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Page Content -->
            <div class="container">
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>
            </div>

            <?php
        endwhile; // End of the loop.
        ?>
    <?php endif; ?>
</main><!-- #main -->

<?php
get_footer();
?>