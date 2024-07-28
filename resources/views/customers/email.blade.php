@extends('layouts.loginsignup')

@section('second-grid')
        <div class="second-grid flex justify-center items-center pt-8 md:px-16 md:py-16 md:mx-32 xl:mx-0">
            <div class="whitebg bg-white/55 w-full h-fit md:px-12 md:py-8 px-4 py-2 lg:px-16 rounded-lg shadow-lg items-center justify-center">
                <div class="wbg-container  w-full h-full flex flex-col items-center">
                    <div class="sign-intro flex flex-col text-center ">
                        <div class = "md:flex-row flex flex-col"> 
                            <h1 class = "font-poppins font-medium md:text-4xl text-2xl border-t-4 border-white/0">Welcome to </h1>
                            <img src="{{ asset('img/ETANOM.png') }}" class ="w-auto md:h-10 h-6 md:self-start self-center" alt="">
                        </div>
                        <div class="log-or-sign flex justify-center items-center">
                            <!-- <button class="btn-login font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Login</button> -->
                            <h1 class = "font-poppins text-2xl font-medium mx-2">Sign in to your account</h1>
                            <!-- <a href="/signup"><button class="btn-signup font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Signup</button></a> -->
                        </div>
                       
                        
                    </div>
                    <div class="form flex-col w-full">
                        <form method="POST" action="{{ route('login') }}" class="w-full">
                            @csrf
                            <input type="email" name="email" placeholder="Email Address" class="w-full rounded-lg font-poppins font-normal mt-8 border-0 px-4" required>
                            @if ($errors->has('email'))
                                <div class="alert alert-danger text-red-500">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif

                            <div class="m-0 p-0 rounded-lg bg-white flex items-center justify-center mt-4">
                                <input id="password" type="password" name="password" placeholder="Enter Password" class="w-full border-none rounded-lg pl-4 bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900" required>
                                <div class="pr-4 flex items-center justify-center">
                                    <button type="button" onclick="togglePasswordVisibility('password', 'eyeIcon')" class="text-gray-500 focus:outline-none">
                                        <img id="eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                    </button>
                                </div>
                            </div>

                            @if ($errors->has('password'))
                                <div class="alert alert-danger text-red-500">
                                    {{ $errors->first('password') }}
                                </div>
                            @endif
                            
                            <div class="flex justify-between items-center w-full mt-1">
                                <label class="flex items-center font-poppins font-normal text-sm">
                                    <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300 text-[#4DA444] focus:outline-white">
                                    Remember me
                                </label>
                                <a href="{{ route('password.request') }}" class="btn-forgetpassword font-poppins text-sm text-[#4DA444] font-normal hover:text-[#35722f]">Forget password?</a>
                            </div>
                            <button type = "submit" class="btn-open-otp mt-6 btn-continue w-full p-2 rounded-lg bg-[#4DA444] text-white font-poppins font-semibold text-center
                            hover:bg-[#3d8336] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#35722f]">Continue</button>
                        </form>
                    </div>

                   
                    <div class="flex items-center w-full my-6">
                        <div class="flex-grow border-t border-gray-400/55"></div>
                        <span class="mx-4 text-black font-poppins font-normal">OR</span>
                        <div class="flex-grow border-t border-gray-400/55"></div>
                    </div>
                    <button class="btn-google gap-4 w-full p-2 flex justify-center items-center rounded-lg bg-white text-[#2F2F2F] font-poppins font-font-normal text-center shadow-md hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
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
                    <button class="btn-facebook gap-4 flex justify-center items-center mt-4 continue w-full p-2 rounded-lg bg-white text-[#2F2F2F] font-poppins font-font-normal text-center shadow-md hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                        <svg width="14" height="20" viewBox="0 0 14 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.4332 3.19311H13.9868V0.135417C13.5462 0.09375 12.0311 0 10.2666 0C2.18758 0 4.38566 6.29006 4.06399 7.21154H0V10.6298H4.06282V19.2308H9.04403V10.6306H12.9425L13.5614 7.21234H9.04287C9.26198 4.94952 8.15595 3.19311 11.4332 3.19311Z" fill="#3B5999"/>
                        </svg>
                    Login with Facebook</button>
                    <a href="/login/phone" class="btn-facebook gap-4 flex justify-center items-center mt-4 continue w-full p-2 rounded-lg bg-white text-[#2F2F2F] font-poppins font-normal text-center shadow-md hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.5559 12.906L16.1009 13.359C16.1009 13.359 15.0179 14.435 12.0629 11.497C9.10788 8.55898 10.1909 7.48298 10.1909 7.48298L10.4769 7.19698C11.1839 6.49498 11.2509 5.36698 10.6339 4.54298L9.37388 2.85998C8.60988 1.83998 7.13488 1.70498 6.25988 2.57498L4.68988 4.13498C4.25688 4.56698 3.96688 5.12498 4.00188 5.74498C4.09188 7.33198 4.80988 10.745 8.81388 14.727C13.0609 18.949 17.0459 19.117 18.6749 18.965C19.1909 18.917 19.6389 18.655 19.9999 18.295L21.4199 16.883C22.3799 15.93 22.1099 14.295 20.8819 13.628L18.9719 12.589C18.1659 12.152 17.1859 12.28 16.5559 12.906Z" fill="#555555"/>
                        </svg>

                        Login with Phone Number
                    </a>

                    <div class="flex justify-center items-center mt-4 gap-1">
                    <h1 class = "text-sm font-poppins font-normal">Don’t have an account yet?</h1>
                    <a href="/signup"><button class="btn-signup text-sm font-poppins text-[#4DA444] font-semibold  hover:text-[#35722f]">Signup</button></a>

                    </div>
                    


                </div>
                
                
            </div>
        </div>     

@endsection

<script>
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
</script>