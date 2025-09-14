document.addEventListener('DOMContentLoaded', function() {
    // Dynamic mouse positioning for pricing cards
    document.querySelectorAll('.pricing-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            card.style.setProperty('--mouse-x', `${x}px`);
            card.style.setProperty('--mouse-y', `${y}px`);
        });
    });

    // Example: Animate a call-to-action button fade-in after 1 second
    const ctaBtn = document.querySelector('.cta-btn');
    if (ctaBtn) {
        setTimeout(() => {
            ctaBtn.style.opacity = '1';
        }, 1000);
    }
    
    // ...additional JS functionality...
});
