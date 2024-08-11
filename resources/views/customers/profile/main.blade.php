@section('title', 'Profile')
@extends('layouts.customersidebar')

@section('content')
<div class="min-h-screen max-h-fit w-full bg-[#F7F8FA] flex flex-col items-center p-8">
    <div class = "profile w-full h-full flex flex-col shadow-custom-shadow">
    <div class="px-10 profile-section flex flex-col w-full h-2/5 bg-white border-b-[1.5px] border-[#000000]/25 rounded-t-lg relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-1/3 bg-gradient-to-b from-[#CEE1D1] to-[#8ADD81] z-0"></div>
    <div class="relative flex w-full my-12">
        <img src="{{ asset('img/profile-pic.svg') }}" alt="">
        <div class="flex flex-col w-full justify-end ml-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="profile-name font-poppins text-black text-2xl font-semibold">{{$customer->first_name}} {{$customer->last_name}}</h1>
                <a href="/settings" class = "bg-white rounded-2xl w-fit mt-[2px] py-[4px] flex justify-center items-center gap-2 px-3">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7 7H6C5.46957 7 4.96086 7.21071 4.58579 7.58579C4.21071 7.96086 4 8.46957 4 9V18C4 18.5304 4.21071 19.0391 4.58579 19.4142C4.96086 19.7893 5.46957 20 6 20H15C15.5304 20 16.0391 19.7893 16.4142 19.4142C16.7893 19.0391 17 18.5304 17 18V17" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 5.00011L19 8.00011M20.385 6.58511C20.7788 6.19126 21.0001 5.65709 21.0001 5.10011C21.0001 4.54312 20.7788 4.00895 20.385 3.61511C19.9912 3.22126 19.457 3 18.9 3C18.343 3 17.8088 3.22126 17.415 3.61511L9 12.0001V15.0001H12L20.385 6.58511Z" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h1 class="text-black font-poppins font-medium text-sm">EDIT PROFILE</h1>
                </a>
               
            </div>
            <div class="flex items-center gap-10 mb-1">
                <h1 class="font-poppins text-sm text-[#8D8D8D] font-medium pr-[5px]">Email address</h1>
                <h1 class="profile-email font-poppins font-medium text-[#222222] text-sm items-center">{{$customer->email}}</h1>
            </div>
            <div class="flex items-center gap-10 mb-2">
                <h1 class="font-poppins text-sm text-[#8D8D8D] font-medium">Phone Number</h1>
                <h1 class="profile-number font-poppins font-medium text-[#222222] text-sm items-center">{{$customer->phone_number}}</h1>
            </div>
        </div>
    </div>
    <div class="tabs grid grid-cols-5 relative mb-14">
        <button class="border-r-[2px] group planted text-base font-poppins font-bold text-[#76B583] flex place-items-center pt-2 pb-1 max-md:justify-center" data-tab-target="#trees-planted">
            <img src="{{ asset('img/Seed-Img.svg') }}" alt="" class = "max-md:hidden">
            <div class = "flex flex-col max-md:items-center">
                <h1 class="flex flex-start text-center md:text-left text-sm xl:text-base lg:max-xl:text-sm">Trees Planted</h1>
                <h1 class="text-2xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">7</h1>
            </div>
        </button>
        <button class="border-r-[2px] group planted font-poppins text-[#76B583] font-bold flex place-items-center pt-2 pb-1 max-md:justify-center" data-tab-target="#trees-planting">
            <img src="{{ asset('img/Planting-Img.svg') }}" alt="" class = "max-md:hidden">
            <div class = "flex flex-col max-md:items-center">
                <h1 class="flex flex-start text-center md:text-left text-sm xl:text-base lg:max-xl:text-sm">Trees Planting</h1>
                <h1 class="text-2xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">6</h1>
            </div>
        </button>
        <button class="border-r-[2px] group planted font-poppins text-[#76B583] font-bold flex place-items-center pt-2 pb-1 max-md:justify-center" data-tab-target="#trees-growing">
            <img src="{{ asset('img/Plant-Img.svg') }}" alt="" class = "max-md:hidden">
            <div class = "flex flex-col max-md:items-center">
                <h1 class="flex flex-start text-center md:text-left text-sm xl:text-base lg:max-xl:text-sm">Trees Growing</h1>
                <h1 class="text-2xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">5</h1>
            </div>
        </button>
        <button class="border-r-[2px] group planted font-poppins text-[#76B583] font-bold flex place-items-center pt-2 pb-1 max-md:justify-center" data-tab-target="#tree-growers">
            <img src="{{ asset('img/Planter-Img.svg') }}" alt="" class = "max-md:hidden">
            <div class = "flex flex-col max-md:items-center">
                <h1 class="flex flex-start text-center md:text-left text-sm xl:text-base lg:max-xl:text-sm">Tree Growers</h1>
                <h1 class="text-2xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">4</h1>
            </div>
        </button>
        <button class="group planted font-poppins text-[#76B583] font-bold flex place-items-center pt-2 pb-1 max-md:justify-center" data-tab-target="#your-orders">
            <img src="{{ asset('img/Order-Img.svg') }}" alt="" class = "max-md:hidden">
            <div class = "flex flex-col max-md:items-center">
                <h1 class="flex flex-start text-center md:text-left text-sm xl:text-base lg:max-xl:text-sm">Your Orders</h1>
                <h1 class="text-2xl lg:text-2xl xl:text-3xl font-bold flex flex-start ">3</h1>
            </div>
        </button>
    </div>
