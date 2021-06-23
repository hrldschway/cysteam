<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierItemHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_item_id',
        'price'
    ];

    public function supplierItem()
    {
        return $this->belongsTo(SupplierItem::class);
    }
}
