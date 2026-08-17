<?php
// 1. Theme Support Setup (Runs early)
function mytheme_add_woocommerce_support() {
    add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'mytheme_add_woocommerce_support');

// 2. Asset Enqueues
function totalreliance_enqueue_styles() {
    wp_enqueue_style( 'tr-revamp-style', get_stylesheet_uri() );

    if ( is_front_page() || is_home() ) {
        wp_enqueue_style(
            'tr-index-style',
            get_template_directory_uri() . '/index.css',
            array( 'tr-revamp-style' )
        );
        
        // Enqueue row.css for brand carousel styles
        wp_enqueue_style(
            'tr-row-style',
            get_template_directory_uri() . '/row.css',
            array( 'tr-revamp-style' )
        );
    }

    if ( is_page( array('about', 'about-us') ) ) {
        wp_enqueue_style( 'tr-about-style', get_template_directory_uri() . '/about.css', array( 'tr-revamp-style' ) );
    }
    
    if ( is_page( 'brands' ) ) {
        wp_enqueue_style( 'tr-brands-style', get_template_directory_uri() . '/brands.css', array( 'tr-revamp-style' ) );
    }

    if ( is_page( 'contact-us' ) ) {
        wp_enqueue_style( 'tr-contact-style', get_template_directory_uri() . '/contact.css', array( 'tr-revamp-style' ) );
    }

    // Protect Wholesale Catalog
    if ( ( is_shop() || is_product_taxonomy() || is_product() ) && ! is_user_logged_in() ) {
        wp_redirect( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) );
        exit;
    }
}
add_action( 'wp_enqueue_scripts', 'totalreliance_enqueue_styles' );
?>