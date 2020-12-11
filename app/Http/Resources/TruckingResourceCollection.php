<?php

namespace App\Http\Resources;

use App\Http\Resources\TruckingResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TruckingResourceCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return TruckingResource::collection($this->collection);
    }
}
