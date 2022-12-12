<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDisclosure extends Model
{
    use HasFactory;

    public function loanDeductions()
    {
        return $this->hasMany(LoanDeduction::class);
    }
}
