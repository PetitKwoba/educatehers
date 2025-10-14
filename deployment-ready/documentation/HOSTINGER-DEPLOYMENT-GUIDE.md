# EducateHers Kenya - Hostinger Deployment Guide

## Pre-Deployment Checklist

### Files to Upload (Static Website)
- ✅ `index.html` (Homepage)
- ✅ `about.html`
- ✅ `donate.html`
- ✅ `events.html`
- ✅ `impact.html`
- ✅ `programs/` folder (all program pages)
- ✅ `assets/` folder (CSS, JS, images)
- ✅ `robots.txt`
- ✅ `sitemap.xml`
- ✅ `site.webmanifest`

### WordPress Theme Files (for WordPress Installation)
- ✅ `wp-theme/` folder (complete WordPress theme)

### Documentation Files (keep local, don't upload to public)
- 📋 All `.md` files (guides and documentation)
- 📋 `functions.php` (standalone version)

## Method 1: Static Website Upload (Recommended for Testing)

### Step 1: Access Hostinger File Manager

1. **Login to Hostinger**
   ```
   Go to: https://www.hostinger.com
   Login with your credentials
   ```

2. **Access hPanel**
   - Click on your hosting plan
   - Navigate to "File Manager"

3. **Navigate to Public Folder**
   ```
   Go to: /public_html/ or /domains/yourdomain.com/public_html/
   ```

### Step 2: Upload Files via File Manager

1. **Upload Main Files**
   - Upload `index.html` to root directory
   - Upload `about.html`, `donate.html`, `events.html`, `impact.html`
   - Upload `robots.txt`, `sitemap.xml`, `site.webmanifest`

2. **Upload Assets Folder**
   - Create `assets` folder in root
   - Upload entire contents of your `assets/` folder:
     - `assets/css/` (all CSS files)
     - `assets/js/` (all JavaScript files)
     - `assets/images/` (logo and images)

3. **Upload Programs Folder**
   - Create `programs` folder in root
   - Upload all HTML files from your `programs/` folder

### Step 3: Set Permissions
```
Files: 644 (readable by all, writable by owner)
Folders: 755 (executable and readable by all, writable by owner)
```

## Method 2: FTP Upload (Faster for Large Files)

### Step 1: Get FTP Credentials
1. In hPanel, go to "File Manager" → "FTP Accounts"
2. Note down:
   ```
   FTP Server: ftp.yourdomain.com
   Username: your_username
   Password: your_password
   Port: 21
   ```

### Step 2: Use FTP Client (FileZilla Recommended)

1. **Download FileZilla**
   ```
   https://filezilla-project.org/download.php?type=client
   ```

2. **Connect to Server**
   ```
   Host: ftp.yourdomain.com
   Username: your_username
   Password: your_password
   Port: 21
   ```

3. **Upload Files**
   - Navigate to `/public_html/` on remote server
   - Drag and drop your entire project folder contents

## Method 3: WordPress Installation (for Full CMS)

### Step 1: Install WordPress on Hostinger

1. **Auto-Install WordPress**
   ```
   hPanel → Auto Installer → WordPress → Install
   ```

2. **Choose Installation Path**
   ```
   Install to: yourdomain.com (root domain)
   Admin Username: your_choice
   Admin Password: strong_password
   Admin Email: your_email@domain.com
   ```

### Step 2: Upload Custom Theme

1. **Access WordPress Admin**
   ```
   https://yourdomain.com/wp-admin/
   ```

2. **Upload Theme via FTP**
   ```
   Upload wp-theme/ folder to:
   /public_html/wp-content/themes/educatehers-kenya/
   ```

3. **Activate Theme**
   ```
   WordPress Admin → Appearance → Themes → EducateHers Kenya → Activate
   ```

## Post-Upload Configuration

### Step 1: Test Website Functionality

**Check These Pages:**
- ✅ Homepage (index.html)
- ✅ About page
- ✅ Donate page (test payment forms)
- ✅ Events page
- ✅ Impact page
- ✅ All program pages

**Verify These Elements:**
- ✅ CSS styling loads correctly
- ✅ JavaScript functionality works
- ✅ Images display properly
- ✅ Navigation links work
- ✅ Contact forms function
- ✅ Mobile responsiveness

### Step 2: Domain Configuration

1. **Set Up Domain (if not done)**
   ```
   hPanel → Domains → Point domain to hosting
   ```

2. **SSL Certificate**
   ```
   hPanel → Security → SSL → Enable
   Wait for activation (up to 24 hours)
   ```

3. **Update Site URLs**
   ```
   Replace any localhost references with your domain:
   https://yourdomain.com
   ```

### Step 3: Performance Optimization

1. **Enable Gzip Compression**
   ```
   Add to .htaccess file:
   
   <IfModule mod_deflate.c>
       AddOutputFilterByType DEFLATE text/plain
       AddOutputFilterByType DEFLATE text/html
       AddOutputFilterByType DEFLATE text/xml
       AddOutputFilterByType DEFLATE text/css
       AddOutputFilterByType DEFLATE application/xml
       AddOutputFilterByType DEFLATE application/xhtml+xml
       AddOutputFilterByType DEFLATE application/rss+xml
       AddOutputFilterByType DEFLATE application/javascript
       AddOutputFilterByType DEFLATE application/x-javascript
   </IfModule>
   ```

