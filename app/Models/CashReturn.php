<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'source_type',
        'source_id',
        'amount'
    ];

    public function source()
    {
        return $this->morphTo();
    }
}
