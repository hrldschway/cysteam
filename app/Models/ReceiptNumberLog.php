<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptNumberLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'type',
        'receipt_number',
        'log_at',
    ];

    public function scopeSearchReceiptNumberLogs($query, $search)
    {
        $query->where(function ($query) use ($search) {
            $query->where('receipt_number', 'LIKE', '%' . $search . '%')
                ->orWhereHas('cart', function ($query) use ($search) {
                    $query->where('reference_number', 'LIKE', '%' . $search . '%');
                });
        });
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
}
