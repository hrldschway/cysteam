<?php

namespace App\Http\Resources;

use App\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpenseResource extends JsonResource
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
            'operating_expense' => $this->operating_expense,
            'payee' => $this->payee,
            'amount' => $this->amount,
            'date_expense' => $this->date_expense,
            'user' => $this->when($this->relationLoaded('user'), new UserResource($this->user), $this->user->name ?? null)
        ];
    }
}
