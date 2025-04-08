<?php

namespace App\Http\Controllers\Api;

use App\Enums\PaymentTerms;
use App\Enums\ModeOfPayment;
use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerResourceCollection;
use App\Http\Resources\CollectionTransactionCollection;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Customer
 * 
 * APIs for creating, updating and removing customer.
 */
class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        try {
            $customers = Customer::query();
            if ($request->search) {
                $customers = $customers->where('name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('id', 'LIKE', '%' . $request->search . '%');
            }
            $customers = $customers->orderBy('name')->paginate();

            return response()->json(['results' => new CustomerResourceCollection($customers)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Create Customer
     * 
     * Attempt to validate and create a customer based on request values.
     * If values are validated, proceed to create the customer and return a 201 Created response.
     * 
     * @bodyParam name string required Must be unique. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 422 scenario="Unprocessable Content" {"name": "The company is required."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="OK" {"id":8,"status":"success"}
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['bail', 'required', function ($attr, $value, $fail) {
                if ($hasExistingCustomer = Customer::where('name', $value)->exists()) {
                    $fail('The customer already exists. Use another.');
                }
            }],
            'contact_number' => ['bail', 'required', 'unique:customers,contact_number'],
            'email' => ['bail', 'nullable'],
            'street' => ['bail', 'nullable'],
            'vatable' => ['bail', 'nullable'],
            'gender' => ['bail', 'nullable'],
            'date_of_birth' => ['bail', 'nullable', 'date']
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            DB::beginTransaction();
            $customer = new Customer($validator->validated());
            $customer->name = $request->name;
            $customer->company = $request->name;
            $customer->credit_limit = 0;
            $customer->payment_terms = PaymentTerms::COD;
            $customer->mode_of_payment = ModeOfPayment::CASH;
            $customer->street = $request->address;
            $customer->contact_number = $request->contact_number;
            $customer->save();
            DB::commit();
        } catch (\Throwable $th) {
            return response()->json(['error' => $th], 500);
            DB::rollback();
        } catch (\Exception $e) {
            return response()->json(['error' => $e], 500);
            DB::rollBack();
        }
        return response()->json([
            'data' => new CustomerResource($customer),
            'status' => 'The customer has been created.'
        ], 201);
    }

    public function update(Customer $customer, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => ['bail', 'required', 'exists:customers,id'],
            'name' => ['bail', 'required'],
            'contact_number' => ['bail', 'required', 'unique:customers,contact_number,' . $customer->id],
            'email' => ['bail', 'nullable'],
            'address' => ['bail', 'nullable'],
            'vatable' => ['bail', 'nullable'],
            'gender' => ['bail', 'nullable'],
            'date_of_birth' => ['bail', 'nullable', 'date']
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            DB::beginTransaction();
            $customer->fill($validator->validated());
            if ($customer->personnel_name) {
                $customer->personnel_name = $request->name;
            } else {
                $customer->extension_name = $request->name;
            }
            $customer->credit_limit = 0;
            $customer->payment_terms = PaymentTerms::COD;
            $customer->mode_of_payment = ModeOfPayment::CASH;
            $customer->save();
            DB::commit();
        } catch (\Throwable $th) {
            return response()->json(['error' => $th], 500);
            DB::rollback();
        } catch (\Exception $e) {
            return response()->json(['error' => $e], 500);
            DB::rollBack();
        }

        return response()->json([
            'data' => new CustomerResource($customer),
            'status' => 'The customer has been updated.'
        ]);
    }

    /**
     * Show Collection Transaction
     * 
     * Get the collection transaction of customer.
     * 
     * @urlParam customer int required Customer ID No-example
     * @queryParam filter string Filter the collection transaction by payment or unpaid. No-example
     * 
     * @queryParam sort string
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 404 scenario="Not Found" {"message": "The customer doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"data":[{"id":9,"source":{"id":34,"type":"Cart","reference_number":
     * "1-121401-8"},"due_date":null,"type":"Add","amount":13.44,"balance":"13.44"},{"id":10,"source":
     * {"id":35,"type":"Cart","reference_number":"1-121401-9"},"due_date":null,"type":"Add","amount":13.44,
     * "balance":"13.44"},{"id":11,"source":{"id":36,"type":"Cart","reference_number":"1-121401-9"},
     * "due_date":null,"type":"Add","amount":13.44,"balance":"0.00"},{"id":23,"source":{"id":104,"type":
     * "Cart","reference_number":"1-122704-3"},"due_date":null,"type":"Add","amount":13.44,"balance":"0.00"},
     * {"id":25,"source":{"id":192,"type":"Cart","reference_number":"1-010806-2"},"due_date":null,"type":"Add",
     * "amount":107.84,"balance":"0.00"},{"id":29,"source":{"id":3,"type":"Payment","reference_number":null},
     * "due_date":null,"type":"Payment","amount":107.84,"balance":"0.00"},{"id":30,"source":{"id":4,"type":
     * "Payment","reference_number":null},"due_date":null,"type":"Payment","amount":13.44,"balance":"0.00"},
     * {"id":31,"source":{"id":5,"type":"Payment","reference_number":null},"due_date":null,"type":"Payment",
     * "amount":13.44,"balance":"0.00"}],"current_page":1,"total":8,"from":1,"to":8,"per_page":15,"last_page":1,
     * "path":"http:\/\/127.0.0.1:8000\/api\/customers\/2\/collection-transactions","first_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/customers\/2\/collection-transactions?page=1","last_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/customers\/2\/collection-transactions?page=1","next_page_url":null,
     * "prev_page_url":null}
     */
    public function collectionTransactions(Request $request)
    {
        try {
            $customer = Customer::find($request->customer);
            if ($customer) {
                $collection = $customer->collection;
                if ($collection) {
                    $collectionTransactions = $collection->collectionTransactions();
                    if ($request->sort == 'asc') {
                        $collectionTransactions = $collectionTransactions->orderBy('created_at', 'asc');
                    } else {
                        $collectionTransactions = $collectionTransactions->orderBy('created_at', 'desc');
                    }
                    switch ($request->filter) {
                        case 'payment':
                            $collectionTransactions = $collectionTransactions->where('source_type', '=', 'App\Models\Payment');
                            break;
                        case 'unpaid':
                            $collectionTransactions = $collectionTransactions->where('balance', '!=', 0)->where('source_type', '!=', 'App\Models\Payment');
                    }
                    $collectionTransactions = $collectionTransactions->paginate();
                    return response()->json(new CollectionTransactionCollection($collectionTransactions));
                } else {
                    return response()->json(['message' => 'No collection found.'], 404);
                }
            } else {
                return response()->json(['message' => 'Customer doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th,
            ]);
        }
    }

    public function collectionTransactionReferences(CollectionTransaction $collectionTransaction, Request $request)
    {
        if ($collectionTransaction->source_type === Payment::class) {
            $references = CollectionTransaction::where('id', $collectionTransaction->reference_id);
        } else {
            $references = CollectionTransaction::where('reference_id', $collectionTransaction->id);
        }
        $references = $references->paginate();
        return response()->json(new CollectionTransactionCollection($references));
    }

    public function updateContactNumber(Customer $customer, Request $request)
    {
        $validator = Validator::make($request->all(), [
            'contact_number' => ['bail', 'required', function ($attr, $value, $fail) use ($customer) {
                if (Customer::where('contact_number', $value)
                    ->where('contact_number', '!=', null)
                    ->where('id', '!=', $customer->id)
                    ->exists()
                ) {
                    $fail('The contact number is already in use. Try another.');
                }
            }]
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $customer->contact_number = $request->contact_number;
        $customer->save();

        return response()->json([
            'data' => new CustomerResource($customer),
            'message' => 'Your personal information was updated successfully!'
        ]);
    }

    public function customerRewardPoints(Customer $customer)
    {
        return response()->json([
            'reward_points' => object_get($customer, 'points', 0)
        ]);
    }
}
