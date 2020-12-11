<?php

namespace App\Http\Resources;

use App\Http\Resources\PurchaseRequestItemResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PurchaseRequestItemResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return PurchaseRequestItemResource::collection($this->collection);
    }
}
