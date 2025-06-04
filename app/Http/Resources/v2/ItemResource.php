<?php

namespace App\Http\Resources\v2;

use Illuminate\Http\Resources\Json\JsonResource;

class ItemResource extends JsonResource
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
      'id'                        => $this->id,
      'income_coa_id'             => $this->income_coa_id,
      'inventory_coa_id'          => $this->inventory_coa_id,
      'expense_coa_id'            => $this->expense_coa_id,
      'brand_id'                  => $this->brand_id,
      'section_id'                => $this->section_id,
      'category_id'               => $this->category_id,
      'name'                      => $this->name,
      'item_code'                 => $this->item_code,
      'box_code'                  => $this->box_code,
      'package_code'              => $this->package_code,
      'generic_name'              => $this->generic_name,
      'effects'                   => $this->effects,
      'price'                     => $this->price,
      'costing_method'            => $this->costing_method,
      'is_prescribed'             => $this->is_prescribed,
      'reorder_point'             => $this->reorder_point,
      'unit_of_measurement'       => $this->unit_of_measurement,
      'uom_quantity'              => $this->uom_quantity,
      'duration_before_expiration' => $this->duration_before_expiration,
      'item_type'                 => $this->item_type,
      'is_display_pos'            => $this->is_display_pos,
      'is_available'              => $this->is_available,
      'is_active'                 => $this->is_active,
      'description'               => $this->description,
      'width'                     => $this->width,
      'height'                    => $this->height,
      'length'                    => $this->length,
      'weight'                    => $this->weight,
      'is_rewardable'             => $this->is_rewardable,
      'reward_points'             => $this->reward_points,
      'created_at'                => $this->created_at,
      'updated_at'                => $this->updated_at,
      'deleted_at'                => $this->deleted_at,
      'name_with_brand'           => $this->name_with_brand,
      'purchase_price'            => $this->purchase_price,
      'quantity'                  => $this->quantity,
      'cost_of_sales'             => $this->cost_of_sales,
      'gross_profit'              => $this->gross_profit,
      'in_stock'                  => $this->in_stock,
      'inventory_value'           => $this->inventory_value,
      'retail_value'              => $this->retail_value,
      'potential_profit'          => $this->potential_profit,
      'margin'                    => $this->margin,
      'vatable_price'             => $this->vatable_price,
      'price_with_tax'            => $this->price_with_tax,
      'sizes'                     => $this->sizes->pluck('id'),
    ];
  }
}
