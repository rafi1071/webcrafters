<?php
// portal/index.php
get_header(); 
?>

<!-- Hero Section -->
<section id="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h1>I Design Beautiful Digital Experiences</h1>
                <p>I'm a passionate web designer creating modern, user-friendly websites that help businesses grow online.</p>
                <a href="#portfolio" class="btn">View My Work</a>
            </div>
            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80" alt="Web Design">
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about">
    <div class="container">
        <div class="section-title">
            <h2>About Me</h2>
        </div>
        <div class="about-content">
            <div class="about-text">
                <h3>Who I Am</h3>
                <p>Rafi is the Co-Founder of Webcrafters, a web development and digital marketing agency dedicated to helping businesses grow through smart design, automation, and strategic online presence. With a strong focus on software engineering, digital marketing, and social media management, Rafi blends technical expertise with marketing insight to craft solutions that drive results. Passionate about innovation and business growth, he is on a mission to empower brands with the tools they need to thrive in the digital age.</p>
            </div>
            <div class="skills">
                <div class="skill-item">
                    <div class="skill-name">
                        <span>UI/UX Design</span>
                        <span>95%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" style="width: 95%;"></div>
                    </div>
                </div>
                <div class="skill-item">
                    <div class="skill-name">
                        <span>HTML/CSS</span>
                        <span>90%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" style="width: 90%;"></div>
                    </div>
                </div>
                <div class="skill-item">
                    <div class="skill-name">
                        <span>JavaScript</span>
                        <span>80%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" style="width: 80%;"></div>
                    </div>
                </div>
                <div class="skill-item">
                    <div class="skill-name">
                        <span>WordPress</span>
                        <span>85%</span>
                    </div>
                    <div class="skill-bar">
                        <div class="skill-progress" style="width: 85%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Section -->
