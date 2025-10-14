# GiveWP Setup & Integration Guide
## EducateHers Kenya - Step-by-Step Implementation

*Created: October 9, 2025*

---

## 🚀 **Phase 1: Install GiveWP Plugin**

### Step 1: Plugin Installation
1. **Login to WordPress Admin**
   - Go to your WordPress admin dashboard
   - Navigate to `Plugins > Add New`

2. **Search and Install GiveWP**
   - Search for "GiveWP"
   - Click "Install Now" on the official GiveWP plugin
   - Click "Activate"

3. **Run Setup Wizard**
   - GiveWP will automatically redirect you to setup wizard
   - Follow the prompts to configure basic settings
   - Choose your currency (USD for international, KES for Kenya)
   - Set your organization details

---

## 💳 **Phase 2: Configure Payment Gateways**

### Stripe Configuration
1. **Install Stripe Add-on**
   ```
   Donations > Settings > Payment Gateways > Stripe
   Enable Stripe Gateway
   ```

2. **Add Stripe API Keys**
   - Get keys from https://dashboard.stripe.com/apikeys
   - Add Publishable Key: `pk_test_...` (for testing)
   - Add Secret Key: `sk_test_...` (for testing)
   - Enable "Test Mode" initially

3. **Configure Stripe Settings**
   - Statement Descriptor: "EducateHers Kenya"
   - Enable Apple Pay/Google Pay (optional)
   - Set webhook URL (GiveWP provides this automatically)

### PayPal Configuration
1. **Install PayPal Add-on**
   ```
   Donations > Settings > Payment Gateways > PayPal
   Enable PayPal Standard
   ```

2. **Add PayPal Details**
   - PayPal Email: your-paypal-business@email.com
   - Enable PayPal IPN verification
   - Set currency to USD

### M-PESA Configuration (Kenya)
1. **Install Third-party M-PESA Add-on**
   - Search for "GiveWP M-PESA" or "WooCommerce M-PESA" compatible plugins
   - Popular option: "Osen WC M-PESA" (adapt for GiveWP)

2. **Configure M-PESA Credentials**
   - Consumer Key from Safaricom
   - Consumer Secret from Safaricom
   - Shortcode (Paybill number)
   - Passkey for STK Push

---

## 📝 **Phase 3: Create Donation Form**

### Step 1: Create New Form
1. **Navigate to Forms**
   ```
   Donations > All Forms > Add New
   ```

2. **Basic Form Setup**
   - Form Title: "Support Girls' Education in Kenya"
   - Goal: $10,000 (optional)
   - Form Status: Published

### Step 2: Configure Donation Levels
```php
// Suggested Donation Levels:
$25 - School supplies for one girl (1 month)
$50 - Digital literacy training for one girl
$100 - Full month mentorship program
$250 - Safe learning space support
$500 - Full semester scholarship
$1000 - Classroom support (1 month)
Custom Amount - Let donors choose
```

### Step 3: Form Display Options
- **Multi-level Selection**: Enable
- **Default Amount**: $50
- **Custom Amount**: Enable
- **Recurring Donations**: Enable (monthly, quarterly, annually)

### Step 4: Form Fields Configuration
```php
// Required Fields:
- First Name
- Last Name  
- Email Address

// Optional Fields:
- Phone Number
- Address (for tax receipts)
- Company Name
- Comments/Special Instructions

// Custom Fields (add via Form Field Manager):
- Dedication Type (Honor/Memory/None)
- Dedication Name
- Dedication Message
```

---

## 🎨 **Phase 4: Style Integration**

### Step 1: Add Custom CSS
The custom CSS file we created (`give-custom.css`) will automatically style your forms to match the SHOFCO-inspired design.

### Step 2: Form Embedding Options

#### Option A: Replace Current Donate Page
1. **Edit your page-donate.php**
2. **Replace the form section with:**
```php
<?php
// Display GiveWP donation form
if (function_exists('give_form')) {
    echo give_form(YOUR_FORM_ID); // Replace with actual form ID
}
?>
```

#### Option B: Use Shortcode Method
1. **Get your form shortcode:**
   ```
   [give_form id="123"]  // Replace 123 with your form ID
   ```

2. **Add to any page/post:**
   - Edit your donate page in WordPress
   - Add the shortcode where you want the form
   - Save and preview

#### Option C: Widget/Block Method
1. **Use Gutenberg Block:**
   - Edit page in block editor
   - Add "GiveWP Donation Form" block
   - Select your form from dropdown

---

