<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trees;
use App\Models\Planter;

class PlantController extends Controller
{
    public function plant (){
        
        $trees = Trees::all(); 
        $fruitBearingTrees = Trees::where('tree_species', 'Fruit-bearing')->get();
        $hardwoodTrees = Trees::where('tree_species', 'Hardwood')->get();

        return view('customers.plant.index', compact('trees', 'fruitBearingTrees', 'hardwoodTrees'));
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
        return view('customers.plant.buyplant', compact('planters', 'tree'));
    }

    public function proceedPlanting($treeId) {
        $tree = Trees::findOrFail($treeId);

        // Get the planters who have this tree
        $planters = Planter::whereHas('trees', function($query) use ($treeId) {
            // Filter planters who have the specific tree by its ID
            $query->where('trees.id', $treeId);
        })->get();

        // Example data to pass to the view
        return view('customers.plant.proceed-planting', compact('planters', 'tree'));
    }

    
}
