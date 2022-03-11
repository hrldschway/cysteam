<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayrollHoliday extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_id',
        'employee_shift_holiday_id',
        'date'
    ];

    public function employeeShiftHoliday()
    {
        return $this->belongsTo(EmployeeShiftHoliday::class);
    }

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }

    public function scopeSearchPayrollHolidays($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->whereHas('employeeShiftHoliday', function ($query) use ($search) {
                $query->where('title', 'LIKE', '%' . $search . '%');
            });
        });
    }
}
