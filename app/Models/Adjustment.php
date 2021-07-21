<?php

namespace App\Models;

use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adjustment extends Model
{
    use HasFactory;

    protected $appends = [
        'acquired_quantity',
    ];

    protected $fillable = [
        'transaction_id',
        'transaction_type',
        'partner_id',
        'partner_type'
    ];
    
    public function getAcquiredQuantityAttribute()
    {
        return $this->adjustmentRequestItems->sum('acquired_quantity');
    }

    public function transaction()
    {
        return $this->morphTo('transaction');
    }

    public function partner()
    {
        return $this->morphTo('partner');
    }

    public function adjustmentRequests()
    {
        return $this->hasMany(AdjustmentRequest::class);
    }

    public function adjustmentRequestItems()
    {
        return $this->hasManyThrough(AdjustmentRequestItem::class, AdjustmentRequest::class);
    }

    public function scopeSearchAdjustments($query, $searchQuery = '')
    {
        return $query->whereHas('transaction', function ($query) use ($searchQuery) {
                $query->where('reference_number', 'LIKE', '%' . $searchQuery . '%');
            })->orWhereHas('partner', function ($query) use ($searchQuery) {
                    $query->where('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('company', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('extension_name', 'LIKE', '%' . $searchQuery . '%');
            });
    }

    public function getOldestReceiptAttribute()
    {
        return $this->transaction->receipts()->first();
    }

    public function getLatestReceiptAttribute()
    {
        $latestAdjustmentRequest = $this->adjustmentRequests()
            ->where('is_done', true)->latest()->first();
        
        return $latestAdjustmentRequest 
            ? $latestAdjustmentRequest->receipt 
            : new Receipt();
    }
}
