document.addEventListener('DOMContentLoaded', function() {
    // Tab functionality
    const tabs = document.querySelectorAll('.tab');
    const tabContents = document.querySelectorAll('.tab-content');
    const activeClasses = ['text-plantGreen'];
    const inactiveClass = 'text-[#000000]/65';

    // Initialize the first tab as active
    tabs[0].classList.add(...activeClasses);
    tabs[0].querySelector('.tab-indicator').classList.add('border-plantGreen', 'opacity-100');
    document.querySelector('#all').classList.remove('hidden');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const targetContent = document.querySelector(tab.dataset.tabTarget);

            tabContents.forEach(content => content.classList.add('hidden'));
            targetContent.classList.remove('hidden');

            tabs.forEach(tab => {
                tab.classList.remove(...activeClasses);
                tab.classList.add(inactiveClass);
                tab.querySelector('.tab-indicator').classList.remove('border-plantGreen', 'opacity-100');
            });

            tab.classList.add(...activeClasses);
            tab.classList.remove(inactiveClass);
            tab.querySelector('.tab-indicator').classList.add('border-plantGreen', 'opacity-100');
        });
    });

    // Modal functionality
    
});

document.addEventListener('DOMContentLoaded', function() {
    const modalWrapper = document.querySelector('.plant-modal-wrapper');
    const modalBg = document.querySelector('.plant-modal-bg');
    const modal = document.querySelector('.plant-modal');
    const closeBtn = document.getElementById('mobile-modal-close');
    let isDragging = false;
    let startY;
    let currentY;

    // Existing open modal functionality
    document.querySelectorAll('.btn-open-plant').forEach(button => {
        button.addEventListener('click', function() {
            modalWrapper.classList.remove('hidden');
            setTimeout(() => {
                modalBg.classList.remove('opacity-0');
                modal.classList.remove('scale-100');
            }, 10); 
        });
    });

    // Existing close modal functionality
    document.getElementById('btn-close-plant').addEventListener('click', function() {
        modalBg.classList.add('opacity-0');
        modal.classList.add('scale-100');
        setTimeout(() => {
            modalWrapper.classList.add('hidden');
        }, 300);
    });

    // Drag to close functionality
    function onDragStart(e) {
        isDragging = true;
        startY = e.touches ? e.touches[0].clientY : e.clientY;
        modal.style.transition = 'none';
    }

    function onDragMove(e) {
        if (!isDragging) return;

        currentY = e.touches ? e.touches[0].clientY : e.clientY;
        const translateY = currentY - startY;

        if (translateY > 0) {
            modal.style.transform = `translateY(${translateY}px)`;
        }
    }

    function onDragEnd() {
        if (!isDragging) return;

        isDragging = false;
        modal.style.transition = 'transform 0.3s ease-in-out';

        if (currentY - startY > 150) {
            closeModal();
        } else {
            modal.style.transform = `translateY(0)`;
        }
    }

    // Close modal using the existing functionality
    function closeModal() {
        modalBg.classList.add('opacity-0');
        modal.style.transform = 'translateY(100%)';
        setTimeout(() => {
            modalWrapper.classList.add('hidden');
            modal.style.transform = 'scale(1) translateY(0)';
        }, 300);
    }

    // Event listeners for drag actions
    closeBtn.addEventListener('mousedown', onDragStart);
    closeBtn.addEventListener('touchstart', onDragStart);

    window.addEventListener('mousemove', onDragMove);
    window.addEventListener('touchmove', onDragMove);

    window.addEventListener('mouseup', onDragEnd);
    window.addEventListener('touchend', onDragEnd);
});
