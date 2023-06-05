<?php

namespace App\Models;

use App\Models\Presenters\EmployeeCommissionPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeCommission extends Model
{
    use EmployeeCommissionPresenter;
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'created_by',
        'source_id',
        'source_type',
        'commission_type',
        'description',
        'percentage',
        'target_amount',
        'actual_amount',
        'commission_amount',
        'month',
        'is_locked',
        'is_closed',
        'is_released'
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class);
    }

    public function source()
    {
        return $this->morphTo('source');
    }
}
