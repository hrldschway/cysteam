<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payslip extends Model
{
    use HasFactory;

    protected $fillable = [
        'payroll_id',
        'employee_id',
        'start_at',
        'end_at',
        'amount',
        'remarks',
        'is_done'
    ];

    protected $appends = [
        'total_hours'
    ];

    public function getTotalHoursAttribute()
    {
        $totalHours = 0;

        foreach ($this->dateTimeRecords as $dateTimeRecord){
            $start = new \Carbon\Carbon($dateTimeRecord->start_at);
            $end = new \Carbon\Carbon($dateTimeRecord->end_at);
            $hoursToday = $end->diffInMinutes($start);
            $totalHours += $hoursToday;
        };

        return round($totalHours/60, 2);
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
}
