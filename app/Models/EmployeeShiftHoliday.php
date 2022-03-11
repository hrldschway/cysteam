<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class EmployeeShiftHoliday extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'title',
        'rate'
    ];

    public function scopeSearchEmployeeShiftHolidays($query, $search = '')
    {
        return $query->where(function($query) use($search) {
                    $query->where('title', 'LIKE', '%' . $search . '%');
                });
    }

    public function payslipItems()
    {
        return $this->hasMany(PayslipItem::class);
    }

    public function payrolls()
    {
        return $this->belongsToMany(Payroll::class)->withPivot('date');
    }
}
