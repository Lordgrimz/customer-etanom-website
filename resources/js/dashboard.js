    ///////////// TAB SCRIPTS ///////////
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('[data-tab-target]');
        const tabContents = document.querySelectorAll('.tab-content');
        const activeClasses = ['bg-[#92D79E]', 'text-white'];
        const inactiveClass = 'text-[#92D79E]';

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
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
            });
            slides[currentIndex].classList.add('opacity-100');
            slides[currentIndex].classList.remove('opacity-0');

            dots.forEach(dot => {
                dot.classList.remove('w-[24px]');
                dot.classList.add('w-[8px]');
            });
            dots[currentIndex].classList.add('w-[24px]');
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



 ///////////// SUBSCRIBE-MODAL SCRIPT ///////////
    document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.slide-img');
    const dots = document.querySelectorAll('.modal-dot');
    const prevButton = document.querySelector('.modal-prev');
    const nextButton = document.querySelector('.modal-next');
    const slideWrapper = document.querySelector('.modal-slide-wrapper');
    let currentIndex = 0;

    function showSlide(index) {
        const translateX = -index * (100 / slides.length);
        slideWrapper.style.transform = `translateX(${translateX}%)`;

        dots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.add('bg-black');
                dot.classList.remove('bg-[#7E869E]/25');
            } else {
                dot.classList.remove('bg-black');
                dot.classList.add('bg-[#7E869E]/25');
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
 ///////////// SUBSCRIBE-MODAL SCRIPT ///////////


 ///////////// PLANT NOW MODAL SCRIPT ///////////

document.addEventListener('DOMContentLoaded', function() {

    const modalWrapper = document.querySelector('.modal-wrapper');
    const modalBg = document.querySelector('.modal-bg');
    const modal = document.querySelector('.modal');

    // Open modal
    document.querySelectorAll('.btn-open-subscribe').forEach(button => {
        button.addEventListener('click', function() {
            modalWrapper.classList.remove('hidden');
            setTimeout(() => {
                modalBg.classList.remove('opacity-0');
                modal.classList.remove('scale-95');
            }, 10); // Slight delay to allow the addition of classes
        });
    });

    // Close modal
    document.getElementById('btn-close-subscribe').addEventListener('click', function() {
        modalBg.classList.add('opacity-0');
        modal.classList.add('scale-95');
        setTimeout(() => {
            modalWrapper.classList.add('hidden');
        }, 300); // Match the duration of the transition
    });
});
 ///////////// PLANT NOW MODAL SCRIPT ///////////
