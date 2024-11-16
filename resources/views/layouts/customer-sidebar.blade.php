<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Laravel'))</title>
        <link rel="shortcut icon" href="{{ asset('img/etanom-icon.png') }}" type="image/png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figw:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

        
        <!-- Scripts -->
        <script src="https://kit.fontawesome.com/14810c9431.js" crossorigin="anonymous"></script>
        <script src="https://unpkg.com/flowbite@1.4.0/dist/flowbite.js"></script>

        
        
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/sidebar.js'])
        @yield('scripts-css')
  
    </head>
   <body class = "bg-white sm:bg-[#C9EFD0]">
        <div id="loading-background" class="h-screen w-screen bg-white absolute z-50 flex items-center justify-center mt-12 animate-fadeOut">
            <img id="loading-image" src="{{asset('img/etanom.png')}}" alt="Loading..." class = "animate-bounce">
        </div>
        <div class="header z-10 bg-white w-full h-12 fixed flex items-center justify-between top-0 drop-shadow-xl max-sm:hidden px-8">
            <img src="{{ asset('img/ETANOM.png') }}" alt="" class = "w-auto h-8">
            <a href = "/profile" class = "flex items-center justify-center gap-2">
                <div class="h-8 w-8 overflow-hidden rounded-full border border-tab">
                    <img src="{{ $customer->profile_picture_path ? asset('storage/' . $customer->profile_picture_path) : asset('img/personal-profile.svg') }}" 
                        alt="Profile Picture"
                        class="h-full w-full object-cover">
                </div>
                <!-- <p class = "font-poppins text-sm font-bold text-textGreen">{{$customer->first_name}} {{$customer->last_name}}</p> -->
            </a>
        </div>
        
        

            <div class="sidebar max-sm:hidden -left-52 w-56 lg:left-0 h-full fixed top-12 bottom-0 bg-[#7CCF51] border-black/15 border-1 flex flex-col pt-10 pl-4 overflow-hidden shadow-custom-shadow">

            <button id="btn-close-sidebar" class="lg:opacity-0 text-base absolute top-2 right-2 text-black rounded-full p-1 border-2 font-mono bg-[#E5E5E5]"><svg width="12" height="12" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M28.5048 26.1832C28.813 26.4914 28.9862 26.9094 28.9862 27.3453C28.9862 27.7812 28.813 28.1992 28.5048 28.5074C28.1966 28.8156 27.7786 28.9888 27.3427 28.9888C26.9068 28.9888 26.4888 28.8156 26.1806 28.5074L17.5003 19.8244L8.8173 28.5047C8.50909 28.8129 8.09107 28.9861 7.65519 28.9861C7.21931 28.9861 6.80129 28.8129 6.49308 28.5047C6.18487 28.1965 6.01172 27.7785 6.01172 27.3426C6.01172 26.9067 6.18487 26.4887 6.49308 26.1805L15.1761 17.5002L6.49581 8.8172C6.1876 8.50899 6.01445 8.09097 6.01445 7.65509C6.01445 7.21922 6.1876 6.80119 6.49581 6.49298C6.80402 6.18477 7.22205 6.01162 7.65792 6.01162C8.0938 6.01162 8.51182 6.18477 8.82003 6.49298L17.5003 15.176L26.1833 6.49161C26.4915 6.1834 26.9095 6.01025 27.3454 6.01025C27.7813 6.01025 28.1993 6.1834 28.5075 6.49161C28.8157 6.79983 28.9889 7.21785 28.9889 7.65372C28.9889 8.0896 28.8157 8.50762 28.5075 8.81583L19.8245 17.5002L28.5048 26.1832Z" fill="#333333"/>
            </svg>
            </button>
            <div class="flex flex-col justify-between h-full mb-24">
                <div class="">
                    <a href="/dashboard" class="sidebar-item text-white group w-full gap-3 py-2.5 pr-2.5 pl-5" data-link="dashboard">
                        <img src="{{ asset('img/home.svg') }}" alt="" class="passive group-hover:hidden">
                        <img src="{{ asset('img/home-active.svg') }}" alt="dashboard" class="active hidden group-hover:block">
                        <p class = "group-hover:text-[#444444]">Dashboard</p>
                        <span class = "w-2 h-full bg-[#7CCF51] absolute hidden right-1.5"></span>
                        
                    </a>

                    <a href="/plant" class="sidebar-item text-white group w-full gap-3 py-2.5 pr-2.5 pl-5" data-link="plant">
                        <img src="{{ asset('img/mobile-plant.svg') }}" alt="" class="passive group-hover:hidden w-6 h-6">
                        <img src="{{ asset('img/plant-active.svg') }}" alt="plant" class="active hidden group-hover:block">
                        <p class = "group-hover:text-[#444444]">Plant</p>
                        <span class = "w-2 h-full bg-[#7CCF51] absolute hidden right-1.5"></span>
                    </a>
                   
                    <a href="/profile" data-link="profile" class="sidebar-item text-white group w-full gap-3 py-2.5 pr-2.5 pl-5">
                        <img src="{{ asset('img/profile.svg') }}" alt="" class="passive group-hover:hidden">
                        <img src="{{ asset('img/profile-active.svg') }}" alt="profile" class="active hidden group-hover:block">
                        <p class = "group-hover:text-[#444444]">Profile</p>
                        <span class = "w-2 h-full bg-[#7CCF51] absolute hidden right-1.5"></span>
                    </a>

                    <a href="/message" data-link="message" class="sidebar-item text-white group w-full gap-3 py-2.5 pr-2.5 pl-5">
                        <img src="{{ asset('img/message.svg') }}" alt="Messages" class="passive group-hover:hidden">
                        <img src="{{ asset('img/message-active.svg') }}" alt="Messages" class="active hidden group-hover:block">
                        <p class = "group-hover:text-[#444444]">Message</p>
                        <span class = "w-2 h-full bg-[#7CCF51] absolute hidden right-1.5"></span>
                    </a>
                 
                    <a href="/settings" data-link="settings" class="sidebar-item text-white group w-full gap-3 py-2.5 pr-2.5 pl-5">
                        <img src="{{ asset('img/settings.svg') }}" alt="" class="passive group-hover:hidden">
                        <img src="{{ asset('img/settings-active.svg') }}" alt="settings" class="active hidden group-hover:block">
                        <p class = "group-hover:text-[#444444]">Settings</p>
                        <span class = "w-2 h-full bg-[#7CCF51] absolute hidden right-1.5"></span>
                    </a>
                 
                </div>

                <div class="w-full h-fit flex flex-col">
                    <hr class="border-t-[2px] border-white w-full mt-4 mb-2">
                    <form method="POST" action="{{ route('logout') }}" class="sidebar-item flex rounded-l-lg hover:bg-white p-0 m-0 group w-full" data-link="welcome">
                        @csrf
                        @method('POST')
                        <button type="submit" class="sidebar-link w-[95%] flex items-center gap-3 text-white group-hover font-poppins font-base font-semibold group-hover:text-[#444444] py-2.5 pr-2.5 pl-5 rounded-l-lg">
                            <img src="{{ asset('img/logout.svg') }}" alt="" class="logout-icon group-hover:hidden">
                            <img src="{{ asset('img/logout-active.svg') }}" alt="logout" class="logout-icon-brown hidden group-hover:block">
                            Logout
                        </button>
                    </form>
                </div>

            </div>            
            </div>

            <div class="mobile-sidebar fixed h-20 w-full z-10 bg-textGreen bottom-0 grid grid-cols-4 place-items-center px-4 sm:hidden">
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <a href = "/dashboard" class="mobile-sidebar-link flex flex-col items-center justify-center w-full h-full group">
                        <img src="{{ asset('img/home.svg') }}" alt="" class="w-8 h-8 group-hover:hidden">
                        <img src="{{ asset('img/mobile-home-active.svg') }}" alt="" class="w-8 h-8 hidden group-hover:block">
                        <h1 class = "font-poppins text-xs text-white font-semibold">Dashboard</h1>
                    </a>
                </div>
              
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <a href = "/plant" class="mobile-sidebar-link flex flex-col items-center justify-center w-full h-full group">
                        <img src="{{ asset('img/mobile-plant.svg') }}" alt="" class="w-8 h-8 group-hover:hidden">
                        <img src="{{ asset('img/mobile-plant-active.svg') }}" alt="" class="w-8 h-8 hidden group-hover:block">
                        <h1 class = "font-poppins text-xs text-white font-semibold">Plant</h1>
                    </a>
                </div>
              
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <a href = "/profile" class="mobile-sidebar-link flex flex-col items-center justify-center w-full h-full group">
                        <img src="{{ asset('img/profile.svg') }}" alt="" class="w-8 h-8 group-hover:hidden">
                        <img src="{{ asset('img/mobile-profile-active.svg') }}" alt="" class="w-8 h-8 hidden group-hover:block">
                        <h1 class = "font-poppins text-xs text-white font-semibold">Profile</h1>
                    </a>
                </div>
              
                <div class="flex flex-col items-center justify-center w-full h-full">
                    <a href = "/message" class="mobile-sidebar-link flex flex-col items-center justify-center w-full h-full group">
                        <img src="{{ asset('img/message.svg') }}" alt="" class="w-8 h-8 group-hover:hidden">
                        <img src="{{ asset('img/mobile-message-active.svg') }}" alt="" class="w-8 h-8 hidden group-hover:block">
                        <h1 class = "font-poppins text-xs text-white font-semibold">Messages</h1>
                    </a>
                </div>
              
  
            </div>

            <div class="container lg:ml-56 w-auto max-w-full -z-1 h-fit relative border-black top-0 sm:top-[48px] flex flex-col">
                <div class="flex flex-col w-full overflow-hidden">
                <button class="sidebar-toggle lg:hidden w-fit h-fit self-start fixed bg-[#7CCF51] rounded-md p-1 z-10 -left-1 max-sm:hidden">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 17l5-5-5-5M19.8 12H9M13 22a10 10 0 1 1 0-20"/></svg>
                </button>
                    @yield('content')
                </div>
            </div>

            <div class="fixed bottom-8 left-1/2 transform -translate-x-1/2 z-10 w-fit font-poppins">
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success text-xs bg-[#7CCF51] px-4 py-2 border w-fit rounded-2xl text-white animate-fadeOut">
                        {{ session('success') }}
                    </div>
                @endif
            </div>
            <div class="fixed top-16 left-1/2 transform -translate-x-1/2 z-10 w-fit font-poppins">

                @if (session('logged-in'))
                    <div class="alert alert-success text-xs bg-[#7CCF51] px-4 py-2 border w-fit rounded-2xl text-white animate-fadeOut">
                        {{ session('logged-in') }}
                    </div>
                @endif
            </div>

            @if ($errors->has('profile_picture'))
           
                <div class="fixed bottom-8 right-8 z-10 font-poppins w-fit h-fit p-4 bg-white shadow-custom-shadow flex items-center justify-center animate-fadeOut rounded-sm">
                    <div class="text-black text-sm">
                        {{ $errors->first('profile_picture') }}
                    </div>
                </div>
            @endif

   </body>
</html>


<script>
    document.body.style.overflow = 'hidden';
    // Hide the loading background after the page has fully loaded
    window.addEventListener("load", function() {
        hideLoadingBackground();
    });

    function hideLoadingBackground() {
        const loadingBackground = document.getElementById("loading-background");
        if (loadingBackground) {
            loadingBackground.style.display = "none";
            document.body.style.overflow = '';

        }
    }
</script>