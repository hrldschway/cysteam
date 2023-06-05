<?php

namespace App\Http\Controllers;

use App\Models\SalespersonTargetSale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalespersonTargetSaleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('salesperson_target_sale.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SalespersonTargetSale  $salespersonTargetSale
     * @return \Illuminate\Http\Response
     */
    public function show(SalespersonTargetSale $salespersonTargetSale)
    {
        return view('salesperson_target_sale.show', compact('salespersonTargetSale'));
    }

    public function salespersons(Request $request)
    {
        $salespersons = DB::table('salespersons')
                  ->join('users', 'salespersons.user_id', '=', 'users.id')
                  ->selectRaw("salespersons.*, CONCAT(users.name, ' (', salespersons.description, ')') as text");

        if ($request->search) {
            $salespersons->whereHas('user', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            });
        }
        
        $salespersons = $salespersons->paginate(5);

        return response()->json([
            'results' => $salespersons->items(),
            'hasMorePages' => $salespersons->hasMorePages()
        ]);
    }
}
