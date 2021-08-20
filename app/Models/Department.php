<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    protected $appends = [
        'employee_count'
    ];

    public function getEmployeeCountAttribute()
    {
        $employeeCount = Employee::whereHas('employeeJob', function ($query) {
            $query->whereHas('department', function ($query) {
                $query->where('id', $this->id);
            });
        })->count();

        return $employeeCount;
    }

    public function scopeSearchDepartments($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function employeeJob()
    {
        return $this->hasOne(EmployeeJob::class);
    }

    public function scopeSearchDepartmentEmployees($query, $searchQuery = '')
    {
        return $query->where('first_name', 'LIKE', '%' . $searchQuery . '%');
    }
}
