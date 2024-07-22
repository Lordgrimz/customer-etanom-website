@extends('layouts.customersidebar')

@section('scripts')
@vite(['resources/js/dashboard.js'])
@endsection

@section('content')


<div class="advertisement bg-[#C9EFD0] w-full h-[210px] py-6 px-8 relative overflow-hidden 2xl:px-24 hidden lg:block">
    @include('customers.dashboard.advertisement-content')
</div>





<div class="dashboard-content bg-white w-full flex-1 2xl:px-[65px]">
    <div class="tab-section bg-gray rounded-lg p-5 h-full min-h-screen w-full flex flex-col">
    <div class="tabs flex flex-nowrap gap-[1.80%] mx-3 mt-8 overflow-x-auto scrollbar-thin scrollbar-thumb-[#76B583] scrollbar-track-[#f1f1f1]">
    <button
        class="group hover:text-white w-[18.5%] min-w-[220px] hover:bg-[#92D79E] planted font-xs font-poppins font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-xl"
        data-tab-target="#trees-planted">
        <img src="{{ asset('img/Seed-Img.svg') }}" class=" group-hover:animate-bounce" alt="">
        <div class = "">
            <h1 class="flex flex-start text-left">Trees Planted</h1>
            <h1 class="text-3xl font-bold flex flex-start">7</h1>
        </div>
    </button>
    <button
        class="group hover:text-white w-[18.5%] min-w-[220px] hover:bg-[#92D79E] planted font-xs font-poppins text-[#92D79E] font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-xl"
        data-tab-target="#trees-planting">
        <img src="{{ asset('img/Planting-Img.svg') }}" class=" group-hover:animate-bounce" alt="">
        <div class = "">
            <h1 class="flex flex-start text-left">Trees Planting</h1>
            <h1 class="text-3xl font-bold flex flex-start">6</h1>
        </div>
    </button>
    <button
        class="group hover:text-white w-[18.5%] min-w-[220px] hover:bg-[#92D79E] planted font-xs font-poppins text-[#92D79E] font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-xl"
        data-tab-target="#trees-growing">
        <img src="{{ asset('img/Plant-Img.svg') }}" class=" group-hover:animate-bounce" alt="">
        <div class = "">
            <h1 class="flex flex-start text-left">Trees Growing</h1>
            <h1 class="text-3xl font-bold flex flex-start">5</h1>
        </div>
    </button>
    <button
        class="group hover:text-white w-[18.5%] min-w-[220px] hover:bg-[#92D79E] planted font-xs font-poppins text-[#92D79E] font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-xl"
        data-tab-target="#tree-growers">
        <img src="{{ asset('img/Planter-Img.svg') }}" class=" group-hover:animate-bounce" alt="">
        <div class = "">
            <h1 class="flex flex-start text-left">Tree-Growers</h1>
            <h1 class="text-3xl font-bold flex flex-start">4</h1>
        </div>
    </button>
    <button
        class="group relative hover:text-white w-[18.5%] min-w-[220px] hover:bg-[#92D79E] planted font-xs font-poppins text-[#92D79E] font-bold flex items-center border border-[#76B583] pt-2 pb-1 rounded-xl"
        data-tab-target="#your-orders">
        <img src="{{ asset('img/Order-Img.svg') }}" class=" group-hover:animate-bounce" alt="">
        <div class = "">
            <h1 class="flex flex-start text-left">Your Orders</h1>
            <h1 class="text-3xl font-bold flex flex-start">3</h1>
        </div>
    </button>
