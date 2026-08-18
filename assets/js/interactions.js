/* ===============================================================
   TOTAL RELIANCE - INTERACTIONS
   Vanilla JS: Dropdowns, carousel, form enhancements, tooltips
   =============================================================== */

(function() {
    'use strict';

    /* --- 1. DROPDOWN MENU WITH DELAY --- */
    const dropdowns = document.querySelectorAll('.nav-dropdown');

    dropdowns.forEach(dropdown => {
        let timeout;
        const trigger = dropdown.querySelector('.nav-link, .nav-dropdown > span');
        const menu = dropdown.querySelector('.dropdown-content');

        if (!trigger || !menu) return;

        trigger.addEventListener('mouseenter', () => {
            timeout = setTimeout(() => {
                menu.style.display = 'block';
                menu.style.opacity = '0';
                menu.style.transform = 'translateY(-10px)';
                requestAnimationFrame(() => {
                    menu.style.opacity = '1';
                    menu.style.transform = 'translateY(0)';
                });
            }, 150);
        });

        trigger.addEventListener('mouseleave', () => {
            clearTimeout(timeout);
            menu.style.opacity = '0';
            menu.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                menu.style.display = 'none';
            }, 200);
        });

        // Keyboard accessibility
        trigger.addEventListener('focus', () => {
            setTimeout(() => {
                menu.style.display = 'block';
                menu.style.opacity = '1';
                menu.style.transform = 'translateY(0)';
            }, 150);
        });

        dropdown.addEventListener('blur', (e) => {
            if (!dropdown.contains(e.relatedTarget)) {
                setTimeout(() => {
                    menu.style.opacity = '0';
                    menu.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        menu.style.display = 'none';
                    }, 200);
                }, 150);
            }
        });
    });

    /* --- 2. BRAND CAROUSEL ENHANCEMENT --- */
    const carousels = document.querySelectorAll('.brand-carousel');
    const dotsContainerTemplate = '<div class="carousel-dots"></div>';

    carousels.forEach((carousel, index) => {
        // Create dots navigation
        const dotsContainer = document.createElement('div');
        dotsContainer.className = 'carousel-dots';
        carousel.parentNode.insertBefore(dotsContainer, carousel.nextSibling);

        const slides = carousel.children;
        let currentSlide = 0;

        // Create dots
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.className = 'carousel-dot';
            dot.setAttribute('aria-label', `Slide ${i + 1}`);
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(i));
            dotsContainer.appendChild(dot);
        });

        const dots = dotsContainer.querySelectorAll('.carousel-dot');

        // Auto-play
        let autoPlayInterval;
        const startAutoPlay = () => {
            if (prefersReducedMotion) return;
            autoPlayInterval = setInterval(() => {
                goToSlide((currentSlide + 1) % slides.length);
            }, 5000);
        };

        const stopAutoPlay = () => {
            clearInterval(autoPlayInterval);
        };

        const goToSlide = (slideIndex) => {
            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');

            currentSlide = slideIndex;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');

            // Update scroll position
            const slideWidth = slides[0].getBoundingClientRect().width;
            carousel.scrollTo({
                left: currentSlide * slideWidth,
                behavior: 'smooth'
            });
        };

        // Event listeners
        carousel.addEventListener('mouseenter', stopAutoPlay);
        carousel.addEventListener('mouseleave', startAutoPlay);

        // Touch support
        let touchStartX = 0;
        let touchEndX = 0;

        carousel.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });

        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;

            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    // Swipe left
                    goToSlide((currentSlide + 1) % slides.length);
                } else {
                    // Swipe right
                    goToSlide((currentSlide - 1 + slides.length) % slides.length);
                }
            }
        }

        // Initialize
        startAutoPlay();
    });

    /* --- 3. FORM INTERACTIONS --- */
    const forms = document.querySelectorAll('.contact-form');

    forms.forEach(form => {
        // Real-time validation
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('input', () => validateField(input));
            input.addEventListener('blur', () => validateField(input));
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            let valid = true;
            inputs.forEach(input => {
                if (!validateField(input)) valid = false;
            });

            if (valid) {
                // Show success message
                const successMsg = document.createElement('div');
                successMsg.className = 'form-success';
                successMsg.innerHTML = 'Thank you! We\'ll get back to you within 24 hours.';
                form.appendChild(successMsg);
                form.reset();
                setTimeout(() => successMsg.remove(), 5000);
            }
        });

        function validateField(field) {
            const errorSpan = field.parentNode.querySelector('.error-message');
            let isValid = true;

            if (field.hasAttribute('required') && !field.value.trim()) {
                isValid = false;
                showError(field, 'This field is required');
            } else if (field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
                isValid = false;
                showError(field, 'Please enter a valid email');
            } else {
                if (errorSpan) errorSpan.remove();
            }

            field.style.borderColor = isValid ? '#e2e8f0' : '#f87171';
            return isValid;
        }

        function showError(field, message) {
            let errorSpan = field.parentNode.querySelector('.error-message');
            if (!errorSpan) {
                errorSpan = document.createElement('span');
                errorSpan.className = 'error-message';
                errorSpan.style.color = '#f87171';
                errorSpan.style.fontSize = '0.85rem';
                errorSpan.style.display = 'block';
                errorSpan.style.marginTop = '0.25rem';
                field.parentNode.appendChild(errorSpan);
            }
            errorSpan.textContent = message;
        }
    });

    /* --- 4. COPY TO CLIPBOARD --- */
    const copyTargets = document.querySelectorAll('[data-copy]');
    copyTargets.forEach(target => {
        target.addEventListener('click', () => {
            const text = target.dataset.copy || target.textContent || target.value;
            navigator.clipboard.writeText(text).then(() => {
                // Show tooltip
                const tooltip = document.createElement('div');
                tooltip.className = 'copy-tooltip';
                tooltip.textContent = 'Copied!';
                target.appendChild(tooltip);
                setTimeout(() => tooltip.remove(), 2000);
            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        });
    });

    /* --- 5. HOVER TILT EFFECT (for info cards) --- */
    const tiltElements = document.querySelectorAll('.info-card, .contact-card');
    if (tiltElements.length > 0) {
        tiltElements.forEach(card => {
            card.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                const centerX = rect.width / 2;
                const centerY = rect.height / 2;

                const rotateX = (y - centerY) / centerY * 5;
                const rotateY = (centerX - x) / centerX * 5;

                card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
                card.style.transition = 'transform 0.3s ease';
            });
        });
    }

})();