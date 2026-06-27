document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;
    const header = document.querySelector('[data-header]');
    const nav = document.querySelector('[data-nav]');
    const navToggle = document.querySelector('[data-nav-toggle]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const setupBrandTypewriter = () => {
        const brandText = document.querySelector('[data-brand-typewriter]');

        if (!brandText) {
            return;
        }

        const finalText = brandText.dataset.brandTypewriter || brandText.textContent.trim();

        if (prefersReducedMotion || !finalText) {
            brandText.textContent = finalText;
            return;
        }

        brandText.textContent = '';
        brandText.classList.add('is-typing');

        Array.from(finalText).forEach((letter, index) => {
            window.setTimeout(() => {
                brandText.textContent += letter;

                if (index === finalText.length - 1) {
                    window.setTimeout(() => {
                        brandText.classList.remove('is-typing');
                    }, 520);
                }
            }, 220 + index * 92);
        });
    };

    const setupHeroVideo = () => {
        const video = document.querySelector('.hero-bg-video');

        if (!video) {
            return;
        }

        video.defaultMuted = true;
        video.muted = true;
        video.loop = true;
        video.playsInline = true;

        const ensurePlayback = () => {
            if (!video.paused) {
                return;
            }

            video.play().catch(() => {});
        };

        video.addEventListener('loadeddata', ensurePlayback);
        video.addEventListener('canplay', ensurePlayback);
        window.addEventListener('pageshow', ensurePlayback);

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                ensurePlayback();
            }
        });

        ensurePlayback();
    };

    const setHeaderState = () => {
        if (header) {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        }
    };

    const closeMenu = () => {
        body.classList.remove('nav-open');

        if (navToggle) {
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.setAttribute('aria-label', 'Menü öffnen');
        }
    };

    setupHeroVideo();
    setupBrandTypewriter();
    setHeaderState();
    window.addEventListener('scroll', setHeaderState, { passive: true });

    if (navToggle && nav) {
        navToggle.addEventListener('click', () => {
            const isOpen = body.classList.toggle('nav-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
            navToggle.setAttribute('aria-label', isOpen ? 'Menü schließen' : 'Menü öffnen');
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });

        document.addEventListener('click', (event) => {
            const clickTarget = event.target;

            if (!body.classList.contains('nav-open')) {
                return;
            }

            if (nav.contains(clickTarget) || navToggle.contains(clickTarget)) {
                return;
            }

            closeMenu();
        });
    }

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href');

            if (!href || href === '#') {
                return;
            }

            const target = document.querySelector(href);

            if (!target) {
                return;
            }

            event.preventDefault();
            closeMenu();

            const headerOffset = header ? header.offsetHeight : 0;
            const top = target.getBoundingClientRect().top + window.scrollY - headerOffset - 14;

            window.scrollTo({
                top,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });
    });

    const revealItems = document.querySelectorAll('[data-reveal]');

    if ('IntersectionObserver' in window && !prefersReducedMotion) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.16,
            rootMargin: '0px 0px -8% 0px',
        });

        revealItems.forEach((item) => revealObserver.observe(item));
    } else {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    }

    const lightbox = document.querySelector('[data-lightbox]');
    const lightboxImage = document.querySelector('[data-lightbox-image]');
    const lightboxClose = document.querySelector('[data-lightbox-close]');
    const lightboxPrev = document.querySelector('[data-lightbox-prev]');
    const lightboxNext = document.querySelector('[data-lightbox-next]');
    const lightboxCounter = document.querySelector('[data-lightbox-counter]');
    let lastLightboxTrigger = null;
    let lightboxItems = [];
    let lightboxIndex = 0;

    const renderLightboxImage = () => {
        const item = lightboxItems[lightboxIndex];

        if (!item || !lightboxImage) {
            return;
        }

        lightboxImage.src = item.src || '';
        lightboxImage.alt = item.alt || '';

        const hasGallery = lightboxItems.length > 1;

        if (lightboxPrev) {
            lightboxPrev.hidden = !hasGallery;
        }

        if (lightboxNext) {
            lightboxNext.hidden = !hasGallery;
        }

        if (lightboxCounter) {
            lightboxCounter.hidden = !hasGallery;
            lightboxCounter.textContent = hasGallery
                ? `${lightboxIndex + 1} / ${lightboxItems.length}`
                : '';
        }
    };

    const changeLightboxImage = (direction) => {
        if (lightboxItems.length < 2) {
            return;
        }

        lightboxIndex = (lightboxIndex + direction + lightboxItems.length) % lightboxItems.length;
        renderLightboxImage();
    };

    const closeLightbox = () => {
        if (!lightbox || lightbox.hidden) {
            return;
        }

        lightbox.hidden = true;
        lightbox.classList.remove('is-scroll-concept');
        body.classList.remove('lightbox-open');

        if (lightboxImage) {
            lightboxImage.removeAttribute('src');
            lightboxImage.alt = '';
        }

        lightboxItems = [];
        lightboxIndex = 0;

        if (lastLightboxTrigger) {
            lastLightboxTrigger.focus();
        }
    };

    document.querySelectorAll('[data-lightbox-src]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            if (!lightbox || !lightboxImage) {
                return;
            }

            lastLightboxTrigger = trigger;
            lightboxItems = [{
                src: trigger.dataset.lightboxSrc || '',
                alt: trigger.dataset.lightboxAlt || '',
            }];

            if (trigger.dataset.lightboxItems) {
                try {
                    const parsedItems = JSON.parse(trigger.dataset.lightboxItems);

                    if (Array.isArray(parsedItems) && parsedItems.length > 0) {
                        lightboxItems = parsedItems;
                    }
                } catch {
                    lightboxItems = lightboxItems.slice(0, 1);
                }
            }

            lightboxIndex = 0;
            renderLightboxImage();
            lightbox.classList.toggle('is-scroll-concept', trigger.hasAttribute('data-lightbox-scroll'));
            lightbox.hidden = false;
            body.classList.add('lightbox-open');

            if (lightboxClose) {
                lightboxClose.focus();
            }
        });
    });

    if (lightbox && lightboxClose) {
        lightboxClose.addEventListener('click', closeLightbox);
        lightboxPrev?.addEventListener('click', () => changeLightboxImage(-1));
        lightboxNext?.addEventListener('click', () => changeLightboxImage(1));

        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeLightbox();
            }

            if (!lightbox.hidden && event.key === 'ArrowLeft') {
                changeLightboxImage(-1);
            }

            if (!lightbox.hidden && event.key === 'ArrowRight') {
                changeLightboxImage(1);
            }
        });
    }

    const servicePickers = document.querySelectorAll('[data-service-picker]');
    const servicePickerCloseDelay = prefersReducedMotion ? 0 : 520;

    const closeServicePicker = (picker) => {
        const trigger = picker.querySelector('[data-service-trigger]');
        const panel = picker.querySelector('[data-service-panel]');

        window.clearTimeout(Number(picker.dataset.serviceCloseTimer || 0));
        picker.classList.remove('is-open');

        if (trigger) {
            trigger.setAttribute('aria-expanded', 'false');
        }

        if (panel) {
            const closeTimer = window.setTimeout(() => {
                if (!picker.classList.contains('is-open')) {
                    panel.hidden = true;
                }
            }, servicePickerCloseDelay);

            picker.dataset.serviceCloseTimer = String(closeTimer);
        }
    };

    const closeOtherServicePickers = (activePicker) => {
        servicePickers.forEach((picker) => {
            if (picker !== activePicker) {
                closeServicePicker(picker);
            }
        });
    };

    servicePickers.forEach((picker) => {
        const select = picker.querySelector('[data-service-select]');
        const trigger = picker.querySelector('[data-service-trigger]');
        const label = picker.querySelector('[data-service-label]');
        const panel = picker.querySelector('[data-service-panel]');
        const options = Array.from(picker.querySelectorAll('[data-service-value]'));

        if (!select || !trigger || !label || !panel || options.length === 0) {
            return;
        }

        const updateOptionWidth = () => {
            picker.style.removeProperty('--service-option-width');

            const maxWidth = options.reduce((width, option) => {
                return Math.max(width, Math.ceil(option.scrollWidth + 2));
            }, 0);

            if (maxWidth > 0) {
                picker.style.setProperty('--service-option-width', `${maxWidth}px`);
            }
        };

        const setPickerOpen = (isOpen) => {
            closeOtherServicePickers(picker);
            trigger.setAttribute('aria-expanded', String(isOpen));

            window.clearTimeout(Number(picker.dataset.serviceCloseTimer || 0));

            if (isOpen) {
                panel.hidden = false;
                updateOptionWidth();

                window.requestAnimationFrame(() => {
                    picker.classList.add('is-open');
                });
            } else {
                closeServicePicker(picker);
            }
        };

        const setPickerValue = (value) => {
            select.value = value;

            const selectedOption = options.find((option) => option.dataset.serviceValue === value);
            const selectedText = selectedOption
                ? selectedOption.querySelector('strong')?.textContent.trim() || selectedOption.textContent.trim()
                : select.options[0]?.textContent.trim() || 'Bitte auswählen';

            label.textContent = selectedText;

            options.forEach((option) => {
                option.setAttribute('aria-selected', String(option === selectedOption));
            });
        };

        setPickerValue(select.value);

        trigger.addEventListener('click', () => {
            setPickerOpen(!picker.classList.contains('is-open'));
        });

        options.forEach((option, optionIndex) => {
            option.addEventListener('click', () => {
                setPickerValue(option.dataset.serviceValue || '');
                select.dispatchEvent(new Event('change', { bubbles: true }));
                setPickerOpen(false);
                trigger.focus();
            });

            option.addEventListener('keydown', (event) => {
                if (event.key !== 'ArrowRight' && event.key !== 'ArrowDown' && event.key !== 'ArrowLeft' && event.key !== 'ArrowUp') {
                    return;
                }

                event.preventDefault();
                const direction = event.key === 'ArrowRight' || event.key === 'ArrowDown' ? 1 : -1;
                const nextIndex = (optionIndex + direction + options.length) % options.length;
                options[nextIndex].focus();
            });
        });

        select.addEventListener('change', () => {
            setPickerValue(select.value);
        });

        window.addEventListener('resize', () => {
            if (!panel.hidden) {
                updateOptionWidth();
            }
        }, { passive: true });

        picker.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closeServicePicker(picker);
                trigger.focus();
            }

            if ((event.key === 'ArrowDown' || event.key === 'ArrowRight') && !picker.classList.contains('is-open')) {
                event.preventDefault();
                setPickerOpen(true);
                options[0].focus();
            }
        });
    });

    document.addEventListener('click', (event) => {
        servicePickers.forEach((picker) => {
            if (!picker.contains(event.target)) {
                closeServicePicker(picker);
            }
        });
    });

    const serviceCards = document.querySelectorAll('[data-service-card]');

    const selectServiceFromCard = (card) => {
        const serviceValue = card.dataset.serviceTarget;
        const select = document.querySelector('[data-service-select]');
        const picker = document.querySelector('[data-service-picker]');
        const trigger = picker?.querySelector('[data-service-trigger]');
        const scrollTarget = picker || document.querySelector('#contact');

        if (!serviceValue || !select || !scrollTarget) {
            return;
        }

        select.value = serviceValue;
        select.dispatchEvent(new Event('change', { bubbles: true }));

        if (picker) {
            closeServicePicker(picker);
            picker.classList.remove('is-service-highlight');
            void picker.offsetWidth;
            picker.classList.add('is-service-highlight');
        }

        serviceCards.forEach((serviceCard) => serviceCard.classList.remove('is-service-card-active'));
        card.classList.add('is-service-card-active');

        window.setTimeout(() => {
            card.classList.remove('is-service-card-active');
        }, 900);

        closeMenu();

        const headerOffset = header ? header.offsetHeight : 0;
        const top = scrollTarget.getBoundingClientRect().top + window.scrollY - headerOffset - 22;

        window.scrollTo({
            top,
            behavior: prefersReducedMotion ? 'auto' : 'smooth',
        });

        window.setTimeout(() => {
            if (!trigger) {
                return;
            }

            try {
                trigger.focus({ preventScroll: true });
            } catch {
                trigger.focus();
            }
        }, prefersReducedMotion ? 0 : 650);
    };

    serviceCards.forEach((card) => {
        card.addEventListener('click', () => {
            selectServiceFromCard(card);
        });

        card.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter' && event.key !== ' ') {
                return;
            }

            event.preventDefault();
            selectServiceFromCard(card);
        });
    });

    const form = document.querySelector('[data-contact-form]');

    if (!form) {
        return;
    }

    const status = form.querySelector('[data-form-status]');
    const submitButton = form.querySelector('button[type="submit"]');
    const initialSubmitText = submitButton ? submitButton.textContent : '';
    const isPreviewForm = form.hasAttribute('data-preview-form');

    const fields = {
        name: {
            minLength: 2,
            message: 'Bitte geben Sie Ihren Namen ein.',
        },
        contact_method: {
            minLength: 3,
            message: 'Bitte geben Sie eine E-Mail-Adresse oder einen Telegram-Namen an.',
        },
        service_type: {
            minLength: 1,
            message: 'Bitte wählen Sie eine gewünschte Leistung aus.',
        },
        message: {
            minLength: 10,
            message: 'Bitte beschreiben Sie Ihr Projekt in mindestens 10 Zeichen.',
        },
    };

    const setStatus = (message, state = '') => {
        if (!status) {
            return;
        }

        status.textContent = message;
        status.classList.remove('is-success', 'is-error');

        if (state) {
            status.classList.add(`is-${state}`);
        }
    };

    const setFieldError = (field, message) => {
        const input = form.elements[field];
        const error = form.querySelector(`[data-error-for="${field}"]`);

        if (!input) {
            return;
        }

        input.classList.toggle('is-invalid', Boolean(message));
        input.setAttribute('aria-invalid', message ? 'true' : 'false');

        if (input.matches('[data-service-select]')) {
            const picker = input.closest('[data-service-picker]');
            const trigger = picker?.querySelector('[data-service-trigger]');

            picker?.classList.toggle('is-invalid', Boolean(message));
            trigger?.setAttribute('aria-invalid', message ? 'true' : 'false');
        }

        if (error) {
            error.textContent = message;
        }
    };

    const syncCustomFields = () => {
        form.querySelectorAll('[data-service-select]').forEach((select) => {
            select.dispatchEvent(new Event('change', { bubbles: true }));
        });
    };

    const validateField = (field) => {
        const rule = fields[field];
        const input = form.elements[field];

        if (!rule || !input) {
            return true;
        }

        const value = String(input.value || '').trim();

        if (value.length < rule.minLength) {
            setFieldError(field, rule.message);
            return false;
        }

        setFieldError(field, '');
        return true;
    };

    Object.keys(fields).forEach((field) => {
        const input = form.elements[field];

        if (!input) {
            return;
        }

        input.addEventListener('input', () => validateField(field));
        input.addEventListener('change', () => validateField(field));
    });

    document.querySelectorAll('[data-contact-channel]').forEach((button) => {
        button.addEventListener('click', () => {
            const contactInput = form.elements.contact_method;
            const channel = button.dataset.contactChannel;

            if (!contactInput || !channel) {
                return;
            }

            contactInput.value = channel === 'E-Mail' ? '' : `${channel}: `;
            contactInput.placeholder = channel === 'E-Mail'
                ? 'name@beispiel.de'
                : `${channel}-Kontakt eintragen`;
            contactInput.focus();
            contactInput.scrollIntoView({
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
                block: 'center',
            });
        });
    });

    document.querySelectorAll('[data-legal-link]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            const footerNotice = document.querySelector('[data-footer-notice]');
            const label = link.dataset.legalLink;

            if (footerNotice && label) {
                footerNotice.textContent = `${label}: Die vollständigen Angaben werden vor der Veröffentlichung ergänzt.`;
            }
        });
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        setStatus('');

        const isValid = Object.keys(fields).map(validateField).every(Boolean);

        if (!isValid) {
            const firstInvalid = form.querySelector('.is-invalid');
            setStatus('Bitte prüfen Sie die markierten Felder.', 'error');

            if (firstInvalid) {
                const focusTarget = firstInvalid.matches('[data-service-select]')
                    ? firstInvalid.closest('[data-service-picker]')?.querySelector('[data-service-trigger]')
                    : firstInvalid;

                focusTarget?.focus();
            }

            return;
        }

        if (isPreviewForm) {
            form.reset();
            syncCustomFields();
            setStatus(
                'Vielen Dank! Dies ist eine Vorschau. Die echte Anfragefunktion wird später auf dem PHP-Hosting aktiviert.',
                'success'
            );
            return;
        }

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Wird gesendet...';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    Accept: 'application/json',
                },
            });

            const result = await response.json().catch(() => ({}));

            if (!response.ok || !result.ok) {
                if (result.errors) {
                    Object.keys(result.errors).forEach((field) => {
                        setFieldError(field, result.errors[field]);
                    });
                }

                throw new Error(result.message || 'Die Anfrage konnte nicht gesendet werden.');
            }

            form.reset();
            syncCustomFields();
            setStatus(result.message || 'Vielen Dank. Ihre Anfrage wurde vorbereitet.', 'success');
        } catch (error) {
            setStatus(error.message || 'Die Übermittlung ist derzeit noch nicht verfügbar.', 'error');
        } finally {
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = initialSubmitText;
            }
        }
    });
});
