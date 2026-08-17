<?php get_header(); ?>

<!-- Added inline styles just to match your dark theme initially, you can move these to style.css later -->
<main class="default-page-wrapper" style="padding: 10rem 8% 8rem; min-height: 70vh; background-color: #0a192f; color: #ffffff;">
    <div class="page-content" style="max-width: 1200px; margin: 0 auto;">
        
        <?php
        // This is the WordPress Loop that fetches and outputs the editor content (your shortcode)
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                
                // Outputs the page title
                echo '<h1 class="page-title" style="margin-bottom: 2rem; font-size: 3rem; font-weight: 800; border-left: 4px solid #f68b1e; padding-left: 1rem;">' . get_the_title() . '</h1>';
                
                // Outputs the shortcode/block content
                the_content(); 
                
            endwhile;
        endif;
        ?>

    </div>
</main>

<?php get_footer(); ?>