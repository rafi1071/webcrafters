<?php
/*
Template Name: Contact Us
*/

get_header(); ?>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/contact/contact.css">

<div class="container">
    <h1>Contact Us</h1>
    <p>Reach out to us, and we'll get back to you as soon as possible.</p>

    <div class="grid">
        <!-- Contact Form -->
        <div class="card">
            <form id="contact-form" class="space-y-4" method="POST">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required />
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Your Email" required />
                </div>
                <div class="form-group">
                    <select name="service" required>
                        <option value="">What service do you want?</option>
                        <option value="web-design">Web Design and Development</option>
                        <option value="ads-campaign">Ads Campaign</option>
                        <option value="social-media">Social Media Management</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
                </div>
                <button type="submit">Send Message</button>
            </form>
        </div>

        <!-- Contact Information -->
        <div class="contact-info">
            <div class="contact-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 8c0-4 4-4 4-4s4 0 4 4-4 4-4 4-4 0-4-4z" />
                </svg>
                <span>admin@webcrafters.digital</span>
            </div>
            
            <div class="contact-item">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13l4-4L12 7l4 4 4-4" />
                </svg>
                <span>Dhaka, Bangladesh</span>
            </div>
        </div>
    </div>
</div>

<script>
    // Add WordPress site URL for JavaScript
    var siteUrl = '<?php echo get_site_url(); ?>';
    var ajaxurl = '<?php echo admin_url('admin-ajax.php'); ?>';
</script>
<script src="<?php echo get_template_directory_uri(); ?>/contact/contact.js"></script>

<?php get_footer(); ?>
