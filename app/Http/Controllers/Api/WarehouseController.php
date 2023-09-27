<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $warehouses = Warehouse::query();
        if ($request->columns) {
            foreach ($columns = explode(',', $request->columns) as $column) {
                $warehouses = $warehouses->selectRaw($column);
            }
        }
        $warehouses = $warehouses->get();
        return response()->json($warehouses);
        dd($request->all());
    }
}
