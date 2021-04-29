<?php

namespace App\Models;

use App\Enums\CartItemState;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use AttributeAccessor;

class CartItem extends Model
{
    use HasFactory;

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $attributes = [
        'state' => CartItemState::COMPLETED
    ];

    protected $appends = [
        'total_size_quantity',
        'quantity_by_piece',
    ];

    /**
     * Cast the specified attributes to their other data types.
     *
     * @var array $enumCasts
     */
    protected $enumCasts = [
        'state' => CartItemState::class
    ];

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

    public function getDiscountAttribute($value)
    {
        if($this->cart->customer && $this->cart->customer->pricing && env('DISTRIBUTOR_POS')) {
            $pricingItem = $this->cart->customer->pricing->pricingItems()->where('item_id', $this->item_id)->first();
            $value = 0;
            if($pricingItem) {
                $discountRate = $pricingItem->discount_rate;
                $value = ($this->item->price * $discountRate) / 100;
            } elseif($this->cart->customer->pricing->discount_rate) {
                $discountRate = $this->cart->customer->pricing->discount_rate;
                $value = ($this->item->price * $discountRate) / 100;
            }
            $value = $this->quantity * $value;
        }

        return $value;
    }

    /**
     * Get the item that owns the cart item.
     *
     * @return void
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    /**
     * Get the user that owns the cart item.
     *
     * @return void
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cart that owns the cart item.
     *
     * @return void
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Local scope for searching cart items.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeCartItems($query, $searchQuery = '')
    {
        return $query->whereHas('item', function($query) use($searchQuery) {
                        $query->whereName($searchQuery);
                    })->where(function($query) use($searchQuery) {
                        $query->whereQuantity($searchQuery);
                    });
    }

    /**
     * Get the related inventories of cart item.
     *
     * @return void
     */
    public function inventories()
    {
        return $this->belongsToMany(Inventory::class)->withPivot('inventory_id', 'quantity')->withTimestamps();
    }

    /**
     * Get all of the purchase request's comments.
     *
     * @return void
     */
    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

     /**
     * Local scope for filtering customer by date.
     *
     * @param object $query
     * @param string $filter
     * @return void
     */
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
        return $this->belongsToMany(Size::class)->withPivot('total')->withTimestamps();
    }

    public function bookingItem()
    {
        return $this->belongsTo(BookingItem::class);
    }
}
