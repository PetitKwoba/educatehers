# GiveWP Installation Step-by-Step Guide
## EducateHers Kenya - WordPress Plugin Installation

*Created: October 9, 2025*

---

## 🔧 **Method 1: WordPress Admin Dashboard Installation**

### Step 1: Access WordPress Admin
1. **Login to your WordPress site**
   ```
   Go to: https://yourdomain.com/wp-admin
   Enter your WordPress username and password
   ```

2. **Navigate to Plugins Section**
   ```
   Dashboard → Plugins → Add New
   ```

### Step 2: Search and Install GiveWP
1. **Search for GiveWP**
   - In the search box, type: `GiveWP`
   - Look for "GiveWP – Donation Plugin and Fundraising Platform"
   - Author: GiveWP
   - Verify it has 50,000+ active installations

2. **Install the Plugin**
   - Click "Install Now" button
   - Wait for installation to complete (usually 30-60 seconds)
   - Click "Activate" button

### Step 3: Initial Setup Wizard
1. **Setup Wizard Launch**
   - GiveWP will automatically redirect you to setup wizard
   - If not, go to: `Donations → Settings`

2. **Organization Information**
   ```
   Organization Name: EducateHers Kenya
   Organization Type: Educational/Nonprofit
   Country: Kenya
   Currency: USD (recommended for international donors)
   ```

3. **Payment Gateway Selection**
   ```
   Select: Stripe (we'll configure this next)
   Skip PayPal for now (can add later)
   ```

4. **Form Creation**
   ```
   Create your first form: "Support Girls' Education"
   Goal Amount: $10,000 (optional)
   ```

---

## 🔧 **Method 2: Manual Upload (If needed)**

### If WordPress Admin Method Doesn't Work:

1. **Download GiveWP**
   - Go to: https://wordpress.org/plugins/give/
   - Click "Download" to get the ZIP file

2. **Upload via WordPress**
   ```
   Dashboard → Plugins → Add New → Upload Plugin
   Choose File → Select give.zip
   Click "Install Now"
   Click "Activate Plugin"
   ```

---

## 🔧 **Method 3: FTP Upload (Advanced)**

### For FTP Access:
1. **Download and Extract**
   - Download GiveWP ZIP file
   - Extract to get `give` folder

2. **Upload via FTP**
   ```
   Upload 'give' folder to: /wp-content/plugins/
   Ensure path is: /wp-content/plugins/give/
   ```

3. **Activate in WordPress**
   ```
   Dashboard → Plugins → Installed Plugins
   Find "GiveWP" → Click "Activate"
   ```

---

## ⚙️ **Post-Installation Configuration**

### Step 1: Basic Settings
1. **Access GiveWP Settings**
   ```
   Dashboard → Donations → Settings
   ```

2. **General Settings**
   ```
   Currency: USD
   Currency Position: Before ($100)
   Thousands Separator: Comma (,)
   Decimal Separator: Period (.)
   Number of Decimals: 2
   ```

3. **Organization Details**
   ```
   Organization Name: EducateHers Kenya
   Organization Address: Nairobi, Kenya
   Organization Email: info@educateherskenya.net
   ```

### Step 2: Payment Gateway Setup (Stripe)
1. **Enable Stripe**
   ```
   Donations → Settings → Payment Gateways
   Check "Stripe" to enable
   Click "Save Changes"
   ```

2. **Stripe Configuration**
   ```
   Test Mode: Enable (for testing)
   Test Publishable Key: pk_test_[your_key]
   Test Secret Key: sk_test_[your_key]
   ```

   **Get Stripe Keys:**
   - Sign up at: https://stripe.com
   - Dashboard → Developers → API Keys
   - Copy both Publishable and Secret keys

### Step 3: Create Your First Donation Form
1. **Create New Form**
   ```
   Donations → All Forms → Add New
   ```

2. **Form Configuration**
   ```
   Title: Support Girls' Education in Kenya
   Goal: $10,000 (optional)
   Form Status: Published
   ```

3. **Donation Levels**
   ```
   $25 - School supplies for one girl (1 month)
   $50 - Digital literacy training for one girl  
   $100 - Full month mentorship program
   $250 - Safe learning space support
   $500 - Full semester scholarship
   $1000 - Classroom support (1 month)
   Custom Amount - Enable
   ```

4. **Form Display Options**
   ```
   Payment Fields: Show above donation levels
   Default Gateway: Stripe
   Offline Donations: Disable for now
   Terms and Conditions: Optional
   ```

---

