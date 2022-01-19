<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class EmployeeRate extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'name',
        'employee_type',
        'salary_rate',
        'pay_type',
    ];

    public function scopeSearchEmployeeRates($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->where('employee_type', 'LIKE', '%' . $search . '%')
                    ->orWhere('name', 'LIKE', '%' . $search . '%')
                    ->orWhere('salary_rate', 'LIKE', '%' . $search . '%')
                    ->orWhere('pay_type', 'LIKE', '%' . $search . '%');
        });
    }
}
