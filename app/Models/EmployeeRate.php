<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_type',
        'salary_rate',
        'pay_type',
    ];

    public function scopeSearchEmployeeRates($query, $search = '')
    {
        $query->where(function ($query) use ($search) {
            $query->where('employee_type', 'LIKE', '%' . $search . '%')
                    ->orWhere('salary_rate', 'LIKE', '%' . $search . '%')
                    ->orWhere('pay_type', 'LIKE', '%' . $search . '%');
        });
    }
}
