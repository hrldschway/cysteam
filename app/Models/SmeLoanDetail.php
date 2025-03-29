<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmeLoanDetail extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'loan_id',
        'business_name',
        'business_address',
        'annual_income',
        'net_profit',
    ];

    /**
     * Get the loan that owns the SME loan detail.
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
