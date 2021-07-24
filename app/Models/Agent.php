<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'trucking_id',
        'employee_id',
        'job_description'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function trucking()
    {
        return $this->belongsTo(Trucking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
