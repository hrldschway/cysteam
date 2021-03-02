<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LossesBrokerage extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'date',
        'transaction_type',
        'quantity',
        'reason',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
