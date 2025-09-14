document.addEventListener('DOMContentLoaded', function() {
    // Accordion functionality using class toggling for smooth transition
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const arrow = this.querySelector('.arrow');
            if (answer.classList.contains('open')) {
                answer.classList.remove('open');
                arrow.style.transform = "rotate(0deg)";
            } else {
                answer.classList.add('open');
                arrow.style.transform = "rotate(180deg)";
            }
        });
    });

    // Search functionality
    const searchInput = document.getElementById('faq-search');
    searchInput.addEventListener('input', function() {
        const filter = searchInput.value.toLowerCase();
        const faqItems = document.querySelectorAll('.faq-item');
        faqItems.forEach(item => {
            const questionText = item.querySelector('.faq-question').textContent.toLowerCase();
            item.style.display = questionText.indexOf(filter) > -1 ? "" : "none";
        });
    });
});
