<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class AdjustmentRequest extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'adjustment_id',
        'document_type',
        'amount'
    ];

    public function adjustment()
    {
        return $this->belongsTo(Adjustment::class);
    }

    public function adjustmentRequestItems()
    {
        return $this->hasMany(AdjustmentRequestItem::class);
    }

    public function receipt()
    {
        return $this->morphOne(Receipt::class, 'receipt');
    }

    public function collectionTransaction()
    {
        return $this->morphOne(CollectionTransaction::class, 'source');
    }
}
