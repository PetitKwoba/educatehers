<?php
/**
 * Template Name: Events Page
 * Description: Custom events page template for EducateHers Kenya with The Events Calendar integration
 */

get_header();
?>

<main>
    <!-- Events Page Header -->
    <section class="events-page-header">
        <div class="container">
            <h1>Our Events</h1>
            <p>Join us in our mission to empower girls through education. From workshops to ceremonies, 
               every event brings us closer to a future where all girls can reach their full potential.</p>
        </div>
    </section>

    <!-- Events Container -->
    <div class="events-container">
        
        <!-- Event Filters -->
        <div class="event-filters">
            <button class="filter-btn active" data-filter="all">All Events</button>
            <button class="filter-btn" data-filter="workshops">Workshops</button>
            <button class="filter-btn" data-filter="ceremonies">Ceremonies</button>
            <button class="filter-btn" data-filter="training">Training</button>
            <button class="filter-btn" data-filter="community">Community</button>
        </div>

        <!-- Upcoming Events Section -->
        <section class="events-section">
            <h2>Upcoming Events</h2>
            <div class="events-grid" id="upcoming-events">
                <?php echo do_shortcode('[upcoming_events limit="6"]'); ?>
            </div>
        </section>

        <!-- Event Statistics -->
        <section class="event-stats">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number"><?php echo educatehers_get_event_count('upcoming'); ?></span>
                    <span class="stat-label">Upcoming Events</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo educatehers_get_event_count('past'); ?></span>
                    <span class="stat-label">Past Events</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo educatehers_get_event_count('workshops'); ?></span>
                    <span class="stat-label">Workshops Held</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number"><?php echo get_option('educatehers_events_participants', '500+'); ?></span>
                    <span class="stat-label">Participants</span>
                </div>
            </div>
        </section>

        <!-- Past Events Section -->
        <section class="events-section">
            <h2>Past Events</h2>
            <div class="events-grid" id="past-events">
                <?php echo do_shortcode('[past_events limit="6"]'); ?>
            </div>
        </section>

        <!-- Events CTA -->
        <section class="events-cta">
            <div class="cta-content">
                <h3>Want to Join Our Next Event?</h3>
                <p>Stay updated with our upcoming events and be part of the change. 
                   Subscribe to our newsletter to never miss an opportunity to make a difference.</p>
                <a href="#newsletter" class="btn-primary">Subscribe to Updates</a>
            </div>
        </section>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Event filtering functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const eventCards = document.querySelectorAll('.event-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');

            const filter = this.getAttribute('data-filter');

            eventCards.forEach(card => {
                if (filter === 'all') {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                } else {
                    if (card.classList.contains('category-' + filter)) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 100);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                }
            });
        });
    });

    // Smooth scroll for internal links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add animation on scroll for event cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all event cards for animation
    eventCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });

    // Animate stats on scroll
    const statsSection = document.querySelector('.event-stats');
    if (statsSection) {
        const statsObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const numbers = entry.target.querySelectorAll('.stat-number');
                    numbers.forEach(num => {
                        const finalNumber = num.textContent;
                        if (!isNaN(finalNumber)) {
                            animateNumber(num, 0, parseInt(finalNumber), 2000);
                        }
                    });
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statsObserver.observe(statsSection);
    }

    // Number animation function
    function animateNumber(element, start, end, duration) {
        const startTime = performance.now();
        const difference = end - start;

        function updateNumber(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            const current = Math.floor(start + (difference * easeOutQuart(progress)));
            element.textContent = current;

            if (progress < 1) {
                requestAnimationFrame(updateNumber);
            } else {
                element.textContent = end;
            }
        }

        requestAnimationFrame(updateNumber);
    }

    // Easing function for smooth animation
    function easeOutQuart(t) {
        return 1 - (--t) * t * t * t;
    }
});
</script>

<?php get_footer(); ?>