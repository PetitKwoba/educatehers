# Payment Integration Guide - EducateHers Kenya

## Overview
This guide provides comprehensive instructions for implementing and managing all payment methods integrated into the EducateHers Kenya website. The system supports multiple payment gateways to accommodate both local Kenyan and international donors.

## Supported Payment Methods

### 1. Credit/Debit Cards (Default)
- **Provider**: Stripe (primary), with fallback to built-in card processing
- **Supported Cards**: Visa, Mastercard, American Express, Discover
- **Currencies**: USD (primary), KES, EUR, GBP
- **Features**: Real-time processing, fraud protection, PCI compliance

### 2. PayPal
- **Type**: International payment gateway
- **Features**: Buyer protection, no account required for donors, multi-currency
- **Integration**: PayPal JavaScript SDK
- **Supported Currencies**: All major currencies

### 3. M-PESA (Kenya)
- **Provider**: Safaricom M-PESA API
- **Currency**: KES (Kenyan Shilling)
- **Features**: Mobile-first, instant processing, SMS confirmations
- **Target Audience**: Local Kenyan supporters

### 4. Stripe
- **Type**: Advanced payment processing
- **Features**: Modern UI, strong security, detailed analytics
- **Integration**: Stripe Elements and Payment Intents API
- **Benefits**: Bank-level security, real-time processing

### 5. Bank Transfer
- **Type**: Traditional bank transfer
- **Features**: No processing fees, ideal for large donations
- **Process**: Manual verification required
- **Target**: Corporate donors and major gifts

### 6. Airtel Money (Kenya)
- **Provider**: Airtel Money API
- **Currency**: KES (Kenyan Shilling)
- **Features**: Alternative to M-PESA for Airtel subscribers
- **Target Audience**: Airtel mobile subscribers in Kenya

## Implementation Details

### Frontend Components

#### 1. Payment Method Selection
```html
<div class="payment-methods">
    <label class="payment-method active">
        <input type="radio" name="payment_method" value="card" checked>
        <i class="fas fa-credit-card"></i>
        Credit/Debit Card
    </label>
    <!-- Additional payment methods -->
</div>
```

#### 2. Dynamic Payment Forms
Each payment method has its own form section that shows/hides based on selection:
- `#card-details` - Credit card form
- `#paypal-details` - PayPal information
- `#mpesa-details` - M-PESA instructions and phone input
- `#stripe-details` - Stripe Elements container
- `#bank-details` - Bank transfer information
- `#airtel-details` - Airtel Money instructions

### Backend Requirements

#### 1. API Endpoints Needed

```javascript
// Stripe Payment Intent
POST /create-stripe-payment-intent
{
    "amount": 5000, // Amount in cents
    "currency": "usd",
    "donation_type": "monthly",
    "donor_details": {...}
}

// M-PESA Payment
POST /process-mpesa-payment
{
    "phone": "254701234567",
    "amount": 50,
    "donation_type": "one-time",
    "donor_details": {...}
}

// Airtel Money Payment
POST /process-airtel-payment
{
    "phone": "254701234567",
    "amount": 50,
    "donation_type": "one-time",
    "donor_details": {...}
}

// Bank Transfer
POST /process-bank-transfer
{
    "amount": 50,
    "reference": "DONATION-123456",
    "donor_details": {...}
}

// Payment Status Check
GET /check-mpesa-status/{checkout_request_id}
GET /check-airtel-status/{transaction_id}

// Save Donation Data
POST /save-donation
{
    "payment_method": "mpesa",
    "payment_id": "transaction_id",
    "status": "completed",
    "donor_details": {...}
}
```

#### 2. Database Schema

```sql
-- Donations table
CREATE TABLE donations (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    donor_first_name VARCHAR(100) NOT NULL,
    donor_last_name VARCHAR(100) NOT NULL,
    donor_email VARCHAR(255) NOT NULL,
    donor_phone VARCHAR(20),
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'USD',
    payment_method ENUM('card', 'paypal', 'mpesa', 'stripe', 'bank', 'airtel') NOT NULL,
    payment_id VARCHAR(255),
    status ENUM('pending', 'completed', 'failed', 'cancelled') DEFAULT 'pending',
    donation_type ENUM('one-time', 'monthly') DEFAULT 'one-time',
    dedication_type VARCHAR(50),
    dedication_name VARCHAR(255),
    dedication_message TEXT,
    anonymous_gift BOOLEAN DEFAULT FALSE,
    email_updates BOOLEAN DEFAULT TRUE,
    tax_receipt BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Payment transactions table
CREATE TABLE payment_transactions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    donation_id BIGINT NOT NULL,
    transaction_id VARCHAR(255) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) NOT NULL,
    status VARCHAR(50) NOT NULL,
    gateway_response JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donation_id) REFERENCES donations(id)
);
```

### Configuration Required

#### 1. Environment Variables

