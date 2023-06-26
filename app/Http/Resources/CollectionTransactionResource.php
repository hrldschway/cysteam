<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class CollectionTransactionResource extends JsonResource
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
            'source' => [
                'id' => $this->source_id,
                'type' => class_basename($this->source),
                'reference_number' => !empty($this->source->dr_number)
                    ? 'DR #' . $this->source->dr_number : (!empty($this->source_si_number)
                        ? 'SI #' . $this->source_si_number : $this->source->reference_number),
                'payment_for' => object_get($this->source, 'payment_for', null)
            ],
            'due_date' => $this->due_date_at ? Carbon::parse($this->due_date_at)->format('F j, Y') : null,
            'type' => Str::ucfirst($this->type),
            'amount' => (float) $this->amount,
            'balance' => (float) $this->balance
        ];
    }
}
