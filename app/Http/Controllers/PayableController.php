<?php

namespace App\Http\Controllers;

use App\Exports\PayableTransactionExport;
use App\Exports\PayableExport;
use App\Models\Payable;
use App\Models\PayableTransaction;
use Illuminate\Http\Request;
use App\Http\Resources\PayableTransactionCollection;
use App\Models\Supplier;

class PayableController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return view('payable.index');
    }

    public function transactions(Payable $payable)
    {
        return view('payable.transactions', compact('payable'));
    }

    public function histories(Payable $payable, PayableTransaction $payableTransaction)
    {
        $disbursements = PayableTransaction::where('reference_id', $payableTransaction->id)->where('source_type', 'App\Models\Disbursement')->get();

        return view('payable.history', compact('payable', 'payableTransaction', 'disbursements'));
    }

    public function setDueDate( Payable $payable, PayableTransaction $payableTransaction )
    {
        return view('payable.due_date', compact('payable', 'payableTransaction'));
    }


    public function exportPayableTransaction(Request $request)
    {
        return new PayableTransactionExport($request);
    }

    public function exportPayable()
    {
        return new PayableExport();
    }

    public function getPartners(Request $request)
    {
        $suppliers = Supplier::select('id', 'name')
            ->where('name', 'LIKE', '%' . $request->search . '%')
            ->orderBy('name')->get();

        $partners = collect();

        foreach($suppliers as $supplier) { // Todo: make dynamic to include customer too
			$payableTransactions = $supplier->payable->payableTransactions->where('balance', '>', 0)->where('type', 'add');
            $partners->push([
                'id' => $supplier->id . '-' . get_class($supplier),
				'partner_id' => $supplier->id,
				'partner_type' => get_class($supplier),
                'text' => $supplier->name . ' (' . class_basename($supplier) . ')',
				'tin' => $supplier->tin,
				'withholding_tax' => $supplier->withholding_tax,
				'vat_type' => $supplier->vat_type,
				'total_payable' => $supplier->payable->balance,
				'payable_transactions' => new PayableTransactionCollection($payableTransactions)
            ]);
        }

        $partners = $partners->paginate(5);

        return response()->json([
            'results' => $partners->items(),
            'hasMorePages' => $partners->hasMorePages(),
        ]);
    }
}
