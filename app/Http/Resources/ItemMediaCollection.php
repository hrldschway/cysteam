<?php

namespace App\Http\Resources;

use App\Models\ItemMedia;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ItemMediaCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return array_map(function (ItemMedia $itemMedia) {
            return [
                "id" => $itemMedia->id,
                "item_id" => $itemMedia->item_id,
                "media" => $itemMedia->media,
                "isCover" => $itemMedia->is_cover,
            ];
        }, $this->collection->all());
    }
}
