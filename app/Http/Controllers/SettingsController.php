<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;

class SettingsController extends Controller
{
    public function settings (){
        $customer = Auth::user();
        $addressParts = explode(', ', $customer->address);

        $address = [
            'street' => $addressParts[0] ?? '',
            'zip_code' => $addressParts[1] ?? '',
            'city' => $addressParts[2] ?? '',
            'country' => $addressParts[3] ?? '',
        ];

        return view('customers.settings.index', compact('customer','address'));
    }

    public function updateProfile(Request $request)
    {   
        //Get the current authenticated customer
        $customer = Auth::user();

        // Valiate the incoming request data
        $request->validate([
            'street' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
        ]);
        
        /** @var Customer $customer */

        //Updaate the customer's first and last name
        $customer->first_name = $request->input('first_name');
        $customer->last_name = $request->input('last_name');
        
        //Combine the address fields to form a single address string
        $customer->address = trim("{$request->street}, {$request->zip_code}, {$request->city}, {$request->country}", ', ');

        //Save the updated customer data
        $customer->save();

        return redirect()->route('customer.settings')->with('success', 'Successfully Updated');
    }
}
