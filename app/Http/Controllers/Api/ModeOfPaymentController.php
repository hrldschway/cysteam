<?php

namespace App\Http\Controllers\Api;

use App\Enums\CartState;
use App\Http\Controllers\Controller;
use App\Http\Resources\ModeOfPaymentCollection;
use App\Models\Cart;
use Illuminate\Http\Request;

/**
 * @group Modifiers
 *
 * The APIs for creating, updating and removing item modifiers.
 */
class ModeOfPaymentController extends Controller
{

    /**
     * Mode Of Payment List
     *
     * Get the mode of payments.
     *
     * @queryParam search string optional Filter the mode of payment by name. No-example
     *
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"name":"Burger Add ons"},
     * {"id":4,"name":"Modal Modifier"},{"id":5,"name":"Rooms"},{"id":2,"name":"Vegies"},
     * {"id":3,"name":"Vehicle Rent"}],"current_page":1,"total":5,"from":1,"to":5,"per_page":15,
     * "last_page":1,"path":"https:\/\/business.sprintydigital.com\/api\/mode-of-payments","first_page_url":
     * "https:\/\/business.sprintydigital.com\/api\/mode-of-payments?page=1","last_page_url":
     * "https:\/\/business.sprintydigital.com\/api\/mode-of-payments?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function index(Request $request)
    {
        try {
          if ($request) {
            $receiptPaymentTypes = Cart::selectRaw("sum(carts.total_sales) as carts_total_sales,
              (carts.payment_type) as payment_types")->where('state', CartState::COMPLETED);

            $paymentTypes = $receiptPaymentTypes->groupBy('payment_type')
              ->orderByDesc('carts_total_sales')->get();

            return response()->json(['results' => new ModeOfPaymentCollection($paymentTypes)]);
          }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try againzxc.'], 500);
        }
    }
}
