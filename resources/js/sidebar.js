document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('.sidebar-link');
    const items = document.querySelectorAll('.sidebar-item');

    // Define a CSS filter to simulate the #444444 color for SVG images
    const svgFilterActive = 'filter: grayscale(100%) brightness(0) invert(1) sepia(100%) saturate(0%) hue-rotate(180deg) brightness(29%) contrast(89%);';
    const svgFilterInactive = 'filter: none;'; // No filter for white color

    // Check the current URL and set the active class accordingly, adjust SVG color
    const currentUrl = window.location.pathname;
    links.forEach(link => {
        if (link.getAttribute('href') === currentUrl) {
            link.classList.remove('text-white');
            link.classList.add('bg-white', 'text-[#444444]', 'border-r-8', 'border-[#7CCF51]');
            link.parentNode.classList.add('bg-white', 'text-[#444444]');
            link.querySelector('img').style = svgFilterActive; // Change SVG color to #444444
        } else {
            link.classList.add('text-white'); // Ensure non-active links are white
            link.querySelector('img').style = svgFilterInactive; // Reset SVG color to white
    }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebarClose = document.querySelector('#btn-close-sidebar');

    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('left-0');
        sidebar.classList.toggle('-left-52');
        sidebar.classList.toggle('z-20');
    });

    sidebarClose.addEventListener('click', function() {
        sidebar.classList.remove('left-0');
        sidebar.classList.add('-left-52');
        sidebar.classList.remove('z-20');
    });
});


document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('.mobile-sidebar-link');

    const currentUrl = window.location.pathname;
    links.forEach(link => {
        if (link.getAttribute('href') === currentUrl) {

            // Change the SVG images
            const defaultImg = link.querySelector('img:not(.group-hover\\:block)');
            const activeImg = link.querySelector('.group-hover\\:block');

            if (defaultImg && activeImg) {
                defaultImg.classList.add('hidden');
                activeImg.classList.remove('hidden');
            }
        } 
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.sidebar-link, button, .btn-plant-purchase, .choose-planter-card');
    
    // Apply click event listener to each button
    buttons.forEach(button => {
        button.addEventListener('click', () => {
            // Add the animate-click class to trigger the animation
            button.classList.add('animate-click');
            
            // Remove the class after the animation duration (0.2s)
            setTimeout(() => {
                button.classList.remove('animate-click');
            }, 200); // Match the animation duration in your Tailwind config
        });
    });
});