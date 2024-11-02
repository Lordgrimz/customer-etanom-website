    ///////////// TAB SCRIPTS ///////////
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.dashboard-tab');
        const tabContents = document.querySelectorAll('.tab-content');
        const activeClasses = ['bg-tab', 'text-white'];
        const inactiveClass = 'text-tab';

        // Initialize the first tab as active
        tabs[0].classList.add(...activeClasses);
        tabs[0].classList.remove(inactiveClass);
        document.querySelector('#trees-planted').classList.remove('hidden');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetContent = document.querySelector(tab.dataset.tabTarget);

                tabContents.forEach(content => content.classList.add('hidden'));
                targetContent.classList.remove('hidden');

                tabs.forEach(tab => {
                    tab.classList.remove(...activeClasses);
                    tab.classList.add(inactiveClass);
                });
                tab.classList.add(...activeClasses);
                tab.classList.remove(inactiveClass);
            });
        });
    });
  ///////////// TAB SCRIPTS ///////////



    ///////////// ADVERTISEMENT SCRIPT ///////////
    document.addEventListener('DOMContentLoaded', function () {
        const slides = document.querySelectorAll('.advertisment-content');
        const dots = document.querySelectorAll('.dot');
        const prevButtons = document.querySelectorAll('.prev');
        const nextButtons = document.querySelectorAll('.next');

        let currentIndex = 0;
        let timer;

        function updateCarousel() {
            slides.forEach((slide, index) => {
                if (index === currentIndex) {
                    slide.classList.add('opacity-100');
                    slide.classList.remove('opacity-0');
                    slide.style.pointerEvents = 'auto'; // Enable pointer events on the active slide
                } else {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0');
                    slide.style.pointerEvents = 'none'; // Disable pointer events on inactive slides
                }
            });
        
            dots.forEach(dot => {
                dot.classList.remove('w-6');
                dot.classList.add('w-[8px]');
            });
            dots[currentIndex].classList.add('w-6');
            dots[currentIndex].classList.remove('w-[8px]');
        }
        

        function showSlide(index) {
            currentIndex = index;
            if (currentIndex < 0) {
                currentIndex = slides.length - 1;
            } else if (currentIndex >= slides.length) {
                currentIndex = 0;
            }
            updateCarousel();
        }

        function nextSlide() {
            showSlide(currentIndex + 1);
        }

        function startAutoplay() {
            timer = setInterval(nextSlide, 3000); // Move to next slide every 5 seconds
        }

        function stopAutoplay() {
            clearInterval(timer);
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                showSlide(index);
                stopAutoplay(); // Stop autoplay when manually changing slide
            });
        });

        prevButtons.forEach(button => {
            button.addEventListener('click', () => {
                showSlide(currentIndex - 1);
                stopAutoplay(); // Stop autoplay when manually changing slide
            });
        });

        nextButtons.forEach(button => {
            button.addEventListener('click', () => {
                showSlide(currentIndex + 1);
                stopAutoplay(); // Stop autoplay when manually changing slide
            });
        });

        // Initialize the carousel and start autoplay
        updateCarousel();
        startAutoplay();
    });
 ///////////// ADVERTISEMENT SCRIPT ///////////



 ///////////// SLIDING IMAGE IN SUBSCRIBE SCRIPT ///////////
    document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slide-img');
    const dots = document.querySelectorAll('.modal-dot');
    const prevButton = document.querySelector('.modal-prev');
    const nextButton = document.querySelector('.modal-next');
    const slideWrapper = document.querySelector('.modal-slide-wrapper');
    let currentIndex = 0;

    function showSlide(index) {
        const translateX = -index * (87.5 / slides.length);
        slideWrapper.style.transform = `translateX(${translateX}%)`;

        dots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.add('bg-black');
                dot.classList.remove('bg-dot/25');
            } else {
                dot.classList.remove('bg-black');
                dot.classList.add('bg-dot/25');
            }
        });
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        showSlide(currentIndex);
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        showSlide(currentIndex);
    }

    dots.forEach(dot => {
        dot.addEventListener('click', function() {
            currentIndex = parseInt(this.getAttribute('data-index'));
            showSlide(currentIndex);
        });
    });

    prevButton.addEventListener('click', prevSlide);
    nextButton.addEventListener('click', nextSlide);

    showSlide(currentIndex);
});
 ///////////// SLIDING IMAGE IN SUBSCRIBE SCRIPT ///////////


 ///////////// SUBSCRIBE SCRIPT ///////////

