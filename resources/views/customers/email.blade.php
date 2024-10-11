@extends('layouts.loginsignup')

@section('second-grid')
        <div class="second-grid flex justify-center items-center pt-8 max-sm:px-12 sm:mx-16 md:mx-24 lg:mx-48 xl:mx-12 2xl:mx-24 pb-12">
            <div class="whitebg bg-white/55 w-[700px] h-fit sm:px-8 sm:py-4 md:px-16 md:py-8 lg:px-16 rounded-lg sm:shadow-lg items-center justify-center">
                <div class="wbg-container w-full h-full flex flex-col items-center">
                    <div class="sign-intro flex flex-col text-center ">
                        <div class = "md:flex-row flex sm:flex-col"> 
                            <h1 class = "max-sm:text-[25px] font-poppins font-medium md:text-4xl text-2xl border-t-4 border-white/0">Welcome to </h1>
                            <img src="{{ asset('img/ETANOM.png') }}" class ="w-auto md:h-10 h-6 md:self-start self-center" alt="">
                        </div>
                        <div class="log-or-sign flex justify-center items-center">
                            <!-- <button class="btn-login font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Login</button> -->
                            <h1 class = "max-sm:text-sm font-poppins text-2xl font-medium mx-2">Sign in to your account</h1>
                            <!-- <a href="/signup"><button class="btn-signup font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Signup</button></a> -->
                        </div>
                       
                        
                    </div>
                    <div class="form flex-col w-full">
                        <form method="POST" action="{{ route('login') }}" class="w-full">
                            @csrf
                            <input type="email" name="email" placeholder="Email Address" class="max-sm:border max-sm:border-[#BCBCBC] max-sm:placeholder:text-sm w-full rounded-lg font-poppins font-normal mt-8 border-0 px-4 focus:outline-none focus:border-tab focus:ring-0" required>
                            @if ($errors->has('email'))
                                <div class="alert alert-danger text-red-500">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif

                            <div class="relative m-0 p-0 rounded-lg bg-white flex items-center justify-center mt-4  ">
                                <input id="password" type="password" name="password" placeholder="Enter Password" class=" max-sm:placeholder:text-[15px] w-full max-sm:border sm:border-none max-sm:border-[#BCBCBC] rounded-lg pl-4 bg-transparent focus:outline-none focus:ring-0 focus:border-tab" required>
                                <div class="pr-4 flex items-center justify-center absolute -right-1">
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
                                <label class="flex items-center font-poppins font-normal text-sm max-sm:hidden">
                                    <input type="checkbox" name="remember" class="mr-2 rounded border-gray-300 text-[#4DA444] focus:outline-none focus:ring-0">
                                    Remember me
                                </label>
                                <a href="{{ route('password.request') }}" class="max-sm:text-xs btn-forgetpassword font-poppins text-sm text-[#4DA444] font-normal hover:text-[#35722f] ml-1">Forget password?</a>
                            </div>
                            <button type = "submit" class="btn-open-otp mt-6 btn-continue w-full p-2 rounded-lg bg-[#4DA444] text-white font-poppins font-semibold text-center
                            hover:bg-[#3d8336] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#35722f] max-sm:text-sm">Continue</button>
                        </form>
                    </div>

                   
                    <div class="flex items-center w-full mt-2 mb-6">
                        <div class="flex-grow border-t border-gray-400/55"></div>
                        <span class="max-sm:text-sm mx-4 text-black font-poppins font-normal">OR</span>
                        <div class="flex-grow border-t border-gray-400/55"></div>
                    </div>
                    <button class="btn-google gap-4 w-full p-2 flex justify-center items-center rounded-lg bg-white text-[#2F2F2F] font-poppins font-font-normal text-center sm:shadow-md max-sm:border max-sm:border-[#BCBCBC] hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                    <img src="{{asset('img/google-logo.svg')}}" alt="">
                    Login with Google</button>
                    <button class="btn-facebook gap-4 flex justify-center items-center mt-4 continue w-full p-2 rounded-lg bg-white text-[#2F2F2F] font-poppins font-font-normal text-center sm:shadow-md max-sm:border max-sm:border-[#BCBCBC] hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                    <img src="{{asset('img/facebook-logo.svg')}}" alt="">

                    Login with Facebook</button>
                    <a href="/login/phone" class="btn-facebook gap-4 flex justify-center items-center mt-4 continue w-full p-2 rounded-lg bg-white text-[#2F2F2F] font-poppins font-normal text-center sm:shadow-md max-sm:border max-sm:border-[#BCBCBC] hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.5559 12.906L16.1009 13.359C16.1009 13.359 15.0179 14.435 12.0629 11.497C9.10788 8.55898 10.1909 7.48298 10.1909 7.48298L10.4769 7.19698C11.1839 6.49498 11.2509 5.36698 10.6339 4.54298L9.37388 2.85998C8.60988 1.83998 7.13488 1.70498 6.25988 2.57498L4.68988 4.13498C4.25688 4.56698 3.96688 5.12498 4.00188 5.74498C4.09188 7.33198 4.80988 10.745 8.81388 14.727C13.0609 18.949 17.0459 19.117 18.6749 18.965C19.1909 18.917 19.6389 18.655 19.9999 18.295L21.4199 16.883C22.3799 15.93 22.1099 14.295 20.8819 13.628L18.9719 12.589C18.1659 12.152 17.1859 12.28 16.5559 12.906Z" fill="#555555"/>
                        </svg>

                        Login with Phone Number
                    </a>

                    <div class="flex justify-center items-center mt-8 gap-1">
                    <h1 class = "max-sm:text-xs text-sm font-poppins font-normal">Don’t have an account yet?</h1>
                    <a href="/signup"><button class="btn-signup text-sm font-poppins text-[#4DA444] font-semibold  hover:text-[#35722f] max-sm:text-xs">Signup</button></a>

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