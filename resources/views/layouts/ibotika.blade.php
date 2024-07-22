<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
      <header class = "bg-white h-10 px-8 py-8 pb-16">
        <div class = "flex justify-between items-center">
            <div class = "fond-bold text-2xl">
                <img class = "h-10 w-auto"src="https://ibotika.com/img/ibotika-logo.png" alt="">
            </div>
            <div>
                <ul class = "flex gap-12">
                    <li>Products</li>
                    <li>Customers</li>
                    <li>Blog</li>
                    <li>About</li>
                </ul>
            </div>
        </div>
        
      </header>
      <section>
        <div class = "grid grid-cols-2 h-48">
            <div class = "px-32 py-32">
                <h1 class = "font-bold text-6xl text-blue-500 2xl:text-gray-900" >Transform your Pharmacy with 
                    <span class = "text-red-500"><br>iBotika Plus</span></h1> 
                <p class = "mt-8">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Magni nulla exercitationem doloremque explicabo non in minus quam id, sapiente accusamus, quas dolores adipisci aperiam vero obcaecati qui facere tenetur provident.</p>
                
            </div>
            <div class = "mx-auto my-auto">
                <img class = "h-80 w-auto rounded-md"src="https://images.newscientist.com/wp-content/uploads/2019/06/18153152/medicineshutterstock_1421041688.jpg" alt="">
            </div>
        </div>
      </section>
    </body>
</html>