document.addEventListener('DOMContentLoaded', function() {

    const modalWrapper = document.querySelector('.modal-wrapper');
    const modalBg = document.querySelector('.modal-bg');
    const modal = document.querySelector('.modal');

    // Open modal
    document.querySelectorAll('.btn-open-subscribed').forEach(button => {
        button.addEventListener('click', function() {
            modalWrapper.classList.remove('hidden');
            setTimeout(() => {
                modalBg.classList.remove('opacity-0');
                modal.classList.remove('scale-95');
            }, 10); // Slight delay to allow the addition of classes
        });
    });

    // Close modal
    document.querySelectorAll('.btn-close-subscribe').forEach(button => {
        button.addEventListener('click', function() {
            modalBg.classList.add('opacity-0');
            modal.classList.add('scale-95');
            setTimeout(() => {
                modalWrapper.classList.add('hidden');
            }, 300); // Match the duration of the transition
        });
    });
});
 ///////////// SUBSCRIBE SCRIPT ///////////

 document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('tabs-container');
    const scrollLeftBtn = document.getElementById('scroll-left');
    const scrollRightBtn = document.getElementById('scroll-right');

    function updateArrowsVisibility() {
        const maxScrollLeft = container.scrollWidth - container.clientWidth;
        if (container.scrollLeft <= 0) {
            scrollLeftBtn.style.display = 'none';
        } else {
            scrollLeftBtn.style.display = 'block';
        }
        
        if (container.scrollLeft >= maxScrollLeft - 1) { // Adjusted to account for any rounding issues
            scrollRightBtn.style.display = 'none';
        } else {
            scrollRightBtn.style.display = 'block';
        }
    }

    scrollLeftBtn.addEventListener('click', function () {
        container.scrollBy({ left: -250, behavior: 'smooth' });
    });

    scrollRightBtn.addEventListener('click', function () {
        container.scrollBy({ left: 250, behavior: 'smooth' });
    });

    container.addEventListener('scroll', updateArrowsVisibility);

    container.addEventListener('scrollend', updateArrowsVisibility); // For smooth scrolling accuracy

    window.addEventListener('resize', updateArrowsVisibility); // Update on window resize

    // Initial check
    updateArrowsVisibility();
});


document.addEventListener('DOMContentLoaded',function(){
    const tabs = document.querySelectorAll('.order-tab');
    const tabContents = document.querySelectorAll('.order-tab-content');
    const activeClasses = ['text-textGreen'];
    const inactiveClass = 'text-black/80';

    // Initialize the first tab as active
    tabs[0].classList.add(...activeClasses);
    tabs[0].querySelector('.order-tab-indicator').classList.add('border-textGreen', 'opacity-100');
    document.querySelector('#pending').classList.remove('hidden');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const targetContent = document.querySelector(tab.dataset.tabTarget);

            tabContents.forEach(content => content.classList.add('hidden'));
            targetContent.classList.remove('hidden');

            tabs.forEach(tab => {
                tab.classList.remove(...activeClasses);
                tab.classList.add(inactiveClass);
                tab.querySelector('.order-tab-indicator').classList.remove('border-textGreen', 'opacity-100');
            });

            tab.classList.add(...activeClasses);
            tab.classList.remove(inactiveClass);
            tab.querySelector('.order-tab-indicator').classList.add('border-textGreen', 'opacity-100');
        });
    });
});


const buttons = document.querySelectorAll('button');
    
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