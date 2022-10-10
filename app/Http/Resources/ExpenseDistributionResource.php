<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseDistributionResource extends JsonResource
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
            'account_title' => $this->account_title ? [
                'id' => $this->account_title->id,
                'name' => $this->account_title->name,
            ] : null,
            'particulars' => $this->particulars,
            'amount' => $this->amount,
        ];
    }
}
