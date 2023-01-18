<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'is_automated_penalty',
        'penalty_percentage'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
