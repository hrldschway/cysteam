<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\CartItem;

class CartItemCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return array_map(function (CartItem $collection) {
            return [
                'id' => $collection->id,
                'cost' => $collection->cost,
                'price' => $collection->price,
                'quantity' => $collection->quantity,
                'sales' => $collection->quantity * $collection->price,
                'cost_of_sales' => $collection->cost_of_sales,
                'receipt_date' => $collection->receipt_date
            ];
        }, $this->collection->all());
    }
}