## 🎨 **Apply Custom Styling**

### Step 1: Upload Custom CSS
The custom styling file we created earlier needs to be properly linked:

1. **Verify CSS File Location**
   ```
   Ensure file exists: /wp-theme/assets/css/give-custom.css
   ```

2. **Check Functions.php Integration**
   ```
   The custom styling should automatically load
   If not working, check functions.php has our GiveWP integration code
   ```

### Step 2: Test Form Styling
1. **View Your Form**
   ```
   Go to: Donations → All Forms
   Click "View" on your form
   Verify styling matches SHOFCO design
   ```

---

## 🧪 **Testing Your Setup**

### Step 1: Test Donation Form
1. **Access Your Form**
   ```
   Get shortcode: [give_form id="1"]
   Add to a test page or your donate page
   ```

2. **Test Donation Process**
   ```
   Use Stripe Test Cards:
   Success: 4242424242424242
   Decline: 4000000000000002
   CVV: Any 3 digits
   Date: Any future date
   ```

### Step 2: Verify Email Receipt
1. **Check Email Settings**
   ```
   Donations → Settings → Emails
   Test email delivery
   Customize receipt template
   ```

### Step 3: Review Donation Data
1. **Check Donation Records**
   ```
   Donations → All Donations
   Verify test donations are recorded
   Check donor information
   ```

---

## 🔍 **Troubleshooting Common Issues**

### Plugin Not Installing
```
Issue: Installation fails
Solution: 
- Check WordPress version (requires 5.0+)
- Verify sufficient disk space
- Try manual upload method
- Contact hosting provider
```

### Stripe Not Working
```
Issue: Payments not processing
Solution:
- Verify API keys are correct
- Check test mode is enabled
- Ensure SSL certificate is active
- Review Stripe dashboard for errors
```

### Styling Not Applied
```
Issue: Forms don't match design
Solution:
- Clear cache (if using caching plugin)
- Check CSS file path
- Verify functions.php integration
- Test with different theme temporarily
```

### Form Not Displaying
```
Issue: Shortcode shows nothing
Solution:
- Check form ID is correct
- Verify form is published
- Test with default theme
- Check for plugin conflicts
```

---

## 📋 **Installation Checklist**

### Pre-Installation
- [ ] WordPress 5.0+ installed
- [ ] SSL certificate active
- [ ] Admin access to WordPress
- [ ] Basic site backup created

### During Installation
- [ ] GiveWP plugin installed
- [ ] Plugin activated successfully
- [ ] Setup wizard completed
- [ ] Basic settings configured

### Post-Installation
- [ ] Stripe account created
- [ ] API keys configured
- [ ] Test donation form created
- [ ] Custom styling applied
- [ ] Test donation completed
- [ ] Email receipt received

### Go-Live Preparation
- [ ] Switch to live Stripe keys
- [ ] Real domain email configured
- [ ] SSL certificate verified
- [ ] Payment testing completed
- [ ] Donation tracking ready

---

## 🆘 **Getting Help**

### GiveWP Support Resources
- **Documentation**: https://givewp.com/documentation/
- **Video Tutorials**: https://givewp.com/videos/
- **Support Forum**: https://wordpress.org/support/plugin/give/
- **Premium Support**: https://givewp.com/support/ (for paid add-ons)

### WordPress Support
- **WordPress.org Forums**: https://wordpress.org/support/
- **WordPress Documentation**: https://wordpress.org/support/
- **Local WordPress Groups**: Search for Kenya WordPress community

### Stripe Support
- **Stripe Documentation**: https://stripe.com/docs
- **Stripe Support**: https://support.stripe.com/
- **Integration Guides**: https://stripe.com/docs/plugins/wordpress

---

## 📞 **Next Steps After Installation**

1. **Complete this installation guide**
2. **Test thoroughly with small amounts**
3. **Configure additional payment methods (PayPal, M-PESA)**
4. **Set up recurring donation campaigns**
5. **Create donor management workflows**
6. **Launch with marketing campaign**

---

## 💡 **Pro Tips for Success**

1. **Start Simple**: Get basic Stripe working first, add complexity later
2. **Test Everything**: Use test mode extensively before going live
3. **Mobile First**: Test on mobile devices - most donors use phones
4. **Keep Receipts**: Ensure email receipts work for tax purposes
5. **Monitor Closely**: Watch first real donations carefully
6. **Backup Regularly**: Keep backups of donation data

---

*This guide should get you from zero to accepting real donations in about 2-3 hours of setup time!*