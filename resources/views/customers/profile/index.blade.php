@section('title', 'Profile')
@extends('layouts.customer-sidebar')

@section('content')
<div class="min-h-screen max-h-fit w-full bg-[#F7F8FA] flex flex-col items-center sm:p-8 top-12">
    <div class = "profile w-full h-full flex flex-col shadow-custom-shadow ">
    <div class="profile-section flex flex-col w-full h-[250px] sm:h-[355px] sm:border-b-[1.5px] z-0 border-black/25 rounded-t-lg relative overflow-hidden">
    <button class="sm:hidden btn-open-logout absolute top-2 right-4 z-10">
    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M8.16667 13.9993C8.16667 14.6182 7.92083 15.2117 7.48325 15.6493C7.04566 16.0868 6.45217 16.3327 5.83333 16.3327C5.21449 16.3327 4.621 16.0868 4.18342 15.6493C3.74583 15.2117 3.5 14.6182 3.5 13.9993C3.5 13.3805 3.74583 12.787 4.18342 12.3494C4.621 11.9118 5.21449 11.666 5.83333 11.666C6.45217 11.666 7.04566 11.9118 7.48325 12.3494C7.92083 12.787 8.16667 13.3805 8.16667 13.9993ZM16.3333 13.9993C16.3333 14.6182 16.0875 15.2117 15.6499 15.6493C15.2123 16.0868 14.6188 16.3327 14 16.3327C13.3812 16.3327 12.7877 16.0868 12.3501 15.6493C11.9125 15.2117 11.6667 14.6182 11.6667 13.9993C11.6667 13.3805 11.9125 12.787 12.3501 12.3494C12.7877 11.9118 13.3812 11.666 14 11.666C14.6188 11.666 15.2123 11.9118 15.6499 12.3494C16.0875 12.787 16.3333 13.3805 16.3333 13.9993ZM24.5 13.9993C24.5 14.6182 24.2542 15.2117 23.8166 15.6493C23.379 16.0868 22.7855 16.3327 22.1667 16.3327C21.5478 16.3327 20.9543 16.0868 20.5168 15.6493C20.0792 15.2117 19.8333 14.6182 19.8333 13.9993C19.8333 13.3805 20.0792 12.787 20.5168 12.3494C20.9543 11.9118 21.5478 11.666 22.1667 11.666C22.7855 11.666 23.379 11.9118 23.8166 12.3494C24.2542 12.787 24.5 13.3805 24.5 13.9993Z" fill="#555555"/>
    </svg>
    </button>

        <div class="w-full h-[45%] sm:h-1/3 bg-gradient-to-b from-[#CEE1D1] to-[#8ADD81] z-1 relative">
            <div class="sm:hidden w-full h-full absolute bg-gradient-to-b from-[#CEE1D1] to-[#8ADD81] -z-10 top-4"></div>
        </div>
        <!-- <div class=" hidden absolute -top-2.5 sm:-top-1 left-0 w-full h-1/3 bg-gradient-to-b from-[#CEE1D1] to-[#8ADD81] z-0"></div> -->
        <div class="absolute flex w-full max-sm:mt-12 sm:my-12 items-center px-5 sm:px-10">
            <div class="w-[135px] h-[100px] sm:w-[150px] sm:h-[130px] overflow-hidden rounded-full border-4">
                <img src="{{ $customer->profile_picture_path ? asset('storage/' . $customer->profile_picture_path) : asset('img/personal-profile.svg') }}" 
                    alt="Profile Picture"
                    class="h-full w-full object-cover">
            </div>

            <div class="flex flex-col w-full ml-3 sm:ml-8 mt-3 gap-2 sm:gap-5">
                <div class="flex items-center justify-between">
                    <h1 class="profile-name font-poppins text-black text-lg sm:text-2xl font-semibold">{{$customer->first_name}} {{$customer->last_name}}</h1>
                    <a href="/settings" class = "max-sm:hidden bg-white rounded-2xl w-fit mt-[2px] py-[4px] flex justify-center items-center gap-2 px-3">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7 7H6C5.46957 7 4.96086 7.21071 4.58579 7.58579C4.21071 7.96086 4 8.46957 4 9V18C4 18.5304 4.21071 19.0391 4.58579 19.4142C4.96086 19.7893 5.46957 20 6 20H15C15.5304 20 16.0391 19.7893 16.4142 19.4142C16.7893 19.0391 17 18.5304 17 18V17" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 5.00011L19 8.00011M20.385 6.58511C20.7788 6.19126 21.0001 5.65709 21.0001 5.10011C21.0001 4.54312 20.7788 4.00895 20.385 3.61511C19.9912 3.22126 19.457 3 18.9 3C18.343 3 17.8088 3.22126 17.415 3.61511L9 12.0001V15.0001H12L20.385 6.58511Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <h1 class="text-black font-poppins font-medium text-sm">EDIT PROFILE</h1>
                    </a>
                
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-5 sm:gap-10">
                        <h1 class="font-poppins text-xs sm:text-sm text-[#8D8D8D] font-normal sm:font-medium pr-[5px] text-nowrap">Email address</h1>
                        <h1 class="profile-email font-poppins font-normal sm:font-medium text-[#222222] text-xs sm:text-sm items-center">{{$customer->email}}</h1>
                    </div>
                    <div class="flex items-center gap-5 sm:gap-10">
                        <h1 class="font-poppins text-xs sm:text-sm text-[#8D8D8D] font-normal sm:font-medium text-nowrap">Phone Number</h1>
                        <h1 class="profile-number font-poppins font-normal sm:font-medium text-[#222222] text-xs sm:text-sm items-center">{{$customer->phone_number}}</h1>
                    </div>
                </div>
            
            </div>
        </div>
        <div class="w-full h-2/3 flex items-end justify-center max-sm:rounded-t-3xl bg-white">
            <div class="tabs grid grid-cols-[1fr,1fr,1fr,1fr] relative mb-7 sm:mb-14 w-full h-fit sm:px-8">
                <div class="border-r-2 font-poppins font-bold text-[#76B583] flex justify-center gap-1 pt-1 sm:pr-2">
                    <img src="{{ asset('img/Seed-Img.svg') }}" alt="" class = "max-sm:block max-md:hidden max-sm:w-6 max-sm:h-4">
                    <div class = "flex flex-col text-xs pr-2">
                        <h1 class="flex flex-start text-left text-[10px] md:text-sm xl:text-base lg:max-xl:text-sm">Trees Planted</h1>
                        <h1 class="text-xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">7</h1>
                    </div>
                </div>
                <div class="border-r-2 font-poppins text-[#76B583] font-bold flex justify-center gap-1 pt-1">
                    <img src="{{ asset('img/Planting-Img.svg') }}" alt="" class = "max-sm:block max-md:hidden max-sm:w-6 max-sm:h-4">
                    <div class = "flex flex-col text-xs pr-2">
                        <h1 class="flex flex-start text-left text-[10px] sm:text-sm xl:text-base lg:max-xl:text-sm">Trees Planting</h1>
                        <h1 class="text-xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">6</h1>
                    </div>
                </div>
                <div class="border-r-2 font-poppins text-[#76B583] font-bold flex justify-center gap-1 pt-1">
                    <img src="{{ asset('img/Plant-Img.svg') }}" alt="" class = "max-sm:block max-md:hidden max-sm:w-[24px] max-sm:h-[20px]">
                    <div class = "flex flex-col text-xs pr-2">
                        <h1 class="flex flex-start text-left text-[10px] sm:text-sm xl:text-base lg:max-xl:text-sm">Trees Growing</h1>
                        <h1 class="text-xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">5</h1>
                    </div>
                </div>
                <div class="font-poppins text-[#76B583] font-bold flex justify-center gap-1 pt-1">
                    <img src="{{ asset('img/Planter-Img.png') }}" alt="" class = "max-sm:block max-md:hidden max-sm:w-[24px] max-sm:h-[20px]">
                    <div class = "flex flex-col text-xs pr-4">
                        <h1 class="flex flex-start text-left text-[10px] sm:text-sm xl:text-base lg:max-xl:text-sm">Tree Growers</h1>
                        <h1 class="text-xl lg:text-2xl xl:text-3xl font-bold flex flex-start">4</h1>
                    </div>
                </div>
                <!-- <div class="font-poppins text-[#76B583] font-bold flex">
                    <img src="{{ asset('img/Order-Img.svg') }}" alt="" class = "max-sm:block max-md:hidden max-sm:w-[24px] max-sm:h-[20px]">
                    <div class = "flex flex-col max-md:items-center text-xs">
                        <h1 class="flex flex-start text-left text-[10px] sm:text-sm xl:text-base lg:max-xl:text-sm">Your Orders</h1>
                        <h1 class="text-xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">3</h1>
                    </div>
                </div> -->
            </div>
        </div>
       
    </div>
        <div class="certificates-section bg-white w-full h-full rounded-b-lg px-4 sm:px-10 pb-24 sm:pb-12">
            <h1 class="mt-2 sm:mt-12 font-poppins text-sm sm:text-xl font-semibold mb-4">Your Certificates</h1>
            <div class="flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
                    <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-4 sm:ml-8 max-sm:h-5" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
                        placeholder="Search for a tree">
                    <button class="filter opacity-0"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                            alt=""></button>
            </div>
            
     
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-2 mt-5 w-full">
            @for ($i = 0; $i <8; $i++)
                <div class="certificate shadow-custom-shadow items-center justify-center flex flex-col h-fit w-full bg-white rounded-md border-2 px-2 sm:px-[14px] py-2 pb-2">
                    <div class="certificate-picture w-full h-full flex justify-center">
                    <img src="{{ asset('img/certificate.svg') }}" class="w-full object-contain" alt="">
                    </div>
                    <h1 class ="certificate-name font-poppins text-xs sm:text-sm font-medium self-start my-2">Certificate Name</h1>
                    <div class="certificate-info flex justify-between w-full">
                        <h1 class="certificate-date font-poppins text-[#8D8D8D] font-normal text-[10px] sm:text-xs">01 March, 2024</h1>
                        <h1 class="certificate-time font-poppins text-[#8D8D8D] font-normal text-[10px] sm:text-xs">9:23 PM</h1>
                    </div>
                    <div class="certificate-inputs flex w-full justify-center items-center mt-2 sm:mt-6">
                        <button class="print flex justify-center items-center border-r-2 w-full px-2">
                            <img src="{{ asset('img/print.svg') }}" alt="">
                            <!-- <h1 class="font-poppins text-black/75 max-xl:hidden text-xs ml-1 pr-4">Print</h1> -->
                        </button>
                        <button class="share border-r-2 flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/share.svg') }}" alt="">
                            <!-- <h1 class="font-poppins text-black/75 max-xl:hidden text-xs ml-1 pr-4">Share</h1> -->
                        </button>
                        <button class="download flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/download.svg') }}" alt="">
                            <!-- <h1 class="font-poppins text-black/75 max-xl:hidden text-xs ml-1 mr-2">Download</h1> -->
                        </button>
                    </div>
                </div>
            @endfor
            </div>
            
        </div>
    </div>
    
