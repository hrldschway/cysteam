<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class EmployeeJob extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'employee_id',
        'id_number',
        'date_of_joining',
        'department_id',
        'employee_status',
        'employee_rate_id',
        'designation'
    ];

    public function scopeSearchEmployeeJobs($query, $search = '')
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

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function employeeRate()
    {
        return $this->belongsTo(EmployeeRate::class);
    }

}
