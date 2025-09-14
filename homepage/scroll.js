document.addEventListener('DOMContentLoaded', function() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Add visible class to trigger animations
                entry.target.classList.add('visible');
                
                // If it's the tree title, add visible class to branches and nodes with delays
                if (entry.target.classList.contains('tree-title')) {
                    const branches = entry.target.parentElement.querySelectorAll('.horizontal-branch');
                    const nodes = entry.target.parentElement.querySelectorAll('.node');
                    
                    branches.forEach((branch, index) => {
                        setTimeout(() => {
                            branch.classList.add('visible');
                        }, 1500 + (index * 500));
                    });
                    
                    nodes.forEach((node, index) => {
                        setTimeout(() => {
                            node.classList.add('visible');
                        }, 1500 + (index * 500));
                    });
                }
            }
        });
    }, {
        threshold: 0.2
    });

    // Observe the tree section elements
    document.querySelectorAll('.tree-title').forEach(title => {
        observer.observe(title);
    });
});