</div>


<div class="profile-modal-wrapper fixed z-10 inset-0 hidden">
    <div class="profile-modal-bg flex flex-col items-center justify-end sm:justify-center min-h-screen bg-gray-500/75 transition-opacity duration-300 ease-in-out opacity-0">
    <div class="profile-modal flex flex-col bg-white w-full sm:w-auto h-fit rounded-t-3xl sm:rounded-md relative transform scale-100 transition-transform duration-300 ease-in-out max-sm:bottom-0 pb-4">
   
    <hr id = "mobile-modal-close" class="sm:hidden border-t border-[#989898] mt-2  mb-6 sm:mb-10 w-[110px] border-4 rounded self-center cursor-pointer">
        <div class="max-sm:hidden flex font-poppins items-center absolute top-4 right-4 ">
            <button id="btn-close-profile" class="text-base text-black rounded-full p-1 border-2 font-mono bg-[#E5E5E5]"><svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M28.5048 26.1832C28.813 26.4914 28.9862 26.9094 28.9862 27.3453C28.9862 27.7812 28.813 28.1992 28.5048 28.5074C28.1966 28.8156 27.7786 28.9888 27.3427 28.9888C26.9068 28.9888 26.4888 28.8156 26.1806 28.5074L17.5003 19.8244L8.8173 28.5047C8.50909 28.8129 8.09107 28.9861 7.65519 28.9861C7.21931 28.9861 6.80129 28.8129 6.49308 28.5047C6.18487 28.1965 6.01172 27.7785 6.01172 27.3426C6.01172 26.9067 6.18487 26.4887 6.49308 26.1805L15.1761 17.5002L6.49581 8.8172C6.1876 8.50899 6.01445 8.09097 6.01445 7.65509C6.01445 7.21922 6.1876 6.80119 6.49581 6.49298C6.80402 6.18477 7.22205 6.01162 7.65792 6.01162C8.0938 6.01162 8.51182 6.18477 8.82003 6.49298L17.5003 15.176L26.1833 6.49161C26.4915 6.1834 26.9095 6.01025 27.3454 6.01025C27.7813 6.01025 28.1993 6.1834 28.5075 6.49161C28.8157 6.79983 28.9889 7.21785 28.9889 7.65372C28.9889 8.0896 28.8157 8.50762 28.5075 8.81583L19.8245 17.5002L28.5048 26.1832Z" fill="#333333"/>
            </svg>
            </button>
        </div>
        <button class = "btn-open-settings flex flex-col w-full justify-center">
            <div class = "cursor-pointer flex justify-between px-6 py-2.5 bg-white hover:bg-gray-300 rounded-2xl w-full">
                <div class = "flex gap-2">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19.4298 12.98C19.4698 12.66 19.4998 12.34 19.4998 12C19.4998 11.66 19.4698 11.34 19.4298 11.02L21.5398 9.37005C21.7298 9.22005 21.7798 8.95005 21.6598 8.73005L19.6598 5.27005C19.6009 5.16687 19.5071 5.08807 19.3953 5.04775C19.2836 5.00744 19.1611 5.00825 19.0498 5.05005L16.5598 6.05005C16.0398 5.65005 15.4798 5.32005 14.8698 5.07005L14.4898 2.42005C14.4733 2.30239 14.4144 2.19481 14.3242 2.11748C14.234 2.04016 14.1186 1.9984 13.9998 2.00005H9.99984C9.74984 2.00005 9.53984 2.18005 9.50984 2.42005L9.12984 5.07005C8.51984 5.32005 7.95984 5.66005 7.43984 6.05005L4.94984 5.05005C4.89186 5.03038 4.83107 5.02025 4.76984 5.02005C4.59984 5.02005 4.42984 5.11005 4.33984 5.27005L2.33984 8.73005C2.20984 8.95005 2.26984 9.22005 2.45984 9.37005L4.56984 11.02C4.52984 11.34 4.49984 11.67 4.49984 12C4.49984 12.33 4.52984 12.66 4.56984 12.98L2.45984 14.63C2.26984 14.78 2.21984 15.05 2.33984 15.27L4.33984 18.73C4.39879 18.8332 4.49256 18.912 4.60434 18.9523C4.71612 18.9927 4.8386 18.9918 4.94984 18.95L7.43984 17.95C7.95984 18.35 8.51984 18.68 9.12984 18.93L9.50984 21.58C9.53984 21.82 9.74984 22 9.99984 22H13.9998C14.2498 22 14.4598 21.82 14.4898 21.58L14.8698 18.93C15.4798 18.68 16.0398 18.34 16.5598 17.95L19.0498 18.95C19.1098 18.97 19.1698 18.98 19.2298 18.98C19.3998 18.98 19.5698 18.89 19.6598 18.73L21.6598 15.27C21.7798 15.05 21.7298 14.78 21.5398 14.63L19.4298 12.98ZM17.4498 11.27C17.4898 11.58 17.4998 11.79 17.4998 12C17.4998 12.21 17.4798 12.43 17.4498 12.73L17.3098 13.86L18.1998 14.56L19.2798 15.4L18.5798 16.61L17.3098 16.1L16.2698 15.68L15.3698 16.36C14.9398 16.68 14.5298 16.92 14.1198 17.09L13.0598 17.52L12.8998 18.65L12.6998 20H11.2998L11.1098 18.65L10.9498 17.52L9.88984 17.09C9.45984 16.91 9.05984 16.68 8.65984 16.38L7.74984 15.68L6.68984 16.11L5.41984 16.62L4.71984 15.41L5.79984 14.57L6.68984 13.87L6.54984 12.74C6.51984 12.43 6.49984 12.2 6.49984 12C6.49984 11.8 6.51984 11.57 6.54984 11.27L6.68984 10.14L5.79984 9.44005L4.71984 8.60005L5.41984 7.39005L6.68984 7.90005L7.72984 8.32005L8.62984 7.64005C9.05984 7.32005 9.46984 7.08005 9.87984 6.91005L10.9398 6.48005L11.0998 5.35005L11.2998 4.00005H12.6898L12.8798 5.35005L13.0398 6.48005L14.0998 6.91005C14.5298 7.09005 14.9298 7.32005 15.3298 7.62005L16.2398 8.32005L17.2998 7.89005L18.5698 7.38005L19.2698 8.59005L18.1998 9.44005L17.3098 10.14L17.4498 11.27ZM11.9998 8.00005C9.78984 8.00005 7.99984 9.79005 7.99984 12C7.99984 14.21 9.78984 16 11.9998 16C14.2098 16 15.9998 14.21 15.9998 12C15.9998 9.79005 14.2098 8.00005 11.9998 8.00005ZM11.9998 14C10.8998 14 9.99984 13.1 9.99984 12C9.99984 10.9 10.8998 10 11.9998 10C13.0998 10 13.9998 10.9 13.9998 12C13.9998 13.1 13.0998 14 11.9998 14Z" fill="black"/>
                    </svg>
                    <h1 class = "font-poppins text-base font-medium">Settings</h1>
                </div>
                <svg class = "open-settings-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 18L15 12L9 6" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <svg class = "close-settings-icon hidden" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 9L12 15L18 9" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>

            </div>
            <div id = "open-settings" class="w-full overflow-hidden hidden" style="--dropdown-height: 100px;">
                <a href = "/settings?tab=edit-profile" class = "py-2.5 rounded-2xl w-full font-poppins text-base font-medium flex justify-start pl-14 bg-white hover:bg-gray-300">Edit Profile</a>
                <a href = "/settings?tab=account-management" class = "py-2.5 rounded-2xl w-full font-poppins text-base font-medium flex justify-start pl-14 bg-white hover:bg-gray-300">Account Management</a>
            </div>
        </button>
        <hr class="border-t border-black/15 w-full my-4">
        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            @method('POST')
            <button class = "btn-mobile-logout flex justify-between px-6 pt-4 pb-4 bg-white hover:bg-gray-300 rounded-2xl w-full">
                <div class = "flex gap-2">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 5H11C11.55 5 12 4.55 12 4C12 3.45 11.55 3 11 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H11C11.55 21 12 20.55 12 20C12 19.45 11.55 19 11 19H5V5Z" fill="black"/>
                    <path d="M20.65 11.6505L17.86 8.86053C17.7905 8.78908 17.7012 8.74001 17.6036 8.7196C17.506 8.69918 17.4045 8.70836 17.3121 8.74594C17.2198 8.78353 17.1408 8.84782 17.0851 8.93058C17.0295 9.01334 16.9999 9.11082 17 9.21053V11.0005H10C9.45 11.0005 9 11.4505 9 12.0005C9 12.5505 9.45 13.0005 10 13.0005H17V14.7905C17 15.2405 17.54 15.4605 17.85 15.1405L20.64 12.3505C20.84 12.1605 20.84 11.8405 20.65 11.6505Z" fill="black"/>
                    </svg>
                    <h1 class = "font-poppins text-base font-medium">Logout</h1>
                </div>
            </button>
        </form>

    </div>
    </div>
