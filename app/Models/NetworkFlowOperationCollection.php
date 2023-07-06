<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperationCollection extends Model
{
    use HasFactory;

	protected $fillable = [
        'network_flow_operation_id', 
        'date', 
        'employee_id', 
        'collected_from', 
        'payment_method', 
        'amount',
        'bank_name',
        'check_number',
        'reference_number', 
        'state'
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
