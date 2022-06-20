<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayslipItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'payslip_id',
        'employee_schedule_id',
        'employee_shift_holiday_id ',
        'overtime_id',
        'date_at',
        'start_at',
        'end_at',
        'hours',
        'amount',
        'dtr_state',
        'is_approved',
        'approved_overtime_hours',
        'is_night_differential',
    ];
    
    protected $appends = [
        'date_time_records',
        'dtr_total_hours',
        'night_start',
    ];

    public function getDateTimeRecordsAttribute()
    {
        $employee = $this->employeeSchedule->employee;
        $date = $this->date_at;

        $dateTimeRecords = $employee->dateTimeRecords()->whereDate('date_at', $date)->get();

        return $dateTimeRecords;
    }

    public function getDtrTotalHoursAttribute()
    {
        $dtrHours = 0;

        $employeeSchedule = $this->employeeSchedule;
        $employee = $employeeSchedule->employee;
        $date = $this->date_at;

        $dateTimeRecords = $employee->dateTimeRecords()->whereDate('date_at', $date)->get();

        if ($dateTimeRecords->isNotEmpty()) {
            $totalHours = 0;

            foreach ($dateTimeRecords as $dateTimeRecord) {
                $start = Carbon::parse($dateTimeRecord->start_at);
                $end = Carbon::parse($dateTimeRecord->end_at);

                $hours = $start->diff($end)->format('%H:%I');
                $time = explode(":", $hours);

                $totalHours += $time[0] + ($time[1]/60);
            }
            $dtrHours = $totalHours;
        }
        
        return $dtrHours;
    }

    public function getNightStartAttribute()
    {
        $date = explode("-", $this->date_at);

        return Carbon::create($date[0], $date[1], $date[2], 22, 0);
    }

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

    public function overtime()
    {
        return $this->belongsTo(Overtime::class);
    }
}
