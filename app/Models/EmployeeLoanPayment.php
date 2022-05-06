<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLoanPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_loan_id',
        'payslip_id',
        'amount',
        'remarks'
    ];

    public function employeeLoan()
    {
        return $this->belongsTo(EmployeeLoan::class);
    }

    public function payslip()
    {
        return $this->belongsTo(Payslip::class);
    }
}
