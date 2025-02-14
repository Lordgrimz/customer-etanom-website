<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Customer;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Extract first and last name
            $nameParts = explode(' ', $googleUser->getName(), 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';

            // Find or create a customer
            $customer = Customer::updateOrCreate(
                ['email' => $googleUser->getEmail()],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'phone_number' => 'Not Provided', // Default phone number for Google login
                    'password' => Hash::make(Str::random(24)), // Random password for social login
                    'google_id' => $googleUser->getId(),
                    'profile_picture_path' => $googleUser->getAvatar(),
                    'email_verified_at' => now(),
                ]
            );

            // Log the customer in
            Auth::login($customer);

            return redirect()->intended('/dashboard')->with('success', 'Logged in with Google!');
        } catch (\Exception $e) {
            return redirect('/login')->with('error', 'Failed to login with Google.');
        }
    }
}
