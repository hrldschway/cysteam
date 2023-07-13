<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NetworkFlowOperationGeneric extends Model
{
    use HasFactory;

    protected $fillable = [
        'network_flow_operation_id',
        'source_id',
        'soource_type',
        'type',
        'date'
    ];

    public function networkFlowOperation()
    {
        return $this->belongsTo(NetworkFlowOperation::class);
    }

    public function source()
    {
        return $this->morphTo();
    }
}
