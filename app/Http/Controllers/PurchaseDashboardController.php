<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PurchaseDashboardController extends Controller
{
    public function index(){
        return view('purchase_dashboard.index');
    }
}
