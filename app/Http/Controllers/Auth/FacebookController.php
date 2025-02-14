<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Customer;

class FacebookController extends Controller
{
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback ()
    {
        try {
            $facebookUser = Socialite::driver('facebook')->user();

            // Extract first and last name
            $nameParts = explode(' ', $facebookUser->getName(), 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';

            // Find or create a customer
            $customer = Customer::updateOrCreate(
                ['email' => $facebookUser->getEmail()],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'phone_number' => 'Not Provided', // Default phone number for facebook login
                    'password' => Hash::make(Str::random(24)), // Random password for social login
                    'facebook_id' => $facebookUser->getId(),
                    'profile_picture_path' => $facebookUser->getAvatar(),
                    'email_verified_at' => now(),
                ]
            );
            
            // Log the customer in
            Auth::login($customer);

            return redirect()->intended('/dashboard')->with('success', 'Logged in with Facebook!');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Failed to login with Facebook.');
        }

    }
}
