<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditMemo extends Model
{
    use HasFactory;

    public function source()
    {
        return $this->morphTo('source');
    }

    public function badOrder()
    {
        return $this->belongsTo(BadOrder::class);
    }

    public function refund()
    {
        return $this->belongsTo(Refund::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
