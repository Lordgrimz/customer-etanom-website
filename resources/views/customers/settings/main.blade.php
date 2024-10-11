@section('title', 'Settings')
@extends('layouts.customersidebar')

@section('content')

<div class="min-h-screen w-full bg-[#F7F8FA] max-sm:pb-12 sm:p-8 ">
    <div class="settings w-full h-fit flex shadow-custom-shadow rounded-lg">
        <div class="max-sm:hidden settings-tabs w-[25%] border shadow-custom-shadow text-left pr-4">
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
        <div class="settings-content flex flex-col items-start w-full sm:w-[75%] border sm:py-9 sm:px-20">
            <div id="edit-profile" class="tab-content text-2xl hidden h-fit font-poppins w-full relative max-sm:bg-white">
                <div class="sm:hidden w-full h-[125px] bg-gradient-to-b from-[#CEE1D1] to-[#8ADD81] z-1 relative">
                    <div class = "absolute top-4 w-full">
                        <div class = "flex items-center text-white w-full px-7">
                            <a href = "/profile" id = "back-to-profile" class = "flex items-center text-white">
                                <svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="35" height="35" rx="17.5" fill="white"/>
                                <path d="M19.513 25.9999C19.2951 26.0006 19.0799 25.9582 18.883 25.8759C18.6862 25.7935 18.5128 25.6734 18.3755 25.5242L11.3318 17.8107C11.1173 17.5806 11 17.2921 11 16.9943C11 16.6966 11.1173 16.408 11.3318 16.178L18.6234 8.46442C18.871 8.20188 19.2267 8.03678 19.6123 8.00544C19.9979 7.9741 20.3819 8.07908 20.6797 8.2973C20.9775 8.51551 21.1648 8.82908 21.2003 9.16903C21.2359 9.50897 21.1168 9.84744 20.8693 10.11L14.3505 17.0008L20.6505 23.8915C20.8288 24.0802 20.9421 24.31 20.9769 24.5537C21.0118 24.7974 20.9667 25.0448 20.847 25.2666C20.7273 25.4884 20.5381 25.6753 20.3017 25.8053C20.0653 25.9352 19.7916 26.0028 19.513 25.9999Z" fill="#555555"/>
                                </svg>
                            </a>
                            <h1 class = "font-poppins text-base font-semibold w-full flex justify-center pr-10">Edit Profile</h1>
                        </div>
                    </div>
                    <div class = "sm:hidden profile-edit-profile absolute inset-0 flex justify-center top-[64px]">
                        <div class = "w-[100px] h-[100px] relative">
                            <img src="{{asset("img/mobile-profile-template.svg")}}" alt="" class = "object-cover w-full h-full">
                            <button class = "absolute -bottom-2 right-0">
                            <img src="{{asset("img/camera.svg")}}" alt="" class = "">
                            </button>
                        </div>

                    </div>
                


                </div>
                <h1 class="max-sm:hidden text-3xl font-semibold mb-2">Edit Profile</h1>
                <h1 class="max-sm:hidden text-[#000000]/70 text-sm font-light">Make changes to your personal information.</h1>

                <div class="personal-information font-poppins flex flex-col items-start h-full w-full max-sm:pt-20 ">
                    <h1 class="font-semibold text-base sm:text-xl max-sm:px-7 sm:mt-10 sm:mb-6">Personal Information</h1>
                    <h1 class="max-sm:hidden font-normal text-sm text-[#8D8D8D] mb-2">Photo</h1>
                    <div class="max-sm:hidden profile-section relative">
                        <div class="h-[120px] w-[120px] overflow-hidden rounded-full">
                            <img src="{{ asset('img/personal-profile.svg') }}" alt="Profile Picture"
                                class="h-full w-full object-cover">
                        </div>
                        <button class="absolute top-[90px] right-[0px]"><img src="{{ asset('img/camera.svg') }}" alt=""
                                class=""></button>
                    </div>
            <form method="POST" action="{{ route('customer.updateProfile') }}" class = "w-full">
                @csrf
                    <div class="input-section flex flex-col mt-4 sm:mt-8 sm:gap-4 w-full">
                        <div class = "mobile-firstname flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">First Name</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">{{$customer->first_name}}</h1>
                                <div class = "btn-open-firstname">
                                    <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class = "mobile-lastname flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">Last Name</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">{{$customer->last_name}}</h1>
                                <div class = "btn-open-lastname">
                                    <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class = "mobile-birthday flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">Birthdate</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">01/29/2002</h1>
                                <div class = "btn-open-birthday">
                                    <img src="{{ asset('img/calendar.svg') }}" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="max-sm:hidden flex gap-4 w-full">
                            <div class="first-name w-[50%] b">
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

                        <div class="max-sm:hidden birthdate w-full">
                            <h1 class="font-normal text-sm text-[#8D8D8D]">Birthdate</h1>
                            <div class="flex border border-[#A4A4A4] rounded-lg w-[49%]">
                                <input id="plant-search" type="text"
                                    class="w-[100%] border-none rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-none placeholder-gray-900"
                                    placeholder="October 26, 1996">
                                <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4"
                                        alt=""></button>
                            </div>
                        </div>
                        <div class="flex gap-4 max-sm:py-2">
                            <div class="gender max-sm:px-7">
                                <h1 class="font-normal text-[13px] sm:text-sm sm:text-[#8D8D8D] mb-2">Gender</h1>
                                <div class="flex flex-wrap items-center gap-x-16">
                                    <label class="flex items-center text-[13px] sm:text-lg sm:text-[#222222]">
                                        <input type="radio" name="gender" value="male"
                                            class="mr-2 focus:ring-0 focus:outline-none text-[#4DA444]">
                                        Male
                                    </label>
                                    <label class="flex items-center text-[13px] sm:text-lg sm:text-[#222222]">
                                        <input type="radio" name="gender" value="female"
                                            class="mr-2 focus:ring-0 focus:outline-none text-[#4DA444]">
                                        Female
                                    </label>
                                    <label class="flex items-center text-[13px] sm:text-lg sm:text-[#222222]">
                                        <input type="radio" name="gender" value="nonbinary"
                                            class="mr-2 focus:ring-0 focus:outline-none text-[#4DA444]">
                                        Nonbinary
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                
                <div class="address font-poppins mt-10 sm:mt-12 w-full text-[#282828]">
                    <h1 class="sm:text-[#222222] font-semibold text-base sm:text-xl mb-4 sm:mb-5 max-sm:px-7">Address</h1>
                     <div class="input-section flex flex-col sm:gap-4">
                        <div class = "mobile-firstname flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">Street</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">{{ old('street', $address['street']) }}</h1>
                                <div class = "btn-open-firstname">
                                    <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class = "mobile-firstname flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">City/Municipality</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">{{ old('street', $address['city']) }}</h1>
                                <div class = "btn-open-firstname">
                                    <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class = "mobile-firstname flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">ZIP Code</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">{{ old('street', $address['zip_code']) }}</h1>
                                <div class = "btn-open-firstname">
                                    <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class = "mobile-firstname flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">Country</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">{{ old('street', $address['country']) }}</h1>
                                <div class = "btn-open-firstname">
                                    <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="max-sm:hidden flex gap-4 w-full">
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
                        <div class="max-sm:hidden flex gap-4 w-full">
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
                            <a href = "/profile" class="max-sm:hidden bg-gray-300 rounded-3xl py-3 px-6">
                                <h1 class="text-black font-poppins font-semibold text-sm">Cancel</h1>
                            </a>
                            <button type="submit" class="bg-[#4DA446]/60 sm:bg-plantGreen rounded-3xl py-2 px-6 max-sm:absolute max-sm:block max-sm:top-4 max-sm:right-7">
                                <h1 class="max-sm:hidden text-white font-poppins font-semibold text-sm">Save Changes</h1>
                                <h1 class="sm:hidden text-white font-poppins font-semibold text-sm">Done</h1>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            </div>
            </div>
            <div id="account-management" class="tab-content text-2xl hidden h-fit font-poppins max-sm:pt-7 max-sm:pb-24 w-full">
                <div class="flex max-sm:items-center max-sm:w-full max-sm:justify-between max-sm:px-6">
                    <a href="/profile " class = "sm:hidden cursor-pointer">
                        <svg class = "" width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="35" height="35" rx="17.5" fill="white"/>
                        <path d="M19.513 25.9999C19.2951 26.0006 19.0799 25.9582 18.883 25.8759C18.6862 25.7935 18.5128 25.6734 18.3755 25.5242L11.3318 17.8107C11.1173 17.5806 11 17.2921 11 16.9943C11 16.6966 11.1173 16.408 11.3318 16.178L18.6234 8.46442C18.871 8.20188 19.2267 8.03678 19.6123 8.00544C19.9979 7.9741 20.3819 8.07908 20.6797 8.2973C20.9775 8.51551 21.1648 8.82908 21.2003 9.16903C21.2359 9.50897 21.1168 9.84744 20.8693 10.11L14.3505 17.0008L20.6505 23.8915C20.8288 24.0802 20.9421 24.31 20.9769 24.5537C21.0118 24.7974 20.9667 25.0448 20.847 25.2666C20.7273 25.4884 20.5381 25.6753 20.3017 25.8053C20.0653 25.9352 19.7916 26.0028 19.513 25.9999Z" fill="#555555"/>
                        </svg>
                    </a>
                    <h1 class="text-base sm:text-3xl font-semibold sm:mb-2 self-center">Account Management</h1>
                    <h1 class="sm:hidden opacity-0 text-base sm:text-3xl font-semibold sm:mb-2 self-center"></h1>

                </div>
                <h1 class="max-sm:hidden text-[#000000]/70 text-sm font-light">Manage and update your account settings</h1>

                <div class="your-account font-poppins flex flex-col items-start w-full">
                    <h1 class="font-semibold text-base sm:text-xl mt-10 max-sm:px-7">Your Account</h1>

                    <div class="input-section flex flex-col mt-4 sm:gap-4 w-full">
                        <div class = "mobile-firstname flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">Email Address</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">{{$customer->email}}</h1>
                                <div class = "btn-open-firstname">
                                    <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class = "mobile-firstname flex text-[#282828] text-sm font-poppins items-center justify-between sm:hidden hover:bg-black/20 px-7 py-2 cursor-pointer">
                            <h1 class = "text-[13px] font-normal">Phone Number</h1>
                            <div class = "flex items-center gap-4">
                                <h1 class = "text-[13px] font-normal text-black/70">{{$customer->phone_number}}</h1>
                                <div class = "btn-open-firstname">
                                    <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-4 max-sm:hidden">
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
                    <div class="flex gap-4 mt-6 mb-10 max-sm:px-7">
                        <button class=" bg-gray-300 rounded-full py-2 px-4 sm:py-3 sm:px-6">
                            <h1 class="text-black font-poppins font-semibold text-sm">Cancel</h1>
                        </button>
                        <button class=" bg-[#64B65D] sm:bg-plantGreen rounded-3xl py-2 px-4 sm:py-3 sm:px-6">
                            <h1 class="text-white font-poppins font-semibold text-sm">Save Changes</h1>
                        </button>
                    </div>
                </div>

                <div class="change-password font-poppins flex flex-col items-start max-sm:px-7">
                    <h1 class="font-semibold text-base sm:text-xl mt-2">Change Password</h1>

                    <div class="input-section flex flex-col mt-4 gap-4 max-sm:w-full">
                        <div class="flex flex-col">
                            <h1 class="font-normal text-xs sm:text-sm text-[#8D8D8D]">Current Password</h1>
                            <div class="relative bg-[#E0E0E0] rounded-lg">                        
                                <input id="current-password" type="password" placeholder="" class="w-full sm:w-[370px] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <button type="button" onclick="togglePasswordVisibility('current-password', 'current-eyeIcon')" class="text-gray-500 focus:outline-none">
                                        <img id="current-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                    </button>
                                </div>
                            </div>
                            <button class="self-start font-normal text-xs text-[#4DA444] mb-4">Forget Password?</button>

                            <h1 class="font-normal text-xs sm:text-sm text-[#8D8D8D]">New Password</h1>
                            <form class="relative bg-[#E0E0E0] rounded-lg mb-4">                        
                                <input id="new-password" type="password" placeholder="" class="w-full sm:w-[370px] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <button type="button" onclick="togglePasswordVisibility('new-password', 'new-eyeIcon')" class="text-gray-500 focus:outline-none">
                                        <img id="new-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                    </button>
                                </div>
                            </form>
                           

                            <h1 class="font-normal text-xs sm:text-sm text-[#8D8D8D]">Confirm Password</h1>
                            <form class="relative bg-[#E0E0E0] rounded-lg">                        
                                <input id="confirm-password" type="password" placeholder="" class="w-full sm:w-[370px] border border-[#A4A4A4] rounded-lg bg-transparent focus:outline-none focus:ring-0 focus:border-black/50 placeholder-gray-900">
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                    <button type="button" onclick="togglePasswordVisibility('confirm-password', 'confirm-eyeIcon')" class="text-gray-500 focus:outline-none">
                                        <img id="confirm-eyeIcon" src="{{ asset('img/eye-open.svg') }}" alt="">
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                    </div>
                    <div class="flex gap-4 sm:mt-6 mb-10">
                        <button class=" bg-[#64B65D] sm:bg-plantGreen rounded-3xl py-3 px-6">
                            <h1 class="text-white font-poppins font-semibold text-sm">Change Password</h1>
                        </button>
                    </div>

                    <div class="deactivation-deletetion font-poppins flex flex-col items-start gap-6 w-full">
                        <h1 class="font-semibold text-base sm:text-xl">Deactivation and Deletion</h1>
                        <div class="flex max-sm:justify-between max-sm:w-full items-center w-full sm:gap-32">
                            <div class="flex flex-col">
                                <h1 class="text-sm sm:text-base font-medium">Deactivate Account</h1>
                                <h1 class="text-[#000000]/70 text-xs sm:text-sm font-light">Temporary hide your profile</h1>
                            </div>
                            <button class=" bg-gray-300 rounded-3xl py-2 max-sm:px-12 sm:py-3 sm:px-6 ">
                                <h1 class="text-black font-poppins font-semibold text-base max-sm:hidden truncate">Deactivate Account</h1>
                                <h1 class="text-black font-poppins font-semibold text-base sm:hidden">Deactivate</h1>
                            </button>
                        </div>
                        
                        <div class="flex max-sm:justify-between max-sm:w-full items-center w-full sm:gap-24">
                            <div class="flex flex-col ">
                                <h1 class="text-sm sm:text-base font-medium">Delete Account</h1>
                                <h1 class="text-[#000000]/70 text-xs sm:text-sm font-light max-w-[200px] ">Permanently delete your data and everything associated with your account.</h1>
                            </div>
                            <button class=" bg-gray-300 rounded-3xl py-2 max-sm:px-16 sm:py-3 sm:px-6 max-sm:ml-6">
                                <h1 class="text-black font-poppins font-semibold text-base max-sm:hidden truncate">Delete Account</h1>
                                <h1 class="text-black font-poppins font-semibold text-base sm:hidden">Delete</h1>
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

    // Function to activate a tab
    function activateTab(tab) {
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


</script>