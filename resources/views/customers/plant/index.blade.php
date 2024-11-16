@section('title', 'Plant')
@extends('layouts.customer-sidebar')

@section('scripts-css')
@vite(['resources/js/plant.js'])
@endsection

@section('content')

<div class="min-h-screen w-full bg-white sm:bg-[#F7F8FA] flex flex-col items-center">

    <div class="text-center mt-8 max-sm:bg-white max-sm:hidden">
        <h1 class="font-poppins text-textGreen text-6xl font-black mb-2" >PLANT A TREE</h1>        
        <h1 class="font-poppins text-textGreen text-2xl font-mediium" >What tree do you wanna plant?</h1>        
    </div>
    <div class="tab-section bg-gray rounded-lg sm:p-5 w-full flex-grow overflow-y-auto ">
    <div class="tabs flex gap-3 sm:gap-4 font-poppins font-bold text-xs sm:text-lg text-black/65 sm:mt-6 w-full items-center justify-start sm:px-3 max-sm:px-4 max-sm:pt-3">
    <button class="flex flex-col items-center group tab w-[37px] sm:w-[130px]" data-tab-target="#all">
        <div>
            <h1 class="pt-2 pb-1 group-hover:text-plantGreen max-sm:text-xs font-medium">All</h1>
        </div>
        <div class="tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-plantGreen mx-0.5 border-b-[4px] sm:border-b-[6px] rounded-t-lg" style="width: calc(100%);"></div>
    </button>
    <button class="flex flex-col items-center group tab w-[68px] sm:w-[130px]" data-tab-target="#hardwood">
        <div>
            <h1 class="pt-2 pb-1 group-hover:text-plantGreen max-sm:text-xs font-medium">Hardwood</h1>
        </div>
        <div class="tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-plantGreen mx-0.5 border-b-[4px] sm:border-b-[6px] rounded-t-lg" style="width: calc(100%);"></div>
    </button>
    <button class="flex flex-col items-center justify-center group tab w-[88px] sm:w-[130px]" data-tab-target="#fruit-bearing">
        <div>
            <h1 class="pt-2 pb-1 group-hover:text-plantGreen max-sm:text-xs font-medium">Fruit-Bearing</h1>
        </div>
        <div class="tab-indicator opacity-0 group-hover:opacity-100 group-hover:border-plantGreen mx-0.5 border-b-[4px] sm:border-b-[6px] rounded-t-lg" style="width: calc(100%);"></div>
    </button>
    </div>
        <hr class="max-sm:hidden border-t border-[#7E8684]/50 border-[3px] rounded-3xl sm:mx-3">
        <div class="sm:mt-9">
            <div id="all" class="tab-content hidden h-auto sm:mx-3 max-sm:bg-[#F7F8FA] max-sm:pt-4 max-sm:px-4 max-sm:pb-24">
                <div class="flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
                    <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                            alt=""></button>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-4 mt-4 sm:mt-9 w-full">
                    @forelse($trees as $tree)
                    <div class="card flex flex-col w-full h-fit pb-1 border-white rounded-b-lg shadow-custom-shadow font-poppins bg-white">
                        <img src="{{ asset($tree->pic_url ?: 'img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-sm sm:text-lg font-bold sm:font-semibold">{{$tree->tree_name}} </h1>
                            <h1 class="text-[10px] sm:text-sm font-normal text-[#434343]/75">{{$tree->tree_species}}</h1>

                            <div class="flex mt-3 items-center">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="max-sm:w-3 max-sm:h-3 group-hover:animate-bounce mr-1 sm:mr-2" alt="">
                                <h1 class="price text-[10px] sm:text-sm font-medium text-[#EF6713]">{{$tree->price}}</h1>
                            </div> 
                            <button class = "text-xs btn-open-plant bg-[#7CCF51] rounded-2xl w-[70%] mt-[2px] py-[4px] hover:animate-pulse"
                            data-tree-id = "{{ $tree->id }}"
                            data-tree-name="{{ $tree->tree_name }}"
                            data-tree-species="{{ $tree->tree_species }}"
                            data-tree-price="{{ $tree->price }}"
                            data-tree-image-url="{{ asset($tree->pic_url ?: 'img/Tree-Img.svg') }}">
                                <h1 class="text-white font-poppins font-semibold text-[10px] sm:text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>

                    @empty
                    <div class="flex justify-center items-center w-full h-full">
                        <h1 class="text-lg font-semibold">No trees found.</h1>
                    </div>
                    @endforelse
                    
                    
                </div>
                    
                </div>
            </div>
            <div id="hardwood" class="tab-content hidden h-auto sm:mx-3 max-sm:bg-[#F7F8FA] max-sm:pt-4 max-sm:px-4 max-sm:pb-24">
                <div class="flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
                    <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                            alt=""></button>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-4 mt-4 sm:mt-9 w-full">
                    @forelse($hardwoodTrees as $hardwoodTree)
                    <div class="card flex flex-col w-full h-fit pb-1 border-white rounded-b-lg shadow-custom-shadow font-poppins bg-white">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-sm sm:text-lg font-bold sm:font-semibold">{{$hardwoodTree->tree_name}} </h1>
                            <h1 class="text-[10px] sm:text-sm font-normal text-[#434343]/75">{{$hardwoodTree->tree_species}}</h1>

                            <div class="flex mt-3 items-center">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="max-sm:w-3 max-sm:h-3 group-hover:animate-bounce mr-1 sm:mr-2" alt="">
                                <h1 class="price text-[10px] sm:text-sm font-medium text-[#EF6713]">{{$hardwoodTree->price}}</h1>
                            </div> 
                            <button class = "text-xs btn-open-plant bg-[#7CCF51] rounded-2xl w-[70%] mt-[2px] py-[4px] hover:animate-pulse"
                            data-tree-id = "{{ $hardwoodTree->id }}"
                            data-tree-name="{{ $hardwoodTree->tree_name }}"
                            data-tree-species="{{ $hardwoodTree->tree_species }}"
                            data-tree-price="{{ $hardwoodTree->price }}"
                            data-tree-image-url="{{ asset($hardwoodTree->pic_url ?: 'img/Tree-Img.svg') }}">
                                <h1 class="text-white font-poppins font-semibold text-[10px] sm:text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="flex justify-center items-center w-full h-full">
                        <h1 class="text-lg font-semibold">No trees found.</h1>
                    </div>
                    @endforelse
                    
                    
                </div>

                
            </div>
            <div id="fruit-bearing" class="tab-content hidden h-auto sm:mx-3 max-sm:bg-[#F7F8FA] max-sm:pt-4 max-sm:px-4 max-sm:pb-24">
            <div class="flex sm:bg-[#F3F3F3]/30 border-2 sm:rounded-lg bg-white rounded-2xl max-sm:py-[0.5px]">
                    <button class="flex justify-center items-center"><img src="{{ asset('img/Search-Icon.svg') }}" class="ml-8 max-sm:h-5" alt=""></button>
                    <input id="plant-search" type="text"
                        class="border-none w-full bg-transparent h-full focus:ring-0 font-poppins max-sm:text-sm"
                        placeholder="Search for a tree">
                    <button class="filter"><img src="{{ asset('img/filter.svg') }}" class="float-end mr-4 max-sm:h-[20px]"
                            alt=""></button>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-4 mt-4 sm:mt-9 w-full">
                @forelse($fruitBearingTrees as $fruitBearingTree)

                    <div class="card flex flex-col w-full h-fit pb-1 border-white rounded-b-lg shadow-custom-shadow font-poppins bg-white">
                        <img src="{{ asset('img/Tree-Img.svg') }}" class="rounded-b-3xl rounded-t-md w-full" alt="">
                        <div class="card-content flex flex-col h-full w-full py-2 px-5">
                            <h1 class="text-sm sm:text-lg font-bold sm:font-semibold">{{$fruitBearingTree->tree_name}}</h1>
                            <h1 class="text-[10px] sm:text-sm font-normal text-[#434343]/75">{{$fruitBearingTree->tree_species}}</h1>

                            <div class="flex mt-3 items-center">
              
                                <img src="{{ asset('img/Peso-Icon.svg') }}" class="max-sm:w-3 max-sm:h-3 group-hover:animate-bounce mr-1 sm:mr-2" alt="">
                                <h1 class="price text-[10px] sm:text-sm font-medium text-[#EF6713]">{{$fruitBearingTree->price}}</h1>
                            </div> 
                            <button class = "text-xs btn-open-plant bg-[#7CCF51] rounded-2xl w-[70%] mt-[2px] py-[4px] hover:animate-pulse"
                            data-tree-id = "{{ $fruitBearingTree->id }}"
                            data-tree-name="{{ $fruitBearingTree->tree_name }}"
                            data-tree-species="{{ $fruitBearingTree->tree_species }}"
                            data-tree-price="{{ $fruitBearingTree->price }}"
                            data-tree-image-url="{{ asset($fruitBearingTree->pic_url ?: 'img/Tree-Img.svg') }}">
                                <h1 class="text-white font-poppins font-semibold text-[10px] sm:text-sm">PLANT NOW</h1>
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="flex justify-center items-center w-full h-full">
                        <h1 class="text-lg font-semibold">No trees found.</h1>
                    </div>
                    @endforelse
                    
                    
                </div>
            </div>
    </div>
    </div>
