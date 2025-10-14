// contact.js - AJAX submit for contact form
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.contact-form form');
    if (!form) return;

    // Create status element
    let statusEl = document.createElement('div');
    statusEl.className = 'contact-status';
    statusEl.style.marginTop = '0.75rem';
    form.appendChild(statusEl);

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        statusEl.textContent = '';
        const submitBtn = form.querySelector('button[type="submit"]');
        const data = {
            name: form.querySelector('#contact-name')?.value || '',
            email: form.querySelector('#contact-email')?.value || '',
            subject: form.querySelector('#contact-subject')?.value || 'Website contact',
            message: form.querySelector('#contact-message')?.value || ''
        };

        // basic client validation
        if (!data.name || !data.email || !data.message) {
            statusEl.textContent = 'Please fill in your name, valid email, and a message.';
            statusEl.style.color = '#b02a37';
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending…';

        fetch('/contact-handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        }).then(async res => {
            const json = await res.json().catch(() => ({}));
            if (res.ok && json.ok) {
                statusEl.textContent = json.message || 'Message sent. Thank you!';
                statusEl.style.color = '#0f5132';
                form.reset();
            } else {
                const msg = (json && json.errors) ? json.errors.join(' ') : 'Failed to send message.';
                statusEl.textContent = msg;
                statusEl.style.color = '#b02a37';
            }
        }).catch(err => {
            statusEl.textContent = 'Network error. Please try again later.';
            statusEl.style.color = '#b02a37';
        }).finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Send Message';
        });
    });
});
