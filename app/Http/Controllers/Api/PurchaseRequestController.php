<?php

namespace App\Http\Controllers\Api;

use App\Enums\PurchaseRequestState;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Http\Resources\PurchaseRequestResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;


class PurchaseRequestController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(), 
            [
                'purchaseRequest.name' => ['bail', 'required'],
                'purchaseRequest.description' => ['bail', 'nullable'],
                'purchaseRequestItems.*.item' => ['bail', 'required', 'distinct', 'exists:items,id'],
                'purchaseRequestItems.*.quantity' => ['bail', 'required', 'numeric'],
            ],
        );

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $purchaseRequest = new PurchaseRequest($validator->validated()['purchaseRequest']);
        
        $purchaseRequest->state = PurchaseRequestState::getValue('IN_PROGRESS');
        
        $purchaseRequest->user()->associate($request->user())->save();

        foreach($validator->validated()['purchaseRequestItems'] as $item) {
            $purchaseRequestItem = new PurchaseRequestItem();

            $purchaseRequestItem->item_id = $item['item'];

            $purchaseRequestItem->quantity = $item['quantity'];

            $purchaseRequestItem->purchaseRequest()->associate($purchaseRequest)->save();
        }

        $purchaseRequest->purchaseRequestItems;

        return response()->json(['data' => new PurchaseRequestResource($purchaseRequest), 'message' => 'The purchase request was created successfully!']);
    }
}
