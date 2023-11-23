<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        try {
            $suppliers = DB::table('suppliers');
            if ($request->for_supplier_select) {
                $suppliers = $suppliers->select('id', 'name');
            }
            if ($request->search) {
                $suppliers = $suppliers->where('name', 'LIKE', '%' . $request->search . '%');
            }
            $suppliers = $suppliers->orderBy('name')->paginate();
            return response()->json($suppliers->items());
        } catch (\Throwable $th) {
            return response()->json($th, 500);
        }
    }
}
