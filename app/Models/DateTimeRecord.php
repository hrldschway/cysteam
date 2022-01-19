<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class DateTimeRecord extends Model
{
    use HasFactory, Loggable;
    
    protected $fillable = [
        'payslip_id',
        'start_at',
        'end_at',
        'remarks'
    ];

    protected $appends = [
        'number_of_hours',
    ];

    public function getNumberOfHoursAttribute()
    {
        $NumberOfHours = (new \Carbon\Carbon($this->end_at))->diff(new \Carbon\Carbon($this->start_at))->format('%h:%I');

        return $NumberOfHours;
    }

    public function payslip()
    {
        return $this->belongsTo(Payslip::class);
    }
}
