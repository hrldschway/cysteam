<?php

namespace App\Http\Controllers\Api;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequest;
use App\Http\Resources\PurchaseRequestResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseRequestRequest;
use Illuminate\Http\Request;

class PurchaseRequestController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PurchaseRequestRequest $request)
    {
        $purchaseRequest = new PurchaseRequest($request->validated());

        $purchaseRequest->state = PurchaseRequestState::getValue('IN_PROGRESS');

        // return response()->json($purchaseRequest);

        $purchaseRequest->save();

        return response()->json(['data' => new PurchaseRequestResource($purchaseRequest), 'message' => 'The purchase request was created successfully!']);
    }
}
