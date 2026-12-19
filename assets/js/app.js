/**
 * Nador Jobs v2.0 — Interactive UI & Micro-interactions (Vanilla JS)
 */
document.addEventListener('DOMContentLoaded', function () {
    const i18n = window.NJ_I18N || {};

    /* ------------------------------------------------------------------
       1. Toast Notifications
       ------------------------------------------------------------------ */
    const toastContainer = document.getElementById('toastContainer');

    function showToast(message, type) {
        if (!toastContainer || !message) return;
        const variant = ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info';

        const icons = {
            success: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>',
            error: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>',
            warning: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>',
            info: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0ea5e9" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>',
        };

        const toast = document.createElement('div');
        toast.className = 'toast toast-' + variant;
        toast.innerHTML = icons[variant] + '<span class="toast-msg"></span><span class="toast-bar"></span>';
        toast.querySelector('.toast-msg').textContent = message;
        toastContainer.appendChild(toast);

        setTimeout(function () {
            toast.classList.add('leaving');
            setTimeout(function () { toast.remove(); }, 280);
        }, 4200);
    }

    document.querySelectorAll('.toast-seed').forEach(function (seed) {
        showToast(seed.dataset.message, seed.dataset.type);
    });

    /* ------------------------------------------------------------------
       2. Theme Toggle (Light / Dark)
       ------------------------------------------------------------------ */
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            const root = document.documentElement;
            const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try {
                localStorage.setItem('nj_theme', next);
            } catch (e) {}
        });
    }

    /* ------------------------------------------------------------------
       3. Mobile Navigation Drawer
       ------------------------------------------------------------------ */
    const navToggle = document.getElementById('navToggle');
    const navDrawer = document.getElementById('navDrawer');

    if (navToggle && navDrawer) {
        function closeDrawer() {
            navToggle.classList.remove('open');
            navDrawer.classList.remove('open');
            navToggle.setAttribute('aria-expanded', 'false');
        }

        navToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = navDrawer.classList.toggle('open');
            navToggle.classList.toggle('open', isOpen);
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });

        document.addEventListener('click', function (e) {
            if (!navDrawer.contains(e.target) && !navToggle.contains(e.target)) {
                closeDrawer();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeDrawer();
        });
    }

    /* ------------------------------------------------------------------
       4. Password Visibility Toggle (Eye Icon SVG) & Strength Meter
       ------------------------------------------------------------------ */
    const eyeOpen = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
    const eyeClosed = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>';

    document.querySelectorAll('input[type="password"]').forEach(function (input) {
        if (input.closest('.pw-wrap')) {
            const btn = input.closest('.pw-wrap').querySelector('.pw-toggle');
            if (btn) {
                btn.innerHTML = eyeOpen;
                btn.addEventListener('click', function () {
                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    btn.innerHTML = isHidden ? eyeClosed : eyeOpen;
                    btn.setAttribute('aria-label', isHidden ? (i18n.hidePw || 'Hide') : (i18n.showPw || 'Show'));
                });
            }
        }

        if (input.dataset.strength === 'true') {
            const meter = document.createElement('div');
            meter.className = 'pw-strength';
            meter.innerHTML = '<div class="pw-strength-bar"><span class="pw-strength-fill"></span></div><span class="pw-strength-text"></span>';
            const anchor = input.closest('.pw-wrap') || input;
            anchor.insertAdjacentElement('afterend', meter);

            const fill = meter.querySelector('.pw-strength-fill');
            const label = meter.querySelector('.pw-strength-text');

            input.addEventListener('input', function () {
                const v = input.value;
                let score = 0;
                if (v.length >= 8) score++;
                if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
                if (/\d/.test(v)) score++;
                if (/[^A-Za-z0-9]/.test(v)) score++;

                if (!v.length) {
                    fill.style.width = '0%';
                    label.textContent = '';
                } else if (score <= 1) {
                    fill.style.width = '30%';
                    fill.style.backgroundColor = '#ef4444';
                    label.textContent = i18n.pwWeak || 'Weak';
                    label.style.color = '#ef4444';
                } else if (score <= 2) {
                    fill.style.width = '62%';
                    fill.style.backgroundColor = '#f59e0b';
                    label.textContent = i18n.pwMedium || 'Medium';
                    label.style.color = '#f59e0b';
                } else {
                    fill.style.width = '100%';
                    fill.style.backgroundColor = '#10b981';
                    label.textContent = i18n.pwStrong || 'Strong';
                    label.style.color = '#10b981';
                }
            });
        }
    });

    /* ------------------------------------------------------------------
       5. Custom Confirmation Modal
       ------------------------------------------------------------------ */
    const confirmModal = document.getElementById('confirmModal');
    const confirmTitle = document.getElementById('confirmModalTitle');
    const confirmMsg = document.getElementById('confirmModalMessage');
    const confirmIcon = document.getElementById('confirmModalIcon');
    const confirmCancel = document.getElementById('confirmModalCancel');
    const confirmOk = document.getElementById('confirmModalOk');

    let pendingSubmit = null;

    function openConfirmModal(opts, onConfirm) {
        if (!confirmModal) {
            if (window.confirm(opts.message || 'Confirm?')) onConfirm();
            return;
        }
        confirmTitle.textContent = opts.title || '';
        confirmMsg.textContent = opts.message || '';

        const variant = opts.variant || 'primary';
        confirmIcon.className = 'modal-icon' + (variant !== 'primary' ? ' ' + variant : '');
        confirmOk.className = 'btn ' + (
            variant === 'danger' ? 'btn-danger' :
            variant === 'success' ? 'btn-success' :
            'btn-primary'
        );

        pendingSubmit = onConfirm;
        confirmModal.hidden = false;
        confirmOk.focus();
    }

    function closeConfirmModal() {
        if (!confirmModal) return;
        confirmModal.hidden = true;
        pendingSubmit = null;
    }

    if (confirmModal) {
        confirmCancel.addEventListener('click', closeConfirmModal);
        confirmOk.addEventListener('click', function () {
            const fn = pendingSubmit;
            closeConfirmModal();
            if (typeof fn === 'function') fn();
        });
        confirmModal.addEventListener('click', function (e) {
            if (e.target === confirmModal) closeConfirmModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !confirmModal.hidden) closeConfirmModal();
        });
    }

    document.querySelectorAll('button[data-confirm-message]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const form = btn.closest('form');
            if (!form) return;
            e.preventDefault();

            openConfirmModal({
                title: btn.dataset.confirmTitle || '',
                message: btn.dataset.confirmMessage || '',
                variant: btn.dataset.confirmVariant || 'primary',
            }, function () {
                if (btn.name && btn.value) {
                    const existing = form.querySelector('input[data-injected="true"]');
                    if (existing) existing.remove();
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = btn.name;
                    hidden.value = btn.value;
                    hidden.dataset.injected = 'true';
                    form.appendChild(hidden);
                }
                form.submit();
            });
        });
    });

    /* ------------------------------------------------------------------
       6. Offer Details Modal
       ------------------------------------------------------------------ */
    const detailsModal = document.getElementById('detailsModal');
    const detailsTitle = document.getElementById('detailsModalTitle');
    const detailsMeta = document.getElementById('detailsModalMeta');
    const detailsDesc = document.getElementById('detailsModalDesc');
    const detailsClose = document.getElementById('detailsModalClose');
    const detailsDismiss = document.getElementById('detailsModalDismiss');

    function closeDetailsModal() {
        if (detailsModal) detailsModal.hidden = true;
    }

    if (detailsModal) {
        detailsClose.addEventListener('click', closeDetailsModal);
        detailsDismiss.addEventListener('click', closeDetailsModal);
        detailsModal.addEventListener('click', function (e) {
            if (e.target === detailsModal) closeDetailsModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !detailsModal.hidden) closeDetailsModal();
        });

        document.querySelectorAll('[data-open-details]').forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                detailsTitle.textContent = trigger.dataset.title || '';
                detailsDesc.textContent = trigger.dataset.desc || '';
                detailsMeta.innerHTML = '';

                [trigger.dataset.company, trigger.dataset.city, trigger.dataset.duration, trigger.dataset.date]
                    .filter(Boolean)
                    .forEach(function (val) {
                        const span = document.createElement('span');
                        span.className = 'pill';
                        span.textContent = val;
                        detailsMeta.appendChild(span);
                    });

                detailsModal.hidden = false;
            });
        });
    }

    /* ------------------------------------------------------------------
       7. Drag & Drop PDF CV Upload
       ------------------------------------------------------------------ */
    const dropzone = document.getElementById('cvDropzone');
    const cvInput = document.getElementById('cv');
    const cvPreview = document.getElementById('cvFilePreview');

    if (dropzone && cvInput) {
        function handleFile(file) {
            if (!file) return;
            if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                showToast(i18n.cvErrType || 'Only PDF files are accepted.', 'error');
                cvInput.value = '';
                if (cvPreview) cvPreview.hidden = true;
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                showToast(i18n.cvErrSize || 'File is too large (2 MB max).', 'error');
                cvInput.value = '';
                if (cvPreview) cvPreview.hidden = true;
                return;
            }
            if (cvPreview) {
                const sizeKb = Math.max(1, Math.round(file.size / 1024));
                cvPreview.textContent = file.name + ' (' + sizeKb + ' Ko)';
                cvPreview.hidden = false;
            }
        }

        cvInput.addEventListener('change', function () {
            if (cvInput.files && cvInput.files[0]) {
                handleFile(cvInput.files[0]);
            }
        });

        ['dragenter', 'dragover'].forEach(function (evt) {
            dropzone.addEventListener(evt, function (e) {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function (evt) {
            dropzone.addEventListener(evt, function (e) {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            });
        });

        dropzone.addEventListener('drop', function (e) {
            const files = e.dataTransfer && e.dataTransfer.files;
            if (files && files[0]) {
                try {
                    const dt = new DataTransfer();
                    dt.items.add(files[0]);
                    cvInput.files = dt.files;
                } catch (err) {}
                handleFile(files[0]);
            }
        });
    }

    /* ------------------------------------------------------------------
       8. Live Search & City Chips (Student Offers)
       ------------------------------------------------------------------ */
    const liveSearchInput = document.getElementById('liveOfferSearch');
    const liveCityInput = document.getElementById('liveOfferCity');
    const offerCards = document.querySelectorAll('[data-offer-card]');
    const offerCountEl = document.getElementById('liveOffersCount');
    const liveEmptyEl = document.getElementById('liveEmptyState');
    const cityChips = document.querySelectorAll('[data-city-chip]');

    if (offerCards.length > 0 && (liveSearchInput || cityChips.length > 0)) {
        function filterOffers() {
            const q = (liveSearchInput ? liveSearchInput.value : '').trim().toLowerCase();
            const city = (liveCityInput ? liveCityInput.value : '').trim().toLowerCase();
            let visible = 0;

            offerCards.forEach(function (card) {
                const hay = (card.dataset.search || '').toLowerCase();
                const cardCity = (card.dataset.city || '').toLowerCase();
                const matchQ = !q || hay.includes(q);
                const matchCity = !city || cardCity.includes(city);
                const show = matchQ && matchCity;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (offerCountEl) {
                offerCountEl.textContent = visible + ' ' + (i18n.offersCountLabel || 'offer(s)');
            }
            if (liveEmptyEl) {
                liveEmptyEl.hidden = visible > 0;
            }
        }

        if (liveSearchInput) liveSearchInput.addEventListener('input', filterOffers);
        if (liveCityInput) liveCityInput.addEventListener('input', function () {
            const val = liveCityInput.value.trim().toLowerCase();
            cityChips.forEach(function (chip) {
                chip.classList.toggle('active', (chip.dataset.cityChip || '').toLowerCase() === val);
            });
            filterOffers();
        });

        cityChips.forEach(function (chip) {
            chip.addEventListener('click', function () {
                const chosen = chip.dataset.cityChip || '';
                cityChips.forEach(function (c) { c.classList.remove('active'); });
                chip.classList.add('active');
                if (liveCityInput) liveCityInput.value = chosen;
                filterOffers();
            });
        });
    }

    /* ------------------------------------------------------------------
       9. Status Filter Tabs & Live Search (Company Candidatures)
       ------------------------------------------------------------------ */
    const statusTabs = document.querySelectorAll('[data-status-tab]');
    const appSearch = document.getElementById('liveAppSearch');
    const appCards = document.querySelectorAll('[data-app-card]');
    const appEmpty = document.getElementById('liveAppEmpty');

    if (appCards.length > 0 && (statusTabs.length > 0 || appSearch)) {
        let activeStatus = 'all';

        function filterApps() {
            const q = (appSearch ? appSearch.value : '').trim().toLowerCase();
            let visible = 0;

            appCards.forEach(function (card) {
                const st = card.dataset.status || '';
                const hay = (card.dataset.search || '').toLowerCase();
                const matchStatus = activeStatus === 'all' || st === activeStatus;
                const matchQ = !q || hay.includes(q);
                const show = matchStatus && matchQ;
                card.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            if (appEmpty) appEmpty.hidden = visible > 0;
        }

        statusTabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                activeStatus = tab.dataset.statusTab || 'all';
                statusTabs.forEach(function (t) { t.classList.remove('active'); });
                tab.classList.add('active');
                filterApps();
            });
        });

        if (appSearch) appSearch.addEventListener('input', filterApps);
    }

    /* ------------------------------------------------------------------
       10. Staggered Scroll Reveal Animation
       ------------------------------------------------------------------ */
    const revealEls = document.querySelectorAll('.reveal');
    if (revealEls.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        revealEls.forEach(function (el, idx) {
            el.style.transitionDelay = Math.min(idx * 45, 220) + 'ms';
            observer.observe(el);
        });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }
});
