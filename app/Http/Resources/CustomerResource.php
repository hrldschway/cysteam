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
            'personnel_name' => $this->personnel_name,
            'company' => $this->company,
            'details' => $this->details,
            'address' => $this->address,
            'contact_number' => $this->contact_number,
            'email' => $this->email,
            'mode_of_payment' => $this->mode_of_payment,
            'credit_limit' => $this->credit_limit,
            'created_at' => date('F j, Y H:i:s A', strtotime($this->created_at)),
            'updated_at' => date('F j, Y H:i:s A', strtotime($this->updated_at)),
            'purchaseOrders' => $this->whenLoaded('purchaseOrders'),
            'medias' => $this->whenLoaded('medias')
        ];
    }
}
