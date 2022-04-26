<?php

namespace App\Models;

use App\Enums\PayslipAdjustmentType;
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

    protected $appends = [
        'particulars',
    ];

    public function getParticularsAttribute()
    {
        return $this->name;
    }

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

    public function payrollHolidays()
    {
        return $this->hasMany(PayrollHoliday::class);
    }
}
