document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('.sidebar-item');

    // Check the current URL and set the active class accordingly, adjust SVG color
    const currentUrl = window.location.pathname;
    links.forEach(link => {
        if (link.getAttribute('href') === currentUrl) {
            console.log(currentUrl);
            link.classList.remove('text-white');
            link.classList.add('bg-white', 'text-[#444444]');

            const activeIcon = link.querySelector('.active');
            const passiveIcon = link.querySelector('.passive');
            const greenLine = link.querySelector('span');
            const sidebarText = link.querySelector('p');

            if (activeIcon && passiveIcon && greenLine) {
                greenLine.classList.remove ('hidden')
                activeIcon.classList.remove('hidden');
                passiveIcon.classList.add('hidden');
            }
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
    const buttons = document.querySelectorAll('button, .btn-plant-purchase, .choose-planter-card');
    // const sideMenus = document.querySelectorAll('.sidebar-item')

    // sideMenus.forEach(sideMenu => {
    //     sideMenu.classList.add('hover:animate-click');
    // });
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