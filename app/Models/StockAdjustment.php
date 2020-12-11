<?php

namespace App\Models;

use App\Enums\StockAdjustmentTransaction;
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

    public function scopeStockAdjustments($query, $transaction = 'ALL', $searchQuery = '')
    {
                return $query->when(in_array($transaction, StockAdjustmentTransaction::getValues()), function($query) use($transaction) {
                     $query->whereTransaction($transaction);
                })->where(function($query) use($searchQuery) {
                    $query->where('transaction', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('receipt_number', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('notes', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('quantity', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhereHas('medicine', function($query) use($searchQuery) {
                            $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                        });
                })->orderByDesc('created_at');
    }
}
