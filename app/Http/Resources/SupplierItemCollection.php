<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\SupplierItem;

class SupplierItemCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return array_map(function (SupplierItem $supplierItem) {
            return [
                "id" => $supplierItem->id,
				"cost" => $supplierItem->price,
				"supplier" => new SupplierResource($supplierItem->supplier)
            ];
        }, $this->collection->all());
    }
}
