<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class NotServedItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'item' => object_get($this->item, 'name', null),
            'not_served_at' => $this->not_served_at,
            'user' => $this->when($this->relationLoaded('user'), new UserResource($this->user), $this->user->name ?? null)
        ];
    }
}
