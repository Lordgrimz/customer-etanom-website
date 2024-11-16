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



document.addEventListener('DOMContentLoaded', function () {
    // const phData = window.phData;
    console.log(phData);
    const selectProvince = document.getElementById('province');
    const selectMunicipality = document.getElementById('municipality');
    const selectBarangay = document.getElementById('barangay');
    

    function resetDropdown(dropdown) {
        dropdown.innerHTML = '<option value="">Select an option</option>';
    }

    selectProvince.addEventListener('change', function(){
        const selectedProvince = selectProvince.value;
        console.log(selectedProvince)
        
        resetDropdown(selectMunicipality);
        resetDropdown(selectBarangay);

        let foundProvince = null;
            for (const regionData of Object.values(phData)) {
                if (regionData.province_list[selectedProvince]) {
                    foundProvince = regionData.province_list[selectedProvince];
                    break;
                }
            }
        
        if (foundProvince){
            const municipalities = foundProvince.municipality_list;
            for (const municipalityName in municipalities) {
                const option = document.createElement('option');
                option.value = municipalityName;
                option.textContent = municipalityName;
                selectMunicipality.appendChild(option);
            }
        }
    });

    selectMunicipality.addEventListener('change', function (){
        const selectedMunicipality = selectMunicipality.value;
        const selectedProvince = selectProvince.value;

        console.log(selectedMunicipality);
        // console.log(foundProvince);

        let foundProvince = null;
            for (const regionData of Object.values(phData)) {
                if (regionData.province_list[selectedProvince]) {
                    foundProvince = regionData.province_list[selectedProvince];
                    break;
                }
            }
        // console.log(foundProvince.municipality_list[selectedMunicipality])
        if (foundProvince && foundProvince.municipality_list[selectedMunicipality]){
            const barangays = foundProvince.municipality_list[selectedMunicipality].barangay_list;
            barangays.forEach(function(barangay){
                const option = document.createElement ('option');
                option.value = barangay;
                option.textContent = barangay;
                selectBarangay.appendChild(option);
            });
        }
        
    });
});