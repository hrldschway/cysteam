<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeBenefit extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'employee_benefit_type_id',
        'amount'
    ];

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
}
