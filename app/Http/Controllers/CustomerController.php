<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests\CustomerSignupRequest;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Auth\Events\Registered;
class CustomerController extends Controller
{
    public function phone() {
        // Example data to pass to the view
        $data = ['pageTitle' => 'Welcome Page'];
        return view('customers.phone', $data);
    }
    
    public function email() {
        // Example data to pass to the view
        return view('customers.email');
    }


    public function showSignupForm()
    {
        return view('customers.signup'); // Adjust the view name as needed
    }
    public function signup(CustomerSignupRequest $request)
    {
        $path = $request->file('valid_id') ? $request->file('valid_id')->store('valid_ids') : null;

        $customer = Customer::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'valid_id_path' => $path,
        ]);

        event(new Registered($customer));

        auth()->login($customer);

        return redirect()->route('customer.dashboard');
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



  