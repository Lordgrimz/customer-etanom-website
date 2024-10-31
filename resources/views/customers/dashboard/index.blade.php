@extends('layouts.customersidebar')
@section('title', 'Dashboard')
@section('scripts')
@vite(['resources/js/dashboard.js'])
@endsection

@section('content')


<div class="advertisement bg-[#C9EFD0] w-full h-[210px] py-6 px-8 relative overflow-hidden 2xl:px-12 hidden lg:block">
    @include('customers.dashboard.advertisement-content')
</div>





<div class="dashboard-content w-full flex-1 2xl:px-[16px] bg-white pb-12">
    <div class="tab-section bg-gray rounded-lg h-full min-h-screen w-full flex flex-col bg-white">
        <div id="tab-div" class="relative mx-3 sm:mt-8">
            <button id="scroll-left" class="absolute left-0 top-[55%] transform -translate-y-1/2 z-10 bg-white p-1 sm:p-2 max-sm:h-6 max-sm:w-6 sm:h-12 sm:w-12 rounded-full shadow-md hidden">
                <svg class="h-full w-full" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect class="h-full w-full" rx="20" fill="#D9D9D9" fill-opacity="0.5" />
                    <path d="M22 15L17 20L22 25" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>


            <div id="tabs-container" class="tabs flex flex-nowrap gap-3 sm:gap-4 overflow-x-auto scrollbar-hidden relative sm:mx-5 sm:mt-4 max-sm:pt-3">


                <button
                    class="dashboard-tab group shadow-custom-shadow hover:text-white min-w-[110px] sm:min-w-[228px] xl:w-full hover:bg-tab planted font-xs font-poppins font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-lg"
                    data-tab-target="#trees-planted">
                    <img src="{{ asset('img/Seed-Img.svg') }}" class="max-sm:h-6 group-hover:animate-bounce" alt="">
                    <div class="">
                        <h1 class="flex flex-start text-left max-sm:text-[9px]">Trees Planted</h1>
                        <h1 class="text-3xl font-bold flex flex-start max-sm:text-xs">7</h1>
                    </div>
                </button>
                <button
                    class="dashboard-tab group shadow-custom-shadow hover:text-white min-w-[110px] sm:min-w-[228px] xl:w-full hover:bg-tab planted font-xs font-poppins text-tab font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-lg"
                    data-tab-target="#trees-planting">
                    <img src="{{ asset('img/Planting-Img.svg') }}" class="max-sm:h-6 group-hover:animate-bounce" alt="">
                    <div class="">
                        <h1 class="flex flex-start text-left max-sm:text-[9px]">Trees Planting</h1>
                        <h1 class="text-3xl font-bold flex flex-start max-sm:text-xs">6</h1>
                    </div>
                </button>
                <button
                    class="dashboard-tab group shadow-custom-shadow hover:text-white min-w-[110px] sm:min-w-[228px] xl:w-full hover:bg-tab planted font-xs font-poppins text-tab font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-lg"
                    data-tab-target="#trees-growing">
                    <img src="{{ asset('img/Plant-Img.svg') }}" class="max-sm:h-6 group-hover:animate-bounce" alt="">
                    <div class="">
                        <h1 class="flex flex-start text-left max-sm:text-[9px]">Trees Growing</h1>
                        <h1 class="text-3xl font-bold flex flex-start max-sm:text-xs">5</h1>
                    </div>
                </button>
                <button
                    class="dashboard-tab group shadow-custom-shadow hover:text-white min-w-[110px] sm:min-w-[228px] xl:w-full hover:bg-tab planted font-xs font-poppins text-tab font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-lg"
                    data-tab-target="#tree-growers">
                    <img src="{{ asset('img/Planter-Img.png') }}" class="max-sm:h-6 group-hover:animate-bounce" alt="">
                    <div class="">
                        <h1 class="flex flex-start text-left max-sm:text-[9px]">Tree-Growers</h1>
                        <h1 class="text-3xl font-bold flex flex-start max-sm:text-xs">{{ $planterCount }}</h1>
                    </div>
                </button>
                <button
                    class="dashboard-tab group shadow-custom-shadow hover:text-white min-w-[110px] sm:min-w-[228px] xl:w-full hover:bg-tab planted font-xs font-poppins text-tab font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-lg"
                    data-tab-target="#your-orders">
                    <img src="{{ asset('img/Order-Img.svg') }}" class="max-sm:h-6 group-hover:animate-bounce" alt="">
                    <div class="">
                        <h1 class="flex flex-start text-left max-sm:text-[9px]">Your Orders</h1>
                        <h1 class="text-3xl font-bold flex flex-start max-sm:text-xs">3</h1>
                    </div>
                </button>
            </div>
            <button id="scroll-right" class="absolute right-0 top-[55%] transform -translate-y-1/2 z-10 bg-white p-1 sm:p-2 max-sm:h-6 max-sm:w-6 sm:h-12 sm:w-12 rounded-full shadow-md hidden">
                <svg class="w-full h-full" width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="40" height="40" rx="20" transform="matrix(-1 0 0 1 40 0)" fill="#D9D9D9" fill-opacity="0.5" />
                    <path d="M18 15L23 20L18 25" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>

        <div class="mt-3 sm:mt-9 max-sm:bg-[#F7F8FA] max-sm:pb-12">
            <div id="trees-planted" class="tab-content hidden h-fit mx-3 sm:mx-8 pt-3">
                <div class="flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
                    <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                            alt=""></button>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-4 mt-3 sm:mt-8 w-full">
                    @for ($i = 0; $i < 5; $i++)
                        <div
                        class="card flex flex-col w-full h-fit pb-1 border-white rounded-b-lg shadow-custom-shadow font-poppins bg-white">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5 font-poppins">
                            <h1 class="text-xs sm:text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                                <h1 class="price text-[10px] sm:text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex items-center">
                                <img src="{{ asset('img/Pin-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px] pt-[3px] self-start" alt="">
                                <h1 class="location text-[10px] sm:text-sm font-normal font-poppins">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px] pt-[3px]" alt="">
                                <h1 class="tree-type location text-[10px] sm:text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}" class="group-hover:animate-bounce mr-2.5 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                                <h1 class="planter-name tree-type location text-[10px] sm:text-sm font-normal">Planter Name</h1>
                            </div>
                            <button class="flex items-center justify-center border-[2px] bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribed self-center max-sm:w-[80%]">
                                <h1 class="text-white font-poppins font-bold text-xs sm:text-base">SUBSCRIBED</h1>
                            </button>
                        </div>
                </div>
                @endfor

                @for ($i = 0; $i < 8; $i++)
                    <div
                    class="card flex flex-col w-full h-fit pb-1 border-white rounded-b-lg shadow-custom-shadow font-poppins bg-white">
                    <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                    <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                        <h1 class="text-xs sm:text-lg font-semibold">Tree Name</h1>
                        <div class="flex">
                            <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]"
                                alt="">
                            <h1 class="price text-[10px] sm:text-sm font-normal">Tree Price</h1>
                        </div>
                        <div class="flex">
                            <img src="{{ asset('img/Pin-Icon.svg') }}"
                                class="group-hover:animate-bounce mr-2 self-start pt-1 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                            <h1 class="location text-[10px] sm:text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                        </div>
                        <div class="flex">
                            <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]"
                                alt="">

                            <h1 class="tree-type location text-[10px] sm:text-sm font-normal">Tree Type</h1>
                        </div>
                        <div class="flex">
                            <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                class="group-hover:animate-bounce mr-2.5 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                            <h1 class="planter-name tree-type location text-[10px] sm:text-sm font-normal">Planter Name</h1>
                        </div>

                        <button
                            class="flex items-center justify-center border-[2px] border-[#EF6713] bg-white rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe self-center max-sm:w-[80%]">
                            <h1 class="text-[#EF6713] font-poppins font-bold text-xs sm:text-base">SUBSCRIBE</h1>
                        </button>
                    </div>
            </div>
            @endfor
        </div>
    </div>
    <div id="trees-planting" class="tab-content hidden h-fit mx-3 sm:mx-8 pt-3">
        <div class="flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
            <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
            <input id="plant-search" type="text"
                class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
                placeholder="Search for a tree">
            <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                    alt=""></button>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-4 mt-3 sm:mt-8 w-full">
            @for ($i = 0; $i < 8; $i++)
                <div
                class="card flex flex-col w-full h-fit pb-1 border-white rounded-b-lg shadow-custom-shadow font-poppins bg-white">
                <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                    <h1 class="text-xs sm:text-lg font-semibold">Tree Name</h1>
                    <div class="flex">
                        <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]"
                            alt="">
                        <h1 class="price text-[10px] sm:text-sm font-normal">Tree Price</h1>
                    </div>
                    <div class="flex">
                        <img src="{{ asset('img/Pin-Icon.svg') }}"
                            class="group-hover:animate-bounce mr-2 self-start pt-1 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                        <h1 class="location text-[10px] sm:text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                    </div>
                    <div class="flex">
                        <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]"
                            alt="">

                        <h1 class="tree-type location text-[10px] sm:text-sm font-normal">Tree Type</h1>
                    </div>
                    <div class="flex">
                        <img src="{{ asset('img/mdi_person-outline.svg') }}"
                            class="group-hover:animate-bounce mr-2.5 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                        <h1 class="planter-name tree-type location text-[10px] sm:text-sm font-normal">Planter Name</h1>
                    </div>

                    <button
                        class="flex items-center justify-center border-[2px] border-[#F14336] bg-white rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe self-center max-sm:w-[80%]">
                        <h1 class="text-[#F14336] font-poppins font-bold text-xs sm:text-base">SUBSCRIBE</h1>
                    </button>
                </div>
        </div>
        @endfor
        @for ($i = 0; $i < 8; $i++)
            <div
            class="card flex flex-col w-full h-fit pb-1 border-white rounded-b-lg shadow-custom-shadow font-poppins bg-white">
            <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
            <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                <h1 class="text-xs sm:text-lg font-semibold">Tree Name</h1>
                <div class="flex">
                    <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]"
                        alt="">
                    <h1 class="price text-[10px] sm:text-sm font-normal">Tree Price</h1>
                </div>
                <div class="flex">
                    <img src="{{ asset('img/Pin-Icon.svg') }}"
                        class="group-hover:animate-bounce mr-2 self-start pt-1 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                    <h1 class="location text-[10px] sm:text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                </div>
                <div class="flex">
                    <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]"
                        alt="">

                    <h1 class="tree-type location text-[10px] sm:text-sm font-normal">Tree Type</h1>
                </div>
                <div class="flex">
                    <img src="{{ asset('img/mdi_person-outline.svg') }}"
                        class="group-hover:animate-bounce mr-2.5 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                    <h1 class="planter-name tree-type location text-[10px] sm:text-sm font-normal">Planter Name</h1>
                </div>

                <button
                    class="flex items-center justify-center border-[2px] border-[#FFC107] bg-white rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe self-center max-sm:w-[80%]">
                    <h1 class="text-[#FFC107] font-poppins font-bold text-xs sm:text-base">SUBSCRIBE</h1>
                </button>
            </div>
    </div>
    @endfor
