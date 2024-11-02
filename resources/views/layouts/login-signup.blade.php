<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="shortcut icon" href="{{ asset('img/etanom-icon.png') }}" type="image/png">
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/login-signup.js'])
    </head>
    <body>
        <div class="max-sm:bg-white xl:grid grid-cols-2 min-h-screen w-full bg-no-repeat bg-cover" style="background-image:url('{{ asset('img/bg.svg') }}')">
        <style>
            @media (max-width: 639px) {
                .max-sm\:bg-white {
                    background-image: none !important;
                    background-color: white !important;
                }
            }
        </style>
            <div class="first-grid relative overflow-hidden">
                <div class="flex-col items-center signupText px-16 gap-4 mt-4 hidden sm:flex">
                    <img src="{{ asset('img/ETANOM.png') }}" alt="" class="h-10 mt-8">
                    <h1 class="font-montserrat text-5xl text-white text-center font-black">Connect to a local, <br> and plant a tree</h1>
                    <h1 class="font-montserrat md:text-lg text-sm  font-semibold text-center text-[#716600]">Direct and hassle-free way to plant a tree with a local planter.</h1>
                    <img src="{{ asset('img/trypic.png') }}" alt="" class="{{ Request::is('signup') ? 'hidden xl:block w-auto h-full object-contain absolute -bottom-64' : 'hidden xl:block w-auto h-full object-contain absolute -bottom-64' }}">
                </div>
            </div>
            @yield('second-grid')
        </div>
    </body>
</html>
