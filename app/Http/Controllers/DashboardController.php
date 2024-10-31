<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Planter;

use App\Models\Trees;
class DashboardController extends Controller
{
    public function dashboard (){

        // Get all planters and trees, show the count in dashboard
        $planters = Planter::all();
        $planterCount = Planter::count();

        $trees = Trees::all();
        $treesCount = Trees::count();

        return view('customers.dashboard.index',  compact('planters', 'planterCount', 'trees', 'treesCount'));
    }
}
