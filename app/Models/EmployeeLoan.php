<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'employee_benefit_type_id',
        'title',
        'loan_amount',
        'balance',
        'contribution_amount'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function employeeBenefitType()
    {
        return $this->belongsTo(EmployeeBenefitType::class);
    }

    public function employeeLoanPayments()
    {
        return $this->hasMany(EmployeeLoanPayment::class);
    }

    public function payslipEmployeeLoans()
    {
        return $this->hasMany(PayslipEmployeeLoan::class);
    }

    public function payableTransaction()
    {
        return $this->belongsTo(PayableTransaction::class);
    }
}
