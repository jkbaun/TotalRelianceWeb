/* ===============================================================
   TOTAL RELIANCE - GLOBAL ANIMATIONS
   Vanilla JS: Scroll-reveal, counters, parallax, back-to-top
   Performance-optimized with IntersectionObserver
   =============================================================== */

(function() {
    'use strict';

    // Reduced motion check
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* --- 1. SCROLL REVEAL SYSTEM --- */
    const revealElements = document.querySelectorAll('.reveal, .reveal-up, .reveal-left, .reveal-right, .reveal-fade');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const delay = entry.target.dataset.delay || 0;
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, delay);
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    });

    if (!prefersReducedMotion) {
        revealElements.forEach(el => {
            el.style.willChange = 'transform, opacity';
            revealObserver.observe(el);
        });
    } else {
        // Immediately show all elements if reduced motion
        revealElements.forEach(el => el.classList.add('visible'));
    }

    /* --- 2. COUNTER ANIMATION --- */
    const counters = document.querySelectorAll('.stat-number[data-count]');
    let counterStarted = false;

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !counterStarted) {
                counterStarted = true;
                startCounters();
                counterObserver.disconnect();
            }
        });
    }, { threshold: 0.5 });

    function startCounters() {
        counters.forEach(counter => {
            const target = parseInt(counter.dataset.count, 10);
            const duration = 2000;
            const steps = 60;
            const increment = target / steps;
            let current = 0;

            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    counter.textContent = Math.floor(current) + '+';
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target + '+';
                }
            };
            updateCounter();
        });
    }

    if (counters.length > 0 && !prefersReducedMotion) {
        counterObserver.observe(counters[0]);
    }

    /* --- 3. PARALLAX BACKGROUND --- */
    const parallaxElements = document.querySelectorAll('.parallax-bg');

    if (!prefersReducedMotion && parallaxElements.length > 0) {
        let ticking = false;

        function updateParallax() {
            const scrolled = window.pageYOffset;
            parallaxElements.forEach(el => {
                const speed = el.dataset.parallaxSpeed || 0.5;
                const ypos = -scrolled * speed;
                el.style.transform = `translateY(${ypos}px)`;
            });
            ticking = false;
        }

        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }, { passive: true });
    }

    /* --- 4. BACK-TO-TOP BUTTON --- */
    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        const toggleBackToTop = () => {
            if (window.pageYOffset > 500) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        };

        window.addEventListener('scroll', toggleBackToTop, { passive: true });
        toggleBackToTop(); // Initial check

        backToTop.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth'
            });
        });
    }

    /* --- 5. SCROLL PROGRESS BAR --- */
    const progressBar = document.querySelector('.scroll-progress');
    if (progressBar) {
        const updateProgress = () => {
            const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrolled = window.pageYOffset;
            const progress = (scrolled / scrollHeight) * 100;
            progressBar.style.width = Math.min(progress, 100) + '%';
        };

        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress(); // Initial
    }

    /* --- 6. SMOOTH SCROLL FOR ANCHOR LINKS --- */
    if (!prefersReducedMotion) {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - 80;
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    }

    /* --- 7. LAZY LOAD FADE-IN --- */
    const lazyImages = document.querySelectorAll('img[loading="lazy"]');
    if (lazyImages.length > 0 && !prefersReducedMotion) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    imageObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        lazyImages.forEach(img => {
            img.style.transition = 'opacity 0.6s ease';
            img.style.opacity = '0';
            imageObserver.observe(img);
        });
    }

})();