</div>

</div>
<div id="trees-growing" class="tab-content hidden h-auto mx-3 sm:mx-8 pt-3">
    <div class="flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
        <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
        <input id="plant-search" type="text"
            class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
            placeholder="Search for a tree">
        <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                alt=""></button>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-4 mt-3 sm:mt-8 w-full">
        @for ($i = 0; $i < 5; $i++)
            <div
            class="card flex flex-col w-full h-fit pb-1 border-white rounded-b-lg shadow-custom-shadow font-poppins bg-white">
            <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
            <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5 font-poppins">
                <h1 class="text-xs sm:text-lg font-semibold">Tree Name</h1>
                <div class="flex">
                    <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                    <h1 class="price text-[10px] sm:text-sm font-normal">Tree Price</h1>
                </div>
                <div class="flex items-center">
                    <img src="{{ asset('img/Pin-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px] self-start pt-[3px]" alt="">
                    <h1 class="location text-[10px] sm:text-sm font-normal font-poppins">Naawan, Misamis Oriental, Philippines</h1>
                </div>
                <div class="flex">
                    <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                    <h1 class="tree-type location text-[10px] sm:text-sm font-normal">Tree Type</h1>
                </div>
                <div class="flex">
                    <img src="{{ asset('img/mdi_person-outline.svg') }}" class="group-hover:animate-bounce mr-2.5 max-sm:h-[14px] max-sm:w-[14px]" alt="">
                    <h1 class="planter-name tree-type location text-[10px] sm:text-sm font-normal">Planter Name</h1>
                </div>
                <button class="flex items-center justify-center border-[2px] bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribed self-center max-sm:w-[80%]">
                    <h1 class="text-white font-poppins font-bold text-xs sm:text-base">SUBSCRIBED</h1>
                </button>
            </div>
    </div>
    @endfor
