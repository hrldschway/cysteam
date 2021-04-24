<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ToolController extends Controller
{
    
    public function receiptSummary()
    {
        return view('reports.receipt_group');
    }
}
