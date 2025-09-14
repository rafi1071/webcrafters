<?php
/*
Template Name: Social Media Management 
*/
get_header(); ?>

<main class="social-media-management">
    <div class="floating-shapes">
        <div style="width: 200px; height: 200px; top: 20%; left: 10%"></div>
        <div style="width: 150px; height: 150px; top: 60%; left: 80%"></div>
        <div style="width: 100px; height: 100px; top: 40%; left: 50%"></div>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <h1 class="animated">Social Media Alchemy<br>for the Digital Age</h1>
        <p class="animated delay-1">We transform your social presence into engagement gold</p>
        <a href="#pricing-section" class="cta-button animated delay-2">
            <span>Ignite Your Growth →</span>
        </a>
    </section>
    <!-- Removed duplicate fixed overlay negotiable note -->

    <!-- Services Grid -->
    <div class="services-grid">
        <div class="service-card animated">
            <div class="service-icon"><i class="fas fa-rocket"></i></div>
            <h3>Viral Content Engineering</h3>
            <p>Data-driven content strategies designed for maximum shareability and engagement</p>
        </div>
        <!-- Repeat other service cards with icons -->
    </div>

    <!-- Pricing Section -->
    <section class="pricing-section">
        <h2 class="animated" id="pricing-section">📱 Social Media Management Pricing Based on Features</h2>
        <div class="feature-pricing">
            <div style="text-align:center;margin:1.2rem 0 1.5rem 0;font-size:1.08rem;color:#0A2463;font-weight:500;">
                <em style="color:#D7263D;">Note: Pricing is negotiable and depends on your specific needs. Please contact us for a personalized quote.</em>
            </div>
            <div class="pricing-block">
                <h3>🟢 Starter Plan</h3>
                <div class="price-tag">$150 – $300/month</div>
                <div class="pricing-ideal">Ideal for: Personal brands, small local businesses</div>
                <ul class="features-list">
                    <li>1–2 platforms (Facebook + Instagram)</li>
                    <li>8–12 posts per month (2–3/week)</li>
                    <li>Basic graphics (using Canva or templates)</li>
                    <li>Captions & hashtags</li>
                    <li>Scheduling & posting</li>
                    <li>Monthly performance report</li>
                    <li>Basic community monitoring (responding to comments/messages within 24–48 hrs)</li>
                </ul>
                <a href="https://webcrafters.digital/contact-us/" class="cta-button" style="margin-top:1rem;">Contact Us</a>
            </div>
            <hr />
            <div class="pricing-block">
                <h3>🔵 Growth Plan</h3>
                <div class="price-tag">$400 – $700/month</div>
                <div class="pricing-ideal">Ideal for: Growing businesses, eCommerce stores</div>
                <div class="pricing-note">Includes Everything in Starter, plus:</div>
                <ul class="features-list">
                    <li>3–4 platforms (Facebook, Instagram, LinkedIn, Twitter, etc.)</li>
                    <li>16–20 posts/month (4–5 per week)</li>
                    <li>Branded custom graphics (Photoshop, Illustrator, or Figma)</li>
                    <li>Reel or short-form video creation (2–4 per month)</li>
                    <li>Story/post scheduling strategy</li>
                    <li>Hashtag research & competitor analysis</li>
                    <li>Bi-weekly performance reporting</li>
                    <li>Basic engagement (replying to comments/DMs)</li>
                </ul>
                <a href="https://webcrafters.digital/contact-us/" class="cta-button" style="margin-top:1rem;">Contact Us</a>
            </div>
            <hr />
            <div class="pricing-block">
                <h3>🏆 Professional Plan</h3>
                <div class="price-tag">$800 – $1,200/month</div>
                <div class="pricing-ideal">Ideal for: Brands needing aggressive marketing</div>
                <div class="pricing-note">Includes Everything in Growth, plus:</div>
                <ul class="features-list">
                    <li>Up to 5 platforms (includes Pinterest, TikTok, YouTube Shorts if needed)</li>
                    <li>25–30 posts/month + 8–10 stories/reels</li>
                    <li>Advanced content strategy calendar</li>
                    <li>Copywriting for ads and boosted posts</li>
                    <li>Monthly content shoots (if local) or stock video/animation</li>
                    <li>Influencer outreach (basic)</li>
                    <li>Social ad design (image/video creatives)</li>
                    <li>Full engagement (responding to DMs/comments within 24 hrs)</li>
                    <li>Weekly reporting & strategy call</li>
                </ul>
                <a href="https://webcrafters.digital/contact-us/" class="cta-button" style="margin-top:1rem;">Contact Us</a>
            </div>
            <hr />
            <div class="pricing-block">
                <h3>👑 Custom Enterprise Plan</h3>
                <div class="price-tag">$1,500 – $3,000+/month</div>
                <div class="pricing-ideal">Ideal for: National brands, agencies, SaaS companies</div>
                <ul class="features-list">
                    <li>Fully tailored platform coverage</li>
                    <li>Dedicated content team (copy + graphics + video)</li>
                    <li>Advanced analytics dashboards (Google Looker Studio, etc.)</li>
                    <li>Paid ad campaign strategy & execution</li>
                    <li>Influencer collaboration management</li>
                    <li>CRM/automation integration (if needed)</li>
                    <li>Community management team (24/7 response option)</li>
                    <li>Strategy workshops and quarterly review meetings</li>
                </ul>
                <a href="https://webcrafters.digital/contact-us/" class="cta-button" style="margin-top:1rem;">Contact Us</a>
            </div>
            <hr />
            <div class="pricing-block">
                <h3>🔁 Add-on Services (Optional)</h3>
                <table class="addons-table">
                    <thead>
                        <tr>
                            <th>Service</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Paid Ads Management (FB/IG/Google)</td><td>$200–$600/month + ad spend</td></tr>
                        <tr><td>Reels/TikTok Video Editing</td><td>$30–$100/video</td></tr>
                        <tr><td>Email Marketing Integration</td><td>$100–$300/month</td></tr>
                        <tr><td>Monthly Strategy Call</td><td>$50–$100/call</td></tr>
                        <tr><td>Photography/Videography (local)</td><td>$300–$1,000+/month</td></tr>
                        <tr><td>Motion Graphics/Animated Posts</td><td>$10–$50/post</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
