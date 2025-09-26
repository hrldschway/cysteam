<?php

namespace App\Models;

use App\Enums\BookingModule;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Booking extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'customer_id',
        'document_id',
        'booking_module',
        'salesman_id',
        'salesperson_id',
        'delivery_date',
        'shipping_method',
        'trucking_id',
        'is_custom_price',
        'vat_type',
        'checkout_status',
        'approved_by',
        'remarks',
        'rejected_by',
        'rejection_reason'
    ];

    // include newly persisted sales discount fields
    protected $casts = [
        'is_sales_discount_percentage' => 'boolean',
    ];

    protected $guarded = [];

    // VAT Type Constants
    const VAT_SALE = 'vat_sale';
    const ZERO_RATED = 'zero_rated';
    const VAT_EXEMPT = 'vat_exempt';

    protected $appends = [
        'item_discount_amount',
        'gross_amount',
        'gross_amount_with_item_discount',
        'sales_discount',
        'sales_discount_amount',
        'sales_discount_price',
        'served_quantity_total_payment',
        'total_payment',
        'vatable_sales',
        'vat_amount',
    ];

    /**
     * Local scope for searching labels.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchBookings($query, $searchQuery = '')
    {
        return $query->where('id', 'LIKE', '%' . $searchQuery . '%')
            ->orWhereHas('customer', function ($query) use ($searchQuery) {
                $query->where('company', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('extension_name', 'LIKE', '%' . $searchQuery . '%');
            });
    }

    public function getItemDiscountAmountAttribute()
    {
        return round($this->bookingItems->sum('total_discount'), 2);
    }

    public function getGrossAmountAttribute()
    {
        return round($this->bookingItems->sum('gross_amount'), 2);
    }

    public function getGrossAmountWithItemDiscountAttribute()
    {
        return $this->gross_amount - $this->item_discount_amount;
    }

    public function getTotalPaymentAttribute()
    {
        return round(($this->bookingItems->sum('total_price') - $this->sales_discount_amount), 2);
    }

    public function getServedQuantityTotalPaymentAttribute()
    {
        return $this->bookingItems->sum('served_quantity_total_price');
    }

    public function getVatAmountAttribute()
    {
        return getVatAmount($this->gross_amount_with_item_discount - $this->sales_discount_amount);
    }

    public function getVatableSalesAttribute()
    {
        return ($this->gross_amount - ($this->item_discount_amount + $this->sales_discount_amount))
            - $this->vat_amount;
    }

    public function getSalesDiscountAttribute()
    {
        // If the booking explicitly has a discount configuration use it. Otherwise fall back to customer's pricing.
        // We consider a booking to have an explicit discount when any of the following is true:
        // - is_sales_discount_percentage is true (percentage mode stored on booking)
        // - sales_discount_amount is not null (explicit fixed amount stored)
        // - sales_discount is non-zero (a stored rate)

        $hasExplicitBookingDiscount = (
            ($this->attributes['is_sales_discount_percentage'] ?? false) ||
            (!is_null($this->attributes['sales_discount_amount'] ?? null)) ||
            (($this->attributes['sales_discount'] ?? 0) != 0)
        );

        if ($hasExplicitBookingDiscount) {
            return $this->attributes['sales_discount'] ?? 0;
        }

        // Fallback: use customer's pricing configuration
        if ($this->customer && $this->customer->pricing && $this->customer->pricing->is_percentage) {
            return object_get($this->customer->pricing, 'sales_discount', 0);
        }

        return object_get($this->customer->pricing, 'fixed_discount', 0);
    }

    public function getSalesDiscountAmountAttribute()
    {
        if ($this->customer) {
            // If explicit amount stored on booking, use it
            if (!is_null($this->attributes['sales_discount_amount'] ?? null) && $this->attributes['sales_discount_amount'] > 0) {
                return round($this->attributes['sales_discount_amount'], 2);
            }
            // Determine base amount for discount calculation. Prefer served quantity payments but
            // fallback to gross amount with item discounts so percentage discounts show up even
            // when served quantities haven't been recorded yet.
            $baseAmount = $this->served_quantity_total_payment ?: $this->gross_amount_with_item_discount;

            if ($this->customer->pricing && $this->customer->pricing->is_percentage || ($this->is_sales_discount_percentage ?? false)) {
                $salesDiscountAmount = round($baseAmount * ($this->sales_discount / 100), 2);
            } else {
                // fallback to fixed discount configured on pricing or booking
                $salesDiscountAmount = object_get($this->customer->pricing, 'fixed_discount', 0) ?: ($this->is_sales_discount_percentage ? 0 : $this->sales_discount);
            }
            return $salesDiscountAmount;
        }
    }

    public function getSalesDiscountPriceAttribute()
    {
        return $this->served_quantity_total_payment
            - $this->sales_discount_amount;
    }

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
     * Check if booking is VAT sale
     */
    public function isVatSale()
    {
        return $this->vat_type === self::VAT_SALE;
    }

    /**
     * Check if booking is zero rated
     */
    public function isZeroRated()
    {
        return $this->vat_type === self::ZERO_RATED;
    }

    /**
     * Check if booking is VAT exempt
     */
    public function isVatExempt()
    {
        return $this->vat_type === self::VAT_EXEMPT;
    }

    /**
     * Get VAT amount based on VAT type
     */
    public function getVatAmountByType()
    {
        if ($this->isVatSale()) {
            return getVatAmount($this->gross_amount_with_item_discount - $this->sales_discount_amount);
        }
        
        return 0; // Zero rated and VAT exempt have no VAT
    }

    /**
     * Get vatable sales based on VAT type
     */
    public function getVatableSalesByType()
    {
        if ($this->isVatSale()) {
            return ($this->gross_amount - ($this->item_discount_amount + $this->sales_discount_amount))
                - $this->getVatAmountByType();
        }
        
        return $this->gross_amount - ($this->item_discount_amount + $this->sales_discount_amount);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function trucking()
    {
        return $this->belongsTo(Trucking::class);
    }

    public function getIsBookingAttribute()
    {
        return $this->booking_module === BookingModule::BOOKING;
    }

    public function getIsQuotationAttribute()
    {
        return $this->booking_module === BookingModule::QUOTATION;
    }

    public function salesman()
    {
        return $this->belongsTo(User::class);
    }

    public function salesperson()
    {
        return $this->belongsTo(Salesperson::class);
    }

    public function networkFlowOperation()
    {
        return $this->morphOne(NetworkFlowOperation::class, 'source');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
