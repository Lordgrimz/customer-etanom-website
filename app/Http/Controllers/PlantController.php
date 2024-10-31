<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trees;
use App\Models\Planter;

class PlantController extends Controller
{
    public function plant (){
        
        $trees = Trees::all();

        return view('customers.plant.index', compact('trees'));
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
}
