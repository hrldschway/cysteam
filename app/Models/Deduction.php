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
        'collection_transaction_id',
        'deduction_type_id',
        'deduction_type',
        'amount',
        'description'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function collectionTransaction()
    {
        return $this->belongsTo(CollectionTransaction::class);
    }

    public function deductionType()
    {
        return $this->belongsTo(DeductionType::class);
    }
}
