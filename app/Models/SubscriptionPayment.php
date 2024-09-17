<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'due_date',
        'proof_of_payment',
        'payment_date',
        'payment_status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
