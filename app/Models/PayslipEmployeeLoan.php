<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayslipEmployeeLoan extends Model
{
    use HasFactory;

    protected $fillable = [
        'payslip_id',
        'employee_loan_id',
        'amount',
        'is_deducted'
    ];

    public function payslip()
    {
        return $this->belongsTo(Payslip::class);
    }

    public function employeeLoan()
    {
        return $this->belongsTo(EmployeeLoan::class);
    }
}
