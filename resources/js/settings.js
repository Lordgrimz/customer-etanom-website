document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.tab');
    const tabContents = document.querySelectorAll('.tab-content');
    const activeClasses = ['text-textGreen'];
    const inactiveClass = 'text-black/65';

    // Function to activate a tab
    function activateTab(tab) {
        const targetContent = document.querySelector(tab.dataset.tabTarget);

        tabContents.forEach(content => content.classList.add('hidden'));
        targetContent.classList.remove('hidden');

        tabs.forEach(tab => {
            tab.classList.remove(...activeClasses);
            tab.classList.add(inactiveClass);
            tab.querySelector('.tab-indicator').classList.remove('border-textGreen', 'opacity-100');
        });

        tab.classList.add(...activeClasses);
        tab.classList.remove(inactiveClass);
        tab.querySelector('.tab-indicator').classList.add('border-textGreen', 'opacity-100');
    }

    // Get the tab parameter from the URL
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');

    // Initialize tabs based on the URL parameter or default to the first tab
    if (tabParam) {
        const targetTab = document.querySelector(`.tab[data-tab-target="#${tabParam}"]`);
        if (targetTab) {
            activateTab(targetTab);
        }
    } else {
        activateTab(tabs[0]); // Default to the first tab if no tab parameter is provided
    }

    // Add click event listeners to all tabs
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            activateTab(tab);
        });
    });
});


    function togglePasswordVisibility(passwordId, eyeIconId) {
        var passwordInput = document.getElementById(passwordId);
        var eyeIcon = document.getElementById(eyeIconId);
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.src = "{{ asset('img/eye-off.svg') }}"; // Assuming you have an eye-off icon
        } else {
            passwordInput.type = 'password';
            eyeIcon.src = "{{ asset('img/eye-open.svg') }}";
        }
    }

