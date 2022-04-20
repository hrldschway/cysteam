<?php

namespace App\Models;

use App\Enums\PayslipAdjustmentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Payroll extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'name',
        'description',
        'amount',
        'is_submitted',
        'start_at',
        'end_at',
    ];

    protected $appends = [
        'particulars',
        'total_gross_pay',
        'total_deduction'
    ];

    public function getParticularsAttribute()
    {
        return $this->name;
    }

    public function scopeSearchPayrolls($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function getTotalDeductionAttribute()
    {
        $totalDeduction = 0;

        if ($this->payslips) {
            foreach($this->payslips as $payslip) {
                if ($payslip->payslipDeductions->isNotEmpty()) {
                    $totalDeduction += $payslip->payslipDeductions()->sum('amount');
                }

                if ($payslip->payslipAdjustments->isNotEmpty()) {
                    $adjustmentCredit = $payslip->payslipAdjustments()
                        ->where('payslip_adjustment_type', PayslipAdjustmentType::CREDIT)
                        ->sum('amount');
                    
                    $totalDeduction += $adjustmentCredit;
                }
            }
        }

        return $totalDeduction;
    }

    public function getTotalGrossPayAttribute()
    {
        $totalGrossPay = 0;

        if ($this->payslips) {
            foreach ($this->payslips as $payslip) {
                if ($payslip->payslipItems->isEmpty()) {
                    continue;
                }
                $totalGrossPay += $payslip->payslipItems()->sum('amount');
            }
        }

        return $totalGrossPay;
    }
    

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    public function payrollHolidays()
    {
        return $this->hasMany(PayrollHoliday::class);
    }
}
