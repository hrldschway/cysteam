<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
    ];

    public function source()
    {
        return $this->morphTo();
    }

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function receiptEntryInventory()
    {
        return $this->belongsTo(ReceiptEntryInventory::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