</div>

<div class="plant-modal-wrapper fixed z-10 inset-0 hidden">
    <div class="plant-modal-bg flex flex-col items-center justify-end sm:justify-center min-h-screen bg-gray-500/75 transition-opacity duration-300 ease-in-out opacity-0">
    <div class="plant-modal flex flex-col bg-white w-full sm:w-auto h-fit pb-10 sm:py-10 px-12 rounded-t-3xl sm:rounded-md relative transform scale-100 transition-transform duration-300 ease-in-out max-sm:bottom-0">
    <hr id = "mobile-modal-close" class="sm:hidden border-t border-[#989898] mt-2 mb-10 w-[110px] border-4 rounded self-center cursor-pointer">
        <div class="max-sm:hidden flex font-poppins items-center absolute top-4 right-4 ">
            <button id="btn-close-plant" class="text-base text-black rounded-full p-1 border-2 font-mono bg-[#E5E5E5]"><svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M28.5048 26.1832C28.813 26.4914 28.9862 26.9094 28.9862 27.3453C28.9862 27.7812 28.813 28.1992 28.5048 28.5074C28.1966 28.8156 27.7786 28.9888 27.3427 28.9888C26.9068 28.9888 26.4888 28.8156 26.1806 28.5074L17.5003 19.8244L8.8173 28.5047C8.50909 28.8129 8.09107 28.9861 7.65519 28.9861C7.21931 28.9861 6.80129 28.8129 6.49308 28.5047C6.18487 28.1965 6.01172 27.7785 6.01172 27.3426C6.01172 26.9067 6.18487 26.4887 6.49308 26.1805L15.1761 17.5002L6.49581 8.8172C6.1876 8.50899 6.01445 8.09097 6.01445 7.65509C6.01445 7.21922 6.1876 6.80119 6.49581 6.49298C6.80402 6.18477 7.22205 6.01162 7.65792 6.01162C8.0938 6.01162 8.51182 6.18477 8.82003 6.49298L17.5003 15.176L26.1833 6.49161C26.4915 6.1834 26.9095 6.01025 27.3454 6.01025C27.7813 6.01025 28.1993 6.1834 28.5075 6.49161C28.8157 6.79983 28.9889 7.21785 28.9889 7.65372C28.9889 8.0896 28.8157 8.50762 28.5075 8.81583L19.8245 17.5002L28.5048 26.1832Z" fill="#333333"/>
            </svg>
            </button>
        </div>
        <h1 class="font-semibold text-3xl sm:text-[40px] text-textGreen self-center">Your order</h1>
        <div class="plant-order w-full h-fit sm:border-2 border-[#C8C8C8] rounded-md flex my-6 max-sm:justify-center">
            <div class="relative w-[70%] sm:w-[55%] h-full">
                <img src="{{ asset('img/plant-modal-img.svg') }}" class="w-full h-full max-sm:rounded-2xl sm:rounded-l-md" alt="">
                <div class="sm:hidden flex flex-col items-start pl-6 absolute bottom-0 left-0 w-full bg-[#393939]/50 text-white text-center py-2 rounded-b-2xl">
                    <p class="text-sm font-bold font-poppins">Mango</p>
                    <p class="text-xs font-medium font-poppins">Fruit-bearing</p>
                </div>
            </div>
            <div class="max-sm:hidden plant-information flex flex-col w-[45%] h-full font-poppins ml-6 gap-2 mt-3">
                <h1 id = "modal-tree" class="font-medium text-lg text-blacks"></h1>
                <div class="flex">
                    <img src="{{ asset('img/Tree-Icon.svg') }}" class="mr-1" alt="">
                    <h1 id = "modal-tree-species" class="price text-sm font-normal text-[#434343]/75">Fruit-Bearing</h1>
                </div>
                <div class="flex">
                    <img src="{{ asset('img/Peso-Icon.svg') }}" class="mr-2" alt="">
                    <h1 id = "modal-tree-price" class="price text-sm font-normal text-[#434343]/75">100 Php</h1>
                </div>
            </div>
        </div>
        <div class="flex items-center font-poppins justify-center w-full mb-4">
            <button><img src="{{asset('img/plant-minus.svg')}}" alt="" class = "minus-plant"></button>
            <h1 class = "plant-quantity font-semibold text-3xl sm:text-[38px] text-[#EF6713] mx-12">1</h1>
            <button><img src="{{asset('img/plant-plus.svg')}}" alt="" class = "plus-plant"></button>
        </div>
        <div class="flex font-poppins items-center justify-between w-full">
            <h1 id = "modal-tree-price-display" class="font-semibold text-xl sm:text-[25px] text-textGreen">Php 100</h1>
            <div class = "flex">
                <h1 class="font-medium text-[#939393] text-xl sm:text-[25px] self-start mr-1">×</h1>
                <h1 class="plant-quantity-display font-medium text-[#939393] text-xl sm:text-[25px] ">1</h1>
            </div>
        </div>
        <hr class="border-t border-[#989898] my-1 w-full">
        <div class="flex font-poppins items-center justify-between w-full">
            <h1 class="font-bold text-sm sm:text-[18px] text-[#717171]">Total:</h1>
            <h1 id = "total-tree-price" class="font-bold text-[#717171] text-sm sm:text-[18px]"></h1>
      
        </div>
        <a href = "/plant/purchase/{{ $tree->id }}" class="btn-plant-purchase text-white font-poppins font-semibold text-base sm:text-xl mt-8 mb-2 bg-textGreen w-[48%] py-1.5 sm:py-2 rounded-3xl sm:rounded-lg self-center text-center">Purchase</a>
    </div>
    </div>
</div>

@endsection
