<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanGuarantor extends Model
{
    use HasFactory;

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
}
