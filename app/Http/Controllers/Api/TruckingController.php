<?php

namespace App\Http\Controllers\Api;

use App\Enums\CartPaymentType;
use App\Models\Cart;
use App\Http\Resources\TruckingResourceCollection;
use App\Http\Controllers\Controller;
use App\Models\Trucking;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

class TruckingController extends Controller
{
    /**
     * Display a listing of the truckings.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return response()->json(new TruckingResourceCollection(Cart::with('cartItems')
            ->orderByDesc('created_at')->get()));
    }

    public function validateTrucking(Request $request)
    {
        $trucking = Trucking::find($request->data['truckingId']);

        if (!$trucking) {
            throw new HttpResponseException(response()->json('Trucking with the id of ' . $request->data['truckingId'] . ' does not exist.', 422));
        }

        if (!$trucking->is_closed) {
            throw new HttpResponseException(response()->json('Trucking with the id of ' . $request->data['truckingId'] . ' is not finalized yet.', 422));
        }

        return response()->json([
            "status" => "success",
            "message" => 'Trucking exists.',
            "truckingId" => $trucking->id,
        ]);
    }
}
