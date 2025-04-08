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
        $cartItems = $this->item->cartItems()->whereDate('receipt_date', '>=', Carbon::today()->subDays(7))->orderByDesc('id')->get();

        return [
            'id' => $this->item_id,
            'brand' => $this->item->brand ? $this->item->brand->name : '',
            'section' => $this->item->section ? $this->item->section->name : '',
            'category' => $this->item->category ? $this->item->category->name : '',
            'name' => $this->item->name,
            'item_code' => $this->item->item_code ?? '',
            'box_code' => $this->item->box_code ?? '',
            'package_code' => $this->item->package_code ?? '',
            'price' => $this->item->price_with_tax ?? '',
            'costing_method' => $this->item->costing_method ?? '',
            'reorder_point' => $this->item->reorder_point ?? '',
            'item_type' => $this->item->item_type ?? '',
            'description' => $this->item->description ?? '',
            'last_day_sold_quantity' => $this->last_day_sold_quantity ?? 0,
            'cartItems' => new CartItemCollection($cartItems ?? []),
            'itemInsights' => (new CartItemInventoryService())->itemInsights($this->item_id),
            'suppliers' => new SupplierItemCollection($this->item->supplierItems),
            'item_counterparts' => new ItemCounterpartCollection($this->item->itemCounterparts),
            'itemMedias' => $this->item->itemMedias,
            'itemSizes' => $this->item->sizes()
                ->select('sizes.id', 'sizes.name', 'sizes.unit_of_measurement', 'sizes.quantity')
                ->get()
                ->makeHidden(['total_quantity', 'pivot'])
        ];
    }
}
