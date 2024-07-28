@section('title', 'Message')
@extends('layouts.customersidebar')

@section('content')
<div class="message-wrapper flex bg-[#F7F8FA] w-full h-screen min-h-screen px-4 py-4 gap-4">
    <div class="message-people w-[30%] h-full bg-white p-6 rounded-lg shadow-md flex flex-col overflow-y-auto">
        <div class="flex justify-between">
            <h1 class="font-poppins text-2xl font-bold text-black">Messages</h1>
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M21.7308 2.26869C21.2385 1.7765 20.5709 1.5 19.8748 1.5C19.1786 1.5 18.511 1.7765 18.0188 2.26869L16.8618 3.42569L20.5738 7.13769L21.7308 5.98069C22.223 5.48842 22.4995 4.82081 22.4995 4.12469C22.4995 3.42857 22.223 2.76096 21.7308 2.26869ZM19.5128 8.19869L15.8008 4.48669L3.65077 16.6367C3.03362 17.2535 2.57994 18.0145 2.33077 18.8507L1.53077 21.5357C1.49214 21.6653 1.48926 21.8029 1.52243 21.9339C1.5556 22.065 1.62358 22.1847 1.71918 22.2803C1.81478 22.3759 1.93445 22.4439 2.06553 22.477C2.1966 22.5102 2.3342 22.5073 2.46377 22.4687L5.14877 21.6687C5.98499 21.4195 6.74593 20.9658 7.36277 20.3487L19.5128 8.19869Z"
                    fill="#555555" />
            </svg>
        </div>
        <div
            class="message-search flex font-poppins w-full border rounded-3xl bg-[#000000]/10 items-center justify-between px-4 mt-6 mb-4">
            <input type="text" class="bg-transparent border-none focus:border-none focus:ring-0 placeholder:text-[14px]"
                placeholder="Search by name">
            <button>
                <svg width="35" height="35" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M25 25L20.6694 20.6694M20.6694 20.6694C21.8414 19.4973 22.4999 17.9076 22.4999 16.25C22.4999 14.5924 21.8414 13.0027 20.6694 11.8306C19.4973 10.6585 17.9076 10 16.25 10C14.5924 10 13.0027 10.6585 11.8306 11.8306C10.6585 13.0027 10 14.5924 10 16.25C10 17.9076 10.6585 19.4973 11.8306 20.6694C13.0027 21.8414 14.5924 22.4999 16.25 22.4999C17.9076 22.4999 19.4973 21.8414 20.6694 20.6694Z"
                        stroke="#1E2F25" stroke-opacity="0.8" stroke-width="3.375" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
        <div
            class="message-person cursor-pointer flex items-center rounded-lg bg-black/5 hover:bg-black/5 py-3 px-5 gap-2 justify-center mb-1">
            <img src="{{asset('img/tree-grower.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full">
            <div class="flex font-poppins w-full justify-between">
                <div class="font-poppins flex flex-col justify-between ">
                    <h1 class="person-name font-medium text-base">Roel Bayola</h1>
                    <h1 class="message-preview font-medium text-base text-black/50">Put your seed in me</h1>
                </div>
                <h1 class="message-time text-base font-medium text-black/50">7:45 PM</h1>

            </div>
        </div>
        <div
            class="message-person cursor-pointer flex items-center rounded-lg bg-white hover:bg-black/5 py-3 px-5 gap-2 justify-center mb-1">
            <img src="{{asset('img/tree-grower.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full">
            <div class="flex font-poppins w-full justify-between">
                <div class="font-poppins flex flex-col justify-between ">
                    <h1 class="person-name font-medium text-base">Roel Bayola</h1>
                    <h1 class="message-preview font-medium text-base text-black/50">Put your seed in me</h1>
                </div>
                <h1 class="message-time text-base font-medium text-black/50">7:45 PM</h1>

            </div>
        </div>
        <div
            class="message-person cursor-pointer flex items-center rounded-lg bg-white hover:bg-black/5 py-3 px-5 gap-2 justify-center mb-1">
            <img src="{{asset('img/tree-grower.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full">
            <div class="flex font-poppins w-full justify-between">
                <div class="font-poppins flex flex-col justify-between ">
                    <h1 class="person-name font-medium text-base">Roel Bayola</h1>
                    <h1 class="message-preview font-medium text-base text-black/50">Put your seed in me</h1>
                </div>
                <h1 class="message-time text-base font-medium text-black/50">7:45 PM</h1>

            </div>
        </div>
        <div
            class="message-person cursor-pointer flex items-center rounded-lg bg-white hover:bg-black/5 py-3 px-5 gap-2 justify-center mb-1">
            <img src="{{asset('img/tree-grower.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full">
            <div class="flex font-poppins w-full justify-between">
                <div class="font-poppins flex flex-col justify-between ">
                    <h1 class="person-name font-medium text-base">Roel Bayola</h1>
                    <h1 class="message-preview font-medium text-base text-black/50">Put your seed in me</h1>
                </div>
                <h1 class="message-time text-base font-medium text-black/50">7:45 PM</h1>

            </div>
        </div>
        <div
            class="message-person cursor-pointer flex items-center rounded-lg bg-white hover:bg-black/5 py-3 px-5 gap-2 justify-center mb-1">
            <img src="{{asset('img/tree-grower.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full">
            <div class="flex font-poppins w-full justify-between">
                <div class="font-poppins flex flex-col justify-between ">
                    <h1 class="person-name font-medium text-base">Roel Bayola</h1>
                    <h1 class="message-preview font-medium text-base text-black/50">Put your seed in me</h1>
                </div>
                <h1 class="message-time text-base font-medium text-black/50">7:45 PM</h1>

            </div>
        </div>

    </div>
    <div class="message-chat w-[70%] h-full bg-white rounded-lg shadow-md flex flex-col">

        <div
            class="conversation-header flex items-center rounded-lg bg-white py-2 px-5 gap-2 justify-center mb-1 border-b-2">
            <img src="{{asset('img/tree-grower.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full">

            <div class="flex font-poppins w-full justify-between">
                <div class="font-poppins flex flex-col justify-between ">
                    <h1 class="person-name font-medium text-base">Roel Bayola</h1>
                    <h1 class="person-status font-medium text-base text-[#60B733]">Online</h1>
                </div>
                <div class="flex gap-4">
                    <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="50" height="50" rx="25" fill="white" />
                        <rect x="0.25" y="0.25" width="49.5" height="49.5" rx="24.75" stroke="black"
                            stroke-opacity="0.3" stroke-width="0.5" />
                        <path
                            d="M16.6796 15.6362L18.6087 13.7071C18.9992 13.3166 19.6324 13.3166 20.0229 13.7071L23.6613 17.3455C24.0518 17.736 24.0518 18.3692 23.6613 18.7597L21.2111 21.2099C20.8336 21.5875 20.74 22.1642 20.9788 22.6418C22.3591 25.4024 24.5976 27.6409 27.3582 29.0212C27.8358 29.26 28.4125 29.1664 28.7901 28.7889L31.2403 26.3387C31.6308 25.9482 32.264 25.9482 32.6545 26.3387L36.2929 29.9771C36.6834 30.3676 36.6834 31.0008 36.2929 31.3913L34.3638 33.3204C32.2525 35.4317 28.9099 35.6693 26.5212 33.8777L23.2075 31.3925C21.464 30.0848 19.9152 28.536 18.6075 26.7925L16.1223 23.4788C14.3307 21.0901 14.5683 17.7475 16.6796 15.6362Z"
                            fill="#1E2F25" />
                    </svg>
                    <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="25" cy="25" r="25" fill="white" />
                        <circle cx="25" cy="25" r="24.75" stroke="black" stroke-opacity="0.3" stroke-width="0.5" />
                        <circle cx="16.5" cy="24.5" r="1.5" stroke="#33363F" stroke-width="3" stroke-linecap="round" />
                        <circle cx="25.5" cy="24.5" r="1.5" stroke="#33363F" stroke-width="3" stroke-linecap="round" />
                        <circle cx="34.5" cy="24.5" r="1.5" stroke="#33363F" stroke-width="3" stroke-linecap="round" />
                    </svg>
                </div>
            </div>
        </div>
        <!-- <hr class = "w-full border border-[#B5B5B5]"> -->
        <div class="conversation-body h-full w-full flex flex-col relative px-6 pt-6 py-4 overflow-y-auto">

            <div class="planter-message m-2">
                <div class="flex items-end font-poppins gap-2">
                    <img src="{{asset('img/tree-grower.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full mb-3">

                    <div class="flex flex-col">
                        <div class="flex flex-col-reverse font-poppins gap-1">
                            <h1 class="message-text text-base font-light py-2 px-4 bg-[#D3E1EC] rounded-3xl w-fit">I’ll
                                be updating about the tree from time to time sir.</h1>
                            <h1 class="message-text text-base font-light py-2 px-4 bg-[#D3E1EC] rounded-3xl w-fit ">I’ll
                                be</h1>
                        </div>
                        <h1 class="font-poppins text-[13px] font-light text-black/50">7:40pm</h1>
                    </div>
                </div>
            </div>


            <div class="customer-message flex flex-row-reverse m-2">
                <div class="flex flex-row-reverse items-end font-poppins gap-2">
                    <img src="{{asset('img/profile-pic.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full mb-3">

                    <div class="flex flex-col">
                        <div class="flex flex-col-reverse font-poppins gap-1 items-end">
                            <h1 class="message-text text-base font-light py-2 px-4 bg-[#D3E1EC] rounded-3xl w-fit">I'm
                                hopeless romantic all my life</h1>
                        </div>
                        <h1 class="font-poppins text-[13px] font-light text-black/50 self-end">7:46pm</h1>
                    </div>
                </div>
            </div>
            <div class="customer-message flex flex-row-reverse m-2">
                <div class="flex flex-row-reverse items-end font-poppins gap-2">
                    <img src="{{asset('img/profile-pic.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full mb-3">

                    <div class="flex flex-col">
                        <div class="flex flex-col-reverse font-poppins gap-1 items-end">
                            <h1 class="message-text text-base font-light py-2 px-4 bg-[#D3E1EC] rounded-3xl w-fit">I'm
                                hopeless romantic all my life</h1>
                        </div>
                        <h1 class="font-poppins text-[13px] font-light text-black/50 self-end">7:46pm</h1>
                    </div>
                </div>
            </div>  

            <div class="customer-message flex flex-row-reverse m-2">
                <div class="flex flex-row-reverse items-end font-poppins gap-2">
                    <img src="{{asset('img/profile-pic.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full mb-3">

                    <div class="flex flex-col">
                        <div class="flex flex-col-reverse font-poppins gap-1 items-end">
                            <h1 class="message-text text-base font-light py-2 px-4 bg-[#D3E1EC] rounded-3xl w-fit ">I’ll
                                be updating about the tree from time to time sir.</h1>
                            <h1 class="message-text text-base font-light py-2 px-4 bg-[#D3E1EC] rounded-3xl w-fit ">I’ll
                                be updating about the ballsack sir.</h1>
                                

                        </div>
                        <h1 class="font-poppins text-[13px] font-light text-black/50 self-end">7:48pm</h1>
                    </div>
                </div>
            </div>

            <div class="planter-message m-2">
                <div class="flex items-end font-poppins gap-2">
                    <img src="{{asset('img/tree-grower.svg')}}" alt="" class="w-[50px] h-[50px] rounded-full mb-3">

                    <div class="flex flex-col">
                        <div class="flex flex-col-reverse font-poppins gap-1">
                            <h1 class="message-text text-base font-light py-2 px-4 bg-[#D3E1EC] rounded-3xl w-fit">I
                                play pokemon go everyday</h1>
                            <h1 class="message-text text-base font-light py-2 px-4 bg-[#D3E1EC] rounded-3xl w-fit ">I
                                play pokemon go blot</h1>
                        </div>
                        <h1 class="font-poppins text-[13px] font-light text-black/50">7:50pm</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="converstaion-footer flex items-center w-ful gap-4 py-6 px-8 border-t-2">

            <button class="w-fit h-fit">
                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="25" cy="25" r="25" fill="white" />
                    <circle cx="25" cy="25" r="24.75" stroke="black" stroke-opacity="0.3" stroke-width="0.5" />
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M15.2551 15.2553C14.0835 16.4268 14.0835 18.3124 14.0835 22.0837V26.917C14.0835 30.6883 14.0835 32.5739 15.2551 33.7454C16.4266 34.917 18.3123 34.917 22.0835 34.917H26.9168C30.6881 34.917 32.5737 34.917 33.7453 33.7454C34.9168 32.5739 34.9168 30.6883 34.9168 26.917V22.0837C34.9168 19.2054 34.9168 17.4256 34.396 16.2232V29.7087C33.3955 29.7087 32.4361 29.3113 31.7286 28.6038L30.9457 27.8208L30.9456 27.8208C30.1384 27.0136 29.7348 26.61 29.2678 26.4629C28.8766 26.3396 28.457 26.3396 28.0658 26.4629C27.5988 26.61 27.1952 27.0136 26.388 27.8208L26.2702 27.9387L26.2701 27.9387C25.6203 28.5886 25.2953 28.9135 24.9449 28.9514C24.746 28.9729 24.5452 28.9342 24.3685 28.8404C24.0572 28.6751 23.8762 28.2527 23.5141 27.4079L23.4585 27.2781L23.4585 27.2781C22.6322 25.3501 22.2191 24.3862 21.4698 24.0739C21.2172 23.9687 20.9456 23.9164 20.6719 23.9203C19.8603 23.9319 19.1187 24.6735 17.6355 26.1567L15.646 28.1462V14.9258C15.507 15.0238 15.3772 15.1331 15.2551 15.2553Z"
                        fill="#1E2F25" />
                    <path
                        d="M15.0835 22.083C15.0835 20.1691 15.0856 18.8343 15.221 17.8272C15.3526 16.8488 15.5932 16.3307 15.9622 15.9617C16.3312 15.5927 16.8493 15.3521 17.8277 15.2205C18.8348 15.0851 20.1696 15.083 22.0835 15.083H26.9168C28.8307 15.083 30.1655 15.0851 31.1727 15.2205C32.151 15.3521 32.6691 15.5927 33.0382 15.9617C33.4072 16.3307 33.6478 16.8488 33.7793 17.8272C33.9147 18.8343 33.9168 20.1691 33.9168 22.083V26.9163C33.9168 28.8302 33.9147 30.165 33.7793 31.1722C33.6478 32.1505 33.4072 32.6686 33.0381 33.0377C32.6691 33.4067 32.151 33.6473 31.1727 33.7788C30.1655 33.9142 28.8307 33.9163 26.9168 33.9163H22.0835C20.1696 33.9163 18.8348 33.9142 17.8277 33.7788C16.8493 33.6473 16.3312 33.4067 15.9622 33.0377C15.5932 32.6686 15.3526 32.1505 15.221 31.1722C15.0856 30.165 15.0835 28.8302 15.0835 26.9163V22.083Z"
                        stroke="#222222" stroke-width="2" />
                    <circle cx="27.6248" cy="21.3753" r="2.08333" fill="#222222" />
                </svg>
            </button>

            <button class="w-fit h-fit">
                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="25" cy="25" r="25" fill="white" />
                    <circle cx="25" cy="25" r="24.75" stroke="black" stroke-opacity="0.3" stroke-width="0.5" />
                    <path
                        d="M26.7683 19.6692L22.7683 26.5974C22.216 27.554 22.5438 28.7771 23.5004 29.3294V29.3294C24.4569 29.8817 25.6801 29.554 26.2324 28.5974L30.2324 21.6692C31.337 19.756 30.6815 17.3096 28.7683 16.2051V16.2051C26.8551 15.1005 24.4088 15.756 23.3042 17.6692L19.3042 24.5974C17.6473 27.4671 18.6306 31.1367 21.5004 32.7935V32.7935C24.3701 34.4504 28.0396 33.4671 29.6965 30.5974L32.1965 26.2673"
                        stroke="#1E2F25" stroke-width="2" stroke-linecap="round" />
                </svg>
            </button>


            <textarea name="" id=""
                class="resize-none h-[50px] pt-3 px-8 focus:border-none border-none focus:ring-0 bg-black/5 placeholder:text-[15px] placeholder:font-normal text-[15px] font-normal font-poppins overflow-hidden rounded-3xl w-full"
                placeholder="Type a messsage"></textarea>

            <button class="w-fit h-fit bg-[#1E2F25] flex items-center gap-2 rounded-3xl px-6 py-[10px]">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M5.77706 8.6463L3.52982 7.89722L3.52981 7.89722L3.52981 7.89721C1.1766 7.11281 0 6.72061 0 5.99985C0 5.27909 1.17661 4.88689 3.52982 4.10249L12.043 1.26476C13.6988 0.712833 14.5267 0.436868 14.9637 0.873884C15.4007 1.3109 15.1247 2.1388 14.5728 3.79459L11.7351 12.3078L11.7351 12.3078L11.7351 12.3078C10.9507 14.661 10.5585 15.8376 9.83772 15.8376C9.11696 15.8376 8.72476 14.661 7.94036 12.3078L7.19128 10.0605L11.5448 5.70696C11.9354 5.31643 11.9354 4.68327 11.5448 4.29275C11.1543 3.90222 10.5211 3.90222 10.1306 4.29275L5.77706 8.6463Z"
                        fill="white" />
                </svg>
                <h1 class="font-poppins text-[18px] font-normal text-white"> Send</h1>
            </button>

        </div>


    </div>
</div>
@endsection