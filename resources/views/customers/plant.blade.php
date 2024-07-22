@extends('layouts.customersidebar')

@section('scripts')
@vite(['resources/js/plant.js'])
@endsection

@section('content')
<div class="min-h-screen w-full bg-[#F7F8FA] flex flex-col items-center">
    <div class="text-center mt-8">
        <h1 class="font-poppins text-[#4DA444] text-6xl font-black mb-2" >PLANT A TREE</h1>        
        <h1 class="font-poppins text-[#4DA444] text-2xl font-mediium" >What tree do you wanna plant?</h1>        
    </div>
    <div class="tab-section bg-gray rounded-lg p-5 w-full flex-grow overflow-y-auto">
    <div class="tabs grid grid-cols-3 gap-4 custom:w-[37%] lg:w-[60%] w-full font-poppins font-bold text-lg text-[#000000]/65 mt-6">
    <button class="flex flex-col items-center group tab" data-tab-target="#all">
        <div>
            <h1 class="pt-2 pb-1 group-hover:text-plantGreen">All</h1>
        </div>
        <div class="tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-plantGreen mx-0.5 border-b-[6px] rounded-t-lg" style="width: calc(100% - 24px);"></div>
    </button>
    <button class="flex flex-col items-center group tab" data-tab-target="#hardwood">
        <div>
            <h1 class="pt-2 pb-1 group-hover:text-plantGreen">Hardwood</h1>
        </div>
        <div class="tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-plantGreen mx-0.5 border-b-[6px] rounded-t-lg" style="width: calc(100% - 8px);"></div>
    </button>
    <button class="flex flex-col items-center group tab" data-tab-target="#fruit-bearing">
        <div>
            <h1 class="pt-2 pb-1 group-hover:text-plantGreen">Fruit-Bearing</h1>
        </div>
        <div class="tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-plantGreen mx-0.5 border-b-[6px] rounded-t-lg" style="width: calc(100% - 8px);"></div>
    </button>
    </div>
        <hr class="border-t border-[#7E8684]/50 border-[3px] rounded-3xl mx-3">
        <div class="mt-9">
            <div id="all" class="tab-content hidden h-auto mx-3">
                <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                    <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2"alt=""></button>
                    <input id="plant-search" type="text" class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins" placeholder="Search for a tree">
                    <button class = "filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4" alt=""></button>
                </div>
                <div class="flex flex-wrap gap-[27.2px] mt-5">
                    <div class="card flex flex-col w-[220px] h-[270px] mt-4 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <h1 class="text-sm font-normal text-[#434343]/75">Tree Type</h1>

                            <div class="flex mt-3">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="price text-sm font-normal mb-1">Tree Price</h1>
                            </div> 
                            <button class = "btn-open-plant border-2 bg-[#7CCF51] rounded-2xl w-[128px] mt-[2px] py-[4px]">
                                <h1 class="text-white font-poppins font-semibold text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>
                    <div class="card flex flex-col w-[220px] h-[270 px] mt-4 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <h1 class="text-sm font-normal text-[#434343]/75">Tree Type</h1>

                            <div class="flex mt-3">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="price text-sm font-normal mb-1">Tree Price</h1>
                            </div> 
                            <button class = "btn-open-plant border-2 bg-[#7CCF51] rounded-2xl w-[128px] mt-[2px] py-[4px]">
                                <h1 class="text-white font-poppins font-semibold text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>
                    <div class="card flex flex-col w-[220px] h-[270 px] mt-4 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <h1 class="text-sm font-normal text-[#434343]/75">Tree Type</h1>

                            <div class="flex mt-3">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="price text-sm font-normal mb-1">Tree Price</h1>
                            </div> 
                            <button class = "btn-open-plant border-2 bg-[#7CCF51] rounded-2xl w-[128px] mt-[2px] py-[4px]">
                                <h1 class="text-white font-poppins font-semibold text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>
                    <div class="card flex flex-col w-[220px] h-[270 px] mt-4 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <h1 class="text-sm font-normal text-[#434343]/75">Tree Type</h1>

                            <div class="flex mt-3">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="price text-sm font-normal mb-1">Tree Price</h1>
                            </div> 
                            <button class = "btn-open-plant border-2 bg-[#7CCF51] rounded-2xl w-[128px] mt-[2px] py-[4px]">
                                <h1 class="text-white font-poppins font-semibold text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>
                    <div class="card flex flex-col w-[220px] h-[270 px] mt-4 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <h1 class="text-sm font-normal text-[#434343]/75">Tree Type</h1>

                            <div class="flex mt-3">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="price text-sm font-normal mb-1">Tree Price</h1>
                            </div> 
                            <button class = "btn-open-plant border-2 bg-[#7CCF51] rounded-2xl w-[128px] mt-[2px] py-[4px]">
                                <h1 class="text-white font-poppins font-semibold text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>
                    <div class="card flex flex-col w-[220px] h-[270 px] mt-4 border-white rounded-b-lg shadow-2xl font-poppins">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-lg font-semibold">Tree Name</h1>
                            <h1 class="text-sm font-normal text-[#434343]/75">Tree Type</h1>

                            <div class="flex mt-3">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="group-hover:animate-bounce mr-2" alt="">
                                <h1 class="price text-sm font-normal mb-1">Tree Price</h1>
                            </div> 
                            <button class = "btn-open-plant border-2 bg-[#7CCF51] rounded-2xl w-[128px] mt-[2px] py-[4px]">
                                <h1 class="text-white font-poppins font-semibold text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div id="hardwood" class="tab-content text-2xl hidden h-fit mx-3">
                <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                    <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2"alt=""></button>
                    <input id="plant-search" type="text" class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins" placeholder="Search for a Hard">
                    <button class = "filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4" alt=""></button>

                </div>

                
            </div>
            <div id="fruit-bearing" class="tab-content text-2xl hidden h-fit mx-3">
                <div class="flex bg-[#F3F3F3]/30 border-2 rounded-lg">
                    <button><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 mr-2"alt=""></button>
                    <input id="plant-search" type="text" class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins" placeholder="Search for a Fruit">
                    <button class = "filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4" alt=""></button>

                </div>
            </div>
    </div>
    </div>
</div>

<div class="plant-modal-wrapper fixed z-10 inset-0 hidden">
    <div class="plant-modal-bg flex flex-col items-center justify-center min-h-screen bg-gray-500/75 transition-opacity duration-300 ease-in-out opacity-0">
    <div class="plant-modal flex flex-col bg-white w-[32%] h-fit py-10 px-12 rounded-md relative transform scale-95 transition-transform duration-300 ease-in-out">
        <div class="flex font-poppins items-center absolute top-4 right-4 ">
            <button id="btn-close-plant" class="text-base text-black rounded-full p-1 border-2 font-mono bg-[#E5E5E5]"><svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M28.5048 26.1832C28.813 26.4914 28.9862 26.9094 28.9862 27.3453C28.9862 27.7812 28.813 28.1992 28.5048 28.5074C28.1966 28.8156 27.7786 28.9888 27.3427 28.9888C26.9068 28.9888 26.4888 28.8156 26.1806 28.5074L17.5003 19.8244L8.8173 28.5047C8.50909 28.8129 8.09107 28.9861 7.65519 28.9861C7.21931 28.9861 6.80129 28.8129 6.49308 28.5047C6.18487 28.1965 6.01172 27.7785 6.01172 27.3426C6.01172 26.9067 6.18487 26.4887 6.49308 26.1805L15.1761 17.5002L6.49581 8.8172C6.1876 8.50899 6.01445 8.09097 6.01445 7.65509C6.01445 7.21922 6.1876 6.80119 6.49581 6.49298C6.80402 6.18477 7.22205 6.01162 7.65792 6.01162C8.0938 6.01162 8.51182 6.18477 8.82003 6.49298L17.5003 15.176L26.1833 6.49161C26.4915 6.1834 26.9095 6.01025 27.3454 6.01025C27.7813 6.01025 28.1993 6.1834 28.5075 6.49161C28.8157 6.79983 28.9889 7.21785 28.9889 7.65372C28.9889 8.0896 28.8157 8.50762 28.5075 8.81583L19.8245 17.5002L28.5048 26.1832Z" fill="#333333"/>
            </svg>
            </button>
        </div>
        <h1 class="font-semibold text-[40px] text-[#4DA444] self-center">Your order</h1>
        <div class="plant-order w-full h-fit border-2 rounded-md flex my-6">
            <img src="{{ asset('img/plant-modal-img.svg') }}" class="w-[55%] h-full rounded-l-md" alt="">
            <div class="plant-information flex flex-col w-[45%] h-full font-poppins ml-6 gap-2 mt-3">
                <h1 class = "font-medium text-lg text-blacks">Lanzones</h1>
                <div class="flex">
                    <img src="{{ asset('img/Tree-Icon.svg') }}" class="mr-2"
                        alt="">
                    <h1 class="price text-sm font-normal text-[#434343]/75">Fruit-Bearing</h1>
                </div>
                <div class="flex">
                    <img src="{{ asset('img/Peso-Icon.svg') }}" class="mr-2"
                        alt="">
                    <h1 class="price text-sm font-normal text-[#434343]/75">100 Php</h1>
                </div>
            </div>
        </div>
        <div class="flex items-center font-poppins justify-around w-full mb-4">
            <button><img src="{{asset('img/plant-minus.svg')}}" alt="" class = "minus-plant ml-16"></button>
            <h1 class = "plant-quantity font-semibold text-[38px] text-[#EF6713]">3</h1>
            <button><img src="{{asset('img/plant-plus.svg')}}" alt="" class = "plus-plant mr-16"></button>
        </div>
        <div class="flex font-poppins items-center justify-between w-full">
            <h1 class="font-semibold text-[25px] text-[#4DA444]">Php 100</h1>
            <div class = "flex">
                <h1 class="font-medium text-[#939393] text-[25px] self-start mr-1">×</h1>
                <h1 class="font-medium text-[#939393] text-[25px] ">3 </h1>
            </div>
        </div>
        <hr class="border-t border-[#989898] my-1 w-full">
        <div class="flex font-poppins items-center justify-between w-full">
            <h1 class="font-bold text-[18px] text-[#717171]">Total:</h1>
            <h1 class="font-bold text-[#717171] text-[18px]">Php 300.00</h1>
      
        </div>
        <button class="btn-plant-purchase text-white font-poppins font-semibold text-xl mt-8 mb-2 bg-[#4DA444] w-[48%] py-2 rounded-lg self-center">Purchase</button>
    </div>
    </div>
</div>

@endsection
