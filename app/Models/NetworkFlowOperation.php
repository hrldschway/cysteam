<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperation extends Model
{
	use HasFactory;

    protected $fillable = ['source_id', 'source_type', 'type', 'user_id', 'state'];

    public function source()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function networkFlowOperationWarehouse()
    {
        return $this->hasOne(NetworkFlowOperationWarehouse::class);
    }

    public function networkFlowOperationDelivery()
    {
        return $this->hasOne(NetworkFlowOperationDelivery::class);
    }

    public function networkFlowOperationCounter()
    {
        return $this->hasOne(NetworkFlowOperationCounter::class);
    }

    public function networkFlowOperationCollection()
    {
        return $this->hasOne(NetworkFlowOperationCollection::class);
    }

    public function networkFlowOperationRemittance()
    {
        return $this->hasOne(NetworkFlowOperationRemittance::class);
    }

    public function networkFlowOperationBankDeposit()
    {
        return $this->hasOne(NetworkFlowOperationBankDeposit::class);
    }

    public function networkFlowOperationVerification()
    {
        return $this->hasOne(NetworkFlowOperationVerification::class);
    }

    public function networkFlowOperationGeneric()
    {
        return $this->hasOne(NetworkFlowOperationGeneric::class);
    }
}
