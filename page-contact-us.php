<?php /* Template Name: Contact Page */ ?>

<?php 
// Don't forget to enqueue your new contact.css in your functions.php!
get_header(); 
?>

<main class="contact-page-wrapper">
    <div class="contact-header-text">
        <h1 class="page-title">Get In Touch</h1>
        <!-- Copied directly from your template details -->
        <p class="page-subtitle">We are ready to partner with you. Reach out for any inquiries.</p>
    </div>

    <div class="contact-grid">
        <!-- Card 1: Form -->
        <div class="contact-card">
            <h2 class="card-heading">Wholesale & Retailer Inquiries</h2>
            <form action="#" method="POST" class="contact-form">
                <div class="form-group">
                    <label>Store / Company Name</label>
                    <input type="text" class="form-control" placeholder="Your Business Name" required>
                </div>
                <div class="form-group">
                    <label>Contact Person</label>
                    <input type="text" class="form-control" placeholder="Full Name">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-control" placeholder="you@company.com" required>
                </div>
                <div class="form-group">
                    <label>Brands of Interest</label>
                    <input type="text" class="form-control" placeholder="e.g., Torriden, SKIN1004">
                </div>
                <div class="form-group">
                    <label>Additional Details</label>
                    <textarea class="form-control" placeholder="Tell us about your retail locations or projected volume..."></textarea>
                </div>
                <button type="submit" class="btn-submit">Request Wholesale Account</button>
            </form>
        </div>

        <!-- Card 2: Contact Info -->
        <div class="contact-card info-card">
            <h2 class="card-heading">Visit Our Office</h2>
            
            <div class="info-group">
                <div class="info-icon">📍</div>
                <div class="info-text">
                    <h3>Office Location</h3>
                    <!-- Location ported from your previous version -->
                    <p>Office 1143, Building 1398, Road 4626, Block 346, Manama, Kingdom of Bahrain</p>
                </div>
            </div>

            <div class="info-group">
                <div class="info-icon">✉️</div>
                <div class="info-text">
                    <h3>Contact Email</h3>
                    <p data-copy="contact@totalreliance.me" style="cursor: pointer;" title="Click to copy">contact@totalreliance.me</p>
                </div>
            </div>

            <div class="map-container">
                <!-- Using the exact Google Maps iframe string you provided -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d7157.498184237307!2d50.573641!3d26.237341!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e49a5a3fc0e2a87%3A0x68555338cec0f546!2sTotal%20Reliance%20for%20Construction%2C%20Trade%20and%20Consultancy!5e0!3m2!1sen!2sus!4v1783593023443!5m2!1sen!2sus" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>