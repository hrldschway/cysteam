<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayslipDeductionType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function employeeDeductions()
    {
        return $this->hasMany(EmployeeDeduction::class);
    }
    
    public function payable()
    {
        return $this->morphOne(Payable::class, 'partner');
    }
}
