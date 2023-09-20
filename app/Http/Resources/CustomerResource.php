<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CustomerResource extends JsonResource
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
            'company' => $this->company,
            'text' => $this->text,
            'personnel_name' => $this->personnel_name,
            'extension_name' => $this->extension_name,
            'details' => $this->details,
            'address' => $this->address,
            'contact_number' => $this->contact_number,
            'gender' => $this->gender,
            'date_of_birth' => $this->date_of_birth,
            'email' => $this->email,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'tin' => $this->tin,
            'is_key_account' => $this->is_key_account,
            'payment_terms' => $this->payment_terms,
            'mode_of_payment' => $this->mode_of_payment,
            'credit_limit' => $this->credit_limit,
            'points' => $this->points,
            'images' => $this->whenLoaded('images')
        ];
    }
}
