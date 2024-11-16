<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerSignupRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'address' => 'nullable|string|max:255',
            'phone_number' => ['required', 'regex:/^9\d{2} \d{3} \d{4}$/'],
            'password' => 'required|string|min:8|confirmed',
            'valid_id' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'birthdate' => 'nullable|date|before:today', // Ensure birthdate is a valid date and before today
            'gender' => 'nullable|in:Male,Female,Nonbinary', // Ensure gender is one of the specified values
        ];
    }
}
