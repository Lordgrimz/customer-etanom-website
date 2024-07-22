<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function welcomepage (){

    return view('customers.welcomepage');
    }

    public function signup (){

        return view('customers.signup');
    }

    public function dashboard (){

        return view('customers.dashboard.main');
    }

    public function plant (){

        return view('customers.plant');
    }

    public function profile (){

        return view('customers.profile.main');
    }

    public function settings (){

        return view('customers.settings.main');
    }
    public function message (){

        return view('customers.message.main');
    }
}



  