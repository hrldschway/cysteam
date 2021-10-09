<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AnnouncementResource extends JsonResource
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
            "id" => $this->id,
            "user" => $this->when($this->relationLoaded('user'), new UserResource($this->user), $this->user->name ?? null),
            "title" => $this->title,
            "details" => $this->details,
            // "images" => $this->images,
        ];
    }
}
