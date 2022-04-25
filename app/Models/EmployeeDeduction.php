<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDeduction extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'payslip_deduction_type_id',
        'name',
        'amount',
    ];

    protected $appends = [
        'deduction_source_name',
    ];

    public function getDeductionSourceNameAttribute()
    {
        return $this->name;
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function payslipDeductionType()
    {
        return $this->belongsTo(PayslipDeductionType::class);
    }

    public function payslipDeduction()
    {
        return $this->morphOne(PayslipDeduction::class, 'source');
    }
}
