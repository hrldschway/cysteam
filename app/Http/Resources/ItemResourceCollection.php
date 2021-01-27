<?php

namespace App\Http\Resources;

use App\Http\Resources\MedicineResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ItemResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return ItemResource::collection($this->collection);
    }
}
