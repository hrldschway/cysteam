<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LendingDashboardController extends Controller
{
    public function index(Request $request)
    {
        return view('lending_dashboard.index');
    }
}
