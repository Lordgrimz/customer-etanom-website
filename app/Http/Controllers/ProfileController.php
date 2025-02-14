<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{   

    function formatPhoneNumber($number) {
        // Remove any non-numeric characters
        if ($number === 'Not Provided' || empty($number)) {
            return 'Not Provided';
        }
        
        $number = preg_replace('/\D/', '', $number);
    
        // Add the country code '63' if it starts with '9' (Philippines format assumption)
        if (substr($number, 0, 1) === '9') {
            $number = '63' . $number;
        }
    
        // Format the number as +(63) 906 163 9102
        return preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})/', '+($1) $2 $3 $4', $number);
    }
    
    public function profile (){
        $customer = Auth::user();
        $customer->phone_number = $this->formatPhoneNumber($customer->phone_number);
        return view('customers.profile.index', compact('customer'));
    }

    // /**
    //  * Display the user's profile form.
    //  */
    // public function edit(Request $request): View
    // {
    //     return view('profile.edit', [
    //         'user' => $request->user(),
    //     ]);
    // }

    // /**
    //  * Update the user's profile information.
    //  */
    // public function update(ProfileUpdateRequest $request): RedirectResponse
    // {
    //     $request->user()->fill($request->validated());

    //     if ($request->user()->isDirty('email')) {
    //         $request->user()->email_verified_at = null;
    //     }

    //     $request->user()->save();

    //     return Redirect::route('profile.edit')->with('status', 'profile-updated');
    // }

    // /**
    //  * Delete the user's account.
    //  */
    // public function destroy(Request $request): RedirectResponse
    // {
    //     $request->validateWithBag('userDeletion', [
    //         'password' => ['required', 'current_password'],
    //     ]);

    //     $user = $request->user();

    //     Auth::logout();

    //     $user->delete();

    //     $request->session()->invalidate();
    //     $request->session()->regenerateToken();

    //     return Redirect::to('/');
    // }
}
