<?php

namespace App\Models;

use App\Enums\CartState;
use App\Enums\CartPaymentType;
use App\Enums\TruckingState;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Akaunting\Money\Money;
use Optix\Media\HasMedia;

class Cart extends Model
{
    use HasFactory, CastsEnums, HasMedia;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'state',
        'payment_type',
        'cash',
        'discount'
    ];

    /**
     * Attributes to be appended.
     *
     * @var array
     */
    protected $appends = [
        'quantity'
    ];

    /**
     * Accessor for gross sales attribute.
     *
     * @param [type] $value
     * @return void
     */
    public function getGrossSalesAttribute($value)
    {
        if (strpos(request()->route()->getName(), 'index') !== false) {
            return Money::PHP($value)->format();
        }

        return $value;
    }

    /**
     * Accessor for vatable sales attribute.
     *
     * @param [type] $value
     * @return void
     */
    public function getVatableSalesAttribute($value)
    {
        if (strpos(request()->route()->getName(), 'index') !== false) {
            return Money::PHP($value)->format();
        }

        return $value;
    }

    /**
     * Accessor for vat amount attribute.
     *
     * @param [type] $value
     * @return void
     */
    public function getVatAmountAttribute($value)
    {
        if (strpos(request()->route()->getName(), 'index') !== false) {
            return Money::PHP($value ?? 0)->format();
        }

        return $value;
    }

    /**
     * Accessor for quantity attribute.
     *
     * @return void
     */
    public function getQuantityAttribute()
    {
        return $this->cartItems->sum('quantity');
    }

    /**
     * Attributes to be set by default when creating an instance of the model.
     *
     * @var array $attributes
     */
    protected $attributes = [
        'payment_type' => CartPaymentType::CASH,
        'state' => CartState::DRAFT,
        'trucking_state' => TruckingState::IN_PROGRESS,
    ];

    /**
     * Cast the specified attributes to their other data types.
     *
     * @var array $enumCasts
     */
    protected $enumCasts = [
        'payment_type' => CartPaymentType::class,
        'state' => CartState::class,
        'trucking_state' => TruckingState::class,
    ];

    
    /**
     * Accessor for created at date attribute.
     * 
     * @return void
     */
    public function getCreatedAtAttribute($value)
    {
        if (!strpos(request()->route()->getName(), 'edit') !== false) {
            return date('F j, Y', strtotime($value));
        }

        return $value;
    }

    /**
     * Get the customer that owns the cart.
     *
     * @return void
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the user that owns the user.
     *
     * @return void
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the cart items of the cart.
     *
     * @return void
     */
    public function cartItems($searchQuery = '')
    {
        return $this->hasMany(CartItem::class)
                    ->where(function($query) use($searchQuery) {
                        $query->where('quantity', 'LIKE' . '%' . $searchQuery . '%')
                            ->orWhereHas('medicine', function($query) use($searchQuery) {
                                $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                            });
                    });
    }

    /**
     * Local scope for filtering carts by payment type.
     *
     * @param $query
     * @param string $paymentType
     * @return void
     */
    public function scopeFilterByPaymentType($query, $paymentType = 'All')
    {
        return $query->when(in_array($paymentType, [CartPaymentType::TRUCKING(), CartPaymentType::CREDIT()]), function($query) use($paymentType) {
            $query->wherePaymentType($paymentType);
        })->where('payment_type', '!=', CartPaymentType::CASH())->where('gross_sales', '!=', null);
    }

    /**
     * Local scope for filtering carts by date.
     *
     * @param  object $query
     * @param  string $filter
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

    /**
     * Get all of the medias for the cart.
     * 
     * @return void
     */
    public function medias()
    {
        return $this->morphToMany(Media::class, 'mediable');
    }
}
