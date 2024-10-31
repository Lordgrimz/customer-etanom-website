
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



/// PHONE>BLADE JAVASCRIPT FUNCTIONS
document.addEventListener('DOMContentLoaded', function() {
    const modalWrapper = document.querySelector('.landing-modal-wrapper');
    const modalBg = document.querySelector('.landing-modal-bg');
    const modal = document.querySelector('.landing-modal');

    // Open modal
    document.querySelectorAll('.btn-open-otp').forEach(button => {
        button.addEventListener('click', function() {
            modalWrapper.classList.remove('hidden');
            setTimeout(() => {
                modalBg.classList.remove('opacity-0');
                modal.classList.remove('scale-95');
            }, 10); // Slight delay to allow the addition of classes
        });
    });

    // Close modal
    document.getElementById('btn-close-otp').addEventListener('click', function() {
        modalBg.classList.add('opacity-0');
        modal.classList.add('scale-95');
        setTimeout(() => {
            modalWrapper.classList.add('hidden');
        }, 300); // Match the duration of the transition
    });

    // OTP input auto-focus
    const otpInputs = document.querySelectorAll('.otp-input');
    otpInputs.forEach((input, index) => {
        input.addEventListener('input', () => {
            if (input.value.length === 1 && index < otpInputs.length - 1) {
                otpInputs[index + 1].focus();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && input.value === '' && index > 0) {
                otpInputs[index - 1].focus();
            }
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