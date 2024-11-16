<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Customer;
use Carbon\Carbon;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Customer::create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'admin@example.com', // Specify desired email
            'phone_number' => '9061639102', 
            'password' => Hash::make('password'), // Replace with a secure password
            'email_verified_at' => Carbon::now(),
        ]);
    }
}
