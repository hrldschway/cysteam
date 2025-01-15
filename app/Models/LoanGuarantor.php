<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanGuarantor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'loan_id',
        'name',
        'street',
        'city',
        'province',
        'contact_no',
        'email',
        'relationship',
        'guarantor_employer',
        'gurantor_employer_number',
        'form_of_guarantee'
    ];
    
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
