@section('title', 'Hooray!')
@extends('layouts.customer-sidebar')

@section('content')

<div class="h-screen w-full bg-white sm:bg-[#F7F8FA] flex flex-col items-center justify-center py-8">
    <div class = "w-[1150px] bg-white relative h-[700px] shadow-custom-shadow rounded-lg flex flex-col-reverse place-items-center font-poppins">

        <img src="{{ asset('img/plant/hooray-bg.svg') }}" alt="Background" class = "absolute top-0 w-full">
        <img src="{{ asset('img/plant/hooray-tree.svg') }}" alt="Background Tree" class = "absolute top-24 self-center w-52">
        <span class = "flex flex-col justify-center items-center w-full gap-10 mb-12">
            <p class = "text-6xl font-semibold text-textGreen">Hurray!</p>
            <p class = "text-lg font-light text-black text-center">We have contacted your Tree-grower. Please wait for them to accept your order <br> and plant the tree.  We’ll let you know and update you of the status.</p>
            <a href="/dashboard" class = "text-lg text-white bg-textGreen hover:bg-textGreen/90 py-2 w-72 text-center rounded-lg">Done</a>
        </span>
        


    </div>

</div>


@endsection