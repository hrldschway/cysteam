<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanPromissoryNote extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = [
        'loan_id',
        'message'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
