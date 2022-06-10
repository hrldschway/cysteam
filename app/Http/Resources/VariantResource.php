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
        if ($request->search) {
            $itemVariants = $this->itemVariants()->whereHas('item', function ($query) use ($request) {
                $query->where('name', 'LIKE', '%' . $request->search . '%');
            })->paginate();
        }else{
            $itemVariants = $this->itemVariants;
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'acronym' => $this->acronym,
            'itemVariants' => $itemVariants
        ];
    }
}
