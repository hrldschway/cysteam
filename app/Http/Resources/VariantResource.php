<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VariantResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        $itemVariants = $this->itemVariants()->select('items.name as item')
            ->join('items', 'item_variants.id', '=', 'items.id')
            ->whereHas('item', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            })->paginate();


        return [
            'id' => $this->id,
            'name' => $this->name,
            'acronym' => $this->acronym,
            'itemVariants' => $itemVariants
        ];
    }
}
