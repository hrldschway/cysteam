<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PettyCash extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'amount',
        'purpose',
        'remarks',
    ];

    protected $appends = [
        'disbursement_amount',
        'total_disbursement_amount',
        'remaining_amount',
        'payable_transaction_balance'
    ];

    public function getPayableTransactionBalanceAttribute()
    {
        $balance = 0;

        // if ($this->pettyCashDisbursements->isNotEmpty()) {
        //     foreach ($this->pettyCashDisbursements as $pettyCashDisbursement) {
        //         $balance += $pettyCashDisbursement->liquidation->payableTransaction->balance ?? 0;
        //     }
        // }

        $liquidations = $this->liquidations()->whereHas('payableTransaction', function ($query) {
            $query->where('balance', '>', 0);
        })->get();
        dd($liquidations);
        // if ()

        return $balance;
    }

    public function getDisbursementAmountAttribute()
    {
        if ($this->pettyCashDisbursements->isNotEmpty()) {
            return $this->pettyCashDisbursements()->where('is_liquidated', false)
                    ->sum('amount') + $this->payable_transaction_balance;
        } else {
            return 0;
        }
    }
    
    public function getRemainingAmountAttribute()
    {
        return $this->amount - $this->disbursement_amount;
    }

    public function getTotalDisbursementAmountAttribute()
    {
        if ($this->pettyCashDisbursements->isNotEmpty()) {
            return $this->pettyCashDisbursements()->sum('amount');
        } else {
            return 0;
        }
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function scopeSearchPettyCashes($query, $searchQuery)
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('purpose', 'LIKE' , '%' . $searchQuery . '%')
                ->orWhereHas('employee', function ($query) use ($searchQuery) {
                    $query->where('first_name', 'LIKE', '%' . $searchQuery . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $searchQuery . '%');
                });
        });
    }

    public function pettyCashDisbursements()
    {
        return $this->hasMany(PettyCashDisbursement::class);
    }

    public function liquidations()
    {
        return $this->hasMany(Liquidation::class);
    }
}
