<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>
        <link rel="shortcut icon" href="{{ asset('img/etanom-icon.png') }}" type="image/png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figw:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

        
        
        @vite(['resources/css/app.css'])
  
    </head>
   <body class = "bg-white sm:bg-[#C9EFD0]">

        <div class="header z-10 bg-white w-full h-12 fixed flex items-center top-0 drop-shadow-xl max-sm:hidden">
            <img src="{{ asset('img/ETANOM.png') }}" alt="" class = "w-auto h-8 ml-8">
        </div>
        <div class = "verify-content w-full h-screen flex justify-center items-center font-poppins text-lg text-black pt-12">
            <span class = "w-[480px] h-fit bg-white shadow-custom-shadow rounded-lg flex flex-col justify-center items-center px-8 pb-12 pt-14 relative"> 
                <div class = "w-14 h-14 rounded-full bg-[#C9EFD0] absolute -top-6">
                    <img src="{{ asset('img/etanom-icon.png') }}" class ="absolute -top-1" alt="">
                </div>

                <img id="" src="{{ asset('img/auth/send-email.svg') }}" alt="Send Email Icon" class = "w-16">
                <p class = "font-medium mt-2 py-4">Verify your email address</p>

                @if (session('status') == 'verification-link-sent')
                    <div id = "verificationSentMessage" class="mb-4 font-medium text-sm text-green-600 dark:text-green-400 px-12 text-center">
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </div>
                @endif

                <p class = "text-sm text-center w-full px-12">Before getting started, could you verify your email address by <b>clicking on the link we just emailed to you?</b></p>
                <p class = "text-sm text-center w-full py-6">Still can't find the mail?</p>
                
                <form id="resendEmailForm" method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button id="resendButton" type="submit" class="btn-resend-email w-full py-2 px-4 rounded-lg bg-textGreen text-sm text-white font-poppins font-medium text-center hover:bg-hoverGreen max-sm:text-sm">
                        Resend Email
                    </button>
                </form>

                <div id="countdownContainer" class="flex items-center justify-center hidden">
                    <p class="text-sm text-tab">Resend the email in</p>
                    <p id="countdownTimer" class="text-sm font-semibold ml-1">10</p>
                    <img src="{{ asset('img/auth/loading.svg') }}" alt="Loading..." class="w-auto h-8 ml-2">
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="underline text-sm mt-6 text-tab dark:text-plantGreen hover:text-gray-900 dark:hover:text-tab rounded-md focus:outline-none">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </span>

        </div>
        <script>
    document.addEventListener('DOMContentLoaded', function() {
        const resendButton = document.getElementById('resendButton');
        const resendEmailForm = document.getElementById('resendEmailForm');
        const countdownContainer = document.getElementById('countdownContainer');
        const countdownTimer = document.getElementById('countdownTimer');
        const verificationSentMessage = document.getElementById('verificationSentMessage');
        let countdown = 10; // Starting countdown in seconds

        // Start countdown if message is already present in DOM
        if (verificationSentMessage) {
            disableButtonAndStartCountdown();
        }

        resendEmailForm.addEventListener('submit', function(event) {
            // Disable button right after form submission
            resendButton.disabled = true;
        });

        // Function to disable button and start countdown
        function disableButtonAndStartCountdown() {
            countdownContainer.classList.remove('hidden'); // Show countdown
            countdownTimer.textContent = countdown;
            resendButton.disabled = true;


            const interval = setInterval(() => {
                countdown--;
                countdownTimer.textContent = countdown;

                if (countdown <= 0) {
                    clearInterval(interval);
                    countdown = 10; // Reset countdown
                    countdownContainer.classList.add('hidden'); // Hide countdown
                    resendButton.disabled = false; // Re-enable button
                }
            }, 1000); // Update every second
        }
    });
</script>
   </body>




</html>

