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

    protected $fillable = [
        'user_id',
        'customer_id',
        'state',
        'payment_type',
        'cash',
        'discount',
        'si_number',
        'driver_id',
        'due_date_at',
        'delivery_date',
        'dr_number',
        'salesman_id',
        'salesperson_id',
        'receipt_date',
        'po_number',
        'description',
        'remarks',
        'service_charge_amount',
        'sales_discount',
        'is_sales_discount_percentage',
        'document_id',
        'split_payments',
        'shipping_method',
        'ship_to',
        'has_network_flow_operation',
        'nfo_state',
        'points',
        'redeemed_reward_points',
        'redeemed_reward_point_amount',
        'reward_synced',
        'notes_and_instructions',
        'latitude',
        'longitude',
        'vat_type'
    ];

    // VAT Type Constants
    const VAT_SALE = 'vat_sale';
    const ZERO_RATED = 'zero_rated';
    const VAT_EXEMPT = 'vat_exempt';

    protected $appends = [
        'quantity',
        'cart_item_discount',
        'total_discount',
        'gross_amount_with_item_discount',
    ];

    /**
     * Get available VAT types
     */
    public static function getVatTypes()
    {
        return [
            self::VAT_SALE => 'VAT Sale',
            self::ZERO_RATED => 'Zero Rated',
            self::VAT_EXEMPT => 'VAT Exempt'
        ];
    }

    /**
     * Check if cart is VAT sale
     */
    public function isVatSale()
    {
        return $this->vat_type === self::VAT_SALE || is_null($this->vat_type);
    }

    /**
     * Check if cart is zero rated
     */
    public function isZeroRated()
    {
        return $this->vat_type === self::ZERO_RATED;
    }

    /**
     * Check if cart is VAT exempt
     */
    public function isVatExempt()
    {
        return $this->vat_type === self::VAT_EXEMPT;
    }

    public function scopeSearchCarts($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->where('reference_number', 'LIKE', '%' . $search . '%')
                ->orWhere('si_number', 'LIKE', '%' . $search . '%')
                ->orWhere('dr_number', 'LIKE', '%' . $search . '%')
                ->orWhereHas('user', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                })->orWhereHas('customer', function ($query) use ($search) {
                    $query->where('name', 'LIKE', '%' . $search . '%');
                });
        });
    }

    public function getCartItemDiscountAttribute()
    {
        return $this->cartItems->sum('discount');
    }

    public function getTotalDiscountAttribute()
    {
        return $this->discount + $this->cart_item_discount;
    }

    public function getVatableSalesAttribute($value)
    {
        if (
            !app()->runningInConsole() && strpos(request()->route()->getName(), 'index') !== false
        ) {
            return Money::PHP($value ?? 0)->format();
        }

        return $value;
    }

    public function getVatAmountAttribute($value)
    {
        if (!app()->runningInConsole() && strpos(request()->route()->getName(), 'index') !== false) {
            return Money::PHP($value ?? 0)->format();
        }

        return $value;
    }

    public function getGrossAmountWithItemDiscountAttribute()
    {
        $totalCartGrossAmount = 0;
        foreach ($this->cartItems as $cartItem) {
            $totalCartGrossAmount += $cartItem->unit_price_with_discount * $cartItem->quantity;
        }
        return (float) $totalCartGrossAmount;
    }

    public function getQuantityAttribute()
    {
        return $this->cartItems->sum('quantity');
    }

    protected $attributes = [
        'payment_type' => CartPaymentType::CASH,
        'state' => CartState::DRAFT,
        'trucking_state' => TruckingState::IN_PROGRESS,
    ];

    protected $enumCasts = [
        'payment_type' => CartPaymentType::class,
        'state' => CartState::class,
        'trucking_state' => TruckingState::class,
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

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

    public function trucking()
    {
        return $this->belongsTo(Trucking::class);
    }

    public function cartItems($searchQuery = '')
    {
        return $this->hasMany(CartItem::class)
            ->where(function ($query) use ($searchQuery) {
                $query->where('quantity', 'LIKE' . '%' . $searchQuery . '%')
                    ->orWhereHas('item', function ($query) use ($searchQuery) {
                        $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                    });
            });
    }

    public function scopeFilterByPaymentType($query, $paymentType = 'All')
    {
        return $query->when(in_array($paymentType, [CartPaymentType::NA(), CartPaymentType::CREDIT()]), function ($query) use ($paymentType) {
            $query->wherePaymentType($paymentType);
        })->where('payment_type', '!=', CartPaymentType::CASH())->where('total_sales', '!=', null);
    }

    public function scopeFilterByDate($query, $filter = null)
    {
        switch ($filter) {
            case "today":
                $query->whereDate('receipt_date', Carbon::now());
                break;
            case "range":
                $query->whereDate('receipt_date', '>=', request()->start)
                    ->whereDate('receipt_date', '<=', request()->end);
                break;
            default:
                $query->whereDate('receipt_date', Carbon::now());
                break;
        }
    }

    public function refunds()
    {
        return $this->hasManyThrough(Refund::class, CartItem::class);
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

    public function networkFlowOperation()
    {
        return $this->morphOne(NetworkFlowOperation::class, 'source');
    }

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }

    public function floatingInventories()
    {
        return $this->hasMany(FloatingInventory::class);
    }

    public function paymentAmountDetails()
    {
        return $this->morphMany(PaymentAmountDetail::class, 'source');
    }

    public function salesperson()
    {
        return $this->belongsTo(Salesperson::class);
    }

    public function merchandiserCustomerInventories()
    {
        return $this->hasMany(MerchandiserCustomerInventory::class);
    }

    public function collectionTransaction()
    {
        return $this->hasOne(CollectionTransaction::class);
    }

    public function receiptNumberLog()
    {
        return $this->hasOne(ReceiptNumberLog::class);
    }
}
