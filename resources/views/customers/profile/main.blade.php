@section('title', 'Profile')
@extends('layouts.customersidebar')

@section('content')
<div class="min-h-screen h-[1300px] w-full bg-[#F7F8FA] flex flex-col items-center p-8">
    <div class = "profile w-full h-full flex flex-col shadow-xl">
    <div class="px-10 profile-section flex flex-col w-full h-2/5 bg-white border-b-[1.5px] border-[#000000]/25 rounded-t-lg relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-1/3 bg-gradient-to-b from-[#CEE1D1] to-[#8ADD81] z-0"></div>
    <div class="relative flex w-full my-12">
        <img src="{{ asset('img/profile-pic.svg') }}" alt="">
        <div class="flex flex-col w-full justify-end ml-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="profile-name font-poppins text-black text-2xl font-semibold">{{$customer->first_name}} {{$customer->last_name}}</h1>
                <button class=" bg-white rounded-2xl w-[128px] mt-[2px] py-[4px]"><a href="/settings">
                <h1 class="text-black font-poppins font-medium text-sm">EDIT PROFILE</h1>
                </a>
                </button>
            </div>
            <div class="flex items-center gap-12 mb-1">
                <h1 class="font-poppins text-sm text-[#8D8D8D] font-medium">Email address</h1>
                <h1 class="profile-email font-poppins font-medium text-[#222222] text-sm items-center">{{$customer->email}}</h1>
            </div>
            <div class="flex items-center gap-10 mb-2">
                <h1 class="font-poppins text-sm text-[#8D8D8D] font-medium">Phone Number</h1>
                <h1 class="profile-number font-poppins font-medium text-[#222222] text-sm items-center">{{$customer->phone_number}}</h1>
            </div>
        </div>
    </div>
    <div class="tabs grid grid-cols-5 relative">
        <button class="border-r-[2px] group planted text-base font-poppins font-bold text-[#76B583] flex place-items-center pt-2 pb-1" data-tab-target="#trees-planted">
            <img src="{{ asset('img/Seed-Img.svg') }}" alt="">
            <div>
                <h1 class="flex flex-start">Trees Planted</h1>
                <h1 class="text-3xl font-bold flex flex-start">7</h1>
            </div>
        </button>
        <button class="border-r-[2px] group planted font-poppins text-[#76B583] font-bold flex place-items-center pt-2 pb-1" data-tab-target="#trees-planting">
            <img src="{{ asset('img/Planting-Img.svg') }}" alt="">
            <div>
                <h1 class="flex flex-start">Trees Planting</h1>
                <h1 class="text-3xl font-bold flex flex-start">6</h1>
            </div>
        </button>
        <button class="border-r-[2px] group planted font-poppins text-[#76B583] font-bold flex place-items-center pt-2 pb-1" data-tab-target="#trees-growing">
            <img src="{{ asset('img/Plant-Img.svg') }}" alt="">
            <div>
                <h1 class="flex flex-start">Trees Growing</h1>
                <h1 class="text-3xl font-bold flex flex-start">5</h1>
            </div>
        </button>
        <button class="border-r-[2px] group planted font-poppins text-[#76B583] font-bold flex place-items-center pt-2 pb-1" data-tab-target="#tree-growers">
            <img src="{{ asset('img/Planter-Img.svg') }}" alt="">
            <div>
                <h1 class="flex flex-start">Tree-Growers</h1>
                <h1 class="text-3xl font-bold flex flex-start">4</h1>
            </div>
        </button>
        <button class="group planted font-poppins text-[#76B583] font-bold flex place-items-center pt-2 pb-1" data-tab-target="#your-orders">
            <img src="{{ asset('img/Order-Img.svg') }}" alt="">
            <div>
                <h1 class="flex flex-start">Your Orders</h1>
                <h1 class="text-3xl font-bold flex flex-start">3</h1>
            </div>
        </button>
    </div>
