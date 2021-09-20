<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->filter;

        $suppliers = Supplier::where('is_principal', 1)->get();

        return view('supplier_report.index', compact('filter', 'suppliers'));
    }
}
