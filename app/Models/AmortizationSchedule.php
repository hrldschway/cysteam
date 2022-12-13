<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmortizationSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'year',
        'month',
        'due_date',
        'principal_amount',
        'interest',
        'vat',
        'total_payment',
        'running_balance',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    
}
