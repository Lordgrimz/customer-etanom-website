<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CustomerSignupRequest;
use App\Models\Customer;
use App\Models\Planter;
use App\Models\Trees;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function phone() {
        // Example data to pass to the view
        $data = ['pageTitle' => 'Welcome Page'];
        return view('customers.login.phone', $data);
    }
    
    public function email() {
        // Example data to pass to the view
        return view('customers.login.email');
    }

    public function showSignupForm()
    {
        return view('customers.login.signup'); 
    }
    public function signup(CustomerSignupRequest $request)
    {   
        //Store the uploaded validd ID file if uploaded.
        $path = $request->file('valid_id') ? $request->file('valid_id')->store('valid_ids') : null;

        // Create a new customer record in the database
        $customer = Customer::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'address' => $request->address,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'valid_id_path' => $path,
        ]);

        //Combine the first name and last name to get the customer full name
        $name = $customer->first_name . ' ' . $customer->last_name;

        // Register andd Log the customer in after registration
        event(new Registered($customer));
        auth()->login($customer);

        // Redirect the customer to the dashboard with a success message
        return redirect()->route('customers.dashboard.index')->with('logged-in', 'Welcome to Etanom! '. $name);
    }

    
    


    

   
}



  