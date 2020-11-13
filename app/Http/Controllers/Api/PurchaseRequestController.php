<?php

namespace App\Http\Controllers\Api;

use App\Enums\PurchaseRequestState;
use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\PurchaseRequest;
use App\Models\PurchaseRequestItem;
use App\Http\Resources\PurchaseRequestResource;
use App\Http\Resources\PurchaseRequestResourceCollection;
use App\Http\Resources\PurchaseRequestItemResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseRequestRequest;
use App\Http\Requests\PurchaseRequestItemRequest;
use App\Rules\MedicineUnique;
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
                'purchaseRequestItems.*.quantity' => ['bail', 'required', 'numeric'],
                'purchaseRequestItems.*.price' => ['bail', 'required', 'numeric'],
                'purchaseRequestItems.*.medicine_id' => ['bail', 'required', 'distinct', 'exists:medicines,id'],
                'purchaseRequestItems.*.supplier_id' => ['bail', 'required', 'distinct', 'exists:suppliers,id']
            ],
        );

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $purchaseRequest = new PurchaseRequest($validator->validated()['purchaseRequest']);
        
        $purchaseRequest->state = PurchaseRequestState::getValue('IN_PROGRESS');
        
        $purchaseRequest->save();

        foreach($validator->validated()['purchaseRequestItems'] as $purchaseRequestItem) {
            $purchaseRequestItem = new PurchaseRequestItem($purchaseRequestItem);

            $purchaseRequestItem->purchaseRequest()->associate($purchaseRequest)->save();
        }

        $purchaseRequest->purchaseRequestItems;

        return response()->json(['data' => new PurchaseRequestResource($purchaseRequest), 'message' => 'The purchase request was created successfully!']);
    }
}
