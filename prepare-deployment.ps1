# EducateHers Kenya - Deployment Preparation Script
# PowerShell Script to prepare files for Hostinger upload

Write-Host "EducateHers Kenya - Deployment Preparation" -ForegroundColor Green
Write-Host "=========================================" -ForegroundColor Green

# Create deployment folder
$deploymentPath = ".\deployment-ready"
if (Test-Path $deploymentPath) {
    Remove-Item $deploymentPath -Recurse -Force
    Write-Host "Cleared existing deployment folder" -ForegroundColor Yellow
}

New-Item -ItemType Directory -Path $deploymentPath
Write-Host "Created deployment folder: $deploymentPath" -ForegroundColor Cyan

# Copy main HTML files
Write-Host "Copying main website files..." -ForegroundColor Cyan
Copy-Item "index.html" -Destination $deploymentPath
Copy-Item "about.html" -Destination $deploymentPath
Copy-Item "donate.html" -Destination $deploymentPath
Copy-Item "events.html" -Destination $deploymentPath
Copy-Item "impact.html" -Destination $deploymentPath

# Copy essential files
Copy-Item "robots.txt" -Destination $deploymentPath
Copy-Item "sitemap.xml" -Destination $deploymentPath
Copy-Item "site.webmanifest" -Destination $deploymentPath

# Copy assets folder
Write-Host "Copying assets folder..." -ForegroundColor Cyan
Copy-Item "assets" -Destination $deploymentPath -Recurse

# Copy programs folder
Write-Host "Copying programs folder..." -ForegroundColor Cyan
Copy-Item "programs" -Destination $deploymentPath -Recurse

# Create WordPress theme package
Write-Host "Preparing WordPress theme..." -ForegroundColor Cyan
$wpThemePath = "$deploymentPath\wp-theme"
Copy-Item "wp-theme" -Destination $deploymentPath -Recurse

# Create documentation folder (don't upload to public)
$docsPath = "$deploymentPath\documentation"
New-Item -ItemType Directory -Path $docsPath
Write-Host "Copying documentation files..." -ForegroundColor Cyan

# Copy documentation files
$docFiles = @(
    "HOSTINGER-DEPLOYMENT-GUIDE.md",
    "PAYMENT-INTEGRATION-GUIDE.md",
    "README.md",
    "SEO-IMPLEMENTATION.md",
    "GIVEWP-INSTALLATION-GUIDE.md",
    "GIVEWP-SETUP-GUIDE.md",
    "EVENTS-PLUGIN-INSTALLATION.md",
    "PLUGIN-BASED-PAYMENT-IMPLEMENTATION.md",
    "PAYMENT-IMPLEMENTATION-TODO.md",
    "WEBSITE-TESTING-REPORT.md"
)

foreach ($file in $docFiles) {
    if (Test-Path $file) {
        Copy-Item $file -Destination $docsPath
    }
}

# Create .htaccess file for optimization
Write-Host "Creating .htaccess file..." -ForegroundColor Cyan
$htaccessContent = @"
# EducateHers Kenya - Hostinger Configuration

# Enable HTTPS redirect
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Gzip compression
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

# Browser caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 month"
    ExpiresByType image/jpeg "access plus 1 month"
    ExpiresByType image/gif "access plus 1 month"
    ExpiresByType image/png "access plus 1 month"
    ExpiresByType image/svg+xml "access plus 1 month"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/pdf "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/x-javascript "access plus 1 month"
    ExpiresByType application/x-shockwave-flash "access plus 1 month"
    ExpiresByType image/x-icon "access plus 1 year"
    ExpiresDefault "access plus 2 days"
</IfModule>

# Security headers
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Strict-Transport-Security "max-age=63072000; includeSubDomains; preload"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Prevent access to sensitive files
<Files ~ "^\.">
    Order allow,deny
    Deny from all
</Files>

# Custom error pages
ErrorDocument 404 /404.html
ErrorDocument 500 /500.html
"@

$htaccessContent | Out-File -FilePath "$deploymentPath\.htaccess" -Encoding ASCII

