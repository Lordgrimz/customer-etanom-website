@extends('layouts.loginsignup')

@section('second-grid')
        <div class="second-grid flex h-fit justify-center align-center px-16 py-14">
            <div class="whitebg bg-white/55 w-full h-full px-16 py-8 rounded-lg drop-shadow-md">
                <div class="wbg-container  w-full h-full flex flex-col items-center">
                    <div class="sign-intro flex flex-col text-center ">
                        <!-- <div class="log-or-sign flex justify-center">
                            <button class="btn-login font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Login</button>
                            <h1 class = "font-poppins text-2xl font-medium mx-2">or</h1>
                            <a href="/signup"><button class="btn-signup font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Signup</button></a>
                        </div> -->
                       
                        <div class = "flex"> 
                            <h1 class = "font-poppins font-medium text-3xl border-t-8 border-white/0">Signup to </h1>
                            <img src="{{ asset('img/ETANOM.png') }}" class ="w-auto h-10 self-start" alt="">
                        </div>
                        <div class="log-or-sign flex justify-center items-center">
                            <!-- <button class="btn-login font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Login</button> -->
                            <h1 class = "font-poppins text-2xl font-medium mx-2">Create an account</h1>
                            <!-- <a href="/signup"><button class="btn-signup font-poppins text-2xl text-[#4DA444] font-semibold  hover:text-[#35722f]">Signup</button></a> -->
                        </div>
                    </div>
                    <div class="form flex-col w-full mt-6">
                        <form class="">
                            <label class = "font-poppins text-xs ml-2" for="phone-number">Phone Number</label>
                            <input id="phone-number" type="text" placeholder="Enter Phone Number" class="w-full rounded-lg text-base focus:outline-none focus:ring-0 pl-4 font-poppins font-normal border-0">
                        </form>
                        <form class="">
                            <label class = "font-poppins text-xs ml-2" for="first-name">First Name</label>
                            <input id = "first-name"type="text" placeholder="Enter First Name" class="w-full rounded-lg text-base focus:outline-none focus:ring-0 pl-4 font-poppins font-normal border-0">
                        </form>
                        <form class="">
                            <label class = "font-poppins text-xs ml-2 " for="last-name">Last Name</label>
                            <input id = "last-name"type="text" placeholder="Enter Last Name" class="w-full rounded-lg text-base focus:outline-none focus:ring-0 pl-4 font-poppins font-normal border-0">
                        </form> 
                        <form class="">
                            <label class = "font-poppins text-xs ml-2" for="email">Email</label>
                            <input id = "email"type="text" placeholder="Enter Email Address" class="w-full rounded-lg text-base focus:outline-none focus:ring-0 pl-4 font-poppins font-normal mb- border-0">
                        </form>  

                        <label class = "font-poppins text-xs ml-2" for="current-password">Current Password</label>
                        <form class="rounded-lg bg-white flex items-center justify-center">
                            <input id="current-password" type="password" placeholder="Enter Password" class="w-full border-none rounded-lg pl-4 bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                            <div class="pr-4 flex items-center justify-center">
                                <button type="button" onclick="togglePasswordVisibility('current-password', 'current-eyeIcon')" class="text-gray-500 focus:outline-none">
                                    <img id="current-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                </button>
                            </div>
                        </form>

                        <label class = "font-poppins text-xs ml-2" for="confirm-password">Confirm Password</label>
                        <form class="rounded-lg bg-white flex items-center justify-center">
                            <input id="confirm-password" type="password" placeholder="Confirm Password" class="w-full border-none rounded-lg pl-4 bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                            <div class="pr-4 flex items-center justify-center">
                                <button type="button" onclick="togglePasswordVisibility('confirm-password', 'confirm-eyeIcon')" class="text-gray-500 focus:outline-none">
                                    <img id="confirm-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="upload-image col-span-full w-11/12 mt-6">
                        <label for="cover-photo" class="block text-sm font-normal font-poppins leading-6 text-gray-900 ml-2">* Valid ID</label>
                        <div class="flex justify-center rounded-lg border-4 border-white bg-white/45 px-6 py-10">
                            <div class="text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
                            </svg>
                            <div class="mt-4 flex text-sm leading-6 text-gray-600">
                                <label for="file-upload" class="relative cursor-pointer font-semibold text-[#4DA444] focus-within:outline-none focus-within:ring-2 focus-within:ring-[#35722f] focus-within:ring-offset-2 hover:text-[#35722f]">
                                <span>Click to Upload,</span>
                                <input id="file-upload" name="file-upload" type="file" class="sr-only">
                                </label>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            </div>
                        </div>
                        <label for="cover-photo" class="block text-sm font-normal font-poppins leading-6 text-gray-900 ml-2">* Required</label>
                    </div>
                    
                    <!-- <div class="flex justify-between items-center w-full mt-4">
                        <label class="flex items-center font-poppins font-normal text-sm">
                            <input type="checkbox" class="mr-2 rounded border-gray-300 text-[#4DA444] focus:outline-white">
                            Remember me
                        </label>
                        <a href="/forget"><button class="btn-forgetpassword font-poppins text-sm text-[#4DA444] font-normal hover:text-[#35722f]">Forget password?</button></a>
                    </div> -->
                    <a href="/dashboard" class = "w-full">
                    <button class="mt-4 btn-continue w-full p-2 rounded-lg bg-[#4DA444] text-white font-poppins font-semibold text-center
                    hover:bg-[#3d8336] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#35722f]">Continue</button>
                    </a>

                    <div class="flex justify-center items-center mt-4 gap-1">
                    <h1 class = "text-sm font-poppins font-normal">Already have an account?</h1>
                    <a href="/login/phone"><button class="btn-signup text-sm font-poppins text-[#4DA444] font-semibold  hover:text-[#35722f]">Sign in</button></a>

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
            eyeIcon.src = '{{ asset('img/eye-off.svg') }}'; // Assuming you have an eye-off icon
        } else {
            passwordInput.type = 'password';
            eyeIcon.src = '{{ asset('img/eye-open.svg') }}';
        }
    }
</script>