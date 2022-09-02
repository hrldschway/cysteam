<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Debt extends Model
{
    use HasFactory, Loggable;

    protected $fillable = [
        'customer_id',
        'receipt_number',
        'amount_due',
        'due_date_at',
        'remarks',
        'is_submitted',
        'user_id'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    
    public function collection()
    {
        return $this->morphOne(Collection::class, 'collect');
    }
    
    public function debtItems()
    {
        return $this->hasMany(DebtItem::class);
                 
    }
}