</div>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function() {
    const modalWrapper = document.querySelector('.profile-modal-wrapper');
    const modalBg = document.querySelector('.profile-modal-bg');
    const modal = document.querySelector('.profile-modal');
    const closeBtn = document.getElementById('mobile-modal-close');
    let isDragging = false;
    let startY;
    let currentY;

    // Existing open modal functionality
    document.querySelectorAll('.btn-open-logout').forEach(button => {
        button.addEventListener('click', function() {
            modalWrapper.classList.remove('hidden');
            setTimeout(() => {
                modalBg.classList.remove('opacity-0');
                modal.classList.remove('scale-100');
            }, 10); 
        });
    });

    // Existing close modal functionality
    document.getElementById('btn-close-profile').addEventListener('click', function() {
        modalBg.classList.add('opacity-0');
        modal.classList.add('scale-100');
        setTimeout(() => {
            modalWrapper.classList.add('hidden');
        }, 300);
    });

    // Drag to close functionality
    function onDragStart(e) {
        isDragging = true;
        startY = e.touches ? e.touches[0].clientY : e.clientY;
        modal.style.transition = 'none';
    }

    function onDragMove(e) {
        if (!isDragging) return;

        currentY = e.touches ? e.touches[0].clientY : e.clientY;
        const translateY = currentY - startY;

        if (translateY > 0) {
            modal.style.transform = `translateY(${translateY}px)`;
        }
    }

    function onDragEnd() {
        if (!isDragging) return;

        isDragging = false;
        modal.style.transition = 'transform 0.3s ease-in-out';

        if (currentY - startY > 150) {
            closeModal();
        } else {
            modal.style.transform = `translateY(0)`;
        }
    }

    // Close modal using the existing functionality
    function closeModal() {
        modalBg.classList.add('opacity-0');
        modal.style.transform = 'translateY(100%)';
        setTimeout(() => {
            modalWrapper.classList.add('hidden');
            modal.style.transform = 'scale(1) translateY(0)';
        }, 300);
    }

    // Event listeners for drag actions
    closeBtn.addEventListener('mousedown', onDragStart);
    closeBtn.addEventListener('touchstart', onDragStart);

    window.addEventListener('mousemove', onDragMove);
    window.addEventListener('touchmove', onDragMove);

    window.addEventListener('mouseup', onDragEnd);
    window.addEventListener('touchend', onDragEnd);

    document.querySelectorAll('.btn-open-settings').forEach(button => {
        button.addEventListener('click', function() {
            const openSettings = document.querySelector('#open-settings');
            const openSettingsIcon = document.querySelector('.open-settings-icon');
            const closeSettingsIcon = document.querySelector('.close-settings-icon');

            if (openSettings.classList.contains('hidden')) {
                openSettings.classList.remove('hidden', 'animate-slideUp');
                openSettings.classList.add('animate-slideDown');
            } else {
                openSettings.classList.remove('animate-slideDown');
                openSettings.classList.add('animate-slideUp');
                openSettings.addEventListener('animationend', () => {
                    openSettings.classList.add('hidden');
                }, { once: true });
            }

            openSettingsIcon.classList.toggle('hidden');
            closeSettingsIcon.classList.toggle('hidden');
        });
    });

});

    

</script>