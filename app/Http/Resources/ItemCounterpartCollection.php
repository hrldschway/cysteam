<?php

namespace App\Http\Resources;

use Illuminate\Support\Str;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\ItemCounterpart;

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
                'item_id' => $itemCounterpart->item->id,
                'name' => $itemCounterpart->item->name,
            ];
        }, $this->collection->all());
    }
}
