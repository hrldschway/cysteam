<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class EmployeeResource extends JsonResource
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
            'user' => [
                'id' => $this->user_id,
                'name' => object_get($this->user, 'name', null),
            ],
            'name' => $this->fullname,
            'gender' => $this->gender,
            'birthday' => $this->birthday ? Carbon::parse($this->birthday)->format('F j, Y') : null,
            'contact_no' => $this->contact_number,
            'address' => $this->address
        ];
    }
}
