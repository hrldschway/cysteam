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
            'contact_no' => object_get($this->employee, 'contact_number', null),
            'device_id' => object_get($this->active_user_device, 'device_id', null),
            'profile_photo_url' => $this->profile_photo_url,
            'roles' => RoleResource::collection($this->roles),
            'use_cost_of_sales' => (bool) $this->use_cost_of_sales
        ];
    }
}
