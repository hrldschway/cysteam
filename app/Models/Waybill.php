<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Waybill extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'transaction_number',
        'voy_no',
        'carrier',
        'shipper',
        'consignee',
        'origin',
        'destination',
        'mode_of_payment',
        'shipped_date',
        'received_date'
    ];

    public function packages()
    {
        return $this->hasMany(Package::class);
    }
}
