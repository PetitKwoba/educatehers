// events.js - handle event details modal and improved filtering
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('event-modal');
    if (!modal) return;

    const modalImage = modal.querySelector('.event-modal-image img');
    const modalTitle = modal.querySelector('#event-modal-title');
    const modalMeta = modal.querySelector('.event-modal-meta');
    const modalDesc = modal.querySelector('.event-modal-description');
    const modalRegister = modal.querySelector('.modal-register');
    const modalVolunteer = modal.querySelector('.modal-volunteer');
    const modalCalendarBtn = modal.querySelector('.modal-calendar');
    const modalShareBtn = modal.querySelector('.modal-share');

    // tiny toast for share confirmations
    let shareToast = document.querySelector('.share-toast');
    if (!shareToast) {
        shareToast = document.createElement('div');
        shareToast.className = 'share-toast';
        shareToast.setAttribute('role','status');
        shareToast.textContent = 'Link copied to clipboard';
        document.body.appendChild(shareToast);
    }

    const focusableSelector = 'a[href], button:not([disabled]), textarea, input, select';
    let lastFocused = null;
    let focusables = [];
    let firstFocusable = null;
    let lastFocusable = null;

    function openModalFromCard(card) {
        lastFocused = document.activeElement;
        const img = card.querySelector('.event-image img');
        const title = card.querySelector('h3')?.textContent || '';
        const metaType = card.querySelector('.event-type')?.textContent || '';
        const metaLoc = card.querySelector('.event-location')?.textContent || '';
        const desc = card.querySelector('p')?.textContent || '';

        modalImage.src = img ? img.src : '';
        modalImage.alt = img ? img.alt : title;
        modalTitle.textContent = title;
        modalMeta.innerHTML = `<span class="meta-type">${metaType}</span><span class="meta-loc">${metaLoc}</span>`;
        modalDesc.textContent = desc;

        // Update register href if the card contains a register link
        const registerLink = card.querySelector('a[href*="#register"]');
        if (registerLink) modalRegister.href = registerLink.getAttribute('href');
        else modalRegister.href = '#register';

    // store event data on modal for calendar/share actions
    modal.dataset.eventTitle = title;
    modal.dataset.eventDescription = desc;
    const dateMonth = card.querySelector('.event-date .month')?.textContent || '';
    const dateDay = card.querySelector('.event-date .day')?.textContent || '';
    const dateYear = card.querySelector('.event-date .year')?.textContent || '';
    modal.dataset.eventDate = `${dateYear}-${dateMonth}-${dateDay}`;

    modal.setAttribute('aria-hidden', 'false');
    modal.classList.add('open');
    // smooth transition: add class then focus
    modal.style.opacity = 0;
    requestAnimationFrame(() => { modal.style.transition = 'opacity 240ms ease'; modal.style.opacity = 1; });
    // trap focus
    focusables = Array.from(modal.querySelectorAll(focusableSelector));
    firstFocusable = focusables[0] || null;
    lastFocusable = focusables[focusables.length - 1] || null;
    if (firstFocusable) firstFocusable.focus();
    document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        // smooth close
        modal.style.opacity = 0;
        setTimeout(() => {
            modal.setAttribute('aria-hidden', 'true');
            modal.classList.remove('open');
            modal.style.transition = '';
            modal.style.opacity = '';
            document.body.style.overflow = '';
            if (lastFocused) lastFocused.focus();
        }, 240);
    }

    // wire up detail buttons
    document.querySelectorAll('.event-details-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            const id = this.getAttribute('data-event-id');
            const card = document.getElementById(id);
            if (card) openModalFromCard(card);
        });
    });

    // overlay and close button
    modal.addEventListener('click', function(e) {
        if (e.target.matches('[data-close]') || e.target.classList.contains('modal-close')) closeModal();
    });

    // focus trap: keep focus inside modal
    modal.addEventListener('keydown', function(e) {
        if (e.key === 'Tab' && focusables.length) {
            if (e.shiftKey && document.activeElement === firstFocusable) {
                e.preventDefault();
                lastFocusable.focus();
            } else if (!e.shiftKey && document.activeElement === lastFocusable) {
                e.preventDefault();
                firstFocusable.focus();
            }
        }
    });

    // keyboard: ESC to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false') {
            closeModal();
        }
    });

    // improve filter buttons to announce counts
    const filterBtns = document.querySelectorAll('#events .filter-btn');
    // re-query cards inside updateFilter to pick up any DOM changes
    const liveRegion = document.getElementById('events-live');
    const visibleCounter = document.querySelector('#events .filter-count');
    function updateFilter(filterBtn) {
        filterBtns.forEach(b => { b.classList.remove('active'); b.setAttribute('aria-selected','false'); });
        filterBtn.classList.add('active');
        filterBtn.setAttribute('aria-selected','true');
        const filter = (filterBtn.getAttribute('data-filter') || '').toLowerCase();
        let visible = 0;
        const cards = document.querySelectorAll('#events .event-card');
        cards.forEach(card => {
            const cat = (card.getAttribute('data-category') || '').toLowerCase();
            // match token boundaries (simple contains is fine but lowercase)
            if (filter === 'all' || cat.indexOf(filter) !== -1) {
                card.style.display = 'block';
                card.style.animation = 'fadeIn 0.45s ease-in';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });
        // If no cards visible and filter isn't 'all', attempt to fallback to 'all'
        if (visible === 0 && filter !== 'all') {
            console.info('[events] No cards matched filter "' + filter + '", falling back to all');
            updateFilter(document.querySelector('#events .filter-btn[data-filter="all"]'));
            return;
        }
        filterBtn.setAttribute('aria-pressed', 'true');
        filterBtn.setAttribute('data-visible', visible);
        if (liveRegion) {
            const label = filterBtn.textContent.trim();
            liveRegion.textContent = `${visible} result${visible !== 1 ? 's' : ''} for ${label}.`;
        }
        if (visibleCounter) {
            const label = filterBtn.textContent.trim();
            visibleCounter.textContent = `${visible} result${visible !== 1 ? 's' : ''} — ${label}`;
        }
    }

    filterBtns.forEach(btn => btn.addEventListener('click', function() { updateFilter(this); }));

    // initialize live counts on load
    if (filterBtns.length) updateFilter(filterBtns[0]);

    // Helper: generate a basic ICS file and trigger download
    function generateICS(title, desc, dateStr) {
        // dateStr is expected in format YYYY-MMM-DD (e.g., 2025-NOV-15)
        // Try to parse into YYYYMMDD
        try {
            const parts = dateStr.split('-');
            const y = parts[0];
            const mText = parts[1];
            const d = parts[2];
            const months = {JAN:'01',FEB:'02',MAR:'03',APR:'04',MAY:'05',JUN:'06',JUL:'07',AUG:'08',SEP:'09',OCT:'10',NOV:'11',DEC:'12'};
            const mm = months[mText.toUpperCase()] || '01';
            const dt = `${y}${mm}${d.padStart(2,'0')}`;
            const ics = `BEGIN:VCALENDAR\nVERSION:2.0\nPRODID:-//EducateHers//EN\nBEGIN:VEVENT\nUID:${Date.now()}@educateherskenya.net\nDTSTAMP:${dt}T090000Z\nDTSTART:${dt}T090000Z\nDTEND:${dt}T170000Z\nSUMMARY:${title}\nDESCRIPTION:${desc}\nEND:VEVENT\nEND:VCALENDAR`;
            const blob = new Blob([ics], { type: 'text/calendar;charset=utf-8' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a'); a.href = url; a.download = `${title.replace(/\s+/g,'_')}.ics`; document.body.appendChild(a); a.click(); a.remove(); URL.revokeObjectURL(url);
        } catch (err) { console.warn('ICS generation failed', err); }
    }

    // Share handler: copy event link/text to clipboard and show toast
    function shareEvent(title) {
        const shareText = `${title} — Learn more at ${location.href}#events`;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(shareText).then(() => {
                shareToast.classList.add('show');
                setTimeout(() => shareToast.classList.remove('show'), 2200);
            });
        } else {
            // fallback
            const ta = document.createElement('textarea'); ta.value = shareText; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); } catch(e){} ta.remove(); shareToast.classList.add('show'); setTimeout(() => shareToast.classList.remove('show'), 2200);
        }
    }

    // Wire up modal calendar & share buttons
    if (modalCalendarBtn) {
        modalCalendarBtn.addEventListener('click', function() {
            const t = modal.dataset.eventTitle || 'Event';
            const d = modal.dataset.eventDate || '';
            const desc = modal.dataset.eventDescription || '';
            generateICS(t, desc, d);
        });
    }

    if (modalShareBtn) {
        modalShareBtn.addEventListener('click', function() {
            const t = modal.dataset.eventTitle || '';
            shareEvent(t);
        });
    }

});
