(function () {
    'use strict';

    const body = document.body;
    const isStatic = body.dataset.staticMode === '1';
    const lang = body.dataset.lang || 'bn';
    const waNumber = body.dataset.waNumber || '8801711270278';

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // 1. Mobile Menu Toggle
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            if (menuIcon) {
                menuIcon.classList.toggle('fa-bars');
                menuIcon.classList.toggle('fa-xmark');
            }
        });
    }

    // 2. Hero Banner Slider (Auto-rotating + Prev/Next + Dots + Pause on Hover)
    const sliderWrap = document.getElementById('ldc-hero-slider');
    if (sliderWrap) {
        const slides = Array.from(sliderWrap.querySelectorAll('.hero-slide'));
        const dots = Array.from(sliderWrap.querySelectorAll('[data-slide-dot]'));
        const prevBtn = document.getElementById('slider-prev');
        const nextBtn = document.getElementById('slider-next');
        let current = 0;
        let timer = null;

        function goToSlide(idx) {
            if (slides.length === 0) return;
            current = (idx + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
            dots.forEach((d, i) => d.classList.toggle('is-active', i === current));
        }

        function startTimer() {
            if (slides.length <= 1) return;
            stopTimer();
            timer = setInterval(() => goToSlide(current + 1), 5000);
        }

        function stopTimer() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        if (prevBtn) prevBtn.addEventListener('click', () => { goToSlide(current - 1); startTimer(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { goToSlide(current + 1); startTimer(); });
        dots.forEach((d) => {
            d.addEventListener('click', () => {
                goToSlide(Number(d.dataset.slideDot || 0));
                startTimer();
            });
        });

        sliderWrap.addEventListener('mouseenter', stopTimer);
        sliderWrap.addEventListener('mouseleave', startTimer);
        startTimer();
    }

    // 3. Interactive Before / After Slider
    const baSlider = document.getElementById('ba-slider');
    const baContainer = document.getElementById('ba-container');
    if (baSlider && baContainer) {
        baSlider.addEventListener('input', (e) => {
            baContainer.style.setProperty('--pos', e.target.value + '%');
        });
    }

    // 4. FAQ Accordion
    document.querySelectorAll('[data-faq-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon');
            if (!panel) return;
            panel.classList.toggle('hidden');
            if (icon) icon.classList.toggle('rotate-180');
        });
    });

    // 5. Service Search & Category Filter
    const searchInput = document.getElementById('service-search-input');
    const filterButtons = document.querySelectorAll('[data-filter-cat]');
    const serviceCards = document.querySelectorAll('[data-service-card]');
    if (serviceCards.length > 0) {
        let activeCat = 'all';
        function filterCards() {
            const term = (searchInput ? searchInput.value : '').trim().toLowerCase();
            serviceCards.forEach((card) => {
                const cat = card.dataset.category || '';
                const kw = (card.dataset.keywords || card.textContent || '').toLowerCase();
                card.classList.toggle('hidden', !((activeCat === 'all' || cat === activeCat) && (term === '' || kw.includes(term))));
            });
        }
        if (searchInput) searchInput.addEventListener('input', filterCards);
        filterButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeCat = btn.dataset.filterCat || 'all';
                filterButtons.forEach((b) => {
                    b.classList.remove('bg-navy', 'text-white');
                    b.classList.add('bg-white', 'text-inkMuted');
                });
                btn.classList.remove('bg-white', 'text-inkMuted');
                btn.classList.add('bg-navy', 'text-white');
                filterCards();
            });
        });
    }

    // 6. Booking Form (WhatsApp sync + Prior Doctor Treatment toggle + Static Preview)
    const bookingForm = document.getElementById('ldc-booking-form');
    if (bookingForm) {
        const quickWaBtn = document.getElementById('ldc-quick-wa-btn');
        const phoneInput = document.getElementById('ldc-phone');
        const waInput = document.getElementById('ldc-wa');
        const waSameChk = document.getElementById('ldc-wa-same');
        const priorRadios = bookingForm.querySelectorAll('input[name="prior_treatment"]');
        const priorWrap = document.getElementById('ldc-prior-details-wrap');
        const priorTxtInput = document.getElementById('ldc-prior-details');

        if (waSameChk && phoneInput && waInput) {
            waSameChk.addEventListener('change', () => {
                if (waSameChk.checked) {
                    waInput.value = phoneInput.value;
                }
            });
            phoneInput.addEventListener('input', () => {
                if (waSameChk.checked) {
                    waInput.value = phoneInput.value;
                }
            });
        }

        function syncPriorWrap() {
            const val = bookingForm.querySelector('input[name="prior_treatment"]:checked')?.value || 'no';
            const show = val === 'yes';
            if (priorWrap) priorWrap.classList.toggle('hidden', !show);
            if (priorTxtInput) priorTxtInput.required = show;
        }
        priorRadios.forEach((r) => r.addEventListener('change', syncPriorWrap));
        syncPriorWrap();

        function buildWaMessage(serialCode) {
            const name = bookingForm.querySelector('[name="name"]')?.value.trim() || '';
            const phone = bookingForm.querySelector('[name="phone"]')?.value.trim() || '';
            const wa = bookingForm.querySelector('[name="patient_whatsapp"]')?.value.trim() || phone;
            const age = bookingForm.querySelector('[name="age"]')?.value.trim() || '';
            const date = bookingForm.querySelector('[name="date"]')?.value || '';
            const slotEl = bookingForm.querySelector('[name="time_slot"]');
            const slotText = slotEl ? slotEl.options[slotEl.selectedIndex].text.split('(')[0].trim() : '';
            const service = bookingForm.querySelector('[name="service"]')?.value || '';
            const priorVal = bookingForm.querySelector('input[name="prior_treatment"]:checked')?.value || 'no';
            const priorDetails = bookingForm.querySelector('[name="prior_doctor_details"]')?.value.trim() || '';
            const notes = bookingForm.querySelector('[name="notes"]')?.value.trim() || '';

            if (lang === 'bn') {
                return `আসসালামু আলাইকুম, আমি লালবাগ ডেন্টাল কেয়ার ও ক্লিনিকে সিরিয়াল নিতে চাই।\n`
                    + (serialCode ? `সিরিয়াল কোড: ${serialCode}\n` : '')
                    + `রোগীর নাম: ${name}\nমোবাইল: ${phone}\nরোগীর WhatsApp: ${wa}\nবয়স: ${age}\nসেবা: ${service}\nতারিখ: ${date} (${slotText})\nপূর্বে অন্য ডাক্তারের চিকিৎসা: ${priorVal === 'yes' ? 'হ্যাঁ' : 'না'}`
                    + (priorDetails ? `\nপূর্বের চিকিৎসার বিবরণ: ${priorDetails}` : '')
                    + (notes ? `\nবর্তমান সমস্যা: ${notes}` : '');
            }
            return `Assalamu Alaikum, I would like to book an appointment at Lalbagh Dental Care & Clinic.\n`
                + (serialCode ? `Serial Code: ${serialCode}\n` : '')
                + `Patient: ${name}\nMobile: ${phone}\nWhatsApp: ${wa}\nAge: ${age}\nService: ${service}\nDate: ${date} (${slotText})\nPrior Doctor Treatment: ${priorVal === 'yes' ? 'Yes' : 'No'}`
                + (priorDetails ? `\nPrior Details: ${priorDetails}` : '')
                + (notes ? `\nCurrent Symptoms: ${notes}` : '');
        }

        if (quickWaBtn) {
            quickWaBtn.addEventListener('click', () => {
                if (!bookingForm.reportValidity()) return;
                window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(buildWaMessage(''))}`, '_blank', 'noopener,noreferrer');
            });
        }

        if (isStatic) {
            bookingForm.addEventListener('submit', (e) => {
                e.preventDefault();
                if (!bookingForm.reportValidity()) return;
                const name = bookingForm.querySelector('[name="name"]').value.trim();
                const phone = bookingForm.querySelector('[name="phone"]').value.trim();
                const wa = bookingForm.querySelector('[name="patient_whatsapp"]')?.value.trim() || phone;
                const date = bookingForm.querySelector('[name="date"]').value;
                const slotEl = bookingForm.querySelector('[name="time_slot"]');
                const slotText = slotEl.options[slotEl.selectedIndex].text.split('(')[0].trim();
                const service = bookingForm.querySelector('[name="service"]').value;
                const priorVal = bookingForm.querySelector('input[name="prior_treatment"]:checked')?.value || 'no';
                const priorDetails = bookingForm.querySelector('[name="prior_doctor_details"]')?.value.trim() || '';

                const store = JSON.parse(localStorage.getItem('ldc_appointments') || '[]');
                const token = store.filter((x) => x.date === date).length + 1;
                const serialCode = `LDC-${date.replace(/-/g, '').slice(2)}-${String(token).padStart(2, '0')}`;
                store.unshift({ serial_code: serialCode, token_number: token, name, phone, patient_whatsapp: wa, date, time_slot: slotText, service, prior_treatment: priorVal, prior_doctor_details: priorDetails, status: 'pending' });
                localStorage.setItem('ldc_appointments', JSON.stringify(store));

                const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(buildWaMessage(serialCode))}`;
                const card = document.getElementById('ldc-booking-card');
                if (card) {
                    const priorLabel = lang === 'bn' ? (priorVal === 'yes' ? 'হ্যাঁ' : 'না') : (priorVal === 'yes' ? 'Yes' : 'No');
                    card.innerHTML = `
                        <div class="p-6 sm:p-8 space-y-5">
                            <div class="pb-4 border-b border-dashed border-slate-300 flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-semibold text-navy">${escapeHtml(lang === 'bn' ? 'লালবাগ ডেন্টাল কেয়ার ও ক্লিনিক' : 'Lalbagh Dental Care & Clinic')}</span>
                                    <h3 class="font-heading font-bold text-xl text-ink">${escapeHtml(lang === 'bn' ? 'আপনার সিরিয়াল স্লিপ' : 'Your Serial Slip')}</h3>
                                </div>
                                <strong class="text-xl font-heading text-brickAlert">#${String(token).padStart(2, '0')}</strong>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                                <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${escapeHtml(lang === 'bn' ? 'সিরিয়াল কোড' : 'Serial Code')}</span><strong class="text-navy">${escapeHtml(serialCode)}</strong></div>
                                <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${escapeHtml(lang === 'bn' ? 'রোগীর নাম' : 'Patient')}</span><strong>${escapeHtml(name)}</strong></div>
                                <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${escapeHtml(lang === 'bn' ? 'মোবাইল / WhatsApp' : 'Phone / WhatsApp')}</span><strong>${escapeHtml(phone)} / ${escapeHtml(wa)}</strong></div>
                                <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${escapeHtml(lang === 'bn' ? 'তারিখ ও সময়' : 'Date & Slot')}</span><strong>${escapeHtml(date)} (${escapeHtml(slotText)})</strong></div>
                                <div class="sm:col-span-2 p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${escapeHtml(lang === 'bn' ? 'পূর্বের চিকিৎসা' : 'Prior Treatment')}</span><strong>${escapeHtml(priorLabel)}</strong>${priorDetails ? `<span class="block text-xs text-inkMuted mt-1">${escapeHtml(priorDetails)}</span>` : ''}</div>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <a href="${escapeHtml(waUrl)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-clinicGreen text-white font-heading font-bold text-sm px-5 py-2.5 rounded-lg">
                                    <i class="fa-brands fa-whatsapp text-base"></i><span>${escapeHtml(lang === 'bn' ? 'WhatsApp-এ পাঠান' : 'Send via WhatsApp')}</span>
                                </a>
                                <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-white border border-paperBorder text-ink font-heading font-semibold text-sm px-5 py-2.5 rounded-lg">
                                    <i class="fa-solid fa-print"></i><span>${escapeHtml(lang === 'bn' ? 'প্রিন্ট করুন' : 'Print Slip')}</span>
                                </button>
                            </div>
                        </div>`;
                }
            });
        }
    }

    // 7. Static Serial Tracker
    const trackForm = document.getElementById('ldc-track-form');
    if (trackForm && isStatic) {
        trackForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const q = (trackForm.querySelector('[name="q"]')?.value || '').trim();
            const qUp = q.toUpperCase();
            const box = document.getElementById('ldc-track-results');
            if (!box || !q) return;
            const digits = q.replace(/\D+/g, '');
            const store = JSON.parse(localStorage.getItem('ldc_appointments') || '[]');
            const matches = store.filter((x) => (x.serial_code || '').toUpperCase() === qUp || (digits.length === 11 && ((x.phone || '').includes(digits) || (x.patient_whatsapp || '').includes(digits))));
            if (matches.length === 0) {
                box.innerHTML = `<div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-5 text-center text-sm">${
                    escapeHtml(lang === 'bn' ? 'কোনো সিরিয়াল পাওয়া যায়নি।' : 'No matching appointment found.')
                }</div>`;
            } else {
                box.innerHTML = matches.map((m) => `
                    <div class="bg-white border border-paperBorder rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold text-navy">${escapeHtml(m.serial_code)}</span>
                            <h4 class="font-heading font-bold text-lg text-ink mt-1">${escapeHtml(m.name)} (${escapeHtml(m.phone)})</h4>
                            <p class="text-sm text-inkMuted">${escapeHtml(m.service)} • ${escapeHtml(m.date)} (${escapeHtml(m.time_slot)})</p>
                        </div>
                        <span class="inline-flex px-3 py-1 rounded text-xs font-bold bg-amber-100 text-amber-800">
                            ${escapeHtml(lang === 'bn' ? 'অপেক্ষমাণ (Pending)' : 'Pending Review')}
                        </span>
                    </div>`).join('');
            }
        });
    }

    // 8. Static Contact Form Fallback
    const contactForm = document.getElementById('ldc-contact-form');
    if (contactForm && isStatic) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!contactForm.reportValidity()) return;
            const name = contactForm.querySelector('[name="name"]')?.value.trim() || '';
            const phone = contactForm.querySelector('[name="phone"]')?.value.trim() || '';
            const message = contactForm.querySelector('[name="message"]')?.value.trim() || '';
            const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(`Name: ${name}\nPhone: ${phone}\nMessage: ${message}`)}`;
            contactForm.outerHTML = `
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl p-6 space-y-3">
                    <strong class="font-heading text-lg block">${escapeHtml(lang === 'bn' ? 'বার্তা প্রস্তুত হয়েছে!' : 'Message Ready!')}</strong>
                    <a href="${escapeHtml(waUrl)}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-clinicGreen text-white font-heading font-bold px-6 py-3 rounded-xl shadow">
                        <i class="fa-brands fa-whatsapp text-xl"></i><span>${escapeHtml(lang === 'bn' ? 'WhatsApp-এ পাঠান' : 'Send via WhatsApp')}</span>
                    </a>
                </div>`;
        });
    }

    // 9. Pre-select service via ?service=
    const urlParams = new URLSearchParams(window.location.search);
    const preSrv = urlParams.get('service');
    const srvSel = document.getElementById('ldc-service-select');
    if (preSrv && srvSel) {
        for (const opt of srvSel.options) {
            if (opt.value === preSrv || opt.text.toLowerCase().includes(preSrv.toLowerCase())) {
                opt.selected = true;
                break;
            }
        }
    }
})();
