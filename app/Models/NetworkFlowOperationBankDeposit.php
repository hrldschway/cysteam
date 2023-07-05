<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperationBankDeposit extends Model
{
    use HasFactory;

	protected $fillable = ['network_flow_operation_id', 'date', 'depositted_by', 'bank_address'];

    protected $casts = [
        'date' => 'date',
    ];

    public function networkFlowOperation()
    {
        return $this->belongsTo(NetworkFlowOperation::class);
    }

    public function deposittedBy()
    {
        return $this->belongsTo(Employee::class, 'depositted_by');
    }
}
