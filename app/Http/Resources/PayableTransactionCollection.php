<?php

namespace App\Http\Resources;

use App\Http\Resources\TruckingResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\PayableTransaction;

class PayableTransactionCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return array_map(function (PayableTransaction $collection) {
            return [
                'id' => $collection->id,
                'payable_id' => $collection->id,
                'source_type' => $collection->source_type,
                'source_id' => $collection->source_id,
                'amount' => $collection->amount,
                'balance' => $collection->balance,
                'due_date_at' => $collection->due_date_at,
                'source' => $collection->source,
                'remarks' => $collection->remarks,
                'created_at' => $collection->created_at,
                'updated_at' => $collection->updated_at
            ];
        }, $this->collection->all());
    }
}
