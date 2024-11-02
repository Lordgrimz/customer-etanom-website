<div class="carousel-wrapper relative w-full h-full flex">
        <div class="advertisment-content absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out bg-plantGreen rounded-xl flex-col pl-16 pt-6 drop-shadow-lg flex-shrink-0">
            <div class="text-white text-3xl 2xl:text-4xl font-poppins font-bold">PLANT A TREE STARTS AT <span class="font-poppins font-bold text-3xl 2xl:text-4xl text-[#FFC107]">PHP 100</span></div>
            <div class="text-white text-base font-poppins font-medium">Pay a local member of rural communities to plant a tree of your choice for you.</div>
            <a href ="/plant" class="bg-[#FFC107] text-white font-poppins text-lg font-semibold rounded-lg text-center w-[164px] flex items-center justify-center h-8 mt-3 ml-16">PLANT NOW</a>
            <div class="absolute top-0 right-[160px]">
                <img src="{{ asset('img/ad-pic.svg') }}" alt="" class = "opacity-0 custom:opacity-100 ">
                <div class="flex gap-2 relative bottom-36 left-64">
                    <button class="prev ">
                        <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="20" fill="#D9D9D9" fill-opacity="0.5"/>
                            <path d="M22 15L17 20L22 25" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button class="next ">
                        <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="20" transform="matrix(-1 0 0 1 40 0)" fill="#D9D9D9" fill-opacity="0.5"/>
                            <path d="M18 15L23 20L18 25" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="advertisment-content absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out bg-[#F2B500] rounded-xl flex-col pl-16 pt-6 drop-shadow-lg flex-shrink-0">
            <div class="text-white text-3xl 2xl:text-4xl font-poppins font-bold">PLANT & GROW A TREE STARTS AT <span class="font-poppins font-bold text-3xl 2xl:text-4xl text-[#705444]">PHP 50</span></div>
            <div class="text-white text-base 2xl:text-lg font-poppins font-medium">Plant a tree and avail a monthly or yearly monitoring and maintenance.</div>
            <button class="bg-[#EF6713] text-white font-poppins text-lg font-semibold rounded-lg text-center w-[164px] flex items-center justify-center h-8 mt-3 ml-16">SUBSCRIBE</button>
            <div class="absolute top-0 right-[160px]">
                <img src="{{ asset('img/ad-pic2.svg') }}" alt="" class = "opacity-0 custom:opacity-100">
                <div class="flex gap-2 relative bottom-36 left-64">
                    <button class="prev ">
                        <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="20" fill="#D9D9D9" fill-opacity="0.5"/>
                            <path d="M22 15L17 20L22 25" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button class="next ">
                        <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="20" transform="matrix(-1 0 0 1 40 0)" fill="#D9D9D9" fill-opacity="0.5"/>
                            <path d="M18 15L23 20L18 25" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="advertisment-content absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out bg-[#705444] rounded-xl flex-col pl-16 pt-6 drop-shadow-lg flex-shrink-0">
            <div class="text-white text-3xl 2xl:text-4xl font-poppins font-bold">SUPPORT A FARMER STARTS AT <span class="font-poppins font-bold text-3xl 2xl:text-4xl text-[#FFC107]">PHP 500</span></div>
            <div class="text-white text-base font-poppins font-medium">Plant a fruit-bearing tree so a farmer can harvest its fruits and have additional income.</div>
            <button class="bg-plantGreen text-white font-poppins text-lg font-semibold rounded-lg text-center w-[164px] flex items-center justify-center h-8 mt-3 ml-16">Support Now</button>
            <div class="absolute top-0 right-[160px]">
                <img src="{{ asset('img/ad-pic3.svg') }}" alt="" class = "opacity-0 custom:opacity-100">
                <div class="flex gap-2 relative bottom-36 left-64">
                    <button class="prev ">
                        <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="20" fill="#D9D9D9" fill-opacity="0.5"/>
                            <path d="M22 15L17 20L22 25" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <button class="next ">
                        <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="40" height="40" rx="20" transform="matrix(-1 0 0 1 40 0)" fill="#D9D9D9" fill-opacity="0.5"/>
                            <path d="M18 15L23 20L18 25" stroke="black" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <ul class="flex gap-2 absolute left-1/2 transform -translate-x-1/2 top-40">
        <li class="dot h-[8px] w-[8px] rounded-full bg-white" data-index="0"></li>
        <li class="dot h-[8px] w-[8px] rounded-full bg-white" data-index="1"></li>
        <li class="dot h-[8px] w-[8px] rounded-full bg-white" data-index="2"></li>
    </ul>