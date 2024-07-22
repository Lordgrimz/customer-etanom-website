@extends('layouts.welcomecustomer')

@section('second-grid')
        <div class="second-grid flex justify-center items-center pt-8 md:px-16 md:py-16 md:mx-32 xl:mx-0">
            <div class="whitebg bg-white/55 w-full h-fit md:px-12 md:py-8 px-4 py-2 lg:px-16 rounded-lg shadow-lg items-center justify-center">
                <div class="wbg-container  w-full h-full flex flex-col items-center">
                    <div class="sign-intro flex flex-col text-center ">
                        <div class="log-or-sign flex justify-center">
                            <button class="btn-login font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Login</button>
                            <h1 class = "font-poppins text-2xl font-medium mx-2">or</h1>
                            <a href="/signup"><button class="btn-signup font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Signup</button></a>
                        </div>
                       
                        <div class = "md:flex-row flex flex-col"> 
                            <h1 class = "font-poppins font-medium md:text-4xl text-2xl border-t-4 border-white/0">Welcome to </h1>
                            <img src="{{ asset('img/ETANOM.png') }}" class ="w-auto md:h-10 h-6 md:self-start self-center" alt="">
                        </div>
                    </div>
                    <div class="form flex-col w-full">
                        <form class="">
                            <input type="text" placeholder="Philippines (+63)" class="w-full rounded-lg font-poppins font-normal mt-8 mb-4 border-0">
                        </form>
                        <form class="">
                            <input type="text" placeholder="Phone Number" class="w-full rounded-lg font-poppins font-normal border-0">
                        </form> 
                        <h1 class = "text-sm font-poppins font-normal ml-1 mt-1">We’ll text you a One-Time Password (OTP) to confirm your number.</h1>
                    </div>
                    <button class="btn-open-otp mt-6 btn-continue w-full p-2 rounded-lg bg-[#4DA444] text-white font-poppins font-semibold text-center
                    hover:bg-[#3d8336] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#35722f]">Continue</button>
                    <div class="flex items-center w-full my-6">
                        <div class="flex-grow border-t border-gray-400/55"></div>
                        <span class="mx-4 text-black font-poppins font-normal">OR</span>
                        <div class="flex-grow border-t border-gray-400/55"></div>
                    </div>
                    <button class="btn-google w-full p-2 rounded-lg bg-white text-[#2F2F2F] font-poppins font-font-normal text-center shadow-md hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">Login with Google</button>
                    <button class="btn-facebook flex justify-center items-center mt-4 continue w-full p-2 rounded-lg bg-white text-[#2F2F2F] font-poppins font-font-normal text-center shadow-md hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55"><img src="{{ asset('') }}" class = "h-4 w-auto"alt="">Login with Facebook</button>
                </div>
                
                
            </div>
        </div>     
        
    <div class="landing-modal-wrapper fixed z-10 inset-0 hidden">
        <div class="landing-modal-bg flex flex-col items-center justify-center min-h-screen bg-gray-500/75 transition-opacity duration-300 ease-in-out opacity-0">
            <div class="landing-modal font-poppins flex flex-col bg-white w-[30%] h-fit pb-10 pt-6 px-12 rounded-lg relative transform scale-95 transition-transform duration-300 ease-in-out">
                <h1 class = "text-2xl text-[#2F2F2F] font-medium self-center mb-4">Enter OTP</h1>
                <div class="otp-pin-field flex gap-3">
                    <input type="text" maxlength="1" placeholder = "1" class = "place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl placeholder:text-[#2F2F2F] w-[50px] h-[59px] rounded-lg border-2 border-[#4DA444]">
                    <input type="text" maxlength="1" placeholder = "2" class = "place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl placeholder:text-[#2F2F2F] w-[50px] h-[59px] rounded-lg border-2 border-[#4DA444]">
                    <input type="text" maxlength="1" placeholder = "3" class = "place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl placeholder:text-[#2F2F2F] w-[50px] h-[59px] rounded-lg border-2 border-[#4DA444]">
                    <input type="text" maxlength="1" placeholder = "4" class = "place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl placeholder:text-[#2F2F2F] w-[50px] h-[59px] rounded-lg border-2 border-[#4DA444]">
                    <input type="text" maxlength="1" placeholder = "5" class = "place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl placeholder:text-[#2F2F2F] w-[50px] h-[59px] rounded-lg border-2 border-[#4DA444]">
                    <input type="text" maxlength="1" placeholder = "6" class = "place-items-center placeholder:text-2xl p-0 placeholder:font-bold text-center text-2xl placeholder:text-[#2F2F2F] w-[50px] h-[59px] rounded-lg border-2 border-[#4DA444]">
                </div>
                <div class="flex font-poppins my-4">
                    <h1 class="text-[15px] text-[#2F2F2F] font-normal space mr-1">Resend </h1>
                    <h1 class="text-[15px] text-[#9C9C9C] font-normal">OTP in 1:00</h1>
                </div>
                <button id = "btn-close-otp" class="btn-continue w-full p-2 rounded-lg bg-[#4DA444] text-white font-poppins font-semibold text-center
                hover:bg-[#3d8336] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#35722f] ">Continue</button>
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
    });
</script>
@endsection