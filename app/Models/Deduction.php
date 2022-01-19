<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Deduction extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'customer_id',
        'deduction_type',
        'amount',
        'description'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
