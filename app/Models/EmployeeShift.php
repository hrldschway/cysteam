<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class EmployeeShift extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'title',
        'time_start',
        'time_end'
    ];

    public function scopeSearchEmployeeShifts($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('title', 'LIKE', '%' . $search . '%');
                });
    }

    public function employeeSchedule()
    {
        return $this->hasMany(EmployeeSchedule::class);
    }
}
