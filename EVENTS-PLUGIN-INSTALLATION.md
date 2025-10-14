# The Events Calendar Plugin Installation & Setup Guide

## Overview
This guide provides step-by-step instructions for installing and configuring The Events Calendar plugin for the EducateHers Kenya WordPress theme while maintaining the existing design structure.

## Table of Contents
1. [Plugin Installation](#plugin-installation)
2. [Basic Configuration](#basic-configuration)
3. [Theme Integration](#theme-integration)
4. [Custom Styling](#custom-styling)
5. [Content Migration](#content-migration)
6. [Testing & Troubleshooting](#testing--troubleshooting)
7. [Advanced Features](#advanced-features)

## Plugin Installation

### Method 1: WordPress Admin Dashboard
1. Log in to your WordPress admin dashboard
2. Navigate to **Plugins → Add New**
3. Search for "The Events Calendar"
4. Click **Install Now** on "The Events Calendar" by The Events Calendar
5. After installation, click **Activate**

### Method 2: Manual Installation
1. Download The Events Calendar plugin from wordpress.org
2. Upload the plugin files to `/wp-content/plugins/the-events-calendar/`
3. Activate the plugin through the **Plugins** menu in WordPress

### Required Dependencies
- WordPress 5.0 or higher
- PHP 7.4 or higher
- EducateHers Kenya theme (included in this package)

## Basic Configuration

### Initial Setup Wizard
1. After activation, you'll see a welcome screen
2. Follow the setup wizard to configure basic settings:
   - **Event slug**: Set to "events" (matches existing structure)
   - **Single event slug**: Set to "event"
   - **Default view**: Set to "List View"
   - **Events per page**: Set to 12

### General Settings
Navigate to **Events → Settings → General**:

```
Display Settings:
✓ Show events in main blog loop: NO
✓ Default events template: Events template
✓ Live refresh: Enabled
✓ Show comments: Disabled

URL Settings:
- Events URL slug: events
- Single event URL slug: event
- Date URL format: Default

Map Settings:
✓ Enable maps: Yes
- Default map view: Hybrid
- Map provider: Google Maps (configure API key)
```

### Display Settings
Navigate to **Events → Settings → Display**:

```
Template Settings:
✓ Default template: Use custom template
✓ Tribe Bar: Enabled
✓ Events title: "Upcoming Events"

Date/Time Format:
- Date format: F j, Y (March 15, 2024)
- Time format: g:i A (3:30 PM)
- Week starts on: Monday

Recurring Events:
✓ Enable recurring events: Yes
✓ Show recurring events: All instances
```

## Theme Integration

### Files Included
The following custom files are included in the theme:

1. **wp-theme/functions.php** - Main integration functions
2. **wp-theme/assets/css/events-calendar.css** - Custom styling
3. **wp-theme/page-events.php** - Custom events page template
4. **wp-theme/single-tribe_events.php** - Single event template

### Functions.php Integration
The theme's `functions.php` includes:

```php
// Events Calendar Support
add_theme_support('tribe-events-calendar');

// Custom shortcodes
[upcoming_events limit="6" category="workshops"]
[past_events limit="6"]

// Custom event rendering
educatehers_render_events()
educatehers_render_single_event()

// Event statistics
educatehers_get_event_count()
```

### Custom Shortcodes Usage

#### Upcoming Events
```php
// Display 6 upcoming events
echo do_shortcode('[upcoming_events limit="6"]');

// Display upcoming workshops only
echo do_shortcode('[upcoming_events limit="4" category="workshops"]');

// Display all upcoming events
echo do_shortcode('[upcoming_events]');
```

#### Past Events
```php
// Display 6 past events
echo do_shortcode('[past_events limit="6"]');

// Display past ceremonies only
echo do_shortcode('[past_events limit="4" category="ceremonies"]');
```

## Custom Styling

### CSS Integration
The custom CSS file `events-calendar.css` provides:

- **Brand consistency**: Orange (#ff6b35) and blue (#00bcd4) color scheme
- **Custom event cards**: Matching existing design
- **Responsive layout**: Mobile-optimized design
- **Animation effects**: Hover and scroll animations
- **Category styling**: Color-coded event categories

### Category Colors
```css
.category-workshops { --category-color: #ff6b35; }
.category-ceremonies { --category-color: #00bcd4; }
.category-training { --category-color: #4caf50; }
.category-community { --category-color: #ff9800; }
```

### Custom Classes
- `.event-card` - Individual event styling
- `.event-image` - Event featured image
- `.event-date-badge` - Date display badge
- `.event-category-badge` - Category indicator
- `.event-content` - Event text content
- `.event-meta` - Event metadata

## Content Migration

### Creating Event Categories
1. Navigate to **Events → Event Categories**
2. Create the following categories:
   ```
   - Workshops (slug: workshops)
   - Ceremonies (slug: ceremonies)
   - Training (slug: training)
   - Community (slug: community)
   ```

### Adding Your First Event
1. Go to **Events → Add New**
2. Fill in event details:
   ```
   Title: Digital Literacy Workshop for Girls
   Start Date: [Select date]
   Start Time: 9:00 AM
   End Date: [Same or different date]
   End Time: 4:00 PM
   
   Venue Information:
   Venue Name: EducateHers Community Center
   Address: Nairobi, Kenya
   
   Event Category: Workshops
   
   Event Cost: Free
   Event Website: [Registration URL if any]
   ```

3. Add featured image (recommended size: 800x600px)
4. Write event description in the content editor
5. Publish the event

### Importing Existing Events
If you have existing events in other formats:

1. **From CSV**: Use the Events Calendar Pro (premium) import feature
2. **Manual entry**: Copy content from existing pages
3. **From other plugins**: Use WordPress export/import tools

## Testing & Troubleshooting

### Pre-Launch Checklist
- [ ] Plugin activated successfully
- [ ] Custom templates loading correctly
- [ ] CSS styles applied properly
- [ ] Shortcodes working on events page
- [ ] Event categories created
- [ ] Sample events added
- [ ] Mobile responsiveness tested
- [ ] Event registration links working
- [ ] Calendar views functional

### Common Issues & Solutions

#### Issue: Events not displaying
**Solution**: 
1. Check if events are published (not draft)
2. Verify event dates are in the future for upcoming events
3. Clear any caching plugins
4. Check Events → Settings → Display

#### Issue: Styling not applied
**Solution**:
1. Ensure `events-calendar.css` is properly enqueued
2. Check browser console for CSS errors
3. Clear browser cache
4. Verify file permissions

#### Issue: Shortcodes not working
**Solution**:
1. Verify functions.php contains shortcode definitions
2. Check for PHP errors in error logs
3. Ensure proper WordPress hooks are used

#### Issue: Custom templates not loading
**Solution**:
1. Verify template file names match WordPress standards
2. Check template hierarchy
3. Clear any caching plugins
4. Review file permissions

### Debugging Tools
```php
// Add to functions.php for debugging
if (WP_DEBUG) {
    error_log('Events Calendar Debug: ' . print_r($debug_data, true));
}

// Check if plugin is active
if (class_exists('Tribe__Events__Main')) {
    // Plugin is active
}
```

## Advanced Features

### Custom Fields (Optional)
Add custom fields to events using Meta Box plugin:

```php
// Add to functions.php
add_action('add_meta_boxes', 'educatehers_event_meta_boxes');

function educatehers_event_meta_boxes() {
    add_meta_box(
        'educatehers_event_details',
        'Additional Event Details',
        'educatehers_event_details_callback',
        'tribe_events'
    );
}
```

### Google Calendar Integration
1. Install Events Calendar Pro (premium)
2. Configure Google Calendar API
3. Enable two-way sync
4. Set up automatic imports

### Email Notifications
```php
// Add to functions.php
add_action('tribe_events_event_save_post', 'educatehers_event_notification');

function educatehers_event_notification($event_id) {
    // Send notification email
    wp_mail(
        get_option('admin_email'),
        'New Event Published',
        'A new event has been published: ' . get_the_title($event_id)
    );
}
```

### SEO Optimization
1. Install Yoast SEO or RankMath
2. Configure event schema markup
3. Optimize event URLs
4. Set up event sitemaps

### Performance Optimization
```php
// Add to functions.php
add_action('wp_enqueue_scripts', 'educatehers_optimize_events');

function educatehers_optimize_events() {
    // Only load event assets on event pages
    if (is_singular('tribe_events') || tribe_is_events_home()) {
        wp_enqueue_style('educatehers-events', get_template_directory_uri() . '/assets/css/events-calendar.css');
    }
}
```

## Maintenance & Updates

### Regular Tasks
- **Weekly**: Review upcoming events
- **Monthly**: Update event categories if needed
- **Quarterly**: Review plugin updates
- **Annually**: Backup event data

### Backup Strategy
1. Use WordPress backup plugins
2. Export events regularly via **Events → Export**
3. Backup custom templates and CSS files
4. Document customizations

### Plugin Updates
1. Always backup before updating
2. Test updates on staging site first
3. Review changelog for breaking changes
4. Update custom code if necessary

## Support & Resources

### Documentation
- [The Events Calendar Documentation](https://docs.theeventscalendar.com/)
- [WordPress Codex](https://codex.wordpress.org/)
- [Theme Support Forum](https://educatehers.ke/support)

### Community
- [The Events Calendar Support](https://wordpress.org/support/plugin/the-events-calendar/)
- [WordPress Community Forum](https://wordpress.org/support/)

### Professional Support
For custom development or advanced features, contact:
- EducateHers Kenya Technical Team
- WordPress development professionals
- The Events Calendar Pro support (if using premium version)

---

## Quick Reference

### Essential URLs (after setup)
- Events archive: `yoursite.com/events/`
- Add new event: `yoursite.com/wp-admin/post-new.php?post_type=tribe_events`
- Event settings: `yoursite.com/wp-admin/edit.php?post_type=tribe_events&page=tribe-common`

### Key Shortcodes
```
[upcoming_events] - Display upcoming events
[past_events] - Display past events
[tribe_events view="list"] - Events list view
[tribe_events view="month"] - Events calendar view
```

### Important Notes
- Always backup before making changes
- Test on staging site first
- Keep plugin and theme updated
- Monitor performance impact
- Document any customizations

This installation guide ensures The Events Calendar plugin integrates seamlessly with the EducateHers Kenya theme while maintaining the existing design and functionality.