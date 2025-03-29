<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryLoanDetail extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'loan_id',
        'employer_name',
        'job_title',
        'employment_length',
        'monthly_income',
    ];

    /**
     * Get the loan that owns the salary loan detail.
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
