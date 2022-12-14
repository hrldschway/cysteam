<?php

namespace App\Http\Controllers;

use App\Models\Borrower;
use Illuminate\Http\Request;

class LendingDashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalBorrowers = Borrower::count();

        return view('lending_dashboard.index', compact('totalBorrowers'));
    }
}
