<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class DateTimeRecord extends Model
{
    use HasFactory, Loggable;
    
    protected $fillable = [
        'employee_id',
        'start_at',
        'end_at',
        'remarks'
    ];

    protected $appends = [
        'number_of_hours',
    ];

    public function scopeSearchDateTimeRecords($query, $search = '')
    {
        return $query->where(function($query) use($search) {
            $query->where('remarks', 'LIKE', '%' . $search . '%');
        });
    }

    public function getNumberOfHoursAttribute()
    {
        $NumberOfHours = (new \Carbon\Carbon($this->end_at))->diff(new \Carbon\Carbon($this->start_at))->format('%h:%I');

        return $NumberOfHours;
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
