<?php get_header(); ?>

<main class="homepage-main">

<!-- ========== LANDING HERO ========== -->
     <section class="landing-hero" id="landing-hero">
         <div class="hero-grid-container">
             <div class="hero-content-wrapper">
                 <span class="hero-badge reveal" data-delay="0"><span class="pulse-indicator"></span> Premium B2B Wholesale Distribution</span>
                 <h1 class="hero-header reveal" data-delay="100">Total Reliance</h1>
                 <h2 class="hero-header-subtext">Your Trusted Partner for Exclusive <em>Asian Skincare</em><h2>
                 <div class="hero-content">
                     <p class="reveal" data-delay="200">As a Bahrain-based wholesale distributor, we bridge the gap between world‑leading Asian beauty brands and retailers across the Middle East and GCC. Our direct partnerships ensure authentic products, preferred pricing, and reliable supply chains.</p>
                     <p class="reveal" data-delay="300">We specialize in luxury skincare and cosmetics from <strong>South Korea, Japan, the Philippines, Thailand, and Malaysia</strong>, delivering everything from cult‑favorite ingredients to complete skincare ranges.</p>
                     <div class="hero-actions">
                         <a href="<?php echo site_url('/contact-us'); ?>" class="btn-primary reveal" data-delay="400">Request a Wholesale Catalogue <span class="btn-arrow">→</span></a>
                         <a href="<?php echo site_url('/brands'); ?>" class="btn-secondary reveal" data-delay="500">Explore Our Brands</a>
                     </div>
                 </div>
             </div>
             
             <!-- Floating Interactive B2B Trust Card -->
             <!-- <div class="hero-visual-wrapper reveal" data-delay="350">
                 <div class="hero-trust-card">
                     <div class="trust-card-header">
                         <div class="pulse-wrapper">
                             <span class="live-pulse-dot"></span>
                             <span class="trust-header-text">GCC Wholesale Hub</span>
                         </div>
                         <span class="trust-badge-gold">Verified Distribution</span>
                     </div>
                     <div class="trust-metrics-grid">
                         <div class="trust-metric">
                             <span class="metric-value">100%</span>
                             <span class="metric-label">Authenticity</span>
                         </div>
                         <div class="trust-metric">
                             <span class="metric-value">50+</span>
                             <span class="metric-label">Luxe Brands</span>
                         </div>
                         <div class="trust-metric">
                             <span class="metric-value">6</span>
                             <span class="metric-label">GCC Countries</span>
                         </div>
                         <div class="trust-metric">
                             <span class="metric-value">24/7</span>
                             <span class="metric-label">Order Support</span>
                         </div>
                     </div>
                     <div class="trust-regions-strip">
                         <span class="region-pill">🇰🇷 South Korea</span>
                         <span class="region-pill">🇯🇵 Japan</span>
                         <span class="region-pill">🇵🇭 Philippines</span>
                         <span class="region-pill">🇹🇭 Thailand</span>
                     </div>
                     <div class="trust-card-footer">
                         <span class="verified-icon">🛡️</span>
                         <span>Direct Manufacturer Ties • Zero Middlemen</span>
                     </div> -->
                 <!-- </div> -->
             </div>
         </div>
         <div class="glow-orb parallax-bg" data-parallax-speed="0.3"></div>
         <div class="spotlight-layer"></div>
     </section>
    <!-- ========== BRAND PORTFOLIO ========== -->
    <section class="landing-brands" id="brand-portfolio">
        <div class="brands-container">

            <div class="brands-header">
                <div class="brands-heading-copy">
                    <span class="section-eyebrow reveal" data-delay="0">Exclusive Distribution · Bahrain &amp; GCC</span>
                    <h2 class="section-title reveal" data-delay="70">Our Brand Portfolio</h2>
                    <p class="section-desc reveal" data-delay="140">
                        Selected Asian beauty brands represented through direct wholesale distribution,
                        reliable supply, and regional market expertise.
                    </p>
                </div>

                <div class="brand-rail-controls reveal" data-delay="210" aria-label="Brand portfolio controls">
                    <button class="brand-rail-button" type="button" data-brand-scroll="prev" aria-label="Previous brands">←</button>
                    <span class="brand-rail-count"><strong>05</strong> brands</span>
                    <button class="brand-rail-button" type="button" data-brand-scroll="next" aria-label="Next brands">→</button>
                </div>
            </div>

            <div class="brand-rail-mask">
                <div class="brand-carousel" id="brand-carousel" tabindex="0" aria-label="Brand portfolio">

                    <article class="brand-card reveal" data-delay="0" id="brand-luxe-organix">
                        <div class="brand-card-top">
                            <span class="brand-number">01</span>
                            <span class="brand-region">Philippines</span>
                        </div>
                        <div class="brand-mark">
                            <span class="brand-mark-main">Luxe</span>
                            <span class="brand-mark-accent">Organix</span>
                        </div>
                        <div class="brand-card-bottom">
                            <span class="brand-category">Skin &amp; Hair Care</span>
                            <p>Premium Philippine skincare with modern, accessible formulations.</p>
                            <span class="brand-arrow" aria-hidden="true">↗</span>
                        </div>
                    </article>

                    <article class="brand-card reveal" data-delay="70" id="brand-skin1004">
                        <div class="brand-card-top">
                            <span class="brand-number">02</span>
                            <span class="brand-region">Korea</span>
                        </div>
                        <div class="brand-mark">
                            <span class="brand-mark-main">SKIN</span>
                            <span class="brand-mark-accent">1004</span>
                        </div>
                        <div class="brand-card-bottom">
                            <span class="brand-category">Madagascar Centella</span>
                            <p>Botanical Korean skincare built around high-quality Centella Asiatica.</p>
                            <span class="brand-arrow" aria-hidden="true">↗</span>
                        </div>
                    </article>

                    <article class="brand-card reveal" data-delay="140" id="brand-beautyofjoseon">
                        <div class="brand-card-top">
                            <span class="brand-number">03</span>
                            <span class="brand-region">Korea</span>
                        </div>
                        <div class="brand-mark">
                            <span class="brand-mark-main">Beauty</span>
                            <span class="brand-mark-accent">of Joseon</span>
                        </div>
                        <div class="brand-card-bottom">
                            <span class="brand-category">Traditional Hanbang</span>
                            <p>Traditional Korean skincare reinterpreted through modern formulations.</p>
                            <span class="brand-arrow" aria-hidden="true">↗</span>
                        </div>
                    </article>

                    <article class="brand-card reveal" data-delay="210" id="brand-anua">
                        <div class="brand-card-top">
                            <span class="brand-number">04</span>
                            <span class="brand-region">Korea</span>
                        </div>
                        <div class="brand-mark">
                            <span class="brand-mark-main">ANUA</span>
                        </div>
                        <div class="brand-card-bottom">
                            <span class="brand-category">Heartleaf Skincare</span>
                            <p>Gentle, ingredient-led care focused on calming and restoring balance.</p>
                            <span class="brand-arrow" aria-hidden="true">↗</span>
                        </div>
                    </article>

                    <article class="brand-card reveal" data-delay="280" id="brand-cosrx">
                        <div class="brand-card-top">
                            <span class="brand-number">05</span>
                            <span class="brand-region">Korea</span>
                        </div>
                        <div class="brand-mark">
                            <span class="brand-mark-main">COS</span>
                            <span class="brand-mark-accent">RX</span>
                        </div>
                        <div class="brand-card-bottom">
                            <span class="brand-category">Clinical Skincare</span>
                            <p>Targeted, science-backed formulas with a focused ingredient philosophy.</p>
                            <span class="brand-arrow" aria-hidden="true">↗</span>
                        </div>
                    </article>

                </div>
            </div>

            <div class="brand-rail-footer reveal" data-delay="340">
                <span>Direct distribution rights</span>
                <span class="rail-footer-dot"></span>
                <span>Preferred wholesale pricing</span>
                <span class="rail-footer-dot"></span>
                <span>Reliable regional supply</span>
            </div>

        </div>
    </section>

    <!-- ========== WHY TOTAL RELIANCE ========== -->
    <section class="landing-why-us" id="why-total-reliance">
        <div class="why-us-container">

            <div class="why-us-header reveal" data-delay="0">
                <div>
                    <span class="section-eyebrow section-eyebrow-dark">The Total Reliance Difference</span>
                    <h2 class="section-title section-title-dark">Built for retailers,<br><em>not just shelves.</em></h2>
                </div>
                <p class="why-us-intro">
                    From brand access to replenishment, we provide the commercial foundation
                    retailers need to build and maintain a dependable beauty range.
                </p>
            </div>

            <div class="why-us-grid">
                <article class="why-card reveal" data-delay="80">
                    <div class="why-card-top">
                        <span class="why-number">01</span>
                        <span class="why-line"></span>
                    </div>
                    <h3>Exclusive Distribution Rights</h3>
                    <p>Direct ties to Asian beauty brands provide authentic products and preferred wholesale pricing unavailable to general retailers.</p>
                    <span class="why-tag">Brand Access</span>
                </article>

                <article class="why-card reveal" data-delay="160">
                    <div class="why-card-top">
                        <span class="why-number">02</span>
                        <span class="why-line"></span>
                    </div>
                    <h3>Reliable Supply Chain</h3>
                    <p>Streamlined logistics and inventory management help keep your shelves stocked with minimal lead time.</p>
                    <span class="why-tag">Supply &amp; Logistics</span>
                </article>

                <article class="why-card reveal" data-delay="240">
                    <div class="why-card-top">
                        <span class="why-number">03</span>
                        <span class="why-line"></span>
                    </div>
                    <h3>Regional Expertise</h3>
                    <p>Based in Bahrain, we understand GCC market demands, regulations, and consumer preferences.</p>
                    <span class="why-tag">GCC Knowledge</span>
                </article>
            </div>

        </div>
    </section>

    <!-- ========== WHAT WE DISTRIBUTE ========== -->
    <section class="landing-categories" id="product-categories">
        <div class="categories-wrapper">

            <div class="categories-header reveal" data-delay="0">
                <div>
                    <span class="section-eyebrow">Product Range</span>
                    <h2 class="section-title">What We Distribute</h2>
                </div>
                <p>
                    A focused portfolio spanning established Asian beauty markets and
                    the categories retailers need to build complete ranges.
                </p>
            </div>

            <div class="categories-grid">
                <article class="category-card reveal" data-delay="80">
                    <span class="category-index">01</span>
                    <div class="category-initial">K</div>
                    <div>
                        <span class="category-region">South Korea</span>
                        <h3>Korean Skincare</h3>
                        <p>Essences, serums, treatments, moisturizers, and complete skincare routines.</p>
                    </div>
                    <span class="category-arrow" aria-hidden="true">↗</span>
                </article>

                <article class="category-card reveal" data-delay="160">
                    <span class="category-index">02</span>
                    <div class="category-initial">J</div>
                    <div>
                        <span class="category-region">Japan</span>
                        <h3>Japanese Beauty</h3>
                        <p>Traditional and modern formulations built around gentle, effective routines.</p>
                    </div>
                    <span class="category-arrow" aria-hidden="true">↗</span>
                </article>

                <article class="category-card reveal" data-delay="240">
                    <span class="category-index">03</span>
                    <div class="category-initial">P</div>
                    <div>
                        <span class="category-region">Philippines &amp; Thailand</span>
                        <h3>Regional Beauty Brands</h3>
                        <p>Natural, herbal, and tropical-inspired skincare with distinctive local identities.</p>
                    </div>
                    <span class="category-arrow" aria-hidden="true">↗</span>
                </article>
            </div>

        </div>
    </section>

    <!-- ========== CTA ========== -->
    <section class="landing-cta">
        <div class="cta-wrapper">
            <div class="cta-content reveal" data-delay="0">
                <span class="cta-badge">B2B Wholesale Distribution</span>
                <h2>Ready to build your range?</h2>
                <p>Work with Total Reliance for exclusive access, preferred wholesale pricing, reliable supply, and dedicated regional support.</p>
            </div>
            <a href="<?php echo site_url('/contact-us'); ?>" class="btn-primary cta-button reveal" data-delay="180">Request Wholesale Access <span class="btn-arrow">→</span></a>
        </div>
    </section>




<script>
document.addEventListener('DOMContentLoaded', function () {
    const rail = document.getElementById('brand-carousel');
    if (!rail) return;

    const buttons = document.querySelectorAll('[data-brand-scroll]');
    const getStep = () => {
        const card = rail.querySelector('.brand-card');
        if (!card) return rail.clientWidth * 0.85;
        const styles = window.getComputedStyle(rail);
        const gap = parseFloat(styles.columnGap || styles.gap || 16);
        return card.getBoundingClientRect().width + gap;
    };

    buttons.forEach(button => {
        button.addEventListener('click', function () {
            const direction = this.dataset.brandScroll === 'next' ? 1 : -1;
            rail.scrollBy({
                left: getStep() * direction,
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'
            });
        });
    });

    rail.addEventListener('keydown', function (event) {
        if (event.key === 'ArrowRight') {
            event.preventDefault();
            rail.scrollBy({ left: getStep(), behavior: 'smooth' });
        }
        if (event.key === 'ArrowLeft') {
            event.preventDefault();
            rail.scrollBy({ left: -getStep(), behavior: 'smooth' });
        }
    });
});
</script>

</main>

<?php get_footer(); ?>