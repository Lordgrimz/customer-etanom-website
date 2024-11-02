<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Trees;


class TreesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apple = Trees::create(['tree_name' => 'Apple', 'price' => 100, 'quantity' => 10, 'tree_species' => 'Fruit-bearing']);
        $mango = Trees::create(['tree_name' => 'Mango', 'price' => 120, 'quantity' => 15, 'tree_species' => 'Fruit-bearing']);
        $guava = Trees::create(['tree_name' => 'Guava', 'price' => 80, 'quantity' => 25, 'tree_species' => 'Fruit-bearing']);
        $jackfruit = Trees::create(['tree_name' => 'Jackfruit', 'price' => 90, 'quantity' => 12, 'tree_species' => 'Fruit-bearing']);
        $durian = Trees::create(['tree_name' => 'Durian', 'price' => 200, 'quantity' => 8, 'tree_species' => 'Fruit-bearing']);

        // Hardwood trees
        $narra = Trees::create(['tree_name' => 'Narra', 'price' => 300, 'quantity' => 5, 'tree_species' => 'Hardwood']);
        $molave = Trees::create(['tree_name' => 'Molave', 'price' => 350, 'quantity' => 4, 'tree_species' => 'Hardwood']);
        $yakal = Trees::create(['tree_name' => 'Yakal', 'price' => 320, 'quantity' => 6, 'tree_species' => 'Hardwood']);
        $tanguile = Trees::create(['tree_name' => 'Tanguile', 'price' => 280, 'quantity' => 7, 'tree_species' => 'Hardwood']);
        $apitong = Trees::create(['tree_name' => 'Apitong', 'price' => 260, 'quantity' => 9, 'tree_species' => 'Hardwood']);
    }
}
