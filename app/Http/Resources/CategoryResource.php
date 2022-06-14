<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        if ($request->search) {
            $categoryItems =  $this->items()->where('name', 'LIKE', '%' . $request->search . '%')->get();
        }else{
            $categoryItems = $this->items;
        }

        return [
            "id" => $this->id,
            "name" => $this->name,
            "image" => $this->image ?? null,
            "items" => $categoryItems
        ];
    }
}
