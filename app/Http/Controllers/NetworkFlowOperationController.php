<?php

namespace App\Http\Controllers;

use App\Models\BadOrder;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\SalesReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

    public function bankTransactions(Request $request)
    {
        $bankTransactions = DB::table('bank_transactions')
            ->join('banks', 'bank_transactions.bank_id', '=', 'banks.id')
            ->selectRaw("bank_transactions.*, CONCAT(banks.name, ' (₱', FORMAT(bank_transactions.amount, 2), ')') as text");

        if ($request->search) {
            $bankTransactions->where('banks.name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('bank_transactions.amount', 'LIKE', '%' . $request->search . '%');
        }
        
        $bankTransactions = $bankTransactions->paginate(5);

        return response()->json([
            'results' => $bankTransactions->items(),
            'hasMorePages' => $bankTransactions->hasMorePages()
        ]);
    }

    public function badOrders(Request $request, Customer $customer)
    {
        $query = BadOrder::where('customer_id', $customer->id);
    
        $query->select('id', 'reference_number as text', 'amount');
    
        if ($request->has('search')) {
            $query->where('reference_number', 'LIKE', '%' . $request->input('search') . '%')
            ->orWhere('amount', 'LIKE', '%' . $request->input('search') . '%');
        }
    
        $query = $query->paginate(5);
    
        $results = $query->items();
    
        $formattedResults = [];
    
        foreach ($results as $result) {
            $formattedResults[] = [
                'id' => $result->id,
                'text' => $result->text . ' - ₱' . $result->amount,
            ];
        }
    
        return response()->json([
            'results' => $formattedResults,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }

    public function salesReturns(Request $request, Customer $customer)
    {
        $query = SalesReturn::where('customer_id', $customer->id);
    
        $query->select('id', 'reference_number as text', 'amount');
    
        if ($request->has('search')) {
            $query->where('reference_number', 'LIKE', '%' . $request->input('search') . '%')
            ->orWhere('amount', 'LIKE', '%' . $request->input('search') . '%');
        }
    
        $query = $query->paginate(5);
    
        $results = $query->items();
    
        $formattedResults = [];
    
        foreach ($results as $result) {
            $formattedResults[] = [
                'id' => $result->id,
                'text' => $result->text . ' - ₱' . $result->amount,
            ];
        }
    
        return response()->json([
            'results' => $formattedResults,
            'hasMorePages' => $query->hasMorePages(),
        ]);
    }
}
