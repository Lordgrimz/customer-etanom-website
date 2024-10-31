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
        return redirect()->route('customer.dashboard')->with('logged-in', 'Welcome to Etanom! '. $name);
    }


    public function dashboard (){

        // Get all planters and trees, show the count in dashboard
        $planters = Planter::all();
        $planterCount = Planter::count();

        $trees = Trees::all();
        $treesCount = Trees::count();

        return view('customers.dashboard.index',  compact('planters', 'planterCount', 'trees', 'treesCount'));
    }

    public function plant (){
        
        $trees = Trees::all();

        return view('customers.plant', compact('trees'));
    }

    public function buyPlant($treeId)
    {
        // Find the tree by its ID or fail if not found
        $tree = Trees::findOrFail($treeId);

        // Get the planters who have this tree
        $planters = Planter::whereHas('trees', function($query) use ($treeId) {
            // Filter planters who have the specific tree by its ID
            $query->where('trees.id', $treeId);
        })->get();

        // Return the view with the planters and tree data
        return view('customers.buyplant', compact('planters', 'tree'));
    }

    public function profile (){
        $customer = Auth::user();
        // dd($customer);
        return view('customers.profile.index', compact('customer'));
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


    public function message (){

        return view('customers.message.index');
    }

   
}



  