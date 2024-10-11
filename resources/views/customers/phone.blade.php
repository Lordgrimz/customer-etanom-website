@extends('layouts.loginsignup')

@section('second-grid')
        <div class="second-grid flex justify-center items-center pt-8 max-sm:px-12 sm:mx-16 md:mx-12 lg:mx-12 xl:mx-12 2xl:mx-24 pb-12">
            <div class="whitebg sm:bg-white/55 w-[700px] h-fit sm:px-8 sm:py-4 md:px-16 md:py-8 lg:px-16 rounded-lg sm:shadow-lg items-center justify-center">
                <div class="wbg-container  w-full h-full flex flex-col items-center">
                    <div class="sign-intro flex flex-col text-center ">
                        <div class = "md:flex-row flex sm:flex-col"> 
                            <h1 class = "max-sm:text-[25px] font-poppins font-medium md:text-4xl text-2xl border-t-4 border-white/0">Welcome to </h1>
                            <img src="{{ asset('img/ETANOM.png') }}" class ="w-auto md:h-10 h-6 md:self-start self-center" alt="">
                        </div>
                        <div class="log-or-sign flex justify-center items-center">
                            <!-- <button class="btn-login font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Login</button> -->
                            <h1 class = "max-sm:text-sm font-poppins sm:text-2xl font-medium mx-2">Sign in to your account</h1>
                            <!-- <a href="/signup"><button class="btn-signup font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Signup</button></a> -->
                        </div>
                       
                        
                    </div>
                    <div class="form flex-col w-full">
                        <form class="">
                            <input type="text" placeholder="Philippines (+63)" class="max-sm:border max-sm:border-[#BCBCBC] max-sm:placeholder:text-sm placeholder:text-black w-full pointer-events-none rounded-lg font-poppins font-normal mt-8 mb-4 border-0 pl-[71px] pr-4 sm:border-none focus:border-none focus:ring-0" style="background-image: url('/img/fil-flag.svg'); background-repeat: no-repeat; background-position: 15px center;" readonly>
                        </form>
                        <form class="">
                            <input type="text" placeholder="Phone Number" class="w-full max-sm:border max-sm:border-[#BCBCBC] max-sm:placeholder:text-sm rounded-lg font-poppins font-normal border-0 px-4">
                        </form> 
                        <h1 class = "text-[9px] sm:text-sm font-poppins font-normal ml-1 mt-1">We’ll text you a One-Time Password (OTP) to confirm your number.</h1>
                    </div>
                    <button class="btn-open-otp max-sm:text-sm mt-6 btn-continue w-full p-2 rounded-lg bg-[#4DA444] text-white font-poppins font-semibold text-center
                    hover:bg-[#3d8336] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#35722f]">Continue</button>
                    <div class="flex items-center w-full my-6">
                        <div class="flex-grow border-t border-gray-400/55"></div>
                        <span class="max-sm:text-sm mx-4 text-black font-poppins font-normal">OR</span>
                        <div class="flex-grow border-t border-gray-400/55"></div>
                    </div>
                    <button class="btn-google max-sm:border max-sm:border-[#BCBCBC] gap-4 w-full p-2 flex justify-center items-center rounded-lg bg-white text-[#2F2F2F] font-poppins font-font-normal text-center sm:shadow-md hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g clip-path="url(#clip0_1350_342)">
                    <path d="M5.31891 14.5027L4.4835 17.6213L1.43011 17.6859C0.517594 15.9934 0 14.057 0 11.9992C0 10.0093 0.483938 8.13277 1.34175 6.48047H1.34241L4.06078 6.97884L5.25159 9.68091C5.00236 10.4075 4.86652 11.1875 4.86652 11.9992C4.86661 12.88 5.02617 13.724 5.31891 14.5027Z" fill="#FBBB00"/>
                    <path d="M23.7902 9.75732C23.928 10.4832 23.9999 11.2329 23.9999 11.9991C23.9999 12.8582 23.9095 13.6962 23.7375 14.5046C23.1533 17.2554 21.6269 19.6573 19.5124 21.3571L19.5118 21.3565L16.0878 21.1817L15.6032 18.1567C17.0063 17.3338 18.1028 16.0461 18.6804 14.5046H12.2637V9.75732H18.774H23.7902Z" fill="#518EF8"/>
                    <path d="M19.5124 21.3563L19.5131 21.3569C17.4566 23.0099 14.8443 23.9989 12.0006 23.9989C7.43066 23.9989 3.45749 21.4446 1.43066 17.6857L5.31946 14.5024C6.33285 17.207 8.94187 19.1323 12.0006 19.1323C13.3153 19.1323 14.5469 18.7769 15.6038 18.1565L19.5124 21.3563Z" fill="#28B446"/>
                    <path d="M19.6596 2.76165L15.7721 5.94427C14.6783 5.26056 13.3853 4.86559 12 4.86559C8.87213 4.86559 6.21431 6.8792 5.25169 9.68077L1.34245 6.48034H1.3418C3.33895 2.62979 7.36224 -0.000976562 12 -0.000976562C14.9117 -0.000976562 17.5814 1.03618 19.6596 2.76165Z" fill="#F14336"/>
                    </g>
                    <defs>
                    <clipPath id="clip0_1350_342">
                    <rect y="-0.000976562" width="24" height="24" rx="8" fill="white"/>
                    </clipPath>
                    </defs>
                    </svg>
                    Login with Google</button>
                    <button class="btn-facebook gap-4 flex justify-center items-center mt-4 continue w-full p-2 rounded-lg bg-white text-[#2F2F2F] font-poppins font-font-normal text-center max-sm:border max-sm:border-[#BCBCBC] sm:shadow-md hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                        <svg width="14" height="20" viewBox="0 0 14 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.4332 3.19311H13.9868V0.135417C13.5462 0.09375 12.0311 0 10.2666 0C2.18758 0 4.38566 6.29006 4.06399 7.21154H0V10.6298H4.06282V19.2308H9.04403V10.6306H12.9425L13.5614 7.21234H9.04287C9.26198 4.94952 8.15595 3.19311 11.4332 3.19311Z" fill="#3B5999"/>
                        </svg>
                    Login with Facebook</button>
                    <a href="/login/email" class="btn-facebook gap-4 flex justify-center items-center mt-4 continue w-full p-2 rounded-lg bg-white text-[#2F2F2F] font-poppins font-normal text-center max-sm:border max-sm:border-[#BCBCBC] sm:shadow-md hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22 6C22 4.9 21.1 4 20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6ZM20 6L12 11L4 6H20ZM20 18H4V8L12 13L20 8V18Z" fill="#555555"/>
                        </svg>
                        Login with Email
                    </a>

                    <div class="flex justify-center items-center mt-8 gap-1">
                    <h1 class = "text-xs sm:text-sm font-poppins font-normal">Don’t have an account yet?</h1>
                    <a href="/signup" class="btn-signup text-xs sm:text-sm font-poppins text-[#4DA444] font-semibold  hover:text-[#35722f]">Signup</a>
                    </div>
                    


                </div>
                
                
            </div>
        </div>     
        
        <div class="landing-modal-wrapper fixed z-10 inset-0 hidden">
            <div class="landing-modal-bg flex flex-col items-center justify-center min-h-screen bg-gray-500/75 transition-opacity duration-300 ease-in-out opacity-0">
                <div class="landing-modal font-poppins flex flex-col bg-white max-sm:px-6 w-[80%] sm:w-[55%] md:w-[48%] lg:w-[38%] xl:w-[33%] 2xl:w-[25%] h-fit pb-10 pt-6 sm:px-12 rounded-lg relative transform scale-95 transition-transform duration-300 ease-in-out">
                    <h1 class="text-2xl text-[#2F2F2F] font-medium self-center mb-4">Enter OTP</h1>
                    <div class="otp-pin-field flex gap-3 justify-center items-center">
                        <input type="text" maxlength="1" class="otp-input place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl text-[#2F2F2F] w-full h-[59px] rounded-lg border-2 border-[#4DA444] focus:border-plantGreen focus:outline-none focus:ring-0">
                        <input type="text" maxlength="1" class="otp-input place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl text-[#2F2F2F] w-full h-[59px] rounded-lg border-2 border-[#4DA444] focus:border-plantGreen focus:outline-none focus:ring-0">
                        <input type="text" maxlength="1" class="otp-input place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl text-[#2F2F2F] w-full h-[59px] rounded-lg border-2 border-[#4DA444] focus:border-plantGreen focus:outline-none focus:ring-0">
                        <input type="text" maxlength="1" class="otp-input place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl text-[#2F2F2F] w-full h-[59px] rounded-lg border-2 border-[#4DA444] focus:border-plantGreen focus:outline-none focus:ring-0">
                        <input type="text" maxlength="1" class="otp-input place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl text-[#2F2F2F] w-full h-[59px] rounded-lg border-2 border-[#4DA444] focus:border-plantGreen focus:outline-none focus:ring-0">
                        <input type="text" maxlength="1" class="otp-input place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl text-[#2F2F2F] w-full h-[59px] rounded-lg border-2 border-[#4DA444] focus:border-plantGreen focus:outline-none focus:ring-0">
                    </div>
                    <div class="flex font-poppins my-4">
                        <h1 class="text-[15px] text-[#2F2F2F] font-normal space mr-1">Resend </h1>
                        <h1 class="text-[15px] text-[#9C9C9C] font-normal">OTP in 1:00</h1>
                    </div>
                    <a href="/dashboard" id="btn-close-otp" class="btn-continue w-full p-2 rounded-lg bg-[#4DA444] text-white font-poppins font-semibold text-center hover:bg-[#3d8336] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#35722f]">Continue</a>
                </div>
            </div>
        </div>

<script>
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
</script>
@endsection