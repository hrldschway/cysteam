<?php

namespace App\Models;

use App\Enums\CartItemState;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;

class CartItem extends Model
{
    use HasFactory;

    protected $table = "cart_items";

    protected $attributes = [
        'state' => CartItemState::COMPLETED
    ];

    protected $fillable = [
        'quantity'
    ];

    protected $appends = [
        'discount_rate',
        'gross_amount',
        'price_with_tax',
        'unit_price_with_discount',
        'unit_discount',
        'unit_gross_profit',
        'total_size_quantity',
        'quantity_by_piece',
    ];

    protected $enumCasts = [
        'state' => CartItemState::class
    ];

    public function getPriceWithTaxAttribute()
    {
        return round(applyTax($this->price), 2);
    }

    public function getGrossAmountAttribute()
    {
        return $this->price_with_tax * $this->quantity;
    }
    
    public function getDiscountRateAttribute()
    {
        if($this->is_item_discount_percentage) {
            $discountRate = $this->item_discount;
        } else {
            $discountRate = (AttributeAccessor::divnum($this->item_discount, $this->price_with_tax)) * 100;
        }
        
        return $discountRate;
    }

    public function getUnitDiscountAttribute()
    {
        $unitDiscount = 0;

        if($this->discount && $this->quantity) {
            $unitDiscount = $this->discount / $this->quantity;
        }

        return round($unitDiscount, 3);
    }

    public function getUnitPriceWithDiscountAttribute()
    {
        return $this->price_with_tax - $this->unit_discount;
    }

    public function getUnitGrossProfitAttribute()
    {
        return AttributeAccessor::divnum($this->gross_profit, $this->quantity);
    }

    public function getTotalSizeQuantityAttribute()
    {
        return AttributeAccessor::getTotalSizeQuantity($this->sizes);
    }

    public function getQuantityByPieceAttribute()
    {
        return AttributeAccessor::getPieceQuantity($this->sizes, $this);
    }

    public function getQuantityAttribute($value)
    {
        return AttributeAccessor::format_quantity($value);
    }

    public function getDiscountDisplayAttribute()
    {
        $discount = AttributeAccessor::format_quantity($this->item_discount);

        if($this->is_item_discount_percentage) {
            $discount = AttributeAccessor::format_quantity($this->item_discount) . '%';
        }

        return $discount;
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function scopeCartItems($query, $searchQuery = '')
    {
        return $query->whereHas('item', function($query) use($searchQuery) {
                        $query->whereName($searchQuery);
                    })->where(function($query) use($searchQuery) {
                        $query->whereQuantity($searchQuery);
                    });
    }

    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)
            ->withPivot('id', 'inventory_id', 'quantity')
            ->withTimestamps();
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    // To do: remove other filter
    public function scopeFilterByDate($query, $filter = null)
    {
        switch($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "yesterday":
                $query->whereDate('created_at', Carbon::yesterday());
                break;
            case "last7days":
                $query->whereDate('created_at', '>=', Carbon::now()->subDays(7));
                break;
            case "thismonth":
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case "lastmonth":
                $query->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                      ->whereYear('created_at', Carbon::now()->subMonth(1)->year);
                break;
            case "range":
                $query->whereDate('created_at', '>=' , request()->start)
                      ->whereDate('created_at', '<=' , request()->end);
                break;
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }
    
    public function generalInventory()
    {
        return $this->morphOne(GeneralInventory::class, 'source');
    }

    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }

    public function badOrders()
    {
        return $this->hasMany(BadOrder::class);
    }

    public function sizes()
    {
        return $this->belongsToMany(Size::class)
            ->withPivot('id', 'total')
            ->withTimestamps();
    }

    public function bookingItem()
    {
        return $this->belongsTo(BookingItem::class);
    }

    public function receiptItems()
    {
        return $this->hasMany(ReceiptItem::class);
    }

    public function adjustmentRequestItems()
    {
        return $this->morphMany(AdjustmentRequestItem::class, 'item');
    }
}
