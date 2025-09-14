// Portfolio filtering functionality
document.addEventListener('DOMContentLoaded', function() {
    // Portfolio filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Remove active class from all buttons
            filterBtns.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');

            portfolioItems.forEach(item => {
                if (filter === 'all' || item.getAttribute('data-category') === filter) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Ensure mobile menu closes when clicking portfolio links
    const portfolioLinks = document.querySelectorAll('.portfolio-item a, .btn[href^="#"]');
    portfolioLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Close mobile menu if open
            const nav = document.querySelector('nav');
            const menu = document.querySelector('nav ul.menu');
            if (nav && nav.classList.contains('active')) {
                nav.classList.remove('active');
                if (menu) {
                    menu.style.display = 'none';
                }
            }
        });
    });
});