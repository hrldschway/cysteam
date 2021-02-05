<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'amount_due',
        'due_date',
        'remarks'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
