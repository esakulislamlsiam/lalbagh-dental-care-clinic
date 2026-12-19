(function () {
    const body = document.body;
    const isStatic = body.dataset.staticMode === '1';
    const lang = body.dataset.lang || 'bn';
    const waNumber = body.dataset.waNumber || '8801711270278';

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

    // 2. Interactive Before / After Slider (CSS clip-path variable --pos)
    const baSlider = document.getElementById('ba-slider');
    const baContainer = document.getElementById('ba-container');
    if (baSlider && baContainer) {
        baSlider.addEventListener('input', (e) => {
            baContainer.style.setProperty('--pos', e.target.value + '%');
        });
    }

    // 3. FAQ Accordion
    document.querySelectorAll('[data-faq-btn]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = btn.nextElementSibling;
            const icon = btn.querySelector('.faq-icon');
            if (!panel) return;
            panel.classList.toggle('hidden');
            if (icon) icon.classList.toggle('rotate-180');
        });
    });

    // 4. Service Search & Category Filter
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
                    b.classList.remove('bg-royal', 'text-white');
                    b.classList.add('bg-white', 'text-gray-700');
                });
                btn.classList.remove('bg-white', 'text-gray-700');
                btn.classList.add('bg-royal', 'text-white');
                filterCards();
            });
        });
    }

    // 5. Smart Booking Form (Quick WhatsApp + Static Preview Fallback)
    const bookingForm = document.getElementById('ldc-booking-form');
    if (bookingForm) {
        const quickWaBtn = document.getElementById('ldc-quick-wa-btn');

        function buildWaMessage(serialCode) {
            const name = bookingForm.querySelector('[name="name"]')?.value.trim() || '';
            const phone = bookingForm.querySelector('[name="phone"]')?.value.trim() || '';
            const age = bookingForm.querySelector('[name="age"]')?.value.trim() || '';
            const date = bookingForm.querySelector('[name="date"]')?.value || '';
            const slotEl = bookingForm.querySelector('[name="time_slot"]');
            const slotText = slotEl ? slotEl.options[slotEl.selectedIndex].text.split('(')[0].trim() : '';
            const service = bookingForm.querySelector('[name="service"]')?.value || '';
            const notes = bookingForm.querySelector('[name="notes"]')?.value.trim() || '';

            if (lang === 'bn') {
                return `আসসালামু আলাইকুম, আমি লালবাগ ডেন্টাল কেয়ার ও ক্লিনিকে সিরিয়াল নিতে চাই।\n`
                    + (serialCode ? `সিরিয়াল কোড: ${serialCode}\n` : '')
                    + `রোগীর নাম: ${name}\nমোবাইল: ${phone}\nবয়স: ${age}\nসেবা: ${service}\nতারিখ: ${date} (${slotText})`
                    + (notes ? `\nবিবরণ: ${notes}` : '');
            }
            return `Assalamu Alaikum, I would like to book an appointment at Lalbagh Dental Care & Clinic.\n`
                + (serialCode ? `Serial Code: ${serialCode}\n` : '')
                + `Patient: ${name}\nMobile: ${phone}\nAge: ${age}\nService: ${service}\nDate: ${date} (${slotText})`
                + (notes ? `\nNotes: ${notes}` : '');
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
                const date = bookingForm.querySelector('[name="date"]').value;
                const slotEl = bookingForm.querySelector('[name="time_slot"]');
                const slotText = slotEl.options[slotEl.selectedIndex].text.split('(')[0].trim();
                const service = bookingForm.querySelector('[name="service"]').value;

                const store = JSON.parse(localStorage.getItem('ldc_appointments') || '[]');
                const token = store.filter((x) => x.date === date).length + 1;
                const serialCode = `LDC-${date.replace(/-/g, '').slice(2)}-${String(token).padStart(2, '0')}`;
                store.unshift({ serial_code: serialCode, token_number: token, name, phone, date, time_slot: slotText, service, status: 'pending' });
                localStorage.setItem('ldc_appointments', JSON.stringify(store));

                const waUrl = `https://wa.me/${waNumber}?text=${encodeURIComponent(buildWaMessage(serialCode))}`;
                const card = bookingForm.closest('.bg-white.rounded-3xl');
                if (card) {
                    card.innerHTML = `
                        <div class="p-6 sm:p-8 space-y-5">
                            <div class="pb-4 border-b border-dashed border-slate-300 flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-semibold text-navy">${lang === 'bn' ? 'লালবাগ ডেন্টাল কেয়ার ও ক্লিনিক' : 'Lalbagh Dental Care & Clinic'}</span>
                                    <h3 class="font-heading font-bold text-xl text-ink">${lang === 'bn' ? 'আপনার সিরিয়াল স্লিপ' : 'Your Serial Slip'}</h3>
                                </div>
                                <strong class="text-xl font-heading text-brickAlert">#${String(token).padStart(2, '0')}</strong>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                                <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${lang === 'bn' ? 'সিরিয়াল কোড' : 'Serial Code'}</span><strong class="text-navy">${serialCode}</strong></div>
                                <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${lang === 'bn' ? 'রোগীর নাম' : 'Patient'}</span><strong>${name}</strong></div>
                                <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${lang === 'bn' ? 'মোবাইল' : 'Phone'}</span><strong>${phone}</strong></div>
                                <div class="p-3 bg-paper border border-paperBorder rounded-lg"><span class="text-inkMuted block text-xs">${lang === 'bn' ? 'তারিখ ও সময়' : 'Date & Slot'}</span><strong>${date} (${slotText})</strong></div>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-clinicGreen text-white font-heading font-bold text-sm px-5 py-2.5 rounded-lg">
                                    <i class="fa-brands fa-whatsapp text-base"></i><span>${lang === 'bn' ? 'WhatsApp-এ পাঠান' : 'Send via WhatsApp'}</span>
                                </a>
                                <button onclick="window.print()" class="inline-flex items-center gap-2 bg-white border border-paperBorder text-ink font-heading font-semibold text-sm px-5 py-2.5 rounded-lg">
                                    <i class="fa-solid fa-print"></i><span>${lang === 'bn' ? 'প্রিন্ট করুন' : 'Print Slip'}</span>
                                </button>
                            </div>
                        </div>`;
                }
            });
        }
    }

    // 6. Static Serial Tracker
    const trackForm = document.getElementById('ldc-track-form');
    if (trackForm && isStatic) {
        trackForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const q = (trackForm.querySelector('[name="q"]')?.value || '').trim().toUpperCase();
            const box = document.getElementById('ldc-track-results');
            if (!box || !q) return;
            const store = JSON.parse(localStorage.getItem('ldc_appointments') || '[]');
            const matches = store.filter((x) => (x.serial_code || '').toUpperCase() === q || (x.phone || '').includes(q));
            if (matches.length === 0) {
                box.innerHTML = `<div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-2xl p-5 text-center text-sm">${
                    lang === 'bn' ? 'কোনো সিরিয়াল পাওয়া যায়নি।' : 'No matching appointment found.'
                }</div>`;
            } else {
                box.innerHTML = matches.map((m) => `
                    <div class="bg-white border border-paperBorder rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold text-navy">${m.serial_code}</span>
                            <h4 class="font-heading font-bold text-lg text-ink mt-1">${m.name} (${m.phone})</h4>
                            <p class="text-sm text-inkMuted">${m.service} • ${m.date} (${m.time_slot})</p>
                        </div>
                        <span class="inline-flex px-3 py-1 rounded text-xs font-bold bg-amber-100 text-amber-800">
                            ${lang === 'bn' ? 'অপেক্ষমাণ (Pending)' : 'Pending Review'}
                        </span>
                    </div>`).join('');
            }
        });
    }

    // 7. Static Contact Form Fallback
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
                    <strong class="font-heading text-lg block">${lang === 'bn' ? 'বার্তা প্রস্তুত হয়েছে!' : 'Message Ready!'}</strong>
                    <a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-trustGreen text-white font-heading font-bold px-6 py-3 rounded-xl shadow">
                        <i class="fa-brands fa-whatsapp text-xl"></i><span>${lang === 'bn' ? 'WhatsApp-এ পাঠান' : 'Send via WhatsApp'}</span>
                    </a>
                </div>`;
        });
    }

    // 8. Pre-select service via ?service=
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
