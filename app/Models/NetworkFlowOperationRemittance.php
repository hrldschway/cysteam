<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperationRemittance extends Model
{
    use HasFactory;

	protected $fillable = [
        'network_flow_operation_id', 
        'date', 
        'remitted_to', 
        'remitted_by', 
        'payment_method', 
        'amount', 
        'bank_name', 
        'check_number', 
        'check_date', 
        'reference_number'
    ];

    protected $casts = [
        'date' => 'date',
        'check_date' => 'date'
    ];

    public function networkFlowOperation()
    {
        return $this->belongsTo(NetworkFlowOperation::class);
    }

    public function remittedTo()
    {
        return $this->belongsTo(Employee::class, 'remitted_to');
    }

    public function remittedBy()
    {
        return $this->belongsTo(Employee::class, 'remitted_by');
    }
}
