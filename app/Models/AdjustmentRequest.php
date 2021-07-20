<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdjustmentRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'adjustment_id',
        'document_type',
        'amount'
    ];

    protected $appends = [
        'receipt',
    ];

    public function adjustment()
    {
        return $this->belongsTo(Adjustment::class);
    }

    public function adjustmentRequestItems()
    {
        return $this->hasMany(AdjustmentRequestItem::class);
    }

    public function getReceiptAttribute()
    {
        return $this->receipts()->first();
    }

    public function receipts()
    {
        return $this->morphToMany(Receipt::class, 'receiptable')->withTimestamps();
    }
}
