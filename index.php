<?php get_header(); ?>

<section class="hero-section" id="hero">
    <video autoplay muted loop id="heroVideo">
        <source src="<?php echo get_template_directory_uri(); ?>/images/vd.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <a href="/contact" class="start-button">Start</a>
</section>

<main class="light-blue-section">
    <section class="content-section">
        <h2>Your vision, our design</h2>
        <p>The things necessary to grow a business</p>
        <div class="image-grid">
            <div class="image-item">
                <img src="<?php echo get_template_directory_uri(); ?>/images/wb.jpg" alt="Design 1">
                <a href="https://webcrafters.digital/web-design-and-development/" class="start-button">More</a>
            </div>
            <div class="image-item">
                <img src="<?php echo get_template_directory_uri(); ?>/images/ads.jpg" alt="Design 2">
                <a href="https://webcrafters.digital/ads-campaign/" class="start-button">More</a>
            </div>
            <div class="image-item">
                <img src="<?php echo get_template_directory_uri(); ?>/images/sc.jpg" alt="Design 3">
                <a href="https://webcrafters.digital/social-media-management/" class="start-button">More</a>
            </div>
        </div>
    </section>
</main>

<section class="tree-section right-tree">
    <div class="tree-container">
        <h1 class="tree-title">Why Businesses Need a Website</h1>
        <div class="horizontal-branch horizontal-a"></div>
        <div class="horizontal-branch horizontal-b"></div>
        <div class="horizontal-branch horizontal-c"></div>
        <div class="horizontal-branch horizontal-d"></div>
        <div class="horizontal-branch horizontal-e"></div>
        <div class="node node-a">Online Presence: A website ensures businesses are accessible 24/7, reaching a global audience</div>
        <div class="node node-b">Credibility: A professional site builds trust with potential customers</div>
        <div class="node node-c">Marketing Tool: It supports digital marketing efforts and boosts brand visibility</div>
        <div class="node node-d">Customer Engagement: Offers a platform for interaction through blogs, contact forms, and chat</div>
        <div class="node node-e">Sales Channel: Enables e-commerce and online transactions, increasing revenue opportunities</div>
    </div>
</section>

<section class="tree-section left-tree">
    <div class="tree-container">
        <h1 class="tree-title">Our Approach</h1>
        <div class="horizontal-branch horizontal-a"></div>
        <div class="horizontal-branch horizontal-b"></div>
        <div class="horizontal-branch horizontal-c"></div>
        <div class="horizontal-branch horizontal-d"></div>
        <div class="horizontal-branch horizontal-e"></div>
        <div class="node node-a">Tailored Solutions: Customized development for your specific business needs.</div>
        <div class="node node-b">Proven Strategies: Data-driven campaigns with measurable outcomes.</div>
        <div class="node node-c">Expert Team: Professionals dedicated to your success.</div>
        <div class="node node-d">Transparency: Clear communication and regular updates.</div>
        <div class="node node-e">Client-Centric: Your growth is our priority.</div>
    </div>
</section>

<section class="subscription-section">
    <div class="subscription-container">
        <h2>Subscribe below</h2>
        <p>Get added to our potential clients list</p>
        <form id="subscribeForm">
            <input type="email" id="email" placeholder="Enter your email" required>
            <button type="submit">Subscribe</button>
        </form>
        <p id="message">Thank you for subscribing!</p>
    </div>
</section>

<section class="faq-section-container">
    <section class="faq-section">
        <h2>Frequently Asked Questions</h2>
        <input type="text" id="faq-search" placeholder="Search FAQs..." />

        <div class="faq-accordion">
            <div class="faq-item">
                <button class="faq-question">
                    <span>
                        <span class="faq-icon">&#128187;</span>
                        <strong>Web Development:</strong> What services do you offer?
                    </span>
                    <span class="arrow">&#9660;</span>
                </button>
                <div class="faq-answer">
                    <p>
                        Our web development services include building responsive, modern, and scalable websites tailored to your business needs. We use the latest technologies to ensure your site is secure and user-friendly.
                    </p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">
                    <span>
                        <span class="faq-icon">&#128187;</span>
                        <strong>Custom Software Development:</strong> What types of software do you develop?
                    </span>
                    <span class="arrow">&#9660;</span>
                </button>
                <div class="faq-answer">
                    <p>
                        We build custom software solutions ranging from business management systems to mobile applications. Each solution is tailored to meet the unique requirements of your business, ensuring efficiency and growth.
                    </p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">
                    <span>
                        <span class="faq-icon">&#128200;</span>
                        <strong>Ads Campaign Management:</strong> How do you optimize ad campaigns?
                    </span>
                    <span class="arrow">&#9660;</span>
                </button>
                <div class="faq-answer">
                    <p>
                        Our ads campaign management service uses data-driven strategies to target the right audience. We monitor, adjust, and optimize campaigns continuously to ensure the best possible ROI.
                    </p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">
                    <span>
                        <span class="faq-icon">&#128241;</span>
                        <strong>Social Media Management:</strong> What can you do for my social channels?
                    </span>
                    <span class="arrow">&#9660;</span>
                </button>
                <div class="faq-answer">
                    <p>
                        We offer comprehensive social media management including strategy development, content creation, scheduling, and community engagement to boost your brand’s online presence.
                    </p>
                </div>
            </div>
        </div>

        <div class="faq-cta">
            <p>
                Can't find your answer? <a href="/contact">Contact us</a>
            </p>
        </div>
    </section>
</section>

<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/homepage/sec.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/homepage/sub.css">
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/homepage/faq.css">
<script src="<?php echo get_template_directory_uri(); ?>/homepage/scroll.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/homepage/sub.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/homepage/faq.js"></script>

<?php get_footer(); ?>