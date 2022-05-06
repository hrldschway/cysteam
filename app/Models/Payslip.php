<?php

namespace App\Models;

use App\Enums\PayslipAdjustmentType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Payslip extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'payroll_id',
        'employee_id',
        'amount',
        'gross_pay',
        'total_deductions',
        'remarks',
        'is_done'
    ];

    protected $appends = [
        'salary',
        'deductions',
        'particulars',
        'deductions_total'
    ];

    public function getSalaryAttribute()
    {
        return $this->payslipItems->sum('amount');
    }

    public function getDeductionsAttribute()
    {
        return $this->payslipDeductions()
            ->where('is_deducted', true)
            ->sum('amount');
    }

    public function getParticularsAttribute()
    {
        return object_get($this->payroll, 'name', null);
    }

    public function getdeductionsTotalAttribute()
    {
        $totalDeduction = 0;
        $deductions = $this->deductions;

        if ($this->payslipAdjustments->isNotEmpty()) {
            $adjustmentCredit = $this->payslipAdjustments()->where('payslip_adjustment_type', PayslipAdjustmentType::CREDIT)
                ->sum('amount');
            
            $totalDeduction = $adjustmentCredit;
        }

        return $totalDeduction + $deductions;
    }

    // public function getTotalHoursAttribute()
    // {
    //     $totalHours = 0;

    //     foreach ($this->dateTimeRecords as $dateTimeRecord){
    //         $start = new \Carbon\Carbon($dateTimeRecord->start_at);
    //         $end = new \Carbon\Carbon($dateTimeRecord->end_at);
    //         $hoursToday = $end->diffInMinutes($start);
    //         $totalHours += $hoursToday;
    //     };

    //     return round($totalHours/60, 2);
    // }

    public function scopeSearchPayslips($query, $search = '')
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

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function dateTimeRecords()
    {
        return $this->hasMany(DateTimeRecord::class);
    }

    public function employeeBenefits()
    {
        return $this->belongsToMany(EmployeeBenefit::class)->withTimestamps();
    }

    public function payslipItems()
    {
        return $this->hasMany(PayslipItem::class);
    }

    public function payslipDeductions()
    {
        return $this->hasMany(PayslipDeduction::class);
    }

    public function payslipAdjustments()
    {
        return $this->hasMany(PayslipAdjustment::class);
    }
    
    public function employeeLoanPayments()
    {
        return $this->hasMany(EmployeeLoanPayment::class);
    }

    public function payslipEmployeeLoans()
    {
        return $this->hasMany(PayslipEmployeeLoan::class);
    }
    
    public function cashAdvanceTransactions()
    {
        return $this->belongsToMany(CashAdvanceTransaction::class)
            ->withPivot(['amount'])->withTimestamps();
    }
}
