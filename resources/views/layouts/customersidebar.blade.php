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
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
        
        <!-- Scripts -->
        <script src="https://kit.fontawesome.com/14810c9431.js" crossorigin="anonymous"></script>
        <script src="https://unpkg.com/flowbite@1.4.0/dist/flowbite.js"></script>

        
        
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @yield('scripts')
    </head>
   <body class = "bg-white sm:bg-[#C9EFD0]">

        <div class="header z-10 bg-white w-full h-12 fixed flex items-center top-0 drop-shadow-xl max-sm:hidden">
            <img src="{{ asset('img/ETANOM.png') }}" alt="" class = "w-auto h-8 ml-8">
        </div>
        
        

            <div class="sidebar max-sm:hidden -left-52 w-52 lg:left-0 h-full fixed top-12 bottom-0 lg-left-0 bg-[#7CCF51] rounded-tr-3xl border-black/15 border-1 flex flex-col pt-10 pl-6 overflow-hidden shadow-custom-shadow">

            <button id="btn-close-sidebar" class="lg:opacity-0 text-base absolute top-2 right-2 text-black rounded-full p-1 border-2 font-mono bg-[#E5E5E5]"><svg width="12" height="12" viewBox="0 0 35 35" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M28.5048 26.1832C28.813 26.4914 28.9862 26.9094 28.9862 27.3453C28.9862 27.7812 28.813 28.1992 28.5048 28.5074C28.1966 28.8156 27.7786 28.9888 27.3427 28.9888C26.9068 28.9888 26.4888 28.8156 26.1806 28.5074L17.5003 19.8244L8.8173 28.5047C8.50909 28.8129 8.09107 28.9861 7.65519 28.9861C7.21931 28.9861 6.80129 28.8129 6.49308 28.5047C6.18487 28.1965 6.01172 27.7785 6.01172 27.3426C6.01172 26.9067 6.18487 26.4887 6.49308 26.1805L15.1761 17.5002L6.49581 8.8172C6.1876 8.50899 6.01445 8.09097 6.01445 7.65509C6.01445 7.21922 6.1876 6.80119 6.49581 6.49298C6.80402 6.18477 7.22205 6.01162 7.65792 6.01162C8.0938 6.01162 8.51182 6.18477 8.82003 6.49298L17.5003 15.176L26.1833 6.49161C26.4915 6.1834 26.9095 6.01025 27.3454 6.01025C27.7813 6.01025 28.1993 6.1834 28.5075 6.49161C28.8157 6.79983 28.9889 7.21785 28.9889 7.65372C28.9889 8.0896 28.8157 8.50762 28.5075 8.81583L19.8245 17.5002L28.5048 26.1832Z" fill="#333333"/>
            </svg>
            </button>
            <div class="flex flex-col justify-between h-full mb-24">
                <div class="">
                    <div class="sidebar-item flex p-0 m-0 rounded-l-lg group w-full hover:bg-white" data-link="dashboard">
                        <a href="/dashboard" class="sidebar-link w-[95%] flex items-center gap-3 text-white group-hover  font-poppins font-base font-semibold group-hover:text-[#444444] p-2.5 rounded-l-lg">
                            <img src="{{ asset('img/home.svg') }}" alt="" class="dashboard-icon group-hover:hidden">
                            <img src="{{ asset('img/home-active.svg') }}" alt="dashboard" class="dashboard-icon-brown hidden group-hover:block">
                            Dashboard
                        </a>
                    </div>

                    <div class="sidebar-item flex p-0 m-0 rounded-l-lg group w-full hover:bg-white" data-link="plant">
                        <a href="/plant" class="sidebar-link w-[95%] flex items-center gap-3 text-white group-hover font-poppins font-base font-semibold group-hover:bg-white group-hover:text-[#444444] p-2.5 rounded-l-lg">
                        <img src="{{ asset('img/mobile-plant.svg') }}" alt="" class="plant-icon group-hover:hidden w-6 h-6">
                        <img src="{{ asset('img/plant-active.svg') }}" alt="plant" class="plant-icon-brown hidden group-hover:block">
                        Plant
                        </a>
                    </div>

                    <div class="sidebar-item flex p-0 m-0 rounded-l-lg group w-full hover:bg-white" data-link="profile">
                        <a href="/profile" data-link="profile" class="sidebar-link w-[95%] flex items-center gap-3 text-white font-poppins font-base font-semibold hover:bg-white group-hover:text-[#444444] p-2.5 rounded-l-lg group-hover">
                        <img src="{{ asset('img/profile.svg') }}" alt="" class="profile-icon group-hover:hidden">
                        <img src="{{ asset('img/profile-active.svg') }}" alt="profile" class="profile-icon-brown hidden group-hover:block">
                        Profile</a>
                    </div>
                    <div class="sidebar-item flex p-0 m-0 rounded-l-lg group w-full hover:bg-white" data-link="message">
                        <a href="/message" data-link="message" class="sidebar-link w-[95%] flex items-center gap-3 text-white font-poppins font-base font-semibold hover:bg-white group-hover:text-[#444444] p-2.5 rounded-l-lg group-hover">
                            <img src="{{ asset('img/message.svg') }}" alt="Messages" class="message-icon group-hover:hidden">
                            <img src="{{ asset('img/message-active.svg') }}" alt="Messages" class="message-icon-brown hidden group-hover:block">
                            Messages
                        </a>
                    </div>

                    <div class="sidebar-item flex p-0 m-0 rounded-l-lg group w-full hover:bg-white" data-link="settings">
                        <a href="/settings" data-link="settings" class="w-[95%] sidebar-link flex group-hover items-center gap-3 text-white font-poppins font-base font-semibold hover:bg-white group-hover:text-[#444444] p-2.5 rounded-l-lg">
                        <img src="{{ asset('img/settings.svg') }}" alt="" class="settings-icon group-hover:hidden">
                        <img src="{{ asset('img/settings-active.svg') }}" alt="settings" class="settings-icon-brown hidden group-hover:block">

                        Settings</a>
                    </div>
                </div>

                <div class="w-full h-fit flex flex-col">
                    <hr class="border-t-[2px] border-white w-full mt-4 mb-2">
                    <form method="POST" action="{{ route('logout') }}" class="sidebar-item flex p-0 m-0 rounded-l-lg group w-full hover:bg-white" data-link="welcome">
                        @csrf
                        @method('POST')
                        <button type="submit" class="sidebar-link w-[95%] flex items-center gap-3 text-white group-hover font-poppins font-base font-semibold group-hover:text-[#444444] p-2.5 rounded-l-lg">
                            <img src="{{ asset('img/logout.svg') }}" alt="" class="logout-icon group-hover:hidden">
                            <img src="{{ asset('img/logout-active.svg') }}" alt="logout" class="logout-icon-brown hidden group-hover:block">
                            Logout
                        </button>
                    </form>
                </div>

            </div>            
            </div>

            <div class="mobile-sidebar fixed h-20 w-full z-10 bg-[#4DA444] bottom-0 grid grid-cols-4 place-items-center px-4 sm:hidden">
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

            <div class="container lg:ml-52 w-auto max-w-full -z-1 h-fit relative border-black top-0 sm:top-[48px] flex flex-col">
                <div class="flex flex-col flex-1 overflow-hidden">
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
   </body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('.sidebar-link');
    const items = document.querySelectorAll('.sidebar-item');

    // Define a CSS filter to simulate the #444444 color for SVG images
    const svgFilterActive = 'filter: grayscale(100%) brightness(0) invert(1) sepia(100%) saturate(0%) hue-rotate(180deg) brightness(29%) contrast(89%);';
    const svgFilterInactive = 'filter: none;'; // No filter for white color

    // links.forEach(link => {
    //     link.addEventListener('click', function (event) {
    //         // Check if the clicked link is the logout button
    //         if (this.closest('form')) {
    //             // Allow the form to submit normally
    //             return;
    //         }
            
    //         event.preventDefault();
    //         const url = this.getAttribute('href');
    //         // Navigate to the URL
    //         window.location.assign(url);
    //     });
    // });

    // Check the current URL and set the active class accordingly, adjust SVG color
    const currentUrl = window.location.pathname;
    links.forEach(link => {
        if (link.getAttribute('href') === currentUrl) {
            link.classList.remove('text-white');
            link.classList.add('bg-white', 'text-[#444444]', 'border-r-8', 'border-[#7CCF51]');
            link.parentNode.classList.add('bg-white', 'text-[#444444]');
            link.querySelector('img').style = svgFilterActive; // Change SVG color to #444444
        } else {
            link.classList.add('text-white'); // Ensure non-active links are white
            link.querySelector('img').style = svgFilterInactive; // Reset SVG color to white
    }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebarClose = document.querySelector('#btn-close-sidebar');

    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('left-0');
        sidebar.classList.toggle('-left-52');
        sidebar.classList.toggle('z-20');
    });

    sidebarClose.addEventListener('click', function() {
        sidebar.classList.remove('left-0');
        sidebar.classList.add('-left-52');
        sidebar.classList.remove('z-20');
    });
});


document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('.mobile-sidebar-link');

    const currentUrl = window.location.pathname;
    links.forEach(link => {
        if (link.getAttribute('href') === currentUrl) {

            // Change the SVG images
            const defaultImg = link.querySelector('img:not(.group-hover\\:block)');
            const activeImg = link.querySelector('.group-hover\\:block');

            if (defaultImg && activeImg) {
                defaultImg.classList.add('hidden');
                activeImg.classList.remove('hidden');
            }
        } 
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.sidebar-link, button, .btn-plant-purchase, .choose-planter-card');
    
    // Apply click event listener to each button
    buttons.forEach(button => {
        button.addEventListener('click', () => {
            // Add the animate-click class to trigger the animation
            button.classList.add('animate-click');
            
            // Remove the class after the animation duration (0.2s)
            setTimeout(() => {
                button.classList.remove('animate-click');
            }, 200); // Match the animation duration in your Tailwind config
        });
    });
});

</script>