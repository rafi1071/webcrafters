<?php
/*
Template Name: About Us Page
*/
get_header();
?>

<main class="about-us-section">
    <h1>About Us</h1>
    <p>Meet the minds behind this project</p>
    <div class="team">
        <div class="member">
            <img src="<?php echo get_template_directory_uri(); ?>/images/team1.jpg" alt="Person 1">
            <h3>Md. Sazzad Hossain Rafi</h3>
            <p class="role">CEO</p>
            <p class="bio"> Rafi is the Co-Founder of Webcrafters, a web development and digital marketing agency dedicated to helping businesses grow through smart design, automation, and strategic online presence. With a strong focus on software engineering, digital marketing, and social media management, Rafi blends technical expertise with marketing insight to craft solutions that drive results. Passionate about innovation and business growth, he is on a mission to empower brands with the tools they need to thrive in the digital age.

</p>
        </div>
        <div class="member">
            <img src="<?php echo get_template_directory_uri(); ?>/images/team2.jpg" alt="Person 2">
            <h3>Ramim Azad</h3>
            <p class="role">CTO</p>
            <p class="bio">I'm Ramim Azad, a passionate and dedicated WordPress web developer with a vision to craft user-friendly, responsive, and high-performing websites. At Web Crafters, I specialize in building custom WordPress solutions that blend sleek design with seamless functionality to help businesses thrive online.

With a strong foundation in web development and a keen eye for detail, I’m constantly learning, improving, and pushing boundaries to deliver digital experiences that leave a lasting impression. Whether it’s a personal blog, portfolio, or full-scale eCommerce platform, I approach every project with creativity, care, and commitment.

Let’s turn your ideas into a powerful web presence.</p>
        </div>
    </div>
</main>

<?php get_footer(); ?>