```bash
# Stripe Configuration
STRIPE_PUBLISHABLE_KEY=pk_test_...
STRIPE_SECRET_KEY=sk_test_...
STRIPE_WEBHOOK_SECRET=whsec_...

# PayPal Configuration
PAYPAL_CLIENT_ID=your_paypal_client_id
PAYPAL_CLIENT_SECRET=your_paypal_client_secret
PAYPAL_MODE=sandbox # or live

# M-PESA Configuration
MPESA_CONSUMER_KEY=your_consumer_key
MPESA_CONSUMER_SECRET=your_consumer_secret
MPESA_SHORTCODE=174379
MPESA_PASSKEY=your_passkey
MPESA_CALLBACK_URL=https://yourdomain.com/mpesa-callback

# Airtel Money Configuration
AIRTEL_CLIENT_ID=your_airtel_client_id
AIRTEL_CLIENT_SECRET=your_airtel_client_secret
AIRTEL_MERCHANT_CODE=654321

# Bank Transfer Configuration
BANK_NAME="Equity Bank Kenya"
BANK_ACCOUNT_NAME="EducateHers Kenya"
BANK_ACCOUNT_NUMBER="1234567890"
BANK_SWIFT_CODE="EQBLKENA"

# Email Configuration
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USERNAME=your_email@gmail.com
SMTP_PASSWORD=your_app_password
```

#### 2. WordPress Integration (for wp-theme)

```php
// wp-theme/functions.php additions

// Enqueue payment scripts
function educatehers_payment_scripts() {
    if (is_page('donate')) {
        wp_enqueue_script('stripe-js', 'https://js.stripe.com/v3/', array(), null, true);
        wp_enqueue_script('paypal-js', 'https://www.paypal.com/sdk/js?client-id=' . get_option('paypal_client_id'), array(), null, true);
        wp_enqueue_script('donation-js', get_template_directory_uri() . '/assets/js/donation.js', array('jquery'), '1.0', true);
        
        // Localize script with AJAX URL and nonce
        wp_localize_script('donation-js', 'donation_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('donation_nonce'),
            'stripe_pk' => get_option('stripe_publishable_key')
        ));
    }
}
add_action('wp_enqueue_scripts', 'educatehers_payment_scripts');

// AJAX handlers for payment processing
add_action('wp_ajax_process_mpesa_payment', 'handle_mpesa_payment');
add_action('wp_ajax_nopriv_process_mpesa_payment', 'handle_mpesa_payment');

add_action('wp_ajax_process_airtel_payment', 'handle_airtel_payment');
add_action('wp_ajax_nopriv_process_airtel_payment', 'handle_airtel_payment');

add_action('wp_ajax_save_donation', 'handle_save_donation');
add_action('wp_ajax_nopriv_save_donation', 'handle_save_donation');
```

### Security Considerations

#### 1. Data Protection
- All payment forms use HTTPS encryption
- Sensitive payment data never stored in database
- PCI DSS compliance for card processing
- CSRF protection on all forms

#### 2. Fraud Prevention
- IP address logging and geolocation checks
- Amount limits and velocity checks
- Email verification for large donations
- Manual review for bank transfers

#### 3. Privacy Compliance
- GDPR compliance for EU donors
- Data retention policies
- Anonymous donation options
- Opt-out mechanisms for communications

### Testing

#### 1. Test Payment Methods

**Stripe Test Cards:**
```
Visa: 4242424242424242
Mastercard: 5555555555554444
Amex: 378282246310005
Declined: 4000000000000002
```

**PayPal Sandbox:**
- Use PayPal developer sandbox accounts
- Test with sandbox.paypal.com

**M-PESA Simulator:**
- Use Safaricom sandbox environment
- Test phone: 254708374149

#### 2. Test Scenarios
- [ ] Successful card payment
- [ ] Failed card payment
- [ ] PayPal payment flow
- [ ] M-PESA payment completion
- [ ] Bank transfer instructions
- [ ] Form validation
- [ ] Mobile responsiveness
- [ ] Error handling

### Monitoring and Analytics

#### 1. Key Metrics to Track
- Conversion rates by payment method
- Failed payment reasons
- Average donation amounts
- Geographic distribution
- Mobile vs desktop usage

#### 2. Error Logging
- Payment gateway responses
- Failed transaction details
- User agent and IP information
- Server-side error logs

### Maintenance

#### 1. Regular Tasks
- Monitor payment gateway status
- Update API credentials before expiry
- Review and reconcile transactions
- Update exchange rates for KES conversions
- Test payment flows monthly

#### 2. Updates Required
- Keep payment SDK versions current
- Monitor for new payment methods
- Update security certificates
- Review and update terms of service

### Support and Troubleshooting

#### Common Issues

**1. M-PESA Payment Failures**
- Check phone number format (254XXXXXXXXX)
- Verify sufficient balance
- Confirm M-PESA service availability

**2. Card Payment Declines**
- Insufficient funds
- Card expired or blocked
- International transaction restrictions

**3. PayPal Issues**
- Account limitations
- Unverified email addresses
- Browser compatibility

#### Contact Information
- Technical Support: dev@educateherskenya.net
- Financial Queries: finance@educateherskenya.net
- Emergency: +254-700-000-000

### Compliance and Legal

#### 1. Required Licenses
- Kenya Revenue Authority PIN
- NGO Registration Certificate
- Bank Account Documentation

#### 2. Tax Receipts
- Automatic generation for donations >$25
- Kenyan tax receipt format for local donors
- Annual summary statements

#### 3. Financial Reporting
- Monthly reconciliation reports
- Annual audited statements
- Transparent fund allocation disclosure

---

## Quick Start Checklist

- [ ] Set up Stripe account and get API keys
- [ ] Configure PayPal business account
- [ ] Apply for M-PESA Till Number
- [ ] Set up Airtel Money merchant account
- [ ] Configure bank account for transfers
- [ ] Set up SSL certificate
- [ ] Configure email notifications
- [ ] Test all payment methods
- [ ] Set up monitoring and alerts
- [ ] Create backup and recovery procedures

For detailed implementation assistance, contact the development team at dev@educateherskenya.net