# Create upload instructions
Write-Host "Creating upload instructions..." -ForegroundColor Cyan
$uploadInstructions = @"
# EducateHers Kenya - Upload Instructions

## Files Ready for Upload

### For Static Website (Upload to /public_html/)
- All HTML files (index.html, about.html, etc.)
- assets/ folder (complete)
- programs/ folder (complete)
- robots.txt
- sitemap.xml  
- site.webmanifest
- .htaccess

### For WordPress Installation
- wp-theme/ folder → upload to /wp-content/themes/

### Documentation (Keep Local)
- documentation/ folder → DO NOT upload to public directory

## Upload Steps

1. **Via File Manager:**
   - Login to Hostinger hPanel
   - Go to File Manager
   - Navigate to /public_html/
   - Upload all files except wp-theme and documentation folders

2. **Via FTP (Recommended for faster upload):**
   - Use FileZilla or similar FTP client
   - Connect to your Hostinger FTP
   - Upload all files to /public_html/

3. **WordPress Theme (if using WordPress):**
   - Upload wp-theme/ folder to /wp-content/themes/
   - Rename to /wp-content/themes/educatehers-kenya/
   - Activate in WordPress admin

## Post-Upload Checklist
- [ ] Test all pages load correctly
- [ ] Verify images display properly  
- [ ] Test contact forms
- [ ] Check mobile responsiveness
- [ ] Test donation forms (with test payments)
- [ ] Verify SSL certificate is active
- [ ] Set up email accounts
- [ ] Configure analytics tracking

## Important Notes
- Replace all test API keys with production keys
- Update domain references from localhost
- Set up payment gateway webhooks
- Configure email SMTP settings
- Test thoroughly before announcing launch

For detailed instructions, see HOSTINGER-DEPLOYMENT-GUIDE.md
"@

$uploadInstructions | Out-File -FilePath "$deploymentPath\UPLOAD-INSTRUCTIONS.txt" -Encoding UTF8

# Create file structure summary
Write-Host "Generating deployment summary..." -ForegroundColor Cyan
$summary = @"
EducateHers Kenya - Deployment Package Created
==============================================

Files prepared for upload:

PUBLIC WEBSITE FILES (Upload to /public_html/):
✓ index.html (Homepage)
✓ about.html (About page)
✓ donate.html (Donation page with 6 payment methods)
✓ events.html (Events page)
✓ impact.html (Impact page)
✓ programs/ folder with all program pages
✓ assets/ folder with CSS, JS, and images
✓ robots.txt (SEO)
✓ sitemap.xml (SEO)
✓ site.webmanifest (PWA)
✓ .htaccess (Performance and security)

WORDPRESS THEME (Upload to /wp-content/themes/):
✓ wp-theme/ folder (Complete WordPress theme)

DOCUMENTATION (Keep local):
✓ Complete deployment and payment integration guides
✓ Setup instructions and troubleshooting

FEATURES INCLUDED:
✓ Responsive design for all devices
✓ Modern CSS with animations and effects
✓ 6 payment methods (Cards, PayPal, M-PESA, Stripe, Bank, Airtel)
✓ Contact forms and interactive elements
✓ SEO optimized pages
✓ WordPress/Elementor compatible theme
✓ Performance optimized (.htaccess)
✓ Security headers configured

Total files: $(Get-ChildItem $deploymentPath -Recurse | Measure-Object).Count

Next Steps:
1. Review UPLOAD-INSTRUCTIONS.txt
2. Upload files to Hostinger
3. Configure payment gateways
4. Test all functionality
5. Go live!

"@

Write-Host $summary -ForegroundColor Green

# Save summary to file
$summary | Out-File -FilePath "$deploymentPath\DEPLOYMENT-SUMMARY.txt" -Encoding UTF8

Write-Host "`nDeployment package created successfully!" -ForegroundColor Green
Write-Host "Location: $deploymentPath" -ForegroundColor Cyan
Write-Host "`nNext: Review UPLOAD-INSTRUCTIONS.txt and upload to Hostinger" -ForegroundColor Yellow