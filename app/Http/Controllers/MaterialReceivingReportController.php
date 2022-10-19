<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MaterialReceivingReportController extends Controller
{
    public function index(Request $request)
    {
        return view('material_receiving_report.index');
    }

    public function generateExcel(Request $request)
    {
        return;
    }
}
