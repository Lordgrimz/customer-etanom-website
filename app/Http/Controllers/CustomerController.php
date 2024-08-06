<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CustomerSignupRequest;
use App\Models\Customer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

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

        $name = $customer->first_name . ' ' . $customer->last_name;
        event(new Registered($customer));

        auth()->login($customer);

        return redirect()->route('customer.dashboard')->with('logged-in', 'Welcome to Etanom! '. $name);
    }


    public function dashboard (){

        return view('customers.dashboard.main');
    }

    public function plant (){

        return view('customers.plant');
    }

    public function profile (){
        $customer = Auth::user();
        // dd($customer);
        return view('customers.profile.main', compact('customer'));
    }

    public function settings (){
        $customer = Auth::user();
        $addressParts = explode(', ', $customer->address);

        $address = [
            'street' => $addressParts[0] ?? '',
            'zip_code' => $addressParts[1] ?? '',
            'city' => $addressParts[2] ?? '',
            'country' => $addressParts[3] ?? '',
        ];

        return view('customers.settings.main', compact('customer','address'));
    }

    public function updateProfile(Request $request)
    {
        $customer = Auth::user();
        $request->validate([
            'street' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
        ]);

        /** @var Customer $customer */
        $customer->first_name = $request->input('first_name');
        $customer->last_name = $request->input('last_name');
        
        $customer->address = trim("{$request->street}, {$request->zip_code}, {$request->city}, {$request->country}", ', ');
        $customer->save();

        return redirect()->route('customer.settings')->with('success', 'Successfully Updated');
    }


    public function message (){

        return view('customers.message.main');
    }

   
}



  