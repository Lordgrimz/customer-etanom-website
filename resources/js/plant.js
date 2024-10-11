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
            const treeId = this.getAttribute('data-tree-id');
            const treeName = this.getAttribute('data-tree-name');
            const treeSpecies = this.getAttribute('data-tree-species');
            const treePrice = this.getAttribute('data-tree-price');
            const treeImageUrl = this.getAttribute('data-tree-image-url');

            const modalTreeName = modalWrapper.querySelector('#modal-tree');
            const modalTreeSpecies = modalWrapper.querySelector('#modal-tree-species');
            const modalTreePrice = modalWrapper.querySelector('#modal-tree-price');
            const modalTreeImage = modalWrapper.querySelector('.plant-order img');
            const modalTreePriceDisplay = modalWrapper.querySelector('#modal-tree-price-display');
            
            document.querySelector('.btn-plant-purchase').setAttribute('href', `/plant/purchase/${treeId}`);

            modalTreeName.textContent = treeName;
            modalTreeSpecies.textContent = treeSpecies;
            modalTreePrice.textContent = treePrice;
            modalTreePriceDisplay.textContent = "Php" + " " + treePrice;
            modalTreeImage.setAttribute('src', treeImageUrl);

            const minusButton = document.querySelector('.minus-plant');
            const plusButton = document.querySelector('.plus-plant');
            const quantityDisplay = document.querySelector('.plant-quantity');
            const plantQuantityDisplay = document.querySelector('.plant-quantity-display');
            const totalPrice = document.querySelector('#total-tree-price');
        
            // Set the initial value of quantity
            let quantity = 1;
            quantityDisplay.textContent = quantity;
            plantQuantityDisplay.textContent = quantity;
            totalPrice.textContent = "Php" + " " + quantity * treePrice;
            // Add click event listener to the minus button
            minusButton.addEventListener('click', function() {
                if (quantity > 1) { // Make sure quantity doesn't go below 1
                    quantity--;
                    quantityDisplay.textContent = quantity;
                    plantQuantityDisplay.textContent = quantity;
                    totalPrice.textContent = "Php" + " " + quantity * treePrice;
                }
            });
        
            // Add click event listener to the plus button
            plusButton.addEventListener('click', function() {
                quantity++;
                quantityDisplay.textContent = quantity;
                plantQuantityDisplay.textContent = quantity;
                totalPrice.textContent = "Php" + " " + quantity * treePrice;
        
            });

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
