<?php

namespace App\Models;

use App\Scopes\CartReportScope;
use App\Scopes\SupplierReportScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    use HasFactory;

    protected $fillable = [
        "cart_id",
        "user_id",
        "salesman_id",
        "customer_id",
        "trucking_id",
        "booking_id",
        "reference_number",
        "description",
        "payment_type",
        "bank",
        "cheque",
        "cash",
        "change",
        "total_item_discount",
        'service_charge_amount',
        "sales_discount",
        "is_sales_discount_percentage",
        "discount",
        "delivery_charge",
        "gross_amount",
        "vatable_sales",
        "vat_amount",
        "total_sales",
        "gross_profit",
        "cost_of_sales",
        "split_payments",
        "state",
        "trucking_state",
        "is_paid",
        "is_first_receipt",
        "si_number",
        "dr_number",
        "po_number",
        "driver_id",
        "receipt_date",
        "due_date_at",
        "created_at",
        "updated_at",
    ];

    protected $attributes = [
        'is_first_receipt' => false,
    ];

    protected $appends = [
        'total_discount',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new CartReportScope);
    }

    public function getReceiptItemsDiscountAttribute()
    {
        return $this->receiptItems()->sum('item_discount');
    }

    public function getTotalDiscountAttribute()
    {
        return $this->discount + $this->total_item_discount;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function receiptItems()
    {
        return $this->hasMany(ReceiptItem::class);
    }

    public function receipt()
    {
        return $this->morphTo();
    }
}
