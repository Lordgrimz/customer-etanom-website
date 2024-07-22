<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function phone() {
        // Example data to pass to the view
        $data = ['pageTitle' => 'Welcome Page'];
        return view('customers.phone', $data);
    }
    
    public function email() {
        // Example data to pass to the view
        $data = ['pageTitle' => 'Email Page'];
        return view('customers.email', $data);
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



  