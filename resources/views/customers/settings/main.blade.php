@section('title', 'Settings')
@extends('layouts.customersidebar')

@section('content')

<div class="min-h-screen w-full bg-[#F7F8FA] p-8 ">
    <div class="settings w-full h-fit flex shadow-xl rounded-lg">
        <div class="settings-tabs w-[25%] border shadow-md text-left pr-4">
            <div class="font-poppins font-medium text-lg text-[#000000] mt-8 ml-12 h-full">
                <button class="flex flex-col items-center group tab mb-4 " data-tab-target="#edit-profile">
                    <div>
                        <h1 class="pt-2 pb-1 group-hover:text-[#4DA444]">Edit Profile</h1>
                    </div>
                    <div class="tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-[#4DA444] border-b-[3px]"
                        style="width: calc(100%);"></div>
                </button>
                <button class="flex flex-col items-start group tab" data-tab-target="#account-management">
                    <div>
                        <h1 class="pt-2 pb-1 group-hover:text-[#4DA444] text-left">Account Management</h1>
                    </div>
                    <div class="tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-[#4DA444] border-b-[3px]"
                        style="width: calc(100%);"></div>
                </button>
            </div>
        </div>
        <div class="settings-content flex flex-col items-start w-[75%] border py-9 px-20">
            <div id="edit-profile" class="tab-content text-2xl hidden h-fit font-poppins w-full">
                <h1 class="text-3xl font-semibold mb-2">Edit Profile</h1>
                <h1 class="text-[#000000]/70 text-sm font-light">Make changes to your personal information.</h1>

                <div class="personal-information font-poppins flex flex-col items-start w-full">
                    <h1 class="font-semibold text-xl mt-10 mb-6">Personal Information</h1>
                    <h1 class="font-normal text-sm text-[#8D8D8D] mb-2">Photo</h1>
                    <div class="profile-section relative">
                        <div class="h-[120px] w-[120px] overflow-hidden rounded-full">
                            <img src="{{ asset('img/personal-profile.svg') }}" alt="Profile Picture"
                                class="h-full w-full object-cover">
                        </div>
                        <button class="absolute top-[90px] right-[0px]"><img src="{{ asset('img/camera.svg') }}" alt=""
                                class=""></button>
                    </div>
            <form method="POST" action="{{ route('customer.updateProfile') }}" class = "w-full">
                @csrf
                    <div class="input-section flex flex-col mt-8 gap-4 w-full">
                        <div class="flex gap-4 w-full">
                            <div class="first-name w-[50%]">
                                <h1 class="font-normal text-sm text-[#8D8D8D]">First Name</h1>
                                <input type="text" name = "first_name" placeholder="{{$customer->first_name}}" value="{{$customer->first_name}}"
                                    class="w-[100%] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-500">
                            </div>
                            <div class="last-name w-[50%]">
                                <h1 class="font-normal text-sm text-[#8D8D8D]">Last Name</h1>
                                <input type="text" name = "last_name" placeholder="{{$customer->last_name}}" value="{{$customer->last_name}}"
                                    class="w-[100%] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-500">
                            </div>
                        </div>

                        <div class="birthdate w-full">
                            <h1 class="font-normal text-sm text-[#8D8D8D]">Birthdate</h1>
                            <div class="flex border border-[#A4A4A4] rounded-lg w-[49%]">
                                <input id="plant-search" type="text"
                                    class="w-[100%] border-none rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-none placeholder-gray-900"
                                    placeholder="69/69/69">
                                <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4"
                                        alt=""></button>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="gender">
                                <h1 class="font-normal text-sm text-[#8D8D8D] mb-2">Gender</h1>
                                <div class="flex items-center gap-16">
                                    <label class="flex items-center text-lg text-[#222222]">
                                        <input type="radio" name="gender" value="male"
                                            class="mr-2 focus:ring-0 focus:outline-none text-[#4DA444]">
                                        Male
                                    </label>
                                    <label class="flex items-center text-lg text-[#222222]">
                                        <input type="radio" name="gender" value="female"
                                            class="mr-2 focus:ring-0 focus:outline-none text-[#4DA444]">
                                        Female
                                    </label>
                                    <label class="flex items-center text-lg text-[#222222]">
                                        <input type="radio" name="gender" value="nonbinary"
                                            class="mr-2 focus:ring-0 focus:outline-none text-[#4DA444]">
                                        Nonbinary
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="address font-poppins mt-12 w-full">
                    <h1 class="text-[#222222] font-semibold text-xl mb-5">Address</h1>
                     <div class="input-section flex flex-col gap-4">
                        <div class="flex gap-4 w-full">
                            <div class="first-name w-[50%]">
                                <h1 class="font-normal text-sm text-[#8D8D8D]">Street</h1>
                                <input type="text" name="street" placeholder="Street" value="{{ old('street', $address['street']) }}"
                                    class="w-[100%] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-500">
                            </div>
                            <div class="last-name w-[50%]">
                                <h1 class="font-normal text-sm text-[#8D8D8D]">ZIP Code</h1>
                                <input type="text" name="zip_code" placeholder="ZIP Code" value="{{ old('zip_code', $address['zip_code']) }}"
                                    class="w-[100%] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-500">
                            </div>
                        </div>
                        <div class="flex gap-4 w-full">
                            <div class="first-name w-[50%]">
                                <h1 class="font-normal text-sm text-[#8D8D8D]">City/Municipality</h1>
                                <input type="text" name="city" placeholder="City/Municipality" value="{{ old('city', $address['city']) }}"
                                    class="w-[100%] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-500">
                            </div>
                            <div class="last-name w-[50%]">
                                <h1 class="font-normal text-sm text-[#8D8D8D]">Country</h1>
                                <input type="text" name="country" placeholder="Country" value="{{ old('country', $address['country']) }}"
                                    class="w-[100%] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-500">
                            </div>
                        </div>
                        <div class="flex gap-4 mt-12">
                            <button type="button" class="bg-gray-300 rounded-3xl py-3 px-6">
                                <h1 class="text-black font-poppins font-semibold text-sm">Cancel</h1>
                            </button>
                            <button type="submit" class="bg-plantGreen rounded-3xl py-3 px-6">
                                <h1 class="text-white font-poppins font-semibold text-sm">Save Changes</h1>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            </div>
            <div id="account-management" class="tab-content text-2xl hidden h-fit font-poppins my-[36px] ml-20">
                <h1 class="text-3xl font-semibold mb-2">Account Management</h1>
                <h1 class="text-[#000000]/70 text-sm font-light">Manage and update your account settings</h1>

                <div class="your-account font-poppins flex flex-col items-start">
                    <h1 class="font-semibold text-xl mt-10">Your Account</h1>

                    <div class="input-section flex flex-col mt-4 gap-4">
                        <div class="flex flex-col gap-4">
                            <div class="first-name">
                                <h1 class="font-normal text-sm text-[#8D8D8D]">Email Address</h1>
                                <input type="text" placeholder="Email Address"
                                    class="w-[370px] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                            </div>
                            <div class="last-name">
                                <h1 class="font-normal text-sm text-[#8D8D8D]">Phone Number</h1>
                                <input type="text" placeholder="Phone Number"
                                    class="w-[370px] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-4 mt-6 mb-10">
                    <button class=" bg-gray-300 rounded-3xl py-3 px-6">
                        <h1 class="text-black font-poppins font-semibold text-sm">Cancel</h1>
                    </button>
                    <button class=" bg-plantGreen rounded-3xl py-3 px-6">
                        <h1 class="text-white font-poppins font-semibold text-sm">Save Changes</h1>
                    </button>
                </div>
                </div>

                <div class="change-password font-poppins flex flex-col items-start">
                    <h1 class="font-semibold text-xl mt-2">Change Password</h1>

                    <div class="input-section flex flex-col mt-4 gap-4">
                        <div class="flex flex-col">
                            <h1 class="font-normal text-sm text-[#8D8D8D]">Current Password</h1>
                            <div class="relative bg-[#E0E0E0] rounded-lg">                        
                                <input id="current-password" type="password" placeholder="" class="w-[370px] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <button type="button" onclick="togglePasswordVisibility('current-password', 'current-eyeIcon')" class="text-gray-500 focus:outline-none">
                                        <img id="current-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                    </button>
                                </div>
                            </div>
                            <button class="self-start font-normal text-xs text-[#4DA444] mb-4">Forget Password?</button>

                            <h1 class="font-normal text-sm text-[#8D8D8D]">New Password</h1>
                            <form class="relative bg-[#E0E0E0] rounded-lg mb-4">                        
                                <input id="new-password" type="password" placeholder="" class="w-[370px] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <button type="button" onclick="togglePasswordVisibility('new-password', 'new-eyeIcon')" class="text-gray-500 focus:outline-none">
                                        <img id="new-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                    </button>
                                </div>
                            </form>
                           

                            <h1 class="font-normal text-sm text-[#8D8D8D]">Confirm Password</h1>
                            <form class="relative bg-[#E0E0E0] rounded-lg">                        
                                <input id="confirm-password" type="password" placeholder="" class="w-[370px] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <button type="button" onclick="togglePasswordVisibility('confirm-password', 'confirm-eyeIcon')" class="text-gray-500 focus:outline-none">
                                        <img id="confirm-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                    </div>
                    <div class="flex gap-4 mt-6 mb-10">
                        <button class=" bg-plantGreen rounded-3xl py-3 px-6">
                            <h1 class="text-white font-poppins font-semibold text-sm">Change Password</h1>
                        </button>
                    </div>

                    <div class="deactivation-deletetion font-poppins flex flex-col items-start gap-6 w-full">
                        <h1 class="font-semibold text-xl">Deactivation and Deletion</h1>
                        <div class="flex gap-32 items-center">
                            <div class="flex flex-col">
                                <h1 class="text-base font-medium">Deactivate Account</h1>
                                <h1 class="text-[#000000]/70 text-sm font-light">Temporary hide your profile</h1>
                            </div>
                            <button class=" bg-gray-300 rounded-3xl py-3 px-6">
                                <h1 class="text-black font-poppins font-medium text-base">Deactivate Account</h1>
                            </button>
                        </div>
                        <div class="flex gap-32 items-center w-full justify-between">
                            <div class="flex flex-col">
                                <h1 class="text-base font-medium">Deactivate Account</h1>
                            </div>
                            <button class=" bg-gray-300 rounded-3xl py-3 px-6">
                                <h1 class="text-black font-poppins font-medium text-base">Deactivate Account</h1>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>


    </div>
</div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.tab');
        const tabContents = document.querySelectorAll('.tab-content');
        const activeClasses = ['text-[#4DA444]'];
        const inactiveClass = 'text-[#000000]/65';

        // Initialize the first tab as active
        tabs[0].classList.add(...activeClasses);
        tabs[0].querySelector('.tab-indicator').classList.add('border-[#4DA444]', 'opacity-100');
        document.querySelector('#edit-profile').classList.remove('hidden');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const targetContent = document.querySelector(tab.dataset.tabTarget);

                tabContents.forEach(content => content.classList.add('hidden'));
                targetContent.classList.remove('hidden');

                tabs.forEach(tab => {
                    tab.classList.remove(...activeClasses);
                    tab.classList.add(inactiveClass);
                    tab.querySelector('.tab-indicator').classList.remove('border-[#4DA444]', 'opacity-100');
                });
                tab.classList.add(...activeClasses);
                tab.classList.remove(inactiveClass);
                tab.querySelector('.tab-indicator').classList.add('border-[#4DA444]', 'opacity-100');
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


</script>