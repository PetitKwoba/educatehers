<?php
/**
 * Single Event Template
 * The template for displaying single events from The Events Calendar
 */

get_header();

// Get event data
$event_id = get_the_ID();
$event_start_date = tribe_get_start_date($event_id, false, 'M j, Y');
$event_start_time = tribe_get_start_date($event_id, false, 'g:i A');
$event_end_date = tribe_get_end_date($event_id, false, 'M j, Y');
$event_end_time = tribe_get_end_date($event_id, false, 'g:i A');
$event_venue = tribe_get_venue($event_id);
$event_address = tribe_get_full_address($event_id);
$event_cost = tribe_get_cost($event_id, true);
$event_website = tribe_get_event_website_url($event_id);
$event_organizer = tribe_get_organizer($event_id);
$event_phone = tribe_get_organizer_phone($event_id);
$event_email = tribe_get_organizer_email($event_id);
$event_image = get_the_post_thumbnail_url($event_id, 'full');

// Get event categories
$event_categories = wp_get_post_terms($event_id, 'tribe_events_cat');
$category_class = '';
$category_name = 'General';
if (!empty($event_categories)) {
    $category_class = 'category-' . $event_categories[0]->slug;
    $category_name = $event_categories[0]->name;
}

// Check if event is past
$is_past = tribe_is_past_event($event_id);
?>

