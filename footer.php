</div> <!-- Closes main page container if open -->

<footer class="site-footer">
    <div class="footer-inner">
        <!-- Column 1: Brand Info -->
        <div class="footer-column">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup">
            <img src="<?php echo get_template_directory_uri(); ?>/images/TR-logo2.png" alt="Total Reliance Logo" class="brand-icon">
            <div class="brand-text">
                <span class="text-total">TOTAL</span>
                <span class="text-reliance">RELIANCE</span>
            </div>
        </a>

            <div class="footer-item footer-desc">
                A Bahrain-Based exclusive distribution company with direct ties to luxury Asian skincare.
            </div>  
        </div>

        <!-- Column 2: Contact Details -->
        <div class="footer-column">
            <div class="footer-title">Contact Details</div>
            <div class="footer-item">
                <a href="mailto:contact@totalreliance.me">contact@totalreliance.me</a>
            </div>  
            <div class="footer-item">
                <span>+973 0000-0000</span>
            </div> 
            <div class="footer-item">
                <span>Somewhere in Bahrain</span>
            </div>   
        </div>

        <!-- Column 3: Quick Links -->
        <div class="footer-column">
            <div class="footer-title">Quick Links</div>
            <div class="footer-item">
                <ul class="footer-links">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">HOME</a></li>
                    <li><a href="<?php echo site_url('/about'); ?>">ABOUT US</a></li>
                    <li><a href="<?php echo site_url('/brands'); ?>">BRANDS</a></li>
                    <li><a href="<?php echo site_url('/contact-us'); ?>">CONTACT US</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Copyright Bar -->
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All Rights Reserved.</p>
            <div class="footer-legal">
                <a href="<?php echo site_url('/privacy-policy'); ?>">Privacy Policy</a>
                <a href="<?php echo site_url('/terms-of-service'); ?>">Terms of Service</a>
            </div>
        </div>

    </div>
</footer>

<div class="scroll-progress"></div>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" aria-label="Scroll back to top">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M18 15l-6-6-6 6"/>
    </svg>
</a>

<?php wp_footer(); ?>

</body>
</html>