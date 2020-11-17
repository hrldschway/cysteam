<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'current_team_id' => $this->current_team_id,
            'profile_photo_url' => $this->profile_photo_url,
            'inventories' => $this->whenLoaded('inventories'),
            'roles' => $this->whenLoaded('roles'),
            'documents' => $this->whenLoaded('documents'),
            'expenses' => $this->whenLoaded('expenses'),
        ];
    }
}
