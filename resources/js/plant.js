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
    const modalWrapper = document.querySelector('.plant-modal-wrapper');
    const modalBg = document.querySelector('.plant-modal-bg');
    const modal = document.querySelector('.plant-modal');

    // Open modal
    document.querySelectorAll('.btn-open-plant').forEach(button => {
        button.addEventListener('click', function() {
            modalWrapper.classList.remove('hidden');
            setTimeout(() => {
                modalBg.classList.remove('opacity-0');
                modal.classList.remove('scale-95');
            }, 10); // Slight delay to allow the addition of classes
        });
    });

    // Close modal
    document.getElementById('btn-close-plant').addEventListener('click', function() {
        modalBg.classList.add('opacity-0');
        modal.classList.add('scale-95');
        setTimeout(() => {
            modalWrapper.classList.add('hidden');
        }, 300); // Match the duration of the transition
    });
});
