<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\ItemCounterpartResource;

class ItemCounterpartCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return array_map(function (ItemCounterpartResource $itemCounterpart) {
            return [
                'id' => $itemCounterpart->id,
                'item_id' => $itemCounterpart->counterpart->id,
                'name' => $itemCounterpart->counterpart->name
            ];
        }, $this->collection->all());
    }
}
