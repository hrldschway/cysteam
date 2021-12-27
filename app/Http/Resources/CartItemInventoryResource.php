<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CartItemInventoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function toArray($request)
    {
        // return parent::toArray($request);
        
        return [
            "itemId" => $this->item_id,
            "inventory" => [
                "last7Days" => [
                    "last7DaysTotal" => $this->last7DaysTotal,
                    "last7DaysDailyAverage" => $this->last7DaysDailyAverage,
                ],
                "last14Days" => [
                    "last14DaysTotal" => $this->last14DaysTotal,
                    "last14DaysDailyAverage" => $this->last14DaysDailyAverage,
                ],
                "last21Days" => [
                    "last21DaysTotal" => $this->last21DaysTotal,
                    "last21DaysDailyAverage" => $this->last21DaysDailyAverage,
                ],
                "last28Days" => [
                    "last28DaysTotal" => $this->last28DaysTotal,
                    "last28DaysDailyAverage" => $this->last28DaysDailyAverage,
                ],
            ],
        ];
    }
}
