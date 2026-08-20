<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TotalReliance</title>
    <link rel="icon" type="image/png" href="<?php echo get_template_directory_uri(); ?>/images/TR-logo-main.png">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>> 
    <div class="scroll-progress"></div>
    <header id="masthead" class="site-header">
    <div class="header-inner">
        <!-- Logo Lockup: Icon on the left, stacked text on the right -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup">
            <img src="<?php echo get_template_directory_uri(); ?>/images/TR-logo-3.webp" alt="Total Reliance Logo" class="brand-icon">
            <div class="brand-text">
                <span class="text-total">TOTAL</span>
                <span class="text-reliance">RELIANCE</span>
            </div>
        </a>
        
        <!-- Navigation Bar -->
        <nav class="nav-menu">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-link <?php echo is_front_page() ? 'active' : ''; ?>">HOME</a>
            <a href="<?php echo site_url('/about-us'); ?>" class="nav-link <?php echo is_page('about') ? 'active' : ''; ?>">ABOUT US</a>
            
            <div class="nav-dropdown">
                <a href="<?php echo site_url('/brands'); ?>" class="nav-link <?php echo is_page('brands') ? 'active' : ''; ?>">BRANDS</a>
                <div class="dropdown-content">
                    <a href="<?php echo site_url('/trade'); ?>">Korean Products</a>
                    <a href="<?php echo site_url('/consultation'); ?>">Filipino Products</a>
                    <a href="<?php echo site_url('/trade'); ?>">Thai Products</a>
                    <a href="<?php echo site_url('/consultation'); ?>">Other Products</a>
                </div>
            </div>

            <div class="nav-dropdown">
                <span class="nav-link">OUR DIVISIONS ▾</span>
                <div class="dropdown-content">
                    <a href="<?php echo site_url('/trade'); ?>">Trade & Distribution</a>
                    <a href="<?php echo site_url('/consultation'); ?>">Consultancy</a>
                </div>
            </div>

            <a href="<?php echo site_url('/contact-us'); ?>" class="nav-link btn-header-cta <?php echo is_page('contact-us') ? 'active' : ''; ?>">BECOME A PARTNER</a>
            <!-- <?php if ( is_user_logged_in() ) : ?>
                <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="nav-link btn-header-cta">MY DASHBOARD</a>
            <?php else : ?>
                <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="nav-link">PARTNER LOGIN</a>
            <?php endif; ?> -->
        </nav>
    </div>
</header>