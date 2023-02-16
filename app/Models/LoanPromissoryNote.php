<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanPromissoryNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'message'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
