<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentType;
use App\Http\Controllers\Controller;
use App\Http\Resources\CollectionTransactionResource;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentAmountDetail;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CollectionTransactionController extends Controller
{
    public function payment(Request $request)
    {
        try {
            $collectionTransaction = CollectionTransaction::find($request->collectionTransaction);
            if ($collectionTransaction) {
                if ($collectionTransaction->source_type === Payment::class) {
                    return response()->json(['message' => 'You cannot use a payment collection transaction.'], 403);
                }

                $validator = Validator::make($request->all(), [
                    'amount' => ['required', 'numeric', 'min:0'],
                    'amount_to_words' => ['required'],
                    'business_style' => ['nullable'],
                    'date' => ['required', 'date'],
                    'payment_for' => ['required'],
                    'payment_type' => ['required', new EnumValue(PaymentType::class)],
                    'bank'  => ['nullable'],
                    'check_number' => ['nullable'],
                ]);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                $customer = Customer::find($collectionTransaction->collection->customer_id);
                $payment = new Payment($validator->validated());
                $payment->collection_transaction_id = $collectionTransaction->id;
                $payment->customer_id = $customer->id;
                $payment->user_id = auth()->user()->id;
                $payment->save();

                $paymentAmountDetail = new PaymentAmountDetail();
                $paymentAmountDetail->source_id = $payment->id;
                $paymentAmountDetail->source_type = get_class($payment);
                $paymentAmountDetail->input_amount = object_get($payment, 'amount', 0);
                $paymentAmountDetail->save();

                return response()->json([
                    'message' => 'The collection transaction payment has been created.',
                ]);
            } else {
                return response()->json(['message' => 'The collection transaction doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ]);
        }
    }
}
