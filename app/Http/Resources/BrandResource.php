<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        if ($request->search) {
            $brandItems =  $this->items()->where('name', 'LIKE', '%' . $request->search . '%')->get();
        }else{
            $brandItems = $this->items;
        }
        
        return [
            'id' => $this->id,
            'name' => $this->name,
            'items' => $brandItems
        ];
    }
}
