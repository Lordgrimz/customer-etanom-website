<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {   
        foreach(range(1, 20) as $var)  
        {
            $user = new User;
            $user->name = \Str::random(8);
            $user->email = mt_rand() . "gmail.com";
            $user->password = bcrypt('1234567890');
            $user->save();
        }

        

    }
}
