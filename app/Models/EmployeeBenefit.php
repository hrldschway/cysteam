<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class EmployeeBenefit extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'employee_id',
        'employee_benefit_type_id',
        'employee_share_amount',
        'employer_share_amount',
    ];

    protected $appends = [
        'deduction_source_name',
    ];

    public function getDeductionSourceNameAttribute()
    {
        return $this->employeeBenefitType->name ?? '';
    }

    public function scopeSearchEmployeeBenefits($query, $search = '')
    {
        return $query->whereHas('employee', function($query) use($search) {
            $query->where('first_name', 'LIKE', '%' . $search . '%')
                ->orWhere('last_name', 'LIKE', '%' . $search . '%');
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function employeeBenefitType()
    {
        return $this->belongsTo(EmployeeBenefitType::class);
    }

    public function payslips()
    {
        return $this->belongsToMany(Payslip::class)->withTimestamps();
    }

    public function payslipDeductions()
    {
        return $this->morphMany(PayslipDeduction::class, 'source');
    }
}
