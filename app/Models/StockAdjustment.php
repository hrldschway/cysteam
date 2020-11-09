<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction',
        'medicine_id',
        'receipt_number',
        'notes',
        'quantity'
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}
