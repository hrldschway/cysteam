<?php

namespace App\Models;

use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Support\Carbon;

class DateTimeRecord extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'employee_id',
        'start_at',
        'end_at',
        'remarks',
        'date_at',
    ];

    protected $appends = [
        'number_of_hours',
    ];

    public function scopeSearchDateTimeRecords($query, $search = '')
    {
        return $query->where(function ($query) use ($search) {
            $query->where('remarks', 'LIKE', '%' . $search . '%');
        });
    }

    public function getNumberOfHoursAttribute()
    {
        return  AttributeAccessor::divnum(Carbon::parse($this->end_at)
            ->diffInMinutes(Carbon::parse($this->start_at)), 60);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
