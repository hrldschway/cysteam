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
        'supplier_id'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function purchaseQuotationItems()
    {
        return $this->hasMany(PurchaseQuotationItem::class);
    }
}
