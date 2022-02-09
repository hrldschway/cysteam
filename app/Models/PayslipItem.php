<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayslipItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'payslip_id',
        'employee_schedule_id',
        'employee_shift_holiday_id ',
        'date_at',
        'start_at',
        'end_at',
        'dtr_state'
    ];

    public function payslip()
    {
        return $this->belongsTo(Payslip::class);
    }

    public function employeeSchedule()
    {
        return $this->belongsTo(EmployeeSchedule::class);
    }

    public function employeeShiftHoliday()
    {
        return $this->belongsTo(EmployeeShiftHoliday::class);
    }
}
