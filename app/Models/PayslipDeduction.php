<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayslipDeduction extends Model
{
    use HasFactory;

    protected $fillable = [
        'payslip_id',
        'source_id',
        'source_type',
        'amount',
        'is_deducted',
    ];

    protected $appends = [
        'particulars'
    ];

    public function getParticularsAttribute()
    {
        if ($this->payslip) {
            return $this->payslip->employee->full_name . ' (' . $this->payslip->payroll->name . ')';
        }
        return null;
    }

    public function payslip()
    {
        return $this->belongsTo(Payslip::class);
    }

    public function source()
    {
        return $this->morphTo('source');
    }
}
