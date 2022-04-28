<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Employee extends Model
{
    use HasFactory, SoftDeletes, Loggable;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'birthday',
        'contact_number',
        'address',
    ];

    protected $appends = [
        'fullname',
        'total_allowance',
    ];
    
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name;
    }

    public function getTotalAllowanceAttribute()
    {
        $totalAllowance = 0;

        if ($this->employeeAllowances->isNotEmpty()) {
            $totalAllowance = $this->employeeAllowances()->sum('amount');
        }

        return $totalAllowance;
    }

    public function scopeSearchEmployees($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->where('first_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('middle_name', 'LIKE', '%' . $search . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $search . '%');
        });
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function truckings()
    {
        return $this->belongsToMany(Trucking::class)->withPivot('job_description')->withTimestamps();
    }

    public function inventoryWithdrawals()
    {
        return $this->hasMany(InventoryWithdrawal::class);
    }

    public function pettyCashes()
    {
        return $this->hasMany(PettyCash::class);
    }

    public function employeeBenefits()
    {
        return $this->hasMany(EmployeeBenefit::class);
    }

    public function employeeJob()
    {
        return $this->hasOne(EmployeeJob::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    public function payable()
    {
        return $this->morphOne(Payable::class, 'partner');
    }

    public function employeeSchedules()
    {
        return $this->hasMany(EmployeeSchedule::class);
    }

    public function dateTimeRecords()
    {
        return $this->hasMany(DateTimeRecord::class);
    }

    public function employeeDeductions()
    {
        return $this->hasMany(EmployeeDeduction::class);
    }

    public function employeeAllowances()
    {
        return $this->hasMany(EmployeeAllowance::class);
    }

    public function cashAdvance()
    {
        return $this->hasOne(CashAdvance::class);
    }
    
    public function employeeLoans()
    {
        return $this->hasMany(EmployeeLoan::class);
    }
}
