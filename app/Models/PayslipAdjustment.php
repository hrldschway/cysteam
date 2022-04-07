<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayslipAdjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'payslip_id',
        'reference_payslip_id',
        'amount',
        'payslip_adjustment_type',
        'remarks'
    ];

    public function payslip()
    {
        return $this->belongsTo(Payslip::class);
    }

    public function referencePayslip()
    {
        return $this->belongsTo(Payslip::class);
    }
}
