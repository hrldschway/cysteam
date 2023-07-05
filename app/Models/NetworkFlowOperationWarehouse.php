<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperationWarehouse extends Model
{
    use HasFactory;

	protected $fillable = ['network_flow_operation_id', 'date', 'employee_id', 'remarks'];

    public function networkFlowOperation()
    {
        return $this->belongsTo(NetworkFlowOperation::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
