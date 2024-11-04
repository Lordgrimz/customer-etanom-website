<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call the TreesSeeder first to ensure trees are seeded before planters
        DB::transaction(function () {
            // Call the TreesSeeder first to ensure trees are seeded before planters
            $this->call(TreesSeeder::class);
            $this->call(CustomerSeeder::class);
            // Call the PlanterSeeder after TreesSeeder
            $this->call(PlanterSeeder::class);
        });
    }
}
