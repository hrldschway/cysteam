<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperationCounter extends Model
{
    use HasFactory;

	protected $fillable = ['network_flow_operation_id', 'date', 'office', 'employee_id'];

    protected $casts = [
        'date' => 'date',
    ];

    public function networkFlowOperation()
    {
        return $this->belongsTo(NetworkFlowOperation::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
