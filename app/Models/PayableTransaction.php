<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PayableTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'payable_id',
        'source_type',
        'source_id',
        'due_date_at',
        'amount',
        'balance',
        'remarks',
    ];

    public function payable() 
    {
        return $this->belongsTo(Payable::class);
    }

    public function source()
    {
        return $this->morphTo();
    }
}
