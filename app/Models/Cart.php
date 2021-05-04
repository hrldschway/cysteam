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
        'discount',
        'si_number',
        'driver_id',
        'due_date_at',
        'dr_number',
        'salesman_id',
        'receipt_date',
        'po_number',
        'description'
    ];

    /**
     * Attributes to be appended.
     *
     * @var array
     */
    protected $appends = [
        'quantity',
        'total_discount'
    ];

    public function getTotalDiscountAttribute()
    {
        return $this->cartItems->sum('discount');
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
            return Money::PHP($value ?? 0)->format();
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

    public function driver()
    {
        return $this->belongsTo(User::class);
    }

    public function salesman()
    {
        return $this->belongsTo(User::class);
    }

    public function trucking() {
        return $this->belongsTo(Trucking::class);
    }

    public function cartItems($searchQuery = '')
    {
        return $this->hasMany(CartItem::class)
                    ->where(function($query) use($searchQuery) {
                        $query->where('quantity', 'LIKE' . '%' . $searchQuery . '%')
                            ->orWhereHas('item', function($query) use($searchQuery) {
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
        return $query->when(in_array($paymentType, [CartPaymentType::NA(), CartPaymentType::CREDIT()]), function($query) use($paymentType) {
            $query->wherePaymentType($paymentType);
        })->where('payment_type', '!=', CartPaymentType::CASH())->where('total_sales', '!=', null);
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
     * Register thumbnails media group.
     *
     * @return void
     */
    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }

    /**
     * Get the images of item.
     *
     * @return void
     */
    public function images()
    {
        return $this->getMedia('images');
    }

    /**
     * Get the thumbnails of item.
     *
     * @return void
     */
    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }

    /**
     * Get all of the deliveries for the cart.
     */
    public function deliveries()
    {
        return $this->morphToMany(Delivery::class, 'deliverable');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function collection()
    {
        return $this->morphOne(Collection::class, 'collect');
    }

    public function adjustment()
    {
        return $this->morphOne(Adjustment::class, 'transaction');
    }
}
