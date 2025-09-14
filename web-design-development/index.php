<?php
/*
Template Name: Web Design and Development Page
Template Post Type: page
*/

// Add custom styles and scripts to head
function add_web_design_assets() {
    if (is_page_template('web-design-development/index.php')) {
        wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Inter:wght@400;500;700&display=swap', array(), null);
        wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0');
        wp_enqueue_style('web-design-dev', get_template_directory_uri() . '/web-design-development/web-design-development.css', array(), null);
        wp_enqueue_script('web-design-dev-js', get_template_directory_uri() . '/web-design-development/web-design-development.js', array(), null, true);
    }
}
add_action('wp_enqueue_scripts', 'add_web_design_assets');

get_header(); 
?>
<style>
.page-wrapper {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden;
    position: relative;
    margin: 0;
    padding: 0;
}

.web-design-development-page {
    width: 100%;
    max-width: 100%;
    overflow: hidden;
    position: relative;
}

.container {
    width: min(100% - 2rem, 1200px);
    margin-left: auto;
    margin-right: auto;
    position: relative;
}

section {
    width: 100%;
    max-width: 100%;
    position: relative;
    overflow: hidden;
}
</style>

<div class="page-wrapper">
    <!-- Removed fixed overlay negotiable note -->
    <div class="web-design-development-page">
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content container">
                <h1><?php the_title(); ?></h1>
                <p>Strategic web solutions that drive results and elevate brands</p> 
                <!-- Removed extra negotiable line in hero section -->
                <a href="#pricing" class="cta-button">
                    <i class="fas fa-rocket"></i>
                    Explore Plans
                </a>
            </div>
        </section>

        <!-- Pricing Section -->
        <section class="section" id="pricing">
            <div class="container">
                <h2 style="text-align:center;font-size:2rem;margin-bottom:2.5rem;">💼 Web Design Pricing Based on Features<br>Negotiable, pricing depends on case by case basis</h2>
                <div class="feature-pricing">
                    <div class="pricing-block">
                        <h3>🟢 <strong>Starter Website</strong></h3>
                        <p><strong>Price:</strong> $300 – $500<br>
                        <strong>Ideal for:</strong> Freelancers, personal portfolios, small local services</p>
                        <ul>
                            <li>Responsive design</li>
                            <li>1–5 pages (Home, About, Services, Contact)</li>
                            <li>Basic navigation</li>
                            <li>Contact form</li>
                            <li>SEO-ready structure</li>
                            <li>SSL (HTTPS) setup</li>
                            <li>Google Analytics integration</li>
                            <li>Favicon</li>
                            <li>1 revision round</li>
                        </ul>
                        <div style="margin-top: auto; padding-top: 1rem;">
                            <a href="https://webcrafters.digital/contact-us/" class="cta-button" style="width: 100%; justify-content: center; font-size: 0.9rem; padding: 0.6rem 1rem;">
                                <i class="fas fa-envelope" style="margin-right: 0.4rem;"></i>
                                Get Quote
                            </a>
                        </div>
                    </div>
                    <div class="pricing-block">
                        <h3>🔵 <strong>Business Website</strong></h3>
                        <p><strong>Price:</strong> $800 – $1,200<br>
                        <strong>Ideal for:</strong> Service businesses, agencies, professionals</p>
                        <ul>
                            <li><strong>Includes Everything in Starter</strong>, plus:</li>
                            <li>Up to 10 pages</li>
                            <li>Blog/news section</li>
                            <li>Testimonials/reviews section</li>
                            <li>Portfolio or case studies</li>
                            <li>Newsletter signup</li>
                            <li>Social media integration</li>
                            <li>Custom contact/quote forms</li>
                            <li>2–3 revision rounds</li>
                            <li>Site speed optimization</li>
                            <li>Call-to-action buttons</li>
                            <li>Basic CMS (WordPress/Webflow)</li>
                        </ul>
                        <div style="margin-top: auto; padding-top: 1rem;">
                            <a href="https://webcrafters.digital/contact-us/" class="cta-button" style="width: 100%; justify-content: center; font-size: 0.9rem; padding: 0.6rem 1rem;">
                                <i class="fas fa-envelope" style="margin-right: 0.4rem;"></i>
                                Get Quote
                            </a>
                        </div>
                    </div>
                    <div class="pricing-block">
                        <h3>🛒 <strong>E-Commerce Website</strong></h3>
                        <p><strong>Price:</strong> $1,500 – $3,000<br>
                        <strong>Ideal for:</strong> Online stores</p>
                        <ul>
                            <li><strong>Includes Everything in Business</strong>, plus:</li>
                            <li>Product listings (up to 30)</li>
                            <li>Categories & filters</li>
                            <li>Cart & checkout pages</li>
                            <li>Payment integration (Stripe/PayPal)</li>
                            <li>Shipping & tax settings</li>
                            <li>Customer reviews</li>
                            <li>Discount code system</li>
                            <li>Order management dashboard</li>
                            <li>Inventory management</li>
                            <li>Customer account login</li>
                            <li>Admin panel</li>
                            <li>Product SEO</li>
                        </ul>
                        <div style="margin-top: auto; padding-top: 1rem;">
                            <a href="https://webcrafters.digital/contact-us/" class="cta-button" style="width: 100%; justify-content: center; font-size: 0.9rem; padding: 0.6rem 1rem;">
                                <i class="fas fa-envelope" style="margin-right: 0.4rem;"></i>
                                Get Quote
                            </a>
                        </div>
                    </div>
                    <div class="pricing-block">
                        <h3>🧠 <strong>Advanced/Custom Website or Web App</strong></h3>
                        <p><strong>Price:</strong> $3,000 – $10,000+<br>
                        <strong>Ideal for:</strong> SaaS, dashboards, platforms, or advanced UI/UX</p>
                        <ul>
                            <li>Fully custom design in Figma or Framer</li>
                            <li>Authentication system (login/signup)</li>
                            <li>User dashboard</li>
                            <li>Custom animations (Framer Motion, GSAP)</li>
                            <li>API integrations (shipping, payment, CRM)</li>
                            <li>Admin control panel</li>
                            <li>Multilingual support</li>
                            <li>Advanced search and filters</li>
                            <li>Real-time features (chat, notifications)</li>
                            <li>Dark mode</li>
                            <li>Up to 5 revision rounds</li>
                            <li>Full post-launch support</li>
                        </ul>
                        <div style="margin-top: auto; padding-top: 1rem;">
                            <a href="https://webcrafters.digital/contact-us/" class="cta-button" style="width: 100%; justify-content: center; font-size: 0.9rem; padding: 0.6rem 1rem;">
                                <i class="fas fa-envelope" style="margin-right: 0.4rem;"></i>
                                Get Quote
                            </a>
                        </div>
                    </div>
                </div>
                <hr style="margin:2.5rem 0;">
                <h3 style="text-align:center;font-size:1.3rem;margin-bottom:1.2rem;">🔁 Optional Monthly Add-ons</h3>
                <div class="addons-table-wrapper">
                    <table class="addons-table">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Website Maintenance</td><td>$50–$200/month</td></tr>
                            <tr><td>SEO (Monthly)</td><td>$300–$800/month</td></tr>
                            <tr><td>Hosting (if provided)</td><td>$10–$30/month</td></tr>
                            <tr><td>Ads Management (FB/Google)</td><td>$150–$500/month + ad spend</td></tr>
                            <tr><td>Blog Content Writing</td><td>$50–$150/post</td></tr>
                            <tr><td>Product Upload Service</td><td>$2–$5 per item</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Strategic Advantages</h2>
                <div class="benefits-grid">
                    <div class="benefit-card">
                        <i class="method-icon fas fa-shield-alt"></i>
                        <h3>Brand Authority</h3>
                        <p>Establish market leadership with a polished digital presence</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Development Methods -->
        <section class="section">
            <div class="container">
                <h2 class="section-title">Development Excellence</h2>
                <div class="method-cards">
                    <div class="method-card">
                        <i class="method-icon fas fa-code"></i>
                        <div>
                            <h3>Custom Engineered</h3>
                            <p>Tailored solutions built with cutting-edge technologies</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<?php get_footer(); ?>
