<?php

namespace App\Http\Controllers;

use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Enums\PayableTransaction as PayableTransactionEnum;
use App\Http\Requests\DisbursementRequest;
use App\Models\Disbursement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Supplier;
use App\Http\Resources\SupplierResource;
use App\Traits\PayableTransactionTrait;

class DisbursementController extends Controller
{
	use PayableTransactionTrait;

    public function create()
    {
        return view('disbursement.create');
    }

    public function store(DisbursementRequest $request)
    {
		$payable = Payable::where('partner_type', $request->partner_type)->where('partner_id', $request->partner_id)->first();

		$payableTransactions = PayableTransaction::whereIn('id', $request->payableTransactions)->get();

		foreach ($payableTransactions as $payableTransaction) {
			$disbursement = new Disbursement($request->validated());
			$disbursement->payable_transaction_id = $payableTransaction->id;
			$disbursement->partner_id = $payable->partner_id;
			$disbursement->partner_type = $payable->partner_type;
			$disbursement->user_id = auth()->user()->id;
			$disbursement->save();

			$this->createPayableTransaction($disbursement, $payable->id, $disbursement->amount, 'payment', null, $request->remarks, $payableTransaction->id);
		}
        
		return response()->json(['message' => ' Device has been deleted!', 'payableId' => $payable->id]);
    }

	public function suppliers() {
		return new SupplierResource(Supplier::all());
	}
}
