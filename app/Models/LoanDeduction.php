<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDeduction extends Model
{
    use HasFactory;

    protected $table = 'loan_deduction';

    protected $fillable = [
        'loan_id',
        'loan_deduction_type',
        'description',
        'amount'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
