@extends('layouts.login-signup')

@section('second-grid')
        <div class="second-grid flex h-fit justify-center items-center max-sm:px-12 sm:mx-16 md:mx-24 lg:mx-48 xl:mx-12 2xl:mx-24 sm:pt-12 pb-12">
            <div class="whitebg bg-white/55 w-[650px] h-full sm:px-16 py-8 rounded-lg sm:drop-shadow-md items-center justify-center">
                <div class="wbg-container w-full h-full flex flex-col items-center">
                    <div class="sign-intro flex flex-col text-center">
                        <div class="flex">
                            <h1 class="max-sm:text-[25px] font-poppins font-medium text-4xl border-t-4 border-white/0">Signup to</h1>
                            <img src="{{ asset('img/ETANOM.png') }}" class="w-auto sm:h-10 h-6 md:self-start self-center" alt="">
                        </div>
                        <div class="log-or-sign flex justify-center items-center">
                            <h1 class="font-poppins text-sm sm:text-2xl font-medium mx-2">Create an account</h1>
                        </div>
                    </div>

                    <div class="form w-full mt-6">
                    <!-- @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif -->
                        <form action="{{route('customer.signup')}}" method="POST" enctype="multipart/form-data" class="flex flex-col items-center w-full gap-1">
                            @csrf
                            @method('POST')
                            <div class="w-full mb-4">
                                <label class="hidden sm:block font-poppins text-xs ml-2" for="phone-number">Phone Number</label>
                                <div class = "flag-number flex w-full h-full max-sm:border sm:bg-white border-[#828282] rounded-lg items-center ">
                                    <div class="flex h-full w-fit  pl-12 pr-1" style="background-image: url('/img/fil-flag.svg'); background-repeat: no-repeat; background-position: 15px center; background-size: auto 13px;">
                                        <div class = "cursor-pointer flex font-poppins text-sm font-normal w-full h-full items-center justify-around">
                                            <h1 class="sm:text-base">(+63)</h1>
                                            <svg class = "mx-2" width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                             <path d="M3.72561 5.52235C3.75619 5.56676 3.79711 5.60308 3.84484 5.62816C3.89258 5.65325 3.94569 5.66636 3.99961 5.66636C4.05354 5.66636 4.10665 5.65325 4.15438 5.62816C4.20211 5.60308 4.24303 5.56676 4.27361 5.52235L7.27361 1.18902C7.30834 1.13903 7.3287 1.08049 7.33249 1.01975C7.33628 0.959009 7.32335 0.89839 7.29511 0.84448C7.26686 0.790571 7.22439 0.745432 7.17229 0.713968C7.1202 0.682505 7.06047 0.66592 6.99961 0.666016H0.999613C0.938894 0.666267 0.879392 0.683065 0.827506 0.714604C0.77562 0.746142 0.733314 0.791229 0.705136 0.845014C0.676958 0.898799 0.663974 0.959248 0.667582 1.01986C0.67119 1.08047 0.691253 1.13895 0.725613 1.18902L3.72561 5.52235Z" fill="black"/>
                                            </svg>
                                        </div>
                                    </div>
                                <input id="phone-number" name="phone_number" type="text" placeholder="e.g. 9123456789" maxlength="12" pattern="9\d{2} \d{3} \d{4}" title="Example: 906 163 9102." class=" w-full sm:border-l sm:rounded-l-none sm:rounded-lg max-sm:border-l max-sm:border-[#828282] max-sm:text-sm max-sm:placeholder:text-sm focus:ring-2 focus:ring-textGreen focus:border-tab pl-4 font-poppins font-normal border-0 rounded-r-lg" required>
                                </div>
                                @error('phone_number')
                                    <div class="alert alert-danger text-sm font-normal font-poppins text-red-500">{{ $message }}</div>
                                @enderror
                                
                            </div>
                            <div class = "w-full mb-4 flex justify-between items-center gap-4">
                            <div class="w-full">
                                <label class="font-poppins hidden sm:block text-xs ml-2" for="first-name">First Name</label>
                                <input id="first-name" name="first_name" type="text" placeholder="e.g. John Mark" class="w-full rounded-lg max-sm:border max-sm:border-[#828282] max-sm:text-sm max-sm:placeholder:text-sm focus:outline-none focus:ring-2 focus:ring-textGreen pl-4 font-poppins font-normal border-0" required>
                            </div>

                            <div class="w-full">
                                <label class="font-poppins hidden sm:block text-xs ml-2" for="last-name">Last Name</label>
                                <input id="last-name" name="last_name" type="text" placeholder="e.g. Dela Cruz" class="w-full rounded-lg max-sm:border max-sm:border-[#828282] max-sm:text-sm max-sm:placeholder:text-sm focus:outline-none focus:ring-2 focus:ring-textGreen pl-4 font-poppins font-normal border-0" required>
                            </div>
                            </div>
                            

                            <div class="w-full mb-4">
                                <label class="font-poppins hidden sm:block text-xs ml-2" for="email">Email</label>
                                <input id="email" name="email" type="email" placeholder="e.g. example@email.com" title="Please enter a valid email address." class="w-full rounded-lg max-sm:border max-sm:border-[#828282] max-sm:text-sm max-sm:placeholder:text-sm focus:outline-none focus:ring-2 focus:ring-textGreen pl-4 font-poppins font-normal border-0" required>
                                @error('email')
                                    <div class="alert alert-danger text-sm font-normal font-poppins text-red-500">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="w-full mb-4">
                                <label class="font-poppins hidden sm:block text-xs ml-2" for="password">Password</label>
                                <div class="flex items-center bg-white rounded-lg relative">
                                    <input id="password" name="password" type="password" placeholder="Enter password" class="w-full border border-[#828282] sm:border-none max-sm:text-[15px] max-sm:placeholder:text-[15px] py-1.5 rounded-lg pl-4 bg-transparent focus:outline-none focus:ring-2 focus:ring-textGreen focus:border-black/50 placeholder-gray-500" required>
                                    <button type="button" onclick="togglePasswordVisibility('password', 'password-eyeIcon')" class="text-gray-500 focus:outline-none absolute right-0 pr-3">
                                        <img id="password-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="" class = "h-5">
                                    </button>
                                </div>
                            </div>

                            <div class="w-full mb-4 sm:mb-8">
                                <label class="font-poppins hidden sm:block text-xs ml-2" for="confirm-password">Confirm Password</label>
                                <div class="flex items-center bg-white rounded-lg relative">
                                    <input id="confirm-password" name="password_confirmation" type="password" placeholder="Confirm password" class="w-full border-[#828282] sm:border-none max-sm:text-[15px] max-sm:placeholder:text-[15px] py-1.5 rounded-lg pl-4 bg-transparent focus:outline-none focus:ring-2 focus:ring-textGreen focus:border-black/50 placeholder-gray-500" required>
                                    <button type="button" onclick="togglePasswordVisibility('confirm-password', 'confirm-eyeIcon')" class="text-gray-500 focus:outline-none pr-3 absolute right-0">
                                        <img id="confirm-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="" class = "h-5">
                                    </button>
                                </div>
                                @error('password')
                                    <div class="alert alert-danger text-sm font-normal font-poppins text-red-500">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- <div class="upload-image w-full sm:w-[85%] mb-4">
                                <label for="file-upload" class="block text-sm font-normal font-poppins leading-6 text-gray-900 ml-2">Valid ID</label>
                                <div class="flex justify-center rounded-lg border-2 border-gray-500 border-dashed bg-white/45 px-6 py-10">
                                    <div class="text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-300" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
                                        </svg>
                                        <div class="mt-4 flex text-sm leading-6 text-gray-600">
                                            <label for="file-upload" class="relative cursor-pointer font-semibold text-textGreen focus-within:outline-none focus-within:ring-2 focus-within:ring-[#35722f] focus-within:ring-offset-2 hover:text-[#35722f]">
                                                <span>Click to Upload,</span>
                                                <input id="file-upload" name="valid_id" type="file" class="sr-only">
                                            </label>
                                            <p class="pl-1">or drag and drop</p>
                                        </div>
                                    </div>
                                </div>
                                <label for="cover-photo" class="block text-sm font-normal font-poppins leading-6 text-gray-500 ml-2">* Required</label>
                            </div> -->

                            <button type="submit" class="max-sm:text-sm sm:mt-4 btn-continue w-[100%] p-2 rounded-lg bg-textGreen text-white font-poppins font-semibold text-center hover:bg-hoverGreen focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#35722f]">Sign up</button>
                        </form>

                    </div>

                    <div class="flex flex-col items-center justify-center sm:hidden w-full gap-2">
                        <div class="flex items-center w-full mt-2">
                            <div class="flex-grow border-t border-gray-400/55"></div>
                            <span class="max-sm:text-sm mx-4 text-gray-500 font-poppins font-normal">or continue with</span>
                            <div class="flex-grow border-t border-gray-400/55"></div>
                        </div>
                        <div class="flex items-center justify-center">
                            <button class="btn-google w-full p-2 flex justify-center items-center rounded-lg bg-white text-loginText font-poppins font-font-normal text-center sm:shadow-md max-sm:border-none max-sm:border-[#BCBCBC] hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                            <img src="{{asset('img/google-logo.svg')}}" alt="">
                            </button>
                            <button class="btn-facebook flex justify-center items-center continue w-full p-2 rounded-lg bg-white text-loginText font-poppins font-font-normal text-center sm:shadow-md max-sm:border-none max-sm:border-[#BCBCBC] hover:bg-[#cccccc]/30 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#e5e5e5]/55">
                            <img src="{{asset('img/facebook-logo.svg')}}" alt="">
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-center items-center gap-1 max-sm:mt-4">
                        <h1 class="text-xs sm:text-sm font-poppins font-normal">Already have an account?</h1>
                        <a href="/login/phone"><button class="btn-signup text-xs sm:text-sm font-poppins text-textGreen font-semibold hover:text-[#35722f]">Sign in</button></a>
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


document.addEventListener('DOMContentLoaded', function () {
    const phoneNumberInput = document.getElementById('phone-number');

    phoneNumberInput.addEventListener('input', function (e) {
        let value = e.target.value.replace(/\D/g, ''); // Remove all non-digit characters

        if (value.startsWith('9')) {
            if (value.length > 3 && value.length <= 6) {
                value = value.replace(/(\d{3})(\d{1,3})/, '$1 $2');
            } else if (value.length > 6) {
                value = value.replace(/(\d{3})(\d{3})(\d{1,4})/, '$1 $2 $3');
            }
        }
        
        e.target.value = value;
    });
});


</script>