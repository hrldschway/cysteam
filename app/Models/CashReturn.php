<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class CashReturn extends Model
{
    use HasFactory, Loggable;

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