<main class="single-event-page">
    <!-- Event Header -->
    <section class="event-single-header">
        <div class="container">
            <div class="event-header-content">
                <div class="event-meta-badges">
                    <span class="event-category-badge <?php echo $category_class; ?>">
                        <?php echo esc_html($category_name); ?>
                    </span>
                    <?php if ($is_past): ?>
                        <span class="event-status-badge past">Past Event</span>
                    <?php else: ?>
                        <span class="event-status-badge upcoming">Upcoming</span>
                    <?php endif; ?>
                </div>
                
                <h1 class="event-title"><?php the_title(); ?></h1>
                
                <div class="event-date-time">
                    <i class="fas fa-calendar-alt"></i>
                    <span>
                        <?php echo esc_html($event_start_date); ?>
                        <?php if ($event_start_date !== $event_end_date): ?>
                            - <?php echo esc_html($event_end_date); ?>
                        <?php endif; ?>
                    </span>
                    <i class="fas fa-clock"></i>
                    <span><?php echo esc_html($event_start_time); ?> - <?php echo esc_html($event_end_time); ?></span>
                </div>
            </div>
        </div>
    </section>

    <div class="event-details-container">
        <div class="container">
            <div class="event-content-grid">
                
                <!-- Main Content -->
                <div class="event-main-content">
                    
                    <!-- Event Image -->
                    <?php if ($event_image): ?>
                        <div class="event-featured-image">
                            <img src="<?php echo esc_url($event_image); ?>" alt="<?php the_title_attribute(); ?>">
                        </div>
                    <?php endif; ?>

                    <!-- Event Description -->
                    <div class="event-description">
                        <h2>About This Event</h2>
                        <?php
                        if (have_posts()) {
                            while (have_posts()) {
                                the_post();
                                the_content();
                            }
                        }
                        ?>
                    </div>

                    <!-- Event Gallery (if available) -->
                    <?php if (function_exists('rwmb_meta') && rwmb_meta('event_gallery')): ?>
                        <div class="event-gallery">
                            <h3>Event Gallery</h3>
                            <div class="gallery-grid">
                                <?php
                                $images = rwmb_meta('event_gallery', array('size' => 'medium'));
                                foreach ($images as $image) {
                                    echo '<div class="gallery-item">';
                                    echo '<img src="' . esc_url($image['url']) . '" alt="' . esc_attr($image['alt']) . '">';
                                    echo '</div>';
                                }
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- Event Sidebar -->
                <div class="event-sidebar">
                    
                    <!-- Event Quick Details -->
                    <div class="event-quick-details">
                        <h3>Event Details</h3>
                        
                        <div class="detail-item">
                            <i class="fas fa-calendar-alt"></i>
                            <div>
                                <strong>Date & Time</strong>
                                <p><?php echo esc_html($event_start_date); ?><br>
                                   <?php echo esc_html($event_start_time); ?> - <?php echo esc_html($event_end_time); ?></p>
                            </div>
                        </div>

                        <?php if ($event_venue): ?>
                            <div class="detail-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Venue</strong>
                                    <p><?php echo esc_html($event_venue); ?>
                                       <?php if ($event_address): ?>
                                           <br><small><?php echo esc_html($event_address); ?></small>
                                       <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($event_cost): ?>
                            <div class="detail-item">
                                <i class="fas fa-tag"></i>
                                <div>
                                    <strong>Cost</strong>
                                    <p><?php echo wp_kses_post($event_cost); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($event_organizer): ?>
                            <div class="detail-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <strong>Organizer</strong>
                                    <p><?php echo esc_html($event_organizer); ?>
                                       <?php if ($event_phone): ?>
                                           <br><small><i class="fas fa-phone"></i> <?php echo esc_html($event_phone); ?></small>
                                       <?php endif; ?>
                                       <?php if ($event_email): ?>
                                           <br><small><i class="fas fa-envelope"></i> <a href="mailto:<?php echo esc_attr($event_email); ?>"><?php echo esc_html($event_email); ?></a></small>
                                       <?php endif; ?>
                                    </p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Registration/Action Buttons -->
                    <div class="event-actions">
                        <?php if (!$is_past): ?>
                            <?php if ($event_website): ?>
                                <a href="<?php echo esc_url($event_website); ?>" class="btn-register" target="_blank" rel="noopener">
                                    <i class="fas fa-external-link-alt"></i>
                                    Register for Event
                                </a>
                            <?php else: ?>
                                <a href="#contact" class="btn-register">
                                    <i class="fas fa-envelope"></i>
                                    Contact to Register
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <button class="btn-share" onclick="shareEvent()">
                            <i class="fas fa-share-alt"></i>
                            Share Event
                        </button>
                        
                        <a href="<?php echo esc_url(tribe_get_ical_link($event_id)); ?>" class="btn-calendar">
                            <i class="fas fa-calendar-plus"></i>
                            Add to Calendar
                        </a>
                    </div>

                    <!-- Share Options (Hidden by default) -->
                    <div class="share-options" id="shareOptions" style="display: none;">
                        <h4>Share this event:</h4>
                        <div class="share-buttons">
                            <a href="#" onclick="shareOnFacebook()" class="share-btn facebook">
                                <i class="fab fa-facebook-f"></i>
                                Facebook
                            </a>
                            <a href="#" onclick="shareOnTwitter()" class="share-btn twitter">
                                <i class="fab fa-twitter"></i>
                                Twitter
                            </a>
                            <a href="#" onclick="shareOnWhatsApp()" class="share-btn whatsapp">
                                <i class="fab fa-whatsapp"></i>
                                WhatsApp
                            </a>
                            <a href="#" onclick="copyEventLink()" class="share-btn copy">
                                <i class="fas fa-link"></i>
                                Copy Link
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Related Events -->
    <section class="related-events">
        <div class="container">
            <h2>Related Events</h2>
            <div class="events-grid">
                <?php
                // Get related events
                $related_events = tribe_get_events([
                    'posts_per_page' => 3,
                    'post__not_in' => [$event_id],
                    'meta_key' => '_EventStartDate',
                    'orderby' => 'meta_value',
                    'order' => 'ASC'
                ]);

                if (!empty($related_events)) {
                    foreach ($related_events as $related_event) {
                        echo educatehers_render_single_event($related_event->ID);
                    }
                } else {
                    echo '<p class="no-events">No related events found.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Back to Events -->
    <section class="back-to-events">
        <div class="container">
            <a href="<?php echo get_permalink(get_page_by_path('events')); ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i>
                Back to All Events
            </a>
        </div>
    </section>

</main>

<style>
/* Single Event Page Specific Styles */
.event-single-header {
    background: linear-gradient(135deg, var(--primary-orange) 0%, #ff8a50 100%);
    color: white;
    padding: 6rem 0 4rem;
    position: relative;
    overflow: hidden;
}

.event-single-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="40" r="3" fill="rgba(255,255,255,0.1)"/><circle cx="40" cy="80" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
    animation: float 20s ease-in-out infinite;
}

.event-header-content {
    text-align: center;
    position: relative;
    z-index: 1;
}

.event-meta-badges {
    margin-bottom: 1.5rem;
}

.event-category-badge,
.event-status-badge {
    display: inline-block;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
    margin: 0 0.5rem;
}

.event-status-badge.upcoming {
    background: rgba(76, 175, 80, 0.9);
}

.event-status-badge.past {
    background: rgba(102, 102, 102, 0.9);
}

.event-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.event-date-time {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 1rem;
    font-size: 1.1rem;
    opacity: 0.95;
}

.event-date-time i {
    color: rgba(255, 255, 255, 0.8);
}

.event-details-container {
    padding: 4rem 0;
}

.event-content-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

.event-featured-image {
    margin-bottom: 2rem;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
}

.event-featured-image img {
    width: 100%;
    height: auto;
    display: block;
}

.event-description h2 {
    color: var(--text-dark);
    margin-bottom: 1.5rem;
    font-size: 2rem;
}

.event-sidebar {
    position: sticky;
    top: 2rem;
    height: fit-content;
}

.event-quick-details {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 2rem;
}

.event-quick-details h3 {
    color: var(--text-dark);
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
}

.detail-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #eee;
}

