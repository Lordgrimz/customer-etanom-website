<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Customer;

class SettingsController extends Controller
{
    public function settings (){

        $jsonPath = storage_path('app/data/ph_data2019.json');
        $jsonContent = file_get_contents($jsonPath);
        $phData = json_decode($jsonContent, true);

        $customer = Auth::user();
        $addressParts = explode(', ', $customer->address);

        $address = [
            'province' => $addressParts[3] ?? '',
            'municipality' => $addressParts[2] ?? '',
            'barangay' => $addressParts[1] ?? '',
            'street' => $addressParts[0] ?? '',
        ];

        return view('customers.settings.index', compact('customer','address', 'phData'));
    }

    public function updateProfile(Request $request)
    {   
        
        //Get the current authenticated customer
        $customer = Auth::user();

        // Valiate the incoming request data
        $request->validate([
            'province' => 'nullable|string|max:255',
            'municipality' => 'nullable|string|max:255',
            'barangay' => 'nullable|string|max:255',
            'street' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birthdate' => 'nullable|date|before:today', // Ensure birthdate is a valid date and before today
            'gender' => 'nullable|in:Male,Female,Nonbinary', // Ensure gender is one of the specified values
        ]);
        
        /** @var Customer $customer */

        //Updaate the customer's first and last name
        $customer->first_name = $request->input('first_name');
        $customer->last_name = $request->input(key: 'last_name');
        $customer->gender = $request->input('gender'); // Update gender
        $customer->birthdate = $request->input('birthdate'); // Update gender
        //Combine the address fields to form a single address string
        $customer->address = trim("{$request->street}, {$request->barangay}, {$request->municipality}, {$request->province}", ', ');
    
        
    
        //Save the updated customer data
        $customer->save();

        return redirect()->route('customer.settings')->with('success', 'Successfully Updated');
    }

    public function updateProfilePicture(Request $request)
    {
        $customer = Auth::user();

        // Validate only the profile picture
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Set max to 2MB
        ], [
            'profile_picture.max' => 'The profile picture must not exceed 2MB.', // Custom error message
            'profile_picture.required' => 'A profile picture is required.', // Custom error message for required
            'profile_picture.image' => 'The file must be an image.', // Custom error message for image
            'profile_picture.mimes' => 'The profile picture must be a file of type: jpeg, png, jpg, gif.', // Custom error message for mimes
        ]);

        /** @var Customer $customer */

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if it exists
            if ($customer->profile_picture_path) {
                Storage::disk('public')->delete($customer->profile_picture_path);
            }

            // Store the new profile picture and save the path
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');
            $customer->profile_picture_path = $path;
            $customer->save();
        }

        return redirect()->route('customer.profile')->with('success', 'Profile picture updated successfully.');
    }   



    
}