## ⚙️ **Phase 5: Advanced Configuration**

### Email Templates
1. **Customize Receipt Emails**
   ```
   Donations > Settings > Emails
   Configure donation receipt template
   Add organization branding
   Include impact messaging
   ```

2. **Donor Email Settings**
   - Thank you message customization
   - Tax receipt information
   - Impact updates signup

### Recurring Donations
1. **Enable Subscriptions**
   ```
   Donations > Settings > General
   Enable recurring donations
   Set available frequencies
   Configure subscription management
   ```

### Tax Receipts
1. **PDF Receipts Add-on**
   - Install "Give PDF Receipts" add-on
   - Customize receipt template
   - Add tax-deductible statement
   - Include organization letterhead

---

## 📊 **Phase 6: Testing & Go-Live**

### Testing Phase
1. **Test All Payment Methods**
   - Make test donations with each gateway
   - Verify email receipts are sent
   - Check donation data is saved correctly
   - Test recurring donation setup

2. **Test User Experience**
   - Mobile responsiveness
   - Form validation
   - Error handling
   - Success messages

### Go-Live Checklist
- [ ] Switch Stripe to live mode (live API keys)
- [ ] Switch PayPal to live mode
- [ ] Configure M-PESA live credentials
- [ ] Test with small real donations
- [ ] Set up donation monitoring
- [ ] Configure backup/export systems

---

## 📱 **Phase 7: Form Embedding Code**

### For Your Current donate.html
If you want to keep using your current donate.html file, you can embed GiveWP forms using iframe or AJAX:

```html
<!-- Add to your donate.html where you want the form -->
<div id="givewp-form-container">
    <iframe src="https://yourdomain.com/donation-form/" 
            width="100%" 
            height="800" 
            frameborder="0"
            style="border-radius: 12px;">
    </iframe>
</div>
```

### WordPress Shortcode Integration
```php
// Add to functions.php for shortcode support
function educatehers_donation_shortcode($atts) {
    $atts = shortcode_atts(array(
        'id' => '',
        'style' => 'full'
    ), $atts);
    
    if (function_exists('give_form') && $atts['id']) {
        return give_form($atts['id']);
    }
    return '<p>Please install GiveWP plugin.</p>';
}
add_shortcode('educatehers_donate', 'educatehers_donation_shortcode');

// Usage: [educatehers_donate id="123"]
```

---

## 🔧 **Quick Setup Commands**

### If you have WordPress CLI access:
```bash
# Install GiveWP via WP-CLI
wp plugin install give --activate

# Install Stripe add-on
wp plugin install give-stripe-gateway --activate

# Create sample donation form
wp give create-form --title="EducateHers Kenya Donation" --goal=10000
```

---

## 📋 **Implementation Checklist**

### Week 1: Foundation
- [ ] Install and activate GiveWP
- [ ] Complete initial setup wizard
- [ ] Configure basic settings

### Week 2: Payment Setup
- [ ] Set up Stripe account and configure
- [ ] Set up PayPal account and configure
- [ ] Research and set up M-PESA integration

### Week 3: Form Creation
- [ ] Create main donation form
- [ ] Configure donation levels
- [ ] Set up custom fields
- [ ] Test form functionality

### Week 4: Design Integration
- [ ] Apply custom CSS styling
- [ ] Integrate with current page design
- [ ] Test mobile responsiveness
- [ ] Optimize user experience

### Week 5: Testing & Launch
- [ ] Comprehensive testing
- [ ] Switch to live payment modes
- [ ] Monitor first real donations
- [ ] Set up reporting and analytics

---

## 💡 **Pro Tips**

1. **Start with Stripe**: It's the easiest to set up and most reliable
2. **Test Thoroughly**: Use test mode extensively before going live
3. **Mobile First**: Ensure forms work perfectly on mobile devices
4. **Keep It Simple**: Don't overwhelm donors with too many fields
5. **Monitor Performance**: Track form abandonment rates and optimize

---

## 🆘 **Need Help?**

### GiveWP Support Resources
- Documentation: https://givewp.com/documentation/
- Video Tutorials: https://givewp.com/videos/
- Support: https://givewp.com/support/

### Common Issues & Solutions
- **Form not showing**: Check shortcode ID and plugin activation
- **Payments failing**: Verify API keys and SSL certificate
- **Styling issues**: Check CSS conflicts and mobile compatibility
- **Email problems**: Configure SMTP and test email delivery

---

*This guide will have you processing real donations through GiveWP within 1-2 weeks instead of months of custom development!*