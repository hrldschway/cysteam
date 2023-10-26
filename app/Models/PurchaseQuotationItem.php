<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseQuotationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_quotation_id',
        'item_id',
        'size_id',
        'quantity',
        'unit_price',
        'amount'
    ];

    public function scopeSearchPurchaseQuotationItems($query, $search = '')
    {
        return $query->whereHas('item', function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function purchaseQuotation()
    {
        return $this->belongsTo(PurchaseQuotation::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function size()
    {
        return $this->belongsTo(Size::class);
    }
}
