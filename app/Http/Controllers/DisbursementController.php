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

class DisbursementController extends Controller
{
    public function create(Payable $payable, PayableTransaction $payableTransaction)
    {
        $payableTransactions = PayableTransactionEnum::getValues();

        return view('disbursement.create', compact( 'payableTransactions', 'payable', 'payableTransaction'));
    }

    public function store(Request $request)
    {

		return $request;

		// createPayableTransaction($sourceModel, $payableId, $amount, $type, '', $remarks, $referenceId)

		
        // $disbursement = new Disbursement($request->validated());
        // $disbursement->payable_transaction_id = $payableTransaction->id;
        // $disbursement->partner_id = $payable->partner_id;
        // $disbursement->partner_type = $payable->partner_type;
        // $disbursement->user_id = auth()->user()->id;
        // $disbursement->save();

        // $payableTransaction->balance -= $disbursement->amount;
        // $payableTransaction->save();

        // $payable->balance -= $disbursement->amount;
        // $payable->save();


        // return redirect()->route('payables.transactions', [$payable->id, $payableTransaction])->withStatus('Disbursement has been created!');
    }

	public function suppliers() {
		return new SupplierResource(Supplier::all());
	}
}