<section id="portfolio">
    <div class="container">
        <div class="section-title">
            <h2>My Portfolio</h2>
        </div>
        <div class="portfolio-filter">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="web">Web Design</button>
            <button class="filter-btn" data-filter="app">App Design</button>
            <button class="filter-btn" data-filter="branding">Branding</button>
        </div>
        <div class="portfolio-grid">
            <div class="portfolio-item" data-category="web">
                <a href="https://swift-parcel-compass.vercel.app/" target="_blank" rel="noopener">
                    <div class="portfolio-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Screenshot_7.png" alt="Project 1">
                    </div>
                </a>
                <div class="portfolio-info">
                    <h3><a href="https://swift-parcel-compass.vercel.app/" target="_blank" rel="noopener">Courier Pro</a></h3>
                    <p>A modern online courier service for merchants</p>
                    <div class="portfolio-tags">
                        <span class="tag">Web Design</span>
                        <span class="tag">E-commerce</span>
                        <span class="tag">UI/UX</span>
                    </div>
                </div>
            </div>
            <div class="portfolio-item" data-category="app">
                <div class="portfolio-img">
                    <a href="https://stride-goal-app.vercel.app/" target="_blank" rel="noopener">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Screenshot_1.png" alt="Fitness App">
                    </a>
                </div>
                <div class="portfolio-info">
                    <h3><a href="https://stride-goal-app.vercel.app/" target="_blank" rel="noopener">Fitness App</a></h3>
                    <p>Mobile application for tracking workouts and nutrition</p>
                    <div class="portfolio-tags">
                        <span class="tag">App Design</span>
                        <span class="tag">Mobile</span>
                    </div>
                </div>
            </div>
            <div class="portfolio-item" data-category="branding">
                <a href="https://course-hub-unlocked-content.vercel.app/" target="_blank" rel="noopener">
                    <div class="portfolio-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Screenshot_2.png" alt="Project 3">
                    </div>
                </a>
                <div class="portfolio-info">
                    <h3><a href="https://course-hub-unlocked-content.vercel.app/" target="_blank" rel="noopener">CourseHub </a></h3>
                    <p>Complete visual identity for a Online Course Platform</p>
                    <div class="portfolio-tags">
                        <span class="tag">Branding</span>
                        <span class="tag">Logo</span>
                    </div>
                </div>
            </div>
            <div class="portfolio-item" data-category="branding">
                <a href="https://course-hub-marketplace.vercel.app/" target="_blank" rel="noopener">
                    <div class="portfolio-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Screenshot_8.png" alt="MyCourse">
                    </div>
                </a>
                <div class="portfolio-info">
                    <h3><a href="https://course-hub-marketplace.vercel.app/" target="_blank" rel="noopener">MyCourse</a></h3>
                    <p>Marketplace for online courses and learning resources</p>
                    <div class="portfolio-tags">
                        <span class="tag">Branding</span>
                        <span class="tag">Logo</span>
                    </div>
                </div>
            </div>
            <div class="portfolio-item" data-category="branding">
                <a href="https://edu-course-spark.vercel.app/" target="_blank" rel="noopener">
                    <div class="portfolio-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Screenshot_5.png" alt="Edu Spark">
                    </div>
                </a>
                <div class="portfolio-info">
                    <h3><a href="https://edu-course-spark.vercel.app/" target="_blank" rel="noopener">Edu Spark</a></h3>
                    <p>Branding and logo for an educational platform</p>
                    <div class="portfolio-tags">
                        <span class="tag">Branding</span>
                        <span class="tag">Logo</span>
                    </div>
                </div>
            </div>
            <div class="portfolio-item" data-category="web">
                <div class="portfolio-img">
                    <a href="https://adventure-ink-blog.vercel.app/" target="_blank" rel="noopener">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Screenshot_4.png" alt="Travel Blog">
                    </a>
                </div>
                <div class="portfolio-info">
                    <h3><a href="https://adventure-ink-blog.vercel.app/" target="_blank" rel="noopener">Travel Blog</a></h3>
                    <p>Responsive website for travel enthusiasts</p>
                    <div class="portfolio-tags">
                        <span class="tag">Web Design</span>
                        <span class="tag">Blog</span>
                    </div>
                </div>
            </div>
            <div class="portfolio-item" data-category="app">
                <div class="portfolio-img">
                    <a href="https://demo-stock-arena.vercel.app" target="_blank" rel="noopener">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Screenshot_6.png" alt="Demo Trading App">
                    </a>
                </div>
                <div class="portfolio-info">
                    <h3><a href="https://demo-stock-arena.vercel.app" target="_blank" rel="noopener">Demo Trading App</a></h3>
                    <p>An app to trade demo stocks</p>
                    <div class="portfolio-tags">
                        <span class="tag">App Design</span>
                        <span class="tag">Demo Trading</span>
                    </div>
                </div>
            </div>
            <div class="portfolio-item" data-category="web">
                <div class="portfolio-img">
                    <a href="https://bite-it-app.vercel.app/" target="_blank" rel="noopener">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/Screenshot_3.png" alt="Restaurant Website">
                    </a>
                </div>
                <div class="portfolio-info">
                    <h3><a href="https://bite-it-app.vercel.app/" target="_blank" rel="noopener">Restaurant Website</a></h3>
                    <p>Online presence for a gourmet restaurant</p>
                    <div class="portfolio-tags">
                        <span class="tag">Web Design</span>
                        <span class="tag">Hospitality</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact">
    <div class="container">
        <div class="section-title">
            <h2>Get In Touch</h2>
        </div>
        <div class="contact-content">
            <div class="contact-info">
                <h3>Let's Talk About Your Project</h3>
                <p>I'm currently available for freelance work. If you have a project you'd like to discuss or just want to say hello, feel free to contact me.</p>
                <div class="contact-details">
                    <div class="contact-detail">
                        <i class="fas fa-envelope"></i>
                        <span>admin@webcrafters.digital</span>
                    </div>
                    <div class="contact-detail">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Dhaka, Bangladesh</span>
                    </div>
                </div>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="contact-form">
                <form>
                    <div class="form-group">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Your Email</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>