<?php

namespace App\Http\Controllers\Api;

use App\Models\Customer;
use App\Http\Resources\CustomerResourceCollection;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\PaymentTerms;
use App\Enums\ModeOfPayment;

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
        return response()->json(new CustomerResourceCollection(Customer::searchCustomers($request->searchCustomer)->orderByDesc('created_at')->get()));
    }

    public function store(Request $request)
    {
        $customer = new Customer();
        $customer->company = $request->data['name'];
        $customer->personnel_name = $request->data['name'];
        $customer->credit_limit = 0;
        $customer->payment_terms = PaymentTerms::COD;
        $customer->mode_of_payment = ModeOfPayment::CASH;
        $customer->save();

        if ($customer) {
            return response()->json([
                        "status" =>"success",
                        "id" => $customer->id
                    ]);
        }

        return response()->json([
            "status" =>"error"
        ]);
    }
}
