<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id',
        'discount',
        'is_percentage',
        'description'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
