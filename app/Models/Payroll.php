<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'amount',
        'is_submitted'
    ];

    public function scopeSearchPayrolls($query, $search = '')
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
}
