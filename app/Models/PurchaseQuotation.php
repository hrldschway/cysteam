<?php

namespace App\Models;

use App\Models\Presenters\PurchaseQuotationPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseQuotation extends Model
{
    use HasFactory;
    use PurchaseQuotationPresenter;

    protected $fillable = [
        'supplier_id',
        'control_number'
    ];

    public function scopeSearchPurchaseQuotations($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->whereHas('supplier', function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            })->orWhere(function ($query) use ($search) {
                $query->where('control_number', 'LIKE', '%' . $search . '%');
            });
        });
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseQuotationItems()
    {
        return $this->hasMany(PurchaseQuotationItem::class);
    }
}
