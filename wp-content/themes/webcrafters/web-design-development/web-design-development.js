document.addEventListener('DOMContentLoaded', () => {
    const page = document.querySelector('.web-design-development-page');
    if (!page) return;

    // Smooth scrolling for CTA buttons
    const ctaButtons = page.querySelectorAll('.cta-button');
    ctaButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            if (button.getAttribute('href').startsWith('#')) {
                e.preventDefault();
                const targetId = button.getAttribute('href').substring(1);
                const targetSection = page.querySelector(`#${targetId}`);
                
                if (targetSection) {
                    targetSection.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // Optional: Add hover effects or animations
    const cards = page.querySelectorAll('.pricing-card, .method-card, .benefit-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'scale(1.02)';
            card.style.transition = 'transform 0.3s ease';
        });

        card.addEventListener('mouseleave', () => {
            card.style.transform = 'scale(1)';
        });
    });
});
