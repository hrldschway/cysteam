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
        'due_date_at',
        'remarks'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function collection()
    {
        return $this->morphOne(Collection::class, 'collect');
    }
}