</div>
        <div class="certificates-section bg-white w-full h-full rounded-b-lg px-10 pb-10">
            <h1 class="mt-12 font-poppins text-xl font-semibold">Your Certificates</h1>
            <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg my-8">
                <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2"alt=""></button>
                <input id="plant-search" type="text" class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins" placeholder="Search for a tree">
                <button class = "filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4" alt=""></button>
            </div>
           
            
     
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-2 mt-5 w-full">
            @for ($i = 0; $i <8; $i++)
                <div class="certificate shadow-custom-shadow items-center justify-center flex flex-col h-fit w-full bg-white rounded-md border-2 px-[14px] py-2 pb-2">
                    <div class="certificate-picture w-full h-full flex justify-center">
                    <img src="{{ asset('img/certificate.svg') }}" class="w-full object-contain" alt="">
                    </div>
                    <h1 class ="certificate-name font-poppins text-sm font-medium self-start my-2">Certificate Name</h1>
                    <div class="certificate-info flex justify-between w-full">
                        <h1 class="certificate-date font-poppins text-[#8D8D8D] font-normal text-xs">01 March, 2024</h1>
                        <h1 class="certificate-time font-poppins text-[#8D8D8D] font-normal text-xs">9:23 PM</h1>
                    </div>
                    <div class="certificate-inputs flex w-full justify-center items-center mt-6">
                        <button class="print flex justify-center items-center border-r-2 w-full px-2">
                            <img src="{{ asset('img/print.svg') }}" alt="">
                            <!-- <h1 class="font-poppins text-[#000000]/75 max-xl:hidden text-xs ml-1 pr-4">Print</h1> -->
                        </button>
                        <button class="share border-r-2 flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/share.svg') }}" alt="">
                            <!-- <h1 class="font-poppins text-[#000000]/75 max-xl:hidden text-xs ml-1 pr-4">Share</h1> -->
                        </button>
                        <button class="download flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/download.svg') }}" alt="">
                            <!-- <h1 class="font-poppins text-[#000000]/75 max-xl:hidden text-xs ml-1 mr-2">Download</h1> -->
                        </button>
                    </div>
                </div>
            @endfor
            </div>
            
        </div>
    </div>
    
</div>
@endsection