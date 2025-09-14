document.addEventListener('DOMContentLoaded', function() {
    console.log('About Us page loaded');
    
    // Initialize mobile menu state
    const mobileMenuToggle = document.createElement('button');
    mobileMenuToggle.className = 'mobile-menu-toggle';
    mobileMenuToggle.innerHTML = '<i class="fas fa-bars"></i>';
    
    // Insert toggle button into the header
    const header = document.querySelector('header');
    const nav = document.querySelector('nav');
    if (header && nav) {
        header.insertBefore(mobileMenuToggle, nav);
    }

    const menuList = document.querySelector('nav ul.menu');

    if (mobileMenuToggle && menuList) {
        mobileMenuToggle.addEventListener('click', function() {
            menuList.classList.toggle('is-active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.mobile-menu-toggle') && !event.target.closest('nav ul.menu')) {
                menuList.classList.remove('is-active');
            }
        });
    }
});