</div>

</div>
<div id="tree-growers" class="tab-content hidden mx-3 sm:mx-8 pt-3">
    <div class="flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
        <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
        <input id="plant-search" type="text"
            class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
            placeholder="Search for a tree">
        <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                alt=""></button>
    </div>
    <div class="grid grid-cols-1 gap-x-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 sm:gap-x-4 sm:mt-6 w-full">
        @forelse($planters as $planter)
            <div class="max-sm:p-4 card flex sm:flex-col flex-row justify-center items-center sm:pb-4 mt-3 sm:mt-4 shadow-custom-shadow rounded-lg font-poppins max-sm:bg-white h-fit">
                <img src="{{ asset('img/tree-grower.svg') }}" class="hidden sm:block sm:w-[145px] sm:h-[145px]" alt="">
                <div class="flex w-full h-full gap-4">
                    <img src="{{ asset('img/mobile-tree-grower.svg') }}" class="sm:hidden max-sm:w-[80px] max-sm:h-[80px]" alt="">
                    <div class="card-content flex flex-col items-start justify-center sm:items-center h-full w-full sm:px-5 gap-0.5 relative">
                        <h1 class="text-sm sm:text-lg font-semibold max-sm:pl-1">{{$planter->first_name}} {{$planter->last_name}}</h1>
                        <div class="flex items-center justify-start w-full">
                            <img src="{{ asset('img/Pin-Icon.svg') }}" class="group-hover:animate-bounce mr-2 self-start sm:pt-1 max-sm:w-4 max-sm:h-4" alt="">
                            <h1 class="location text-[10px] sm:text-sm font-normal">{{$planter->address}}</h1>
                        </div>
                        <div class="flex items-center justify-start w-full">
                            <img src="{{ asset('img/mdi_person-outline.svg') }}" class="group-hover:animate-bounce mr-2 self-start max-sm:w-4 max-sm:h-4" alt="">
                            <h1 class="planter-name tree-type location text-[10px] sm:text-sm font-normal">{{$planter->association ?? 'No Association'}}</h1>
                        </div>
                        <hr class="hidden sm:block border-t border-[#000000]/15 w-full mt-4">
                        <button class="hidden sm:block text-center border-[1px] border-black bg-[#E1E1E1]/55 rounded-xl w-full mt-[8px] py-[4px]">
                            <h1 class="text-black/75 font-poppins font-medium text-sm">Send Message</h1>
                        </button>
                        <button class="hidden sm:block text-center border-[1px] border-black bg-white rounded-xl w-full mt-[8px] py-[4px]">
                            <h1 class="text-black/75 font-poppins font-medium text-sm">Call Now</h1>
                        </button>
                        <button class="sm:hidden absolute top-0 right-6">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="20" height="20" rx="10" fill="white" />
                                <rect x="0.5" y="0.5" width="19" height="19" rx="9.5" stroke="black" stroke-opacity="0.5" />
                                <g clip-path="url(#clip0_2419_5501)">
                                    <path d="M13 5.5C13.5304 5.5 14.0391 5.71071 14.4142 6.08579C14.7893 6.46086 15 6.96957 15 7.5V11.5C15 12.0304 14.7893 12.5391 14.4142 12.9142C14.0391 13.2893 13.5304 13.5 13 13.5H10.638L8.257 14.9285C8.18529 14.9715 8.10394 14.9959 8.02039 14.9993C7.93683 15.0028 7.85374 14.9853 7.77873 14.9483C7.70371 14.9113 7.63917 14.8561 7.591 14.7878C7.54283 14.7194 7.51257 14.6401 7.503 14.557L7.5 14.5V13.5H7C6.48688 13.5 5.99339 13.3028 5.62159 12.9491C5.2498 12.5955 5.02816 12.1125 5.0025 11.6L5 11.5V7.5C5 6.96957 5.21071 6.46086 5.58579 6.08579C5.96086 5.71071 6.46957 5.5 7 5.5H13ZM11 10H8C7.86739 10 7.74021 10.0527 7.64645 10.1464C7.55268 10.2402 7.5 10.3674 7.5 10.5C7.5 10.6326 7.55268 10.7598 7.64645 10.8536C7.74021 10.9473 7.86739 11 8 11H11C11.1326 11 11.2598 10.9473 11.3536 10.8536C11.4473 10.7598 11.5 10.6326 11.5 10.5C11.5 10.3674 11.4473 10.2402 11.3536 10.1464C11.2598 10.0527 11.1326 10 11 10ZM12 8H8C7.86739 8 7.74021 8.05268 7.64645 8.14645C7.55268 8.24021 7.5 8.36739 7.5 8.5C7.5 8.63261 7.55268 8.75979 7.64645 8.85355C7.74021 8.94732 7.86739 9 8 9H12C12.1326 9 12.2598 8.94732 12.3536 8.85355C12.4473 8.75979 12.5 8.63261 12.5 8.5C12.5 8.36739 12.4473 8.24021 12.3536 8.14645C12.2598 8.05268 12.1326 8 12 8Z" fill="black" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2419_5501">
                                        <rect width="12" height="12" fill="white" transform="translate(4 4)" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                        <button class="sm:hidden absolute top-0 right-0">
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="20" height="20" rx="10" fill="white" />
                                <rect x="0.5" y="0.5" width="19" height="19" rx="9.5" stroke="black" stroke-opacity="0.5" />
                                <g clip-path="url(#clip0_2419_5507)">
                                    <path d="M12.155 15.6701C11.7045 15.5907 11.1003 15.3161 10.246 14.6195C9.20747 13.77 8.42127 13.0162 7.47662 11.6708C6.56623 10.3715 6.15452 9.56164 5.64334 8.05927C5.0657 6.36288 5.35359 5.57782 5.57671 5.25994C5.84268 4.87988 6.17118 4.68244 6.58267 4.50154C6.81593 4.40141 7.05793 4.32298 7.30558 4.26726C7.33041 4.26141 7.35355 4.25573 7.37421 4.25057C7.49754 4.21924 7.68437 4.17198 7.88899 4.29374C8.02564 4.37447 8.13646 4.50992 8.30535 4.74794C8.65181 5.23551 9.06249 6.25774 9.19415 6.74742C9.28233 7.07735 9.34079 7.29519 9.30121 7.52096C9.25461 7.78525 9.08573 7.96561 8.8856 8.15713C8.84808 8.19312 8.81112 8.22729 8.77528 8.26048C8.55893 8.46032 8.50862 8.52023 8.51301 8.64381C8.52228 8.89224 8.78048 9.67245 9.30031 10.4131C9.82014 11.1538 10.4487 11.6354 10.68 11.729C10.7995 11.7774 10.8746 11.7493 11.1449 11.6094C11.1837 11.5893 11.2235 11.5685 11.265 11.548C11.5433 11.4083 11.7605 11.3131 12.0185 11.3586L12.0199 11.3589C12.2445 11.3985 12.4196 11.5298 12.7098 11.7466C13.0883 12.0294 13.9374 12.7625 14.2795 13.2557C14.446 13.4954 14.5359 13.6455 14.5653 13.8013C14.6096 14.036 14.501 14.1946 14.4296 14.301C14.4177 14.3186 14.4045 14.338 14.3905 14.3595C14.2527 14.5727 14.0957 14.7726 13.9212 14.957C13.6112 15.2807 13.3125 15.521 12.8634 15.641C12.6325 15.7043 12.3903 15.7142 12.155 15.6701Z" fill="black" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_2419_5507">
                                        <rect width="12" height="12" fill="white" transform="translate(5.08398 3) rotate(10)" />
                                    </clipPath>
                                </defs>
                            </svg>
                        </button>
                    </div>
                </div>
        </div>

        @empty
            <div class="flex justify-center items-center w-full h-full">
                <h1 class="text-lg font-semibold">No tree growers found.</h1>
            </div>
    @endforelse
