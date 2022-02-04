<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class EmployeeSchedule extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'employee_id',
        'employee_shift_id',
        'start_at',
        'end_at'
    ];

    public function scopeSearchEmployeeSchedules($query, $search = '')
    {
        return $query->whereHas('employeeShift', function($query) use($search) {
            $query->where('title', 'LIKE', '%' . $search . '%');
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function employeeShift()
    {
        return $this->belongsTo(EmployeeShift::class);
    }

    public function payslipItems()
    {
        return $this->hasMany(PayslipItem::class);
    }
}
