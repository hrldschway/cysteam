<?php

namespace App\Models;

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
        'remarks',
        'is_done'
    ];

    protected $appends = [
        // 'total_hours',
        'total_deduction',
        'salary',
        'deductions',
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

    public function getTotalDeductionAttribute()
    {
        $totalDeduction = 0;

        $payslipDeductions = $this->payslipDeductions()->where('is_deducted', true)->get();

        foreach($payslipDeductions as $payslipDeduction) {
            $totalDeduction += $payslipDeduction->amount;
        }

        return $totalDeduction;
    }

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
}