</div>



</div>
<div id="your-orders" class="tab-content hidden">
    <div class="order-tab-section bg-gray rounded-lg sm:px-5 pb-5 w-full flex-grow overflow-y-auto min-h-screen">
        <div class="w-full h-full bg-white max-sm:pt-3 px-3">
            <div class="sm:hidden flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
                <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
                <input id="plant-search" type="text"
                    class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
                    placeholder="Search for a tree">
                <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                        alt=""></button>
            </div>
            <div class="order-tabs flex max-sm:justify-center gap-2 w-full font-poppins font-medium text-lg text-[#000000]/80 max-sm:pt-4">
                <button class="flex flex-col items-center group order-tab w-[130px]" data-tab-target="#pending">
                    <div>
                        <h1 class="pt-2 pb-1 group-hover:text-[#4DA444] max-sm:text-xs">Pending</h1>
                    </div>
                    <div class="order-tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-[#4DA444] border-b-[3px] sm:border-b-[5px] rounded" style="width: calc(100%);"></div>
                </button>
                <button class="flex flex-col items-center group order-tab w-[130px]" data-tab-target="#completed">
                    <div>
                        <h1 class="pt-2 pb-1 group-hover:text-[#4DA444] max-sm:text-xs">Completed</h1>
                    </div>
                    <div class="order-tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-[#4DA444] border-b-[3px] sm:border-b-[5px] rounded" style="width: calc(100%);"></div>
                </button>
                <button class="flex flex-col items-center group order-tab w-[130px]" data-tab-target="#declined">
                    <div>
                        <h1 class="pt-2 pb-1 group-hover:text-[#4DA444] max-sm:text-xs">Declined</h1>
                    </div>
                    <div class="order-tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-[#4DA444] border-b-[3px] sm:border-b-[5px] rounded" style="width: calc(100%);"></div>
                </button>
            </div>
            <hr class="hidden sm:block border-t border-[#7E8684]/50 border-[0.5px] sm:border-[1px] rounded-3xl">
        </div>
        <div class="mt-6 sm:mt-9">
            <div id="pending" class="order-tab-content hidden h-auto sm:px-2.5">
                 <div class="hidden sm:flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
                    <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                            alt=""></button>
                </div>
                <div class="flex flex-col">
                    <div class="hidden sm:flex w-full bg-plantGreen rounded-md py-2 mt-10 px-6">
                        <h1 class="font-poppins font-semibold text-base text-white w-[425px] pl-4">Tree(s)</h1>
                        <div class="grid grid-cols-5 w-full justify-items-start">
                            <h1 class="font-poppins font-semibold text-base text-white">Type</h1>
                            <h1 class="font-poppins font-semibold text-base text-white">Location</h1>
                            <h1 class="font-poppins font-semibold text-base text-white">Order ID</h1>
                            <h1 class="font-poppins font-semibold text-base text-white">Quantity</h1>
                            <h1 class="font-poppins font-semibold text-base text-white">Price</h1>
                        </div>
                    </div>
                </div>
                @for ($i = 0; $i < 7; $i++)
                <div
                    class="transaction-card h-fit w-full shadow-custom-shadow sm:border sm:rounded-md sm:mt-6 px-4 sm:px-6 max-sm:bg-white flex flex-col items-center justify-center mb-3">
                    <div class="transaction-header flex justify-between items-center w-full pt-2 sm:px-2">
                        <div class="transaction-profile flex max-sm:items-center ">
                            <img src="{{ asset('img/tree-grower.svg') }}" class="w-[18px] h-[18px] sm:w-[50px] sm:h-[50px]" alt="">
                            <div class="transaction-info flex flex-col font-poppins justify-center ml-1">
                                <h1 class="transaction-name flex items-center gap-4 font-medium sm:font-semibold text-xs sm:text-base max-sm:text-[#606161]">
                                    Tree Planter Name
                                    <svg class = "max-sm:w-4 max-sm:h-4" width="20" height="19" viewBox="0 0 20 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6 6H14M6 10H12M16 1C16.7956 1 17.5587 1.31607 18.1213 1.87868C18.6839 2.44129 19 3.20435 19 4V12C19 12.7956 18.6839 13.5587 18.1213 14.1213C17.5587 14.6839 16.7956 15 16 15H11L6 18V15H4C3.20435 15 2.44129 14.6839 1.87868 14.1213C1.31607 13.5587 1 12.7956 1 12V4C1 3.20435 1.31607 2.44129 1.87868 1.87868C2.44129 1.31607 3.20435 1 4 1H16Z"
                                            stroke="#047857" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </h1>

                                <h1 class="hidden sm:block text-[#8D8D8D] text-sm font-medium">Mapulong Tree Grower's Association</h1>
                            </div>
                        </div>
                        <div
                            class="accepted w-[128px] h-[30px] sm:bg-[#DEFFE4] rounded-3xl flex items-center justify-end sm:justify-center gap-3 mt-1">
                            <svg class = "hidden sm:block" width="10" height="10" viewBox="0 0 10 10" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.75 5C9.75 6.25978 9.24955 7.46796 8.35876 8.35876C7.46796 9.24955 6.25978 9.75 5 9.75C3.74022 9.75 2.53204 9.24955 1.64124 8.35876C0.750445 7.46796 0.25 6.25978 0.25 5C0.25 3.74022 0.750445 2.53204 1.64124 1.64124C2.53204 0.750445 3.74022 0.25 5 0.25C6.25978 0.25 7.46796 0.750445 8.35876 1.64124C9.24955 2.53204 9.75 3.74022 9.75 5Z"
                                    fill="#76B583" />
                            </svg>
                            <h1 class="hidden sm:block font-poppins font-semibold text-sm text-[#76B583]">Accepted</h1>
                            <h1 class="sm:hidden block font-poppins font-normal text-[10px] text-[#C1C1C1]">Order ID: 3620A9</h1>
                        </div>
                    </div>
                    <hr class="hidden sm:block border-t border-[#000000]/15 w-full my-2">
                    <div class="transaction-body flex w-full py-3 justify-between">
                       
                            <div class="tree-info flex w-[425px] sm:ml-2 h-fit">
                                <div class=" h-fit ">
                                    <img src="{{ asset('img/Tree-Img.svg') }}" class="w-[64px] sm:w-[90px] rounded-md" alt="">
                                </div>
                                <div class="flex flex-col text-xs font-poppins ml-4 gap-1">
                                    <h1 class="transaction-tree-type text-[#606161] sm:text-black text-xs sm:text-sm font-semibold sm:font-normal">Lanzones</h1>
                                    <h1 class="transaction-tree-type text-[#606161] sm:text-black text-[10px] sm:text-sm font-medium sm:font-normal sm:hidden">Fruit-bearing</h1>
                                    <h1 class="transaction-tree-type text-[#606161] sm:text-black text-[10px] sm:text-sm font-medium sm:font-normal sm:hidden">Naawan, Misamis Oriental,
                                    Philippines</h1>
                                    <h1 class="hidden sm:block transaction-tree-id text-sm text-[#AFB0B0] font-semibold">Tree ID: 249</h1>
                                
                                </div>
                            </div>


                            <div class="hidden sm:grid grid-cols-5 w-full">
                                <h1 class="font-poppins font-normal text-sm text-black">Fruit-bearing</h1>
                                <h1 class="font-poppins font-normal text-sm text-black">Naawan, Misamis Oriental,
                                    Philippines</h1>
                                <h1 class="font-poppins font-normal text-sm text-black">365426</h1>
                                <h1 class="font-poppins font-normal text-sm text-black">x1</h1>
                                <h1 class="font-poppins font-normal text-sm text-black">P 100.00</h1>
                            </div>
                       
                            <div class="sm:hidden quantity-price text-xs h-full flex flex-col pt-5 gap-1">
                                <h1 class="font-poppins font-normal text-[10px] text-[#606161]">x1</h1>
                                <h1 class="font-poppins font-normal text-[10px] text-[#EF6713]">P100.00</h1>
                            </div>
                    </div>
                    <hr class="border-t max-sm:border-t-[3px] border-[#F7F8FA] sm:border-[#000000]/15 w-full mb-1 sm:my-2">
                    <div class="transaction-footer pt-2 pb-6 sm:ml-3 sm:pr-1 flex max-sm:text-[#606161] text-xs w-full items-center justify-center">
                        <div class="payment-info font-poppins flex w-[400px] items-center justify-start gap-2">
                            <h1 class="sm:text-black font-poppins text-[10px] sm:text-sm font-medium sm:font-bold">Payment:</h1>
                            <img src="{{ asset('img/gcash.svg') }}" class="payment-mode max-sm:w-[50px]" alt="">

                            <h1 class="payment-date font-poppins text-[10px] sm:text-sm font-medium text-[#8D8D8D]">7/11/24</h1>
                            <h1 class="payment-time font-poppins text-[10px] sm:text-sm font-medium text-[#8D8D8D]">4:20pm</h1>
                        </div>
                        <div class="max-sm:hidden total-price-info items-center w-full grid grid-cols-5">
                            <h1></h1>
                            <h1></h1>
                            <h1></h1>
                            <h1 class="total-label text-sm font-poppins font-bold">Total Price: </h1>
                            <h1 class="total-price text-sm font-poppins font-medium">P 300.00</h1>
                        </div>
                        <div class="sm:hidden mobile-order-total font-poppins text-xs flex w-full gap-1 justify-end">
                            <h1 class="total-label text-[10px] font-poppins font-normal text-[#606161]">Order Total: </h1>
                            <h1 class="total-price text-[10px] font-poppins font-normal text-[#EF6713]">P300.00</h1>
                        </div>
                    </div>

                </div>
                @endfor
            </div>
        </div>
        <div id="completed" class="order-tab-content text-2xl hidden h-fit mx-3">
            <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2" alt=""></button>
                <input id="plant-search" type="text" class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins" placeholder="Search for a Hard">
                <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4" alt=""></button>

            </div>


        </div>
        <div id="declined" class="order-tab-content text-2xl hidden h-fit mx-3">
            <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2" alt=""></button>
                <input id="plant-search" type="text" class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins" placeholder="Search for a Fruit">
                <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4" alt=""></button>

            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>
