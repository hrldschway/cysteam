<?php

namespace App\Http\Resources;

use App\Models\ItemCounterpart;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;
use App\Services\CartItemInventoryService;

class ItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $cartItems = $this->cartItems()->whereDate('receipt_date', '>=', Carbon::today()->subDays(7))->orderByDesc('id')->get();

        return [
            'id' => $this->id,
            'brand' => $this->brand ? $this->brand->name : '',
            'section' => $this->section ? $this->section->name : '',
            'category' => $this->category ? $this->category->name : '',
            'name' => $this->name,
            'item_code' => $this->item_code ?? '',
            'box_code' => $this->box_code ?? '',
            'package_code' => $this->package_code ?? '',
            'price' => $this->price_with_tax ?? '',
            'costing_method' => $this->costing_method ?? '',
            'reorder_point' => $this->reorder_point ?? '',
            'item_type' => $this->item_type ?? '',
            'description' => $this->description ?? '',
            'cartItems' => new CartItemCollection($cartItems ?? []),
            'itemInsights' => (new CartItemInventoryService())->itemInsights($this->id),
            'suppliers' => new SupplierItemCollection($this->supplierItems),
            'item_counterparts' => new ItemCounterpartCollection($this->itemCounterparts),
            'itemMedias' => $this->itemMedias,
            'itemSizes' => $this->sizes()
                ->select('sizes.id', 'sizes.name', 'sizes.unit_of_measurement', 'sizes.quantity')
                ->get()
                ->makeHidden(['total_quantity', 'pivot'])
        ];
    }
}
