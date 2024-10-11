<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Planter;
use App\Models\Trees;

class PlanterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $planterA = Planter::create([
            'first_name' => 'Juan', 
            'last_name' => 'Dela Cruz', 
            'phoneNum' => '09171234567', 
            'address' => 'Barangay San Isidro, Quezon City', 
            'association' => 'San Isidro Farmers Association'
        ]);

        $planterB = Planter::create([
            'first_name' => 'Maria', 
            'last_name' => 'Santos', 
            'phoneNum' => '09179876543', 
            'address' => 'Sitio Maligaya, Bulacan', 
            'association' => 'Maligaya Planters Cooperative'
        ]);

        $planterC = Planter::create([
            'first_name' => 'Pedro', 
            'last_name' => 'Reyes', 
            'phoneNum' => '09176543210', 
            'address' => 'Purok 3, Nueva Ecija', 
            'association' => 'Nueva Ecija Agro Farmers'
        ]);

        $planterD = Planter::create([
            'first_name' => 'Luz', 
            'last_name' => 'Gonzales', 
            'phoneNum' => '09173456789', 
            'address' => 'Barangay Matatag, Laguna', 
            'association' => 'Matatag Farmers Association'
        ]);

        $planterE = Planter::create([
            'first_name' => 'Carlos', 
            'last_name' => 'Lopez', 
            'phoneNum' => '09171238954', 
            'address' => 'Barangay Maginhawa, Batangas', 
            'association' => 'Batangas Organic Planters'
        ]);

        // Fetch trees from the database
        $apple = Trees::where('tree_name', 'Apple')->first();
        $mango = Trees::where('tree_name', 'Mango')->first();
        $guava = Trees::where('tree_name', 'Guava')->first();
        $jackfruit = Trees::where('tree_name', 'Jackfruit')->first();
        $durian = Trees::where('tree_name', 'Durian')->first();
        $narra = Trees::where('tree_name', 'Narra')->first();
        $molave = Trees::where('tree_name', 'Molave')->first();
        $yakal = Trees::where('tree_name', 'Yakal')->first();
        $tanguile = Trees::where('tree_name', 'Tanguile')->first();
        $apitong = Trees::where('tree_name', 'Apitong')->first();
        

        // Attach trees to planters
         // Planter A
        $planterA->trees()->attach([$guava->id, $mango->id, $yakal->id]);
        echo "Planter A has the following trees attached: Guava, Mango, Yakal\n";

        // Planter B
        $planterB->trees()->attach([$apple->id, $apitong->id, $molave->id]);
        echo "Planter B has the following trees attached: Apple, Apitong, Molave\n";

        // Planter C
        $planterC->trees()->attach([$durian->id, $jackfruit->id]);
        echo "Planter C has the following trees attached: Durian, Jackfruit\n";

        // Planter D
        $planterD->trees()->attach([$narra->id, $tanguile->id]);
        echo "Planter D has the following trees attached: Narra, Tanguile\n";

        // Planter E
        $planterE->trees()->attach([$guava->id, $mango->id, $jackfruit->id, $durian->id]);
        echo "Planter E has the following trees attached: Guava, Mango, Jackfruit, Durian\n";
    }
}