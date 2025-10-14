/**
 * Modern Interactions and Animations for EducateHers Kenya
 * Adds contemporary user experience enhancements
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================================================
    // Intersection Observer for Fade-in Animations
    // ==========================================================================
    
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Stop observing once animated
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Add animation classes to elements
    function initScrollAnimations() {
        // Add fade-in-up to cards and sections
        const cards = document.querySelectorAll('.modern-card, .feature-modern, .stats-modern');
        cards.forEach((card, index) => {
            card.classList.add('fade-in-up');
            card.style.transitionDelay = `${index * 0.1}s`;
            observer.observe(card);
        });

        // Add fade-in-left to odd sections
        const leftElements = document.querySelectorAll('.story-text, .program-overview .overview-text');
        leftElements.forEach(el => {
            el.classList.add('fade-in-left');
            observer.observe(el);
        });

        // Add fade-in-right to even sections
        const rightElements = document.querySelectorAll('.story-image, .program-overview .overview-image');
        rightElements.forEach(el => {
            el.classList.add('fade-in-right');
            observer.observe(el);
        });

        // Add scale-in to stat numbers
        const statItems = document.querySelectorAll('.stat-item');
        statItems.forEach((item, index) => {
            item.classList.add('scale-in');
            item.style.transitionDelay = `${index * 0.15}s`;
            observer.observe(item);
        });
    }

    // ==========================================================================
    // Modern Button Enhancements
    // ==========================================================================
    
    function enhanceButtons() {
        // Add modern classes to existing buttons
        const primaryBtns = document.querySelectorAll('.btn-primary, .cta-button, .donate-btn');
        primaryBtns.forEach(btn => {
            if (!btn.classList.contains('btn-modern')) {
                btn.classList.add('btn-modern', 'btn-primary-modern');
            }
        });

        const secondaryBtns = document.querySelectorAll('.btn-secondary');
        secondaryBtns.forEach(btn => {
            if (!btn.classList.contains('btn-modern')) {
                btn.classList.add('btn-modern', 'btn-secondary-modern');
            }
        });

        const outlineBtns = document.querySelectorAll('.btn-outline');
        outlineBtns.forEach(btn => {
            if (!btn.classList.contains('btn-modern')) {
                btn.classList.add('btn-modern', 'btn-outline-modern');
            }
        });

        // Add ripple effect to buttons
        const modernBtns = document.querySelectorAll('.btn-modern');
        modernBtns.forEach(btn => {
            btn.addEventListener('click', createRipple);
        });
    }

    function createRipple(event) {
        const button = event.currentTarget;
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s ease-out;
            pointer-events: none;
        `;
        
        button.style.position = 'relative';
        button.style.overflow = 'hidden';
        button.appendChild(ripple);
        
        setTimeout(() => ripple.remove(), 600);
    }

    // ==========================================================================
    // Modern Card Enhancements
    // ==========================================================================
    
    function enhanceCards() {
        // Add modern classes to existing cards
        const cards = document.querySelectorAll('.mission-card, .vision-card, .values-card, .impact-card, .program-card, .story-card');
        cards.forEach(card => {
            if (!card.classList.contains('modern-card')) {
                card.classList.add('modern-card');
            }
        });

        // Add feature classes to program cards
        const programCards = document.querySelectorAll('.program-card');
        programCards.forEach(card => {
            if (!card.classList.contains('feature-modern')) {
                card.classList.add('feature-modern');
            }
        });
    }

    // ==========================================================================
    // Modern Statistics Counter Animation
    // ==========================================================================
    
    function animateStats() {
        const statNumbers = document.querySelectorAll('.stat-number, .impact-stat .number');
        
        const statsObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const finalValue = element.textContent.replace(/[^\d]/g, '');
                    const duration = 2000;
                    
                    if (finalValue && !isNaN(finalValue)) {
                        animateNumber(element, 0, parseInt(finalValue), duration);
                    }
                    
                    statsObserver.unobserve(element);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach(stat => {
            statsObserver.observe(stat);
        });
    }

    function animateNumber(element, start, end, duration) {
        const startTime = performance.now();
        const originalText = element.textContent;
        const suffix = originalText.replace(/[\d,]/g, '');
        
        function updateNumber(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const current = Math.floor(start + (end - start) * easeOutQuart(progress));
            
            element.textContent = current.toLocaleString() + suffix;
            
            if (progress < 1) {
                requestAnimationFrame(updateNumber);
            }
        }
        
        requestAnimationFrame(updateNumber);
    }

    function easeOutQuart(t) {
        return 1 - (--t) * t * t * t;
    }

    // ==========================================================================
    // Modern Section Enhancements
    // ==========================================================================
    
    function enhanceSections() {
        // Add modern classes to sections
        const sections = document.querySelectorAll('.our-story, .mission-vision-full, .impact-stats, .programs-overview');
        sections.forEach((section, index) => {
            section.classList.add('modern-section');
            if (index % 2 === 1) {
                section.classList.add('section-bg-light');
            }
        });

        // Enhance section headers
        const sectionTitles = document.querySelectorAll('section h2, .section h2');
        sectionTitles.forEach(title => {
            if (!title.closest('.page-header')) {
                const header = document.createElement('div');
                header.className = 'section-header';
                title.parentNode.insertBefore(header, title);
                header.appendChild(title);
                title.classList.add('section-title');
            }
        });
    }

    // ==========================================================================
    // Modern Image Enhancements
    // ==========================================================================
    
    function enhanceImages() {
        const images = document.querySelectorAll('.story-image, .program-image, .impact-image');
        images.forEach(img => {
            img.classList.add('image-modern');
        });
    }

    // ==========================================================================
    // Modern Navigation Enhancements
    // ==========================================================================
    
    function enhanceNavigation() {
        // Add smooth scrolling for anchor links
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        anchorLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const headerOffset = 80;
                    const elementPosition = target.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Header scroll effect
        const header = document.querySelector('.site-header');
        if (header) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });
        }
    }

    // ==========================================================================
    // Modern Form Enhancements
    // ==========================================================================
    
    function enhanceForms() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            if (!form.classList.contains('search-form')) {
                form.classList.add('form-modern');
            }
        });

        const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], textarea, select');
        inputs.forEach(input => {
            input.classList.add('form-input');
            
            // Add floating label effect
            const label = input.previousElementSibling;
            if (label && label.tagName === 'LABEL') {
                label.classList.add('form-label');
            }
        });
    }

    // ==========================================================================
    // Modern Grid Layouts
    // ==========================================================================
    
    function enhanceGrids() {
        const grids = document.querySelectorAll('.mv-grid, .programs-grid, .stats-grid');
        grids.forEach(grid => {
            if (!grid.classList.contains('modern-grid')) {
                grid.classList.add('modern-grid');
                
                // Determine grid columns based on children count
                const children = grid.children.length;
                if (children === 2) {
                    grid.classList.add('grid-2');
                } else if (children === 3) {
                    grid.classList.add('grid-3');
                } else if (children >= 4) {
                    grid.classList.add('grid-4');
                }
            }
        });
    }

    // ==========================================================================
    // Modern Loading States
    // ==========================================================================
    
    function addLoadingStates() {
        // Add loading shimmer to images
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            if (!img.complete) {
                img.style.opacity = '0';
                img.addEventListener('load', function() {
                    this.style.transition = 'opacity 0.3s ease';
                    this.style.opacity = '1';
                });
            }
        });
    }

    // ==========================================================================
    // Parallax Effects
    // ==========================================================================
    
    function addParallaxEffects() {
        const parallaxElements = document.querySelectorAll('.page-header, .hero-section');
        
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            
            parallaxElements.forEach(element => {
                element.style.transform = `translateY(${rate}px)`;
            });
        });
    }

    // ==========================================================================
    // Mobile Touch Enhancements
    // ==========================================================================
    
    function addTouchEnhancements() {
        // Add touch feedback to cards
        const touchElements = document.querySelectorAll('.modern-card, .feature-modern');
        
        touchElements.forEach(element => {
            element.addEventListener('touchstart', function() {
                this.style.transform = 'scale(0.98)';
            });
            
            element.addEventListener('touchend', function() {
                this.style.transform = '';
            });
        });
    }

    // ==========================================================================
    // Initialize All Enhancements
    // ==========================================================================
    
    function init() {
        enhanceButtons();
        enhanceCards();
        enhanceSections();
        enhanceImages();
        enhanceNavigation();
        enhanceForms();
        enhanceGrids();
        initScrollAnimations();
        animateStats();
        addLoadingStates();
        addParallaxEffects();
        addTouchEnhancements();
        
        console.log('Modern enhancements initialized ✨');
    }

    // Initialize everything
    init();

    // Reinitialize on resize for responsive adjustments
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            // Reinitialize grid layouts
            enhanceGrids();
        }, 250);
    });
});

// ==========================================================================
// CSS Animation Keyframes (Added via JavaScript)
// ==========================================================================

const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    @keyframes shimmer {
        0% {
            background-position: -468px 0;
        }
        100% {
            background-position: 468px 0;
        }
    }
    
    .loading-shimmer {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 1000px 100%;
        animation: shimmer 2s infinite;
    }
`;
document.head.appendChild(style);