<footer class="site-footer">
    <div class="footer-content">
        <div class="contact-info-box">
            <div class="info-item">
                <h3>Contact Us</h3>
                <p><i class="fas fa-envelope"></i> Email: admin@webcrafters.digital</p>
                <!-- Phone number removed -->
            </div>
            
            <div class="info-item">
                <h3>Business Hours</h3>
                <p><i class="fas fa-clock"></i> Always Open</p>
            </div>
            
            <div class="info-item">
                <h3>Location</h3>
                <p><i class="fas fa-map-marker-alt"></i> Dhaka, Bangladesh</p>
            </div>
        </div>
        <div class="copyright">
            &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.
        </div>
    </div>
</footer>
<?php wp_footer(); ?>
<script>
    function toggleMenu() {
        const nav = document.querySelector('nav ul');
        nav.style.display = nav.style.display === 'flex' ? 'none' : 'flex';
    }

    document.querySelectorAll('.faq-question').forEach(button => {
        button.addEventListener('click', () => {
            const answer = button.nextElementSibling;
            const arrow = button.querySelector('.arrow');
            
            answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
            arrow.classList.toggle('open');
        });
    });
</script>
</body>
</html> 