</div>
        <div class="certificates-section bg-white w-full h-full rounded-b-lg px-10">
            <h1 class="mt-12 font-poppins text-xl font-semibold">Your Certificates</h1>
            <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg my-8">
                <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2"alt=""></button>
                <input id="plant-search" type="text" class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins" placeholder="Search for a tree">
                <button class = "filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4" alt=""></button>
            </div>
            <div class="flex flex-wrap gap-3.5 mt-5">
                <div class="certificate shadow-xl items-center flex flex-col h-[294px] w-[292px] bg-white rounded-md border-2 px-[14px] py-2">
                    <div class="certificate-picture w-[260px] h-[160px] object-contain flex justify-center border-2">
                    <img src="{{ asset('img/certificate.svg') }}" class="" alt="">
                    </div>
                    <h1 class ="certificate-name font-poppins text-sm font-medium self-start my-2">Certificate Name</h1>
                    <div class="certificate-info flex justify-between w-full">
                        <h1 class="certificate-date font-poppins text-[#8D8D8D] font-normal text-xs">01 March, 2024</h1>
                        <h1 class="certificate-time font-poppins text-[#8D8D8D] font-normal text-xs">9:23 PM</h1>
                    </div>
                    <div class="certificate-inputs grid grid-cols-3 gap-4 w-full justify-items-center mt-6">
                        <button class="print flex justify-center items-center border-r-2 w-full px-2">
                            <img src="{{ asset('img/print.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1">Print</h1>
                        </button>
                        <button class="share border-r-2 flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/share.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1 pr-4">Share</h1>
                        </button>
                        <button class="download flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/download.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1">Download</h1>
                        </button>
                    </div>
                </div>
                <div class="certificate shadow-xl items-center flex flex-col h-[294px] w-[292px] bg-white rounded-md border-2 px-[14px] py-2">
                    <div class="certificate-picture w-[260px] h-[160px] object-contain flex justify-center border-2">
                    <img src="{{ asset('img/certificate.svg') }}" class="" alt="">
                    </div>
                    <h1 class ="certificate-name font-poppins text-sm font-medium self-start my-2">Certificate Name</h1>
                    <div class="certificate-info flex justify-between w-full">
                        <h1 class="certificate-date font-poppins text-[#8D8D8D] font-normal text-xs">01 March, 2024</h1>
                        <h1 class="certificate-time font-poppins text-[#8D8D8D] font-normal text-xs">9:23 PM</h1>
                    </div>
                    <div class="certificate-inputs grid grid-cols-3 gap-4 w-full justify-items-center mt-6">
                        <button class="print flex justify-center items-center border-r-2 w-full px-2">
                            <img src="{{ asset('img/print.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1">Print</h1>
                        </button>
                        <button class="share border-r-2 flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/share.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1 pr-4">Share</h1>
                        </button>
                        <button class="download flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/download.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1">Download</h1>
                        </button>
                    </div>
                </div>
                <div class="certificate shadow-xl items-center flex flex-col h-[294px] w-[292px] bg-white rounded-md border-2 px-[14px] py-2">
                    <div class="certificate-picture w-[260px] h-[160px] object-contain flex justify-center border-2">
                    <img src="{{ asset('img/certificate.svg') }}" class="" alt="">
                    </div>
                    <h1 class ="certificate-name font-poppins text-sm font-medium self-start my-2">Certificate Name</h1>
                    <div class="certificate-info flex justify-between w-full">
                        <h1 class="certificate-date font-poppins text-[#8D8D8D] font-normal text-xs">01 March, 2024</h1>
                        <h1 class="certificate-time font-poppins text-[#8D8D8D] font-normal text-xs">9:23 PM</h1>
                    </div>
                    <div class="certificate-inputs grid grid-cols-3 gap-4 w-full justify-items-center mt-6">
                        <button class="print flex justify-center items-center border-r-2 w-full px-2">
                            <img src="{{ asset('img/print.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1">Print</h1>
                        </button>
                        <button class="share border-r-2 flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/share.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1 pr-4">Share</h1>
                        </button>
                        <button class="download flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/download.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1">Download</h1>
                        </button>
                    </div>
                </div>
                <div class="certificate shadow-xl items-center flex flex-col h-[294px] w-[292px] bg-white rounded-md border-2 px-[14px] py-2">
                    <div class="certificate-picture w-[260px] h-[160px] object-contain flex justify-center border-2">
                    <img src="{{ asset('img/certificate.svg') }}" class="" alt="">
                    </div>
                    <h1 class ="certificate-name font-poppins text-sm font-medium self-start my-2">Certificate Name</h1>
                    <div class="certificate-info flex justify-between w-full">
                        <h1 class="certificate-date font-poppins text-[#8D8D8D] font-normal text-xs">01 March, 2024</h1>
                        <h1 class="certificate-time font-poppins text-[#8D8D8D] font-normal text-xs">9:23 PM</h1>
                    </div>
                    <div class="certificate-inputs grid grid-cols-3 gap-4 w-full justify-items-center mt-6">
                        <button class="print flex justify-center items-center border-r-2 w-full px-2">
                            <img src="{{ asset('img/print.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1">Print</h1>
                        </button>
                        <button class="share border-r-2 flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/share.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1 pr-4">Share</h1>
                        </button>
                        <button class="download flex justify-center items-center w-full px-2">
                            <img src="{{ asset('img/download.svg') }}" alt="">
                            <h1 class="font-poppins text-[#000000]/75 text-xs ml-1">Download</h1>
                        </button>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
</div>
@endsection