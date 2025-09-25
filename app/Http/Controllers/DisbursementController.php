<?php

namespace App\Http\Controllers;

use App\Exports\DisbursementExport;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Http\Requests\DisbursementRequest;
use App\Models\Disbursement;
use App\Models\Supplier;
use App\Http\Resources\SupplierResource;
use App\Models\Liquidation;
use App\Traits\PayableTransactionTrait;
use Illuminate\Http\Request;

class DisbursementController extends Controller
{
	use PayableTransactionTrait;
    
    public function index()
    {
        return view('payable.disbursement.index');
    }

    public function create()
    {
        return view('disbursement.create');
    }

    public function createLivewire()
    {
        return view('disbursement.create-livewire');
    }

    public function store(DisbursementRequest $request)
    {
		$payable = Payable::where('partner_type', $request->partner_type)->where('partner_id', $request->partner_id)->first();

		$payableTransactions = PayableTransaction::whereIn('id', $request->payableTransactions)->get();

		$amount = 0;
		$updatedTransactions = [];

		foreach ($payableTransactions as $payableTransaction) {
			$originalBalance = $payableTransaction->balance;
			
			$disbursement = new Disbursement($request->validated());
			$disbursement->payable_transaction_id = $payableTransaction->id;
			$disbursement->partner_id = $payable->partner_id;
			$disbursement->partner_type = $payable->partner_type;
			$disbursement->user_id = auth()->user()->id;
			$disbursement->disburse_at = date_format(date_create($request->disburse_at), 'Y-m-d') ?? date('Y-m-d');

			if ($request->amount > $payableTransaction->balance && $amount == 0) {
				$disbursement->amount = $payableTransaction->balance;

				$payableTransaction->balance = 0;
			} else {
				$payment = $request->amount - $amount;
				$balance = $payableTransaction->balance - $payment;

				if ($balance < 0) {
					$disbursement->amount = $payableTransaction->balance;
					$payableTransaction->balance = 0;
				} else {
					$disbursement->amount = $payment;
					$payableTransaction->balance = $balance;
				}
			}

			if ($payableTransaction->source_type == Liquidation::class) {
				$liquidation = $payableTransaction->source;
				$pettyCash = $liquidation->pettyCash;

				$liquidation->pettyCashDisbursements()->update([
					'is_liquidated' => true, 
				]);
				
				if ($payableTransaction->disbursements->isEmpty()) {
					$pettyCash->is_submitted = false;
					$pettyCash->save();
				}
			}

			$disbursement->save();
			$payableTransaction->save();

			$this->createPayableTransaction($disbursement, $payable->id, $disbursement->amount, 'payment', null, $request->remarks, $payableTransaction->id);

			// Track updated transactions for frontend response
			$updatedTransactions[] = [
				'id' => $payableTransaction->id,
				'original_balance' => $originalBalance,
				'new_balance' => $payableTransaction->balance,
				'amount_paid' => $disbursement->amount,
				'is_fully_paid' => $payableTransaction->balance == 0
			];

			$amount += $disbursement->amount;

			if ($amount == $request->amount) {
				break;
			}
		}

		return response()->json([
			'message' => ' Disbursement has been created!', 
			'payableId' => $payable->id,
			'updatedTransactions' => $updatedTransactions
		]);
    }

	public function show(Disbursement $disbursement)
	{
		return view('payable.disbursement.show', compact('disbursement'));
	}

	public function suppliers() {
		return new SupplierResource(Supplier::all());
	}

	public function export(Request $request)
    {
        return new DisbursementExport($request);
    }
}
