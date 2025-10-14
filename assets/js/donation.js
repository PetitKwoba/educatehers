// Enhanced donation form with real payment processing
document.addEventListener('DOMContentLoaded', function() {
    // Only initialize donation logic on pages that include the donation form
    const donationForm = document.getElementById('donation-form');
    if (!donationForm) return; // no-op on pages without the full donate markup

    const typeButtons = document.querySelectorAll('.type-btn');
    const typeDescriptions = document.querySelectorAll('.type-description');
    const amountButtons = document.querySelectorAll('.amount-btn');
    const customAmountDiv = document.getElementById('custom-amount');
    const customAmountInput = document.getElementById('custom-amount-input');
    const submitBtn = document.querySelector('.donate-submit-btn .btn-amount');
    const impactBreakdown = document.getElementById('impact-breakdown');
    const dedicationToggle = document.getElementById('dedication-toggle');
    const dedicationContent = document.getElementById('dedication-content');
    const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
    const cardDetails = document.getElementById('card-details');
    const faqQuestions = document.querySelectorAll('.faq-question');

    let selectedAmount = 50;
    let selectedType = 'monthly';
    let selectedPaymentMethod = 'card';

    // Stripe configuration (replace with your publishable key) - created lazily
    let stripe, elements;

    // PayPal configuration
    let paypalButtonsRendered = false;

    // M-PESA configuration
    const mpesaConfig = {
        shortcode: '174379', // Replace with your M-PESA shortcode
        passkey: 'your_mpesa_passkey_here', // Replace with your passkey
        callbackUrl: window.location.origin + '/mpesa-callback'
    };

    // Handle donation type selection
    typeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.dataset.type;

            typeButtons.forEach(b => b.classList.remove('active'));
            typeDescriptions.forEach(d => d.classList.remove('active'));

            this.classList.add('active');
            const desc = document.querySelector(`[data-type="${type}"].type-description`);
            if (desc) desc.classList.add('active');

            selectedType = type;
            updateSubmitButton();
            updatePayPalButtons();
        });
    });

    // Handle amount selection
    amountButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const amount = this.dataset.amount;

            amountButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            if (amount === 'custom' && customAmountDiv && customAmountInput) {
                customAmountDiv.style.display = 'block';
                customAmountInput.focus();
                selectedAmount = parseInt(customAmountInput.value) || 0;
            } else {
                if (customAmountDiv) customAmountDiv.style.display = 'none';
                selectedAmount = parseInt(amount) || selectedAmount;
            }

            updateSubmitButton();
            updateImpactBreakdown();
            updatePayPalButtons();
        });
    });

    // Handle custom amount input
    if (customAmountInput) {
        customAmountInput.addEventListener('input', function() {
            selectedAmount = parseInt(this.value) || 0;
            updateSubmitButton();
            updateImpactBreakdown();
            updatePayPalButtons();
        });
    }

    // Handle payment method changes
    paymentMethods.forEach(method => {
        method.addEventListener('change', function() {
            document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('active'));
            if (this.closest && this.closest('.payment-method')) this.closest('.payment-method').classList.add('active');

            selectedPaymentMethod = this.value;

            // Show/hide payment method specific elements
            document.querySelectorAll('.payment-details').forEach(detail => {
                detail.style.display = 'none';
            });

            switch(this.value) {
                case 'card':
                    if (document.getElementById('card-details')) document.getElementById('card-details').style.display = 'block';
                    break;
                case 'paypal':
                    if (document.getElementById('paypal-details')) document.getElementById('paypal-details').style.display = 'block';
                    renderPayPalButtons();
                    break;
                case 'mpesa':
                    if (document.getElementById('mpesa-details')) document.getElementById('mpesa-details').style.display = 'block';
                    updateMPESAAmount();
                    break;
                case 'stripe':
                    if (document.getElementById('stripe-details')) document.getElementById('stripe-details').style.display = 'block';
                    renderStripeElements();
                    break;
                case 'bank':
                    if (document.getElementById('bank-details')) document.getElementById('bank-details').style.display = 'block';
                    updateBankReference();
                    break;
                case 'airtel':
                    if (document.getElementById('airtel-details')) document.getElementById('airtel-details').style.display = 'block';
                    updateAirtelAmount();
                    break;
            }
        });
    });

    // Update M-PESA amount display
    function updateMPESAAmount() {
        const mpesaAmountEl = document.getElementById('mpesa-amount');
        if (mpesaAmountEl) {
            const kesAmount = Math.round(selectedAmount * 131); // USD to KES conversion (approximate)
            mpesaAmountEl.textContent = `KES ${kesAmount.toLocaleString()}`;
        }
    }

    // Update Airtel Money amount display
    function updateAirtelAmount() {
        const airtelAmountEl = document.getElementById('airtel-amount');
        if (airtelAmountEl) {
            const kesAmount = Math.round(selectedAmount * 131); // USD to KES conversion (approximate)
            airtelAmountEl.textContent = `KES ${kesAmount.toLocaleString()}`;
        }
    }

    // Update bank transfer reference
    function updateBankReference() {
        const refEl = document.getElementById('donation-ref');
        if (refEl) {
            const timestamp = Date.now().toString().slice(-6);
            refEl.textContent = `${timestamp}`;
        }
    }

    // Render Stripe Elements lazily
    function renderStripeElements() {
        const stripeContainer = document.getElementById('stripe-elements');
        if (!stripeContainer || stripeContainer.hasChildNodes()) return;

        if (typeof Stripe === 'undefined') {
            console.warn('Stripe.js not loaded');
            return;
        }

        if (!stripe) {
            stripe = Stripe('pk_test_your_stripe_publishable_key_here'); // Replace with your Stripe key
            elements = stripe.elements();
        }

        const cardElementDiv = document.createElement('div');
        cardElementDiv.id = 'stripe-card-element';
        stripeContainer.appendChild(cardElementDiv);

        const cardElement = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#424770',
                    '::placeholder': { color: '#aab7c4' },
                    padding: '12px'
                },
                invalid: { color: '#9e2146' }
            }
        });
        cardElement.mount('#stripe-card-element');
    }

    // Update submit button text
    function updateSubmitButton() {
        const frequency = selectedType === 'monthly' ? '/month' : '';
        if (submitBtn) {
            submitBtn.textContent = `$${selectedAmount}${frequency}`;
        }
    }

    // Update impact breakdown
    function updateImpactBreakdown() {
        if (!impactBreakdown) return;

        const impacts = [
            { threshold: 25, icon: 'fas fa-graduation-cap', text: 'provides school supplies for one girl for a month' },
            { threshold: 50, icon: 'fas fa-laptop', text: 'funds digital literacy training for one girl' },
            { threshold: 100, icon: 'fas fa-users', text: 'sponsors a full month of mentorship program' },
            { threshold: 250, icon: 'fas fa-home', text: 'helps create safe learning spaces' },
            { threshold: 500, icon: 'fas fa-university', text: 'funds a full semester scholarship' },
            { threshold: 1000, icon: 'fas fa-globe', text: 'supports an entire classroom for a month' }
        ];

        let relevantImpacts = impacts.filter(impact => selectedAmount >= impact.threshold);
        if (relevantImpacts.length === 0) relevantImpacts = [impacts[0]];

        impactBreakdown.innerHTML = relevantImpacts.map(impact => `
            <div class="impact-item">
                <div class="impact-icon"><i class="${impact.icon}"></i></div>
                <div class="impact-text"><p><strong>$${selectedAmount}</strong> ${impact.text}</p></div>
            </div>
        `).join('');
    }

    // Handle dedication toggle
    if (dedicationToggle && dedicationContent) {
        dedicationToggle.addEventListener('change', function() {
            dedicationContent.style.display = this.checked ? 'block' : 'none';
        });
    }

    // Handle FAQ toggles
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const expanded = this.getAttribute('aria-expanded') === 'true';
            const answer = this.nextElementSibling;

            this.setAttribute('aria-expanded', !expanded);
            if (answer) answer.style.display = expanded ? 'none' : 'block';

            const chevron = this.querySelector('.fa-chevron-down');
            if (chevron) chevron.style.transform = expanded ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    });

    // PayPal Integration
    function renderPayPalButtons() {
        if (paypalButtonsRendered || selectedPaymentMethod !== 'paypal') return;

        const paypalContainer = document.getElementById('paypal-button-container');
        if (!paypalContainer || typeof paypal === 'undefined' || !paypal.Buttons) return;

        paypalContainer.innerHTML = '';

        paypal.Buttons({
            createOrder: function(data, actions) {
                return actions.order.create({
                    purchase_units: [{
                        amount: { value: (selectedAmount || 0).toString(), currency_code: 'USD' },
                        description: `EducateHers Kenya - ${selectedType} donation`,
                        custom_id: `donation_${Date.now()}`
                    }]
                });
            },
            onApprove: function(data, actions) {
                return actions.order.capture().then(function(details) {
                    showSuccessMessage(`Thank you ${details.payer.name.given_name}! Your PayPal donation of $${selectedAmount} has been processed successfully.`);
                    submitDonationData({ ...getFormData(), payment_method: 'paypal', payment_id: details.id, status: 'completed' });
                });
            },
            onError: function(err) {
                console.error('PayPal error:', err);
                showErrorMessage('PayPal payment failed. Please try again or use a different payment method.');
            }
        }).render('#paypal-button-container');

        paypalButtonsRendered = true;
    }

    function updatePayPalButtons() {
        paypalButtonsRendered = false;
        if (selectedPaymentMethod === 'paypal') setTimeout(renderPayPalButtons, 100);
    }

    // M-PESA Integration
    function processMPESAPayment() {
        const phoneNumber = document.getElementById('mpesa-phone')?.value || '';
        const formattedPhone = formatKenyanPhone(phoneNumber);

        if (!formattedPhone) return showErrorMessage('Please enter a valid Kenyan phone number (e.g., 254701234567 or 0701234567)');

        showLoadingMessage('Initiating M-PESA payment...');

        fetch('/process-mpesa-payment', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') },
            body: JSON.stringify({ phone: formattedPhone, amount: selectedAmount, donation_type: selectedType, ...getFormData() })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) { showSuccessMessage('M-PESA payment request sent to your phone. Please complete the payment on your device.'); pollMPESAStatus(data.checkout_request_id); }
            else showErrorMessage(data.message || 'M-PESA payment failed. Please try again.');
        })
        .catch(err => { console.error('M-PESA error:', err); showErrorMessage('Payment processing failed. Please try again.'); });
    }

    function formatKenyanPhone(phone) { phone = (phone||'').replace(/\D/g, ''); if (phone.startsWith('254')) return phone; if (phone.startsWith('0')) return '254' + phone.slice(1); if (phone.length === 9) return '254' + phone; return null; }

    function pollMPESAStatus(checkoutRequestId) {
        const maxPolls = 30; let pollCount = 0;
        const interval = setInterval(() => {
            pollCount++;
            fetch(`/check-mpesa-status/${checkoutRequestId}`).then(r => r.json()).then(data => {
                if (data.status === 'completed') { clearInterval(interval); showSuccessMessage(`Payment successful! Transaction ID: ${data.mpesa_receipt_number}`); submitDonationData({ ...getFormData(), payment_method: 'mpesa', payment_id: data.mpesa_receipt_number, status: 'completed' }); }
                else if (data.status === 'failed' || pollCount >= maxPolls) { clearInterval(interval); showErrorMessage('Payment was not completed. Please try again.'); }
            }).catch(err => { console.error('Status check error:', err); if (pollCount >= maxPolls) { clearInterval(interval); showErrorMessage('Payment status check failed. Please contact support if payment was deducted.'); } });
        }, 5000);
    }

    // Airtel Money Integration
    function processAirtelPayment() {
        const phoneNumber = document.getElementById('airtel-phone')?.value || '';
        const formattedPhone = formatKenyanPhone(phoneNumber);
        if (!formattedPhone) return showErrorMessage('Please enter a valid Kenyan phone number (e.g., 254701234567 or 0701234567)');
        showLoadingMessage('Initiating Airtel Money payment...');

        fetch('/process-airtel-payment', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') }, body: JSON.stringify({ phone: formattedPhone, amount: selectedAmount, donation_type: selectedType, ...getFormData() }) })
        .then(r => r.json()).then(data => { if (data.success) { showSuccessMessage('Airtel Money payment request sent to your phone. Please complete the payment on your device.'); pollAirtelStatus(data.transaction_id); } else showErrorMessage(data.message || 'Airtel Money payment failed. Please try again.'); })
        .catch(err => { console.error('Airtel Money error:', err); showErrorMessage('Payment processing failed. Please try again.'); });
    }

    function pollAirtelStatus(transactionId) { const maxPolls = 30; let pollCount = 0; const interval = setInterval(() => { pollCount++; fetch(`/check-airtel-status/${transactionId}`).then(r => r.json()).then(data => { if (data.status === 'completed') { clearInterval(interval); showSuccessMessage(`Payment successful! Transaction ID: ${data.airtel_transaction_id}`); submitDonationData({ ...getFormData(), payment_method: 'airtel', payment_id: data.airtel_transaction_id, status: 'completed' }); } else if (data.status === 'failed' || pollCount >= maxPolls) { clearInterval(interval); showErrorMessage('Payment was not completed. Please try again.'); } }).catch(err => { console.error('Status check error:', err); if (pollCount >= maxPolls) { clearInterval(interval); showErrorMessage('Payment status check failed. Please contact support if payment was deducted.'); } }); }, 5000); }

    // Bank Transfer Processing
    function processBankTransfer() {
        const formData = getFormData();
        const reference = document.getElementById('donation-ref')?.textContent || Date.now().toString().slice(-6);
        showLoadingMessage('Processing bank transfer instructions...');

        fetch('/process-bank-transfer', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') }, body: JSON.stringify({ amount: selectedAmount, donation_type: selectedType, reference: `DONATION-${reference}`, ...formData }) })
        .then(r => r.json()).then(data => { if (data.success) { showSuccessMessage(`Bank transfer instructions sent to your email. Please use reference: DONATION-${reference} when making the transfer.`); submitDonationData({ ...formData, payment_method: 'bank', payment_id: `DONATION-${reference}`, status: 'pending' }); } else showErrorMessage(data.message || 'Failed to process bank transfer request. Please try again.'); })
        .catch(err => { console.error('Bank transfer error:', err); showErrorMessage('Processing failed. Please try again.'); });
    }

    // Enhanced Stripe Payment Processing
    async function processStripePayment() {
        const formData = getFormData();
        showLoadingMessage('Processing payment...');

        try {
            const response = await fetch('/create-stripe-payment-intent', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') }, body: JSON.stringify({ amount: selectedAmount * 100, currency: 'usd', donation_type: selectedType, ...formData }) });
            const json = await response.json();
            const client_secret = json.client_secret;
            if (!client_secret) { showErrorMessage(json.error || 'Payment initialization failed'); return; }

            if (typeof stripe === 'undefined') { showErrorMessage('Payment provider not initialized'); return; }

            const cardEl = document.getElementById('stripe-card-element');
            const { error: stripeError, paymentIntent } = await stripe.confirmCardPayment(client_secret, { payment_method: { card: elements.getElement('card'), billing_details: { name: `${formData.first_name} ${formData.last_name}`, email: formData.email, phone: formData.phone } } });

            if (stripeError) showErrorMessage(stripeError.message);
            else { showSuccessMessage(`Thank you ${formData.first_name}! Your Stripe donation of $${selectedAmount} has been processed successfully.`); submitDonationData({ ...formData, payment_method: 'stripe', payment_id: paymentIntent.id, status: 'completed' }); }
        } catch (err) { console.error('Stripe error:', err); showErrorMessage('Payment processing failed. Please try again.'); }
    }

    // Get form data
    function getFormData() {
        return {
            first_name: document.getElementById('first-name')?.value || '',
            last_name: document.getElementById('last-name')?.value || '',
            email: document.getElementById('email')?.value || '',
            phone: document.getElementById('phone')?.value || '',
            amount: selectedAmount,
            donation_type: selectedType,
            dedication_type: document.querySelector('input[name="dedication_type"]:checked')?.value || '',
            dedication_name: document.getElementById('dedication-name')?.value || '',
            dedication_message: document.getElementById('dedication-message')?.value || '',
            email_updates: document.getElementById('email-updates')?.checked || false,
            anonymous_gift: document.getElementById('anonymous-gift')?.checked || false,
            tax_receipt: document.getElementById('tax-receipt')?.checked || false
        };
    }

    // Submit donation data to server
    function submitDonationData(data) {
        fetch('/save-donation', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') }, body: JSON.stringify(data) })
        .then(response => response.json())
        .then(result => { if (result.success && result.redirect_url) window.location.href = result.redirect_url; })
        .catch(error => { console.error('Data submission error:', error); });
    }

    // Form submission handler
    if (donationForm) {
        donationForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            if (!validateForm()) return;
            switch (selectedPaymentMethod) {
                case 'card': await processStripePayment(); break;
                case 'paypal': showErrorMessage('Please use the PayPal button above to complete your donation.'); break;
                case 'mpesa': processMPESAPayment(); break;
                case 'stripe': await processStripePayment(); break;
                case 'bank': processBankTransfer(); break;
                case 'airtel': processAirtelPayment(); break;
                default: showErrorMessage('Please select a payment method.');
            }
        });
    }

    // Enhanced form validation
    function validateForm() {
        const formData = getFormData();
        const errors = [];
        if (!formData.first_name.trim()) errors.push('First name is required');
        if (!formData.last_name.trim()) errors.push('Last name is required');
        if (!formData.email.trim() || !isValidEmail(formData.email)) errors.push('Valid email is required');
        if (selectedAmount < 1) errors.push('Donation amount must be at least $1');
        if (selectedAmount > 10000) errors.push('Donation amount cannot exceed $10,000');
        if (selectedPaymentMethod === 'mpesa') { const phone = document.getElementById('mpesa-phone')?.value; if (!phone || !formatKenyanPhone(phone)) errors.push('Valid Kenyan phone number is required for M-PESA'); }
        if (selectedPaymentMethod === 'airtel') { const phone = document.getElementById('airtel-phone')?.value; if (!phone || !formatKenyanPhone(phone)) errors.push('Valid Kenyan phone number is required for Airtel Money'); }
        if (errors.length > 0) { showErrorMessage(errors.join('. ')); return false; }
        return true;
    }

    function isValidEmail(email) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email); }

    // UI Helper functions
    function showSuccessMessage(message) {
        hideAllMessages();
        const successDiv = document.createElement('div');
        successDiv.className = 'donation-message success';
        successDiv.innerHTML = `<div class="message-content"><i class="fas fa-check-circle"></i><p>${message}</p></div>`;
        const container = document.querySelector('.donation-form-card') || donationForm;
        container.insertBefore(successDiv, container.firstChild);
        setTimeout(() => { donationForm.reset(); location.reload(); }, 3000);
    }

    function showErrorMessage(message) { hideAllMessages(); const errorDiv = document.createElement('div'); errorDiv.className = 'donation-message error'; errorDiv.innerHTML = `<div class="message-content"><i class="fas fa-exclamation-circle"></i><p>${message}</p></div>`; const container = document.querySelector('.donation-form-card') || donationForm; container.insertBefore(errorDiv, container.firstChild); setTimeout(hideAllMessages, 5000); }

    function showLoadingMessage(message) { hideAllMessages(); const loadingDiv = document.createElement('div'); loadingDiv.className = 'donation-message loading'; loadingDiv.innerHTML = `<div class="message-content"><i class="fas fa-spinner fa-spin"></i><p>${message}</p></div>`; const container = document.querySelector('.donation-form-card') || donationForm; container.insertBefore(loadingDiv, container.firstChild); }

    function hideAllMessages() { document.querySelectorAll('.donation-message').forEach(msg => msg.remove()); }

    // Initialize
    updateSubmitButton();
    updateImpactBreakdown();
    updateMPESAAmount();
    updateAirtelAmount();
    updateBankReference();

    // Load external payment SDKs lazily
    if (typeof paypal === 'undefined') {
        const paypalScript = document.createElement('script');
        paypalScript.src = 'https://www.paypal.com/sdk/js?client-id=your_paypal_client_id&currency=USD';
        paypalScript.onload = () => console.log('PayPal SDK loaded');
        document.head.appendChild(paypalScript);
    }

    if (typeof Stripe === 'undefined') {
        const stripeScript = document.createElement('script');
        stripeScript.src = 'https://js.stripe.com/v3/';
        stripeScript.onload = () => { stripe = Stripe('pk_test_your_stripe_publishable_key_here'); elements = stripe.elements(); console.log('Stripe SDK loaded'); };
        document.head.appendChild(stripeScript);
    } else { stripe = Stripe('pk_test_your_stripe_publishable_key_here'); elements = stripe.elements(); }

    // Update amount displays when amount changes
    function updateAllAmounts() { updateSubmitButton(); updateImpactBreakdown(); updateMPESAAmount(); updateAirtelAmount(); updatePayPalButtons(); }
    amountButtons.forEach(btn => btn.addEventListener('click', updateAllAmounts));
    if (customAmountInput) customAmountInput.addEventListener('input', updateAllAmounts);
});