<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adjustment extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'transaction_type',
        'partner_id',
        'partner_type'
    ];

    public function transaction()
    {
        return $this->morphTo('transaction');
    }

    public function partner()
    {
        return $this->morphTo('partner');
    }

    public function adjustmentRequests()
    {
        return $this->hasMany(AdjustmentRequest::class);
    }
}
