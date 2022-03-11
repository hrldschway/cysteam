<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Payroll extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'name',
        'description',
        'amount',
        'is_submitted',
        'start_at',
        'end_at',
    ];

    public function scopeSearchPayrolls($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    public function employeeShiftHolidays()
    {
        return $this->belongsToMany(EmployeeShiftHoliday::class)->withPivot('date');
    }
}
