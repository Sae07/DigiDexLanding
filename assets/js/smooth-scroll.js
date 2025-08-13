// Get all links in navbar
const navLinks = document.querySelectorAll('.nav-links a');

// Add event listener to each link
navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault(); // Prevent default anchor link behavior
        
        // Get the target section to scroll to
        const targetId = this.getAttribute('href').substring(1); // Remove # from href
        const targetElement = document.getElementById(targetId);
        
        // Scroll to the target section smoothly
        window.scrollTo({
            top: targetElement.offsetTop,
            behavior: 'smooth'
        });
    });
});