2. **Browser Caching**
   ```
   Add to .htaccess:
   
   <IfModule mod_expires.c>
       ExpiresActive On
       ExpiresByType image/jpg "access plus 1 month"
       ExpiresByType image/jpeg "access plus 1 month"
       ExpiresByType image/gif "access plus 1 month"
       ExpiresByType image/png "access plus 1 month"
       ExpiresByType text/css "access plus 1 month"
       ExpiresByType application/pdf "access plus 1 month"
       ExpiresByType application/javascript "access plus 1 month"
       ExpiresByType application/x-javascript "access plus 1 month"
       ExpiresByType application/x-shockwave-flash "access plus 1 month"
       ExpiresByType image/x-icon "access plus 1 year"
       ExpiresDefault "access plus 2 days"
   </IfModule>
   ```

## Payment Gateway Setup (Post-Upload)

### Step 1: Payment Method Configuration

**For Production Use, Update These:**

1. **Stripe Configuration**
   ```javascript
   // In assets/js/donation.js
   const stripe = Stripe('pk_live_your_live_stripe_key'); // Replace test key
   ```

2. **PayPal Configuration**
   ```javascript
   // Update PayPal SDK URL
   script.src = 'https://www.paypal.com/sdk/js?client-id=your_live_paypal_client_id&currency=USD';
   ```

3. **M-PESA Setup**
   ```javascript
   // Update with live M-PESA credentials
   const mpesaConfig = {
       shortcode: 'your_live_shortcode',
       passkey: 'your_live_passkey',
       callbackUrl: 'https://yourdomain.com/mpesa-callback'
   };
   ```

### Step 2: Backend API Setup

**Create PHP Files for Payment Processing:**

1. **Create API Endpoints** (if using PHP backend)
   ```
   /api/process-mpesa-payment.php
   /api/process-airtel-payment.php
   /api/create-stripe-payment-intent.php
   /api/save-donation.php
   ```

2. **Database Setup** (if using MySQL)
   ```sql
   -- Run the SQL from PAYMENT-INTEGRATION-GUIDE.md
   -- Create donations and payment_transactions tables
   ```

## Email Configuration

### Step 1: Set Up Email Accounts

1. **Create Email Accounts in hPanel**
   ```
   info@yourdomain.com
   donations@yourdomain.com
   support@yourdomain.com
   ```

2. **Configure SMTP Settings**
   ```
   SMTP Server: mail.yourdomain.com
   Port: 587 (TLS) or 465 (SSL)
   Authentication: Yes
   ```

### Step 2: Update Contact Forms

**Update email recipients in contact forms:**
```javascript
// In assets/js/main.js or contact form handler
const formData = {
    to: 'info@yourdomain.com',
    // ... other form fields
};
```

## SEO and Analytics Setup

### Step 1: Google Analytics
```html
<!-- Add to all HTML pages before closing </head> tag -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_MEASUREMENT_ID');
</script>
```

### Step 2: Google Search Console
1. Verify domain ownership
2. Submit sitemap: `https://yourdomain.com/sitemap.xml`

### Step 3: Update Meta Tags
```html
<!-- Update in all HTML files -->
<meta property="og:url" content="https://yourdomain.com">
<meta property="og:image" content="https://yourdomain.com/assets/images/logo.png">
<link rel="canonical" href="https://yourdomain.com">
```

## Backup and Monitoring

### Step 1: Set Up Automatic Backups
```
hPanel → Backups → Enable automatic backups
Frequency: Daily
Retention: 30 days
```

### Step 2: Monitoring
- Set up uptime monitoring
- Monitor payment gateway status
- Regular security scans

## Troubleshooting Common Issues

### Issue 1: CSS/JS Not Loading
**Solution:**
```html
<!-- Ensure correct paths in HTML files -->
<link rel="stylesheet" href="assets/css/style.css">
<script src="assets/js/main.js"></script>
```

### Issue 2: Images Not Displaying
**Solution:**
```html
<!-- Use relative paths -->
<img src="assets/images/logo.svg" alt="EducateHers Kenya">
```

### Issue 3: Contact Forms Not Working
**Solution:**
- Check PHP version compatibility
- Verify email server settings
- Test form submission

### Issue 4: Payment Gateway Errors
**Solution:**
- Verify API keys are for production
- Check webhook URLs
- Test with small amounts first

## Final Deployment Checklist

Before Going Live:
- [ ] All files uploaded successfully
- [ ] SSL certificate active
- [ ] All pages load correctly
- [ ] Forms submit properly
- [ ] Payment methods tested
- [ ] Mobile responsiveness verified
- [ ] SEO meta tags updated
- [ ] Analytics tracking active
- [ ] Backup system configured
- [ ] Email accounts working
- [ ] Domain DNS configured correctly

## Support Resources

**Hostinger Support:**
- Knowledge Base: https://support.hostinger.com
- Live Chat: Available 24/7
- Email: support@hostinger.com

**Website Issues:**
- Check server error logs in hPanel
- Test in different browsers
- Use developer tools for debugging

---

**Need Help?** Contact the development team at dev@educateherskenya.net