<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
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
            'amount' => $this->amount,
            'amount_to_words' => $this->amount_to_words,
            'bank' => $this->bank,
            'business_style' => $this->business_style,
            'change' => $this->change,
            'check_number' => $this->check_number,
            'date' => $this->date,
            'is_full' => $this->is_full ? true : false,
            'payment_type' => $this->payment_type,
        ];
    }
}
