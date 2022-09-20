<?php

namespace App\Http\Controllers;

use App\Http\Requests\DebtRequest;
use App\Models\Customer;
use App\Models\Debt;
use App\Models\Collection;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DebtController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $customers = Customer::whereHas('debts')->get();

        $totalDebts = 0;

        foreach($customers as $customer) {
            $amount = $customer->debts->sum('amount_due');
            $totalDebts += $amount;
        }

        return view('debt.index', compact('totalDebts', 'customers'));
    }

    public function show(Debt $debt)
    {
        return view('debt.show', compact('debt'));
    }

    public function customers(Request $request)
    {
        $customers = Customer::query();

        $customers->select('id')
        ->selectRaw("CONCAT(
            IFNULL(company, ''),
            IF(extension_name IS NULL, '',
            CONCAT(' (', extension_name , ')')))
            as text");

        if ($request->search) {
            $customers->where('company', 'LIKE', '%' . $request->search . '%')
                ->orWhere('extension_name', '%' . $request->search . '%');
        }
        
        $customers = $customers->paginate(5);

        return response()->json([
            'results' => $customers->items(),
            'hasMorePages' => $customers->hasMorePages()
        ]);
    }

    public function items(Request $request)
    {
        $items = Item::query();

        $items->select('id', 'name as text');

        if ($request->search) {
            $items->where('name', 'LIKE', '%' . $request->search . '%');
        }
        
        $items = $items->paginate(5);

        return response()->json([
            'results' => $items->items(),
            'hasMorePages' => $items->hasMorePages()
        ]);
    }
}
