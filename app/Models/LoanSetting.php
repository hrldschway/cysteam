<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanSetting extends Model
{
    use HasFactory, SoftDeletes;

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