</div>
<div class="modal-wrapper fixed z-10 inset-0 hidden">
    <div
        class="modal-bg flex flex-col items-center justify-center min-h-screen bg-gray-500/75 max-h-full transition-opacity duration-300 ease-in-out opacity-0">
        <div
            class="modal flex flex-col w-full lg:w-[80%] xl:w-[70%] h-full sm:h-fit bg-white sm:px-10 py-5 rounded-md relative transform scale-95 transition-transform duration-300 ease-in-out overflow-y-auto">
            <div class="view-images flex font-poppins sm:justify-between items-center justify-start">
                <h1 class="hidden sm:block font-normal sm:font-semibold text-base sm:text-xl text-black sm:text-[#4DA444]">View Images</h1>
                <button class = "btn-close-subscribe sm:hidden flex justify-start">
                <svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.513 25.9999C19.2951 26.0006 19.0799 25.9582 18.883 25.8759C18.6862 25.7935 18.5128 25.6734 18.3755 25.5242L11.3318 17.8107C11.1173 17.5806 11 17.2921 11 16.9943C11 16.6966 11.1173 16.408 11.3318 16.178L18.6234 8.46442C18.871 8.20188 19.2267 8.03678 19.6123 8.00544C19.9979 7.9741 20.3819 8.07908 20.6797 8.2973C20.9775 8.51551 21.1648 8.82908 21.2003 9.16903C21.2359 9.50897 21.1168 9.84744 20.8693 10.11L14.3505 17.0008L20.6505 23.8915C20.8288 24.0802 20.9421 24.31 20.9769 24.5537C21.0118 24.7974 20.9667 25.0448 20.847 25.2666C20.7273 25.4884 20.5381 25.6753 20.3017 25.8053C20.0653 25.9352 19.7916 26.0028 19.513 25.9999Z" fill="#555555"/>
                </svg>
                </button>
                
                <h1 class="self-center sm:hidden font-normal sm:font-semibold text-base sm:text-xl text-black sm:text-[#4DA444] mx-auto">View Tree</h1>
                <button class="btn-close-subscribe hidden sm:block text-base text-black rounded-full px-2 border-2 font-mono bg-dot/25">x</button>
            </div>
            <hr class="max-sm:opacity-0 border-t border-[#000000]/15 w-full mt-4 sm:mb-12">
            <div class="modal-body flex w-full h-full mb-6 max-sm:flex-col">
                <div class="modal-slider-wrapper sm:h-full h-fit w-full md:w-[60%] lg:w-[70%] flex flex-col overflow-x-auto scrollbar-hidden overflow-hidden relative max-sm:px-16">
                    <div class="modal-slide-wrapper flex transition-transform gap-4 duration-500 w-[300%]">
                        <img src="{{asset('img/modal-img.svg')}}" class="slide-img   w-[29.5%] sm:w-[30%] max-sm:rounded-2xl " alt="">
                        <img src="{{asset('img/modal-img-1.svg')}}" class="slide-img w-[29.5%] sm:w-[30%] max-sm:rounded-2xl" alt="">
                        <img src="{{asset('img/modal-img-2.svg')}}" class="slide-img w-[29.5%] sm:w-[30%] max-sm:rounded-2xl " alt="">
                    </div>
                    <div class="modal-pagination h-fit flex justify-center gap-2 mt-4">
                        <button class="modal-prev">
                            <svg width="20" height="20" viewBox="0 0 40 40" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="40" height="40" rx="20" fill="#D9D9D9" fill-opacity="0.5" />
                                <path d="M22 15L17 20L22 25" stroke="black" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                        <ul class="flex gap-2 items-center">
                            <li class="modal-dot h-[10px] w-[10px] rounded-full bg-dot/25" data-index="0"></li>
                            <li class="modal-dot h-[10px] w-[10px] rounded-full bg-dot/25" data-index="1"></li>
                            <li class="modal-dot h-[10px] w-[10px] rounded-full bg-dot/25" data-index="2"></li>
                        </ul>
                        <button class="modal-next">
                            <svg width="20" height="20" viewBox="0 0 40 40" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="40" height="40" rx="20" transform="matrix(-1 0 0 1 40 0)" fill="#D9D9D9"
                                    fill-opacity="0.5" />
                                <path d="M18 15L23 20L18 25" stroke="black" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="modal-message w-full md:w-[40%] lg:w-[30%]">
                    <div class="message-content flex flex-col font-poppins">

                        <div class="message-header flex flex-col m-4 max-sm:hidden px-8">
                            <div class="flex justify-between">
                                <h1 class="message-plant font-semibold text-black text-xs">Lanzones</h1>
                                <h1 class="message-stauts font-normal text-[#4DA444] text-xs">PLANTED</h1>
                            </div>
                            <h1 class="message-date font-normal text-black text-[10px]">June 18 at 3:45 PM</h1>
                        </div>
                        <div class="message-header flex flex-col m-4 sm:hidden px-8">
                            <h1 class="mobile-tree-type font-bold text-[#454545] text-xl ">Agoho</h1>
                            <div class="grid grid-cols-[0.4fr,1fr] modal-tree-type">
                                <h1 class="font-bold text-[#4DA444] text-xs">Type:</h1>
                                <h1 class="font-normal text-[#393939] text-xs">Hardwood</h1>
                            </div>
                            <div class="grid grid-cols-[0.4fr,1fr] modal-tree-type">
                                <h1 class="font-bold text-[#4DA444] text-xs">Tree-grower:</h1>
                                <h1 class="font-normal text-[#393939] text-xs">Alrick Ivan Alrick Ivan Gicole</h1>
                            </div>
                            <div class="grid grid-cols-[0.4fr,1fr] modal-tree-type">
                                <h1 class="font-bold text-[#4DA444] text-xs">Location:</h1>
                                <h1 class="font-normal text-[#393939] text-xs">Iligan City, Lanao del Norte,Hardwood</h1>
                            </div>
                            <div class="grid grid-cols-[0.4fr,1fr] modal-tree-type">
                                <h1 class="font-bold text-[#4DA444] text-xs">Date Planted:</h1>
                                <h1 class="font-normal text-[#393939] text-xs">08 August, 2023</h1>
                            </div>
                            <div class="grid grid-cols-[0.4fr,1fr] modal-tree-type">
                                <h1 class="font-bold text-[#4DA444] text-xs">Price:</h1>
                                <h1 class="font-normal text-[#393939] text-xs">Php 100. 00</h1>
                            </div>
                        </div>
                        <hr class="border-t border-[#000000]/25 sm:border-[#000000]/15 w-full mb-2">
                        <div class="message-body mx-4 sm:m-4 flex flex-col gap-5 px-8">
                            <h1 class = "sm:hidden font-poppins text-lg text-[#454545] font-semibold">Comments</h1>
                            <div class="message-chat flex gap-4">
                                <img src="{{asset('img/personal-profile.svg')}}" class="w-[40px] h-[40px]" alt="">
                                <div class="message-box flex flex-col">
                                    <div
                                        class="message-text flex flex-col font-poppins bg-[#000000]/20 rounded-2xl p-2">
                                        <h1 class="message-name font-medium text-xs">Dreamer Lamberte</h1>
                                        <h1 class="message-delivered font-normal text-[10px]">Thank you so much for
                                            planting the tree.</h1>
                                    </div>
                                    <h1 class="message-sent font-light text-[#000000]/50 text-[10px] mt-1">June 25</h1>
                                </div>
                            </div>
                            <div class="message-chat flex gap-4">
                                <img src="{{asset('img/tree-grower.svg')}}" class="w-[40px] h-[40px]" alt="">
                                <div class="message-box flex flex-col">
                                    <div
                                        class="message-text flex flex-col font-poppins bg-[#000000]/20 rounded-2xl p-2">
                                        <h1 class="message-name font-medium text-xs">Pedro Reyes</h1>
                                        <h1 class="message-delivered font-normal text-[10px]">No problem.</h1>
                                    </div>
                                    <h1 class="message-sent font-light text-[#000000]/50 text-[10px] mt-1">June 25</h1>
                                </div>
                            </div>
                            <hr class="border-t border-[#000000]/15 w-full">
                            <div class="message-send flex gap-4 items-center">
                                <img src="{{asset('img/tree-grower.svg')}}" class="w-[40px] h-[40px]" alt="">
                                <div
                                    class="flex flex-1 add-comment bg-[#000000]/5 font-poppins border-2 rounded-3xl w-fit h-[28px] items-center justify-center text-[10px]">
                                    <input type="text"
                                        class="placeholder:text-[#000000]/50 placeholder:text-[10px] text-[10px] bg-transparent h-full w-full border-none focus:ring-0 rounded-3xl"
                                        placeholder="Add a comment">
                                    <button class="mr-3">
                                        <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M3.46069 2.67246L7.13854 1.42652C8.79173 0.866473 9.61832 0.586449 10.0575 1.02135C10.4966 1.45626 10.2246 2.28553 9.68065 3.94408L8.44708 7.70514C7.6916 10.0085 7.31386 11.1602 6.62243 11.1901C6.59372 11.1913 6.56497 11.1913 6.53626 11.1901C5.85853 11.1608 5.48218 10.0537 4.75607 7.84069L8.01681 4.52678C8.40417 4.13311 8.39904 3.49997 8.00537 3.11261C7.6117 2.72526 6.97856 2.73038 6.59121 3.12405L3.35316 6.4149C1.12072 5.65841 0.00442949 5.26812 0 4.56823V4.55557C0.00450778 3.84331 1.15657 3.45303 3.46069 2.67246Z"
                                                fill="#1E2F25" fill-opacity="0.5" />
                                        </svg>
                                    </button>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection