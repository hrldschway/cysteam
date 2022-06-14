<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SectionResource extends JsonResource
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
            $sectionItems =  $this->items()->where('name', 'LIKE', '%' . $request->search . '%')->get();
        }else{
            $sectionItems = $this->items;
        }

        return [
            "id" => $this->id,
            "name" => $this->name,
            "items" => $sectionItems
        ];
    }
}
