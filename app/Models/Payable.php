<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payable extends Model
{
    use HasFactory;

    protected $fillable = [
        'due_date_at',
        'account_type'
    ];

    public function payable()
    {
        return $this->morphTo();
    }
}
