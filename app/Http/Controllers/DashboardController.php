<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Revenue;
use App\Models\Season;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCapital = Expense::where('type', 'capital')->sum('amount');
        $totalSeason = Expense::where('type', 'season')->sum('amount');
        $totalRevenue = Revenue::sum('amount');
        $expensesCount = Expense::count();
        $activeSeason = Season::active()->first();

        return view('dashboard', compact(
            'totalCapital', 'totalSeason', 'totalRevenue', 'expensesCount', 'activeSeason'
        ));
    }
}