</div>

        <div class="mt-12">
            <div id="trees-planted" class="tab-content hidden h-auto mx-3">
                <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                    <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4"
                            alt=""></button>
                </div>
                <div class="flex flex-wrap gap-[1.80%] mt-6 w-full">
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">

                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>

                            <button
                                class="border-2 bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe">
                                <h1 class="text-white font-poppins font-bold text-base">SUBSCRIBED</h1>
                            </button>
                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>

                            <button
                                class="border-[2px] border-[#EF6713] bg-white rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe">
                                <h1 class="text-[#EF6713] font-poppins font-bold text-base">SUBSCRIBE</h1>
                            </button>
                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button
                                class="border-[2px] border-[#EF6713] bg-white rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe">
                                <h1 class="text-[#EF6713] font-poppins font-bold text-base">SUBSCRIBE</h1>
                            </button>

                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button
                                class="border-[2px] border-[#EF6713] bg-white rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe">
                                <h1 class="text-[#EF6713] font-poppins font-bold text-base">SUBSCRIBE</h1>
                            </button>

                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button
                                class="border-2 bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe">
                                <h1 class="text-white font-poppins font-bold text-base">SUBSCRIBED</h1>
                            </button>

                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button
                                class="border-2 bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe">
                                <h1 class="text-white font-poppins font-bold text-base">SUBSCRIBED</h1>
                            </button>

                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button
                                class="border-2 bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px] btn-open-subscribe">
                                <h1 class="text-white font-poppins font-bold text-base">SUBSCRIBED</h1>
                            </button>

                        </div>
                    </div>

                </div>
            </div>
            <div id="trees-planting" class="tab-content text-2xl hidden h-fit mx-3">
                <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                    <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4"
                            alt=""></button>

                </div>
                <div class="flex flex-wrap gap-[1.8%] xl:gap-[1.80%] mt-6">
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button class="border-[2px] border-[#FFC107] bg-white rounded-2xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-[#FFC107] font-poppins font-bold text-base">PLANTING</h1>
                            </button>

                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button class="border-[2px] border-[#F14336] bg-white rounded-2xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-[#F14336] font-poppins font-bold text-base">PENDING</h1>
                            </button>

                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button class="border-[2px] border-[#F14336] bg-white rounded-2xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-[#F14336] font-poppins font-bold text-base">PENDING</h1>
                            </button>

                        </div>
                    </div>
                </div>

            </div>
            <div id="trees-growing" class="tab-content text-2xl hidden h-fit mx-3">
                <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                    <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4"
                            alt=""></button>
                </div>
                <div class="flex flex-wrap gap-[1.8%] mt-6">
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">

                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>

                            <button class="border-2 bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-white font-poppins font-bold text-base">SUBSCRIBED</h1>
                            </button>
                        </div>
                    </div>


                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button class="border-2 bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-white font-poppins font-bold text-base">SUBSCRIBED</h1>
                            </button>

                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button class="border-2 bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-white font-poppins font-bold text-base">SUBSCRIBED</h1>
                            </button>

                        </div>
                    </div>
                    <div
                        class="card flex flex-col w-[49.1%] sm:w-[32.1%] md:w-[23.65%] lg:w-[23.65%] xl:w-[18.55%] h-fit mt-4 pb-1 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-t-lg w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <div class="flex">
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">
                                <h1 class="price text-sm font-normal">Tree Price</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/Tree-Icon.svg') }}" class="group-hover:animate-bounce mr-2"
                                    alt="">

                                <h1 class="tree-type location text-sm font-normal">Tree Type</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Planter Name</h1>
                            </div>
                            <button class="border-2 bg-[#76B583] rounded-2xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-white font-poppins font-bold text-base">SUBSCRIBED</h1>
                            </button>

                        </div>
                    </div>

                </div>

            </div>
            <div id="tree-growers" class="tab-content text-2xl hidden mx-3 gap-16">
                <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                    <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4"
                            alt=""></button>
                </div>
                <div class="flex flex-wrap gap-x-[3%] gap-y-3 mt-6 w-full">
                    <div
                        class="card flex flex-col items-center w-[22.75%] pb-4 h-[fit] mt-4 border-gray border rounded-lg font-poppins ">

                        <img src="{{ asset('img/tree-grower.svg') }}" class="w" alt="">
                        <div class="card-content flex flex-col items-center h-full w-full px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Planter Full Name</h1>
                            <div class="flex my-2">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1 pl-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Mapulong Tree Grower's
                                    Association</h1>
                            </div>
                            <hr class="border-t border-[#000000]/15 w-full mt-4">
                            <button
                                class="text-center border-[1px] border-black bg-[#E1E1E1]/55 rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Send Message</h1>
                            </button>
                            <button
                                class="text-center border-[1px] border-black bg-white rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Call Now</h1>
                            </button>

                        </div>

                    </div>
                    <div
                        class="card flex flex-col items-center w-[22.75%] pb-4 h-[fit] mt-4 border-gray border rounded-lg font-poppins ">

                        <img src="{{ asset('img/tree-grower.svg') }}" class="w" alt="">
                        <div class="card-content flex flex-col items-center h-full w-full px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Planter Full Name</h1>
                            <div class="flex my-2">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1 pl-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Mapulong Tree Grower's
                                    Association</h1>
                            </div>
                            <hr class="border-t border-[#000000]/15 w-full mt-4">
                            <button
                                class="text-center border-[1px] border-black bg-[#E1E1E1]/55 rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Send Message</h1>
                            </button>
                            <button
                                class="text-center border-[1px] border-black bg-white rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Call Now</h1>
                            </button>

                        </div>

                    </div>
                    <div
                        class="card flex flex-col items-center w-[22.75%] pb-4 h-[fit] mt-4 border-gray border rounded-lg font-poppins ">
                        <img src="{{ asset('img/tree-grower.svg') }}" class="w" alt="">

                        <div class="card-content flex flex-col items-center h-full w-full px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Planter Full Name</h1>
                            <div class="flex my-2">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1 pl-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Mapulong Tree Grower's
                                    Association</h1>
                            </div>
                            <hr class="border-t border-[#000000]/15 w-full mt-4">
                            <button
                                class="text-center border-[1px] border-black bg-[#E1E1E1]/55 rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Send Message</h1>
                            </button>
                            <button
                                class="text-center border-[1px] border-black bg-white rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Call Now</h1>
                            </button>

                        </div>

                    </div>
                    <div
                        class="card flex flex-col items-center w-[22.75%] pb-4 h-[fit] mt-4 border-gray border rounded-lg font-poppins ">
                        <img src="{{ asset('img/tree-grower.svg') }}" class="" alt="">

                        <div class="card-content flex flex-col items-center h-full w-full px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Planter Full Name</h1>
                            <div class="flex my-2">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1 pl-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Mapulong Tree Grower's
                                    Association</h1>
                            </div>
                            <hr class="border-t border-[#000000]/15 w-full mt-4">
                            <button
                                class="text-center border-[1px] border-black bg-[#E1E1E1]/55 rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Send Message</h1>
                            </button>
                            <button
                                class="text-center border-[1px] border-black bg-white rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Call Now</h1>
                            </button>

                        </div>

                    </div>
                    <div
                        class="card flex flex-col items-center w-[22.75%] pb-4 h-[fit] mt-4 border-gray border rounded-lg font-poppins ">

                        <img src="{{ asset('img/tree-grower.svg') }}" class="w" alt="">
                        <div class="card-content flex flex-col items-center h-full w-full px-5 gap-0.5">
                            <h1 class="text-lg font-semibold">Planter Full Name</h1>
                            <div class="flex my-2">
                                <img src="{{ asset('img/Pin-Icon.svg') }}"
                                    class="group-hover:animate-bounce mr-2 self-start pt-1 pl-1" alt="">
                                <h1 class="location text-sm font-normal">Naawan, Misamis Oriental, Philippines</h1>
                            </div>
                            <div class="flex">
                                <img src="{{ asset('img/mdi_person-outline.svg') }}"
                                    class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="planter-name tree-type location text-sm font-normal">Mapulong Tree Grower's
                                    Association</h1>
                            </div>
                            <hr class="border-t border-[#000000]/15 w-full mt-4">
                            <button
                                class="text-center border-[1px] border-black bg-[#E1E1E1]/55 rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Send Message</h1>
                            </button>
                            <button
                                class="text-center border-[1px] border-black bg-white rounded-xl w-full mt-[8px] py-[4px]">
                                <h1 class="text-black/75 font-poppins font-medium text-sm">Call Now</h1>
                            </button>

                        </div>

                    </div>
                </div>

            </div>
            <div id="your-orders" class="tab-content text-2xl hidden mx-3">
                <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                    <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4"
                            alt=""></button>
                </div>
                <div class="flex flex-col">
                    <div class="flex w-full bg-[#047857] rounded-md py-2 mt-10 px-6">
                        <h1 class="font-poppins font-semibold text-base text-white w-1/4 pl-4">Tree(s)</h1>
                        <div class="grid grid-cols-5 w-full justify-items-start ml-32">
                            <h1 class="font-poppins font-semibold text-base text-white">Type</h1>
                            <h1 class="font-poppins font-semibold text-base text-white">Location</h1>
                            <h1 class="font-poppins font-semibold text-base text-white">Order ID</h1>
                            <h1 class="font-poppins font-semibold text-base text-white">Quantity</h1>
                            <h1 class="font-poppins font-semibold text-base text-white">Price</h1>
                        </div>
                    </div>
                </div>
                <div
                    class="transaction-card h-fit w-full shadow-md border-[1px] border-[#828282]/80 rounded-md mt-6 px-6">
                    <div class="transaction-header flex justify-between w-full pt-2 px-2">
                        <div class="transaction-profile flex">
                            <img src="{{ asset('img/tree-grower.svg') }}" class="w-[50px] h-[50px]" alt="">
                            <div class="transaction-info flex flex-col font-poppins justify-center ml-1">
                                <h1 class="transaction-name flex items-center gap-4 font-semibold text-base">
                                    Tree Planter Name
                                    <svg width="20" height="19" viewBox="0 0 20 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6 6H14M6 10H12M16 1C16.7956 1 17.5587 1.31607 18.1213 1.87868C18.6839 2.44129 19 3.20435 19 4V12C19 12.7956 18.6839 13.5587 18.1213 14.1213C17.5587 14.6839 16.7956 15 16 15H11L6 18V15H4C3.20435 15 2.44129 14.6839 1.87868 14.1213C1.31607 13.5587 1 12.7956 1 12V4C1 3.20435 1.31607 2.44129 1.87868 1.87868C2.44129 1.31607 3.20435 1 4 1H16Z"
                                            stroke="#047857" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </h1>

                                <h1 class="text-[#8D8D8D] text-sm font-medium">Mapulong Tree Grower's Association</h1>
                            </div>
                        </div>
                        <div
                            class="accepted w-[128px] h-[30px] bg-[#DEFFE4] rounded-3xl flex items-center justify-center gap-3 mt-1">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.75 5C9.75 6.25978 9.24955 7.46796 8.35876 8.35876C7.46796 9.24955 6.25978 9.75 5 9.75C3.74022 9.75 2.53204 9.24955 1.64124 8.35876C0.750445 7.46796 0.25 6.25978 0.25 5C0.25 3.74022 0.750445 2.53204 1.64124 1.64124C2.53204 0.750445 3.74022 0.25 5 0.25C6.25978 0.25 7.46796 0.750445 8.35876 1.64124C9.24955 2.53204 9.75 3.74022 9.75 5Z"
                                    fill="#76B583" />
                            </svg>
                            <h1 class="font-poppins font-semibold text-sm text-[#76B583]">Accepted</h1>
                        </div>
                    </div>
                    <hr class="border-t border-[#000000]/15 w-full my-2">
                    <div class="transaction-body flex">

                        <div class="flex w-1/4 ml-2">
                            <div class="w-[90px] h-[72px] ">
                                <img src="{{ asset('img/Tree-Img.svg') }}" class="w-full h-full rounded-2xl" alt="">
                            </div>
                            <div class="flex flex-col font-poppins ml-4 mt-[10px]">
                                <h1 class="transaction-tree-type text-black text-sm font-normal">Lanzones</h1>
                                <h1 class="transaction-tree-id text-sm text-[#AFB0B0] font-semibold">Tree ID: 249</h1>
                            </div>
                        </div>


                        <div class="grid grid-cols-5 justify-items-start w-full ml-32">
                            <h1 class="font-poppins font-normal text-sm text- mt-[10px] text-black">Fruit-bearing</h1>
                            <h1 class="font-poppins font-normal text-sm mt-[10px] text-black">Naawan, Misamis Oriental,
                                Philippines</h1>
                            <h1 class="font-poppins font-normal text-sm mt-[10px] text-black">365426</h1>
                            <h1 class="font-poppins font-normal text-sm mt-[10px] text-black">x1</h1>
                            <h1 class="font-poppins font-normal text-sm mt-[10px] text-black">P 100.00</h1>
                        </div>
                    </div>
                    <hr class="border-t border-[#000000]/15 w-full my-2">
                    <div class="transaction-footer pt-2 pb-6 ml-2 flex">
                        <div class="payment-info font-poppins flex w-2/5 items-center justify-between">
                            <h1 class="text-black font-poppins text-sm font-bold">Payment:</h1>
                            <img src="{{ asset('img/gcash.svg') }}" class="payment-mode" alt="">

                            <h1 class="payment-date font-poppins text-sm font-medium text-[#8D8D8D]">7/11/24</h1>
                            <h1 class="payment-time font-poppins text-sm font-medium text-[#8D8D8D]">4:20pm</h1>
                        </div>
                        <div class="total-price-info items-center w-full grid grid-cols-5">
                            <h1></h1>
                            <h1></h1>
                            <h1></h1>
                            <h1 class="total-label text-sm font-poppins font-bold">Total Price: </h1>
                            <h1 class="total-price text-sm font-poppins font-medium">P 300.00</h1>
                        </div>
                    </div>

                </div>
                <div
                    class="transaction-card h-fit w-full shadow-md border-[1px] border-[#828282]/80 rounded-md mt-6 px-6">
                    <div class="transaction-header flex justify-between w-full pt-2 px-2">
                        <div class="transaction-profile flex">
                            <img src="{{ asset('img/tree-grower.svg') }}" class="w-[50px] h-[50px]" alt="">
                            <div class="transaction-info flex flex-col font-poppins justify-center ml-1">
                                <h1 class="transaction-name flex items-center gap-4 font-semibold text-base">
                                    Tree Planter Name
                                    <svg width="20" height="19" viewBox="0 0 20 19" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M6 6H14M6 10H12M16 1C16.7956 1 17.5587 1.31607 18.1213 1.87868C18.6839 2.44129 19 3.20435 19 4V12C19 12.7956 18.6839 13.5587 18.1213 14.1213C17.5587 14.6839 16.7956 15 16 15H11L6 18V15H4C3.20435 15 2.44129 14.6839 1.87868 14.1213C1.31607 13.5587 1 12.7956 1 12V4C1 3.20435 1.31607 2.44129 1.87868 1.87868C2.44129 1.31607 3.20435 1 4 1H16Z"
                                            stroke="#047857" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </h1>

                                <h1 class="text-[#8D8D8D] text-sm font-medium">Mapulong Tree Grower's Association</h1>
                            </div>
                        </div>
                        <div
                            class="accepted w-[128px] h-[30px] bg-[#DEFFE4] rounded-3xl flex items-center justify-center gap-3 mt-1">
                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M9.75 5C9.75 6.25978 9.24955 7.46796 8.35876 8.35876C7.46796 9.24955 6.25978 9.75 5 9.75C3.74022 9.75 2.53204 9.24955 1.64124 8.35876C0.750445 7.46796 0.25 6.25978 0.25 5C0.25 3.74022 0.750445 2.53204 1.64124 1.64124C2.53204 0.750445 3.74022 0.25 5 0.25C6.25978 0.25 7.46796 0.750445 8.35876 1.64124C9.24955 2.53204 9.75 3.74022 9.75 5Z"
                                    fill="#76B583" />
                            </svg>
                            <h1 class="font-poppins font-semibold text-sm text-[#76B583]">Accepted</h1>
                        </div>
                    </div>
                    <hr class="border-t border-[#000000]/15 w-full my-2">
                    <div class="transaction-body flex">

                        <div class="flex w-1/4 ml-2">
                            <div class="w-[90px] h-[72px] ">
                                <img src="{{ asset('img/Tree-Img.svg') }}" class="w-full h-full rounded-2xl" alt="">
                            </div>
                            <div class="flex flex-col font-poppins ml-4 mt-[10px]">
                                <h1 class="transaction-tree-type text-black text-sm font-normal">Lanzones</h1>
                                <h1 class="transaction-tree-id text-sm text-[#AFB0B0] font-semibold">Tree ID: 249</h1>
                            </div>
                        </div>


                        <div class="grid grid-cols-5 justify-items-start w-full ml-32">
                            <h1 class="font-poppins font-normal text-sm text- mt-[10px] text-black">Fruit-bearing</h1>
                            <h1 class="font-poppins font-normal text-sm mt-[10px] text-black">Naawan, Misamis Oriental,
                                Philippines</h1>
                            <h1 class="font-poppins font-normal text-sm mt-[10px] text-black">365426</h1>
                            <h1 class="font-poppins font-normal text-sm mt-[10px] text-black">x1</h1>
                            <h1 class="font-poppins font-normal text-sm mt-[10px] text-black">P 100.00</h1>
                        </div>
                    </div>
                    <hr class="border-t border-[#000000]/15 w-full my-2">
                    <div class="transaction-footer pt-2 pb-6 ml-2 flex">
                        <div class="payment-info font-poppins flex w-2/5 items-center justify-between">
                            <h1 class="text-black font-poppins text-sm font-bold">Payment:</h1>
                            <img src="{{ asset('img/gcash.svg') }}" class="payment-mode" alt="">

                            <h1 class="payment-date font-poppins text-sm font-medium text-[#8D8D8D]">7/11/24</h1>
                            <h1 class="payment-time font-poppins text-sm font-medium text-[#8D8D8D]">4:20pm</h1>
                        </div>
                        <div class="total-price-info items-center w-full grid grid-cols-5">
                            <h1></h1>
                            <h1></h1>
                            <h1></h1>
                            <h1 class="total-label text-sm font-poppins font-bold">Total Price: </h1>
                            <h1 class="total-price text-sm font-poppins font-medium">P 300.00</h1>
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
            class="modal flex flex-col w-8/12 h-fit bg-white p-10 rounded-md relative transform scale-95 transition-transform duration-300 ease-in-out">
            <div class="view-images flex font-poppins justify-between items-center   ">
                <h1 class="font-semibold text-xl text-[#4DA444]">View Images</h1>
                <button id="btn-close-subscribe"
                    class="text-base text-black rounded-full px-2 border-2 font-mono bg-[#7E869E]/25">x</button>
            </div>
            <hr class="border-t border-[#000000]/15 w-full mt-4 mb-12">
            <div class="modal-body flex w-full h-full mb-6">
                <div class="modal-slider-wrapper h-full w-[70%] flex flex-col overflow-hidden relative">
                    <div class="modal-slide-wrapper flex transition-transform gap-4 duration-500 w-[300%]">
                        <img src="{{asset('img/modal-img.svg')}}" class="slide-img   w-[33.33%] " alt="">
                        <img src="{{asset('img/modal-img-1.svg')}}" class="slide-img w-[33.33%]" alt="">
                        <img src="{{asset('img/modal-img-2.svg')}}" class="slide-img w-[33.33%] " alt="">
                    </div>
                    <div class="modal-pagination flex justify-center gap-2 mt-4">
                        <button class="modal-prev">
                            <svg width="20" height="20" viewBox="0 0 40 40" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="40" height="40" rx="20" fill="#D9D9D9" fill-opacity="0.5" />
                                <path d="M22 15L17 20L22 25" stroke="black" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                        <ul class="flex gap-2 items-center">
                            <li class="modal-dot h-[10px] w-[10px] rounded-full bg-[#7E869E]/25" data-index="0"></li>
                            <li class="modal-dot h-[10px] w-[10px] rounded-full bg-[#7E869E]/25" data-index="1"></li>
                            <li class="modal-dot h-[10px] w-[10px] rounded-full bg-[#7E869E]/25" data-index="2"></li>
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
                <div class="modal-message w-[30%]">
                    <div class="message-content flex flex-col font-poppins">

                        <div class="message-header flex flex-col m-4">
                            <div class="flex justify-between">
                                <h1 class="message-plant font-semibold text-black text-xs">Lanzones</h1>
                                <h1 class="message-stauts font-normal text-[#4DA444] text-xs">PLANTED</h1>
                            </div>
                            <h1 class="message-date font-normal text-black text-[10px]">June 18 at 3:45 PM</h1>
                        </div>
                        <hr class="border-t border-[#000000]/15 w-full mb-2">
                        <div class="message-body m-4 flex flex-col gap-5">
                            <div class="message-chat flex gap-4">
                                <img src="{{asset('img/personal-profile.svg')}}" class="w-[40px] h-[40px]" alt="">
                                <div class="message-box flex flex-col">
                                    <div
                                        class="message-text flex flex-col font-poppins bg-[#000000]/20 rounded-2xl p-2">
                                        <h1 class="message-name font-medium text-xs">Roel Bayola</h1>
                                        <h1 class="message-delivered font-normal text-[10px]">Thank you so much for
                                            planting your seed inside me.</h1>
                                    </div>
                                    <h1 class="message-sent font-light text-[#000000]/50 text-[10px] mt-1">June 25</h1>
                                </div>
                            </div>
                            <div class="message-chat flex gap-4">
                                <img src="{{asset('img/tree-grower.svg')}}" class="w-[40px] h-[40px]" alt="">
                                <div class="message-box flex flex-col">
                                    <div
                                        class="message-text flex flex-col font-poppins bg-[#000000]/20 rounded-2xl p-2">
                                        <h1 class="message-name font-medium text-xs">Drake Diddy</h1>
                                        <h1 class="message-delivered font-normal text-[10px]">My pleasure.</h1>
                                    </div>
                                    <h1 class="message-sent font-light text-[#000000]/50 text-[10px] mt-1">June 25</h1>
                                </div>
                            </div>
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