<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use AttributeAccessor;

class SalesReturnItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_return_id',
        'item_id',
        'quantity',
        'amount',
        'cost'
      ];
  
      protected $appends = [
        'discount',
        'discount_rate',
        'discount_rate_amount',
        'gross_amount',
        'price_with_tax',
        'price_with_discount',
        'total_discount',
        'total_price',
        'total_size_quantity',
        'quantity_by_piece',
    ];
  
      public function scopeSearchSalesReturnItems($query, $search = '')
      {
          return $query->whereHas('item', function($query) use($search) {
              $query->where('name', 'LIKE', '%' . $search . '%');
          });
      }
  
      public function getQuantityAttribute($value)
      {
          return AttributeAccessor::format_quantity($value);
      }
  
      public function getPriceWithTaxAttribute()
      {
          return round(applyTax($this->price), 2);
      }
  
      public function getUnitDiscountAttribute()
      {
          return $this->price_with_tax * ($this->discount_rate / 100);
      }
  
      public function getPriceWithDiscountAttribute()
      {
          return $this->price_with_tax - $this->unit_discount;
      }
  
      public function getTotalPriceAttribute()
      {
          return ($this->price_with_tax
              * ((100 - $this->discount_rate) / 100))
              * $this->quantity;
      }
  
      public function getTotalDiscountAttribute()
      {
          return round($this->price_with_tax
              * ($this->discount_rate / 100)
              * $this->quantity, 2);
      }
  
      public function getGrossAmountAttribute()
      {
          return $this->price_with_tax * $this->quantity;
      }
  
      public function getTotalSizeQuantityAttribute()
      {
          return AttributeAccessor::getTotalSizeQuantity($this->sizes);
      }
  
      public function getQuantityByPieceAttribute()
      {
          return AttributeAccessor::getPieceQuantity($this->sizes, $this);
      }
  
      public function getPricingItemAttribute()
      {
          $pricing = $this->salesReturn->customer->pricing;
  
          if($pricing) {
              $pricingItem = $pricing->pricingItems()
                  ->where('item_id', $this->item_id)->first();
              if(!$pricingItem) {
                  $pricingItem = new PricingItem([
                      'discount' => $pricing->discount_rate ?? 0,
                      'is_percentage' => true,
                  ]);
              }
          } else {
              $pricingItem = new PricingItem();
          }
  
          return $pricingItem;
      }
  
      public function getIsDiscountPercentageAttribute()
      {
          return $this->pricingItem->is_percentage;
      }
  
      public function getDiscountAttribute()
      {
          $discount = AttributeAccessor::format_quantity($this->pricingItem->discount);
  
          if($this->pricingItem->is_percentage) {
              $discount = AttributeAccessor::format_quantity($this->pricingItem->discount) . '%';
          }
  
          return $discount;
      }
  
      public function getDiscountRateAttribute()
      {
          $discountRate = 0;
  
          $pricing = object_get($this->salesReturn->customer, 'pricing', false);
  
          if($pricing) {
              $pricingItem = $pricing->pricingItems()->where('item_id', $this->item_id)->first();
  
              $discountRate = $pricing->discount_rate;
  
              if($pricingItem) {
                  if($pricingItem->is_percentage) {
                      $discountRate = $pricingItem->discount;
                  } else {
                      $discountRate = ($pricingItem->discount / $this->price_with_tax) * 100;
                  }
              }
          }
  
          return $discountRate;
      }
  
      public function getDiscountRateAmountAttribute()
      {
          return $this->price_with_tax
              * ($this->discount_rate / 100);
      }
  
      public function salesReturn()
      {
          return $this->belongsTo(SalesReturn::class);
      }
  
      public function item()
      {
          return $this->belongsTo(Item::class);
      }
  
      public function sizes()
      {
          return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
      }
}
