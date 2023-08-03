<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperationVerification extends Model
{
    use HasFactory;

	protected $fillable = ['network_flow_operation_id', 'bank_transaction_id'];

    public function networkFlowOperation()
    {
        return $this->belongsTo(NetworkFlowOperation::class);
    }

    public function bankTransaction()
    {
        return $this->belongsTo(BankTransaction::class);
    }
}
