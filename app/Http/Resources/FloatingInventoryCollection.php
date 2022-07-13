<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Str;

class FloatingInventoryCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $fromRecord = ($this->currentPage() * $this->perPage() - $this->perPage()) + 1;
        $pathUrl = Str::replaceLast('?page=1', '', $this->url(1));

        return [
            'data' => FloatingInventoryResource::collection($this->collection),
            'current_page' => $this->currentPage(),
            'total' => $this->total(),
            'from' => $fromRecord,
            'to' => $this->count(),
            'per_page' => $this->perPage(),
            'last_page' => $this->lastPage(),
            'path' => $pathUrl,
            'first_page_url' => $this->url(1),
            'last_page_url' => $this->url($this->lastPage()),
            'next_page_url' => $this->nextPageUrl(),
            'prev_page_url' => $this->previousPageUrl(),
        ];
        return [
            'data' => FloatingInventoryResource::collection($this->collection),
            'links' => $this->meta(),
            'pagination' => [
                'total' => $this->total(),
                'count' => $this->count(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'total_pages' => $this->lastPage()
            ],
        ];
    }

    public function withResponse($request, $response)
    {
        $jsonResponse = json_decode($response->getContent(), true);
        unset($jsonResponse['links'], $jsonResponse['meta']);
        $response->setContent(json_encode($jsonResponse));
    }
}
