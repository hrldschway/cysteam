<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PettyCashDisbursement extends Model
{
    use HasFactory;

    protected $fillable = [
        'petty_cash_id',
        'supplier_id',
        'account_title_id',
        'reference',
        'particulars',
        'amount'
    ]; 
    
    public function pettyCash()
    {
        return $this->belongsTo(PettyCash::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    
    public function accountTitle()
    {
        return $this->belongsTo(AccountTitle::class);
    }

    public function payableTransaction()
    {
        return $this->morphOne(PayableTransaction::class, 'source');
    }

    public function scopeSearchPettyCashDisbursements($query, $searchQuery)
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('reference', 'LIKE' , '%' . $searchQuery . '%')
                ->orWhere('particulars', 'LIKE' , '%' . $searchQuery . '%')
                ->orWhere('series_id', 'LIKE' , '%' . $searchQuery . '%')
                ->orWhereHas('supplier', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                })->orWhereHas('accountTitle', function ($query) use ($searchQuery) {
                    $query->where('name', 'LIKE', '%' . $searchQuery . '%');
                });
        });
    }
}
