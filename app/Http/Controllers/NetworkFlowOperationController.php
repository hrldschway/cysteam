<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class NetworkFlowOperationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('network_flow_operation.index');
    }

    public function selectCarts(Request $request)
    {
        $query = Cart::select('id');

        $query->selectRaw("CONCAT(
            CASE
                WHEN si_number IS NULL AND dr_number IS NULL THEN CONCAT('REF #', reference_number, ' - ₱', FORMAT(total_sales, 2))
                WHEN si_number IS NULL THEN CONCAT('DR: #', dr_number, ' - ₱', FORMAT(total_sales, 2))
                ELSE CONCAT('SI: #', si_number, ' - ₱', FORMAT(total_sales, 2))
            END
        ) as text");

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('si_number', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('dr_number', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('reference_number', 'LIKE', '%' . $request->search . '%');
            });
        }

        $query = $query->orderByDesc('id')->paginate(5);

        return response()->json([
            'results' => $query->items(),
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }
}