.detail-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.detail-item i {
    color: var(--primary-orange);
    font-size: 1.1rem;
    margin-top: 0.2rem;
    min-width: 20px;
}

.detail-item strong {
    display: block;
    color: var(--text-dark);
    margin-bottom: 0.5rem;
}

.detail-item p {
    color: var(--text-light);
    margin: 0;
    line-height: 1.4;
}

.event-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.btn-register,
.btn-share,
.btn-calendar,
.btn-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 1rem 1.5rem;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    text-align: center;
}

.btn-register {
    background: linear-gradient(135deg, var(--primary-orange), #ff8a50);
    color: white;
}

.btn-share,
.btn-calendar {
    background: white;
    color: var(--text-dark);
    border: 2px solid #eee;
}

.btn-register:hover,
.btn-share:hover,
.btn-calendar:hover,
.btn-back:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    text-decoration: none;
    color: inherit;
}

.btn-back {
    background: var(--primary-blue);
    color: white;
    margin: 2rem auto;
    display: inline-flex;
}

.share-options {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 1.5rem;
    margin-top: 1rem;
}

.share-options h4 {
    margin-bottom: 1rem;
    color: var(--text-dark);
}

.share-buttons {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.5rem;
}

.share-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.8rem;
    border-radius: 8px;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
}

.share-btn.facebook { background: #1877f2; color: white; }
.share-btn.twitter { background: #1da1f2; color: white; }
.share-btn.whatsapp { background: #25d366; color: white; }
.share-btn.copy { background: #6c757d; color: white; }

.related-events {
    background: #f8f9fa;
    padding: 4rem 0;
}

.related-events h2 {
    text-align: center;
    margin-bottom: 3rem;
    color: var(--text-dark);
}

.back-to-events {
    padding: 2rem 0;
    text-align: center;
}

/* Responsive Design */
@media (max-width: 768px) {
    .event-title {
        font-size: 2.2rem;
    }
    
    .event-content-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
        padding: 0 1rem;
    }
    
    .event-sidebar {
        position: static;
    }
    
    .event-date-time {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .share-buttons {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function shareEvent() {
    const shareOptions = document.getElementById('shareOptions');
    shareOptions.style.display = shareOptions.style.display === 'none' ? 'block' : 'none';
}

function shareOnFacebook() {
    const url = encodeURIComponent(window.location.href);
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}`, '_blank', 'width=600,height=400');
}

function shareOnTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent(document.title);
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank', 'width=600,height=400');
}

function shareOnWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent(`Check out this event: ${document.title}`);
    window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
}

function copyEventLink() {
    navigator.clipboard.writeText(window.location.href).then(function() {
        alert('Event link copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}
</script>

<?php get_footer(); ?>