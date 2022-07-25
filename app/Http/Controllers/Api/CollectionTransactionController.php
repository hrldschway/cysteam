<?php

namespace App\Http\Controllers\Api;

use App\Enums\CollectionTransactionType;
use App\Enums\PaymentType;
use App\Http\Controllers\Controller;
use App\Http\Resources\PaymentCollection;
use App\Models\CancelTransaction;
use App\Models\CollectionTransaction;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\PaymentAmountDetail;
use App\Traits\CollectionTrait;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Collection Transaction
 * 
 * API routes to manage the collection transactions.
 */
class CollectionTransactionController extends Controller
{
    use CollectionTrait;

    /**
     * Collection Transaction Payments
     * 
     * Get the list of payments for collection transaction.
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 422 scenario="Unprocessable Content" {"message":"The selected collection transaction is a payment"}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK"
     */
    public function payments(Request $request)
    {
        try {
            $collectionTransaction = CollectionTransaction::find($request->collectionTransaction);
            if ($collectionTransaction) {
                if ($collectionTransaction->source_type === Payment::class) {
                    return response()->json(['message' => 'The selected collection transaction is a payment.'], 422);
                }

                $payments = $collectionTransaction->payments();
                if ($request->search) {
                    $payments = $payments->where(function ($query) use ($request) {
                        $query->where('amount', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('bank', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('check_number', 'LIKE', '%' . $request->search . '%')
                            ->orWhere('business_style', 'LIKE', '%' . $request->search . '%');
                    });
                }
                switch (Str::title($request->payment_type)) {
                    case PaymentType::CASH:
                        $payments = $payments->where('payment_type', PaymentType::CASH);
                        break;
                    case PaymentType::CHECK:
                        $payments = $payments->where('payment_type', PaymentType::CHECK);
                        break;
                    case PaymentType::ONLINE:
                        $payments = $payments->where('payment_type', PaymentType::ONLINE);
                        break;
                }

                $payments = $payments->paginate();

                return response()->json(new PaymentCollection($payments));
            }
            return response()->json(['message' => 'The collection transaction doesn\'t exist.'], 404);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Collection Transaction Payment
     * 
     * Attempt to validate and create a collection transaction payment based on request values.
     * If values are validated, proceed to create the payment and return a 201 Created response.
     * 
     * @urlParam collectionTransaction integer required Collection Transaction ID. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 422 scenario="Unprocessable Content" {"amount":["The amount field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="OK" {"message":"The collection transaction payment has been created."}
     */
    public function payment(Request $request)
    {
        try {
            $collectionTransaction = CollectionTransaction::find($request->collectionTransaction);
            if ($collectionTransaction) {
                if ($collectionTransaction->source_type === Payment::class) {
                    return response()->json(['message' => 'You cannot use a payment collection transaction.'], 403);
                }

                if ($collectionTransaction->balance == 0) {
                    return response()->json(['message' => 'The collection transaction has been fully paid.'], 403);
                }

                $validator = Validator::make($request->all(), [
                    'amount' => ['required', 'numeric', 'min:0', function ($attribute, $value, $fail) use ($collectionTransaction) {
                        if ($value > $collectionTransaction->balance) {
                            $fail('The payment amount must not exceed the collection transaction balance.');
                        }
                    }],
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

    /**
     * Cancel Collection Transaction
     * 
     * Attempt to cancel a collection transaction.
     * 
     * @urlParam collectionTransaction integer required Collection Transaction ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 422 scenario="Unprocessable Content" {"amount":["The amount field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="OK" {"message":"The collection transaction has been cancelled."}
     */
    public function cancel(Request $request)
    {
        try {
            $collectionTransaction = CollectionTransaction::find($request->collectionTransaction);
            if ($collectionTransaction) {
                $customer = object_get($collectionTransaction->collection, 'customer', null);
                if (!$customer) {
                    return response()->json(['message' => 'The collection transaction doesn\'t have a customer.'], 404);
                }
                if ($collectionTransaction->balance > 0) {
                    DB::transaction(function () use ($collectionTransaction, $customer) {
                        $cancelTransaction = new CancelTransaction();
                        $cancelTransaction->user_id = auth()->user()->id;
                        $cancelTransaction->source_id = $collectionTransaction->id;
                        $cancelTransaction->source_type = get_class($collectionTransaction);
                        $cancelTransaction->save();

                        $amount = $collectionTransaction->balance ? $collectionTransaction->balance : $collectionTransaction->amount;

                        $this->collectionTransaction($cancelTransaction, $customer, CollectionTransactionType::CANCEL(), $amount);
                    });
                    return response()->json(['message' => 'The collection transaction has been cancelled.']);
                } else {
                    return response()->json(['message' => 'Cannot cancel a fully paid collection transaction.'], 403);
                }
            } else {
                return response()->json(['message' => 'Collection transaction doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            dd($th);
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ]);
        }
    }
}
