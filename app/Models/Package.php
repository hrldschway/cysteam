<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'quantity',
        'measurement',
        'description',
        'remarks',
        'waybill_id'
    ];

    public function waybill()
    {
        return $this->belongsTo(Waybill::class);
    }
}
