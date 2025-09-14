// WebCrafters Ads Campaign Advanced Interactions
(function($) {
    // Ensure DOM is fully loaded
    $(document).ready(function() {
        // Scroll-triggered Animations
        function animateOnScroll() {
            $('.main-hero, .service-card, .benefit-card').each(function() {
                var $element = $(this);
                var elementTop = $element.offset().top;
                var windowBottom = $(window).scrollTop() + $(window).height();

                if (windowBottom > elementTop + 100) {
                    $element.addClass('is-visible');
                }
            });
        }

        // Initial animation check
        animateOnScroll();

        // Animate on scroll
        $(window).on('scroll', function() {
            animateOnScroll();
        });

        // Smooth scrolling for internal links
        $('.ads-campaign-page .button[href^="#"]').on('click', function(event) {
            if (this.hash !== "") {
                event.preventDefault();
                var hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top - 100
                }, 800, function(){
                    window.location.hash = hash;
                });
            }
        });

        // Service Card Interactive Effects
        $('.ads-campaign-page .service-card').hover(
            function() {
                $(this).addClass('card-hover');
            },
            function() {
                $(this).removeClass('card-hover');
            }
        );

        // Form Validation Placeholder (for future contact form)
        $('.ads-campaign-page form').on('submit', function(e) {
            var isValid = true;
            
            // Simple validation example
            $(this).find('input, textarea').each(function() {
                if ($(this).val().trim() === '') {
                    $(this).addClass('error');
                    isValid = false;
                } else {
                    $(this).removeClass('error');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });

        // CTA Button Interaction Tracking
        $('.ads-campaign-page .button').on('click', function() {
            var buttonText = $(this).text();
            
            // Console logging
            console.log('CTA Button Clicked: ' + buttonText);
            
            // Google Analytics tracking (if available)
            if (typeof gtag !== 'undefined') {
                gtag('event', 'cta_click', {
                    'event_category': 'Ads Campaign',
                    'event_label': buttonText
                });
            }

            // Optional: Visual feedback
            $(this).addClass('button-clicked');
            setTimeout(() => {
                $(this).removeClass('button-clicked');
            }, 500);
        });

        // Responsive Menu Toggle
        $('.mobile-menu-toggle').on('click', function() {
            $('.main-navigation').toggleClass('is-active');
        });

        // Dynamic Pricing Calculator (Placeholder)
        $('.pricing-calculator').on('input', function() {
            var budget = parseFloat($(this).val()) || 0;
            var estimatedROI = budget * 1.5;
            
            $('.estimated-roi').text('$' + estimatedROI.toFixed(2));
        });
    });

    // Page Load Animation
    $(window).on('load', function() {
        $('.main-hero').addClass('hero-loaded');
    });
})(jQuery);

document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll to CTA section
    const ctaButton = document.querySelector('.button');
    if (ctaButton) {
        ctaButton.addEventListener('click', function(e) {
            e.preventDefault();
            const ctaSection = document.querySelector('.cta-section');
            if (ctaSection) {
                ctaSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Optional: Add hover effects to service cards
    const serviceCards = document.querySelectorAll('.service-card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
            this.style.boxShadow = '0 15px 45px rgba(0,0,0,0.1)';
        });

        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 8px 32px rgba(0,0,0,0.05)';
        });
    });
});
